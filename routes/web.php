<?php

use App\Models\Voucher;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnalyticController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoucherController;
use App\Models\Feedback;
use Illuminate\Auth\Events\Login;
use Pest\ArchPresets\Custom;

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('users/{id}', function ($id) {

});
Route::post('/newUser', [LoginController::class, 'register'])->name('newUser');
Route::post('/authenticate', [LoginController::class, 'authenticate'])->name('authenticate');

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post(('/admin/reply'), [ReplyController::class, 'addReply'])->name('admin.reply');

    Route::middleware(['EnsureCustomer'])->group(function (){
        // Customer Routes
        Route::get('/customer', [CustomerController::class, 'userIndex'])->name('customer');
        Route::post('/customer/feedback/add', [FeedbackController::class, 'addFeedback'])->name('addFeedback');
        Route::post('/customer/feedback/cancel', [FeedbackController::class, 'setToCancelled'])->name('cancelFeedback');

        Route::post('/customer/voucher/claim',[VoucherController::class,'claimVoucher'])->name('claimVoucher');
        Route::get('/customer/feedback/{feedback}',[FeedbackController::class, 'customerFeedbackView'])->name('customerFeedbackView');

    });

    Route::middleware(['EnsureAdmin'])->group(function (){// Admin Routes
        Route::get('/admin', [Dashboard::class, 'index'])->name('admin');
        Route::get('/admin/pelanggan/', [CustomerController::class, 'index'])->name('admin.pelanggan');
        Route::get('/admin/pelanggan/{customer}', [CustomerController::class, 'showDetails'])->name('admin.pelanggan.details');


        Route::get('/admin/promo', [VoucherController::class, 'index'])->name('admin.promo');
        Route::post('/admin/promo/add', [VoucherController::class, 'addVoucher'])->name('addPromo');
        Route::patch('/admin/promo/edit/{voucher}', [VoucherController::class, 'editVoucher'])->name('editPromo');
        Route::delete('/admin/promo/delete/', [VoucherController::class,'deleteVoucher'])->name('deletePromo');

        Route::get('/admin/feedback/', [FeedbackController::class, 'index'])->name('admin.feedback');
        Route::get('/admin/feedback/{feedback}', [FeedbackController::class, 'viewFeedbackDetailAdmin'])->name('admin.feedbackDetail');
        Route::get('/admin/feedback/edit/{feedback}', [FeedbackController::class, 'editFeedback'])->name('editFeedback');
        Route::post('/admin/feedback/delete', [FeedbackController::class,'deleteFeedback'])->name('deleteFeedback');
        Route::post('/admin/feedback/processed', [FeedbackController::class,'setToProcessed'])->name('updateProcessed');
        Route::post('/admin/feedback/done', [FeedbackController::class,'setToDone'])->name('updateDone');

        // Route::post(('/admin/reply'), [ReplyController::class, 'addReply'])->name('admin.reply');

        Route::get('/admin/analitik', [AnalyticController::class, 'index'])->name('admin.analitik');
        Route::post('/admin/analitik/segmentasi', [AnalyticController::class, 'segment'])->name('admin.analitik.segmentasi');
    });

});
