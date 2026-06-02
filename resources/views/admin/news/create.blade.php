<x-layouts.admin title="Tambah Berita - Admin Mental Guide">
    <x-slot name="pageTitle">Tambah Berita</x-slot>
    <x-slot name="pageSubtitle">Isi form berikut untuk menambahkan berita baru</x-slot>

    <div class="max-w-3xl mx-auto">

        <!-- Step Indicator -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-8 py-6 mb-6">
            <div class="flex items-center gap-0">
                <!-- Step 1 -->
                <div class="flex flex-col items-center" id="step-indicator-1">
                    <div class="w-10 h-10 rounded-full bg-[#0c5959] text-white flex items-center justify-center font-bold text-sm shadow-md transition-all duration-300">
                        01
                    </div>
                    <span class="text-xs font-semibold text-[#0c5959] mt-2">News Overview</span>
                </div>

                <!-- Line -->
                <div class="flex-1 mx-3 mb-5">
                    <div class="h-0.5 bg-gray-200 relative">
                        <div id="step-line" class="h-full bg-[#0c5959] transition-all duration-500 w-0"></div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex flex-col items-center" id="step-indicator-2">
                    <div id="step2-circle"
                        class="w-10 h-10 rounded-full border-2 border-gray-200 text-gray-400 flex items-center justify-center font-bold text-sm transition-all duration-300">
                        02
                    </div>
                    <span id="step2-label" class="text-xs font-semibold text-gray-400 mt-2 transition-colors duration-300">News Content</span>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" id="news-form">
                @csrf

                {{-- ============ STEP 1: NEWS OVERVIEW ============ --}}
                <div id="step-1" class="px-8 py-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-1">Submit Your News</h2>
                    <p class="text-sm text-gray-500 mb-8">Fill in the details below to add your news to the platform.</p>

                    <!-- Title + Highlight -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Title <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-4">
                            <input type="text" name="title" id="title"
                                placeholder="e.g., Pentingnya Kesehatan Mental di Era Digital"
                                value="{{ old('title') }}"
                                class="flex-1 px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all @error('title') border-red-400 @enderror">
                            <label class="flex items-center gap-2 cursor-pointer whitespace-nowrap">
                                <div class="relative">
                                    <input type="checkbox" name="is_highlight" id="is_highlight" class="sr-only peer" {{ old('is_highlight') ? 'checked' : '' }}>
                                    <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:bg-[#0c5959] transition-colors"></div>
                                    <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-600">Highlight News</span>
                            </label>
                        </div>
                        <p class="text-xs text-gray-400 mt-1.5">Enter the main title of your article</p>
                        @error('title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Sub Title -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sub Title</label>
                        <input type="text" name="subtitle" id="subtitle"
                            placeholder="e.g., Panduan lengkap menjaga kesehatan jiwa di tengah era modern"
                            value="{{ old('subtitle') }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
                        <p class="text-xs text-gray-400 mt-1.5">Enter a brief subtitle (optional)</p>
                    </div>

                    <!-- News Category -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            News Category <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="category" id="category"
                                class="w-full appearance-none px-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all bg-white cursor-pointer @error('category') border-red-400 @enderror">
                                <option value="">Select a category</option>
                                <option value="kesehatan" {{ old('category') == 'kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="tips" {{ old('category') == 'tips' ? 'selected' : '' }}>Tips & Trik</option>
                                <option value="teknologi" {{ old('category') == 'teknologi' ? 'selected' : '' }}>Teknologi</option>
                                <option value="wellness" {{ old('category') == 'wellness' ? 'selected' : '' }}>Wellness</option>
                                <option value="edukasi" {{ old('category') == 'edukasi' ? 'selected' : '' }}>Edukasi</option>
                                <option value="inspirasi" {{ old('category') == 'inspirasi' ? 'selected' : '' }}>Inspirasi</option>
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        @error('category') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tags -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Tags <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 flex flex-wrap items-center gap-2 px-4 py-2.5 border border-gray-200 rounded-xl min-h-[46px] focus-within:ring-2 focus-within:ring-[#0c5959]/30 focus-within:border-[#0c5959] transition-all" id="tags-container">
                                <input type="text" id="tag-input" placeholder="e.g., Teknologi"
                                    class="flex-1 min-w-[120px] text-sm outline-none border-none p-0 bg-transparent">
                            </div>
                            <button type="button" onclick="addTag()"
                                class="w-10 h-10 bg-gray-800 hover:bg-gray-700 text-white rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>
                        <input type="hidden" name="tags" id="tags-value" value="{{ old('tags') }}">
                        <p class="text-xs text-gray-400 mt-1.5">Click the "+" button to add more tags</p>
                    </div>

                    <!-- Publish Date & Time -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Publish Date & Time <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="published_at" id="published_at"
                            value="{{ old('published_at') }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all @error('published_at') border-red-400 @enderror">
                        <p class="text-xs text-gray-400 mt-1.5">Select publish date & time</p>
                        @error('published_at') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Author -->
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Author <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="author" id="author"
                            placeholder="e.g., Dr. Siti Rahma"
                            value="{{ old('author', auth()->user()->name ?? '') }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all @error('author') border-red-400 @enderror">
                        <p class="text-xs text-gray-400 mt-1.5">Enter the author's name</p>
                        @error('author') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Next Button -->
                    <div class="flex justify-end">
                        <button type="button" onclick="goToStep(2)"
                            class="px-8 py-3 bg-[#0c5959] hover:bg-[#0a4747] text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">
                            Next →
                        </button>
                    </div>
                </div>

                {{-- ============ STEP 2: NEWS CONTENT ============ --}}
                <div id="step-2" class="px-8 py-8 hidden">
                    <h2 class="text-xl font-bold text-gray-900 mb-1">News Content</h2>
                    <p class="text-sm text-gray-500 mb-8">Upload a thumbnail and write the full content of your article.</p>

                    <!-- Thumbnail Upload -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Thumbnail / Cover Image <span class="text-red-500">*</span>
                        </label>
                        <label for="thumbnail" id="upload-area"
                            class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer hover:border-[#0c5959] hover:bg-teal-50/30 transition-all group relative overflow-hidden">
                            <!-- Preview -->
                            <img id="thumbnail-preview" src="" alt="Preview" class="absolute inset-0 w-full h-full object-cover rounded-2xl hidden">
                            <!-- Upload Icon -->
                            <div id="upload-placeholder" class="flex flex-col items-center justify-center gap-2 relative z-10">
                                <div class="w-12 h-12 rounded-full bg-gray-100 group-hover:bg-teal-100 flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5 text-gray-400 group-hover:text-[#0c5959] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-500">
                                    <span class="font-semibold text-[#0c5959] group-hover:underline">Click to upload</span>
                                    <span> or drag and drop</span>
                                </p>
                                <p class="text-xs text-gray-400">PNG, JPG, WEBP up to 5MB</p>
                            </div>
                            <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="hidden" onchange="previewImage(this)">
                        </label>
                    </div>

                    <!-- Rich Text Editor -->
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Content <span class="text-red-500">*</span>
                        </label>
                        <p class="text-xs text-gray-400 mb-2">Enter the full content of your article here</p>

                        <!-- Toolbar -->
                        <div class="border border-gray-200 rounded-t-xl bg-gray-50 px-3 py-2.5 flex items-center gap-1 flex-wrap">
                            <button type="button" onclick="execCmd('undo')" title="Undo" class="toolbar-btn">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6M3 10l6-6"/></svg>
                            </button>
                            <button type="button" onclick="execCmd('redo')" title="Redo" class="toolbar-btn">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10H11a8 8 0 00-8 8v2M21 10l-6 6M21 10l-6-6"/></svg>
                            </button>
                            <div class="w-px h-5 bg-gray-300 mx-1"></div>
                            <button type="button" onclick="execCmd('bold')" title="Bold" class="toolbar-btn font-bold text-sm">B</button>
                            <button type="button" onclick="execCmd('italic')" title="Italic" class="toolbar-btn italic text-sm">I</button>
                            <button type="button" onclick="execCmd('underline')" title="Underline" class="toolbar-btn underline text-sm">U</button>
                            <button type="button" onclick="execCmd('strikeThrough')" title="Strikethrough" class="toolbar-btn line-through text-sm">S</button>
                            <div class="w-px h-5 bg-gray-300 mx-1"></div>
                            <button type="button" onclick="execCmd('insertUnorderedList')" title="Bullet List" class="toolbar-btn text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            </button>
                            <button type="button" onclick="execCmd('insertOrderedList')" title="Numbered List" class="toolbar-btn text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7M9 12H7M9 19H7M4 5v.01M4 12v.01M4 19v.01M4 5a1 1 0 110 2 1 1 0 010-2zM4 12a1 1 0 110 2 1 1 0 010-2zM4 19a1 1 0 110 2 1 1 0 010-2z"/></svg>
                            </button>
                            <div class="w-px h-5 bg-gray-300 mx-1"></div>
                            <select onchange="execCmd('formatBlock', this.value); this.value=''" class="text-xs border border-gray-200 rounded-lg px-2 py-1 bg-white focus:outline-none">
                                <option value="">Normal text</option>
                                <option value="h2">Heading 2</option>
                                <option value="h3">Heading 3</option>
                                <option value="blockquote">Blockquote</option>
                            </select>
                        </div>

                        <!-- Editable Area -->
                        <div id="content-editor"
                            contenteditable="true"
                            class="min-h-[260px] border border-gray-200 border-t-0 rounded-b-xl p-5 text-sm text-gray-700 leading-relaxed focus:outline-none focus:ring-2 focus:ring-[#0c5959]/20 focus:border-[#0c5959] transition-all"
                            style="outline: none;">
                            <p class="text-gray-400 select-none" id="editor-placeholder">Tulis konten berita di sini...</p>
                        </div>
                        <input type="hidden" name="content" id="content-value">
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between gap-3">
                        <button type="button" name="status" value="draft" onclick="submitAs('draft')"
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-semibold transition-colors">
                            💾 Simpan Draft
                        </button>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="goToStep(1)"
                                class="px-6 py-3 border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-sm font-semibold transition-colors">
                                ← Previous
                            </button>
                            <button type="submit" onclick="submitAs('published')"
                                class="px-8 py-3 bg-[#0c5959] hover:bg-[#0a4747] text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">
                                ✅ Publish
                            </button>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="status" id="status-input" value="published">
            </form>
        </div>
    </div>

    <style>
        .toolbar-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4b5563;
            cursor: pointer;
            transition: all 0.15s;
            border: none;
            background: transparent;
        }
        .toolbar-btn:hover {
            background: #e5e7eb;
            color: #0c5959;
        }
        #content-editor:empty:before {
            content: "Tulis konten berita di sini...";
            color: #9ca3af;
            pointer-events: none;
        }
        .tag-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #e6f4f4;
            color: #0c5959;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 9999px;
        }
        .tag-chip button {
            display: flex;
            align-items: center;
            cursor: pointer;
            background: none;
            border: none;
            color: #0c5959;
            padding: 0;
            font-size: 14px;
            line-height: 1;
        }
    </style>

    <script>
        const tags = [];

        function addTag() {
            const input = document.getElementById('tag-input');
            const val = input.value.trim();
            if (!val || tags.includes(val)) { input.value = ''; return; }
            tags.push(val);
            renderTags();
            input.value = '';
            updateTagsValue();
        }

        function removeTag(tag) {
            const idx = tags.indexOf(tag);
            if (idx > -1) tags.splice(idx, 1);
            renderTags();
            updateTagsValue();
        }

        function renderTags() {
            const container = document.getElementById('tags-container');
            container.querySelectorAll('.tag-chip').forEach(c => c.remove());
            const input = document.getElementById('tag-input');
            tags.forEach(tag => {
                const chip = document.createElement('span');
                chip.className = 'tag-chip';
                chip.innerHTML = `${tag}<button type="button" onclick="removeTag('${tag}')">×</button>`;
                container.insertBefore(chip, input);
            });
        }

        function updateTagsValue() {
            document.getElementById('tags-value').value = tags.join(',');
        }

        document.getElementById('tag-input').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') { e.preventDefault(); addTag(); }
        });

        // Step navigation
        function goToStep(step) {
            if (step === 2) {
                // Validate step 1
                const title = document.getElementById('title').value.trim();
                const category = document.getElementById('category').value;
                const author = document.getElementById('author').value.trim();
                const publishedAt = document.getElementById('published_at').value;
                if (!title || !category || !author || !publishedAt) {
                    alert('Mohon lengkapi semua field yang wajib diisi (Title, Category, Publish Date, Author).');
                    return;
                }
            }

            document.getElementById('step-1').classList.toggle('hidden', step !== 1);
            document.getElementById('step-2').classList.toggle('hidden', step !== 2);

            // Update step indicator
            const step2Circle = document.getElementById('step2-circle');
            const step2Label = document.getElementById('step2-label');
            const stepLine = document.getElementById('step-line');

            if (step === 2) {
                step2Circle.classList.replace('border-gray-200', 'border-[#0c5959]');
                step2Circle.classList.replace('text-gray-400', 'text-white');
                step2Circle.classList.add('bg-[#0c5959]');
                step2Label.classList.replace('text-gray-400', 'text-[#0c5959]');
                stepLine.style.width = '100%';
            } else {
                step2Circle.classList.replace('border-[#0c5959]', 'border-gray-200');
                step2Circle.classList.replace('text-white', 'text-gray-400');
                step2Circle.classList.remove('bg-[#0c5959]');
                step2Label.classList.replace('text-[#0c5959]', 'text-gray-400');
                stepLine.style.width = '0';
            }
        }

        // Rich text
        function execCmd(cmd, val = null) {
            document.getElementById('content-editor').focus();
            document.execCommand(cmd, false, val);
        }

        document.getElementById('content-editor').addEventListener('input', function() {
            document.getElementById('content-value').value = this.innerHTML;
        });

        // Submit with status
        function submitAs(status) {
            document.getElementById('content-value').value = document.getElementById('content-editor').innerHTML;
            document.getElementById('status-input').value = status;
            document.getElementById('news-form').submit();
        }

        // Image Preview
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const preview = document.getElementById('thumbnail-preview');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    document.getElementById('upload-placeholder').classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Drag & Drop
        const uploadArea = document.getElementById('upload-area');
        uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); uploadArea.classList.add('border-[#0c5959]', 'bg-teal-50/30'); });
        uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('border-[#0c5959]', 'bg-teal-50/30'));
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('border-[#0c5959]', 'bg-teal-50/30');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                document.getElementById('thumbnail').files = e.dataTransfer.files;
                previewImage({ files: e.dataTransfer.files });
            }
        });
    </script>
</x-layouts.admin>
