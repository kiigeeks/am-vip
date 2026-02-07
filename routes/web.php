<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductGalleryController;
use App\Http\Controllers\TransactionInUseController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionApprovalController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransactionInProgressController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserOfficeController;
use App\Http\Controllers\UtilityController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Xml\Report;

use Barryvdh\DomPDF\Facade\Pdf;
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

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'index')->name('login')->middleware('guest');
    Route::post('/login', 'authenticate')->name('authenticate');
    Route::get('/logout', 'logout')->name('logout');
});
Route::get('/test-pdf', function () {
    $html = "
        <h1 style='color:blue;'>Test DomPDF Laravel</h1>
        <p>Jika kamu bisa melihat halaman ini dalam bentuk PDF, berarti DomPDF sudah berjalan dengan baik 🎉</p>
        <ul>
            <li>Tanggal: " . now()->format('d-m-Y H:i:s') . "</li>
            <li>Server: Laravel + DomPDF</li>
        </ul>
    ";

    $pdf = Pdf::loadHTML($html)->setPaper('a4', 'portrait');
    return $pdf->stream('test.pdf');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [PublicController::class, 'index'])->name('dashboard');
    Route::resource('/offices', OfficeController::class);
    Route::resource('/product_categories', ProductCategoryController::class);
    Route::resource('/product_galleries', ProductGalleryController::class);
    Route::resource('/products', ProductController::class);
    Route::get('/print-qr', [ProductController::class, 'printQr'])->name('print.qr');
    Route::resource('/users', UserController::class);
    Route::resource('/user_office', UserOfficeController::class);
    Route::resource('/transactions', TransactionController::class);
    Route::post('/transaction_confirmation', [TransactionController::class, 'confirmation'])->name('transaction.confirmation');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/create', [TransactionController::class, 'store'])->name('transaction.store');
    Route::get('/transaction_history', [TransactionController::class, 'history'])->name('transaction.history');
    Route::post('/transaction_approval/{transaction}/accept', [TransactionApprovalController::class, 'accept'])->name('transaction_approval.accept');
    Route::post('/transaction_approval/{transaction}/reject', [TransactionApprovalController::class, 'reject'])->name('transaction_approval.reject');
    Route::resource('/transaction_approval', TransactionApprovalController::class);
    Route::post('/transaction_in_progress/{transaction}/finish', [TransactionInProgressController::class, 'finish'])->name('transaction_in_progress.finish');
    Route::resource('/transaction_in_progress', TransactionInProgressController::class);
    Route::post('/transaction_in_use/{transaction}/finish', [TransactionInUseController::class, 'finish'])->name('transaction_in_use.finish');
    Route::resource('/transaction_in_use', TransactionInUseController::class);
    Route::post('/transaction_store_returned_photo',[TransactionController::class, 'storeReturnedPhoto'])->name('transaction.store.returnedPhoto');
    Route::post('/transaction_store_returned_note',[TransactionController::class, 'storeReturnedNote'])->name('transaction.store.returnedNote');
    Route::get('/pending-transactions-count', [UtilityController::class, 'pendingTransactionsCount'])->name('pending-transactions-count');
    Route::post('/reports/products', [ReportController::class, 'generateProductReport'])->name('reports.products');
    Route::post('/reports/transactions', [ReportController::class, 'generateTransactionReport'])->name('reports.transactions');
    Route::resource('/reports', ReportController::class);
});

Route::get('/products/public-detail/{code}', [ProductController::class, 'publicDetail'])->name('product.public.detail');

