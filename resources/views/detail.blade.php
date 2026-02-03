<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news['title'] }} - Berita Kini</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        /* Memastikan Navbar selalu berada di lapisan paling atas */
        nav { z-index: 9999 !important; }
        
        .sticky-top-custom { top: 120px; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .article-body p { margin-bottom: 1.8rem; font-size: 1.15rem; line-height: 1.9; color: #334155; text-align: justify; }
        .dropcap::first-letter { float: left; font-size: 4rem; line-height: 1; padding-right: 0.75rem; font-weight: 900; color: #2563eb; }
        
        /* Mencegah elemen menu mobile terpotong atau tidak bisa diklik */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white font-sans text-slate-900">

    <header class="relative z-[9999]">
        @include('layouts.navbar')
    </header>

    <main class="container mx-auto px-4 lg:px-20 pt-32 pb-20">
        <nav class="text-sm text-slate-400 mb-8 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition flex items-center gap-1 no-underline">
                <i class="fas fa-home text-[10px]"></i> Beranda
            </a> 
            <i class="fas fa-chevron-right text-[8px]"></i> 
            <span class="capitalize font-bold text-blue-600">{{ $category }}</span> 
            <i class="fas fa-chevron-right text-[8px]"></i> 
            <span class="text-slate-800 font-medium">Baca Berita Selengkapnya</span>
        </nav>

        <div class="row g-5">
            <div class="col-lg-8">
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-6 leading-tight">
                    {{ $news['title'] }}
                </h1>
                
                <div class="flex items-center gap-4 mb-10 text-sm border-b border-slate-100 pb-6">
                    <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">{{ $category }}</span>
                    <span class="text-slate-300">|</span>
                    <span class="text-slate-500 font-medium">
                        <i class="far fa-calendar-alt mr-2 text-blue-500"></i>
                        {{ \Carbon\Carbon::parse($news['isoDate'])->translatedFormat('d F Y') }}
                    </span>
                    <span class="text-slate-300">|</span>
                    <span class="text-slate-500 italic">
                        @if($category === 'republika') Redaksi Republika @elseif($category === 'kumparan') Redaksi Kumparan @else Redaksi CNN Indonesia @endif
                    </span>
                </div>

                <div class="mb-12">
                    <img src="{{ $news['image']['large'] ?? ($news['image']['small'] ?? 'https://via.placeholder.com/800x500?text=Berita+Kini') }}" class="w-full rounded-[40px] shadow-2xl object-cover h-[300px] md:h-[500px]" alt="News Image">
                    <p class="mt-4 text-slate-400 text-xs italic text-center">Visual: Dok. {{ ucfirst($category) }} via Berita Kini API</p>
                </div>

                <article class="article-body mb-20 border-b border-slate-100 pb-10">
                    <p class="dropcap">
                        <strong>Jakarta, Berita Kini -- </strong> 
                        {{-- Logika untuk menangani perbedaan key konten antar API --}}
                        {{ $news['contentSnippet'] ?? ($news['description'] ?? 'Berita ini memberikan informasi terkini mengenai perkembangan terbaru.') }}. 
                        Tim redaksi terus memantau setiap detail kejadian untuk menyajikan fakta yang paling akurat dari sektor {{ $category }}.
                    </p>
                    
                    <p>
                        Pihak otoritas terkait memberikan konfirmasi bahwa langkah-langkah preventif sudah mulai dijalankan sejak laporan ini diterima. Berdasarkan data yang dihimpun dari lapangan, masyarakat diminta untuk tetap tenang dan mengikuti protokol resmi guna menghindari disinformasi.
                    </p>

                    <div class="my-12 p-8 border-l-8 border-blue-600 bg-slate-50 rounded-r-[30px] shadow-sm">
                        <i class="fas fa-quote-left text-blue-600 text-4xl mb-4"></i>
                        <p class="text-2xl font-black text-slate-800 italic leading-relaxed">
                            "Kecepatan penyampaian informasi harus tetap dibarengi dengan akurasi jurnalistik yang tinggi demi kepentingan publik."
                        </p>
                    </div>

                    <p>
                        Pengamat sektor {{ $category }} menyarankan agar kebijakan yang diambil tetap berfokus pada keberlangsungan jangka panjang. Hingga saat ini, proses investigasi dan verifikasi data masih terus berlangsung di bawah koordinasi instansi terkait untuk memastikan kebenaran informasi bagi masyarakat.
                    </p>
                    
                    <p>
                        Tim <strong>Berita Kini</strong> bekerja sama dengan berbagai mitra redaksi di seluruh Indonesia akan terus mengabarkan setiap pembaruan langsung dari sumber utama. Pastikan Anda tetap terhubung untuk mendapatkan detail kelanjutan dari isu ini.
                    </p>
                </article>

                <div class="pt-16" id="komentar-section">
                    <div class="flex items-center justify-between mb-10">
                        <div class="flex items-center gap-3">
                            <div class="w-1.5 h-8 bg-blue-600 rounded-full"></div>
                            <h4 class="text-2xl font-black text-slate-900 tracking-tight">Komentar Terbaru</h4>
                        </div>
                        <span class="text-slate-400 text-sm font-medium">3 Komentar</span>
                    </div>

                    <div class="space-y-8">
                        @php
                            $users = ['Andi Saputra', 'Siti Aminah', 'Budi Hartono'];
                        @endphp
                        @foreach($users as $user)
                        <div class="flex gap-5 group">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user) }}&background=random" class="w-14 h-14 rounded-2xl shadow-sm group-hover:scale-105 transition duration-300">
                            <div class="w-full bg-slate-50 p-6 rounded-[30px] border border-slate-100">
                                <div class="flex justify-between items-center mb-3">
                                    <h6 class="text-sm font-black text-slate-800 uppercase tracking-wide">{{ $user }} @if($loop->first) <i class="fas fa-check-circle text-blue-500 text-[10px] ml-1"></i> @endif</h6>
                                    <span class="text-slate-400 text-[10px]">{{ $loop->index + 2 }} Jam yang lalu</span>
                                </div>
                                <p class="text-sm text-slate-600 leading-relaxed italic">"Informasi yang sangat bermanfaat mengenai {{ $category }}. Terima kasih tim Berita Kini atas laporannya."</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sticky sticky-top-custom">
                    <h4 class="text-xl font-black text-slate-900 mb-8 border-l-4 border-blue-600 pl-3">TERPOPULER</h4>
                    <div class="space-y-8">
                        @foreach($popularNews as $index => $pop)
                        <a href="{{ route('news.show', ['category' => $category, 'slug' => \Illuminate\Support\Str::slug($pop['title'])]) }}" class="flex gap-5 group no-underline">
                            <div class="relative flex-shrink-0">
                                <span class="absolute -top-3 -left-3 bg-slate-900 text-white w-8 h-8 rounded-2xl flex items-center justify-center text-xs font-black z-20 shadow-lg border-2 border-white">{{ $index + 1 }}</span>
                                <div class="w-24 h-24 rounded-3xl overflow-hidden shadow-sm">
                                    <img src="{{ $pop['image']['small'] ?? 'https://via.placeholder.com/150' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                            </div>
                            <div class="flex flex-col justify-center">
                                <h5 class="text-[14px] font-bold text-slate-800 leading-snug group-hover:text-blue-600 transition line-clamp-3 mb-2">{{ $pop['title'] }}</h5>
                                <span class="text-[10px] text-blue-600 font-bold uppercase">{{ $category }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-24 mt-24 border-t border-slate-100">
            <h4 class="text-3xl font-black text-slate-900 mb-10">Mungkin Anda Suka</h4>
            <div class="row g-4">
                @foreach($relatedNews as $related)
                <div class="col-md-4">
                    <a href="{{ route('news.show', ['category' => $category, 'slug' => \Illuminate\Support\Str::slug($related['title'])]) }}" class="group block no-underline text-inherit">
                        <div class="overflow-hidden rounded-[40px] mb-5 aspect-video shadow-lg relative">
                            <img src="{{ $related['image']['small'] ?? 'https://via.placeholder.com/400x250' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        </div>
                        <h5 class="text-lg font-bold text-slate-800 line-clamp-2 leading-snug group-hover:text-blue-600 transition px-2">{{ $related['title'] }}</h5>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    @include('layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>