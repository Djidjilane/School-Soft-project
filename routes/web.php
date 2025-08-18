<?php

use App\Http\Controllers\ECUEController;
use App\Http\Controllers\EtudiantsController;
use App\Http\Controllers\FormationControlller;
use App\Http\Controllers\UE_ECUEController;
use App\Http\Controllers\UEController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('formation', FormationControlller::class);
Route::resource('ue', UEController::class);
Route::resource('etudiant', EtudiantsController::class);

Route::resource('ecue', ECUEController::class);
Route::get('/ue/{id}/ecues', [UEController::class, 'ecues'])->name('ue.ecues');

Route::resource('ue_ecue', UE_ECUEController::class);
Route::post('/ue_ecue/save/{id}', [UE_ECUEController::class, 'save'])->name('ue_ecue.save');
Route::get('/ue_ecue/associe/{id}', [UE_ECUEController::class, 'creer'])->name('ue_ecue.associe');
