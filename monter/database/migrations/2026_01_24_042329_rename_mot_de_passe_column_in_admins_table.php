<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->renameColumn('mot de passe', 'mot_de_passe'); // pas d'espace !
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->renameColumn('mot_de_passe', 'mot de passe');
        });
    }
};
