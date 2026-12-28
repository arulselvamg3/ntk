<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tamil-language versions of content + readable documents and audio for schemes. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schemes', function (Blueprint $t) {
            $t->text('summary_ta')->nullable()->after('summary');
            $t->longText('body_ta')->nullable()->after('body');
            $t->text('benefits_ta')->nullable()->after('benefits');
            $t->string('who_benefits')->nullable()->after('benefits_ta'); // comma list of audience keys
            $t->string('document')->nullable()->after('image');           // PDF to read/download
            $t->string('audio')->nullable()->after('document');           // recorded explanation (mp3)
        });

        Schema::table('videos', function (Blueprint $t) {
            $t->foreignId('category_id')->nullable()->after('scheme_id')->constrained()->nullOnDelete();
            $t->text('description_ta')->nullable()->after('description');
            $t->text('solutions_ta')->nullable()->after('solutions');
        });

        Schema::table('pages', function (Blueprint $t) {
            $t->string('title_ta')->nullable()->after('title');
            $t->longText('content_ta')->nullable()->after('content');
        });

        Schema::table('leaders', function (Blueprint $t) {
            $t->string('designation_ta')->nullable()->after('designation');
            $t->text('bio_ta')->nullable()->after('bio');
            $t->string('quote')->nullable()->after('bio_ta');
        });

        Schema::table('gallery_images', function (Blueprint $t) {
            $t->foreignId('category_id')->nullable()->after('scheme_id')->constrained()->nullOnDelete();
        });

        Schema::table('albums', function (Blueprint $t) {
            $t->string('title_ta')->nullable()->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('schemes', fn (Blueprint $t) => $t->dropColumn(['summary_ta', 'body_ta', 'benefits_ta', 'who_benefits', 'document', 'audio']));
        Schema::table('videos', function (Blueprint $t) {
            $t->dropConstrainedForeignId('category_id');
            $t->dropColumn(['description_ta', 'solutions_ta']);
        });
        Schema::table('gallery_images', fn (Blueprint $t) => $t->dropConstrainedForeignId('category_id'));
        Schema::table('pages', fn (Blueprint $t) => $t->dropColumn(['title_ta', 'content_ta']));
        Schema::table('leaders', fn (Blueprint $t) => $t->dropColumn(['designation_ta', 'bio_ta', 'quote']));
        Schema::table('albums', fn (Blueprint $t) => $t->dropColumn(['title_ta']));
    }
};
