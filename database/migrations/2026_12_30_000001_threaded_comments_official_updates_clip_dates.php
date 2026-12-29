<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Forum v2:
 *  - threaded comments (a reply can answer another reply);
 *  - official boards where the IT Wing posts daily updates from the CMS (cadres comment);
 *  - a date for every library clip, used by the video calendar;
 *  - the "support" (like) button is removed — the forum is for discussion only.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forum_replies', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('thread_id')->constrained('forum_replies')->cascadeOnDelete();
            $table->timestamp('removed_at')->nullable()->after('is_hidden'); // author removed it but others replied under it
            $table->dropColumn('like_count');
        });

        Schema::table('forum_threads', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('cadre_id')->constrained('users')->nullOnDelete(); // official posts by CMS users
            $table->string('image')->nullable()->after('link_url');
            $table->dropColumn('like_count');
        });

        Schema::table('forum_boards', function (Blueprint $table) {
            $table->boolean('is_official')->default(false)->after('is_locked');
        });

        Schema::table('resources', function (Blueprint $table) {
            $table->date('clip_date')->nullable()->after('kind')->index(); // the day the clip belongs to (event / release)
        });
        DB::table('resources')->whereNull('clip_date')->update(['clip_date' => DB::raw('DATE(created_at)')]);

        Schema::dropIfExists('forum_likes');
    }

    public function down(): void
    {
        Schema::create('forum_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadre_id')->constrained()->cascadeOnDelete();
            $table->morphs('likeable');
            $table->timestamp('created_at')->nullable();
            $table->unique(['cadre_id', 'likeable_type', 'likeable_id']);
        });
        Schema::table('resources', fn (Blueprint $t) => $t->dropColumn('clip_date'));
        Schema::table('forum_boards', fn (Blueprint $t) => $t->dropColumn('is_official'));
        Schema::table('forum_threads', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('image');
            $table->unsignedInteger('like_count')->default(0);
        });
        Schema::table('forum_replies', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn('removed_at');
            $table->unsignedInteger('like_count')->default(0);
        });
    }
};
