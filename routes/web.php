<?php


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/login', [\App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->middleware('guest');
Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pages', \App\Http\Controllers\Admin\PageController::class)->except(['show', 'destroy']);
});

Route::get('/pages/{slug}', [\App\Http\Controllers\PublicPageController::class, 'show'])->name('pages.show');

Route::get('/sitemap.xml', function () {
    $urls = collect([url('/')])->merge(
        \App\Models\Page::where('status', 'published')->get()->map(fn ($p) => route('pages.show', $p->slug))
    );

    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $u) {
        $xml .= '<url><loc>' . e($u) . '</loc></url>';
    }
    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
});

Route::middleware('auth')->get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('student.dashboard');
})->name('dashboard');

Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
});

Route::get('/switch-account', function (\Illuminate\Http\Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('switch-account');

// Role-aware login and home redirect. Keep these at the END of this file:
// when two routes share the same method and URL, Laravel uses the last one.
Route::post('/login', [\App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->middleware('guest');
Route::get('/home', fn () => redirect()->route('dashboard'))->middleware('auth')->name('home');

Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('students', \App\Http\Controllers\Admin\StudentController::class)->except(['show', 'destroy']);
});

Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('results', [\App\Http\Controllers\Admin\ResultController::class, 'index'])->name('results.index');
    Route::post('results', [\App\Http\Controllers\Admin\ResultController::class, 'store'])->name('results.store');

    Route::get('fees', [\App\Http\Controllers\Admin\FeeController::class, 'index'])->name('fees.index');
    Route::post('fees', [\App\Http\Controllers\Admin\FeeController::class, 'update'])->name('fees.update');
    Route::post('fees/bulk', [\App\Http\Controllers\Admin\FeeController::class, 'bulk'])->name('fees.bulk');

    Route::get('eligibility', [\App\Http\Controllers\Admin\EligibilityController::class, 'index'])->name('eligibility.index');
});

Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('students/import', [\App\Http\Controllers\Admin\StudentImportController::class, 'create'])->name('students.import');
    Route::get('students/import/template', [\App\Http\Controllers\Admin\StudentImportController::class, 'template'])->name('students.import.template');
    Route::post('students/import', [\App\Http\Controllers\Admin\StudentImportController::class, 'store'])->name('students.import.store');
});

Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::get('results', [\App\Http\Controllers\Student\ResultController::class, 'index'])->name('results');
    Route::get('fees', [\App\Http\Controllers\Student\FeeController::class, 'index'])->name('fees');
    Route::get('registration', [\App\Http\Controllers\Student\RegistrationController::class, 'index'])->name('registration');
});
