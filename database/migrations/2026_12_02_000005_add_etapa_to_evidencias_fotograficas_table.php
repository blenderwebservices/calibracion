<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evidencias_fotograficas', function (Blueprint $table) {
            $table->foreignId('orden_id')->nullable()->after('id')->constrained('ordenes_servicio')->cascadeOnDelete();
            $table->string('etapa', 20)->default('RECEPCION')->after('checklist_id')->index(); // RECEPCION | DIAGNOSTICO
        });

        // Sincronizar orden_id en evidencias existentes (si las hubiera)
        $rows = DB::table('evidencias_fotograficas')
            ->join('checklists_recepcion', 'evidencias_fotograficas.checklist_id', '=', 'checklists_recepcion.id')
            ->select('evidencias_fotograficas.id', 'checklists_recepcion.orden_id')
            ->get();

        foreach ($rows as $r) {
            DB::table('evidencias_fotograficas')
                ->where('id', $r->id)
                ->update(['orden_id' => $r->orden_id]);
        }
    }

    public function down(): void
    {
        Schema::table('evidencias_fotograficas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('orden_id');
            $table->dropColumn('etapa');
        });
    }
};
