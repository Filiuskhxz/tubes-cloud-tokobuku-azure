<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductFrontController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\RewardPageController;
use App\Http\Controllers\DonationPageController;
use App\Http\Controllers\AdminRewardBookController;
use App\Http\Controllers\AdminDonationController;
use App\Http\Controllers\AdminBarterController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =====================================================
// XENDIT WEBHOOK — Di luar auth & CSRF middleware
// =====================================================
Route::post('/xendit/webhook', [OrderController::class, 'xenditWebhook'])
    ->name('xendit.webhook')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// =====================================================
// INTERNAL API UNTUK LITERAPLUS
// Dipakai Node.js untuk login/register akun web utama.
// =====================================================
Route::post('/literaplus/auth/verify', function (Request $request) {
    $apiKey = $request->header('X-LITERAPLUS-KEY');

    if ($apiKey !== env('LITERAPLUS_INTERNAL_API_KEY', 'litera-internal-secret')) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized.',
        ], 401);
    }

    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah.',
        ], 401);
    }

    return response()->json([
        'success' => true,
        'message' => 'Login valid.',
        'data' => [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role ?? 'user',
        ],
    ]);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::post('/literaplus/auth/register', function (Request $request) {
    $apiKey = $request->header('X-LITERAPLUS-KEY');

    if ($apiKey !== env('LITERAPLUS_INTERNAL_API_KEY', 'litera-internal-secret')) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized.',
        ], 401);
    }

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'],
    ]);

    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);

    if (Schema::hasColumn('users', 'role')) {
        $user->role = 'user';
    }

    if (Schema::hasColumn('users', 'email_verified_at')) {
        $user->email_verified_at = now();
    }

    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Akun web utama berhasil dibuat dari LiteraPlus.',
        'data' => [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role ?? 'user',
        ],
    ], 201);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// =====================================================
// PUBLIC ROUTES
// =====================================================
Route::get('/', [ProductFrontController::class, 'landing'])
    ->name('landing');

Route::get('/ecommerce/products', [ProductFrontController::class, 'index'])
    ->name('ecommerce.products.index');

Route::get('/ecommerce/products/{id}', [ProductFrontController::class, 'show'])
    ->name('ecommerce.products.show');

