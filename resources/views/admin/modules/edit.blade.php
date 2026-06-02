<x-layouts.admin title="Edit Modul - Admin Mental Guide">
    <x-slot name="pageTitle">Edit Modul</x-slot>
    <x-slot name="pageSubtitle">Perbarui informasi modul materi</x-slot>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden p-6">
        <form action="{{ route('admin.modules.update', $module) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Modul <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $module->title) }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $module->category) }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
                    @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">{{ old('description', $module->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Thumbnail -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Thumbnail Baru <span class="text-gray-400 font-normal">(Opsional)</span></label>
                    @if($module->thumbnail)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $module->thumbnail) }}" alt="Current Thumbnail" class="h-20 rounded-lg object-cover border border-gray-200">
                        </div>
                    @endif
                    <input type="file" name="thumbnail_file" accept="image/*" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0c5959]/10 file:text-[#0c5959] hover:file:bg-[#0c5959]/20 transition-all cursor-pointer">
                    @error('thumbnail_file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- File or URL -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Upload File Baru <span class="text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="file" name="file_upload" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0c5959]/10 file:text-[#0c5959] hover:file:bg-[#0c5959]/20 transition-all cursor-pointer">
                    @error('file_upload') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="md:col-start-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Link Eksternal</label>
                    <input type="text" name="file_url" value="{{ old('file_url', str_starts_with($module->file_url ?? '', '/storage') ? '' : $module->file_url) }}" placeholder="https://..." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
                    @if(str_starts_with($module->file_url ?? '', '/storage'))
                        <p class="text-xs text-gray-400 mt-1">Saat ini menggunakan file terupload: {{ basename($module->file_url) }}</p>
                    @endif
                    @error('file_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
                        <option value="draft" {{ old('status', $module->status) == 'draft' ? 'selected' : '' }}>Draft (Sembunyikan)</option>
                        <option value="published" {{ old('status', $module->status) == 'published' ? 'selected' : '' }}>Published (Tampilkan)</option>
                    </select>
                </div>

                <!-- Order -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Urutan Tampil <span class="text-red-500">*</span></label>
                    <input type="number" name="order" value="{{ old('order', $module->order) }}" min="0" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('admin.modules.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0c5959] hover:bg-[#0a4747] text-white text-sm font-semibold transition-colors shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
