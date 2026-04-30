<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Detail Pesanan') }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="my-10 space-y-6">
            @if (session('success'))
                <div class="rounded-2xl bg-green-50 border border-green-200 p-5 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="rounded-3xl bg-white shadow-sm p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold">Pesanan #{{ $order->id }}</h1>
                        <p class="text-sm text-slate-500">Dibuat pada {{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <a href="{{ route('admin.order.index') }}" class="btn btn-outline">Kembali ke Daftar Pesanan</a>
                </div>

                <div class="grid gap-6 md:grid-cols-2 mt-8">
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <h2 class="text-xl font-semibold mb-4">Informasi Pelanggan</h2>
                        <p><strong>Nama:</strong> {{ $order->nama }}</p>
                        <p><strong>Email:</strong> {{ $order->email ?? '-' }}</p>
                        <p><strong>Telepon:</strong> {{ $order->telepon }}</p>
                        <p><strong>Alamat:</strong> {{ $order->alamat }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <h2 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h2>
                        <p><strong>Total:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <p><strong>Metode Pembayaran:</strong> {{ $order->payment_method }}</p>
                        <p><strong>Status:</strong> <span class="capitalize">{{ $order->status }}</span></p>
                        <p><strong>Item:</strong> {{ $order->items->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl bg-white shadow-sm p-6">
                <h2 class="text-2xl font-semibold mb-4">Detail Barang</h2>
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <th>{{ $loop->iteration }}</th>
                                    <td>{{ $item->judul_buku }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-3xl bg-white shadow-sm p-6">
                <h2 class="text-2xl font-semibold mb-4">Perbarui Status Pesanan</h2>
                <form action="{{ route('admin.order.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-4">
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700">Status</span>
                            <select name="status" class="select select-bordered w-full">
                                @foreach (['pending', 'processing', 'completed', 'cancelled'] as $status)
                                    <option value="{{ $status }}"
                                        {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <button type="submit" class="btn btn-primary">Simpan Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
