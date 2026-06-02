<x-layouts.app title="Mental Guide - Dashboard">

    <div class="max-w-7xl mx-auto px-10 py-16">

        <!-- Hero Section -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-12">

            <!-- Left Text content -->
            <div class="flex-1 max-w-xl">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 bg-gray-50 rounded-full border border-gray-100 text-xs font-medium text-gray-500 mb-6">
                    <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                    Platform Kesehatan Mental Terpercaya
                </div>

                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-6 tracking-tight">
                    Temukan ketenangan dan keseimbangan diri dengan bantuan AI yang memahami dirimu.
                </h1>

                <p class="text-sm text-gray-600 mb-8 leading-relaxed max-w-md text-justify">
                    Di dunia yang bergerak begitu cepat, menjaga kesehatan mental sering kali menjadi hal yang
                    terabaikan. Mental Guide hadir sebagai ruang aman digital yang siap menemani perjalananmu memahami,
                    merawat, dan memulihkan kesehatan mentalmu—kapan saja dan di mana saja.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('innerpeace.index') }}"
                        class="bg-[#0c5959] hover:bg-[#0a4747] text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        MoodTracker
                    </a>
                    <a href="{{ route('consultation.index') }}"
                        class="bg-[#0c5959] hover:bg-[#0a4747] text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Konsultasi
                    </a>
                </div>
            </div>

            <!-- Right Image/Visual Area -->
            <div class="flex-1 w-full flex justify-center md:justify-end">
                <!-- Doctor Image Only -->
                <img src="{{ asset('src/Doctor.png') }}" alt="Doctor"
                    class="max-h-[500px] object-contain object-bottom drop-shadow-0xl" />
            </div>

        </div>
    </div>
    <!-- Tentang Kami Section -->
    <div class="w-full bg-[#116a6a] py-20 relative overflow-hidden mt-12">
        <!-- Grid overlay -->
        <div class="absolute inset-0 opacity-20"
            style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 100px 100px;">
        </div>

        <div class="max-w-7xl mx-auto px-8 relative z-10">
            <h2 class="text-5xl font-bold text-center text-white mb-12">Tentang Kami</h2>

            <div class="flex flex-col md:flex-row items-center gap-12">
                <!-- Left Icon Card -->
                <div
                    class="w-full md:w-1/3 bg-white rounded-[2rem] p-8 flex items-center justify-center aspect-square shadow-xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-[#0c5959]/5 opacity-0 group-hover:opacity-100 transition-opacity">
                    </div>
                    <img src="{{ asset('src/Logo.svg') }}" alt="Mental Guide Logo"
                        class="w-[80%] h-[80%] object-contain" />
                </div>

                <!-- Right Text Content -->
                <div class="w-full md:w-2/3 text-white space-y-6">
                    <p class="text-[18px] leading-relaxed opacity-95 text-justify">
                        Mental Guide adalah platform digital yang membantu Anda memahami, mengelola, dan menjaga
                        kesehatan mental dengan lebih mudah dan personal. Kami hadir sebagai ruang aman bagi siapa saja
                        yang ingin mengenali emosinya, mengurangi stres, dan menemukan keseimbangan dalam kehidupan
                        sehari-hari.</p>
                    <p class="text-[18px] leading-relaxed opacity-95 text-justify">
                        Dengan memanfaatkan teknologi berbasis kecerdasan buatan (AI), Mental Guide menyediakan berbagai
                        fitur seperti mood tracking, konsultasi, dan rekomendasi aktivitas yang dirancang untuk
                        mendukung perjalanan kesehatan mental Anda secara berkelanjutan.
                    </p>
                    <p class="text-[18px] leading-relaxed opacity-95 text-justify">
                        Kami percaya bahwa setiap orang berhak mendapatkan akses terhadap dukungan kesehatan mental
                        tanpa stigma, tanpa batasan, dan kapan saja dibutuhkan.
                    </p>

                </div>
            </div>
        </div>
    </div>

    <!-- Fitur Utama Section -->
    <div class="w-full bg-gray-50 py-24">
        <div class="max-w-7xl mx-auto px-10 text-center">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Fitur AI Utama</h2>
            <p class="text-gray-600 mb-16 max-w-2xl mx-auto text-[15px] leading-relaxed">
                Kami menghadirkan fitur dirancang untuk menemani perjalanan Anda menuju pikiran yang lebih tenang dan
                hidup yang lebih seimbang.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Moodtracker Card -->
                <div
                    class="bg-white rounded-[2rem] p-10 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col items-center group">
                    <div class="w-20 h-20 mb-8 bg-teal-50 text-[#0c5959] rounded-2xl flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Moodtracker</h3>
                    <p class="text-[14px] text-gray-500 leading-relaxed">
                        Catat dan pantau kondisi emosi harianmu. Kenali pola mood-mu untuk mengelola stres dan perasaan
                        dengan lebih baik setiap harinya.
                    </p>
                </div>

                <!-- Konsultasi Card -->
                <div
                    class="bg-white rounded-[2rem] p-10 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col items-center group">
                    <div
                        class="w-20 h-20 mb-8 bg-[#e6f4f4] text-[#0c5959] rounded-2xl flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Konsultasi</h3>
                    <p class="text-[14px] text-gray-500 leading-relaxed">
                        Dapatkan dukungan profesional secara privat. Konsultasikan masalahmu dengan psikolog ahli
                        kapanpun kamu membutuhkannya.
                    </p>
                </div>

                <!-- Tes Kesehatan Mental Card -->
                <div
                    class="bg-white rounded-[2rem] p-10 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col items-center group">
                    <div class="w-20 h-20 mb-8 bg-[#0c5959] text-white rounded-2xl flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Tes Kesehatan Mental</h3>
                    <p class="text-[14px] text-gray-500 leading-relaxed">
                        Ikuti asesmen terstandarisasi untuk mengukur tingkat kecemasan, depresi, atau stres guna
                        membantu diagnosis awal.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekomendasi Terpercaya Section -->
    <div class="w-full bg-white py-24">
        <div class="max-w-7xl mx-auto px-10">
            <div class="flex flex-col md:flex-row items-center gap-16">
                <!-- Left Text -->
                <div class="flex-1">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">
                        Rekomendasi Ahli Terpercaya
                    </h2>
                    <p class="text-gray-600 mb-8 text-lg leading-relaxed">
                        Dapatkan panduan kesehatan mental yang dipersonalisasi. Melalui AI dan dukungan profesional,
                        kami membantu Anda menemukan aktivitas yang tepat untuk menjaga ketenangan batin Anda.
                    </p>
                    <a href="#"
                        class="inline-flex items-center gap-2 bg-[#0c5959] hover:bg-[#0a4747] text-white px-8 py-4 rounded-xl text-[15px] font-semibold transition-colors">
                        Mulai Sekarang
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>

                <!-- Right Image / Illustration -->
                <div class="flex-1 w-full relative flex justify-center">
                    <!-- Background decorative shape -->
                    <!-- Main image placeholder (Using doctor image again to maintain theme) -->
                    <div class="relative z-10">
                        <img src="{{ asset('src/Doctor2.png') }}" alt="Doctor Illustration"
                            class="max-h-[450px] object-contain drop-shadow-2xl" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonial Section -->
    <div class="w-full bg-[#f8f9fa] py-24">
        <div class="max-w-7xl mx-auto px-10 text-center">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-16">Testimoni dari Pengguna Kami</h2>

            <div class="relative flex items-center justify-between gap-6">
                <!-- Left Arrow -->
                <button
                    class="w-12 h-12 shrink-0 bg-[#0c5959] hover:bg-[#0a4747] text-white rounded-full flex items-center justify-center shadow-lg transition-colors z-10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </button>

                <!-- Cards Container -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
                    <!-- Testimonial 1 -->
                    <div
                        class="bg-white rounded-3xl p-8 shadow-sm text-left flex flex-col h-full border border-gray-100">
                        <div class="text-4xl text-[#0c5959] mb-4 font-serif">"</div>
                        <p class="text-gray-600 text-sm leading-relaxed flex-1 mb-8">
                            Aplikasi ini sangat membantu saya dalam memantau emosi sehari-hari. Fitur konsultasinya
                            cepat dan psikolognya sangat mengerti masalah saya.
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-200 rounded-full overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name=Siti+A&background=random" alt="Avatar" />
                            </div>
                            <div>
                                <h4 class="font-bold text-sm">Siti Aisyah</h4>
                                <p class="text-xs text-gray-500">Mahasiswa</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div
                        class="bg-white rounded-3xl p-8 shadow-md scale-105 text-left flex flex-col h-full border border-gray-100 relative z-10">
                        <div class="text-4xl text-[#0c5959] mb-4 font-serif">"</div>
                        <p class="text-gray-600 text-sm leading-relaxed flex-1 mb-8">
                            Mental Guide benar-benar penyelamat! Tes kesehatannya akurat dan rekomendasi AI-nya sesuai
                            dengan kondisiku. Sangat direkomendasikan.
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-200 rounded-full overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name=Budi+S&background=random" alt="Avatar" />
                            </div>
                            <div>
                                <h4 class="font-bold text-sm">Budi Santoso</h4>
                                <p class="text-xs text-gray-500">Karyawan Swasta</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div
                        class="bg-white rounded-3xl p-8 shadow-sm text-left flex flex-col h-full border border-gray-100">
                        <div class="text-4xl text-[#0c5959] mb-4 font-serif">"</div>
                        <p class="text-gray-600 text-sm leading-relaxed flex-1 mb-8">
                            Saya merasa lebih tenang setelah rutin menggunakan Moodtracker. Sangat user-friendly dan
                            memberikan wawasan mendalam tentang emosi saya.
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-200 rounded-full overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name=Rina+M&background=random" alt="Avatar" />
                            </div>
                            <div>
                                <h4 class="font-bold text-sm">Rina Marlina</h4>
                                <p class="text-xs text-gray-500">Freelancer</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Arrow -->
                <button
                    class="w-12 h-12 shrink-0 bg-[#0c5959] hover:bg-[#0a4747] text-white rounded-full flex items-center justify-center shadow-lg transition-colors z-10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Latest News Section -->
    <div class="w-full bg-white py-24 border-b border-gray-50">
        <div class="max-w-7xl mx-auto px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16">
                <div>
                    <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Kabar & Artikel Terbaru</h2>
                    <p class="text-gray-600 max-w-xl text-sm leading-relaxed">
                        Dapatkan wawasan kesehatan mental, panduan kepribadian, serta tips praktis untuk kehidupan
                        emosional yang lebih sehat.
                    </p>
                </div>
                <a href="{{ route('news.index') }}"
                    class="mt-4 md:mt-0 inline-flex items-center gap-2 text-sm font-bold text-[#0c5959] hover:underline">
                    Lihat Semua Berita
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($latestNews as $item)
                    <div
                        class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:-translate-y-1 transition-all duration-300 flex flex-col h-full group">
                        <!-- Thumbnail -->
                        <div class="relative h-48 bg-gray-50 overflow-hidden">
                            @if ($item->thumbnail)
                                <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}"
                                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-[#0c5959]/5 to-[#9ad6c1]/10 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-[#0c5959]/10" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span
                                    class="bg-white/95 backdrop-blur-md text-[#0c5959] text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm capitalize">
                                    {{ $item->category }}
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex flex-col justify-between flex-1">
                            <div class="space-y-3">
                                <span class="text-[10px] font-semibold text-gray-400">
                                    {{ $item->published_at ? $item->published_at->format('M d, Y') : $item->created_at->format('M d, Y') }}
                                </span>
                                <h4
                                    class="font-bold text-gray-900 group-hover:text-[#0c5959] transition-colors leading-snug line-clamp-2 text-base">
                                    <a href="{{ route('news.show', $item->id) }}">{{ $item->title }}</a>
                                </h4>
                                <p class="text-xs text-gray-500 line-clamp-3 leading-relaxed">
                                    {{ $item->subtitle ?? strip_tags($item->content) }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-gray-50 mt-6 flex items-center justify-between">
                                <span class="text-xs font-semibold text-gray-700">By {{ $item->author }}</span>
                                <a href="{{ route('news.show', $item->id) }}"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-[#0c5959] hover:underline">
                                    Baca Artikel
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-gray-50 rounded-3xl p-12 text-center border border-gray-100">
                        <p class="text-sm text-gray-400">Belum ada berita yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="w-full bg-white py-24">
        <div class="max-w-3xl mx-auto px-10">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-12 text-center">Pertanyaan yang Sering Diajukan</h2>

            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="border-b border-gray-100 pb-4">
                    <button
                        class="w-full flex items-center justify-between text-left font-bold text-gray-800 hover:text-[#0c5959] transition-colors py-2 text-[15px]">
                        Apakah data pribadi saya aman di aplikasi ini?
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>

                <!-- FAQ Item 2 -->
                <div class="border-b border-gray-100 pb-4">
                    <button
                        class="w-full flex items-center justify-between text-left font-bold text-gray-800 hover:text-[#0c5959] transition-colors py-2 text-[15px]">
                        Bagaimana cara kerja fitur Moodtracker?
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>

                <!-- FAQ Item 3 -->
                <div class="border-b border-gray-100 pb-4">
                    <button
                        class="w-full flex items-center justify-between text-left font-bold text-gray-800 hover:text-[#0c5959] transition-colors py-2 text-[15px]">
                        Siapa saja psikolog yang tersedia untuk konsultasi?
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>

                <!-- FAQ Item 4 -->
                <div class="border-b border-gray-100 pb-4">
                    <button
                        class="w-full flex items-center justify-between text-left font-bold text-gray-800 hover:text-[#0c5959] transition-colors py-2 text-[15px]">
                        Apakah hasil Tes Kesehatan Mental bisa digunakan untuk diagnosis medis?
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>

                <!-- FAQ Item 5 -->
                <div class="border-b border-gray-100 pb-4">
                    <button
                        class="w-full flex items-center justify-between text-left font-bold text-gray-800 hover:text-[#0c5959] transition-colors py-2 text-[15px]">
                        Apakah fitur AI berbayar?
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
