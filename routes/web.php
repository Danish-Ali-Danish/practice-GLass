<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RequisitionController;



Route::get('/', function () {
    return view('layouts.dashboard');
})->name('dashboard'); // <-- yahan name add kiya



Route::get('/requisitions/add-new', [RequisitionController::class, 'create'])->name('requisitions.add-new');
Route::get('/requisitions', [RequisitionController::class, 'index'])->name('requisitions.index');
Route::get('/requisitions/data', [RequisitionController::class, 'data'])->name('requisitions.data');

Route::post('/requisitions', [RequisitionController::class, 'store'])->name('requisitions.store');
Route::get('/requisitions/{id}', [RequisitionController::class, 'show'])->name('requisitions.show');
Route::get('/requisitions/{id}/edit', [RequisitionController::class, 'edit'])->name('requisitions.edit');

Route::put('/requisitions/{id}', [RequisitionController::class, 'update'])->name('requisitions.update');
Route::delete('/requisitions/{id}', [RequisitionController::class, 'destroy'])->name('requisitions.destroy');
Route::get('requisitions/items/search', [RequisitionController::class,'searchItems'])->name('requisitions.items.search');
