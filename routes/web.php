<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('home'); })->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');

Route::get('/dashboard', function () {
    $completed = Sale::with('product')->where('status', 'completed')->get();
    $perProduct = $completed
        ->groupBy(fn ($sale) => $sale->product->name)
        ->map(fn ($group) => $group->sum('quantity'));

    return view('dashboard', [
        'totalProducts' => Product::count(),
        'totalSales' => $completed->count(),
        'revenue' => $completed->sum('total'),
        'pendingOrders' => Sale::where('status', 'pending')->count(),
        'chartLabels' => $perProduct->keys(),
        'chartData' => $perProduct->values(),
    ]);
})->middleware(['auth', 'verified', 'can:access-system'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::middleware('can:manage-users')->group(function () {
        Route::get('/users', function () {
            return view('users', ['users' => User::orderBy('name')->get()]);
        })->name('users.index');

        Route::patch('/users/{user}/approve', function (User $user) {
            $user->forceFill(['role' => 'staff'])->save();

            return back()->with('success', $user->name . ' has been approved.');
        })->name('users.approve');

        Route::delete('/users/{user}', function (User $user) {
            abort_if($user->id === auth()->id(), 403, 'You cannot delete your own account here.');

            $user->delete();

            return back()->with('success', 'Account deleted.');
        })->name('users.destroy');
    });

    Route::middleware('can:access-system')->group(function () {
        Route::resource('sales', SaleController::class);
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';