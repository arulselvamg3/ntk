<?php

namespace App\Support;

/**
 * Fixed lists used by the IT Wing portal. Labels are English keys; views pass them through __()
 * so they appear in Tamil (see lang/ta.json).
 */
class Portal
{
    /** Cadre registration status. Only "verified" cadres get into the portal. */
    public const STATUSES = [
        'pending' => 'Waiting for verification',
        'verified' => 'Verified',
        'rejected' => 'Not approved',
        'suspended' => 'Suspended',
    ];

    /**
     * Portal roles, lowest first. Each level can do everything the levels below it can.
     *  member    – library, knowledge base, forum, suggestions
     *  creator   – also "creator" resources (raw footage, project files), and a Creator badge
     *  moderator – also pins, locks and hides forum posts and handles flags in the portal
     */
    public const LEVELS = [
        'member' => 'Member',
        'creator' => 'Content creator',
        'moderator' => 'Moderator',
    ];

    public const KINDS = [
        'video' => ['Video', 'play'],
        'image' => ['Image', 'image'],
        'document' => ['Document', 'read'],
        'audio' => ['Audio', 'mic'],
    ];

    public const KB_TYPES = [
        'ideology' => ['Ideology & principles', 'quote'],
        'governance' => ['Governance model', 'govern'],
        'solution' => ['Problem & solution', 'check'],
        'factcheck' => ['Fact check', 'shield'],
    ];

    public const VERDICTS = [
        'true' => ['True', '#18a04f'],
        'false' => ['False', '#e3241b'],
        'misleading' => ['Misleading', '#e08e00'],
        'unproven' => ['Not proven', '#6b7280'],
    ];

    public const SUGGESTION_TOPICS = [
        'content' => 'Content & resources',
        'policy' => 'Policy & ideas',
        'portal' => 'This portal',
        'organisation' => 'Organisation',
        'other' => 'Other',
    ];

    public const SUGGESTION_STATUSES = [
        'new' => 'Received',
        'reviewing' => 'Being reviewed',
        'accepted' => 'Accepted',
        'done' => 'Done',
        'closed' => 'Closed',
    ];

    public static function levelRank(?string $level): int
    {
        $i = array_search($level, array_keys(self::LEVELS), true);

        return $i === false ? 0 : $i;
    }

    /** Which platform a shared link points to: [label, icon]. */
    public static function platform(?string $url): ?array
    {
        if (! $url) {
            return null;
        }
        $host = strtolower(preg_replace('/^www\.|^m\./', '', (string) parse_url($url, PHP_URL_HOST)));

        return match (true) {
            str_contains($host, 'youtube.com') || $host === 'youtu.be' => ['YouTube', 'youtube'],
            str_contains($host, 'instagram.com') => ['Instagram', 'instagram'],
            str_contains($host, 'facebook.com') || $host === 'fb.watch' => ['Facebook', 'facebook'],
            $host === 'x.com' || str_contains($host, 'twitter.com') => ['X', 'twitter'],
            default => [$host ?: 'Link', 'external'],
        };
    }

    /**
     * "Label | https://…" lines → [['label' => …, 'url' => …|null], …].
     * A line that is only a link uses the link as its label; only http(s) links are kept.
     */
    public static function sources(?string $text): array
    {
        $out = [];
        foreach (preg_split('/\r?\n/', (string) $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            [$label, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, null);
            if ($url === null && preg_match('#^https?://#i', $label)) {
                [$label, $url] = [$label, $label];
            }
            $out[] = ['label' => $label, 'url' => ($url && preg_match('#^https?://#i', $url)) ? $url : null];
        }

        return $out;
    }

    /** Countries for cadres who live abroad: where most Tamils live first, then the rest A–Z. */
    public const COUNTRIES = [
        'Sri Lanka', 'Malaysia', 'Singapore', 'United Arab Emirates', 'Saudi Arabia', 'Qatar', 'Kuwait', 'Oman', 'Bahrain',
        'United Kingdom', 'Canada', 'United States', 'Australia', 'France', 'Germany', 'Switzerland', 'Mauritius', 'South Africa',
        'Austria', 'Bangladesh', 'Belgium', 'Brunei', 'China', 'Denmark', 'Fiji', 'Finland', 'Hong Kong', 'Indonesia', 'Ireland', 'Israel',
        'Italy', 'Japan', 'Jordan', 'Kenya', 'Maldives', 'Myanmar', 'Nepal', 'Netherlands', 'New Zealand', 'Nigeria', 'Norway', 'Philippines',
        'Poland', 'Portugal', 'Réunion', 'Russia', 'Seychelles', 'South Korea', 'Spain', 'Sweden', 'Thailand', 'Turkey', 'Vietnam', 'Other country',
    ];

    /**
     * Where a cadre lives, from a register / profile / admin form: Tamil Nadu (district required) or abroad (country required,
     * native district optional). Also tidies the mobile number, which is optional. Returns the validated fields.
     */
    public static function placeAndPhone(\Illuminate\Http\Request $request, ?int $ignoreId = null, bool $districtRequired = true): array
    {
        $abroad = $request->input('lives') === 'abroad';
        $phone = \App\Http\Controllers\Portal\AuthController::normalisePhone($request->input('phone'));
        $request->merge(['phone' => $phone !== '' ? $phone : null]);

        $d = $request->validate([
            'lives' => 'nullable|in:tn,abroad',
            'phone' => ['nullable', $abroad ? 'digits_between:6,15' : 'digits_between:10,15', \Illuminate\Validation\Rule::unique('cadres', 'phone')->ignore($ignoreId)],
            'country' => [$abroad ? 'required' : 'nullable', \Illuminate\Validation\Rule::in(self::COUNTRIES)],
            'district' => [$abroad || ! $districtRequired ? 'nullable' : 'required', \Illuminate\Validation\Rule::in(self::districts())],
        ], [
            'phone.unique' => __('This mobile number is already registered. Please sign in.'),
            'phone.digits_between' => __('Please check the mobile number.'),
            'country.required' => __('Please choose the country you live in.'),
        ]);
        unset($d['lives']);
        if (! $abroad) {
            $d['country'] = null;
        }

        return $d;
    }

    public static function districts(): array
    {
        return ['Ariyalur', 'Chengalpattu', 'Chennai', 'Coimbatore', 'Cuddalore', 'Dharmapuri', 'Dindigul', 'Erode', 'Kallakurichi',
            'Kancheepuram', 'Kanyakumari', 'Karur', 'Krishnagiri', 'Madurai', 'Mayiladuthurai', 'Nagapattinam', 'Namakkal', 'Nilgiris',
            'Perambalur', 'Pudukkottai', 'Ramanathapuram', 'Ranipet', 'Salem', 'Sivaganga', 'Tenkasi', 'Thanjavur', 'Theni', 'Thoothukudi',
            'Tiruchirappalli', 'Tirunelveli', 'Tirupathur', 'Tiruppur', 'Tiruvallur', 'Tiruvannamalai', 'Tiruvarur', 'Vellore',
            'Viluppuram', 'Virudhunagar', 'Puducherry', 'Outside Tamil Nadu'];
    }

    public static function fileSize(?int $bytes): string
    {
        if (! $bytes) {
            return '';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = (int) min(3, floor(log($bytes, 1024)));

        return round($bytes / (1024 ** $i), $i ? 1 : 0).' '.$units[$i];
    }
}
