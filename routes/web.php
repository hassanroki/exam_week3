<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/resume', function () {
    return view('pages.resume_page');
});

Route::get('/projects', function () {
    return view('pages.project_page');
});

Route::get('/contact', function () {
    return view('pages.contact_page');
});
