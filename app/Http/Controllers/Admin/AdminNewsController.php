<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminNewsController extends Controller
{
    /* ──────────────────────────────────────────────
     |  INDEX – list + search + filter
     ─────────────────────────────────────────────── */
    public function index(Request $request)
    {
        $query = News::latest();

        // Filter by status tab
        if ($request->filled('status') && in_array($request->status, ['published', 'draft'])) {
            $query->status($request->status);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $news       = $query->paginate(10)->withQueryString();
        $totalAll   = News::count();
        $totalPublished = News::where('status', 'published')->count();
        $totalDraft = News::where('status', 'draft')->count();

        return view('admin.news.index', compact('news', 'totalAll', 'totalPublished', 'totalDraft'));
    }

    /* ──────────────────────────────────────────────
     |  CREATE
     ─────────────────────────────────────────────── */
    public function create()
    {
        return view('admin.news.create');
    }

    /* ──────────────────────────────────────────────
     |  STORE
     ─────────────────────────────────────────────── */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'subtitle'     => 'nullable|string|max:255',
            'category'     => 'required|string',
            'tags'         => 'nullable|string',
            'author'       => 'required|string|max:255',
            'published_at' => 'required|date',
            'content'      => 'required|string',
            'status'       => 'required|in:published,draft',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_highlight' => 'nullable|boolean',
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('news/thumbnails', 'public');
        }

        $validated['is_highlight'] = $request->boolean('is_highlight');

        News::create($validated);

        $msg = $validated['status'] === 'draft'
            ? 'Berita berhasil disimpan sebagai draft.'
            : 'Berita berhasil dipublikasikan!';

        return redirect()->route('admin.news.index')->with('success', $msg);
    }

    /* ──────────────────────────────────────────────
     |  EDIT
     ─────────────────────────────────────────────── */
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    /* ──────────────────────────────────────────────
     |  UPDATE
     ─────────────────────────────────────────────── */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'subtitle'     => 'nullable|string|max:255',
            'category'     => 'required|string',
            'tags'         => 'nullable|string',
            'author'       => 'required|string|max:255',
            'published_at' => 'required|date',
            'content'      => 'required|string',
            'status'       => 'required|in:published,draft',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_highlight' => 'nullable|boolean',
        ]);

        // Handle thumbnail update
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail
            if ($news->thumbnail) {
                Storage::disk('public')->delete($news->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('news/thumbnails', 'public');
        }

        $validated['is_highlight'] = $request->boolean('is_highlight');

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui!');
    }

    /* ──────────────────────────────────────────────
     |  DESTROY
     ─────────────────────────────────────────────── */
    public function destroy(News $news)
    {
        // Delete thumbnail file
        if ($news->thumbnail) {
            Storage::disk('public')->delete($news->thumbnail);
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus!');
    }

    /* ──────────────────────────────────────────────
     |  SHOW (optional – redirect ke edit)
     ─────────────────────────────────────────────── */
    public function show(News $news)
    {
        return redirect()->route('admin.news.edit', $news);
    }
}
