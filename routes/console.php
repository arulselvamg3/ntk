<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Get the pictures of Feed posts that do not have one yet (Instagram, Facebook, X…). Run after deploys; safe to repeat.
Artisan::command('feed:thumbs {--limit=40} {--retry : also try again the ones that failed before}', function () {
    $q = \App\Models\ForumThread::whereNotNull('link_url')
        ->where(fn ($w) => $w->whereNull('link_image')->when($this->option('retry'), fn ($r) => $r->orWhere('link_image', '-')))
        ->latest('id')->limit((int) $this->option('limit'));
    $ok = $skip = $fail = 0;
    foreach ($q->get() as $t) {
        if (\App\Support\YouTube::id($t->link_url)) {
            $skip++;
            continue;
        }
        \App\Support\LinkPreview::grab($t) ? $ok++ : $fail++;
        $this->line(($t->link_image !== '-' ? 'OK   ' : 'NONE ').$t->link_url);
    }
    $this->info("Saved $ok, no picture $fail, YouTube (not needed) $skip");
})->purpose('Save the pictures of Feed posts');
