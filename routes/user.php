<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\KycController;
use App\Providers\Admin\BasicSettingsProvider;
use Pusher\PushNotifications\PushNotifications;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\AddMoneyController;
use App\Http\Controllers\User\FavoriteController;
use App\Http\Controllers\User\FloorPlanCotroller;
use App\Http\Controllers\User\PropertyController;
use App\Http\Controllers\User\SecurityController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\ConversationController;
use App\Http\Controllers\User\PropertyDraftController;
use App\Http\Controllers\User\SupportTicketController;

Route::prefix("user")->name("user.")->group(function(){
    Route::controller(DashboardController::class)->group(function(){
        Route::get('dashboard','index')->name('dashboard');
        Route::post('logout','logout')->name('logout');
        Route::get('my-plan','myPlan')->name('my-plan');
        Route::delete('delete/account','deleteAccount')->name('delete.account')->middleware('app.mode');
    });

    Route::controller(PropertyController::class)->prefix("property")->name("property.")->group(function(){
        Route::get('index', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('subcategory/get', 'subcategoryGet')->name('subcategory.get');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::put('update', 'update')->name('update');
        Route::delete('delete', 'delete')->name('delete');
        Route::put('permission/update', 'permissionUpdate')->name('permission.update');
        Route::post('rejection/reason', 'rejectionReason')->name('rejection.reason');

    });

    Route::controller(PropertyDraftController::class)->prefix("property/draft")->name("property.draft.")->group(function(){
        Route::get('/', 'index')->name('index');
        Route::post('save', 'draftSave')->name('save');
        Route::delete('delete', 'delete')->name('delete');
        Route::get('create/{id}', 'create')->name('create');
    });

    // Floor Plan
    Route::controller(FloorPlanCotroller::class)->prefix('floor-plan')->name('floor-plan.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('store/page', 'storePage')->name('store.page');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::put('update', 'update')->name('update');
        Route::put('status/update', 'statusUpdate')->name('status.update');
        Route::delete('delete','delete')->name('delete')->middleware('app.mode');

    });


    Route::controller(ProfileController::class)->prefix("profile")->name("profile.")->group(function(){
        Route::get('/','index')->name('index');
        Route::put('password/update','passwordUpdate')->name('password.update')->middleware('app.mode');
        Route::put('update','update')->name('update')->middleware('app.mode');
    });

    Route::controller(FavoriteController::class)->prefix("favorite")->name("favorite.")->group(function(){
        Route::get('/','index')->name('index');
        Route::delete('remove','remove')->name('remove');
    });

    Route::controller(ConversationController::class)->prefix("conversation")->name("conversation.")->group(function(){
        Route::get('/chat/list','chatList')->name('chat.list');
        Route::get('/page/user/{chatbox}','conversationUser')->name('page.user');
        Route::get('/chat','conversation')->name('chat');
        Route::get('/chat/{property_id}','conversation')->name('chat.user');
        Route::post('message/send','messageSend')->name('message.send');
        //escrow conversation file upload
        Route::post('/file-upload','chatFileUpload')->name('file.upload');
        Route::get('search','userSearch')->name('search');
    });


    Route::controller(SupportTicketController::class)->prefix("prefix")->name("support.ticket.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('conversation/{encrypt_id}','conversation')->name('conversation');
        Route::post('message/send','messageSend')->name('message.send');
    });

    Route::controller(AddMoneyController::class)->prefix('add-money')->name('add.money.')->group(function() {
        Route::get('/','index')->name('index');
        Route::post('submit','submit')->name('submit');

        Route::get('success/response/{gateway}','success')->name('payment.success');
        Route::get("cancel/response/{gateway}",'cancel')->name('payment.cancel');
        Route::post("callback/response/{gateway}",'callback')->name('payment.callback')->withoutMiddleware(['web','auth','verification.guard','user.google.two.factor']);

        // POST Route For Unauthenticated Request
        Route::post('success/response/{gateway}', 'postSuccess')->name('payment.success')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);
        Route::post('cancel/response/{gateway}', 'postCancel')->name('payment.cancel')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);

        // redirect with HTML form route
        Route::get('redirect/form/{gateway}', 'redirectUsingHTMLForm')->name('payment.redirect.form')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);

        //redirect with Btn Pay
        Route::get('redirect/btn/checkout/{gateway}', 'redirectBtnPay')->name('payment.btn.pay')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);

        Route::get('manual/{token}','showManualForm')->name('manual.form');
        Route::post('manual/submit/{token}','manualSubmit')->name('manual.submit');

        Route::prefix('payment')->name('payment.')->group(function() {
            Route::get('crypto/address/{trx_id}','cryptoPaymentAddress')->name('crypto.address');
            Route::post('crypto/confirm/{trx_id}','cryptoPaymentConfirm')->name('crypto.confirm');
        });
    });

    Route::controller(SecurityController::class)->prefix("security")->name('security.')->group(function(){
        Route::get('google/2fa','google2FA')->name('google.2fa');
        Route::post('google/2fa/status/update','google2FAStatusUpdate')->name('google.2fa.status.update');
    });

    Route::controller(KycController::class)->prefix('kyc')->name('kyc.')->group(function() {
        Route::get('/','index')->name('index');
        Route::post('submit','store')->name('submit');
    });

});


// Route For Pusher Beams Auth
Route::get('user/pusher/beams-auth', function (Request $request) {
    if(Auth::check() == false) {
        return response(['Inconsistent request'], 401);
    }
    $userID = Auth::user()->id;

    $basic_settings = BasicSettingsProvider::get();
    if(!$basic_settings) {
        return response('Basic setting not found!', 404);
    }

    $notification_config = $basic_settings->push_notification_config;

    if(!$notification_config) {
        return response('Notification configuration not found!', 404);
    }

    $instance_id    = $notification_config->instance_id ?? null;
    $primary_key    = $notification_config->primary_key ?? null;
    if($instance_id == null || $primary_key == null) {
        return response('Sorry! You have to configure first to send push notification.', 404);
    }
    $beamsClient = new PushNotifications(
        array(
            "instanceId" => $notification_config->instance_id,
            "secretKey" => $notification_config->primary_key,
        )
    );

    $get_full_host_path = remove_special_char(get_full_url_host(), "-");

    $publisherUserId = $get_full_host_path . "-user-".$userID;
    try{
        $beamsToken = $beamsClient->generateToken($publisherUserId);
    }catch(Exception $e) {
        return response(['Server Error. Failed to generate beams token.'], 500);
    }

    return response()->json($beamsToken);
})->name('user.pusher.beams.auth');
