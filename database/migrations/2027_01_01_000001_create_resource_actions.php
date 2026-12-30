<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * What each cadre did with each library item: opened it, shared it (per app), posted their own reel from it.
     * One row per cadre, item, action and app, so counts are "how many cadres", not "how many clicks".
     */
    public function up(): void
    {
        Schema::create('resource_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cadre_id')->constrained()->cascadeOnDelete();
            $table->string('action', 10);                 // open | share | post
            $table->string('platform', 20)->default('');  // for share: whatsapp, facebook, x, telegram, copy, phone
            $table->timestamp('created_at')->nullable();
            $table->unique(['resource_id', 'cadre_id', 'action', 'platform'], 'resource_actions_once');
            $table->index(['cadre_id', 'action']);
        });

        // Count what already happened: past downloads as "opened", past posts made from an item as "posted".
        DB::table('resource_actions')->insertOrIgnore(
            DB::table('resource_downloads')->whereNotNull('cadre_id')
                ->selectRaw("resource_id, cadre_id, 'open' as action, '' as platform, MIN(created_at) as created_at")
                ->groupBy('resource_id', 'cadre_id')->get()->map(fn ($r) => (array) $r)->all()
        );
        DB::table('resource_actions')->insertOrIgnore(
            DB::table('forum_threads')->whereNotNull('resource_id')->whereNotNull('cadre_id')
                ->selectRaw("resource_id, cadre_id, 'post' as action, '' as platform, MIN(created_at) as created_at")
                ->groupBy('resource_id', 'cadre_id')->get()->map(fn ($r) => (array) $r)->all()
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_actions');
    }
};
