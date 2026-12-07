<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('subtitle')->nullable()->after('title');
            $table->string('language', 2)->default('sl')->after('isbn');
            $table->unsignedTinyInteger('copies')->default(1)->after('pages');
            $table->dropColumn('price');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->decimal('price', 8, 2)->default(0)->after('pages');
            $table->dropColumn(['subtitle', 'language', 'copies']);
        });
    }
};
