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
        Schema::table('users', function (Blueprint $table) {
            //rename kolom id
            $table->renameColumn('id', 'npm');

            //rename kolom name
            $table->renameColumn('name', 'username');

            //tambah kolom baru firstname & lastname
            $table->string('first_name')->after('username');
            $table->string('last_name')->after('first_name');   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // kembalikan nama kolom yang di rename ke nama semula
            $table->renameColumn('npm', 'id');
            $table->renameColumn('username', 'name');

            // hapus kolom yang ditambahkan
            $table->dropColumn(['first_name', 'last_name']);
        });
    }
};
