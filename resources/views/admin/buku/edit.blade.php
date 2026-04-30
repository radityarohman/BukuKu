<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Edit Buku') }}
        </h2>
    </x-slot>

    <div class="container mx-auto my-8 flex">
        <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data"
            class="w-full space-y-6">
            @csrf
            @method('PUT')

            <label class="input w-full">
                <span class="label">Judul Buku</span>
                <input type="text" placeholder="cth: Atomic Habits" name="judul_buku" id="judul_buku"
                    value="{{ old('judul_buku', $buku->judul_buku) }}" class="w-full" />
                @error('judul_buku')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </label>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Kategori</legend>
                <select class="select w-full" name="kategori_buku_id" id="kategori_buku_id">
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $kat)
                        <option value="{{ $kat->id }}" {{ $buku->kategori_buku_id == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('kategori_buku_id')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
                <span class="label">Optional</span>
            </fieldset>

            <label class="input w-full">
                <span class="label">Penulis</span>
                <input type="text" placeholder="cth: John Doe" name="penulis_buku" id="penulis_buku"
                    value="{{ $buku->penulis_buku }}" class="w-full" />
                @error('penulis_buku')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="input w-full">
                <span class="label">Publisher</span>
                <input type="text" placeholder="cth: sinarmas" name="publisher_buku" id="publisher_buku"
                    value="{{ $buku->publisher_buku }}" class="w-full" />
                @error('publisher_buku')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="input w-full">
                <span class="label">Tahun Rilis</span>
                <input type="number" placeholder="cth: 2020" name="tahun_rilis_buku" id="tahun_rilis_buku"
                    value="{{ $buku->tahun_rilis_buku }}" class="w-full" />
                @error('tahun_rilis_buku')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="input w-full">
                <span class="label">Stok</span>
                <input type="number" placeholder="cth: 10" name="stok_buku" id="stok_buku"
                    value="{{ old('stok_buku', $buku->stok_buku) }}" class="w-full" />
                @error('stok_buku')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="input w-full">
                <span class="label">Harga</span>
                <input type="number" placeholder="cth: 50000" name="harga_buku" id="harga_buku"
                    value="{{ old('harga_buku', $buku->harga_buku) }}" class="w-full" step="1000" />
                @error('harga_buku')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Deskripsi Buku</legend>
                <textarea class="textarea h-24" placeholder="lorem ipsum dolor sit amet" name="deskripsi_buku">{{ old('deskripsi_buku', $buku->deskripsi_buku) }}</textarea>
                @error('deskripsi_buku')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </fieldset>

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Cover Buku</legend>
                <input type="file" class="file-input" name="cover_buku" id="cover_buku" accept="image/*" />
                @error('cover_buku')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
                <label class="label">Max size 2MB</label>
            </fieldset>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button type="submit" class="btn btn-primary mt-3">Edit Buku</button>
                <a href="{{ route('admin.buku.index') }}" class="underline py-6">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
