<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->unsignedInteger('gutenberg_id')->nullable()->after('source_url');
            $table->boolean('is_public_domain')->default(false)->after('gutenberg_id');
            $table->boolean('featured')->default(false)->after('is_public_domain');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['gutenberg_id', 'is_public_domain', 'featured']);
        });
    }
};
