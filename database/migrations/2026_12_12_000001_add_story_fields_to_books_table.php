<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->text('introduction')->nullable()->after('synopsis');
            $table->longText('full_story')->nullable()->after('introduction');
            $table->string('source_url')->nullable()->after('full_story');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['introduction', 'full_story', 'source_url']);
        });
    }
};
