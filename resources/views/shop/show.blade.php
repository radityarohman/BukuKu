@extends('layouts.landing')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-10 lg:flex-row lg:items-start">
            <div class="lg:w-1/2">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <img src="{{ asset('storage/' . $buku->cover_buku) }}" alt="{{ $buku->judul_buku }}"
                        class="h-140 w-full rounded-3xl object-cover" />
                </div>
            </div>

            <div class="lg:w-1/2">
                <div class="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="space-y-3">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-500">
                            {{ $buku->kategori_buku->nama_kategori }}</p>
                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">{{ $buku->judul_buku }}</h1>
                        <p class="text-lg font-semibold text-slate-900">Rp
                            {{ number_format($buku->harga_buku, 0, ',', '.') }}</p>
                    </div>

                    <div class="space-y-4 text-slate-600">
                        <p>{{ $buku->deskripsi_buku }}</p>
                        <p><strong>Penulis:</strong> {{ $buku->penulis_buku }}</p>
                        <p><strong>Penerbit:</strong> {{ $buku->publisher_buku }}</p>
                        <p><strong>Tahun Rilis:</strong> {{ $buku->tahun_rilis_buku }}</p>
                        <p><strong>Stok:</strong> {{ $buku->stok_buku }}</p>
                    </div>

                    <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                        <label class="flex items-center gap-3">
                            <span class="text-sm font-medium text-slate-700">Jumlah</span>
                            <input type="number" name="quantity" min="1" value="1" class="input w-24" />
                        </label>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
                            <a href="{{ route('cart.index') }}" class="btn btn-outline">Lihat Keranjang</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
