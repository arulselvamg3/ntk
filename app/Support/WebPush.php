<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;

/**
 * Web Push without extra packages: VAPID (RFC 8292) and message encryption (RFC 8291, aes128gcm),
 * using PHP's OpenSSL. Keys are made once and kept in settings (the private key encrypted).
 */
class WebPush
{
    /** DER prefix that turns a raw 65-byte P-256 public key into a SubjectPublicKeyInfo. */
    private const P256_SPKI_PREFIX = '3059301306072a8648ce3d020106082a8648ce3d030107034200';

    public static function b64(string $bin): string
    {
        return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
    }

    public static function unb64(string $s): string
    {
        return (string) base64_decode(strtr($s, '-_', '+/').str_repeat('=', (4 - strlen($s) % 4) % 4));
    }

    /** A new P-256 key pair: [private key PEM, raw public key (65 bytes)]. */
    public static function newKeyPair(): array
    {
        $opts = ['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC];
        $cfg = [];
        $key = openssl_pkey_new($opts);
        if ($key === false) { // some Windows PHP builds cannot find openssl.cnf on their own
            $cfg = self::opensslConfig();
            $key = $cfg ? openssl_pkey_new($opts + $cfg) : false;
        }
        if ($key === false) {
            throw new \RuntimeException('Could not make a key: '.openssl_error_string());
        }
        if (! openssl_pkey_export($key, $pem, null, $cfg)) {
            $cfg = $cfg ?: self::opensslConfig();
            openssl_pkey_export($key, $pem, null, $cfg);
        }
        $d = openssl_pkey_get_details($key)['ec'];

        return [$pem, "\x04".str_pad($d['x'], 32, "\0", STR_PAD_LEFT).str_pad($d['y'], 32, "\0", STR_PAD_LEFT)];
    }

    /** Some Windows PHP builds need openssl.cnf pointed to explicitly; Linux hosts do not. */
    private static function opensslConfig(): array
    {
        static $cfg = null;
        if ($cfg === null) {
            $cfg = [];
            foreach ([getenv('OPENSSL_CONF') ?: '', dirname(PHP_BINARY).'/extras/ssl/openssl.cnf', dirname(PHP_BINARY, 2).'/apache/conf/openssl.cnf'] as $f) {
                if ($f !== '' && @is_file($f)) { // @: hosts with open_basedir warn on paths outside the site
                    $cfg = ['config' => $f];
                    break;
                }
            }
        }

        return $cfg;
    }

    public static function publicPem(string $raw65): string
    {
        $der = hex2bin(self::P256_SPKI_PREFIX).$raw65;

        return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($der), 64, "\n")."-----END PUBLIC KEY-----\n";
    }

    /** The site's VAPID keys, made on first use. [public key base64url, private key PEM] */
    public static function vapid(): array
    {
        $pub = Setting::get('push_vapid_public');
        $priv = Setting::get('push_vapid_private');
        if ($pub && $priv) {
            try {
                return [$pub, Crypt::decryptString($priv)];
            } catch (\Throwable) {
                // keys unreadable (APP_KEY changed): make new ones below
            }
        }
        [$pem, $raw] = self::newKeyPair();
        Setting::put(['push_vapid_public' => self::b64($raw), 'push_vapid_private' => Crypt::encryptString($pem)]);

        return [self::b64($raw), $pem];
    }

    public static function publicKey(): string
    {
        return self::vapid()[0];
    }

    /**
     * Encrypt a payload for one browser (RFC 8291). Returns the request body.
     * $salt and $serverKey are only passed in tests.
     */
    public static function encrypt(string $payload, string $p256dhB64, string $authB64, ?string $salt = null, ?array $serverKey = null): string
    {
        $uaPublic = self::unb64($p256dhB64);
        $authSecret = self::unb64($authB64);
        if (strlen($uaPublic) !== 65 || strlen($authSecret) < 16) {
            throw new \InvalidArgumentException('Bad subscription keys.');
        }
        [$asPem, $asPublic] = $serverKey ?? self::newKeyPair();
        $salt ??= random_bytes(16);

        $shared = openssl_pkey_derive(openssl_pkey_get_public(self::publicPem($uaPublic)), openssl_pkey_get_private($asPem), 32);
        if ($shared === false) {
            throw new \RuntimeException('Key agreement failed.');
        }
        $ikm = hash_hkdf('sha256', $shared, 32, "WebPush: info\0".$uaPublic.$asPublic, $authSecret);
        $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\0", $salt);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\0", $salt);

        $cipher = openssl_encrypt($payload."\x02", 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag, '', 16);

        return $salt.pack('N', 4096).chr(65).$asPublic.$cipher.$tag;
    }

    /** "vapid t=…, k=…" for one push service. */
    public static function authorization(string $endpoint, string $subject): string
    {
        [$pub, $pem] = self::vapid();
        $p = parse_url($endpoint);
        $aud = $p['scheme'].'://'.$p['host'].(isset($p['port']) ? ':'.$p['port'] : '');
        $input = self::b64(json_encode(['typ' => 'JWT', 'alg' => 'ES256'])).'.'
            .self::b64(json_encode(['aud' => $aud, 'exp' => time() + 12 * 3600, 'sub' => $subject], JSON_UNESCAPED_SLASHES));
        openssl_sign($input, $der, $pem, OPENSSL_ALGO_SHA256);

        return 'vapid t='.$input.'.'.self::b64(self::derToRaw($der)).', k='.$pub;
    }

    /** ECDSA signature: DER sequence of two integers → 64 raw bytes (r || s). */
    public static function derToRaw(string $der): string
    {
        $pos = 2;
        $out = '';
        for ($i = 0; $i < 2; $i++) {
            $len = ord($der[$pos + 1]);
            $int = ltrim(substr($der, $pos + 2, $len), "\0");
            $out .= str_pad($int, 32, "\0", STR_PAD_LEFT);
            $pos += 2 + $len;
        }

        return $out;
    }
}
