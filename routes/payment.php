<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;


Route::controller(PaymentController::class)->group(function () {
    Route::get('payment/{id}', 'index')->name('payment');
    Route::get('payment/show_payment_gateway_by_ajax/{identifier}', 'show_payment_gateway_by_ajax')->name('payment.show_payment_gateway_by_ajax');
    Route::get('payment/success/{identifier}', 'payment_success')->name('payment.success');
    Route::get('payment/create/{identifier}', 'payment_create')->name('payment.create');
});

Route::group(['prefix' => 'admin',  'middleware' => 'auth'], function(){

    Route::post('/update-currency', [PaymentController::class, 'update_currency'])->name('admin/update-currency'); // paypal details update

    Route::post('/paypal-details', [PaymentController::class, 'paypal_details'])->name('admin/paypal-details'); // paypal details update 
    Route::post('/stripe-details', [PaymentController::class, 'stripe_details'])->name('admin/stripe-details'); // stripe details update 


    Route::get('/stripe-payment', [StripeController::class, 'stripe'])->name('admin/stripe-payment'); // stripe details update 
    Route::post('/stripe-post', [StripeController::class, 'stripePost'])->name('admin/stripe-post'); // stripe details update 

    Route::get('/payment/settings', [PaymentController::class, 'payment_settings'])->name('admin.payment_settings');
    Route::get('/edit-payment-gateway/{id}', [PaymentController::class, 'payment_gateway_edit'])->name('admin/edit-payment-gateway');
    Route::post('/update-payment-gateway/{id}', [PaymentController::class, 'payment_gateway_update'])->name('admin/update-payment-gateway');
    Route::get('/payment-gateway-status/{id}', [PaymentController::class, 'payment_gateway_status'])->name('admin/payment-gateway-status');
    Route::get('/payment-gateway-environment/{id}', [PaymentController::class, 'payment_gateway_environment'])->name('admin/payment-gateway-environment');
    
    Route::get('/subscription-history', [PaymentController::class, 'subscription_history'])->name('admin/subscription-history');


});