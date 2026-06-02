<x-layouts.app title="Berikan Rating Konsultasi - Mental Guide">
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('consultation.history') }}" class="text-blue-600 hover:text-blue-800 flex items-center mb-4">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Riwayat
            </a>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Berikan Rating</h1>
            <p class="text-gray-600">Bagikan pengalaman Anda dengan dokter kami</p>
        </div>

        <!-- Consultation Details Card -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Detail Konsultasi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Doctor Info -->
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-100">
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Dokter</p>
                        <p class="text-lg font-semibold text-gray-900">Dr. {{ $schedule->doctor->name }}</p>
                    </div>
                </div>

                <!-- Date & Time -->
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-green-100">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal & Waktu</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $schedule->date->format('d M Y') }}</p>
                        <p class="text-sm text-gray-600">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rating Form -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <form method="POST" action="{{ route('consultation.rating.store', $schedule) }}" class="space-y-8">
                @csrf

                <!-- Star Rating -->
                <div>
                    <label class="block text-lg font-semibold text-gray-900 mb-4">Bagaimana pengalaman Anda?</label>

                    <input type="hidden" id="rating" name="rating" value="">

                    <div class="flex justify-center md:justify-start space-x-4 py-6">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" class="rating-star" data-rating="{{ $i }}">
                                <svg class="h-12 w-12 text-gray-300 hover:text-yellow-400 transition duration-200" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            </button>
                        @endfor
                    </div>

                    <div id="rating-text" class="text-center text-lg font-semibold text-gray-600">Pilih rating</div>

                    @error('rating')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rating Labels -->
                <div class="bg-blue-50 rounded-lg p-6">
                    <p class="text-sm text-gray-600 mb-3"><strong>Panduan Rating:</strong></p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><strong>⭐ Sangat Buruk:</strong> Pengalaman yang sangat tidak memuaskan</li>
                        <li><strong>⭐⭐ Buruk:</strong> Pengalaman yang kurang memuaskan</li>
                        <li><strong>⭐⭐⭐ Cukup:</strong> Pengalaman yang biasa saja</li>
                        <li><strong>⭐⭐⭐⭐ Baik:</strong> Pengalaman yang memuaskan</li>
                        <li><strong>⭐⭐⭐⭐⭐ Sangat Baik:</strong> Pengalaman yang sangat memuaskan</li>
                    </ul>
                </div>

                <!-- Comment Section -->
                <div>
                    <label for="comment" class="block text-lg font-semibold text-gray-900 mb-2">
                        Komentar (Opsional)
                    </label>
                    <p class="text-sm text-gray-600 mb-3">Bagikan komentar Anda untuk membantu dokter memberikan layanan yang lebih baik</p>

                    <textarea
                        name="comment"
                        id="comment"
                        rows="5"
                        class="w-full rounded-lg border-gray-300 border px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none @error('comment') border-red-500 @enderror"
                        placeholder="Tulis komentar Anda di sini... (maksimal 1000 karakter)"
                    ></textarea>

                    <div class="flex justify-between items-center mt-2">
                        <span id="char-count" class="text-sm text-gray-500">0/1000 karakter</span>
                        @error('comment')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('consultation.history') }}" class="flex-1 px-6 py-3 border border-gray-300 text-center font-semibold text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="flex-1 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200 disabled:bg-gray-400 disabled:cursor-not-allowed"
                        id="submit-btn"
                        disabled
                    >
                        Kirim Rating
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Star rating interaction
    const stars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('rating');
    const ratingText = document.getElementById('rating-text');
    const submitBtn = document.getElementById('submit-btn');

    const ratingTexts = {
        1: 'Sangat Buruk 😞',
        2: 'Buruk 😕',
        3: 'Cukup 😐',
        4: 'Baik 🙂',
        5: 'Sangat Baik 😍'
    };

    stars.forEach(star => {
        star.addEventListener('click', (e) => {
            e.preventDefault();
            const rating = star.dataset.rating;
            ratingInput.value = rating;
            ratingText.textContent = ratingTexts[rating];
            submitBtn.disabled = false;

            // Update star colors
            stars.forEach(s => {
                if (s.dataset.rating <= rating) {
                    s.querySelector('svg').classList.remove('text-gray-300');
                    s.querySelector('svg').classList.add('text-yellow-400');
                } else {
                    s.querySelector('svg').classList.add('text-gray-300');
                    s.querySelector('svg').classList.remove('text-yellow-400');
                }
            });
        });
    });

    // Character counter
    const commentTextarea = document.getElementById('comment');
    const charCount = document.getElementById('char-count');

    commentTextarea.addEventListener('input', (e) => {
        const count = e.target.value.length;
        charCount.textContent = `${count}/1000 karakter`;
    });
</script>
</div>
</x-layouts.app>
