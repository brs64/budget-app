<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;

Route::resource('users', UserController::class);

// show login form
Route::get('login', function () {
    if (Auth::check()) {
        return redirect()->route('users.show', Auth::id());
    }
    return view('users.login');
})->name('login');

// handle login POST
Route::post('login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required','email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('users.show', Auth::id()));
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
})->name('login.attempt');

// lightweight placeholder for register
Route::get('register', function () {
    // redirect to user creation page (or replace with a real register page)
    return redirect()->route('users.create');
})->name('register');

Route::get('show', function () {
    // only redirect to users.show if someone is authenticated
    if (Auth::check()) {
        return redirect()->route('users.show', Auth::id());
    }
    // not authenticated -> send to login (or register) instead
    return redirect()->route('login');
})->name('show');

// accept POST logout to satisfy forms calling route('logout')
Route::post('logout', function (Request $request) {
     Auth::logout();

    // invalidate the session and regenerate CSRF token
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/')->with('success', 'Logged out.');
})->name('logout');

Route::get('/', function () {
    return view('welcome');
});