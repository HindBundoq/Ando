<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;

Route::post('/locale', [\App\Http\Controllers\LocaleController::class, 'update'])->name('locale.update');

// Public pages
Route::get('/search', [Public\SearchController::class, 'index'])->middleware('throttle:60,1')->name('search.index');
Route::get('/', [Public\HomeController::class, 'index'])->name('home');
Route::get('/discover', [Public\ProductController::class, 'index'])->name('products.index');
Route::get('/gifts/{product}', [Public\ProductController::class, 'show'])->name('products.show');
Route::get('/occasions', [Public\OccasionController::class, 'index'])->name('occasions.index');
Route::get('/stores', [Public\StoreController::class, 'index'])->name('stores.index');
Route::get('/stores/{store}', [Public\StoreController::class, 'show'])->name('stores.show');
Route::get('/u/{user:username}', [Public\ProfileController::class, 'show'])->name('profiles.show');
Route::get('/u/{user:username}/followers', [Public\ProfileController::class, 'followers'])->name('profiles.followers');
Route::get('/u/{user:username}/following', [Public\ProfileController::class, 'following'])->name('profiles.following');
Route::get('/group-gifts/{groupGift}', [User\GroupGiftController::class, 'show'])->name('group-gifts.show');

Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [User\HomeController::class, 'redirect'])->name('dashboard');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');

    Route::get('/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/settings', [ProfileController::class, 'update'])->name('profile.update');
});

// Personal accounts: email verification is not required to use the gifting features.
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/home', [User\HomeController::class, 'index'])->name('feed');

    Route::get('/wishlist', [User\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [User\WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{item}', [User\WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::patch('/wishlist/visibility', [User\WishlistController::class, 'visibility'])->name('wishlist.visibility');

    Route::post('/u/{user:username}/follow', [User\FollowController::class, 'store'])->name('follows.store');
    Route::delete('/u/{user:username}/follow', [User\FollowController::class, 'destroy'])->name('follows.destroy');

    Route::get('/my-occasions', [User\UserOccasionController::class, 'index'])->name('user-occasions.index');
    Route::post('/my-occasions', [User\UserOccasionController::class, 'store'])->name('user-occasions.store');
    Route::patch('/my-occasions/{userOccasion}', [User\UserOccasionController::class, 'update'])->name('user-occasions.update');
    Route::delete('/my-occasions/{userOccasion}', [User\UserOccasionController::class, 'destroy'])->name('user-occasions.destroy');

    Route::get('/gifts/{product}/send', [User\GiftController::class, 'create'])->name('gifts.create');
    Route::post('/gifts/{product}/send', [User\GiftController::class, 'store'])->name('gifts.store');
    Route::get('/payments/{payment}/gift-sent', [User\GiftController::class, 'success'])->name('gifts.success');

    Route::post('/wishlist-items/{item}/gift-together', [User\GroupGiftController::class, 'store'])->name('group-gifts.store');
    Route::post('/group-gifts/{groupGift}/contribute', [User\GroupGiftController::class, 'contribute'])->name('group-gifts.contribute');
    Route::delete('/group-gifts/{groupGift}', [User\GroupGiftController::class, 'destroy'])->name('group-gifts.destroy');
    Route::get('/payments/{payment}/contributed', [User\GroupGiftController::class, 'success'])->name('group-gifts.success');

    Route::get('/orders', [User\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [User\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/review', [User\ReviewController::class, 'store'])->name('reviews.store');
    Route::patch('/reviews/{review}', [User\ReviewController::class, 'update'])->name('reviews.update');

    Route::get('/assistant', [User\ChatController::class, 'index'])->name('chat.index');
    Route::post('/assistant', [User\ChatController::class, 'store'])->middleware('throttle:20,1')->name('chat.store');
    Route::delete('/assistant', [User\ChatController::class, 'destroy'])->name('chat.destroy');
});

require __DIR__.'/auth.php';
