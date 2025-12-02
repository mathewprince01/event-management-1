<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Layout.app');
});
Route::resource('events',EventController::class);
Route::get('getcity', [EventController::class, 'getCity'])->name('getcity');
Route::get('filterData', [EventController::class, 'filterData'])->name('filterData');
 Route::get('softList', [EventController::class, 'softList'])->name('softList');
    Route::get('restore/{id}', [EventController::class, 'restore'])->name('restore');
    Route::post('forceDelete/{id}', [EventController::class, 'forceDelete'])->name('forceDelete');


     Route::get('purchaseIndex', [PurchaseController::class, 'index'])->name('purchaseIndex');
    Route::get('purchaseCreate', [PurchaseController::class, 'create'])->name('purchaseCreate');
    Route::post('purchaseStore', [PurchaseController::class, 'store'])->name('purchaseStore');
    Route::get('getTicketType', [PurchaseController::class, 'getTicketType'])->name('getTicketType');
    Route::get('getQuantity', [PurchaseController::class, 'getQuantity'])->name('getQuantity');
