<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Buku') }}
        </h2>
    </x-slot>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="my-10">
            <h1 class="text-4xl font-bold">Daftar Buku</h1>
            <a href="{{ route('admin.buku.create') }}" class="btn btn-primary my-5">Tambah Buku</a>

            <div class="overflow-x-auto">
                <table class="table table-zebra">
                    <!-- head -->
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Buku</th>
                            <th>Cover</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Tahun Rilis</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($buku as $item)
                            <tr>
                                <th>{{ $loop->iteration }}</th>
                                <td>{{ $item->judul_buku }}</td>

                                <td>
                                    @if ($item->cover_buku)
                                        <img src="{{ asset('storage/' . $item->cover_buku) }}" alt="Cover"
                                            width="80">
                                    @else
                                        <i>Tidak ada cover</i>
                                    @endif
                                </td>
                                <td>{{ $item->stok_buku }}</td>
                                <td>Rp {{ number_format($item->harga_buku, 0, ',', '.') }}</td>
                                <td>{{ $item->kategori_buku->nama_kategori }}</td>
                                <td>{{ $item->penulis_buku }}</td>
                                <td>{{ $item->tahun_rilis_buku }}</td>
                                <td>{{ Str::limit($item->deskripsi_buku, 50) }}</td>

                                <td class="flex gap-2">
                                    <a href="{{ route('admin.buku.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        Edit</a>
                                    <form action="{{ route('admin.buku.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin hapus?')"
                                            class="btn btn-sm btn-error">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
