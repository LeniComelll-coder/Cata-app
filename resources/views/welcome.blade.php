@extends('layouts.app')

@section('content')
    <div
        class="bg-white dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">

        {{-- Header navigasi login/register --}}
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-6 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition mb-6">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 text-[#1b1b18] border border-transparent hover:border-gray-300 dark:text-white dark:hover:border-gray-600 rounded-sm text-sm">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="inline-block px-5 py-1.5 text-[#1b1b18] border border-gray-300 hover:border-gray-500 dark:text-white dark:border-gray-600 dark:hover:border-gray-400 rounded-sm text-sm">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        {{-- Konten utama welcome --}}
        <main class="text-center">

            <h1 class="text-2xl lg:text-4xl font-bold mb-4 text-[#1b1b18] dark:text-white">Selamat datang di Aplikasi
                pertama
                berbasis Diskusi Leni</h1>
            <p class="text-lg lg:text-xl text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                Setiap potongan ide punya tempatnya.<br>
                Yuk cari solusi dalam diskusi.
            </p>

            <div class="flex gap-4 justify-center mb-8">
                <a href="{{ route('login') }}"
                    class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Masuk</a>
                <a href="{{ route('register') }}"
                    class="px-6 py-2 border border-blue-600 text-blue-600 rounded hover:bg-blue-50 transition">Daftar</a>
            </div>

            <img src="{{ asset('gambar.bingung.jpeg') }}" alt="Bingung" class="w-32 mx-auto mb-2">
            <p class="text-sm text-gray-500 dark:text-gray-400">Bingung mulai dari mana? Tenang, kita pecahkan bareng </p>
            <footer class="container mt-5 py-4 border-top text-center text-muted">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2">Blog Pribadi — Leni Wahyuni</h6>
                        <p class="mt-3 text-secondary small">Terima kasih sudah mampir. Yuk mulai diskusi yang bermakna
                        </p>
                    </div>
                </div>
            </footer>

            <div class="row">
                <footer class="bg-dark text-light pt-5 pb-4">
                    <div class="container text-center text-md-start">
                        <div class="row text-center text-md-start">
                            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                                <h5 class="test-uppercase mb-4 font-weight-bold text-warning">tautan cepat</h5>
                                <p><a href="" class="text-light"></a>kontak</p>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-envelope me-2"></i>Email: <a href="mailto:wahyunileni61@gmail.com"
                                            class="text-decoration-none">wahyunileni61@gmail.com</a></li>
                                    <li><i class="fab fa-instagram me-2"></i>Instagram: <a
                                            href="https://instagram.com/lni_whyn" target="_blank"
                                            class="text-decoration-none">@lni_whyn</a></li>
                                    <li><i class="fab fa-whatsapp me-2"></i>WhatsApp: <a href="https://wa.me/6285805260010"
                                            target="_blank" class="text-decoration-none">0858-0526-0010</a></li>
                                </ul>

                            </div>
                            <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                                <h5 class="test-uppercase mb-4 font-weight-bold text-warning">tautan cepat</h5>
                                <p>assd</p>
                                <p>dtgvbj</p>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
    </div>
    </main>

    </div>
@endsection
