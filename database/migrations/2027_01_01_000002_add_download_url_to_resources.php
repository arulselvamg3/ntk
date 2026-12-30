<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** A second link: the original file to download (Google Drive), apart from the watch link (YouTube / Instagram). */
    public function up(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            $table->string('download_url')->nullable()->after('external_url');
        });
    }

    public function down(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            $table->dropColumn('download_url');
        });
    }
};
