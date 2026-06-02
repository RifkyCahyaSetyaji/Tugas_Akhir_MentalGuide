<x-layouts.admin title="Detail Verifikasi Dokter - Mental Guide">
    <x-slot name="pageTitle">Detail Verifikasi Dokter</x-slot>
    <x-slot name="pageSubtitle">Periksa berkas keaslian dokumen medis sebelum memberikan akses masuk platform</x-slot>

    <!-- Back to listing -->
    <div class="mb-6">
        <a href="{{ route('admin.doctors.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-gray-500 hover:text-[#0c5959] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Dokter
        </a>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        
        <!-- Left Sidebar: Profile Details & Activation Control -->
        <div class="xl:col-span-1 space-y-6">
            
            <!-- Profile Card -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm relative overflow-hidden">
                <!-- Decorative background accent -->
                <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-[#0c5959] to-[#207a7a]"></div>
                
                <div class="flex flex-col items-center text-center pt-4 pb-6 border-b border-gray-50">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-[#0c5959] to-[#1a8a8a] flex items-center justify-center text-white font-extrabold text-3xl shadow-md mb-4">
                        {{ substr($doctor->name, 0, 1) }}
                    </div>
                    <h3 class="font-extrabold text-xl text-gray-800">{{ $doctor->name }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Mitra ID: #DOC-{{ str_pad($doctor->id, 4, '0', STR_PAD_LEFT) }}</p>
                    
                    <div class="mt-4">
                        @if($doctor->is_active)
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-50 px-3 py-1.5 rounded-full shadow-sm">
                                <span class="w-2 h-2 bg-green-500 rounded-full"></span>Aktif (Dapat Login)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700 bg-amber-50 px-3 py-1.5 rounded-full shadow-sm">
                                <span class="w-2 h-2 bg-amber-400 rounded-full"></span>Menunggu Aktif
                            </span>
                        @endif
                    </div>
                </div>

                <div class="py-6 space-y-4 text-sm border-b border-gray-50">
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Alamat Email</p>
                        <p class="font-semibold text-gray-800 mt-0.5">{{ $doctor->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Nomor Telepon / WhatsApp</p>
                        <p class="font-semibold text-gray-800 mt-0.5">{{ $doctor->phone_number ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Tanggal Registrasi</p>
                        <p class="font-semibold text-gray-800 mt-0.5">{{ $doctor->created_at->format('d F Y - H:i') }} WIB</p>
                    </div>
                </div>

                <!-- Activation trigger -->
                <div class="pt-6">
                    <form action="{{ route('admin.doctors.toggle', $doctor) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        @if($doctor->is_active)
                            <button type="submit" 
                                    class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold py-3.5 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 border border-red-200 shadow-sm"
                                    onclick="return confirm('Nonaktifkan akun dokter? Ini akan memblokir login.')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                                Nonaktifkan Akses Dokter
                            </button>
                        @else
                            <button type="submit" 
                                    class="w-full bg-[#0c5959] hover:bg-[#0a4747] text-white font-bold py-3.5 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg"
                                    onclick="return confirm('Setujui registrasi & aktifkan akun dokter?')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Setujui & Aktifkan Dokter
                            </button>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Notes Section -->
            <div class="bg-amber-50 rounded-2xl p-6 border border-amber-200/60 shadow-sm text-sm">
                <h4 class="font-bold text-amber-900 flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Panduan Verifikasi
                </h4>
                <ol class="list-decimal list-inside text-amber-800/90 space-y-2 leading-relaxed">
                    <li>Periksa kesesuaian nama lengkap dokter dengan yang tercantum di kartu identitas (KTP).</li>
                    <li>Validasi nomor STR aktif pada website KKI (Konsil Kedokteran Indonesia).</li>
                    <li>Periksa kesesuaian izin tempat praktik di berkas SIP.</li>
                    <li>Pastikan nama pemilik rekening di Buku Tabungan sesuai dengan nama dokter.</li>
                </ol>
            </div>

        </div>

        <!-- Right Side: Document Preview Cards -->
        <div class="xl:col-span-2 space-y-6">
            
            <h3 class="font-extrabold text-gray-800 text-lg mb-2">Dokumen Kredensial Medis</h3>

            <!-- Helper function for rendering document preview -->
            @php
                $docs = [
                    [
                        'name' => 'Curriculum Vitae (CV)',
                        'path' => $doctor->cv_path,
                        'desc' => 'Daftar riwayat hidup, riwayat pendidikan medis, dan pengalaman praktik klinis.'
                    ],
                    [
                        'name' => 'Salinan Kartu Tanda Penduduk (KTP)',
                        'path' => $doctor->ktp_path,
                        'desc' => 'Kartu identitas resmi kependudukan dokter (KTP).'
                    ],
                    [
                        'name' => 'Surat Tanda Registrasi (STR) Aktif',
                        'path' => $doctor->str_path,
                        'desc' => 'Tanda registrasi resmi dokter dari Konsil Kedokteran Indonesia (KKI) yang masih berlaku.'
                    ],
                    [
                        'name' => 'Surat Izin Praktik (SIP) Aktif',
                        'path' => $doctor->sip_path,
                        'desc' => 'Izin tertulis praktik kedokteran resmi di lokasi tempat dokter berpraktik.'
                    ],
                    [
                        'name' => 'NPWP & Buku Rekening Tabungan',
                        'path' => $doctor->npwp_tabungan_path,
                        'desc' => 'Nomor Pokok Wajib Pajak (NPWP) beserta halaman depan buku tabungan untuk pencairan dana.'
                    ]
                ];
            @endphp

            @foreach($docs as $doc)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col md:flex-row gap-6 items-start hover:shadow-md transition-shadow">
                    
                    <!-- Left: Document Details -->
                    <div class="flex-1 space-y-3">
                        <div class="flex items-center gap-2.5">
                            <!-- Doc icon -->
                            <div class="w-9 h-9 rounded-lg bg-teal-50 flex items-center justify-center text-[#0c5959]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-800 text-[16px]">{{ $doc['name'] }}</h4>
                        </div>
                        
                        <p class="text-xs text-gray-400 leading-relaxed">{{ $doc['desc'] }}</p>
                        
                        <!-- File type & name details -->
                        <div class="text-xs bg-gray-50 border border-gray-100 rounded-lg p-2.5 inline-block font-mono text-gray-600">
                            Path: {{ $doc['path'] }}
                        </div>
                        
                        <!-- Preview logic -->
                        @if($doc['path'])
                            @php
                                $fileExtension = strtolower(pathinfo($doc['path'], PATHINFO_EXTENSION));
                                $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp

                            @if($isImage)
                                <div class="mt-3">
                                    <p class="text-xs font-semibold text-gray-400 mb-2">Pratinjau Gambar:</p>
                                    <a href="{{ asset('storage/' . $doc['path']) }}" target="_blank" class="block group relative overflow-hidden rounded-xl border border-gray-200 max-w-sm">
                                        <img src="{{ asset('storage/' . $doc['path']) }}" alt="{{ $doc['name'] }}" class="max-h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                            Perbesar Gambar
                                        </div>
                                    </a>
                                </div>
                            @else
                                <div class="mt-3 bg-red-50/40 border border-red-100 rounded-xl p-4 max-w-sm flex items-center gap-3 text-red-800">
                                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center text-red-600 flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold">Dokumen PDF / Berkas Non-Gambar</p>
                                        <p class="text-[10px] text-red-700/80">Silahkan klik tombol pratinjau dokumen untuk membaca PDF</p>
                                    </div>
                                </div>
                            @endif
                        @else
                            <p class="text-xs text-red-500 font-bold">Dokumen tidak terunggah</p>
                        @endif
                    </div>

                    <!-- Right: Review Action Button -->
                    <div class="flex-shrink-0 w-full md:w-auto self-stretch flex md:flex-col justify-end gap-3 mt-4 md:mt-0">
                        @if($doc['path'])
                            <a href="{{ asset('storage/' . $doc['path']) }}" 
                               target="_blank" 
                               class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 text-xs font-bold text-gray-700 hover:text-gray-900 bg-gray-100 hover:bg-gray-200/80 px-4 py-3 rounded-xl transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Buka Dokumen
                            </a>
                            <a href="{{ asset('storage/' . $doc['path']) }}" 
                               download
                               class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 text-xs font-bold text-white bg-[#0c5959] hover:bg-[#0a4747] px-4 py-3 rounded-xl transition-all shadow-md hover:shadow-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                Unduh File
                            </a>
                        @endif
                    </div>

                </div>
            @endforeach

        </div>

    </div>

</x-layouts.admin>
