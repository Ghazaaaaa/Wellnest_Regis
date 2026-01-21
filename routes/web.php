<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\Exhibitor\BoothController;
use App\Http\Controllers\Exhibitor\ExhibitorController;
use App\Http\Controllers\Exhibitor\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Livewire\Exhibitor\ExhibitorNavigation;
use App\Http\Livewire\Exhibitor\OrderNavigation;
use App\Services\VisitorMailerService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // return view('index');
    return redirect()->route('visitor.index');
})->name('home');

Route::get('/dashboard', function () {
    if(Auth::user()->hasRole('scanner')){
        return redirect()->route('admin.dashboard.scanner');
    }
    return redirect('/dashboard/profile');
})->middleware('auth');

Route::get('/dashboard/{page}', function ($page) {
    return view('exhibitor.dashboard', ['page' => $page]);
})->middleware(['auth', 'verified', 'twofactor', 'role_or_permission:exhibitor|admin'])
    ->name('exhibitor.dashboard');


Route::middleware(['auth', 'twofactor'])->group(function () {
    Route::get('verify/resend', [TwoFactorController::class, 'resend'])->name('verify.resend');
    Route::resource('verify', TwoFactorController::class)->only(['index', 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'verified', 'role_or_permission:admin|event-team|business-team'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return redirect()->route('admin.visitor.index');
    })->name('admin.dashboard');

    Route::get('/admin/dashboard/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.dashboard.orders');
    Route::get('/admin/dashboard/booths', [\App\Http\Controllers\Admin\BoothController::class, 'index'])->name('admin.dashboard.booths');

    Route::get('/admin/dashboard/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'getCustomers'])->name('admin.dashboard.customers');
    Route::get('/admin/dashboard/customers/{id}', [\App\Http\Controllers\Admin\CustomerController::class, 'getCustomer'])->name('admin.dashboard.customer');
    Route::post('/admin/dashboard/set-order-paid/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'setOrderPaid'])->name('admin.dashboard.set-order-paid');
    Route::delete('/admin/dashboard/set-order-cancel/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'setOrderCancel'])->name('admin.dashboard.set-order-cancel');
    Route::post('/admin/dashboard/set-order-detail-paid/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'setOrderDetailPaid'])->name('admin.dashboard.set-order-detail-paid');
    Route::delete('/admin/dashboard/set-order-detail-cancel/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'setOrderDetailCancel'])->name('admin.dashboard.set-order-detail-cancel');
});
Route::middleware(['auth', 'verified', 'role_or_permission:admin|event-team|business-team|scanner'])->group(function () {
    Route::get('/admin/dashboard/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'getCustomers'])->name('admin.dashboard.customers');
    Route::get('/admin/dashboard/visitor', [\App\Http\Controllers\Admin\VisitorController::class, 'index'])->name('admin.visitor.index');
    Route::get('/admin/dashboard/scanner', [\App\Http\Controllers\Admin\ScannerController::class, 'index'])->name('admin.dashboard.scanner');


});

Route::get('visitor-registration', [\App\Http\Controllers\Visitor\RegistrationController::class, 'index'])->name('visitor.index');

// QR Code Route
Route::get('/email-qr/{id}', [\App\Http\Livewire\Visitor\Registration::class, 'showQrImage'])
    ->name('email.qr');

Route::get('/visitor/auto-login/{token}', function($token) {
    \Log::info("Route accessed with token: {$token}");
    return app(VisitorMailerService::class)->handleAutoLogin($token);
})->name('visitor.auto-login');

Route::get('visitor-activity-status', function(){
    if (!session('visitor_authenticated')) {
        return redirect('/')->with('error', 'Please log in first.');
    }

    $visitor = \App\Models\Visitor::find(session('visitor_id'));

    if (!$visitor) {
        Session::forget(['visitor_authenticated', 'visitor_id', 'visitor_order_id']);
        return redirect('/')->with('error', 'Visitor not found.');
    }

    return view('visitor.activity-status', [
        'visitor' => $visitor,
        'order_id' => session('visitor_order_id')
    ]);
})->name('visitor-activity-status');

// Route::get('visitor-registration', function(){
//     return redirect()->route('event-closed');
// })->name('visitor.index');
Route::get('visitor-registration-ots',
[\App\Http\Controllers\Visitor\RegistrationController::class, 'indexOts'])->name('visitor.index-ots');
// Route::get('visitor-registration-ots',
// function(){
//     return redirect()->route('event-closed');
// })->name('visitor.index-ots');
//  Route::get('visitor-registration', function(){
//     return view('visitor-registration-comming-soon');
//  } )->name('visitor.index');
Route::post('visitor-register', [\App\Http\Controllers\Visitor\RegistrationController::class, 'store'])->name("visitor.register");


Route::middleware('guest')->group(function () {
    Route::get('exhibitor-login', function () {
        return view('exhibitor.login');
    })->name('exhibitor.login');

    Route::get('exhibitor-register', function () {
        return view('exhibitor.register');
    })->name('exhibitor.register');
    // Route::get('exhibitor-register', function () {
    //     return redirect()->route('event-closed');
    // })->name('exhibitor.register');
});


Route::get('visitor-registration-success', function () {
    return view('visitor.registration.success');
})->name('visitor-registration.success');
Route::get('exhibitor-registration-success', function () {
    return view('exhibitor.registration.success');
})->name('exhibitor-registration.success');


Route::get('/under-construction', function () {
    return view('under-construction');
})->name('under-construction');


Route::get('/view-twofactor', function () {
    return view('auth.twoFactor');
});
Route::get('/view-verifyEmail', function () {
    return view('auth.verify-email');
});
Route::get('/view-exhibitorLogin', function () {
    return view('exhibitor.login');
});


Route::get('/recent-event-schedule', function () {
    return view('recent-schedule');
});


Route::get('/event', function () {
    return view('event');
})->name('event');
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/speaker', function () {
    return view('speaker');
})->name('speaker');
Route::get('/klinik-halal', function () {
    return view('klinik-halal');
})->name('klinik-halal');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/booth', function () {
    return view('event-details');
})->name('booth');

require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';


// Ajax Route

Route::get("/get-booths/{flag}", [BoothController::class, 'getBooths'])->name('booth.get-booths');
Route::middleware(['auth', 'verified', 'twofactor'])->group(function () {
    Route::get("/get-cart", [BoothController::class, 'getCart'])->name('booth.get-cart');

    Route::get('/get-booth-details/{id}', [BoothController::class, 'getBooth'])
        ->name('booth.get-booth-details');
    Route::get('/add-booth-to-cart/{id}/{subproductId}', [BoothController::class, 'addBoothToCart'])
        ->name('booth.add-to-cart');
    Route::delete('/delete-booth-in-cart/{id}', [BoothController::class, 'deleteBoothInCart'])
        ->name('booth.delete-booth-in-cart');

    Route::post('/checkout-process', [BoothController::class, 'checkoutProcess'])->name('booth.checkout-process');
    Route::put('/update-exhibitor-profile', [ExhibitorController::class, 'updateProfile'])->name('exhibitor.update-profile');

    Route::get('/exhibitor-file', [ExhibitorController::class, 'getFile'])->name('exhibitor.exhibitor-file');

    Route::delete("/cancel-order/{id}", [OrderController::class, 'cancelOrder'])->name('order.cancel-order');
});

Route::get('/get-captcha/{captchaPath}', function ($captchaPath) {
    $filePath = 'app/public/captcha/'.$captchaPath;
    $path = storage_path($filePath);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
})->name('captcha.get-captcha');


Route::get('/get-visitor-qr/{registrationNumber}/{visitorOrderDetailId}', [\App\Http\Controllers\Visitor\RegistrationController::class, 'getVisitorQr'])->name('visitor.getVisitorQr');

Route::get('/dashboard-for-client', [\App\Http\Controllers\Client\DashboardController::class, 'index'])->name('client.dashboard');
Route::get('/get-booth-details-client/{id}', [App\Http\Controllers\Client\BoothController::class, 'getBooth'])
->name('client.get-booth-details');
Route::get('/get-visitor-chart-data', [\App\Http\Controllers\Client\DashboardController::class, 'getVisitorChartData'])
->name('client.get-visitor-chart-data');

Route::get('/dashboard-for-concert', [\App\Http\Controllers\Concert\DashboardController::class, 'index'])->name('concert.dashboard');
Route::get('/get-concert-chart-data', [\App\Http\Controllers\Concert\DashboardController::class, 'getVisitorChartData'])
->name('concert.get-concertVisitor-chart-data');

Route::get('/dashboard-for-counting-visitor', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('counting.dashboard');

Route::get('/event-closed', function(){
    return view('event-closed');
})->name('event-closed');
