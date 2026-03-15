<?php
use App\Http\Controllers\Api\DvUserRoleController;
use App\Http\Controllers\Api\DvUserController;
use App\Http\Controllers\Api\DvUserRoleMapController;
use App\Http\Controllers\Api\SystemController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->controller(DvUserController::class)->group(function () {
	Route::get('/', 'list');
	Route::get('/{id}', 'get');
	Route::post('/', 'create');
	Route::put('/{id}', 'update');
	Route::delete('/{id}', 'delete');
});

Route::prefix('roles')->controller(DvUserRoleController::class)->group(function () {
	Route::get('/', 'list');
	Route::get('/{id}', 'get');
	Route::post('/', 'create');
	Route::put('/{id}', 'update');
	Route::delete('/{id}', 'delete');
});

Route::prefix('user-roles')->controller(DvUserRoleMapController::class)->group(function () {
	Route::get('/', 'list');
	Route::get('/{id}', 'get');
	Route::post('/', 'create');
	Route::put('/{id}', 'update');
	Route::delete('/{id}', 'delete');
});

Route::get('/system/db-check',[SystemController::class,'dbCheck']);