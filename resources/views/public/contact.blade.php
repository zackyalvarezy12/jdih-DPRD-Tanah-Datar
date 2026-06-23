@extends('layouts.public')

@section('title', 'Kontak Kami - JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<!-- Hero Section -->
<section class="hero-pattern relative overflow-hidden py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">
            Hubungi Kami
        </h1>
        <p class="text-xl text-slate-600 leading-relaxed">
            Kami siap membantu Anda dengan informasi hukum dan dukungan yang dibutuhkan
        </p>
    </div>
</section>

<!-- Contact Content -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <!-- Contact Form -->
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-6">Kirim Pesan</h2>
                <p class="text-slate-600 mb-8">
                    Ada pertanyaan tentang dokumen hukum atau butuh bantuan? Kirim pesan kepada kami
                    dan tim JDIH akan segera merespons.
                </p>

                <form action="{{ route('public.contact.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    @if(session('success'))
                    <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-700">
                        {{ session('success') }}
                    </div>
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                                Nama Lengkap *
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   required
                                   class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition-colors">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                                Email *
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   required
                                   class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition-colors">
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-slate-700 mb-2">
                            Subjek *
                        </label>
                        <select id="subject"
                                name="subject"
                                required
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition-colors">
                            <option value="">Pilih subjek</option>
                            <option value="document_request">Permintaan Dokumen</option>
                            <option value="information">Informasi Umum</option>
                            <option value="technical_support">Dukungan Teknis</option>
                            <option value="feedback">Saran dan Masukan</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-slate-700 mb-2">
                            Pesan *
                        </label>
                        <textarea id="message"
                                  name="message"
                                  rows="6"
                                  required
                                  placeholder="Tuliskan pesan Anda di sini..."
                                  class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition-colors resize-vertical"></textarea>
                    </div>

                    <button type="submit"
                            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Contact Info & Map -->
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-6">Informasi Kontak</h2>

                <!-- Contact Details -->
                <div class="space-y-6 mb-8">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900">Alamat</h3>
                            <p class="text-slate-600">
                                Jl. Sudirman No. 1<br>
                                Batusangkar, Kabupaten Tanah Datar<br>
                                Sumatera Barat 27211
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900">Telepon</h3>
                            <p class="text-slate-600">
                                (0752) 123456<br>
                                (0752) 123457
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900">Email</h3>
                            <p class="text-slate-600">
                                info@jdih-tanahdatar.go.id<br>
                                sekretariat@dprd-tanahdatar.go.id
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900">Jam Operasional</h3>
                            <p class="text-slate-600">
                                Senin - Kamis: 08:00 - 16:00<br>
                                Jumat: 08:00 - 16:30<br>
                                Sabtu - Minggu: Tutup
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Map Embed -->
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <iframe class="h-64 w-full border-0"
                            src="https://maps.google.com/maps?q=-0.4763713,100.6235386&hl=id&z=16&output=embed"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="mt-4 rounded-3xl bg-slate-50 p-5 border border-slate-200">
                    <p class="text-sm font-semibold text-slate-900">Lokasi Kantor</p>
                    <p class="text-sm text-slate-600 mt-2">Kantor DPRD Kabupaten Tanah Datar<br>Jl. Jenderal Sudirman, Batusangkar, Sumatera Barat</p>
                    <a href="https://www.google.com/maps/place/Kantor+DPRD+Kabupaten+Tanah+Datar/@-0.4763713,100.6235386,556m" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-primary-600 hover:text-primary-700">
                        Buka di Google Maps ↗
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                Pertanyaan Umum
            </h2>
            <p class="text-lg text-slate-600">
                Temukan jawaban untuk pertanyaan yang sering ditanyakan
            </p>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm">
                <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-slate-50 transition-colors"
                        onclick="toggleFAQ(this)">
                    <span class="font-semibold text-slate-900">Bagaimana cara mengakses dokumen hukum?</span>
                    <svg class="w-5 h-5 text-slate-500 transform transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div class="px-6 pb-4 hidden">
                    <p class="text-slate-600 pt-2">
                        Anda dapat mengakses dokumen hukum melalui menu "Dokumen" di website ini.
                        Gunakan fitur pencarian atau filter untuk menemukan dokumen yang dibutuhkan.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm">
                <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-slate-50 transition-colors"
                        onclick="toggleFAQ(this)">
                    <span class="font-semibold text-slate-900">Apakah semua dokumen dapat didownload?</span>
                    <svg class="w-5 h-5 text-slate-500 transform transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div class="px-6 pb-4 hidden">
                    <p class="text-slate-600 pt-2">
                        Ya, semua dokumen yang dipublikasikan dapat didownload secara gratis
                        dalam format PDF untuk keperluan pribadi atau akademis.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm">
                <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-slate-50 transition-colors"
                        onclick="toggleFAQ(this)">
                    <span class="font-semibold text-slate-900">Berapa lama waktu respon untuk permintaan informasi?</span>
                    <svg class="w-5 h-5 text-slate-500 transform transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div class="px-6 pb-4 hidden">
                    <p class="text-slate-600 pt-2">
                        Kami berusaha merespons semua pertanyaan dalam waktu 1-2 hari kerja.
                        Untuk permintaan yang mendesak, silakan hubungi kami langsung melalui telepon.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('svg');

    content.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
}
</script>
@endsection