<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DenunciaController;

Route::get('/denuncia', function () {
    return view('denuncia');
});

Route::get('/denuncia', [DenunciaController::class, 'denuncia']);

Route::post('/denuncia', [DenunciaController::class, 'enviar'])->name('denuncia.enviar');
