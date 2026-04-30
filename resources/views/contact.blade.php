@extends('layouts.landing')

@section('content')
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="my-10 grid gap-10 lg:grid-cols-2 items-start">
            <div>
                <h2 class="text-4xl font-bold">Hubungi Kami</h2>
                <p class="mt-4 text-slate-600">Silakan isi formulir di samping untuk mengirim pesan. Kami akan membalas
                    melalui email Anda.</p>
            </div>

            <div>
                @if (session('success'))
                    <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-5 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST"
                    class="space-y-4 rounded-box border border-base-300 bg-blue-100 p-6" enctype="multipart/form-data">
                    @csrf

                    <label class="label">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="input w-full" placeholder="Nama"
                        required />
                    @error('nama')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror

                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input w-full"
                        placeholder="Email" required />
                    @error('email')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror

                    <label class="label">Pesan</label>
                    <textarea name="pesan" class="textarea w-full" placeholder="Pesan" rows="6" required>{{ old('pesan') }}</textarea>
                    @error('pesan')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="btn btn-primary mt-4">Kirim</button>
                </form>
            </div>
        </div>
    </div>
@endsection
