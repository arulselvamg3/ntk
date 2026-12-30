<?php

namespace App\Support;

use App\Mail\Notice;
use App\Models\Cadre;
use App\Models\Message;
use App\Models\Suggestion;

/** The website's emails, in one place. Each one is sent only if switched on in Admin > Email (SMTP). */
class Notify
{
    public static function cadreRegistered(Cadre $c): void
    {
        Mailer::send('cadre_registered', $c->email, fn () => new Notice(
            __('We received your IT Wing registration'),
            __('Thank you for registering, :name', ['name' => $c->name]),
            [__('The IT Wing will check your details and open the portal for you. This usually takes a day or two.'),
             __('You will get another email when your account is ready.')],
            route('portal.login'), __('Sign in to the portal')));
    }

    /** Verified, rejected or suspended. Cadre-facing emails sent by staff are in Tamil, the site's first language. */
    public static function cadreStatus(Cadre $c): void
    {
        if (! in_array($c->status, ['verified', 'rejected', 'suspended'], true)) {
            return;
        }
        Push::account($c);
        Mailer::send('cadre_status', $c->email, function () use ($c) {
            $content = [
                'verified' => [__('Your IT Wing account is ready'), __('Welcome to the IT Wing portal, :name', ['name' => $c->name]),
                    [__('Your account has been verified. You can now download verified videos and facts, and join the discussions.')],
                    route('portal.login'), __('Sign in to the portal')],
                'rejected' => [__('About your IT Wing registration'), __('Your registration was not approved'),
                    [__('The IT Wing could not approve your registration. If you think this is a mistake, contact your district IT Wing coordinator.')], null, null],
                'suspended' => [__('Your IT Wing account is suspended'), __('Your account is suspended'),
                    [__('Your access to the IT Wing portal has been paused. Contact your district IT Wing coordinator to know more.')], null, null],
            ][$c->status];

            return new Notice($content[0], $content[1], $content[2], $content[3], $content[4], $c->status_note ? __('Note from the IT Wing').': '.$c->status_note : null);
        }, 'ta');
    }

    public static function suggestionReply(Suggestion $s): void
    {
        $c = $s->cadre;
        if (! $c || ! $s->reply) {
            return;
        }
        Push::suggestionReply($s);
        Mailer::send('suggestion_reply', $c->email, fn () => new Notice(
            __('The IT Wing replied to your suggestion'),
            $s->subject,
            [__('Reply from the IT Wing').':', $s->reply],
            route('portal.suggestions'), __('Open my suggestions')), 'ta');
    }

    public static function passwordReset(Cadre $c, string $url): void
    {
        Mailer::send('password_reset', $c->email, fn () => new Notice(
            __('Reset your IT Wing password'),
            __('Reset your password'),
            [__('Someone asked to reset the password for your IT Wing account. Tap the button to choose a new password. The link works for 60 minutes.'),
             __('If it was not you, ignore this email. Your password stays the same.')],
            $url, __('Choose a new password')));
    }

    /* ---------- staff alerts (in English, like the CMS) ---------- */

    public static function adminNewCadre(Cadre $c): void
    {
        Push::staff('staff_new_cadre', 'New cadre: '.$c->name, trim($c->phone.' · '.$c->district, ' ·'), route('admin.cadres.index', ['status' => 'pending']));
        Mailer::send('admin_new_cadre', Mailer::adminAddress(), fn () => new Notice(
            'New cadre waiting for verification: '.$c->name,
            'A new cadre registered',
            ["{$c->name} · {$c->phone}".($c->email ? " · {$c->email}" : '')."\nDistrict: {$c->district}", 'Open the CMS to verify or reject the registration.'],
            route('admin.cadres.index', ['status' => 'pending']), 'Review cadres'), 'en');
    }

    public static function adminNewMessage(Message $m): void
    {
        $kind = $m->type === 'join' ? 'join request' : 'message';
        Push::staff('staff_new_message', "New $kind from {$m->name}", \Illuminate\Support\Str::limit((string) ($m->subject ?: $m->message), 160), route('admin.messages.show', $m));
        Mailer::send('admin_new_message', Mailer::adminAddress(), fn () => new Notice(
            "New $kind from {$m->name}",
            "New $kind from the website",
            array_values(array_filter([
                trim("{$m->name}".($m->phone ? " · {$m->phone}" : '').($m->email ? " · {$m->email}" : '').($m->district ? "\nDistrict: {$m->district}" : '')),
                $m->subject ? 'Subject: '.$m->subject : null,
                $m->message,
            ])),
            route('admin.messages.show', $m), 'Open in the CMS'), 'en');
    }

    public static function adminNewSuggestion(Suggestion $s): void
    {
        Push::staff('staff_new_suggestion', 'New suggestion: '.$s->subject, \Illuminate\Support\Str::limit($s->message, 160), route('admin.suggestions.show', $s));
        Mailer::send('admin_new_suggestion', Mailer::adminAddress(), fn () => new Notice(
            'New suggestion: '.$s->subject,
            'A cadre sent a suggestion',
            [($s->cadre?->name ?? 'A cadre').' · '.(Portal::SUGGESTION_TOPICS[$s->topic] ?? $s->topic), $s->message],
            route('admin.suggestions.show', $s), 'Open in the CMS'), 'en');
    }
}
