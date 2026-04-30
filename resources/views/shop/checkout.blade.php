@extends('layouts.landing')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h1 class="text-3xl font-bold text-slate-900">Checkout COD</h1>
                <p class="mt-2 text-slate-600">Isi alamat dan informasi kontak Anda untuk menyelesaikan pesanan.</p>

                <form action="{{ route('checkout.cod') }}" method="POST" class="mt-8 space-y-5">
                    @csrf
                    <label class="block space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Nama Penerima</span>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="input w-full" required />
                        @error('nama')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Email (opsional)</span>
                        <input type="email" name="email" value="{{ old('email') }}" class="input w-full" />
                        @error('email')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Telepon</span>
                        <input type="text" name="telepon" value="{{ old('telepon') }}" class="input w-full" required />
                        @error('telepon')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Alamat Pengiriman</span>
                        <textarea name="alamat" rows="5" class="textarea w-full" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </label>

                    <button type="submit" class="btn btn-primary w-full">Bayar di Tempat (COD)</button>
                </form>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8 shadow-sm">
                <h2 class="text-2xl font-bold text-slate-900">Ringkasan Pesanan</h2>
                <div class="mt-6 space-y-4">
                    @foreach ($cart as $item)
                        <div class="rounded-3xl border border-slate-200 bg-white p-4">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset('storage/' . $item['cover_buku']) }}" alt="{{ $item['judul_buku'] }}"
                                    class="h-20 w-20 rounded-2xl object-cover" />
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $item['judul_buku'] }}</div>
                                    <div class="text-sm text-slate-500">{{ $item['quantity'] }} x Rp
                                        {{ number_format($item['harga_buku'], 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="rounded-3xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between text-slate-500">Total</div>
                        <div class="mt-2 text-2xl font-bold text-slate-900">Rp {{ number_format($total, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
