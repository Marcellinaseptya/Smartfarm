<?php

namespace App\Http\Controllers;

use App\Models\ArticleCategory;
use Illuminate\Http\Request;

class ArticleCategoryController extends Controller
{
    public function index()
    {
        return ArticleCategory::with('articles')->get();
    }

    public function store(Request $request)
    {
        return ArticleCategory::create($request->all());
    }

    public function show(ArticleCategory $articleCategory)
    {
        return $articleCategory->load('articles');
    }

    public function update(Request $request, ArticleCategory $articleCategory)
    {
        $articleCategory->update($request->all());
        return $articleCategory;
    }

    public function destroy(ArticleCategory $articleCategory)
    {
        $articleCategory->delete();
        return response()->noContent();
    }
}
