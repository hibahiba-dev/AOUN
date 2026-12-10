
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssociationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\CampaignResultController;
// Page d'accueil
Route::get('/', function () {
    return view('home');
});

// Inscription
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Campagnes publiques (sans connexion)
Route::get('/campaigns', [CampaignController::class, 'publicIndex'])
    ->name('campaigns.public');

// Espace Association
Route::middleware('auth')->group(function () {

    Route::get('/association/create', [AssociationController::class, 'create'])
        ->name('association.create');

    Route::post('/association', [AssociationController::class, 'store'])
        ->name('association.store');

    Route::get('/association/pending', [AssociationController::class, 'pending'])
        ->name('association.pending');

});

// Espace Administrateur
Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::post('/admin/associations/{id}/approve', [AdminController::class, 'approve'])
        ->name('admin.associations.approve');

    Route::post('/admin/associations/{id}/reject', [AdminController::class, 'reject'])
        ->name('admin.associations.reject');

});

// Gestion des campagnes par association
Route::middleware('auth')->group(function () {

    Route::get('/association/campaigns', [CampaignController::class, 'index'])
        ->name('association.campaigns.index');

    Route::get('/association/campaigns/create', [CampaignController::class, 'create'])
        ->name('association.campaigns.create');

    Route::post('/association/campaigns', [CampaignController::class, 'store'])
        ->name('association.campaigns.store');
    // Publication des résultats des campagnes
Route::get('/association/campaigns/{campaign}/results/create',
    [CampaignResultController::class, 'create'])
    ->name('association.campaigns.results.create');

Route::post('/association/campaigns/{campaign}/results',
    [CampaignResultController::class, 'store'])
    ->name('association.campaigns.results.store');

});
// Gestion des dons
Route::middleware('auth')->group(function () {

    Route::get('/campaigns/{campaign}/donate',
        [DonationController::class, 'create'])
        ->name('donations.create');

    Route::post('/campaigns/{campaign}/donate',
        [DonationController::class, 'store'])
        ->name('donations.store');

    // Espace association - Gestion des dons
    Route::get('/association/donations',
        [DonationController::class, 'associationIndex'])
        ->name('association.donations.index');

    Route::post('/association/donations/{id}/approve',
        [DonationController::class, 'approve'])
        ->name('association.donations.approve');

    Route::post('/association/donations/{id}/reject',
        [DonationController::class, 'reject'])
        ->name('association.donations.reject');
});

