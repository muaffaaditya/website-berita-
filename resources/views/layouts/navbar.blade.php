<nav x-data="{ 
        activeMenu: 'beranda', 
        mobileMenuOpen: false,
        isScrolled: false,
        {{-- Logika Scroll Spy & Background --}}
        init() {
            const sections = ['beranda', 'terbaru', 'hiburan', 'gaya-hidup', 'olahraga', 'nasional', 'internasional'];
            
            window.addEventListener('scroll', () => {
                {{-- 1. Deteksi posisi scroll untuk warna navbar --}}
                this.isScrolled = window.scrollY > 50;

                {{-- 2. Deteksi section aktif untuk penanda garis bawah --}}
                let current = '';
                sections.forEach(section => {
                    const element = document.getElementById(section);
                    if (element) {
                        const rect = element.getBoundingClientRect();
                        {{-- Offset 150px untuk memicu perubahan sebelum section mentok ke atas --}}
                        if (rect.top <= 150) {
                            current = section;
                        }
                    }
                });
                if (current) this.activeMenu = current;
            });
        }
    }" 
    {{-- Navbar Class: Biru jika scroll, Putih jika di posisi atas --}}
    :class="isScrolled ? 'bg-blue-600 shadow-lg border-blue-700' : 'bg-white shadow-sm border-gray-100'"
    class="fixed top-0 w-full z-[100] py-3 md:py-4 px-4 md:px-8 transition-all duration-500 border-b">
    
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline">
                <img src="{{ asset('logo/logo.png') }}" alt="Logo" 
                     :class="isScrolled ? 'brightness-0 invert' : ''"
                     class="h-8 md:h-10 w-auto block object-contain transition-all duration-500">
                <span :class="isScrolled ? 'text-white' : 'text-slate-800'"
                      class="text-xl md:text-2xl font-black tracking-tight leading-none transition-all duration-500">Berita Kini</span>
            </a>
        </div>

        <div class="hidden md:flex gap-8 items-center">
            @php
                $navItems = [
                    'beranda' => 'Beranda',
                    'terbaru' => 'Terbaru',
                    'hiburan' => 'Hiburan',
                    'gaya-hidup' => 'Gaya Hidup',
                    'olahraga' => 'Olahraga',
                    'nasional' => 'Nasional',
                    'internasional' => 'Internasional'
                ];
            @endphp

            @foreach($navItems as $id => $label)
                <a href="{{ route('home') }}#{{ $id }}" 
                   @click="activeMenu = '{{ $id }}'" 
                   {{-- Logic Garis Bawah: Putih jika Navbar Biru, Biru jika Navbar Putih --}}
                   :class="{
                        'text-white border-white': isScrolled && activeMenu === '{{ $id }}',
                        'text-white/60 border-transparent': isScrolled && activeMenu !== '{{ $id }}',
                        'text-blue-600 border-blue-600': !isScrolled && activeMenu === '{{ $id }}',
                        'text-gray-500 border-transparent': !isScrolled && activeMenu !== '{{ $id }}'
                   }"
                   class="hover:opacity-100 transition-all duration-300 pb-1 text-sm no-underline uppercase tracking-wider text-[11px] font-medium border-b-2">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="md:hidden flex items-center">
            <button @click="mobileMenuOpen = true" 
                    :class="isScrolled ? 'text-white' : 'text-slate-600'"
                    class="focus:outline-none p-2 transition-colors duration-500">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="mobileMenuOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-full"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-x-full"
         class="fixed inset-0 w-full h-screen bg-white z-[200] flex flex-col overflow-hidden">
        
        <div class="flex justify-between items-center py-5 px-6 border-b border-gray-50">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo/logo.png') }}" alt="Logo" class="h-8 w-auto">
                <span class="text-xl font-bold text-slate-800">Berita Kini</span>
            </div>
            
            <button @click="mobileMenuOpen = false" class="bg-slate-50 p-2.5 rounded-xl text-slate-500 hover:bg-slate-100 transition">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="flex-grow px-6 pt-6 overflow-y-auto">
            <div class="flex flex-col gap-2">
                @foreach($navItems as $id => $label)
                    <a href="{{ route('home') }}#{{ $id }}" 
                       @click="activeMenu = '{{ $id }}'; mobileMenuOpen = false" 
                       class="block text-lg font-semibold py-4 px-5 rounded-2xl no-underline transition-all duration-300"
                       :class="activeMenu === '{{ $id }}' ? 'bg-blue-50 text-blue-600' : 'text-slate-700 hover:bg-slate-50'">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="p-8 border-t border-gray-100 text-center bg-white">
            <div class="flex justify-center gap-8 mb-4">
                <a href="#" class="text-slate-400 text-2xl hover:text-blue-600 transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-slate-400 text-2xl hover:text-blue-600 transition"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-slate-400 text-2xl hover:text-blue-600 transition"><i class="fab fa-youtube"></i></a>
            </div>
            <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">© 2026 Berita Kini</p>
        </div>
    </div>
</nav>