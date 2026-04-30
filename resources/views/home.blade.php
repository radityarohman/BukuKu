@extends('layouts.landing')

@section('content')
    <div class="hero min-h-screen" style="background-image: url({{ asset('/assets/img/hero.webp') }});">
        <div class="hero-overlay"></div>
        <div class="hero-content text-neutral-content text-center">
            <div class="max-w-2xl">
                <h1 class="mb-5 text-5xl font-bold">Hari ini seorang pembaca besok seorang pemimpin.</h1>
                <p class="mb-5">
                    Gunakanlah waktumu untuk mengembangkan diri melalui tulisan orang lain
                </p>
                <a href="/shop" class="btn btn-primary">Mulai Sekarang</a>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="my-10 flex flex-col items-center gap-4">
            <h2 class="text-4xl font-bold">Featured Produk</h2>
            <div class="grid grid-cols-3 gap-4">
                @forelse($bukus->take(3) as $buku)
                    <div class="card bg-base-100 w-96 shadow-sm">
                        <figure>
                            <img src="{{ asset('storage/' . $buku->cover_buku) }}" alt="{{ $buku->judul_buku }}"
                                class="h-64 w-full object-cover" />
                        </figure>
                        <div class="card-body">
                            <h2 class="card-title">{{ $buku->judul_buku }}</h2>
                            <p>{{ Str::limit($buku->deskripsi_buku, 100) }}</p>
                            <div class="card-actions justify-end">
                                <button class="btn btn-primary">Beli Sekarang</button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Belum ada buku tersedia</p>
                @endforelse
            </div>
            <a href="/shop" class="btn btn-primary">Temukan lainnya</a>
        </div>
    </div>
@endsection
