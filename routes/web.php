<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Technician\ProfileController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\RepairChatController;

/*
|--------------------------------------------------------------------------
| Root - Redirect to Sign In
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/sign-in-static');
})->name('home');

/*
|--------------------------------------------------------------------------
| Sign In (GET/POST)
|--------------------------------------------------------------------------
*/
Route::get('/sign-in-static', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('pages.sign-in-static');
})->name('login');

Route::post('/sign-in-static', function (Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ], [
        'email.required' => 'Email is required.',
        'email.email' => 'Email must be a valid email address.',
        'password.required' => 'Password is required.',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->withInput($request->only('email'));
})->name('login.submit');

/*
|--------------------------------------------------------------------------
| Registration (GET/POST)
|--------------------------------------------------------------------------
*/
Route::get('/register', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('pages.sign-up-static');
})->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'phone_number' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'terms' => ['accepted'],
    ], [
        'name.required' => 'Name is required.',
        'phone_number.required' => 'Phone number is required.',
        'email.required' => 'Email is required.',
        'email.email' => 'Email must be a valid email address.',
        'email.unique' => 'Email already exists.',
        'password.required' => 'Password is required.',
        'password.min' => 'Password must be at least 8 characters.',
        'password.confirmed' => 'Password confirmation does not match.',
        'terms.accepted' => 'You must accept the terms and conditions.',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'phone_number' => $validated['phone_number'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard');
})->name('register.submit');

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (AUTH ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Dashboard (Admin & Technician share route)
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', fn () => view('pages.user-profile'))->name('profile');
    Route::get('/profile-static', fn () => view('pages.profile-static'))->name('profile-static');

    /*
    |--------------------------------------------------------------------------
    | Technician Profile Routes - FIXED DELETE ROUTE
    |--------------------------------------------------------------------------
    */
    Route::prefix('technician')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show'])->name('technician.profile');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('technician.profile.edit');
        Route::post('/profile/update', [ProfileController::class, 'update'])->name('technician.profile.update');
        Route::delete('/profile/delete', [ProfileController::class, 'destroy'])->name('technician.profile.delete');
        // routes/web.php
        Route::post('/profile/image', [ProfileController::class, 'updateImage'])->name('technician.profile.image.update')->middleware('auth');

    });

    /*
    |--------------------------------------------------------------------------
    | Repair Routes
    |--------------------------------------------------------------------------
    */
    Route::resource('repairs', RepairController::class);

    Route::post('repairs/{repair}/pause',  [RepairController::class, 'pause'])->name('repairs.pause');
    Route::post('repairs/{repair}/resume', [RepairController::class, 'resume'])->name('repairs.resume');
    Route::post('repairs/{repair}/finish', [RepairController::class, 'finish'])->name('repairs.finish');
    Route::put('/repairs/{repair}/abandon', [RepairController::class, 'abandon'])->name('repairs.abandon');
    Route::delete('/repairs/{repair}', [RepairController::class, 'destroy'])->name('repairs.destroy');
    Route::post('repairs/{repair}/chat', [RepairController::class, 'chat'])->name('repairs.chat');
    Route::post('repairs/{repair}/chat/stream', [RepairController::class, 'chatStream'])->name('repairs.chat.stream');
    
    // Diagnosis Workflow Routes
    Route::get('repairs/{repair}/diagnosis', [RepairController::class, 'diagnosis'])->name('repairs.diagnosis');
    Route::post('repairs/{repair}/diagnosis/submit', [RepairController::class, 'submitDiagnosis'])->name('repairs.diagnosis.submit');
    Route::get('repairs/{repair}/diagnosis-result', [RepairController::class, 'diagnosisResult'])->name('repairs.diagnosis-result');
    Route::post('repairs/{repair}/end-session', [RepairController::class, 'endSession'])->name('repairs.end-session');
    
    // Repair Steps Workflow Routes
    Route::post('repairs/{repair}/start-repair', [RepairController::class, 'startRepair'])->name('repairs.start-repair');
    Route::get('repairs/{repair}/repair-steps', [RepairController::class, 'repairSteps'])->name('repairs.repair-steps');
    Route::post('repairs/{repair}/next-step', [RepairController::class, 'nextStep'])->name('repairs.next-step');
    Route::post('repairs/{repair}/stop-repair', [RepairController::class, 'stopRepair'])->name('repairs.stop-repair');
    Route::post('repairs/{repair}/pause-repair', [RepairController::class, 'pauseRepair'])->name('repairs.pause-repair');
    
    // Repair Summary Route
    Route::get('repairs/{repair}/summary', [RepairController::class, 'summary'])->name('repairs.summary');
    // // Repair status actions
    // Route::post('repairs/{repair}/pause', [RepairController::class, 'pause'])->name('repairs.pause');

    // Route::post('repairs/{repair}/finish', [RepairController::class, 'finish'])->name('repairs.finish');

    /*|
    | Find Shops Page
    |--------------------------------------------------------------------------*/
    Route::get('/find-shops', fn () => view('pages.find-shops'))
    ->name('find-shops');

    /*
    |--------------------------------------------------------------------------
    | Argon Example Pages
    |--------------------------------------------------------------------------
    */
    Route::get('/virtual-reality', fn () => view('pages.virtual-reality'))->name('virtual-reality');
    Route::get('/rtl', fn () => view('pages.rtl'))->name('rtl');
    Route::get('/tables', fn () => view('pages.tables'))->name('tables');
    Route::get('/billing', fn () => view('pages.billing'))->name('billing');
    Route::get('/user-management', fn () => view('pages.user-management'))->name('user-management');

    /*
    |--------------------------------------------------------------------------
    | Dynamic Page Loader
    |--------------------------------------------------------------------------
    */
    Route::get('/page/{page}', function ($page) {
        if (view()->exists('pages.' . $page)) {
            return view('pages.' . $page);
        }
        abort(404);
    })->name('page');
});

/*
|--------------------------------------------------------------------------
| Guest-Only Pages (Auth Screens)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/sign-in-static', fn () => view('pages.sign-in-static'))
        ->name('sign-in-static');

    Route::get('/sign-up-static', fn () => view('pages.sign-up-static'))
        ->name('sign-up-static');
});
