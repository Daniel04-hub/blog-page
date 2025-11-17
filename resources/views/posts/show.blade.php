@php($title = $post->title)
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

    <h1 class="text-3xl font-bold mt-2">{{ $post->title }}</h1>
    <p class="text-sm text-gray-600">By <a href="{{ route('authors.show', $post->author) }}">{{ $post->author->name }}</a> • {{ optional($post->published_at)->format('M d, Y') }}</p>

    @if($post->thumbnail_path)
        <div class="my-4">
            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail_path) }}" alt="Thumbnail" style="max-width:100%;height:auto;"/>
        </div>
    @endif

    <article class="prose max-w-none">
        {!! nl2br(e($post->content)) !!}
    </article>

    <section class="mt-10">
        <h2 class="text-xl font-semibold mb-3">Comments</h2>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 border border-green-200 text-green-800">{{ session('status') }}</div>
        @endif

        @forelse ($post->comments as $comment)
            <div class="mb-4 border-b pb-3">
                <p class="text-sm text-gray-600">{{ $comment->user->name }} • {{ $comment->created_at->diffForHumans() }}</p>
                <p class="mt-1">{{ $comment->content }}</p>
            </div>
        @empty
            <p>No comments yet.</p>
        @endforelse

        @auth
            <form method="post" action="{{ route('posts.comments.store', $post) }}" class="mt-6">
                @csrf
                <label for="content" class="block font-medium mb-1">Add a comment</label>
                <textarea id="content" name="content" rows="4" class="w-full border p-2" required maxlength="1000">{{ old('content') }}</textarea>
                @error('content')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
                <button type="submit" class="mt-3 px-4 py-2 bg-black text-white">Submit</button>
            </form>
        @else
            <p class="mt-4">
                <a href="{{ route('login') }}" class="underline">Log in</a> to add a comment.
            </p>
        @endauth
    </section>
</div>
</body>
</html>
@php($title = $post->title)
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
    <h1 class="text-3xl font-bold mb-2">{{ $post->title }}</h1>
    <p class="text-sm text-gray-600 mb-4">By <a href="{{ route('authors.show', $post->author) }}">{{ $post->author->name }}</a> • {{ optional($post->published_at)->format('M d, Y') }}</p>

    @if($post->thumbnail_path)
        <img src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}" alt="Thumbnail" style="max-width:100%;height:auto;"/>
    @endif

    <div class="prose mt-4">{!! nl2br(e($post->content)) !!}</div>

    <hr class="my-6" />

    <section>
        <h2 class="text-xl font-semibold mb-2">Comments ({{ $post->comments->count() }})</h2>
        @forelse($post->comments as $comment)
            <div class="mb-4">
                <p class="text-sm text-gray-700"><strong>{{ $comment->user->name }}</strong> • {{ $comment->created_at->diffForHumans() }}</p>
                <p>{{ $comment->content }}</p>
            </div>
        @empty
            <p>No comments yet.</p>
        @endforelse
    </section>

    @auth
        <hr class="my-6" />
        <section>
            <h3 class="text-lg font-semibold mb-2">Add a comment</h3>
            @if(session('status'))
                <p class="mb-2" style="color:green;">{{ session('status') }}</p>
            @endif
            <form method="POST" action="{{ route('posts.comments.store', $post) }}">
                @csrf
                <textarea name="content" rows="4" required style="width:100%;"></textarea>
                @error('content')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
                <button type="submit" class="mt-2" style="padding:8px 12px;border:1px solid #000;">Submit</button>
            </form>
            <p class="text-sm text-gray-600 mt-2">Comments require approval before appearing.</p>
        </section>
    @else
        <p class="mt-4 text-sm">Please <a href="{{ route('login') }}">log in</a> to comment.</p>
    @endauth

</div>
</body>
</html>
