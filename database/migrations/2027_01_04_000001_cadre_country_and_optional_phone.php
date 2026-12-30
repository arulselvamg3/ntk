<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Mobile number becomes optional (email is the sign-in); cadres living abroad give their country. Empty country = Tamil Nadu / India. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cadres', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->change();
            $table->string('country', 80)->nullable()->after('district');
        });
    }

    public function down(): void
    {
        Schema::table('cadres', function (Blueprint $table) {
            $table->dropColumn('country');
        });
    }
};
