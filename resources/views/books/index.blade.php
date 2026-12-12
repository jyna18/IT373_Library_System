@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <style>
        :root {
            --library-primary: #6d28d9;
            --library-primary-hover: #5b21b6;
            --library-light: #ede9fe;
            --library-border: #ddd6fe;
            --library-page: #faf5ff;
            --library-heading: #2e1065;
            --library-body: #4c1d95;
            --library-muted: #6b7280;
        }

        body {
            background: var(--library-page);
        }

        nav a,
        nav strong,
        main a {
            color: var(--library-primary);
        }

        nav a:hover,
        main a:hover {
            color: var(--library-primary-hover);
        }

        nav button,
        main button,
        main [role="button"] {
            background: var(--library-primary) !important;
            border-color: var(--library-primary) !important;
            color: #fff !important;
        }

        nav button:hover,
        main button:hover,
        main [role="button"]:hover {
            background: var(--library-primary-hover) !important;
            border-color: var(--library-primary-hover) !important;
        }

        .featured-header {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 1.25rem;
            margin: 0 0 1.5rem;
        }

        .featured-header h1 {
            margin: 0;
            color: var(--library-heading);
        }

        .featured-header [role="button"] {
            flex: 0 0 auto;
            margin: 0;
            padding: 0.65rem 1rem;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .featured-search {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 0.75rem;
            align-items: center;
            margin: 0 0 1.75rem;
        }

        .featured-search input {
            min-width: 0;
            margin: 0;
            border-color: var(--library-border);
            background: #fff;
        }

        .featured-search input:focus {
            border-color: var(--library-primary);
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.16);
        }

        .featured-search button {
            width: auto;
            margin: 0;
            padding: 0.65rem 1.25rem;
            border-radius: 6px;
            white-space: nowrap;
        }

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 1.25rem;
            align-items: stretch;
            margin: 0;
        }

        .featured-book {
            min-width: 0;
            height: 100%;
            margin: 0;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid var(--library-border);
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(76, 29, 149, 0.08);
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
        }

        .featured-book:hover {
            transform: translateY(-4px);
            border-color: rgba(109, 40, 217, 0.45);
            box-shadow: 0 10px 24px rgba(109, 40, 217, 0.16);
        }

        .featured-cover {
            width: 100%;
            aspect-ratio: 2 / 3;
            margin: 0 0 0.9rem;
            border: 1px solid var(--library-border);
            border-radius: 6px;
            object-fit: cover;
        }

        .featured-cover-placeholder {
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, #ede9fe 0%, #c4b5fd 45%, #7c3aed 100%);
            color: #fff;
        }

        .featured-initials {
            width: 4.5rem;
            height: 4.5rem;
            display: grid;
            place-items: center;
            border: 2px solid rgba(255, 255, 255, 0.85);
            border-radius: 50%;
            background: rgba(76, 29, 149, 0.28);
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: 0;
            text-shadow: 0 1px 2px rgba(46, 16, 101, 0.35);
        }

        .featured-title {
            height: 2.6em;
            margin: 0 0 0.55rem;
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            line-height: 1.3;
        }

        .featured-title a {
            color: var(--library-heading);
            font-size: 1.05rem;
            font-weight: 600;
            text-decoration: none;
        }

        .featured-title a:hover {
            color: var(--library-primary);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .featured-author {
            margin: 0 0 0.7rem;
            overflow: hidden;
            color: var(--library-muted);
            font-size: 0.875rem;
            line-height: 1.35;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .featured-bottom {
            margin-top: auto;
        }

        .featured-meta {
            display: flex;
            align-items: center;
        }

        .featured-year {
            display: inline-flex;
            align-items: center;
            min-height: 1.75rem;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            background: var(--library-light);
            color: var(--library-body);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .star-rating {
            min-height: 24px;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin-top: 0.65rem;
        }

        .star-rating-stars {
            display: inline-flex;
            align-items: center;
            gap: 1px;
            line-height: 1;
        }

        .star-rating-svg {
            display: block;
            flex: 0 0 auto;
        }

        .star-rating-text {
            color: #6b7280;
            font-size: 0.78rem;
            white-space: nowrap;
        }

        .featured-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.9rem;
        }

        .featured-actions a,
        .featured-actions button {
            width: auto;
            min-height: 2.25rem;
            margin: 0;
            padding: 0.35rem 0.75rem;
            border: 1px solid var(--library-primary);
            border-radius: 5px;
            background: #fff;
            color: var(--library-primary);
            font-size: 0.85rem;
            line-height: 1;
        }

        .featured-actions a {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .featured-actions a:hover,
        .featured-actions button:hover {
            background: var(--library-primary);
            color: #fff;
        }

        .featured-actions form {
            margin: 0;
        }

        .featured-empty {
            color: var(--library-muted);
        }

        @media (max-width: 992px) {
            .featured-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .featured-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {
            .featured-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .featured-search {
                grid-template-columns: 1fr;
            }

            .featured-search button {
                width: 100%;
            }

            .featured-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="featured-header">
        <h1>{{ request('category') ? request('category') . ' Books' : 'Featured Books' }}</h1>
        @auth
            <a href="{{ route('books.create') }}" role="button">Add Book</a>
        @endauth
    </div>

    <form class="featured-search" method="GET" action="{{ route('books.index') }}">
        @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        @if (request('sort'))
            <input type="hidden" name="sort" value="{{ request('sort') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or author">
        <button type="submit">Search</button>
    </form>

    @if ($books->isEmpty())
        <p class="featured-empty">No featured books found.</p>
    @else
        <div class="featured-grid">
            @foreach ($books as $book)
                @php
                    $initials = collect(preg_split('/\s+/', trim($book->title)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                        ->implode('');
                @endphp

                <article class="featured-book">
                    @if ($book->cover)
                        <a href="{{ route('books.show', $book) }}" aria-label="Read details for {{ $book->title }}">
                            <img class="featured-cover" src="{{ asset('storage/' . $book->cover) }}" alt="Cover of {{ $book->title }}" loading="lazy">
                        </a>
                    @else
                        <div class="featured-cover featured-cover-placeholder" role="img" aria-label="Cover placeholder for {{ $book->title }}">
                            <span class="featured-initials">{{ $initials ?: 'B' }}</span>
                        </div>
                    @endif

                    <h3 class="featured-title">
                        <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                    </h3>

                    <p class="featured-author" title="{{ $book->author }}">{{ $book->author }}</p>

                    <div class="featured-bottom">
                        <div class="featured-meta">
                            <span class="featured-year">{{ $book->year ?: 'Year unavailable' }}</span>
                        </div>

                        <x-star-rating :rating="$book->average_rating" :count="$book->ratings_count" />

                    @auth
                        <div class="featured-actions">
                            <a href="{{ route('books.edit', $book) }}">Edit</a>
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('books.destroy', $book) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            @endif
                        </div>
                    @endauth
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{ $books->links('pagination::bootstrap-4') }}
@endsection
