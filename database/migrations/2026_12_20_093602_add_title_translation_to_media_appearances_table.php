<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A title is entered in the language it was published in; this holds its translation
 * so the card reads in the visitor's language on the other half of the site.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_appearances', function (Blueprint $table) {
            $table->string('title_translation', 500)->nullable()->after('title_language');
        });
    }

    public function down(): void
    {
        Schema::table('media_appearances', function (Blueprint $table) {
            $table->dropColumn('title_translation');
        });
    }
};
