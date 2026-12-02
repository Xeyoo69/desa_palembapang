<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::with(['category','author'])->latest()->paginate(15);
        return view('admin.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.news.form', ['item' => null, 'categories' => NewsCategory::orderBy('name')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'=>['required','string','max:255'], 'news_category_id'=>['nullable','exists:news_categories,id'],
            'excerpt'=>['nullable','string','max:1000'], 'content'=>['required','string'],
            'status'=>['required','in:draft,published'], 'published_at'=>['nullable','date'],
            'thumbnail'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);
        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $suffix = 2;

        while (News::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        $validated['slug'] = $slug;
        $validated['author_id'] = $request->user()->id;
        if ($validated['status'] === 'published' && empty($validated['published_at'])) $validated['published_at'] = now();
        if ($request->hasFile('thumbnail')) $validated['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        News::create($validated);
        return redirect()->route('admin.news.index')->with('success','Berita berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.news.edit', News::findOrFail($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('admin.news.form', [
            'item' => News::findOrFail($id),
            'categories' => NewsCategory::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = News::findOrFail($id);
        $validated = $request->validate([
            'title'=>['required','string','max:255'], 'news_category_id'=>['nullable','exists:news_categories,id'],
            'excerpt'=>['nullable','string','max:1000'], 'content'=>['required','string'],
            'status'=>['required','in:draft,published'], 'published_at'=>['nullable','date'],
            'thumbnail'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);
        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $suffix = 2;

        while (News::withTrashed()->where('slug', $slug)->where('id', '!=', $item->id)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        $validated['slug'] = $slug;
        if ($validated['status'] === 'published' && empty($validated['published_at'])) $validated['published_at'] = now();
        if ($request->hasFile('thumbnail')) {
            if ($item->thumbnail) {
                Storage::disk('public')->delete($item->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        }
        $item->update($validated);
        return redirect()->route('admin.news.index')->with('success','Berita berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = News::findOrFail($id);

        if ($item->thumbnail) {
            Storage::disk('public')->delete($item->thumbnail);
        }

        $item->delete();
        return redirect()->route('admin.news.index')->with('success','Berita berhasil dihapus.');
    }
}
