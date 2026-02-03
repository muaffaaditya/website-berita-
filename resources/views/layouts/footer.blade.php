<footer class="bg-[#2d333b] text-white pt-16 pb-8">
    <div class="container mx-auto px-8 lg:px-20">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo/logo.png') }}" alt="Logo" class="h-10 w-auto brightness-0 invert">
                    <span class="text-2xl font-bold tracking-tight">Berita Kini</span>
                </div>
                <p class="text-gray-400 text-sm">© 2026 Berita Kini. All Rights Reserved.</p>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center hover:bg-red-600 transition"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center hover:bg-pink-600 transition"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>

            <div>
                <h5 class="font-bold mb-6 text-lg">Telusuri</h5>
                <ul class="space-y-3 text-gray-400 text-sm font-light">
                    @if(isset($categories))
                        @foreach($categories as $label => $id)
                            <li><a href="{{ route('home') }}#{{ $id }}" class="hover:text-white transition">{{ $label }}</a></li>
                        @endforeach
                    @else
                        {{-- Fallback jika variabel tidak ada --}}
                        <li><a href="{{ route('home') }}#beranda" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('home') }}#terbaru" class="hover:text-white transition">Terbaru</a></li>
                        <li><a href="{{ route('home') }}#hiburan" class="hover:text-white transition">Hiburan</a></li>
                        <li><a href="{{ route('home') }}#gaya-hidup" class="hover:text-white transition">Gaya Hidup</a></li>
                        <li><a href="{{ route('home') }}#olahraga" class="hover:text-white transition">Olahraga</a></li>
                        <li><a href="{{ route('home') }}#nasional" class="hover:text-white transition">Nasional</a></li>
                        <li><a href="{{ route('home') }}#internasional" class="hover:text-white transition">Internasional</a></li>
                    @endif

                </ul>
            </div>

            <div>
                <h5 class="font-bold mb-6 text-lg">Bantuan</h5>
                <ul class="space-y-3 text-gray-400 text-sm font-light">
                    <li><a href="#" class="hover:text-white transition">Kontak Kami</a></li>
                    <li><a href="#" class="hover:text-white transition">Laporan Pembajakan</a></li>
                    <li><a href="#" class="hover:text-white transition">Kebijakan</a></li>
                </ul>
            </div>

            <div>
                <h5 class="font-bold mb-6 text-lg">Berlangganan Berita Terbaru</h5>
                <div class="relative flex items-center">
                    <input type="email" placeholder="Masukan email" 
                           class="w-full bg-white text-gray-800 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    <button class="absolute right-2 bg-blue-500 text-white p-2 rounded-md hover:bg-blue-600 transition shadow-lg">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</footer>
