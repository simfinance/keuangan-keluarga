<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\IncomePlanController;
use App\Http\Controllers\OutcomePlanController;
use App\Http\Controllers\SavingGoalController;
use App\Http\Controllers\IncomePlanRealizationController;
use App\Http\Controllers\ProfileController;

Auth::routes([
    'register' => false
]);

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', 'DashboardController@index')
        ->name('dashboard');

    Route::get('/dashboard/saldo', 'DashboardController@balance')
        ->name('dashboard.balance');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])
    ->name('profile');

    Route::put('/profile', [ProfileController::class, 'update'])
    ->name('profile.update');


    /*
    |--------------------------------------------------------------------------
    | Wallet
    |--------------------------------------------------------------------------
    */

    Route::get('/wallet', 'WalletController@index')
        ->name('wallet.index');

    Route::post('/wallet', 'WalletController@store')
        ->name('wallet.store');

    Route::put('/wallet/{id}', 'WalletController@update')
        ->name('wallet.update');

    Route::patch('/wallet/{id}/status', 'WalletController@toggleStatus')
        ->name('wallet.status');


    /*
    |--------------------------------------------------------------------------
    | Transaction
    |--------------------------------------------------------------------------
    */

    Route::get('/transaction', 'TransactionController@index')
        ->middleware('auth')
        ->name('transaction.index');

    Route::get('/transaction/create', 'TransactionController@create')
        ->middleware('auth')
        ->name('transaction.create');

    Route::post('/transaction', 'TransactionController@store')
        ->middleware('auth')
        ->name('transaction.store');

    Route::get('/transaction/import', 'TransactionImportController@show')
        ->name('transaction.import');
    Route::post('/transaction/import', 'TransactionImportController@upload')
        ->name('transaction.import.upload');
    Route::post('/transaction/import/mapping', 'TransactionImportController@map')
        ->name('transaction.import.map');
    Route::post('/transaction/import/confirm', 'TransactionImportController@confirm')
        ->name('transaction.import.confirm');

    Route::get('/transaction/{id}/edit', 'TransactionController@edit')
        ->middleware('auth')
        ->name('transaction.edit');

    Route::put('/transaction/{id}', 'TransactionController@update')
        ->middleware('auth')
        ->name('transaction.update');

    Route::delete('/transaction/{id}', 'TransactionController@destroy')
        ->middleware('auth')
        ->name('transaction.destroy');


    /*
    |--------------------------------------------------------------------------
    | Other
    |--------------------------------------------------------------------------
    */

    Route::get('/lainnya', 'OtherController@index')
        ->name('other.index');


    /*
    |--------------------------------------------------------------------------
    | Category
    |--------------------------------------------------------------------------
    */

    Route::get('/kategori', [CategoryController::class, 'index'])
        ->name('category.index');

    Route::post('/kategori', [CategoryController::class, 'store'])
        ->name('category.store');

    Route::put('/kategori/{id}', [CategoryController::class, 'update'])
        ->name('category.update');

    Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])
        ->name('category.destroy');


    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan', [ReportController::class, 'index'])
        ->name('report.index');

    Route::get('/laporan/mutasi-wallet', [ReportController::class, 'walletMutation'])
        ->name('report.wallet');

    Route::get('/laporan/mutasi-global', [ReportController::class, 'globalMutation'])
        ->name('report.global');

    Route::get('/laporan/kategori', [ReportController::class, 'categorySummary'])
        ->name('report.category');

    // Hutang piutang

    Route::get('/hutang-piutang', 'DebtController@index')
        ->name('debt.index');

    Route::get('/hutang-piutang/{id}', 'DebtController@show')
        ->name('debt.show');

    Route::post('/hutang-piutang/{id}/bayar', 'DebtController@pay')
        ->name('debt.pay');

    Route::get('/hutang-piutang/saldo-awal/create', 'DebtController@createOpening')
        ->name('debt.opening.create');

    Route::post('/hutang-piutang/saldo-awal', 'DebtController@storeOpening')
        ->name('debt.opening.store');

    Route::delete('/hutang-piutang/saldo-awal/{id}', 'DebtController@destroyOpening')
        ->name('debt.opening.destroy');

    /*
    |--------------------------------------------------------------------------
    | Income Plan
    |--------------------------------------------------------------------------
    */

    Route::get('/rencana-pemasukan', [IncomePlanController::class, 'index'])
        ->name('income-plan.index');
        
    Route::get('/rencana-pemasukan/create', [IncomePlanController::class, 'create'])
        ->name('income-plan.create');

    Route::post('/rencana-pemasukan', [IncomePlanController::class, 'store'])
        ->name('income-plan.store');

    Route::post(
        '/rencana-pemasukan/item/{itemId}/realisasi',
        'IncomePlanRealizationController@attach'
    )->name('income-plan.realization.attach');

    Route::delete(
        '/rencana-pemasukan/item/{itemId}/realisasi/{transactionId}',
        'IncomePlanRealizationController@detach'
    )->name('income-plan.realization.detach');

    /*
    |--------------------------------------------------------------------------
    | Outcome Plan - Rencana Pengeluaran
    |--------------------------------------------------------------------------
    */

    Route::get('/rencana-pengeluaran', [OutcomePlanController::class, 'index'])
    ->name('outcome-plan.index');

    Route::get('/rencana-pengeluaran/create', [OutcomePlanController::class, 'create'])
        ->name('outcome-plan.create');

    Route::post('/rencana-pengeluaran', [OutcomePlanController::class, 'store'])
        ->name('outcome-plan.store');

    Route::get('/rencana-pengeluaran/{id}/edit', [OutcomePlanController::class, 'edit'])
        ->name('outcome-plan.edit');

    Route::put('/rencana-pengeluaran/{id}', [OutcomePlanController::class, 'update'])
        ->name('outcome-plan.update');

    Route::delete('/rencana-pengeluaran/{id}', [OutcomePlanController::class, 'destroy'])
        ->name('outcome-plan.destroy');

    Route::get('/target-tabungan', [SavingGoalController::class, 'index'])
    ->name('saving-goals.index');

    Route::get('/target-tabungan/create', [SavingGoalController::class, 'create'])
        ->name('saving-goals.create');

    Route::post('/target-tabungan', [SavingGoalController::class, 'store'])
        ->name('saving-goals.store');

    Route::get('/target-tabungan/{id}/edit', [SavingGoalController::class, 'edit'])
        ->name('saving-goals.edit');

    Route::put('/target-tabungan/{id}', [SavingGoalController::class, 'update'])
        ->name('saving-goals.update');

    Route::delete('/target-tabungan/{id}', [SavingGoalController::class, 'destroy'])
        ->name('saving-goals.destroy');

    Route::post('/target-tabungan/{goalId}/transaksi', [SavingGoalController::class, 'attachTransaction'])
        ->name('saving-goals.attach');

    Route::delete('/target-tabungan/{goalId}/transaksi/{transactionId}', [SavingGoalController::class, 'detachTransaction'])
        ->name('saving-goals.detach');

    // Reset Data
    Route::get(
        '/reset-data',
        'ResetDataController@index'
    )->name('reset-data.index');

    Route::post(
        '/reset-data',
        'ResetDataController@reset'
    )->name('reset-data.run');

});
