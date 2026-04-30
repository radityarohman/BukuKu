<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white  :bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900  :text-gray-100">
                    {{ __("You're logged in!") }}
                    <div class="mt-2">Halo {{ auth()->user()->name }}</div>
                </div>
            </div>

            <a href="/" class="btn btn-outline">Kembali ke Shop</a>
            <div class="bg-white  :bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900  :text-gray-100">
                    <h2 class="text-xl font-semibold mb-4">Daftar Pesanan Saya</h2>

                    @if (isset($orders) && $orders->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="table table-zebra w-full">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>ID Pesanan</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <th>{{ $loop->iteration }}</th>
                                            <td>{{ $order->id }}</td>
                                            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                            <td class="capitalize">{{ $order->status }}</td>
                                            <td>{{ $order->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-slate-600">
                            Belum ada pesanan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
