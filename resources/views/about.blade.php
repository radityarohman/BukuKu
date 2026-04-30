@extends('layouts.landing')

@section('content')
    <div class="hero min-h-screen" style="background-image: url({{ asset('/assets/img/hero-contact.webp') }});">
        <div class="hero-overlay"></div>
        <div class="hero-content text-neutral-content text-center">
            <div class="max-w-2xl">
                <h1 class="mb-5 text-5xl font-bold">Kami Ingin Meningkatkan Literasi Bangsa</h1>
                <p class="mb-5">
                    BukuKu. Adalah platform yang didedikasikan untuk meningkatkan literasi di Indonesia dengan menyediakan
                    akses mudah ke berbagai buku berkualitas.
                </p>
                <a href="/contact" class="btn btn-primary">Hubungi kami</a>
            </div>
        </div>
    </div>
@endsection
