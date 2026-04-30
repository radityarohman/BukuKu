<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Kategori Buku') }}
        </h2>
    </x-slot>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="my-10">
            <h1 class="text-4xl font-bold">Daftar Kategori Buku</h1>
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary my-5">Tambah kategori</a>

            <div class="overflow-x-auto">
                <table class="table table-zebra">
                    <!-- head -->
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategori_buku as $kat)
                            <tr>
                                <th>{{ $loop->iteration }}</th>
                                <td>{{ $kat->nama_kategori }}</td>
                                <td>{{ $kat->deskripsi_kategori }}</td>
                                <td>
                                    <a href="{{ route('admin.kategori.edit', $kat->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.kategori.destroy', $kat->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick=" return confirm('Yakin ingin hapus?')"
                                            class="btn btn-sm
                                            btn-error">Delete</button>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
