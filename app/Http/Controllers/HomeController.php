<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Article::latest()->take(30)->get();
        $categories = \App\Models\Category::with(['articles' => function($query) {
            $query->latest()->take(4);
        }])->get();
        
        return view('home', compact('featured', 'categories'));
    }

    public function show(Article $article)
    {
        $categories = \App\Models\Category::all();
        return view('articles.show', compact('article', 'categories'));
    }
}
