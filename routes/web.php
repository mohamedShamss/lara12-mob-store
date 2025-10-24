<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
// use Spatie\Permission\Models\Role;
// use Spatie\Permission\Models\Permission;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return redirect()->route('login');
    // $role = Role::create(['name' => 'admin']);
    // $permission = Permission::create(['name' => 'admin']);
    // $role = Role::create(['name' => 'user']);
    // $permission = Permission::create(['name' => 'user']);

});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::controller(DashboardController::class)->group(function() {
    Route::any('/admin-login', 'admin_login')->name('admin.login');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
