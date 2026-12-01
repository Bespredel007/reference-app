@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    <h1 class="blog-page-title">Мої записи</h1>

    @if ($own->isEmpty())
        <div class="blog-card blog-card-single">
            <div class="blog-card-body">
                <p class="blog-text text-center">Ви ще не створили жодного запису.</p>
            </div>
        </div>
    @else
        <div class="blog-grid">
            @foreach ($own as $blog)
                <div class="blog-card">
                    <div class="blog-card-body">
                        <h2>
                            <a href="{{ route('blog.show', $blog) }}">
                                {{ $blog->title }}
                            </a>
                        </h2>

                        @if ($blog->description)
                            <p>{{ $blog->description }}</p>
                        @endif

                        <a href="{{ route('blog.show', $blog) }}" class="action-link">Переглянути</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
