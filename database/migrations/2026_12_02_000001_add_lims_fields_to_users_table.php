<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('puesto', 120)->default('Técnico en Calibración')->after('email');
            $table->string('rol', 30)->default('TECNICO')->after('puesto');
            $table->text('firma_digital_url')->nullable()->after('rol');
            $table->boolean('activo')->default(true)->after('firma_digital_url');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['puesto', 'rol', 'firma_digital_url', 'activo']);
        });
    }
};
