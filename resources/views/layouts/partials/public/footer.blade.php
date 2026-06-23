<footer class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
            <div class="md:col-span-2">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg border border-slate-600">
                        <img src="{{ asset('image/logo/Kabupaten Tanah Datar-logobase.net.svg') }}" 
                             alt="Logo Kabupaten Tanah Datar" 
                             class="w-8 h-8 object-contain">
                    </div>
                    <div>
                        <p class="font-bold text-xl text-white leading-tight">JDIH DPRD</p>
                        <p class="text-sm text-slate-300 leading-tight">Kabupaten Tanah Datar</p>
                    </div>
                </div>
                <p class="text-slate-300 leading-relaxed mb-6 max-w-md">
                    Jaringan Dokumentasi dan Informasi Hukum DPRD Kabupaten Tanah Datar, Sumatera Barat.
                    Portal resmi untuk akses peraturan daerah dan produk legislasi.
                </p>
                <div class="flex items-center gap-4 text-sm text-slate-400">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Jl. Sultan Alam Bagagarsyah, Batusangkar 27213</span>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Dokumen Hukum</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('documents.peraturan') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Peraturan Daerah
                    </a></li>
                    <li><a href="{{ route('documents.monografi') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Monografi Hukum
                    </a></li>
                    <li><a href="{{ route('documents.artikel') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Artikel
                    </a></li>
                    <li><a href="{{ route('documents.yurisprudensi') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Yurisprudensi
                    </a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Informasi</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('news.index') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Berita
                    </a></li>
                    <li><a href="{{ route('infographics.index') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Infografis
                    </a></li>
                    <li><a href="{{ route('gallery.index') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Galeri
                    </a></li>
                    <li><a href="{{ route('agenda.index') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Agenda AKD
                    </a></li>
                    <li><a href="{{ route('guest-book.index') }}" class="text-slate-300 hover:text-indigo-400 transition-colors duration-200 flex items-center gap-2 group">
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        E-Tamu
                    </a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-700 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-slate-400 text-center md:text-left">
                &copy; {{ date('Y') }} JDIH DPRD Kabupaten Tanah Datar — Full stack developer oleh
                <span class="text-indigo-400 font-medium">Zacky Alvarezy</span>
            </p>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span class="text-indigo-400">●</span>
                <span>Alam Takambang Jadi Guru</span>
                <span class="text-indigo-400">●</span>
            </div>
        </div>
    </div>
</footer>