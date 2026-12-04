<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\PublicController;
use App\Services\InfomanCrmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/service', [PublicController::class, 'service'])->name('service');
Route::get('/thank-you', [PublicController::class, 'thankYou'])->name('thank-you');
Route::get('/thank-you-service', [PublicController::class, 'thankYou'])->name('thank-you.service');

Route::redirect('/leads', '/');
Route::post('/leads', [PublicController::class, 'lead'])
    ->middleware('throttle:15,1')
    ->name('leads.store');

Route::get('/crm-check', function (Request $request, InfomanCrmService $crm) {
    $expectedKey = (string) config('services.infoman_ecrm.test_key', 'brtata2026');
    if ($request->query('key') !== $expectedKey) {
        return response()->json([
            'error' => "Unauthorized. Open ?key={$expectedKey} to run live CRM test.",
        ], 403);
    }

    $result = $crm->sendLead([
        'name' => 'Direct Live CRM Test (' . now()->format('d M H:i:s') . ')',
        'city' => 'Lucknow',
        'mobile' => '9899363534',
        'email' => 'test@brtatamotors.com',
        'model' => 'Tata Nexon',
    ]);

    return response()->json([
        'message' => 'Infoman eCRM LeadCreation API Test (BR Tata Motors)',
        'timestamp' => now()->toDateTimeString(),
        'result' => $result,
    ]);
})->name('crm.check');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('admin')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('maintenance/clear-cache', [MaintenanceController::class, 'clearCacheAndLinkStorage'])->name('maintenance.clear-cache');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::patch('sliders/{slider}/toggle', [SliderController::class, 'toggle'])->name('sliders.toggle');
        Route::resource('sliders', SliderController::class)->except(['show']);

        Route::patch('cars/{car}/toggle', [CarController::class, 'toggle'])->name('cars.toggle');
        Route::resource('cars', CarController::class)->except(['show']);

        Route::patch('offers/{offer}/toggle', [OfferController::class, 'toggle'])->name('offers.toggle');
        Route::resource('offers', OfferController::class)->except(['show']);

        Route::resource('videos', VideoController::class)->except(['show']);

        Route::patch('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])->name('testimonials.toggle');
        Route::resource('testimonials', TestimonialController::class)->except(['show']);

        Route::patch('faqs/{faq}/toggle', [FaqController::class, 'toggle'])->name('faqs.toggle');
        Route::resource('faqs', FaqController::class)->except(['show']);

        Route::get('leads/export', [LeadController::class, 'export'])->name('leads.export');
        Route::post('leads/test-crm', [LeadController::class, 'testCrm'])->name('leads.test-crm');
        Route::get('leads/test-crm-quick', [LeadController::class, 'testCrm'])->name('leads.test-crm-quick');
        Route::post('leads/{lead}/sync-crm', [LeadController::class, 'syncCrm'])->name('leads.sync-crm');
        Route::get('leads', [LeadController::class, 'index'])->name('leads.index');
        Route::patch('leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
        Route::patch('leads/{lead}/spam', [LeadController::class, 'toggleSpam'])->name('leads.spam');
        Route::delete('leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');
    });
});

// Shared hosting fallback route: serves files from storage when symlinks are not available
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = str_replace(['..', "\0"], '', $path);
    $fullPath = storage_path('app/public/' . $cleanPath);
    if (! file_exists($fullPath) || is_dir($fullPath)) {
        $fullPath = base_path('storage/' . $cleanPath);
    }
    if (! file_exists($fullPath) || is_dir($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.fallback');
