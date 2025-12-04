<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
            'source_url' => 'nullable|url',
            'published_at' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $validated['image_url'] = asset('storage/' . $path);
        }

        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(Article $article)
    {
        $categories = \App\Models\Category::all();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
            'source_url' => 'nullable|url',
            'published_at' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $validated['image_url'] = asset('storage/' . $path);
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Article deleted successfully.');
    }

    public function sync(\Illuminate\Http\Request $request, \App\Services\NewsScraperService $scraper)
    {
        $request->validate([
            'url' => 'required|url',
        ]);

        try {
            $count = $scraper->syncNews($request->input('url'));
            return redirect()->route('admin.articles.index')->with('success', "Successfully synced $count articles from " . $request->input('url'));
        } catch (\Exception $e) {
            return redirect()->route('admin.articles.index')->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }
}
