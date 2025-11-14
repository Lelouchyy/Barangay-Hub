<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.homepage');
});
Route::get('admindashboard', function () {
    return view('admin.admindashboard');
})->name('admin.dashboard');


Route::get('adminproject', function () {
    return view('admin.project');
})->name('admin.project');


Route::get('adminbudget', function () {
    return view('admin.budget');
})->name('admin.budget');

Route::get('adminannouncement', function () {
    return view('admin.announcement');
})->name('admin.announcement');

Route::get('adminrequest', function () {
    return view('admin.request');
})->name('admin.request');

Route::get('adminresidents', function () {
    return view('admin.residents');
})->name('admin.residents');

Route::get('userdashboard', function () {
    return view('user.userdashboard');
})->name('user.dashboard');

Route::get('userrequestdocs', function () {
    return view('user.requestdocs');
})->name('user.requestdocs');

Route::get('userdocumentstatus', function () {
    return view('user.documentstatus');
})->name('user.documentstatus');
Route::get('userprofilepage', function () {
    return view('user.profilepage');
})->name('user.profile');

