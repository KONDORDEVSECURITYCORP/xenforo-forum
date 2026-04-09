<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ConversationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Forum Routes
Route::get('/', [ForumController::class, 'index'])->name('forum.index');
Route::get('/forums/{nodeId}-{slug?}', [ForumController::class, 'showForum'])->name('forum.show');
Route::get('/threads/{threadId}-{slug?}', [ForumController::class, 'showThread'])->name('thread.show');
Route::get('/whats-new', [ForumController::class, 'whatsNew'])->name('forum.whats-new');
Route::get('/members', [ForumController::class, 'members'])->name('forum.members');
Route::get('/search', [ForumController::class, 'search'])->name('forum.search');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Thread creation
    Route::get('/forums/{nodeId}/create-thread', [ForumController::class, 'createThread'])->name('thread.create');
    Route::post('/forums/{nodeId}/create-thread', [ForumController::class, 'storeThread'])->name('thread.store');
    
    // Reply to thread
    Route::post('/threads/{threadId}/reply', [ForumController::class, 'storeReply'])->name('thread.reply');
    
    // Profile routes
    Route::get('/account', [ProfileController::class, 'account'])->name('account');
    Route::post('/account', [ProfileController::class, 'updateAccount']);
    Route::get('/account/password', [ProfileController::class, 'password'])->name('account.password');
    Route::post('/account/password', [ProfileController::class, 'updatePassword']);
    
    // Conversations
    Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/conversations/create', [ConversationController::class, 'create'])->name('conversations.create');
    Route::post('/conversations', [ConversationController::class, 'store'])->name('conversations.store');
    Route::get('/conversations/{id}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/conversations/{id}/reply', [ConversationController::class, 'reply'])->name('conversations.reply');
    
    // Alerts
    Route::get('/alerts', [ProfileController::class, 'alerts'])->name('alerts');
    Route::post('/alerts/mark-read', [ProfileController::class, 'markAlertsRead'])->name('alerts.mark-read');
});

// Member profile (public)
Route::get('/members/{userId}-{slug?}', [ProfileController::class, 'show'])->name('member.show');
