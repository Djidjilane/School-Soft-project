<?php

use App\Http\Controllers\ECUEController;
use App\Http\Controllers\EtudiantsController;
use App\Http\Controllers\FormationControlller;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UE_ECUEController;
use App\Http\Controllers\UEController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index');
});

Route::get('/dashboard', function () {
    return view('logpage');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});






Route::middleware(['auth'])->group(function () {
    Route::resource('formation', FormationControlller::class);
    Route::resource('ue', UEController::class);
    Route::resource('etudiant', EtudiantsController::class);
    Route::resource('ecue', ECUEController::class);
    Route::get('/ues/{formation}', [NoteController::class, 'getUes'])->name('notes.ues');
    Route::get('/ecues/{ueId}', [NoteController::class, 'getEcues'])->name('notes.ecues');
    //liste ecue de ue
    Route::get('/ue/{id}/ecues', [UEController::class, 'ecues'])->name('ue.ecues');
    Route::resource('ue_ecue', UE_ECUEController::class);
    
    //créér ecue d'une ue donné
    Route::post('/ue_ecue/save/{id}', [UE_ECUEController::class, 'save'])->name('ue_ecue.save');
    Route::get('/ue_ecue/associe/{id}', [UE_ECUEController::class, 'creer'])->name('ue_ecue.associe');
    
    //liste ue d'une formation
    Route::get('/formation/{id}/ue', [FormationControlller::class, 'liste_ue'])->name('formation.ue');
    
    //liste etudiant d'une formation
    Route::get('/formation/{id}/étudiant', [FormationControlller::class, 'liste_etudiant'])->name('formation.etudiant');
    
    //notés
    //Route::get('/ues/{formation}', [NoteController::class, 'getUes'])->name('notes.ues');
    //Route::get('/ecues/{ue}', [NoteController::class, 'getEcues'])->name('notes.ecues');

    Route::resource('notes', NoteController::class);
    
    /* Route pour la page de rattrapage*/
    Route::get('/note/rattrapage', [NoteController::class, 'showRattrapageForm'])->name('notes.rattrapage.form');
    Route::post('/note/rattrapage', [NoteController::class, 'storeRattrapage'])->name('notes.storeRattrapage');
    
    // Route pour récupérer les inscriptions
    Route::get('/inscription/export', [InscriptionController::class, 'exportIndex'])
->name('inscription.exportpdf');
    // Export direct depuis l'index

    Route::post('/verifier-eligibilite', [InscriptionController::class, 'verifierEligibilite'])->name('verifier.eligibilite');
    Route::resource('inscription', InscriptionController::class);
    
    Route::get('/notes/export/pdf', [NoteController::class, 'exportPDF'])->name('note.pdf');
    
    Route::get('/semestre', [NoteController::class, 'releveNotes'])->name('notes.semestre');
    Route::get('/pdf/semestre', [NoteController::class, 'semestreExportPdf'])->name('notes.semestrepdf');
    
    Route::get('/notes/annuel/pdf', [NoteController::class, 'annuelExportPdf'])->name('notes.annuel.pdf');
    
    Route::get('/etudiant/{idEtudiant}/releve/annuel/pdf', [NoteController::class, 'releveAnnuelEtudiantPdf'])
        ->name('etudiant.releve.annuel.pdf');
    
    Route::get('/etudiants/{id}/releve', [NoteController::class, 'releveEtudiant'])
        ->name('etudiant.releve');
    
    Route::get('/pdf/etudiants/{idEtudiant}', [NoteController::class, 'releveEtudiantPdf'])
        ->name('etudiant.releve.pdf');
    
    Route::get('/note/annuel', [NoteController::class, 'releveNotesAnnuel'])->name('notes.annuel');
    
    Route::get('/notes/etudiant/{id}/annuel', [NoteController::class, 'detailEtudiantAnnuel'])->name('notes.etudiant.annuel');
    
    //reprise
    Route::get('/note/reprise', [NoteController::class, 'reprise'])->name('notes.reprise');
    Route::post('/note/reprise', [NoteController::class, 'storeReprise'])->name('notes.storeReprise');
});

// Routes publiques (accessibles sans connexion)

// Routes d'authentification de Breeze (gardez-les en dehors du middleware)
require __DIR__.'/auth.php';