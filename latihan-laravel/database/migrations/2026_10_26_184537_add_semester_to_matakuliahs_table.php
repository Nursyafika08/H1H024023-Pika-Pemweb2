<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    if (! Schema::hasColumn('matakuliahs', 'semester')) {
        Schema::table('matakuliahs', function (Blueprint $table) {
            $table->unsignedTinyInteger('semester')->after('sks');
        });
    }
}

    public function down(): void
    {
        Schema::table('matakuliahs', function (Blueprint $table) {
            $table->dropColumn('semester');
        });
    }
};
