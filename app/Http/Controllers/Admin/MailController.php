<?php

namespace App\Http\Controllers\Admin;

use App\Mail\Notice;
use App\Models\MailLog;
use App\Models\Setting;
use App\Support\Mailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

/** Admin > Email (SMTP): server details, master switch, per-email switches, test email and the send log. */
class MailController extends AdminController
{
    public function index(Request $request)
    {
        $logs = MailLog::query()
            ->when(in_array($request->status, ['sent', 'failed'], true), fn ($q) => $q->where('status', $request->status))
            ->latest('id')->paginate(25)->withQueryString();

        return view('admin.mail.index', [
            's' => Setting::all_cached(),
            'hasPassword' => (bool) Mailer::password(),
            'logs' => $logs,
            'ready' => Mailer::on(),
        ]);
    }

    public function update(Request $request)
    {
        $d = $request->validate([
            'mail_host' => 'nullable|string|max:190',
            'mail_port' => 'nullable|integer|min:1|max:65535',
            'mail_encryption' => 'required|in:tls,ssl,none',
            'mail_username' => 'nullable|string|max:190',
            'mail_password' => 'nullable|string|max:500',
            'mail_from_address' => 'nullable|email|max:190',
            'mail_from_name' => 'nullable|string|max:120',
            'mail_admin_to' => 'nullable|email|max:190',
        ]);
        $enabled = $request->boolean('mail_enabled');
        if ($enabled && (! $d['mail_host'] || ! $d['mail_from_address'])) {
            return back()->withInput()->withErrors(['mail_host' => 'To switch email on, fill in the SMTP host and the "From" address.']);
        }

        // Keep the saved password unless a new one is typed, or "remove" is ticked.
        if ($request->boolean('mail_password_clear')) {
            $d['mail_password'] = '';
        } elseif (filled($d['mail_password'])) {
            $d['mail_password'] = Crypt::encryptString($d['mail_password']);
        } else {
            unset($d['mail_password']);
        }

        $d['mail_enabled'] = $enabled ? '1' : '0';
        foreach (array_keys(Mailer::TYPES) as $type) {
            $d['mail_t_'.$type] = $request->boolean('t_'.$type) ? '1' : '0';
        }
        Setting::put($d);

        return back()->with('success', $enabled ? 'Email settings saved. Email is ON.' : 'Email settings saved. Email is OFF, so nothing will be sent.');
    }

    /** Send a test email with the saved settings (works even before the per-email switches are set). */
    public function test(Request $request)
    {
        $to = $request->validate(['to' => 'required|email'])['to'];
        if (! Mailer::on()) {
            return back()->withErrors(['to' => 'Switch email on and save the settings first.']);
        }
        $ok = Mailer::send('test', $to, fn () => new Notice('Test email from the NTK website', 'Email is working',
            ['If you can read this, the SMTP settings are correct and the website can send emails.'],
            url('/'), 'Open the website'), 'en', force: true);

        return $ok
            ? back()->with('success', "Test email sent to $to. Check the inbox (and the spam folder).")
            : back()->withErrors(['to' => 'Sending failed: '.(MailLog::latest('id')->value('error') ?: 'unknown error')]);
    }
}
