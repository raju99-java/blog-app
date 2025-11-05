<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Posts') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('posts.create') }}" class="btn btn-primary">New Post</a>
            <div class="mt-4 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @foreach ($posts as $post)
                    <div class="mb-4">
                        <a href="{{ route('posts.show', $post) }}" class="text-lg font-bold">{{ $post->title }}</a>
                        <p class="text-sm text-gray-600">by {{ $post->author->name }} · {{ $post->created_at->diffForHumans() }}</p>
                    </div>
                @endforeach

                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>


