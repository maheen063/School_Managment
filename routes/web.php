<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Display the login form
Route::get('/', function () {
    return view('logins');
});

// Handle the login and redirect to the correct dashboard
Route::post('/login', function (Request $request) {
    $email = $request->input('email');
    $password = $request->input('password');

    // This is a simple, non-secure check for demonstration purposes.
    // Real applications should use a database and proper authentication.
    if ($password === 'password') {
        if ($email === 'student@school.com') {
            return redirect('/student-dashboard');
        } elseif ($email === 'teacher@school.com') {
            return redirect('/teacher-dashboard');
        } elseif ($email === 'management@school.com') {
            return redirect('/management-dashboard');
        }
    }

    // If login fails, redirect back to the login page with an error.
    return redirect('/')->with('error', 'Invalid credentials.');
});

// Student Dashboard
Route::get('/student-dashboard', function () {
    return view('students');
})->name('student-dashboard');

// Teacher Dashboard
Route::get('/teacher-dashboard', function () {
    return view('teachers');
})->name('teacher-dashboard');

// Management Dashboard
Route::get('/management-dashboard', function () {
    return view('management');
})->name('management-dashboard');