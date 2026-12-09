<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/paysera_7b85f3d96a56311148b54b8956e9a222.html', fn() => '7b85f3d96a56311148b54b8956e9a222');

Route::get('/admin/monthly-business-invoices/{businessInvoice}/export', [\App\Http\Controllers\InvoiceController::class, 'exportBusinessInvoiceForAdmin'])
    ->middleware('auth:web')
    ->name('admin.business-invoices.export');

Route::get('/{any}', function () {
    return view('index');
})->where('any', '(?!admin|assets|translations|livewire).*$');
