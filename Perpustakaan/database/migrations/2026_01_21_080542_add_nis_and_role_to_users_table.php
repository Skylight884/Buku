<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'nis')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nis')->unique()->nullable();
            });
        }
        
        if (!Schema::hasColumn('users', 'kelas')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('kelas')->nullable();
            });
        }
        
        if (!Schema::hasColumn('users', 'jurusan')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('jurusan')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('users', 'nis')) $columns[] = 'nis';
            if (Schema::hasColumn('users', 'kelas')) $columns[] = 'kelas';
            if (Schema::hasColumn('users', 'jurusan')) $columns[] = 'jurusan';
            
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
