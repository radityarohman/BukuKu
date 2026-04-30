<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white  :bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900  :text-gray-100">
                    <h2 class="text-2xl font-medium"2>Quick Links</h2>
                    <ul class="list-disc list-inside">
                        <li><a href="{{ route('admin.user.index') }}" class="text-blue-500 hover:underline">Manage
                                User</a></li>
                        <li><a href="{{ route('admin.kategori.index') }}" class="text-blue-500 hover:underline">Manage
                                Kategori Buku</a></li>
                        <li><a href="{{ route('admin.buku.index') }}" class="text-blue-500 hover:underline">Manage
                                Buku</a></li>
                        <li><a href="{{ route('admin.order.index') }}" class="text-blue-500 hover:underline">Manage
                                Pesanan</a></li>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
