<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PermisosController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

Route::get('/lang/change', [HomeController::class, 'change'])->name('changeLang');

Route::group(['middleware' => ['auth']], function() {
    Route::get('/holder/lookup', [App\Http\Controllers\HolderController::class, 'lookup'])->name('holder.lookup');
    Route::get('/holder/data/{id}', [App\Http\Controllers\HolderController::class, 'data'])->name('holder.data');
    Route::get('/clients/lookup', [App\Http\Controllers\ClientController::class, 'lookup'])->name('clients.lookup');
    Route::get('/clients/data/{id}', [App\Http\Controllers\ClientController::class, 'data'])->name('clients.data');
    Route::post('/account-settings/appearance', [App\Http\Controllers\AccountController::class, 'appearance'])->name('account.appearance');

    Route::patch('/my-profile', [App\Http\Controllers\AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/my-profile', [App\Http\Controllers\AccountController::class, 'show'])->name('account.profile');
    Route::patch('/account-settings/results', [App\Http\Controllers\AccountController::class, 'results'])->name('account.results');
    Route::get('/account-settings', [App\Http\Controllers\AccountController::class, 'edit'])->name('account.settings');
    Route::patch('/account-settings', [App\Http\Controllers\AccountController::class, 'update'])->name('account.update');
    Route::post('/my-profile/photo', [App\Http\Controllers\AccountController::class, 'photo'])->name('account.photo');
    Route::delete('/my-profile/photo', [App\Http\Controllers\AccountController::class, 'removePhoto'])->name('account.photo.remove');
    Route::post('/trademarks/export', [App\Http\Controllers\TrademarksController::class, 'export'])->name('trademarks.export');
    Route::get('/trademarks/quick-search', [App\Http\Controllers\TrademarksController::class, 'quickSearch'])->name('trademarks.quick-search');
    Route::get('/trademarks/global-search', [App\Http\Controllers\TrademarksController::class, 'globalSearch'])->name('trademarks.global-search');
    Route::get('/tasks/create', [App\Http\Controllers\ActivityController::class, 'task'])->name('tasks.create');
    Route::post('/tasks', [App\Http\Controllers\ActivityController::class, 'storeTask'])->name('tasks.store');
    Route::get('/events/create', [App\Http\Controllers\ActivityController::class, 'event'])->name('events.create');
    Route::post('/events', [App\Http\Controllers\ActivityController::class, 'storeEvent'])->name('events.store');
    Route::resource('roles', RoleController::class);
    Route::resource('permisos', PermisosController::class);
    Route::resource('users', UserController::class);


    /*|--------------------------------------------------------------------------
    |Configuracion
    |--------------------------------------------------------------------------*/
    Route::get('/configuracion', [App\Http\Controllers\ConfiguracionController::class, 'index'])->name('index.configuracion');
    Route::patch('/configuracion/update', [App\Http\Controllers\ConfiguracionController::class, 'update'])->name('update.configuracion');

    /*|--------------------------------------------------------------------------
    |Clients
    |--------------------------------------------------------------------------*/
    Route::get('/clients/index', [App\Http\Controllers\ClientController::class, 'index'])->name('index.clients');
    Route::get('/clients/advance', [App\Http\Controllers\ClientController::class, 'advance'])->name('advance_search.clients');
    Route::get('/clients/create', [App\Http\Controllers\ClientController::class, 'create'])->name('create.clients');
    Route::post('/clients/store', [App\Http\Controllers\ClientController::class, 'store'])->name('store.clients');
    Route::get('/clients/edit/{id}', [App\Http\Controllers\ClientController::class, 'edit'])->name('edit.clients');
    Route::patch('/clients/update/{id}', [App\Http\Controllers\ClientController::class, 'update'])->name('update.clients');
    Route::delete('/clients/delete/{id}', [App\Http\Controllers\ClientController::class, 'destroy'])->name('delete.clients');

    /*|--------------------------------------------------------------------------
    |Holder
    |--------------------------------------------------------------------------*/
    Route::get('/holder/index', [App\Http\Controllers\HolderController::class, 'index'])->name('index.holder');
    Route::get('/holder/create', [App\Http\Controllers\HolderController::class, 'create'])->name('create.holder');
    Route::post('/holder/store', [App\Http\Controllers\HolderController::class, 'store'])->name('store.holder');
    Route::get('/holder/edit/{id}', [App\Http\Controllers\HolderController::class, 'edit'])->name('edit.holder');
    Route::patch('/holder/update/{id}', [App\Http\Controllers\HolderController::class, 'update'])->name('update.holder');
    Route::delete('/holder/delete/{id}', [App\Http\Controllers\HolderController::class, 'destroy'])->name('delete.holder');

    /*|--------------------------------------------------------------------------
    |Trademarks
    |--------------------------------------------------------------------------*/
    Route::get('/trademarks/index', [App\Http\Controllers\TrademarksController::class, 'index'])->name('index.trademarks');
    Route::get('/trademarks/advance', [App\Http\Controllers\TrademarksController::class, 'advance'])->name('advance_search');
    Route::get('/trademarks/create', [App\Http\Controllers\TrademarksController::class, 'create'])->name('create.trademarks');
    Route::post('/trademarks/store', [App\Http\Controllers\TrademarksController::class, 'store'])->name('store.trademarks');
    Route::get('/trademarks/show/{id}', [App\Http\Controllers\TrademarksController::class, 'show'])->name('show.trademarks');
    Route::get('/trademarks/edit/{id}', [App\Http\Controllers\TrademarksController::class, 'edit'])->name('edit.trademarks');
    Route::patch('/trademarks/update/{id}', [App\Http\Controllers\TrademarksController::class, 'update'])->name('update.trademarks');

    // Select anidado
    Route::get('/trademarks/crear/{id}', [App\Http\Controllers\TrademarksController::class, 'GetClientAgainstMainCatEdit']);
    Route::get('/trademarks/address/{id}', [App\Http\Controllers\TrademarksController::class, 'GetAddressAgainstMainCatEdit']);

    Route::get('/trademarks/holder/{id}', [App\Http\Controllers\TrademarksController::class, 'GetHolderAgainstMainCatEdit']);
    Route::get('/trademarks/holder/industrial/{id}', [App\Http\Controllers\TrademarksController::class, 'GetHolderIAgainstMainCatEdit']);

    Route::get('/ajax/trademarks/client-ref', [App\Http\Controllers\TrademarksController::class, 'searchClientRef'])
    ->name('ajax.trademarks.client_ref');

    Route::get('/ajax/trademarks/name', [App\Http\Controllers\TrademarksController::class, 'searchTrademarkName'])
        ->name('ajax.trademarks.name');

    Route::get('/ajax/clients/autocomplete', [App\Http\Controllers\TrademarksController::class, 'searchClientsAutocomplete'])
        ->name('ajax.clients.autocomplete');

    Route::get('/ajax/holders/autocomplete', [App\Http\Controllers\TrademarksController::class, 'searchHoldersAutocomplete'])
        ->name('ajax.holders.autocomplete');
});
