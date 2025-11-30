<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\User\ProfileController;
use App\Http\Controllers\Api\V1\User\AddMoneyController;
use App\Http\Controllers\Api\V1\User\FavoriteController;
use App\Http\Controllers\Api\V1\User\FloorPlanCotroller;
use App\Http\Controllers\Api\V1\User\PropertyController;
use App\Http\Controllers\Api\V1\User\GardenController;
use App\Http\Controllers\Api\V1\User\ContactController;
use App\Http\Controllers\Api\V1\User\NotificationController;
use App\Http\Controllers\Api\V1\User\GardenFavoriteController;
use App\Http\Controllers\Api\V1\User\GardenReservationController;
use App\Http\Controllers\Api\V1\User\DashboardController;
use App\Http\Controllers\Api\V1\User\MembershipController;
use App\Http\Controllers\Api\V1\User\TransactionController;
use App\Http\Controllers\Api\V1\User\ConversationController;
use App\Http\Controllers\Api\V1\User\PropertyDraftController;

Route::prefix("user")->name("api.user.")->group(function(){

    Route::controller(ProfileController::class)->prefix('profile')->group(function(){
        Route::get('info','profileInfo');
        Route::post('info/update','profileInfoUpdate')->middleware('app.mode');
        Route::post('location','updateLocation')->middleware('auth:api');
        Route::post('password/update','profilePasswordUpdate')->middleware('app.mode');
        Route::post('delete/account','deleteAccount')->middleware('app.mode');

    });

    // Logout Route
    Route::post('logout',[ProfileController::class,'logout']);

    // // Add Money Routes
    Route::controller(AddMoneyController::class)->prefix("add-money")->name('add.money.')->group(function(){
        Route::get("payment-gateways","getPaymentGateways");

        // Submit with automatic gateway
        Route::post("automatic/submit","automaticSubmit");

        // Automatic Gateway Response Routes
        Route::get('success/response/{gateway}','success')->withoutMiddleware(['auth:api'])->name("payment.success");
        Route::get("cancel/response/{gateway}",'cancel')->withoutMiddleware(['auth:api'])->name("payment.cancel");

        // POST Route For Unauthenticated Request
        Route::post('success/response/{gateway}', 'postSuccess')->name('payment.success')->withoutMiddleware(['auth:api']);
        Route::post('cancel/response/{gateway}', 'postCancel')->name('payment.cancel')->withoutMiddleware(['auth:api']);

        //redirect with Btn Pay
        Route::get('redirect/btn/checkout/{gateway}', 'redirectBtnPay')->name('payment.btn.pay')->withoutMiddleware(['auth:api']);

        Route::get('manual/input-fields','manualInputFields');

        // Submit with manual gateway
        Route::post("manual/submit","manualSubmit");

        // Automatic gateway additional fields
        Route::get('payment-gateway/additional-fields','gatewayAdditionalFields');

        Route::prefix('payment')->name('payment.')->group(function() {
            Route::post('crypto/confirm/{trx_id}','cryptoPaymentConfirm')->name('crypto.confirm');
        });

    });

    Route::controller(PropertyController::class)->prefix("property")->group(function(){
        Route::get("list","propertyGet");
        Route::post("store","store");
        Route::get("edit", "edit");
        Route::post("update","update");
        Route::delete("delete","delete");
        Route::post('permission/update', 'permissionUpdate');
        Route::post('review','review');

        Route::post('report','propertyReport');

    });

    // Garden endpoints (public - allow unauthenticated access)
    Route::controller(GardenController::class)->prefix("garden")->withoutMiddleware(['auth:api'])->group(function(){
        Route::get("list","gardenGet");
        Route::get("/search", "search");
        Route::get("/special", "special");
        Route::get("/nearby", "nearby");
        Route::get("edit","edit");
        Route::post('message/store','storeMessage');
        Route::post('store', [GardenController::class, 'store'])->middleware('auth:api');
    });

    // Contact endpoints (public)
    Route::controller(ContactController::class)->prefix('contact')->withoutMiddleware(['auth:api'])->group(function(){
        Route::post('store', 'store');
    });

    // Notification token registration (authenticated)
    Route::controller(NotificationController::class)->prefix('notification')->group(function(){
        Route::post('register', 'register')->middleware('auth:api');
        Route::post('unregister', 'unregister')->middleware('auth:api');
        Route::get('list', 'list')->middleware('auth:api');
    });

    // Authenticated nearby endpoint - uses authenticated user's saved location if available
    Route::get('garden/nearby-auth', [GardenController::class, 'nearby'])->middleware('auth:api');

    // Authenticated route for creating a garden (user must be logged in)

    // Garden Reservation endpoints (create requires auth)
    Route::controller(GardenReservationController::class)->prefix('garden/reservation')->withoutMiddleware(['auth:api'])->group(function(){
        // Require authentication to create a reservation
        Route::post('create','create')->middleware('auth:api');
        Route::get('list','list');
        Route::get('show','show');
    });

    // Garden favorites
    Route::controller(GardenFavoriteController::class)->prefix('garden/favorite')->group(function(){
        Route::get('index','index');
        Route::post('add','favorite');
        Route::delete('remove','remove');
    });

    Route::controller(PropertyDraftController::class)->prefix("property/draft")->name("property.draft.")->group(function(){
        Route::get('/', 'index');
        Route::post('save', 'draftSave');
        Route::delete('delete', 'delete');
        Route::get('goto/create', 'gotoCreate');
    });

    Route::controller(FloorPlanCotroller::class)->prefix("floor-plan")->group(function(){
        Route::get("list","list");
        Route::post("store","store");
        Route::get("edit", "edit");
        Route::post("update","update");
        Route::delete("delete","delete");
    });

    Route::controller(FavoriteController::class)->prefix("favorite")->group(function(){
        Route::get("index","index");
        Route::get("add","favorite");
        Route::delete("remove","remove");
    });

    Route::controller(MembershipController::class)->prefix("membership")->group(function(){
        Route::get("index","index")->withoutMiddleware('auth:api');
        Route::get("info","info");
        Route::post("payment","paymentSubmit");

        // Stripe
        Route::get('success/response/{gateway}','success')->withoutMiddleware(['auth:api'])->name("payment.success");
        Route::get("cancel/response/{gateway}",'cancel')->withoutMiddleware(['auth:api'])->name("payment.cancel");
    });
    Route::post('Checked', [PropertyController::class, 'Checked'])->withoutMiddleware('auth:api');

    Route::controller(ConversationController::class)->prefix("chatting")->group(function(){
        Route::get('conversation/chatbox/create','chatboxCreate');
        Route::get('conversation/list','conversionList');
        Route::get('conversation/user','conversationUser');
        Route::post('message/send','messageSend');

    });




    // // Dashboard, Notification,
    Route::controller(DashboardController::class)->group(function(){
        Route::get("dashboard","dashboard");
        Route::get("notifications","notifications");
    });

    // // Transaction
    Route::controller(TransactionController::class)->prefix("transaction")->group(function(){
        Route::get("log","log");
    });

});
