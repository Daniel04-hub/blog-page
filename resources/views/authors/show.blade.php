@php($title = $user->name)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
</head>
<body class="font-sans antialiased">
<div class="max-w-3xl mx-auto p-6">
    <a href="{{ route('home') }}">← Back to posts</a>
    <h1 class="text-3xl font-bold mb-4">{{ $user->name }}</h1>

    <h2 class="text-xl font-semibold mb-3">Posts by {{ $user->name }}</h2>
    @forelse($posts as $post)
        <article class="mb-6 border-b pb-4">
            <h3 class="text-lg font-bold">
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h3>
            <p class="text-sm text-gray-600">{{ optional($post->published_at)->format('M d, Y') }}</p>
            <p class="mt-2">{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 160) }}</p>
        </article>
    @empty
        <p>No posts yet.</p>
    @endforelse

    <div class="mt-4">{{ $posts->links() }}</div>
</div>
</body>
</html>
