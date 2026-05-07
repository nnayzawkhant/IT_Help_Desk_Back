<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\IssueCategoryController;
use App\Http\Controllers\Api\IssueSubCategoryController;
use App\Http\Controllers\Api\SLAController;
use App\Http\Controllers\Api\KnowledgeBaseController;
use App\Http\Controllers\Api\EmployeeRoleController;
use App\Http\Controllers\Api\EmployeeController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('helpdesk')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | TICKET CRUD
        |--------------------------------------------------------------------------
        */
        Route::apiResource('tickets', TicketController::class);

        /*
        |--------------------------------------------------------------------------
        | TICKET WORKFLOW 🔥
        |--------------------------------------------------------------------------
        */

        Route::prefix('tickets/{ticket}')->group(function () {

            Route::post('/approve', [TicketController::class, 'approve']);
            Route::post('/reject', [TicketController::class, 'reject']);

            Route::post('/assign', [TicketController::class, 'assign']);

            Route::post('/start', [TicketController::class, 'start']);
            Route::post('/testing', [TicketController::class, 'testing']);
            Route::post('/back', [TicketController::class, 'back']);

            Route::post('/resolve', [TicketController::class, 'resolve']);
        });

        /*
        |--------------------------------------------------------------------------
        | ADMIN ONLY
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:Admin')->group(function () {

            Route::apiResource('employees', EmployeeController::class);
            Route::apiResource('departments', DepartmentController::class);
            Route::apiResource('roles', RoleController::class);
            Route::apiResource('categories', IssueCategoryController::class);
            Route::apiResource('subcategories', IssueSubCategoryController::class);
            Route::apiResource('sla', SLAController::class);
            Route::apiResource('knowledgebase', KnowledgeBaseController::class);
            Route::apiResource('employee-roles', EmployeeRoleController::class);

        });

    });

});
