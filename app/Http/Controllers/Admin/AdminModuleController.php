<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminModuleController extends Controller
{
    public function index()
    {
        $modules = Module::orderBy('order')->get();
        return view('admin.modules.index', compact('modules'));
    }

    public function create()
    {
        return view('admin.modules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
            'order' => 'integer|min:0',
            'thumbnail_file' => 'nullable|image|max:2048',
            'file_upload' => 'nullable|file|max:10240', // 10MB max
            'file_url' => 'nullable|url|max:255',
        ]);

        $module = new Module($validated);
        
        if (empty($module->category)) {
            $module->category = 'Umum';
        }

        if ($request->hasFile('thumbnail_file')) {
            $module->thumbnail = $request->file('thumbnail_file')->store('modules/thumbnails', 'public');
        }

        if ($request->hasFile('file_upload')) {
            $module->file_url = '/storage/' . $request->file('file_upload')->store('modules/files', 'public');
        } elseif (!empty($validated['file_url'])) {
            $module->file_url = $validated['file_url'];
        }

        $module->save();

        return redirect()->route('admin.modules.index')->with('success', 'Modul berhasil ditambahkan.');
    }

    public function edit(Module $module)
    {
        return view('admin.modules.edit', compact('module'));
    }

    public function update(Request $request, Module $module)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
            'order' => 'integer|min:0',
            'thumbnail_file' => 'nullable|image|max:2048',
            'file_upload' => 'nullable|file|max:10240',
            'file_url' => 'nullable|string|max:255',
        ]);

        $module->fill($validated);

        if (empty($module->category)) {
            $module->category = 'Umum';
        }

        if ($request->hasFile('thumbnail_file')) {
            if ($module->thumbnail && Storage::disk('public')->exists($module->thumbnail)) {
                Storage::disk('public')->delete($module->thumbnail);
            }
            $module->thumbnail = $request->file('thumbnail_file')->store('modules/thumbnails', 'public');
        }

        if ($request->hasFile('file_upload')) {
            $module->file_url = '/storage/' . $request->file('file_upload')->store('modules/files', 'public');
        } elseif ($request->filled('file_url')) {
            $module->file_url = $validated['file_url'];
        }

        $module->save();

        return redirect()->route('admin.modules.index')->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(Module $module)
    {
        if ($module->thumbnail && Storage::disk('public')->exists($module->thumbnail)) {
            Storage::disk('public')->delete($module->thumbnail);
        }
        $module->delete();

        return redirect()->route('admin.modules.index')->with('success', 'Modul berhasil dihapus.');
    }

    public function toggleStatus(Module $module)
    {
        $module->status = $module->status === 'published' ? 'draft' : 'published';
        $module->save();

        return redirect()->back()->with('success', 'Status modul berhasil diubah.');
    }
}
