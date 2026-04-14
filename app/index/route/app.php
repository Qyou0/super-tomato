<?php

use think\facade\Route;

Route::get('/', 'Index/index');

Route::get('about', 'About/index');
Route::get('news', 'NewsC/index');
Route::get('news/:id', 'NewsC/detail');
Route::get('product', 'ProductC/index');
Route::get('product/:id', 'ProductC/detail');
Route::get('contact', 'Contact/index');
Route::get('message', 'MessageC/index');
Route::post('message/submit', 'MessageC/submit');
