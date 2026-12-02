<?php

use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\EtlMigrationController;
use App\Http\Controllers\LimsWorkbenchController;
use Illuminate\Support\Facades\Route;

// Mesa de Trabajo LIMS Enjoy Safety (Prototipo 1 conectado a BD real)
Route::get('/', [LimsWorkbenchController::class, 'index'])->name('lims.workbench');
Route::get('/ordenes/{folio}', [LimsWorkbenchController::class, 'index'])->name('lims.orden');
Route::post('/api/ordenes/{folio}/save', [LimsWorkbenchController::class, 'save'])->name('lims.orden.save');
Route::post('/api/ordenes/{folio}/lock', [LimsWorkbenchController::class, 'toggleLock'])->name('lims.orden.lock');
Route::post('/api/ordenes/{folio}/evidencia', [LimsWorkbenchController::class, 'uploadEvidence'])->name('lims.orden.evidencia');
Route::delete('/api/ordenes/{folio}/evidencia/{evidencia}', [LimsWorkbenchController::class, 'deleteEvidence'])->name('lims.orden.evidencia.delete');

// Asistente ETL de Migración BD1 y BD2 (Prototipo 3 conectado a BD real)
Route::get('/etl', [EtlMigrationController::class, 'index'])->name('lims.etl');
Route::post('/api/etl/import', [EtlMigrationController::class, 'import'])->name('lims.etl.import');

// Portal Público de Verificación QR de Certificados FM78.1_0
Route::get('/verify/{folio}', [CertificateVerificationController::class, 'verify'])->name('lims.verify');
