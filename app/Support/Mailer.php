<?php

namespace App\Support;

use App\Models\MailLog;
use App\Models\Setting;
use Closure;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends the site's emails using the SMTP details saved in Admin > Email (SMTP).
 * Nothing is sent until mail is switched on there, and each kind of email can be switched off on its own.
 * Sending never breaks the page: failures are written to the mail log instead.
 */
class Mailer
{
    /** Kind of email => [label, who gets it]. */
    public const TYPES = [
        'cadre_registered' => ['Registration received', 'Cadre'],
        'cadre_status' => ['Account verified / rejected / suspended', 'Cadre'],
        'suggestion_reply' => ['Reply to a suggestion', 'Cadre'],
        'password_reset' => ['Forgot password link', 'Cadre'],
        'admin_new_cadre' => ['New cadre registered', 'Staff'],
        'admin_new_message' => ['New contact message or join request', 'Staff'],
        'admin_new_suggestion' => ['New suggestion from a cadre', 'Staff'],
    ];

    public const MAILER = 'ntk_smtp';

    public static function on(): bool
    {
        return Setting::get('mail_enabled') === '1' && Setting::get('mail_host') && Setting::get('mail_from_address');
    }

    /** Is this kind of email switched on (and mail itself)? Types are on by default. */
    public static function enabled(string $type): bool
    {
        return self::on() && Setting::get('mail_t_'.$type, '1') === '1';
    }

    /** The address staff alerts go to. */
    public static function adminAddress(): ?string
    {
        $to = Setting::get('mail_admin_to') ?: Setting::get('email');

        return filter_var($to, FILTER_VALIDATE_EMAIL) ? $to : null;
    }

    public static function password(): ?string
    {
        $v = Setting::get('mail_password');
        if (! $v) {
            return null;
        }
        try {
            return Crypt::decryptString($v);
        } catch (Throwable) {
            return null;
        }
    }

    /** Point Laravel's mailer at the saved SMTP server. */
    public static function configure(): void
    {
        $enc = Setting::get('mail_encryption', 'tls');
        config([
            'mail.mailers.'.self::MAILER => [
                'transport' => 'smtp',
                'scheme' => $enc === 'ssl' ? 'smtps' : 'smtp',
                'host' => Setting::get('mail_host'),
                'port' => (int) Setting::get('mail_port', $enc === 'ssl' ? 465 : 587),
                'username' => Setting::get('mail_username'),
                'password' => self::password(),
                'timeout' => 20,
                'local_domain' => parse_url(config('app.url'), PHP_URL_HOST) ?: null,
            ],
            'mail.from' => [
                'address' => Setting::get('mail_from_address'),
                'name' => Setting::get('mail_from_name', Setting::get('site_name', config('app.name'))),
            ],
        ]);
        Mail::purge(self::MAILER);
    }

    /**
     * Send one email if its kind is switched on. $build returns the Mailable; it runs in $locale so the text
     * is in the reader's language. Returns true when sent.
     */
    public static function send(string $type, ?string $to, Closure $build, ?string $locale = null, bool $force = false): bool
    {
        if (! $to || ! filter_var($to, FILTER_VALIDATE_EMAIL) || (! $force && ! self::enabled($type)) || ($force && ! self::on())) {
            return false;
        }

        $previous = App::getLocale();
        if ($locale) {
            App::setLocale($locale);
        }
        $subject = '';
        try {
            /** @var Mailable $mail */
            $mail = $build();
            $subject = (string) $mail->subject;
            self::configure();
            Mail::mailer(self::MAILER)->to($to)->send($mail);
            MailLog::create(['type' => $type, 'to' => $to, 'subject' => mb_substr($subject, 0, 250), 'status' => 'sent']);

            return true;
        } catch (Throwable $e) {
            report($e);
            MailLog::create(['type' => $type, 'to' => $to, 'subject' => mb_substr($subject, 0, 250), 'status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 2000)]);

            return false;
        } finally {
            App::setLocale($previous);
        }
    }
}
