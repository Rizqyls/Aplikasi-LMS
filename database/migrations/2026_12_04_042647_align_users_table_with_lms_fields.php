<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->renameColumn('nomor_induk', 'identity_number');
        $table->renameColumn('program_studi', 'study_program');
        $table->string('phone', 20)->nullable();
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->renameColumn('identity_number', 'nomor_induk');
        $table->renameColumn('study_program', 'program_studi');
        $table->dropColumn('phone');
    });
}
};
