<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PackageProductController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
// additional landing route to access the welcome page directly
Route::get('/landing', function () {
    return view('welcome');
});
// Auth::routes();
Route::get('/login', [AuthController::class, 'getLogin'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin']);
Route::post('/logout', [AuthController::class, 'postLogout'])->name('logout');

Route::middleware('auth:admin')->group(function () {
    // Tulis routemu di sini.
    Route::get('home', [HomeController::class, 'index']);

    Route::resources([
        'category' => CategoryController::class,
        'product' => ProductController::class,
        'mechanic' => MechanicController::class,
        'customer' => CustomerController::class,
        'admin' => AdminController::class,
        'package' => PackageController::class,
        'packageproduct' => PackageProductController::class,
        'vehicle' => VehicleController::class,
        'reservation' => ReservationController::class,
        'service' => ServiceController::class,
        'payment' => PaymentController::class,
        'notification' => NotificationController::class,
    ]);

    //     Route::prefix("/product")->group(function ($route) {
    //         $route->get("/", [ProductController::class, 'index']);
    //     });
});

// Customer web auth (session)
Route::get('/customer/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
Route::post('/customer/login', [CustomerAuthController::class, 'login']);
// Customer register (web)
use App\Http\Controllers\CustomerRegisterController;
Route::get('/customer/register', [CustomerRegisterController::class, 'showRegister'])->name('customer.register');
Route::post('/customer/register', [CustomerRegisterController::class, 'register']);
Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// sample customer dashboard (protected by customer_web guard)
Route::middleware('auth:customer_web')->group(function () {
    Route::get('/customer/dashboard', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');
});

Route::put('/service/{service}/status', [ServiceController::class, 'update_status']);
Route::get('/notification/open/{id}', [NotificationController::class, 'open']);
