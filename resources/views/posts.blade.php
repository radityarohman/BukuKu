<x-layout>
    {{-- Kirim variable title ke component layout --}}
    <x-slot:title>{{ $title }}</x-slot:title>

    @foreach ($posts as $post)
        <article class="my-8 max-w-3xl">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900">{{ $post['title'] }}</h2>
            <div class="my-2 text-base text-gray-500">
                <a href="#">{{ $post['author'] }}</a> | 17 April 2026
            </div>
            <p class="mb-2">{{ Str::limit($post['body'], 50) }}</p>
            <a href="#" class="font-medium hover:underline text-blue-500">Read more &raquo;</a>
        </article>
    @endforeach
</x-layout>
