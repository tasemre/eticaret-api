<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;



// Test endpoint
Route::get('/test', fn() => response()->json([
    'success' => true,
    'message' => 'API çalışıyor!',
    'data' => [],
    'errors' => []
]));
// Burada throttle isteğe bağlı, istersen ekleyebilirsin (örneğin: throttle:10,1)
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

// Yetkili işlemler (auth:api ve throttle middleware ile koruma)
Route::middleware(['auth:api', 'throttle:60,1'])->group(function () {
    
    // Kullanıcı profili
    Route::get('/profile', [UserController::class, 'profile']);
    Route::put('/profile', [UserController::class, 'updateProfile']);
    
    // Kategori işlemleri (Admin yetkisi gerektirilebilir)
    Route::get('/categories', [CategoryController::class, 'index']);          // Listele
    Route::post('/categories', [CategoryController::class, 'store']);         // Oluştur
    Route::get('/categories/{id}', [CategoryController::class, 'show']);      // Detay
    Route::put('/categories/{id}', [CategoryController::class, 'update']);    // Güncelle
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']); // Sil

    // Ürün işlemleri (Admin yetkisi gerektirilebilir)
    Route::get('/products', [ProductController::class, 'index']);             // Listele (filtre, sayfalama)
    Route::post('/products', [ProductController::class, 'store']);            // Oluştur
    Route::get('/products/{id}', [ProductController::class, 'show']);         // Detay
    Route::put('/products/{id}', [ProductController::class, 'update']);       // Güncelle
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);   // Sil

    // Sepet işlemleri
    Route::get('/cart', [CartController::class, 'index']);                    // Sepeti göster
    Route::post('/cart/add', [CartController::class, 'add']);                 // Sepete ürün ekle
    Route::put('/cart/update', [CartController::class, 'update']);            // Ürün miktarını güncelle
    Route::delete('/cart/remove/{product_id}', [CartController::class, 'remove']); // Sepetten ürün çıkar
    Route::delete('/cart/clear', [CartController::class, 'clear']);           // Sepeti temizle

    // Sipariş işlemleri
    Route::post('/orders', [OrderController::class, 'store']);                // Sipariş oluştur
    Route::get('/orders', [OrderController::class, 'index']);                 // Siparişleri listele
    Route::get('/orders/{id}', [OrderController::class, 'show']);             // Sipariş detayı
});