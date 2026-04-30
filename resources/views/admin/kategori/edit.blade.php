<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Edit Kategori') }}
        </h2>
    </x-slot>


    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col gap-4 my-5">
        <div class="">
            <h1 class="text-4xl font-bold">Edit Kategori Buku</h1>
            <p class="mt-2 text-gray-600  :text-gray-400">Edit kategori buku yang sudah ada.</p>
        </div>
        <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label class="input">
                <span class="label">Nama Kategori</span>
                {{-- <input type="text" placeholder="URL" /> --}}
                <input type="text" placeholder="cth: fiksi" name="nama_kategori" id="nama_kategori"
                    value="{{ $kategori->nama_kategori }}" class="w-full" />
            </label>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Deskripsi Kategori</legend>
                <textarea class="textarea h-24" placeholder="lorem ipsum dolor sit amet" name="deskripsi_kategori">{{ $kategori->deskripsi_kategori }}</textarea>
            </fieldset>

            <div class="mt-3 flex items-center gap-5">
                <button type="submit" class="btn btn-primary">Edit Kategori</button>
                <a href="{{ route('admin.kategori.index') }}" class="underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
