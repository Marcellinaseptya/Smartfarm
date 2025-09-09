<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::apiResources([
    'users' => UserController::class,
    'products' => ProductController::class,
    'orders' => OrderController::class,
    'order-items' => OrderItemController::class,
    'reviews' => ReviewController::class,
    'article-categories' => ArticleCategoryController::class,
    'articles' => ArticleController::class,
    'carts' => CartController::class,
]);
