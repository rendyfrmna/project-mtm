<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController    as AdminMenuController;
use App\Http\Controllers\Admin\OrderController   as AdminOrderController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\User\MenuController     as UserMenuController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController    as UserOrderController;
use App\Http\Controllers\User\PaymentController;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.menu');
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get ('/login',    [LoginController::class,    'showLoginForm'])->name('login');
    Route::post('/login',    [LoginController::class,    'login']);
    Route::get ('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
     ->name('logout')->middleware('auth');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('menu', AdminMenuController::class)->except(['show']);
    Route::patch('/menu/{menu}/toggle', [AdminMenuController::class, 'toggleAvailable'])->name('menu.toggle');
    Route::get   ('/orders',                [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get   ('/orders/{order}',        [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch ('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
});

// User
Route::prefix('user')->name('user.')->middleware(['auth','role:user'])->group(function () {
    Route::get('/menu',        [UserMenuController::class, 'index'])->name('menu');
    Route::get('/menu/{menu}', [UserMenuController::class, 'show'])->name('menu.show');
    Route::get   ('/cart',        [CartController::class, 'index'])->name('cart');
    Route::post  ('/cart/add',    [CartController::class, 'add'])->name('cart.add');
    Route::patch ('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear',  [CartController::class, 'clear'])->name('cart.clear');
    Route::get  ('/checkout',       [UserOrderController::class, 'checkout'])->name('orders.checkout');
    Route::post ('/orders',         [UserOrderController::class, 'store'])->name('orders.store');
    Route::get  ('/orders',         [UserOrderController::class, 'history'])->name('orders.history');
    Route::get  ('/orders/{order}', [UserOrderController::class, 'show'])->name('orders.show');
    Route::get('/payment/{order}',        [PaymentController::class, 'show'])->name('payment');
    Route::get('/payment/{order}/finish', [PaymentController::class, 'finish'])->name('payment.finish');
});

// Midtrans webhook (tanpa CSRF)
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])
     ->name('midtrans.callback')
     ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);