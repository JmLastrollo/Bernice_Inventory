<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, DashboardController, ProductController, InventoryController, ReportController, SettingsController, AuditLogController};
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'show'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->name('login.submit');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/',DashboardController::class)->name('dashboard');
    Route::resource('products',ProductController::class)->except('show');
    Route::get('/stock-in',[InventoryController::class,'stockInForm'])->name('stockin.form');
    Route::post('/stock-in',[InventoryController::class,'stockIn'])->name('stockin.store');
    Route::get('/stock-out',[InventoryController::class,'stockOutForm'])->name('stockout.form');
    Route::post('/stock-out',[InventoryController::class,'stockOut'])->name('stockout.store');
    Route::get('/expenses',[InventoryController::class,'expenses'])->name('expenses.index');
    Route::post('/expenses',[InventoryController::class,'storeExpense'])->name('expenses.store');
    Route::get('/reports',[ReportController::class,'index'])->name('reports.index');
    Route::get('/reports/export',[ReportController::class,'export'])->name('reports.export');
    Route::get('/settings',[SettingsController::class,'index'])->name('settings');
    Route::post('/settings/profile',[SettingsController::class,'saveProfile'])->name('settings.profile');
    Route::post('/settings/alerts',[SettingsController::class,'saveAlerts'])->name('settings.alerts');
    Route::post('/settings/test-alert',[SettingsController::class,'testAlert'])->name('settings.test-alert');
    Route::get('/audit-logs',[AuditLogController::class,'index'])->name('audit-logs.index');
    Route::delete('/audit-logs/clear',[AuditLogController::class,'clear'])->name('audit-logs.clear');
});
