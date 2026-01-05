<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//Route::get('/', function () {
//    return response()->json([
//        'message' => 'فروشگاه API فعال است 🚀',
//        'version' => '1.0',
//        'docs' => url('/api/documentation')
//    ]);
//});
//Route::get('/hello', function () {
//    return 'سلام دنیا! Laravel کار می‌کنه!';
//});
//Route::get('/user/{id}', function ($id) {
//    return "پروفایل کاربر شماره: " . $id;
//});
