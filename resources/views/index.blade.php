<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Kini - Portal Berita Indonesia</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style> 
        #beranda { padding-top: 100px; padding-bottom: 60px; }
        @media (min-width: 768px) { #beranda { padding-top: 140px; padding-bottom: 60px; } }
        .news-card-img { aspect-ratio: 16 / 10; object-fit: cover; border-radius: 12px; }
        .headline-img { border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); object-fit: cover; }
        section { padding-top: 60px; padding-bottom: 40px; } 
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        [x-cloak] { display: none !important; }
        .page-link-active { background-color: #3b82f6 !important; color: white !important; border-radius: 8px; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900 overflow-x-hidden">

    @include('layouts.navbar')

    <main class="container mx-auto px-4 md:px-6 lg:px-20">
        
        <section id="beranda" x-data="{ activeSlide: 0, totalSlides: 5 }" data-aos="fade-up">
            @foreach($mixedNews->take(5) as $index => $news)
            <div x-show="activeSlide === {{ $index }}" x-transition.opacity.duration.500ms x-cloak>
                <div class="row g-5 align-items-center">
                    <div class="col-md-5 order-2 order-md-1 text-center text-md-start">
                        @php
                            $catParam = 'terbaru';
                            $sourceLabel = 'CNN Indonesia';
                            if(Str::contains($news['link'], 'republika')) { $catParam = 'republika'; $sourceLabel = 'Republika'; }
                            elseif(Str::contains($news['link'], 'kumparan')) { $catParam = 'kumparan'; $sourceLabel = 'Kumparan'; }
                        @endphp
                        <span class="text-slate-400 text-xs font-medium uppercase tracking-wider block mb-2">Headline {{ $sourceLabel }}</span>
                        <h1 class="text-3xl md:text-4xl font-bold text-slate-800 leading-tight">
                            <a href="{{ route('news.show', ['category' => $catParam, 'slug' => Str::slug($news['title'])]) }}" class="hover:text-blue-600 transition no-underline text-inherit">
                                {{ $news['title'] }}
                            </a>
                        </h1>
                        <p class="text-slate-500 mt-4 text-sm md:text-base leading-relaxed line-clamp-3">
                            {{ $news['contentSnippet'] ?? ($news['description'] ?? 'Baca berita selengkapnya di portal Berita Kini.') }}
                        </p>
                        <div class="mt-4 text-slate-400 text-xs">
                            <i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($news['isoDate'])->translatedFormat('d F Y') }}
                        </div>
                        <a href="{{ route('news.show', ['category' => $catParam, 'slug' => Str::slug($news['title'])]) }}" class="text-blue-600 font-bold mt-6 inline-block text-sm group no-underline">
                            Baca Selengkapnya <i class="fas fa-external-link-alt ml-1 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                    <div class="col-md-7 order-1 order-md-2">
                        <a href="{{ route('news.show', ['category' => $catParam, 'slug' => Str::slug($news['title'])]) }}">
                            <img src="{{ $news['image']['large'] ?? 'https://via.placeholder.com/800x450?text=Berita+Kini' }}" class="headline-img w-full h-[300px] md:h-[400px]" alt="Headline">
                        </a>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="flex justify-center md:justify-start items-center gap-4 mt-8 text-slate-400">
                <button @click="activeSlide = activeSlide === 0 ? totalSlides - 1 : activeSlide - 1" class="hover:text-blue-600 transition">
                    <i class="fas fa-chevron-left text-sm"></i>
                </button>
                <div class="text-sm font-medium">
                    <span class="text-slate-800" x-text="activeSlide + 1"></span> dari <span x-text="totalSlides"></span>
                </div>
                <button @click="activeSlide = activeSlide === totalSlides - 1 ? 0 : activeSlide + 1" class="hover:text-blue-600 transition">
                    <i class="fas fa-chevron-right text-sm"></i>
                </button>
            </div>
        </section>

        @foreach($categories as $label => $id)
            <section id="{{ $id }}" 
                     x-data="{ 
                        currentPage: 1, 
                        perPage: 8, 
                        totalItems: {{ count($allNews[$id]) }},
                        get totalPages() { return Math.ceil(this.totalItems / this.perPage) }
                     }" 
                     data-aos="fade-up">
                
                <div class="flex items-center gap-3 mb-8 border-l-4 border-blue-600 pl-4">
                    <h2 class="text-xl font-bold text-slate-800 tracking-tight">{{ $label }}</h2>
                </div>

                @if(count($allNews[$id]) > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-10">
                        @foreach($allNews[$id] as $index => $news)
                            @php
                                $source = 'CNN'; $sourceBg = 'bg-red-600'; $catParam = $id;
                                if(Str::contains($news['link'], 'republika')) { $source = 'Republika'; $sourceBg = 'bg-orange-500'; $catParam = 'republika'; }
                                elseif(Str::contains($news['link'], 'kumparan')) { $source = 'Kumparan'; $sourceBg = 'bg-blue-500'; $catParam = 'kumparan'; }
                            @endphp

                            <div x-show="Math.ceil(({{ $index }} + 1) / perPage) === currentPage"
                                 class="flex flex-col h-full group bg-white p-3 rounded-2xl shadow-sm hover:shadow-md transition duration-300" x-cloak>
                                
                                <a href="{{ route('news.show', ['category' => $catParam, 'slug' => Str::slug($news['title'])]) }}" class="overflow-hidden mb-4 rounded-xl relative">
                                    <span class="absolute top-2 left-2 z-10 {{ $sourceBg }} text-white text-[9px] px-2 py-1 rounded font-bold uppercase tracking-widest shadow-sm">
                                        {{ $source }}
                                    </span>
                                    <img src="{{ $news['image']['small'] ?? ($news['image']['large'] ?? 'https://via.placeholder.com/400x250?text=Berita+Kini') }}" class="news-card-img w-full group-hover:scale-105 transition duration-500" alt="News">
                                </a>

                                <div class="flex flex-col flex-grow">
                                    <h3 class="font-bold text-slate-800 text-sm mb-2 line-clamp-2 leading-snug hover:text-blue-600 transition">
                                        <a href="{{ route('news.show', ['category' => $catParam, 'slug' => Str::slug($news['title'])]) }}" class="no-underline text-inherit">
                                            {{ $news['title'] }}
                                        </a>
                                    </h3>
                                    <div class="mt-auto flex items-center justify-between border-t border-slate-50 pt-2 text-[10px] font-bold text-slate-400">
                                        <span class="text-blue-600 uppercase">{{ $label }}</span>
                                        <span>{{ \Carbon\Carbon::parse($news['isoDate'])->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-16 flex flex-col md:flex-row justify-between items-center gap-4 border-t border-slate-100 pt-8">
                        <div class="text-[10px] md:text-xs text-slate-400">
                            Showing <span class="text-slate-600" x-text="((currentPage - 1) * perPage) + 1"></span> to 
                            <span class="text-slate-600" x-text="Math.min(currentPage * perPage, totalItems)"></span> 
                            of <span class="text-slate-600" x-text="totalItems"></span> results
                        </div>
                        <div class="flex items-center gap-1">
                            <button @click="currentPage > 1 ? (currentPage--, window.scrollTo(0, document.getElementById('{{ $id }}').offsetTop - 100)) : null" 
                                    :disabled="currentPage === 1"
                                    class="p-2 text-slate-400 hover:text-blue-600 disabled:opacity-30 transition">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </button>
                            <template x-for="page in totalPages" :key="page">
                                <button @click="currentPage = page; window.scrollTo(0, document.getElementById('{{ $id }}').offsetTop - 100)" 
                                        :class="currentPage === page ? 'page-link-active' : 'text-slate-500 hover:bg-slate-100'"
                                        class="w-8 h-8 text-xs font-bold transition flex items-center justify-center"
                                        x-text="page">
                                </button>
                            </template>
                            <button @click="currentPage < totalPages ? (currentPage++, window.scrollTo(0, document.getElementById('{{ $id }}').offsetTop - 100)) : null" 
                                    :disabled="currentPage === totalPages"
                                    class="p-2 text-slate-400 hover:text-blue-600 disabled:opacity-30 transition">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </section>
        @endforeach

        <section class="my-10 lg:my-20" data-aos="zoom-in" 
                 x-data="{ activeTour: 0, tourCount: 5, init() { setInterval(() => { this.activeTour = (this.activeTour + 1) % this.tourCount; }, 5000); } }">
            <div class="relative bg-[#62C1A7] rounded-[32px] overflow-hidden p-8 lg:p-16 text-white shadow-xl min-h-[450px] lg:h-[500px] flex items-center">
                @foreach(array_slice($allNews['gaya-hidup'], 0, 5) as $index => $wisata)
                <div x-show="activeTour === {{ $index }}" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 translate-x-12" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-300 position-absolute" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="w-full h-full flex items-center" x-cloak>
                    <div class="row align-items-center w-full g-4">
                        <div class="col-12 col-lg-6 text-center text-lg-start">
                            <span class="bg-white/20 px-3 py-1 rounded-full text-[10px] font-bold mb-4 inline-block uppercase tracking-widest border border-white/20">Destinasi Wisata</span>
                            <h2 class="text-2xl md:text-5xl font-bold leading-tight mb-4">{{ $wisata['title'] }}</h2>
                            <p class="mt-2 opacity-90 text-sm md:text-base italic font-light line-clamp-3">
                                {{ $wisata['contentSnippet'] ?? ($wisata['description'] ?? 'Temukan keindahan alam Indonesia selengkapnya.') }}
                            </p>
                            <a href="{{ route('news.show', ['category' => 'gaya-hidup', 'slug' => Str::slug($wisata['title'])]) }}" class="mt-8 inline-block bg-white text-[#62C1A7] px-8 py-3 rounded-full font-bold hover:bg-slate-100 transition shadow-lg no-underline uppercase text-xs">
                                Jelajahi Sekarang <i class="fas fa-map-marked-alt ml-2"></i>
                            </a>
                        </div>
                        <div class="col-12 col-lg-6 flex justify-center">
                            <img src="{{ $wisata['image']['large'] ?? 'https://via.placeholder.com/800x450?text=Wisata' }}" class="rounded-[24px] shadow-2xl w-full max-w-sm md:max-w-md border-4 border-white/20 object-cover aspect-video transform lg:-rotate-2">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="flex justify-center gap-2 mt-6">
                <template x-for="(i, index) in tourCount" :key="index">
                    <span :class="activeTour === index ? 'bg-blue-500 w-8' : 'bg-slate-300 w-2'" class="h-2 rounded-full transition-all duration-500 cursor-pointer" @click="activeTour = index"></span>
                </template>
            </div>
        </section>
    </main>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>