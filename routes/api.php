<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

Route::get('/posts', function () {
    return Post::with('author:id,name')
        ->latest()
        ->paginate(10);
});

Route::get('/posts/{post}', function (Post $post) {
    $post->load(['author:id,name', 'comments.author:id,name']);
    return $post;
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/posts', function (Request $request) {
        $validated = $request->validate([
            'title' => ['required','string','max:255'],
            'content' => ['required','string'],
        ]);
        return Post::create($validated + ['user_id' => $request->user()->id]);
    });

    Route::put('/posts/{post}', function (Request $request, Post $post) {
        abort_unless($request->user()->id === $post->user_id || $request->user()->hasRole('admin'), 403);
        $validated = $request->validate([
            'title' => ['required','string','max:255'],
            'content' => ['required','string'],
        ]);
        $post->update($validated);
        return $post->fresh();
    });

    Route::delete('/posts/{post}', function (Request $request, Post $post) {
        abort_unless($request->user()->id === $post->user_id || $request->user()->hasRole('admin'), 403);
        $post->delete();
        return response()->noContent();
    });

    Route::post('/posts/{post}/comments', function (Request $request, Post $post) {
        $validated = $request->validate([
            'content' => ['required','string'],
        ]);
        return $post->comments()->create($validated + ['user_id' => $request->user()->id]);
    });
});
