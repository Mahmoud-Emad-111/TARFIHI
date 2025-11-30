<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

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
    return view('frontend.index');
})->name('index');


Route::controller(SiteController::class)->group(function(){
    Route::get('banner/filter','BannerFilter')->name('banner.filter');
    Route::get('compare','compare')->name('compare');
    Route::get('compare/remove','compareRemove')->name('compare.remove');
    Route::get('compare/all-property','compareAllProperty')->name('compare.all.property');
    Route::get('compare/single/remove/{id}','compareSingleRemove')->name('compare.single.remove');
    Route::get('compare/property/{id}','compareStore')->name('compare.property');
    Route::get('contact','contact')->name('contact');
    Route::get('blogs','blogs')->name('blogs');
    Route::get('blogs/details/{id}','blogDertails')->name('blogs.details');
    Route::get('/gallery','gallery')->name('gallery');
    Route::post('contact/store', 'contactStore')->name('contact.store');
    Route::post('subscriber','subscriber')->name('subscriber');

    Route::get('footer/category/link/{category_id}','fooerCategory')->name('footer.category.link');

    Route::get('membership','membership')->name('membership');
    Route::get('membership/payment/{plan_id}','membershipPayment')->name('membership.payment');
    Route::post('submit','submit')->name('membership.submit');

     // Automatic Gateway Response Routes
     Route::get('success/response/{gateway}','success')->withoutMiddleware(['auth:api'])->name("payment.success");
     Route::get("cancel/response/{gateway}",'cancel')->withoutMiddleware(['auth:api'])->name("payment.cancel");

    Route::get('property/favorite/{id}','favorite')->name('property.favorite');

    Route::get('properties','properties')->name('properties');
    Route::get('property/details/{slug}','propertyDetails')->name('property.details');
    Route::get('attachment/download/{id}','attachmentDownload')->name('attachment.download');

    Route::post('property/report','propertyReport')->name('property.report');

    Route::post('property/review','review')->name('property.review');


    Route::get('useful-link/{slug}','usefulLink')->name('useful.link');


});
