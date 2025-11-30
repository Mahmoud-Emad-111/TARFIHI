<?php

use App\Http\Controllers\Api\PropertyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\User\SettingController;

// Settings
Route::controller(SettingController::class)->prefix("settings")->group(function(){
    Route::get("basic-settings","basicSettings");
    Route::get("splash-screen","splashScreen");
    Route::get("onboard-screens","onboardScreens");
    Route::get("languages","getLanguages")->withoutMiddleware(['system.maintenance.api']);
});


Route::controller(PropertyController::class)->group(function(){
    Route::get("properties","properties");
    Route::post("recent/view/property","propertyRecentlyViewed");
});
