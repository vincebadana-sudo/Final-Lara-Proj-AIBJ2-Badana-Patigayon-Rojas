<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;
use App\Models\Product;
use App\Models\Sale;

Route::get('/', function () { return view('home'); })->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalProducts' => Product::count(),
        'totalSales' => Sale::where('status', 'completed')->count(),
        'revenue' => Sale::where('status', 'completed')->sum('total'),
        'pendingOrders' => Sale::where('status', 'pending')->count(),
        'chartLabels' => Sale::with('product')
            ->where('status', 'completed')
            ->get()
            ->groupBy(fn ($sale) => $sale->product->name)
            ->keys(),
        'chartData' => Sale::with('product')
            ->where('status', 'completed')
            ->get()
            ->groupBy(fn ($sale) => $sale->product->name)
            ->map(fn ($group) => $group->sum('quantity'))
            ->values(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('sales', SaleController::class);
    Route::resource('products', ProductController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';