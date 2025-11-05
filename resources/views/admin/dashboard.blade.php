<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-6 shadow rounded"><div class="text-gray-600">Users</div><div class="text-3xl font-bold">{{ $stats['users'] }}</div></div>
            <div class="bg-white p-6 shadow rounded"><div class="text-gray-600">Posts</div><div class="text-3xl font-bold">{{ $stats['posts'] }}</div></div>
            <div class="bg-white p-6 shadow rounded"><div class="text-gray-600">Comments</div><div class="text-3xl font-bold">{{ $stats['comments'] }}</div></div>
        </div>
    </div>
</x-app-layout>


