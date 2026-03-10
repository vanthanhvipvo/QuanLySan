<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{ 
    public function index()
    {
        // Check if admin route
        if (request()->is('admin/*')) {
            $news = News::orderByDesc('published_at')->paginate(10);
            return view('admin.news.index', compact('news'));
        }

        // Public index
        $news = News::orderByDesc('published_at')->get();
        return view('news.index', compact('news'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only(['title', 'summary', 'content']);
        $data['published_at'] = $request->filled('published_at') ? $request->published_at : now();

        // Generate slug
        $data['slug'] = Str::slug($request->title);

        // Ưu tiên FILE
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news_images', 'public');
            $data['image'] = $path;
        }
        // Nếu không có file thì lấy URL
        elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        News::create($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Tin tức đã được thêm thành công!');
    }

    public function show($id)
    {
        // Check if admin route
        if (request()->is('admin/*')) {
            $news = News::findOrFail($id);
            return view('admin.news.show', compact('news'));
        }

        // Public show
        $item = News::where('slug', $id)->firstOrFail();

        // Lấy tin liên quan (trừ bài hiện tại, lấy 3 bài mới nhất)
        $relatedNews = News::where('id', '!=', $item->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('news.show', compact('item', 'relatedNews'));
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only(['title', 'summary', 'content', 'published_at']);

        // Update slug if title changed
        if ($request->title !== $news->title) {
            $data['slug'] = Str::slug($request->title);
        }

        // Upload file mới
        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu là file local
            if ($news->image && !str_starts_with($news->image, 'http')) {
                Storage::disk('public')->delete($news->image);
            }

            $path = $request->file('image')->store('news_images', 'public');
            $data['image'] = $path;
        }
        // Hoặc cập nhật bằng URL
        elseif ($request->filled('image_url')) {
            // Xóa ảnh cũ nếu là file local
            if ($news->image && !str_starts_with($news->image, 'http')) {
                Storage::disk('public')->delete($news->image);
            }

            $data['image'] = $request->image_url;
        }

        $news->update($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Tin tức đã được cập nhật thành công!');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // Delete image
        if ($news->image && !str_starts_with($news->image, 'http')) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Tin tức đã được xóa thành công!');
    }
}
