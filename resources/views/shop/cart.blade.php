@extends('layouts.landing')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold">Keranjang Belanja</h1>
                        <p class="text-sm text-slate-500">Periksa kembali pesanan Anda sebelum checkout.</p>
                    </div>
                    <a href="{{ route('shop.index') }}" class="btn btn-outline">Kembali ke Shop</a>
                </div>
            </div>

            @if (session('success'))
                <div class="rounded-2xl border border-green-200 bg-green-50 p-5 text-green-800">{{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-red-800">{{ session('error') }}</div>
            @endif

            @if (empty($cart))
                <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-slate-600 shadow-sm">
                    Keranjang Anda kosong. Tambahkan buku terlebih dahulu.
                </div>
            @else
                <form action="{{ route('cart.update') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-4 py-4">Produk</th>
                                    <th class="px-4 py-4">Harga</th>
                                    <th class="px-4 py-4">Jumlah</th>
                                    <th class="px-4 py-4">Subtotal</th>
                                    <th class="px-4 py-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart as $item)
                                    <tr class="border-t border-slate-100">
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-4">
                                                <img src="{{ asset('storage/' . $item['cover_buku']) }}"
                                                    alt="{{ $item['judul_buku'] }}"
                                                    class="h-20 w-20 rounded-2xl object-cover" />
                                                <div>
                                                    <div class="font-semibold text-slate-900">{{ $item['judul_buku'] }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">Rp {{ number_format($item['harga_buku'], 0, ',', '.') }}</td>
                                        <td class="px-4 py-4">
                                            <input type="number" name="quantities[{{ $item['id'] }}]" min="1"
                                                value="{{ $item['quantity'] }}" class="input w-24" />
                                        </td>
                                        <td class="px-4 py-4">Rp
                                            {{ number_format($item['harga_buku'] * $item['quantity'], 0, ',', '.') }}</td>
                                        <td class="px-4 py-4">
                                            <button type="submit" name="remove_item" value="{{ $item['id'] }}"
                                                formaction="{{ route('cart.remove') }}" formmethod="POST"
                                                class="btn btn-sm btn-error">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-[1fr_320px]">
                        <div></div>
                        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between text-slate-500">
                                    <span>Total</span>
                                    <span class="font-semibold text-slate-900">Rp
                                        {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex flex-col gap-3">
                                    <button type="submit" class="btn btn-primary">Perbarui Keranjang</button>
                                    <a href="{{ route('checkout.index') }}" class="btn btn-secondary">Checkout COD</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
