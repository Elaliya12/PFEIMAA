<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EtudiantAuthController;
use App\Http\Controllers\AdministrateurController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\SoutenanceController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\Etudiant\DashboardController as EtudiantDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DemandeController as AdminDemandeController;
use App\Http\Controllers\Admin\SoutenanceController as AdminSoutenanceController;
use App\Http\Controllers\Auth\EncadrantAuthController;
use App\Http\Controllers\EncadrantController;
use App\Http\Controllers\Etudiant\EtudiantNotificationController;

/*
|--------------------------------------------------------------------------
| Routes Web
|--------------------------------------------------------------------------
|
| Ici, vous pouvez enregistrer les routes web pour votre application. Ces
| routes sont chargées par le RouteServiceProvider dans un groupe qui
| contient le middleware "web".
*/

Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/etudiant/login', [EtudiantAuthController::class, 'showLoginForm'])->name('etudiant.login');
Route::post('/etudiant/login', [EtudiantAuthController::class, 'login'])->name('etudiant.login.submit');
Route::post('/etudiant/logout', [EtudiantAuthController::class, 'logout'])->name('etudiant.logout');
// Routes pour l'authentification des étudiants
Route::prefix('etudiant')->name('etudiant.')->group(function () {
    Route::middleware(['auth:etudiant'])->group(function () {
        Route::get('/dashboard', [EtudiantDashboardController::class, 'index'])->name('dashboard');
        Route::get('/demande', [DemandeController::class, 'index'])->name('demande');
        Route::get('/demande/create', [DemandeController::class, 'create'])->name('demande.create');
        Route::post('/demande', [DemandeController::class, 'store'])->name('demande.store');
        Route::get('/rapport', [RapportController::class, 'index'])->name('rapport');
        Route::get('/rapport/create', [RapportController::class, 'create'])->name('rapport.create');
        Route::post('/rapport', [RapportController::class, 'store'])->name('rapport.store');
        Route::get('/rapport/{id}/download', [RapportController::class, 'download'])->name('rapport.download');
        Route::get('/soutenance', [SoutenanceController::class, 'index'])->name('soutenance');
        Route::get('/notifications', [EtudiantNotificationController::class, 'index'])->name('notifications');
        Route::get('/rapport/{rapport}', [RapportController::class, 'show'])->name('rapport.show');
        Route::get('/rapport/{rapport_id}/comments', [RapportController::class, 'comments'])->name('rapport.comments'); // Nouvelle route
        // Routes pour le profil
        Route::get('/infos', [ProfileController::class, 'edit'])->name('infos');
        Route::put('/infos', [ProfileController::class, 'update'])->name('infos.update');
    });
});
// Routes pour les encadrants
Route::prefix('encadrant')->name('encadrant.')->group(function () {
    // Routes d'authentification
    Route::get('/login', [EncadrantController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [EncadrantController::class, 'login'])->name('login.submit');
    Route::post('/logout', [EncadrantController::class, 'logout'])->name('logout');

    // Routes protégées par le middleware d'authentification encadrant
    Route::middleware('auth:encadrant')->group(function () {
        Route::get('/dashboard', [EncadrantController::class, 'dashboard'])->name('dashboard');
        Route::get('/etudiants', [EncadrantController::class, 'mesEtudiants'])->name('etudiants.index');
        Route::get('/etudiants/{id}', [EncadrantController::class, 'showEtudiant'])->name('etudiants.show');
        Route::get('/rapports', [EncadrantController::class, 'rapports'])->name('rapports');
        Route::put('/rapports/{id}/valider', [EncadrantController::class, 'validerRapport'])->name('rapports.valider');
        Route::get('/rapports/{id}/download', [EncadrantController::class, 'downloadRapport'])->name('rapports.download');
        Route::get('/rapports/{id}/view', [EncadrantController::class, 'viewRapport'])->name('rapports.view');
        Route::get('/rapport/comments', [RapportController::class, 'comments'])->name('rapport.comments'); // Route renommée
        Route::post('/rapport/store-comment', [RapportController::class, 'storeComment'])->name('rapport.storeComment'); // Route pour ajouter un commentaire
        Route::get('/soutenances', [EncadrantController::class, 'soutenances'])->name('soutenances');
        Route::get('/soutenances/calendrier', [EncadrantController::class, 'calendrierSoutenances'])->name('soutenances.calendrier');
        Route::get('/contacter/{etudiant}', [EncadrantController::class, 'contacter'])->name('contacter');
        Route::post('/envoyer-message', [EncadrantController::class, 'envoyerMessage'])->name('envoyer-message');
    });
});
// Routes pour l'authentification admin
// Routes publiques pour l'authentification admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
});

