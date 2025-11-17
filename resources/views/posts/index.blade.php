@php($title = 'Blog')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
</head>
<body class="font-sans antialiased">
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-6">Latest Posts</h1>

    @forelse ($posts as $post)
        <article class="mb-8 border-b pb-4">
            @if($post->thumbnail_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail_path) }}" alt="Thumbnail" style="max-width:100%;height:auto;"/>
            @endif
            <h2 class="text-xl font-bold">
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h2>
            <p class="text-sm text-gray-600">By <a href="{{ route('authors.show', $post->author) }}">{{ $post->author->name }}</a> • {{ optional($post->published_at)->format('M d, Y') }}</p>
            <p class="mt-2">{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 180) }}</p>
        </article>
    @empty
        <p>No posts yet.</p>
    @endforelse

    <div class="mt-4">{{ $posts->links() }}</div>
</div>
</body>
</html>
