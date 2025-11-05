<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-600 mb-2">by {{ $post->author->name }} · {{ $post->created_at->diffForHumans() }}</p>
                <div class="prose">
                    {!! nl2br(e($post->content)) !!}
                </div>
                @can('update', $post)
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary">Edit</a>
                        <form method="POST" action="{{ route('posts.destroy', $post) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                @endcan
            </div>

            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Comments</h3>
                @auth
                    <form method="POST" action="{{ route('comments.store') }}" class="mb-4">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                        <textarea name="content" rows="3" class="w-full border rounded p-2" placeholder="Write a comment..."></textarea>
                        @error('content') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        <button class="btn btn-primary mt-2">Comment</button>
                    </form>
                @endauth

                @foreach ($post->comments as $comment)
                    <div class="border-t py-3">
                        <p class="text-sm text-gray-600">{{ $comment->author->name }} · {{ $comment->created_at->diffForHumans() }}</p>
                        <p>{{ $comment->content }}</p>
                        @can('update', $comment)
                            <form method="POST" action="{{ route('comments.update', $comment) }}" class="mt-2">
                                @csrf
                                @method('PUT')
                                <textarea name="content" rows="2" class="w-full border rounded p-2">{{ $comment->content }}</textarea>
                                <button class="btn btn-secondary mt-1">Update</button>
                            </form>
                        @endcan
                        @can('delete', $comment)
                            <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="mt-1">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">Delete</button>
                            </form>
                        @endcan
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>


