<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Post') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('posts.update', $post) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block mb-1">Title</label>
                        <input type="text" name="title" class="w-full border rounded p-2" value="{{ old('title', $post->title) }}">
                        @error('title') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1">Content</label>
                        <textarea name="content" rows="6" class="w-full border rounded p-2">{{ old('content', $post->content) }}</textarea>
                        @error('content') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


