<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomAuth\AuthController;
use App\Http\Controllers\DashboardRolesPermissionsController;
use App\Http\Controllers\Users\UserController;




// Route::get('/', function () {
//     return view('welcome');
// });



// Route::get('login', [AuthController::class, 'Login']);
// Route::get('login', [App\Http\Controllers\CustomAuth\AuthController::class, 'Login']);
Route::get('/', [AuthController::class, 'Login']);
Route::post('/', [AuthController::class, 'AuthLogin']);
Route::get('logout', [AuthController::class, 'AuthLogout']); 



Route::group(['middleware' => 'userAdmin'], function () {
    Route::get('panel/dashboard', [DashboardRolesPermissionsController::class, 'RoleDashboard']);


    // Route::get('role', [RoleController::class, 'Role']);
    Route::get('role/list', [App\Http\Controllers\Roles\RoleController::class, 'list']);
    Route::get('role/add', [App\Http\Controllers\Roles\RoleController::class, 'add']);
    Route::post('role/add', [App\Http\Controllers\Roles\RoleController::class, 'insert']);
    Route::get('role/edit/{id}', [App\Http\Controllers\Roles\RoleController::class, 'edit']);
    Route::post('role/edit/{id}', [App\Http\Controllers\Roles\RoleController::class, 'update']);
    Route::get('role/delete/{id}', [App\Http\Controllers\Roles\RoleController::class, 'delete']);
    
    
    // Route::get('role/list', [App\Http\Controllers\Users\UserController::class, 'userList']);
    Route::get('panel/user', [UserController::class, 'userList']);
    Route::get('panel/user/add', [UserController::class, 'addUser']);
    Route::post('panel/user/add', [UserController::class, 'insertUser']);
    Route::get('panel/user/edit/{id}', [UserController::class, 'editUser']);
    Route::post('panel/user/edit/{id}', [UserController::class, 'updateUser']);
    Route::get('panel/user/delete/{id}', [UserController::class, 'deleteUser']);


     });

  