@extends('layouts.landing')

@section('content')
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="my-10 flex flex-col items-center gap-4">
            <div class="w-full max-w-4xl">
                <h2 class="text-4xl font-bold text-center">Produk Kami</h2>
                <form action="{{ route('shop.index') }}" method="GET"
                    class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <input type="text" name="search" value="{{ old('search', $search ?? '') }}"
                        placeholder="Cari buku berdasarkan judul, penulis, atau penerbit"
                        class="input input-bordered w-full sm:w-auto flex-1" />
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($bukus as $buku)
                    <div class="card bg-base-100 w-96 shadow-sm">
                        <figure>
                            <img src="{{ asset('storage/' . $buku->cover_buku) }}" alt="{{ $buku->judul_buku }}"
                                class="h-64 w-full object-cover" />
                        </figure>
                        <div class="card-body">
                            <h2 class="card-title">{{ $buku->judul_buku }}</h2>
                            <p>{{ Str::limit($buku->deskripsi_buku, 100) }}</p>
                            <div class="card-actions justify-end">
                                <a href="{{ route('shop.show', $buku) }}" class="btn btn-primary">Beli Sekarang</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-slate-600 shadow-sm">
                        @if (!empty($search))
                            Tidak ditemukan buku dengan kata kunci "{{ $search }}".
                        @else
                            Belum ada buku tersedia.
                        @endif
                    </div>
                @endforelse
            </div>
            <a href="/shop" class="btn btn-primary">Temukan lainnya</a>
        </div>
    </div>
@endsection
