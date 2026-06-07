<?php
//ADMIN
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Helpers\LogHelper;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Models\ActivityLog;




//CUSTOMER
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\CategoryController as CustomerCategoryController;
use App\Http\Controllers\Customer\DishController as CustomerDishController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrdersController;

//CART
use App\Http\Controllers\Customer\CartController;
use Illuminate\Support\Facades\Route;



//ADMIN
Route::get('admin/login', [AdminAuthController::class, 'loginForm'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::get('admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::get('/dishes/create', [App\Http\Controllers\Admin\DishController::class, 'create'])->name('dishes.create');
    Route::post('/dishes', [App\Http\Controllers\Admin\DishController::class, 'store'])->name('dishes.store');
    Route::resource('dishes', App\Http\Controllers\Admin\DishController::class);
    Route::resource('users', UserController::class);
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/{id}/update', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

});

Route::get('admin/orders', [AdminController::class, 'orders'])->name('admin.orders.index');
Route::post('admin/orders/{id}/update', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update');



//CUSTOMER
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login.show');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');

    Route::get('/signup', [CustomerAuthController::class, 'showSignup'])->name('signup.show');
    Route::post('/signup', [CustomerAuthController::class, 'signup'])->name('signup.submit');

    // Checkout routes
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');

    // Orders routes
    Route::get('/orders', [OrdersController::class, 'index'])->name('orders.index');
    Route::get('/orders/profile/{id}', [OrdersController::class, 'show'])->name('orders.show');
    
    Route::get('/profile', [OrdersController::class, 'profile'])->name('home.profile');

    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
});

Route::get('/orders/{id}/details', [OrdersController::class, 'details']);
Route::post('/orders/{id}/cancel', [App\Http\Controllers\Customer\OrdersController::class, 'cancel'])
    ->name('orders.cancel');

Route::get('/profile', [CustomerAuthController::class, 'profile'])->name('customer.home.profile');
Route::post('/profile/update', [CustomerAuthController::class, 'updateProfile'])->name('customer.home.profile.update');


Route::get('/', [HomeController::class, 'index'])->name('customer.home');

// Categories
Route::get('/categories', [CustomerCategoryController::class, 'index'])->name('customer.categories.index');
Route::get('/categories/{id}', [CustomerCategoryController::class, 'show'])->name('customer.categories.show');

// Dishes
Route::get('/dishes/{id}', [CustomerDishController::class, 'show'])->name('customer.dishes.show');


//Customer login signup
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.home.login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.home.login.submit');

Route::get('/signup', [CustomerAuthController::class, 'showSignup'])->name('customer.home.signup');
Route::post('/signup', [CustomerAuthController::class, 'signup'])->name('customer.home.signup.submit');

//Customer logot
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');



// Cart (only for logged-in customers)
Route::get('/cart/items', [CartController::class, 'getCartItems'])->name('cart.items');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');


Route::prefix('admin')->group(function () {
    Route::get('/logs/admin', [App\Http\Controllers\Admin\ActivityLogController::class, 'adminLogs'])->name('admin.logs.admin');
    Route::get('/logs/user', [App\Http\Controllers\Admin\ActivityLogController::class, 'userLogs'])->name('admin.logs.user');
});


Route::prefix('admin')->group(function () {
    Route::get('/logs/admin', [App\Http\Controllers\Admin\ActivityLogController::class, 'adminLogs'])->name('admin.logs.admin');
    Route::get('/logs/user', [App\Http\Controllers\Admin\ActivityLogController::class, 'userLogs'])->name('admin.logs.user');
});



Route::get('/test-admin-log', function () {
    \App\Helpers\LogHelper::add('Test Log', 'This is a manual admin log test.');
    return 'Admin log created successfully!';
});

Route::get('/test-log', function () {
    \App\Helpers\LogHelper::add('Test Log', 'This is a test log entry.');
    return ' Test log created successfully!';
});



