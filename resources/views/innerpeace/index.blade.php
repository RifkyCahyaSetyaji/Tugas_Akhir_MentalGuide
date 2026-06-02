<x-layouts.app title="InnerPeace - Mental Guide">

    <!-- Hero Banner: MoodTracker Header Section -->
    <div
        class="w-full bg-gradient-to-br from-teal-50/60 to-white py-20 px-8 relative overflow-hidden border-b border-gray-100">
        <!-- Decorative subtle grid -->
        <div class="absolute inset-0 opacity-10"
            style="background-image: linear-gradient(to right, #0c5959 1px, transparent 1px), linear-gradient(to bottom, #0c5959 1px, transparent 1px); background-size: 80px 80px;">
        </div>

        <div class="max-w-4xl mx-auto text-center relative z-10 space-y-6">
            <div
                class="inline-flex items-center gap-2 px-3 py-1 bg-teal-50 rounded-full border border-teal-100/50 text-xs font-semibold text-teal-700">
                ✨ Fitur AI & Self-Care
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 leading-tight tracking-tight">
                MoodTracker
            </h1>

            <p class="text-sm md:text-base text-gray-600 max-w-xl mx-auto leading-relaxed">
                Bagaimana perasaan Anda hari ini? Ekspresikan emosi Anda secara jujur dan dapatkan saran AI personal
                untuk menjaga ketenangan batin Anda setiap saat.
            </p>

            <div class="pt-4">
                <a href="{{ route('innerpeace.moodtracker') }}"
                    class="inline-block bg-[#0c5959] hover:bg-[#0a4747] text-white px-8 py-4 rounded-2xl text-sm font-bold transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5 cursor-pointer">
                    Mulai Sekarang
                </a>
            </div>
        </div>
    </div>

    <!-- Modul Section -->
    <div class="max-w-7xl mx-auto px-8 py-20">
        <div class="mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Modul Edukasi & Meditasi</h2>
            <p class="text-gray-500 text-xs mt-1">Materi bimbingan mental pilihan dan panduan relaksasi yang dikurasi
                oleh para psikolog ahli</p>
        </div>

        <div class="grid grid-cols-1 gap-8">
            @forelse($modules as $module)
                <!-- Horizontal Modul Card -->
                <div
                    class="bg-white border border-gray-100 rounded-[2rem] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.01)] hover:shadow-xl transition-all duration-300 flex flex-col lg:flex-row items-center gap-8 group">
                    <!-- Left: Thumbnail Image -->
                    <div class="w-full lg:w-1/3 aspect-[4/3] rounded-2xl overflow-hidden bg-gray-50 relative shrink-0">
                        @if ($module->thumbnail)
                            <img src="{{ asset('storage/' . $module->thumbnail) }}" alt="{{ $module->title }}"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-102 transition-transform duration-500">
                        @else
                            <img src="{{ asset('src/Innerpeace1.png') }}" alt="{{ $module->title }}"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-500">
                        @endif
                        <span
                            class="absolute top-4 left-4 bg-white/95 backdrop-blur px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider text-teal-700 shadow-sm border border-teal-50/50">{{ $module->category ?? 'Edukasi' }}</span>
                    </div>

                    <!-- Right: Info -->
                    <div class="flex-1 space-y-4 text-center lg:text-left">
                        <div class="space-y-2">
                            <h3
                                class="text-3xl md:text-4xl font-extrabold text-gray-900 group-hover:text-teal-700 transition-colors leading-tight">
                                {{ $module->title }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">{{ $module->description }}</p>
                        </div>

                        <div class="pt-2">
                            @if ($module->file_url)
                                <a href="{{ $module->file_url }}" target="_blank"
                                    class="inline-flex items-center gap-2 bg-[#0c5959] hover:bg-[#093f3f] text-white px-6 py-3.5 rounded-xl text-sm font-bold transition-all border border-transparent cursor-pointer">
                                    Mulai Belajar 📖
                                </a>
                            @else
                                <button onclick="alert('Modul sedang disiapkan. Silakan hubungi admin.')"
                                    class="inline-flex items-center gap-2 bg-gray-50 hover:bg-gray-100 text-gray-500 px-6 py-3.5 rounded-xl text-xs font-bold transition-all border border-gray-200 cursor-pointer">
                                    Sesi Belajar 📖
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <!-- Mock Modul Card for aesthetics if DB is empty -->
                <div
                    class="bg-white border border-gray-100 rounded-[2.5rem] p-6 shadow-[0_4px_25px_rgba(0,0,0,0.01)] hover:shadow-xl transition-all duration-300 flex flex-col lg:flex-row items-center gap-8 group">
                    <!-- Left: Thumbnail Image -->
                    <div
                        class="w-full lg:w-1/3 aspect-[4/3] rounded-2xl overflow-hidden bg-gray-50 relative shrink-0 flex items-center justify-center text-white">
                        <img src="{{ asset('src/Innerpeace1.png') }}" alt="Panduan Meditasi"
                            class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 opacity-20 bg-gradient-to-br from-teal-700 to-transparent"></div>
                        <span
                            class="absolute top-4 left-4 bg-white/95 backdrop-blur px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider text-teal-700 shadow-sm border border-teal-50/50">Meditasi</span>
                    </div>

                    <!-- Right: Info -->
                    <div class="flex-1 space-y-4 text-center lg:text-left">
                        <div class="space-y-2">
                            <h3
                                class="text-2xl font-extrabold text-gray-900 group-hover:text-teal-700 transition-colors leading-tight">
                                Modul Edukasi Kesehatan Mental</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">
                                Pelajari berbagai jenis gangguan kesehatan mental melalui modul edukasi interaktif yang
                                mudah dipahami. Dilengkapi dengan informasi seputar gejala, penyebab, cara penanganan,
                                dan tips menjaga kesehatan mental untuk membantu meningkatkan kesadaran dan pemahaman
                                diri. </p>
                        </div>

                        <div class="pt-2 flex flex-wrap justify-center lg:justify-start gap-3">
                            <button onclick="alert('Panduan Meditasi ini sedang dipersiapkan oleh tim psikolog kami.')"
                                class="inline-flex items-center gap-2 bg-[#0c5959] hover:bg-[#0a4747] text-white px-6 py-3.5 rounded-xl text-xs font-bold transition-all shadow-md cursor-pointer">
                                Mulai Belajar
                            </button>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- MoodTracker Interactive & Collage Section -->
    <div id="mood-selector-section" class="w-full bg-[#f8fafc] py-24 border-t border-b border-gray-100/50">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex flex-col lg:flex-row items-start gap-12">

                <!-- Left: MoodTracker (mobile full, desktop 7/12) -->
                <div class="w-full lg:w-7/12 space-y-6">
                    <div class="space-y-4">
                        <h2 class="text-4xl font-extrabold text-gray-900 tracking-tight leading-tight">MoodTracker</h2>
                        <p class="text-sm text-gray-600 leading-relaxed max-w-md">
                            Bagaimana perasaan Anda secara spesifik saat ini? Pilih emoji yang paling mewakili emosi
                            Anda untuk mendapatkan analisis AI yang dipersonalisasi beserta rekomendasi praktis secara
                            instan.
                        </p>
                    </div>

                    <!-- Emoji Selector Grid -->
                    <div class="grid grid-cols-5 gap-3 max-w-sm" x-data="{ selectedMood: null }">
                        <button onclick="selectMood(event, 'happy')" class="mood-btn flex flex-col items-center justify-center p-3 bg-white border border-gray-100 hover:border-teal-400 rounded-2xl transition-all shadow-sm hover:scale-105 cursor-pointer">
                            <span class="text-3xl select-none">😃</span>
                            <span class="text-[10px] font-bold text-gray-500 mt-1">Senang</span>
                        </button>
                        <button onclick="selectMood(event, 'sad')" class="mood-btn flex flex-col items-center justify-center p-3 bg-white border border-gray-100 hover:border-teal-400 rounded-2xl transition-all shadow-sm hover:scale-105 cursor-pointer">
                            <span class="text-3xl select-none">😔</span>
                            <span class="text-[10px] font-bold text-gray-500 mt-1">Sedih</span>
                        </button>
                        <button onclick="selectMood(event, 'calm')" class="mood-btn flex flex-col items-center justify-center p-3 bg-white border border-gray-100 hover:border-teal-400 rounded-2xl transition-all shadow-sm hover:scale-105 cursor-pointer">
                            <span class="text-3xl select-none">😌</span>
                            <span class="text-[10px] font-bold text-gray-500 mt-1">Tenang</span>
                        </button>
                        <button onclick="selectMood(event, 'stressed')" class="mood-btn flex flex-col items-center justify-center p-3 bg-white border border-gray-100 hover:border-teal-400 rounded-2xl transition-all shadow-sm hover:scale-105 cursor-pointer">
                            <span class="text-3xl select-none">😰</span>
                            <span class="text-[10px] font-bold text-gray-500 mt-1">Cemas</span>
                        </button>
                        <button onclick="selectMood(event, 'tired')" class="mood-btn flex flex-col items-center justify-center p-3 bg-white border border-gray-100 hover:border-teal-400 rounded-2xl transition-all shadow-sm hover:scale-105 cursor-pointer">
                            <span class="text-3xl select-none">😴</span>
                            <span class="text-[10px] font-bold text-gray-500 mt-1">Lelah</span>
                        </button>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 mt-4">
                        <a href="#" class="inline-block bg-[#0c5959] hover:bg-[#093f3f] text-white px-4 py-2 rounded-xl text-sm font-semibold">AI Mood</a>
                        <a href="#" class="inline-block border border-teal-100 text-[#0c5959] px-4 py-2 rounded-xl text-sm font-semibold">Track Mood</a>
                    </div>

                    <!-- AI Advice Card -->
                    <div id="ai-advice-card" class="hidden bg-white border border-teal-100 rounded-3xl p-6 shadow-md w-full animate-fade-in relative overflow-hidden mt-4">
                        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(white 15%, transparent 15%); background-size: 20px 20%;"></div>
                        <div class="relative z-10">
                            <h4 id="advice-title" class="font-extrabold text-teal-800 text-lg mb-2">Analisis Emosi Anda</h4>
                            <p id="advice-content" class="text-xs text-gray-600 leading-relaxed"></p>
                        </div>
                    </div>

                </div>

                <!-- Right: Illustration (mobile full-width below, desktop 5/12 right) -->
                <div class="w-full lg:w-5/12 flex items-center justify-center">
                    <img src="{{ asset('src/Innerpeace2.png') }}" alt="Mood Illustration" class="w-[260px] md:w-[360px] lg:w-[420px] rounded-2xl shadow-lg object-cover">
                </div>

            </div>
        </div>
    </div>

    <!-- Tes Kesehatan Mental Section (Grid of 6 Cards) -->
    <div class="max-w-7xl mx-auto px-8 py-24">
        <div class="text-center mb-16 space-y-3">
            <h2 class="text-4xl font-extrabold text-gray-900 tracking-tight leading-tight">Tes Kesehatan Mental</h2>
            <p class="text-gray-500 text-sm max-w-xl mx-auto leading-relaxed">
                Ukur kondisi kesehatan mental Anda melalui asesmen terstandarisasi yang dikurasi oleh para ahli klinis
                secara privat.
            </p>
        </div>

        <!-- 3x2 Grid for 6 Tests -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($mentalTests as $index => $test)
                <!-- Mental Test Card -->
                <div
                    class="bg-white border border-gray-100 rounded-[2.2rem] p-6 shadow-[0_4px_25px_rgba(0,0,0,0.01)] hover:shadow-xl transition-all duration-300 flex flex-col justify-between h-[300px] relative overflow-hidden group">
                    <div
                        class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-teal-500 to-teal-700 opacity-0 group-hover:opacity-100 transition-opacity">
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span
                                class="px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wider text-teal-700 bg-teal-50 rounded-md">{{ $test->category }}</span>
                            <span class="text-sm font-semibold text-gray-400">#0{{ $index + 1 }}</span>
                        </div>
                        <div class="space-y-2">
                            <h4
                                class="font-extrabold text-gray-800 text-lg group-hover:text-teal-700 transition-colors leading-snug">
                                {{ $test->title }}</h4>
                            <p class="text-xs text-gray-400 leading-relaxed line-clamp-3">{{ $test->description }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-[10px] text-gray-400 font-semibold flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            10 Pertanyaan
                        </span>

                        <button onclick="alert('Tes ini sedang dikonfigurasi. Silakan hubungi admin untuk aktivasi.')"
                            class="bg-teal-50 hover:bg-teal-600 text-teal-700 hover:text-white px-4 py-2.5 rounded-xl text-xs font-bold transition-all border border-teal-100 hover:border-teal-600 cursor-pointer flex items-center gap-1">
                            Mulai Tes
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @empty
                <!-- 6 Mock Mental Test Cards (Matches Wireframe exactly) -->
                @php
                    $mockTests = [
                        [
                            'title' => 'Tes Tingkat Kecemasan',
                            'desc' => 'Ukur tingkat kecemasan harian Anda berdasarkan kuesioner GAD-7 terstandarisasi.',
                            'cat' => 'Kecemasan',
                        ],
                        [
                            'title' => 'Tes Depresi Klinis',
                            'desc' =>
                                'Asesmen awal indikasi depresi secara klinis dan terpercaya menggunakan metode PHQ-9.',
                            'cat' => 'Depresi',
                        ],
                        [
                            'title' => 'Tes Stres Akademik & Kerja',
                            'desc' =>
                                'Kenali seberapa besar tekanan beban kerja atau akademik memengaruhi kejiwaan Anda.',
                            'cat' => 'Stres',
                        ],
                        [
                            'title' => 'Tes Tingkat Kebahagiaan',
                            'desc' =>
                                'Tingkat kebahagiaan batin Anda diukur menggunakan skala kepuasan hidup psikologis.',
                            'cat' => 'Kebahagiaan',
                        ],
                        [
                            'title' => 'Asesmen Kecenderungan Bipolar',
                            'desc' => 'Deteksi dini pola fluktuasi suasana hati ekstrem (mania dan depresi).',
                            'cat' => 'Bipolar',
                        ],
                        [
                            'title' => 'Deteksi Dini Pasca-Trauma (PTSD)',
                            'desc' => 'Evaluasi kesehatan psikis pasca mengalami peristiwa traumatis dalam hidup.',
                            'cat' => 'PTSD',
                        ],
                    ];
                @endphp

                @foreach ($mockTests as $index => $test)
                    <div
                        class="bg-white border border-gray-100 rounded-[2.2rem] p-6 shadow-[0_4px_25px_rgba(0,0,0,0.01)] hover:shadow-xl transition-all duration-300 flex flex-col justify-between h-[300px] relative overflow-hidden group">
                        <div
                            class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-teal-500 to-teal-700 opacity-0 group-hover:opacity-100 transition-opacity">
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span
                                    class="px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wider text-teal-700 bg-teal-50 rounded-md border border-teal-100/30 shadow-sm">{{ $test['cat'] }}</span>
                                <span class="text-sm font-semibold text-gray-400">#0{{ $index + 1 }}</span>
                            </div>
                            <div class="space-y-2">
                                <h4
                                    class="font-extrabold text-gray-800 text-lg group-hover:text-teal-700 transition-colors leading-snug">
                                    {{ $test['title'] }}</h4>
                                <p class="text-xs text-gray-400 leading-relaxed line-clamp-3">{{ $test['desc'] }}</p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                            <span class="text-[10px] text-gray-400 font-semibold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                                10 Pertanyaan
                            </span>

                            <button
                                onclick="alert('Tes Asesmen Psikologis sedang dipersiapkan oleh tim ahli Mental Guide.')"
                                class="bg-teal-50 hover:bg-[#0c5959] text-teal-700 hover:text-white px-4 py-2.5 rounded-xl text-xs font-bold transition-all border border-teal-100 hover:border-teal-600 cursor-pointer flex items-center gap-1">
                                Mulai Tes
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>

    <!-- Scroll & AI Interaction Logic -->
    <script>
        function scrollToSection(id) {
            document.getElementById(id).scrollIntoView({
                behavior: 'smooth'
            });
        }

        function selectMood(e, mood) {
            // Remove active styles from other emoji buttons
            document.querySelectorAll('.mood-btn').forEach(btn => {
                btn.classList.remove('border-teal-500', 'bg-teal-50/50', 'ring-2', 'ring-teal-500/20');
            });

            // Highlight selected button
            if (e && e.currentTarget) {
                e.currentTarget.classList.add('border-teal-500', 'bg-teal-50/50', 'ring-2', 'ring-teal-500/20');
            }

            // Generate customized advice based on selected mood
            const adviceCard = document.getElementById('ai-advice-card');
            const title = document.getElementById('advice-title');
            const content = document.getElementById('advice-content');

            adviceCard.classList.remove('hidden');

            let moodData = {};

            switch (mood) {
                case 'happy':
                    moodData = {
                        title: 'Energi Kebahagiaan Anda Luar Biasa! 😃',
                        text: 'Luar biasa! Saat Anda merasa senang, tubuh Anda melepaskan hormon endorfin dan dopamin. Manfaatkan momen ini untuk menyebarkan keceriaan atau menyelesaikan pekerjaan penting. Untuk menjaga mood ini, tulislah 3 hal yang Anda syukuri hari ini di jurnal Anda!'
                    };
                    break;
                case 'sad':
                    moodData = {
                        title: 'Menerima Perasaan Sedih Anda 😔',
                        text: 'Sangat wajar untuk merasa sedih kadang-kadang. Ini adalah cara tubuh dan pikiran Anda untuk beristirahat dan memproses emosi. Cobalah mandi air hangat, mendengarkan musik santai, atau minum teh chamomile hangat. Ingat, perasaan ini bersifat sementara.'
                    };
                    break;
                case 'calm':
                    moodData = {
                        title: 'Kedamaian Batin yang Indah 😌',
                        text: 'Anda sedang berada dalam kondisi mental alfa yang sangat tenang dan produktif. Keadaan pikiran yang hening ini sangat baik untuk bermeditasi, membaca buku, atau merancang rencana masa depan Anda. Pertahankan kedamaian batin ini!'
                    };
                    break;
                case 'stressed':
                    moodData = {
                        title: 'Mari Rileksasikan Pikiran Anda 😰',
                        text: 'Pikiran Anda sedang mengalami ketegangan (stres) yang cukup tinggi. Tarik napas dalam-dalam (metode 4-7-8) secara perlahan sebanyak 5 kali. Menjauhlah dari layar monitor Anda selama 10 menit dan lakukan peregangan tubuh ringan demi meredakan saraf tubuh.'
                    };
                    break;
                case 'tired':
                    moodData = {
                        title: 'Tubuh & Jiwa Anda Butuh Istirahat 😴',
                        text: 'Anda merasa sangat lelah. Ini adalah sinyal kuat dari tubuh bahwa cadangan energi Anda telah menipis. Prioritaskan tidur malam yang berkualitas selama 7-8 jam hari ini, kurangi konsumsi kafein berlebih, dan bebaskan pikiran Anda dari beban kerja malam ini.'
                    };
                    break;
            }

            title.innerText = moodData.title;
            content.innerText = moodData.text;
        }
    </script>

    <!-- Custom Fade-in Animation style -->
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</x-layouts.app>