// Routes protégées pour les administrateurs authentifiés
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Routes pour la gestion des conventions
    Route::get('/conventions', [AdministrateurController::class, 'conventions'])->name('conventions');
    Route::get('/conventions/create', [AdministrateurController::class, 'createConvention'])->name('conventions.create');
    Route::post('/conventions', [AdministrateurController::class, 'storeConvention'])->name('conventions.store');
    Route::get('/conventions/{id}/edit', [AdministrateurController::class, 'editConvention'])->name('conventions.edit');
    Route::put('/conventions/{id}', [AdministrateurController::class, 'updateConvention'])->name('conventions.update');
    Route::delete('/conventions/{id}', [AdministrateurController::class, 'destroyConvention'])->name('conventions.destroy');
    Route::get('/conventions/{id}/download', [AdministrateurController::class, 'downloadConvention'])->name('conventions.download');
});

// Routes protégées par authentification admin
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');Route::get('/admin/analytiques', [AdministrateurController::class, 'analytiques'])->name('admin.analytiques');
    Route::get('/admin/configuration', [AdministrateurController::class, 'configuration'])->name('admin.configuration');
    Route::patch('/admin/configuration', [AdministrateurController::class, 'updateConfiguration'])->name('admin.configuration.update');
    Route::get('/admin/support', [AdministrateurController::class, 'support'])->name('admin.support');

  // // Routes pour les demandes
Route::get('/demandes', [AdminDemandeController::class, 'index'])->name('demandes.index');
Route::get('/demandes/{id}', [AdminDemandeController::class, 'show'])->name('demandes.show');
Route::get('/demandes/{id}/edit', [AdminDemandeController::class, 'edit'])->name('demandes.edit'); // Garder uniquement cette ligne
Route::put('/demandes/{id}', [AdminDemandeController::class, 'update'])->name('demandes.update');
Route::get('/demandes/{demande}/download', action: [AdminDemandeController::class, 'download'])->name('demandes.download');
    // Routes pour les soutenances
    Route::get('/soutenances', [AdminSoutenanceController::class, 'index'])->name('soutenances.index');
    Route::get('/soutenances/create', [AdminSoutenanceController::class, 'create'])->name('soutenances.create');
    Route::post('/soutenances', [AdminSoutenanceController::class, 'store'])->name('soutenances.store');
    Route::get('/soutenances/{id}/edit', [AdminSoutenanceController::class, 'edit'])->name('soutenances.edit');
    Route::put('/soutenances/{id}', [AdminSoutenanceController::class, 'update'])->name('soutenances.update');
    Route::delete('/soutenances/{id}', [AdminSoutenanceController::class, 'destroy'])->name('soutenances.destroy');
    Route::post('/soutenances/{id}/note', [AdminSoutenanceController::class, 'enregistrerNote'])->name('soutenances.note');

    // Routes pour la gestion des utilisateurs
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create/{type}', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users/{type}', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{type}/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{type}/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{type}/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});
// Route de déconnexion générique
Route::post('/logout', function () {
    $guard = Auth::getDefaultDriver();
    Auth::guard($guard)->logout();
    if ($guard === 'administrateur') {
        return redirect('/admin/login');
    } elseif ($guard === 'encadrant') {
        return redirect('/encadrant/login');
    } else {
        return redirect('/etudiant/login');
    }
})->name('logout'); 