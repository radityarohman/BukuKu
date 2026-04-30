<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Buat Kategori Baru') }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col gap-4 my-5">
        <div class="">
            <h1 class="text-4xl font-bold">Buat Kategori Baru</h1>
            <p class="mt-2 text-gray-600  :text-gray-400">Buat kategori buku baru.</p>
        </div>
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            <label class="input">
                <span class="label">Nama Kategori</span>
                {{-- <input type="text" placeholder="URL" /> --}}
                <input type="text" placeholder="cth: fiksi" name="nama_kategori" id="nama_kategori" />
            </label>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Deskripsi Kategori</legend>
                <textarea class="textarea h-24" placeholder="lorem ipsum dolor sit amet" name="deskripsi_kategori"></textarea>
            </fieldset>

            <div class="mt-3 flex items-center gap-5">
                <button type="submit" class="btn btn-primary">Buat Kategori</button>
                <a href="{{ route('admin.kategori.index') }}" class="underline">Batal</a>
            </div>
        </form>
    </div>

</x-app-layout>
