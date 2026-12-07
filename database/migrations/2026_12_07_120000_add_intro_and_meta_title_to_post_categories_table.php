<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('post_categories', function (Blueprint $table) {
            // A category with an intro is a real landing page: it is indexed and
            // listed in the sitemap. Without one it stays a thin, noindex listing.
            $table->string('meta_title')->nullable()->after('slug');
            $table->text('intro')->nullable()->after('meta_description');
        });
    }

    public function down(): void
    {
        Schema::table('post_categories', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'intro']);
        });
    }
};
