<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title'        => 'Pentingnya Menjaga Kesehatan Mental di Era Digital',
                'subtitle'     => 'Di tengah arus digitalisasi, menjaga keseimbangan jiwa jadi semakin penting',
                'category'     => 'kesehatan',
                'tags'         => 'Kesehatan,Digital,Mental',
                'author'       => 'Dr. Siti Rahma',
                'content'      => '<p>Kesehatan mental adalah fondasi dari kehidupan yang sehat dan produktif. Di era digital ini, tekanan sosial media, notifikasi tanpa henti, dan pola kerja yang tidak sehat menjadi ancaman nyata bagi keseimbangan jiwa.</p><p>Beberapa langkah sederhana yang dapat dilakukan antara lain: menetapkan batas waktu penggunaan gadget, meluangkan waktu untuk aktivitas fisik, dan membangun hubungan sosial yang bermakna di dunia nyata.</p>',
                'status'       => 'published',
                'is_highlight' => true,
                'published_at' => now()->subDays(1),
            ],
            [
                'title'        => 'Tips Mengatasi Kecemasan Sehari-hari dengan Teknik Sederhana',
                'subtitle'     => 'Kecemasan adalah reaksi alami yang bisa dikelola dengan cara yang tepat',
                'category'     => 'tips',
                'tags'         => 'Tips,Kecemasan,Mindfulness',
                'author'       => 'Budi Pratama',
                'content'      => '<p>Kecemasan merupakan respons alami tubuh terhadap situasi yang dianggap mengancam. Namun, ketika kecemasan menjadi berlebihan, hal ini dapat mengganggu aktivitas sehari-hari.</p><p>Teknik pernapasan dalam, meditasi singkat selama 5 menit, dan menuliskan kekhawatiran di jurnal adalah beberapa cara efektif untuk mengelola kecemasan.</p>',
                'status'       => 'published',
                'is_highlight' => false,
                'published_at' => now()->subDays(2),
            ],
            [
                'title'        => 'Peran AI dalam Mendukung Layanan Kesehatan Mental Modern',
                'subtitle'     => 'Teknologi kecerdasan buatan membuka babak baru dalam dunia psikologi',
                'category'     => 'teknologi',
                'tags'         => 'AI,Teknologi,Inovasi',
                'author'       => 'Rina Kusuma',
                'content'      => '<p>Kecerdasan buatan (AI) kini hadir sebagai alat bantu yang menjanjikan dalam dunia kesehatan mental. Mulai dari chatbot terapi hingga sistem prediksi risiko depresi, AI membuka peluang akses layanan yang lebih luas dan terjangkau.</p>',
                'status'       => 'draft',
                'is_highlight' => false,
                'published_at' => now()->addDays(2),
            ],
            [
                'title'        => 'Meditasi Mindfulness: Cara Efektif Mengurangi Stres Kerja',
                'subtitle'     => 'Hanya 10 menit sehari dapat mengubah kualitas hidup Anda secara signifikan',
                'category'     => 'wellness',
                'tags'         => 'Meditasi,Wellness,Stres',
                'author'       => 'Ahmad Fauzi',
                'content'      => '<p>Meditasi mindfulness adalah praktik memusatkan perhatian pada momen saat ini tanpa penilaian. Berbagai penelitian menunjukkan bahwa praktik rutin selama 10 menit sehari mampu menurunkan kadar kortisol, hormon stres, secara signifikan.</p>',
                'status'       => 'published',
                'is_highlight' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title'        => 'Mengenali Tanda-Tanda Awal Depresi dan Cara Menghadapinya',
                'subtitle'     => 'Depresi kerap tidak disadari—kenali gejalanya sebelum terlambat',
                'category'     => 'edukasi',
                'tags'         => 'Depresi,Edukasi,Kesehatan',
                'author'       => 'Lina Sari',
                'content'      => '<p>Depresi bukan sekadar merasa sedih. Ini adalah kondisi kesehatan mental serius yang mempengaruhi cara seseorang berpikir, merasa, dan bertindak. Tanda-tanda awal termasuk perubahan pola tidur, kehilangan minat pada aktivitas yang biasanya disukai, dan perasaan tidak berharga.</p>',
                'status'       => 'draft',
                'is_highlight' => false,
                'published_at' => now()->subDays(4),
            ],
            [
                'title'        => 'Pentingnya Dukungan Sosial dalam Pemulihan Kesehatan Mental',
                'subtitle'     => 'Koneksi manusia adalah salah satu obat paling kuat untuk jiwa',
                'category'     => 'kesehatan',
                'tags'         => 'Sosial,Dukungan,Pemulihan',
                'author'       => 'Dr. Wahyu Santoso',
                'content'      => '<p>Manusia adalah makhluk sosial, dan dukungan dari orang-orang terdekat memiliki dampak luar biasa dalam proses pemulihan masalah kesehatan mental. Studi menunjukkan bahwa individu dengan jaringan sosial yang kuat memiliki risiko lebih rendah mengalami gangguan mental serius.</p>',
                'status'       => 'published',
                'is_highlight' => false,
                'published_at' => now()->subDays(5),
            ],
            [
                'title'        => 'Olahraga Rutin Terbukti Meningkatkan Mood dan Kesehatan Mental',
                'subtitle'     => 'Gerakan tubuh yang sederhana bisa menjadi terapi alami terbaik',
                'category'     => 'wellness',
                'tags'         => 'Olahraga,Mood,Wellness',
                'author'       => 'Fitri Handayani',
                'content'      => '<p>Penelitian menunjukkan hubungan kuat antara aktivitas fisik rutin dengan peningkatan kesehatan mental. Olahraga memicu pelepasan endorfin—hormon kebahagiaan alami—yang dapat mengurangi gejala depresi dan kecemasan secara signifikan.</p>',
                'status'       => 'published',
                'is_highlight' => false,
                'published_at' => now()->subDays(6),
            ],
            [
                'title'        => 'Cara Membantu Teman yang Sedang Berjuang dengan Masalah Mental',
                'subtitle'     => 'Empati dan pendampingan adalah kunci dalam membantu sesama',
                'category'     => 'inspirasi',
                'tags'         => 'Empati,Bantuan,Inspirasi',
                'author'       => 'Maya Putri',
                'content'      => '<p>Melihat orang yang kita sayangi berjuang dengan masalah kesehatan mental bisa terasa membingungkan. Hal terpenting adalah hadir, mendengarkan tanpa menghakimi, dan mendorong mereka untuk mencari bantuan profesional.</p>',
                'status'       => 'published',
                'is_highlight' => false,
                'published_at' => now()->subDays(7),
            ],
        ];

        foreach ($items as $item) {
            News::create($item);
        }
    }
}
