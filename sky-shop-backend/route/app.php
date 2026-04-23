<?php

use think\facade\Route;

Route::group('api', function () {
    Route::get('home/banners', 'Home/banners');
    Route::get('home/categories', 'Home/categories');
    Route::get('home/hot_goods', 'Home/hotGoods');
    Route::get('home/recommend_goods', 'Home/recommendGoods');

    Route::get('goods/list', 'Goods/list');
    Route::get('goods/detail', 'Goods/detail');
    Route::get('goods/specs', 'Goods/specs');
    Route::get('goods/comments', 'Goods/comments');

    Route::post('user/login', 'User/login');
    Route::post('user/register', 'User/register');
    Route::get('user/info', 'User/info');
    Route::put('user/update', 'User/update');
    Route::post('user/upload_avatar', 'User/uploadAvatar');

    Route::get('cart/list', 'Cart/list');
    Route::post('cart/add', 'Cart/add');
    Route::put('cart/update', 'Cart/update');
    Route::post('cart/remove', 'Cart/remove');

    Route::post('order/create', 'Order/create');
    Route::get('order/list', 'Order/list');
    Route::get('order/detail', 'Order/detail');
    Route::put('order/cancel', 'Order/cancel');
    Route::put('order/confirm', 'Order/confirm');
    Route::post('order/refund', 'Order/refund');

    Route::get('address/list', 'Address/list');
    Route::get('address/detail', 'Address/detail');
    Route::post('address/save', 'Address/save');
    Route::delete('address/remove', 'Address/remove');
    Route::put('address/set_default', 'Address/setDefault');

    Route::get('favorite/list', 'Favorite/list');
    Route::post('favorite/add', 'Favorite/add');
    Route::post('favorite/remove', 'Favorite/remove');
    Route::get('favorite/check', 'Favorite/check');

    Route::get('coupon/list', 'Coupon/list');
    Route::post('coupon/receive', 'Coupon/receive');
    Route::get('coupon/available', 'Coupon/available');
});

Route::group('admin', function () {
    Route::post('auth/login', 'admin.Auth/login');
    Route::get('auth/info', 'admin.Auth/info');

    Route::get('dashboard', 'admin.Dashboard/index');

    Route::get('goods/list', 'admin.GoodsManage/list');
    Route::post('goods/save', 'admin.GoodsManage/save');
    Route::delete('goods/delete', 'admin.GoodsManage/delete');
    Route::post('goods/upload', 'admin.GoodsManage/upload');

    Route::get('category/list', 'admin.CategoryManage/list');
    Route::post('category/save', 'admin.CategoryManage/save');
    Route::delete('category/delete', 'admin.CategoryManage/delete');

    Route::get('order/list', 'admin.OrderManage/list');
    Route::get('order/detail', 'admin.OrderManage/detail');
    Route::post('order/ship', 'admin.OrderManage/ship');
    Route::post('order/refund_approve', 'admin.OrderManage/refundApprove');

    Route::get('user/list', 'admin.UserManage/list');
    Route::post('user/update_status', 'admin.UserManage/updateStatus');

    Route::get('banner/list', 'admin.BannerManage/list');
    Route::post('banner/save', 'admin.BannerManage/save');
    Route::delete('banner/delete', 'admin.BannerManage/delete');
    Route::post('banner/upload', 'admin.BannerManage/upload');

    Route::get('coupon/list', 'admin.CouponManage/list');
    Route::post('coupon/save', 'admin.CouponManage/save');
    Route::delete('coupon/delete', 'admin.CouponManage/delete');
});
