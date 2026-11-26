<?php

use  Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\StatusController;
use App\Http\Controllers\Api\V1\ServicoController;

Route::prefix('v1')->group(function (){
    // status da api
    Route::get('/status', [StatusController::class, 'index']);

    //Serviços
    Route::get('/servico',[ServicoController::class, 'index']);
});