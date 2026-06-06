<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;






Route::get('/remigrate', function(){
    Artisan::call('migrate:fresh');
    Artisan::call('db:seed DatabaseSeeder');
    $url = route('login');
    echo "<script>setTimeout(()=>{window.location = '$url'},1000)</script>";
    dd('Tables Refreshed');
})->name('remigrate');


Route::get('/clear', function(){
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    $url = route('login');
    echo "<script>setTimeout(()=>{window.location = '$url'},1000)</script>";
    dd('Cache Refreshed');
})->name('clear');

Route::get('/dtest', function(){
    auth()->user()->update(['balance' => 100]);
    return redirect()->back();
})->name('dtest');