// =====================================================
// AUTHENTICATED ROUTES
// =====================================================
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('ecommerce.products.index');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // =====================================================
    // LARAVEL FEATURE PAGES
    // =====================================================
    Route::get('/reward-exchange', [RewardPageController::class, 'index'])
        ->name('reward.redirect');

    Route::post('/reward-exchange/redeem', [RewardPageController::class, 'redeem'])
        ->name('reward.redeem');

    Route::get('/donasi-buku', [DonationPageController::class, 'index'])
        ->name('donation.redirect');

    Route::post('/donasi-buku', [DonationPageController::class, 'store'])
        ->name('donation.store');

    // =====================================================
    // LITERAPLUS SSO
    // =====================================================
    Route::get('/literaplus', function () {
        $baseUrl = rtrim(config('services.reward_service.url'), '/');

        $payload = [
            'user_id' => auth()->id(),
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'role' => auth()->user()->role ?? 'user',
            'exp' => now()->addMinutes(5)->timestamp,
        ];

        $payloadJson = json_encode($payload);

        $payloadBase64 = rtrim(
            strtr(base64_encode($payloadJson), '+/', '-_'),
            '='
        );

        $signature = hash_hmac(
            'sha256',
            $payloadBase64,
            env('LITERAPLUS_SSO_SECRET', 'super-secret-literaplus-key')
        );

        $token = $payloadBase64 . '.' . $signature;

        return redirect()->away(
            $baseUrl . '/auth/sso?token=' . urlencode($token)
        );
    })->name('literaplus.redirect');

    Route::get('/poin-saya', function () {
        return redirect()->route('profile.edit');
    })->name('points.redirect');

    // =====================================================
    // ADMIN ROUTES
    // =====================================================
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        Route::get('/admin/inventory', [AdminController::class, 'inventoryIndex'])
            ->name('admin.inventory.index');

        Route::get('/admin/inventory/create', [AdminController::class, 'inventoryCreate'])
            ->name('admin.inventory.create');

        Route::post('/admin/inventory', [AdminController::class, 'inventoryStore'])
            ->name('admin.inventory.store');

        Route::get('/admin/inventory/{id}/edit', [AdminController::class, 'inventoryEdit'])
            ->name('admin.inventory.edit');

        Route::put('/admin/inventory/{id}', [AdminController::class, 'inventoryUpdate'])
            ->name('admin.inventory.update');

        Route::delete('/admin/inventory/{id}', [AdminController::class, 'inventoryDestroy'])
            ->name('admin.inventory.destroy');

        Route::get('/admin/customers', [AdminController::class, 'customersIndex'])
            ->name('admin.customers.index');

        Route::get('/admin/customers/create', [AdminController::class, 'customersCreate'])
            ->name('admin.customers.create');

        Route::post('/admin/customers', [AdminController::class, 'customersStore'])
            ->name('admin.customers.store');

        Route::get('/admin/customers/{id}/edit', [AdminController::class, 'customersEdit'])
            ->name('admin.customers.edit');

        Route::put('/admin/customers/{id}', [AdminController::class, 'customersUpdate'])
            ->name('admin.customers.update');

        Route::delete('/admin/customers/{id}', [AdminController::class, 'customersDestroy'])
            ->name('admin.customers.destroy');

        Route::resource('admin/ecommerce-products', AdminProductController::class)
            ->names('admin.ecommerce-products');

        Route::post('/admin/ecommerce-products/{id}/stock', [AdminProductController::class, 'adjustStock'])
            ->name('admin.ecommerce-products.stock');

        Route::resource('admin/categories', AdminCategoryController::class)
            ->names('admin.categories');

        Route::resource('admin/reward-books', AdminRewardBookController::class)
            ->names('admin.reward-books');

        Route::get('/admin/donations', [AdminDonationController::class, 'index'])
            ->name('admin.donations.index');

        Route::patch('/admin/donations/{id}/approve', [AdminDonationController::class, 'approve'])
            ->name('admin.donations.approve');

        Route::patch('/admin/donations/{id}/reject', [AdminDonationController::class, 'reject'])
            ->name('admin.donations.reject');

        // =====================================================
        // ADMIN BARTER / LITERASWAP
        // UI tetap di Laravel, data dari Node LiteraPlus
        // =====================================================
        Route::get('/admin/literaplus/barter', [AdminBarterController::class, 'index'])
            ->name('admin.literaplus.barter');

        Route::post('/admin/literaplus/barter/{id}/book-a-received', [AdminBarterController::class, 'markBookAReceived'])
            ->name('admin.literaplus.barter.book-a-received');

        Route::post('/admin/literaplus/barter/{id}/book-b-received', [AdminBarterController::class, 'markBookBReceived'])
            ->name('admin.literaplus.barter.book-b-received');

        Route::post('/admin/literaplus/barter/{id}/ship', [AdminBarterController::class, 'ship'])
            ->name('admin.literaplus.barter.ship');

        Route::post('/admin/literaplus/barter/{id}/complete', [AdminBarterController::class, 'complete'])
            ->name('admin.literaplus.barter.complete');

        Route::post('/admin/literaplus/barter/{id}/cancel', [AdminBarterController::class, 'cancel'])
            ->name('admin.literaplus.barter.cancel');
    });

    // =====================================================
    // USER ROUTES
    // =====================================================
    Route::middleware(['role:user'])->group(function () {
        Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])
            ->name('customer.dashboard');
    });

    // =====================================================
    // SHARED ROUTES ADMIN & USER
    // =====================================================
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');

    Route::put('/cart/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    Route::match(['GET', 'POST'], '/checkout', [OrderController::class, 'checkout'])
        ->name('checkout');

    Route::post('/checkout/process', [OrderController::class, 'processPayment'])
        ->name('order.process');

    Route::get('/order/success', [OrderController::class, 'success'])
        ->name('order.success');

    Route::get('/order/pending', [OrderController::class, 'pending'])
        ->name('order.pending');

    Route::get('/order/error', [OrderController::class, 'error'])
        ->name('order.error');

    Route::get('/shipping/tracking', [ShippingController::class, 'tracking'])
        ->name('shipping.tracking');
});

require __DIR__ . '/auth.php';