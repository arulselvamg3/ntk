<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * IT Wing portal: registered cadres, the verified resource library, the policy knowledge base,
 * announcements, the discussion forum and the suggestion box.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Cadres sign in to /portal. They are separate from CMS users and can never open /admin.
        Schema::create('cadres', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20)->unique();
            $table->string('email')->nullable()->unique();
            $table->string('district', 100)->nullable();
            $table->string('constituency', 120)->nullable();
            $table->string('member_id', 60)->nullable();      // party membership number, if they have one
            $table->string('about', 500)->nullable();          // what they can do: editing, voice-over, design…
            $table->json('socials')->nullable();               // {youtube, instagram, facebook, x}
            $table->string('password');
            $table->string('status', 20)->default('pending')->index(); // pending | verified | rejected | suspended
            $table->string('level', 20)->default('member');    // member | creator | moderator
            $table->string('status_note', 500)->nullable();    // shown to the cadre (e.g. why rejected)
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Verified material the IT Wing hands out to cadres for reels, shorts and posts.
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20)->default('video');      // video | image | document | audio
            $table->string('title');
            $table->string('title_ta')->nullable();
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->text('description')->nullable();
            $table->text('description_ta')->nullable();
            $table->text('usage_notes')->nullable();           // how to use it: talking points, do / don't
            $table->text('usage_notes_ta')->nullable();
            $table->text('sources')->nullable();               // one per line: "Label | https://…"
            $table->string('file_path')->nullable();           // private disk: only signed-in cadres can download
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('external_url')->nullable();        // Drive / YouTube / Telegram link for big files
            $table->string('thumbnail')->nullable();           // public disk
            $table->string('min_level', 20)->default('member');
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('download_count')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('resource_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cadre_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->nullable();
        });

        // Ideology, governance models, solutions and fact-checks — each with facts and references.
        Schema::create('kb_articles', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('solution');   // ideology | governance | solution | factcheck
            $table->string('title');
            $table->string('title_ta')->nullable();
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->text('summary')->nullable();
            $table->text('summary_ta')->nullable();
            $table->longText('body')->nullable();
            $table->longText('body_ta')->nullable();
            $table->text('key_facts')->nullable();             // one per line
            $table->text('key_facts_ta')->nullable();
            $table->text('sources')->nullable();               // one per line: "Label | https://…"
            $table->string('claim', 500)->nullable();          // fact-checks: the claim being checked
            $table->string('claim_ta', 500)->nullable();
            $table->string('verdict', 20)->nullable();         // true | false | misleading | unproven
            $table->date('reviewed_on')->nullable();
            $table->boolean('is_public')->default(true);       // false = cadres only
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_ta')->nullable();
            $table->text('body')->nullable();
            $table->text('body_ta')->nullable();
            $table->string('link_url')->nullable();
            $table->foreignId('resource_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_published')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('forum_boards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ta')->nullable();
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->string('description_ta')->nullable();
            $table->string('icon', 30)->default('people');
            $table->boolean('wants_link')->default(false);     // "share your work" boards ask for the published link
            $table->boolean('is_locked')->default(false);      // only moderators can start threads
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('forum_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained('forum_boards')->cascadeOnDelete();
            $table->foreignId('cadre_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('resource_id')->nullable()->constrained()->nullOnDelete(); // the resource the work was made from
            $table->string('title');
            $table->text('body');
            $table->string('link_url')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_locked')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->unsignedInteger('reply_count')->default(0);
            $table->unsignedInteger('like_count')->default(0);
            $table->timestamp('last_activity_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('forum_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thread_id')->constrained('forum_threads')->cascadeOnDelete();
            $table->foreignId('cadre_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->boolean('is_hidden')->default(false);
            $table->unsignedInteger('like_count')->default(0);
            $table->timestamps();
        });

        // "Support" on a thread or reply, and flags sent to moderators.
        Schema::create('forum_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadre_id')->constrained()->cascadeOnDelete();
            $table->morphs('likeable');
            $table->timestamp('created_at')->nullable();
            $table->unique(['cadre_id', 'likeable_type', 'likeable_id']);
        });

        Schema::create('forum_flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadre_id')->nullable()->constrained()->nullOnDelete();
            $table->morphs('flaggable');
            $table->string('reason', 300);
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadre_id')->nullable()->constrained()->nullOnDelete();
            $table->string('topic', 30)->default('other');     // content | policy | portal | organisation | other
            $table->string('subject');
            $table->text('message');
            $table->string('status', 20)->default('new')->index(); // new | reviewing | accepted | done | closed
            $table->text('reply')->nullable();
            $table->foreignId('replied_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['suggestions', 'forum_flags', 'forum_likes', 'forum_replies', 'forum_threads', 'forum_boards',
            'announcements', 'kb_articles', 'resource_downloads', 'resources', 'cadres'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
