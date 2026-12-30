<?php

namespace Tests\Unit;

use App\Support\WebPush;
use PHPUnit\Framework\TestCase;

/** The browser's side of RFC 8291, written out separately, must read what the server encrypts. */
class WebPushTest extends TestCase
{
    public function test_a_browser_can_decrypt_what_the_server_sends(): void
    {
        // the browser's keys (what pushManager.subscribe() makes)
        [$uaPem, $uaPublic] = WebPush::newKeyPair();
        $auth = random_bytes(16);
        $payload = json_encode(['title' => 'புதிய காணொளி', 'body' => 'Open, share, post your reel', 'url' => 'https://x.test/portal']);

        $body = WebPush::encrypt($payload, WebPush::b64($uaPublic), WebPush::b64($auth));

        // header: salt(16) | record size(4) | key id length(1) | server public key(65)
        $salt = substr($body, 0, 16);
        $this->assertSame(4096, unpack('N', substr($body, 16, 4))[1]);
        $this->assertSame(65, ord($body[20]));
        $asPublic = substr($body, 21, 65);
        $cipher = substr($body, 86, -16);
        $tag = substr($body, -16);

        $shared = openssl_pkey_derive(openssl_pkey_get_public(WebPush::publicPem($asPublic)), openssl_pkey_get_private($uaPem), 32);
        $ikm = hash_hkdf('sha256', $shared, 32, "WebPush: info\0".$uaPublic.$asPublic, $auth);
        $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\0", $salt);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\0", $salt);
        $plain = openssl_decrypt($cipher, 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag);

        $this->assertNotFalse($plain, 'the browser could not decrypt it');
        $this->assertSame("\x02", substr($plain, -1), 'last-record delimiter');
        $this->assertSame($payload, substr($plain, 0, -1));
    }

    public function test_vapid_signature_is_64_raw_bytes_and_verifies(): void
    {
        [$pem, $raw] = WebPush::newKeyPair();
        for ($i = 0; $i < 20; $i++) { // short and long r/s values both come up
            $data = random_bytes(40);
            openssl_sign($data, $der, $pem, OPENSSL_ALGO_SHA256);
            $sig = WebPush::derToRaw($der);
            $this->assertSame(64, strlen($sig));
            // rebuild DER from r||s and verify with the public key
            $int = fn ($b) => (($b = ltrim($b, "\0")) === '' ? "\0" : (ord($b[0]) > 0x7F ? "\0".$b : $b));
            [$r, $s] = [$int(substr($sig, 0, 32)), $int(substr($sig, 32))];
            $seq = "\x02".chr(strlen($r)).$r."\x02".chr(strlen($s)).$s;
            $this->assertSame(1, openssl_verify($data, "\x30".chr(strlen($seq)).$seq, WebPush::publicPem($raw), OPENSSL_ALGO_SHA256));
        }
    }

    public function test_base64url_round_trip(): void
    {
        $bin = random_bytes(65);
        $this->assertSame($bin, WebPush::unb64(WebPush::b64($bin)));
        $this->assertStringNotContainsString('=', WebPush::b64($bin));
    }
}
