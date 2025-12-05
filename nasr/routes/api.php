<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // User routes
    Route::prefix('user')->middleware('role:user')->group(function () {
        Route::get('/free-workout-plans', [UserController::class, 'getFreeWorkoutPlans']);
        Route::get('/free-diet-plans', [UserController::class, 'getFreeDietPlans']);
        Route::post('/upgrade-to-vip', [UserController::class, 'upgradeToVip']);
        Route::get('/coaches', [UserController::class, 'getCoaches']);
        Route::get('/coach-plan', [UserController::class, 'getAcceptedCoachPlan']);
    });

    // Coach routes
    Route::prefix('coach')->middleware('role:coach')->group(function () {
        Route::get('/vip-requests', [CoachController::class, 'getPendingVipRequests']);
        Route::post('/vip-requests/{vipRequestId}/accept', [CoachController::class, 'acceptVipRequest']);
        Route::post('/vip-requests/{vipRequestId}/decline', [CoachController::class, 'declineVipRequest']);
        Route::put('/plans/{planId}', [CoachController::class, 'updatePlan']);
        Route::post('/plans/{planId}/regenerate', [CoachController::class, 'regeneratePlan']);
    });

    // Admin routes
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        // Coach management
        Route::get('/pending-coaches', [AdminController::class, 'getPendingCoaches']);
        Route::post('/coaches/{coachId}/approve', [AdminController::class, 'approveCoach']);
        Route::post('/coaches/{coachId}/decline', [AdminController::class, 'declineCoach']);

        // Post management
        Route::get('/pending-posts', [AdminController::class, 'getPendingPosts']);
        Route::post('/posts/{postId}/approve', [AdminController::class, 'approvePost']);
        Route::post('/posts/{postId}/decline', [AdminController::class, 'declinePost']);

        // Free plans
        Route::post('/free-workout-plans', [AdminController::class, 'createFreeWorkoutPlan']);
        Route::post('/free-diet-plans', [AdminController::class, 'createFreeDietPlan']);
    });

    // Forum routes (accessible to all authenticated users)
    Route::prefix('forum')->group(function () {
        Route::post('/posts', [ForumController::class, 'createPost']);
        Route::get('/posts', [ForumController::class, 'getPosts']);
        Route::get('/posts/{postId}', [ForumController::class, 'getPost']);
        Route::post('/posts/{postId}/comments', [ForumController::class, 'createComment']);
        Route::post('/posts/{postId}/like', [ForumController::class, 'toggleLike']);
    });
});

