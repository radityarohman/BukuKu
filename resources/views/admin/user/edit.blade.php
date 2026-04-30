<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  :text-gray-200 leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col gap-4 my-5">
        <div class="">
            <h1 class="text-4xl font-bold">Edit User</h1>
            <p class="mt-2 text-gray-600  :text-gray-400">Edit user yang sudah ada.</p>
        </div>
        <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label class="input">
                <span class="label">Nama User</span>
                {{-- <input type="text" placeholder="URL" /> --}}
                <input type="text" placeholder="cth: Jane Doe" name="name" id="name"
                    value="{{ $user->name }}" class="w-full" />
            </label>
            <label class="input">
                <span class="label">Email</span>
                <input type="email" placeholder="cth: jane@example.com" name="email" id="email"
                    value="{{ $user->email }}" class="w-full" />
            </label>
            <label class="input">
                <span class="label">Password</span>
                <input type="password" placeholder="cth: password123" name="password" id="password" class="w-full" />
            </label>
            <div class="mt-3 flex items-center gap-5">
                <button type="submit" class="btn btn-primary">Edit User</button>
                <a href="{{ route('admin.user.index') }}" class="underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
