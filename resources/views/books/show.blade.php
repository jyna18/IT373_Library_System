@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <style>
        .book-detail {
            max-width: 980px;
            margin: 2rem auto 3rem;
        }

        .book-detail-back {
            display: inline-flex;
            align-items: center;
            margin-bottom: 1.25rem;
            color: #6d28d9;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
        }

        .book-detail-back:hover {
            color: #5b21b6;
            text-decoration: underline;
        }

        .book-detail-grid {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            gap: 2.25rem;
            align-items: start;
        }

        .book-detail-cover {
            width: 280px;
            max-width: 100%;
            aspect-ratio: 2 / 3;
            border: 1px solid #ddd6fe;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 12px 28px rgba(76, 29, 149, 0.16);
        }

        .book-detail-info h1 {
            margin: 0 0 0.65rem;
            color: #2e1065;
            line-height: 1.15;
        }

        .book-detail-author {
            margin: 0 0 0.85rem;
            color: #6b7280;
            font-size: 1rem;
        }

        .book-detail-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .book-detail-meta span {
            display: inline-flex;
            align-items: center;
            min-height: 2rem;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background: #ede9fe;
            color: #4c1d95;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .book-story-section {
            max-width: 70ch;
            margin-top: 1.25rem;
            padding: 1.35rem;
            border: 1px solid #ddd6fe;
            border-radius: 8px;
            background: #fff;
        }

        .book-story-section h2 {
            margin: 0 0 0.75rem;
            color: #6d28d9;
            font-size: 1.35rem;
        }

        .book-story-section p {
            margin: 0 0 1rem;
            color: #374151;
            font-size: 1rem;
            line-height: 1.8;
        }

        .book-story-section p:last-child {
            margin-bottom: 0;
        }

        .book-story-toggle {
            width: auto;
            margin: 0.75rem 0 0;
            padding: 0.5rem 0.8rem;
            border: 1px solid #6d28d9;
            border-radius: 5px;
            background: #fff;
            color: #6d28d9;
        }

        .book-story-toggle:hover {
            background: #6d28d9;
            color: #fff;
        }

        .book-full-story.collapsed {
            max-height: 13.5rem;
            overflow: hidden;
            mask-image: linear-gradient(to bottom, black 68%, transparent 100%);
        }

        .source-link {
            display: inline-flex;
            width: auto;
            margin-top: 1rem;
            padding: 0.65rem 0.9rem;
            border-radius: 5px;
            background: #6d28d9;
            color: #fff;
            font-weight: 700;
            text-decoration: none;
        }

        .source-link:hover {
            background: #5b21b6;
            color: #fff;
        }

        .story-coming-soon {
            color: #6b7280;
        }

        .book-rating-panel {
            max-width: 70ch;
            margin: 0 0 1.25rem;
            padding: 1rem;
            border: 1px solid #ddd6fe;
            border-radius: 8px;
            background: #fff;
        }

        .book-rating-panel .star-rating {
            margin-bottom: 0.65rem;
        }

        .interactive-stars {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .interactive-stars button {
            width: 38px;
            height: 38px;
            margin: 0;
            padding: 0;
            border: 0;
            background: transparent;
            color: #d1d5db;
            font-size: 1.55rem;
            line-height: 1;
        }

        .interactive-stars button.active {
            color: #f5a623;
        }

        .book-rating-copy {
            margin: 0.55rem 0 0;
            color: #6b7280;
            font-size: 0.86rem;
        }

        .book-rating-panel form {
            margin: 0;
        }

        .book-detail-actions {
            display: flex;
            gap: 0.65rem;
            margin-top: 1.25rem;
        }

        .book-detail-actions a,
        .book-detail-actions button {
            width: auto;
            margin: 0;
            padding: 0.55rem 0.85rem;
            border: 1px solid #6d28d9;
            border-radius: 5px;
            background: #fff;
            color: #6d28d9;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .book-detail-actions a:hover,
        .book-detail-actions button:hover {
            background: #6d28d9;
            color: #fff;
        }

        .book-detail-actions form {
            margin: 0;
        }

        @media (max-width: 700px) {
            .book-detail-grid {
                grid-template-columns: 1fr;
            }

            .book-detail-cover {
                width: min(280px, 100%);
                margin: 0 auto;
            }

            .book-detail-info h1 {
                font-size: 1.65rem;
            }
        }
    </style>

    <article class="book-detail">
        <a class="book-detail-back" href="{{ route('books.index') }}">&larr; Back to books</a>

        <div class="book-detail-grid">
            @if ($book->cover)
                <img class="book-detail-cover" src="{{ asset('storage/' . $book->cover) }}" alt="Cover of {{ $book->title }}" loading="lazy">
            @endif

            <div class="book-detail-info">
                <h1>{{ $book->title }}</h1>
                <p class="book-detail-author">by {{ $book->author }}</p>

                <div class="book-detail-meta">
                    @if ($book->year)
                        <span>{{ $book->year }}</span>
                    @endif
                    @if ($book->category)
                        <span>{{ $book->category->name }}</span>
                    @endif
                </div>

                <section class="book-rating-panel">
                    <x-star-rating :rating="$book->average_rating" :count="$book->ratings_count" />

                    @auth
                        <form method="POST" action="{{ route('books.rate', $book) }}" id="book-rating-form">
                            @csrf
                            <input type="hidden" name="rating" id="book-rating-value" value="{{ $yourRating ?: '' }}">
                            <div class="interactive-stars" aria-label="Choose a rating">
                                @for ($star = 1; $star <= 5; $star++)
                                    <button type="submit" class="rating-star {{ $yourRating >= $star ? 'active' : '' }}" data-rating="{{ $star }}" aria-label="Rate {{ $star }} out of 5 stars">&#9733;</button>
                                @endfor
                            </div>
                            @if ($yourRating)
                                <p class="book-rating-copy">Your rating: {{ $yourRating }}</p>
                            @else
                                <p class="book-rating-copy">Choose a star to rate this book.</p>
                            @endif
                        </form>
                        <script>
                            const ratingButtons = document.querySelectorAll('.rating-star');
                            const ratingValue = document.getElementById('book-rating-value');

                            ratingButtons.forEach((button) => {
                                button.addEventListener('mouseenter', () => {
                                    ratingButtons.forEach((item) => item.classList.toggle('active', Number(item.dataset.rating) <= Number(button.dataset.rating)));
                                });
                                button.addEventListener('mouseleave', () => {
                                    ratingButtons.forEach((item) => item.classList.toggle('active', Number(item.dataset.rating) <= Number(ratingValue.value)));
                                });
                                button.addEventListener('click', () => {
                                    ratingValue.value = button.dataset.rating;
                                });
                            });
                        </script>
                    @else
                        <a href="{{ route('login') }}">Sign in to rate</a>
                    @endauth
                </section>

                @if ($book->introduction)
                    <section class="book-story-section">
                        <h2>Introduction</h2>
                        <p>{{ $book->introduction }}</p>
                    </section>
                @endif

                @if ($book->full_story)
                    @php($isVeryLong = mb_strlen($book->full_story) > 2600)
                    <section class="book-story-section">
                        <h2>Full Story</h2>
                        <div id="book-full-story" class="book-full-story {{ $isVeryLong ? 'collapsed' : '' }}">
                            {!! nl2br(e($book->full_story)) !!}
                        </div>
                        @if ($isVeryLong)
                            <button type="button" id="book-story-toggle" class="book-story-toggle" aria-expanded="false">
                                Read more
                            </button>
                        @endif
                    </section>
                @elseif (! $book->introduction)
                    <section class="book-story-section story-coming-soon">
                        <h2>Full Story</h2>
                        <p>Story coming soon.</p>
                    </section>
                @else
                    <section class="book-story-section story-coming-soon">
                        <h2>Full Story</h2>
                        <p>Story coming soon.</p>
                    </section>
                @endif

                @if ($book->source_url)
                    <a class="source-link" href="{{ $book->source_url }}" target="_blank" rel="noopener noreferrer">
                        Read the original text
                    </a>
                @endif

                @if ($book->chapters->isNotEmpty())
                    <section class="book-story-section">
                        <h2>Reader</h2>
                        <a id="start-reading" class="source-link" href="{{ route('books.read', ['book' => $book, 'chapter' => $book->chapters->first()->number]) }}" data-book-id="{{ $book->id }}">
                            Start Reading
                        </a>
                        <script>
                            const startReading = document.getElementById('start-reading');
                            const rememberedChapter = localStorage.getItem('reader-' + startReading.dataset.bookId);

                            if (rememberedChapter) {
                                const rememberedUrl = new URL(startReading.href);
                                const pathParts = rememberedUrl.pathname.split('/');
                                pathParts[pathParts.length - 1] = rememberedChapter;
                                rememberedUrl.pathname = pathParts.join('/');
                                startReading.href = rememberedUrl.toString();
                            }
                        </script>

                        <div style="margin-top: 1rem;">
                            @foreach ($book->chapters as $chapter)
                                <a href="{{ route('books.read', ['book' => $book, 'chapter' => $chapter->number]) }}" style="display:block; margin-bottom:.5rem;">
                                    {{ $chapter->title }}
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($book->full_story)
                    @php($isVeryLong = mb_strlen($book->full_story) > 2600)
                    @if ($isVeryLong)
                        <script>
                            const storyToggle = document.getElementById('book-story-toggle');
                            const fullStory = document.getElementById('book-full-story');

                            storyToggle?.addEventListener('click', function () {
                                const expanded = this.getAttribute('aria-expanded') === 'true';
                                fullStory.classList.toggle('collapsed', expanded);
                                this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                                this.textContent = expanded ? 'Read more' : 'Show less';
                            });
                        </script>
                    @endif
                @endif

                @auth
                    <div class="book-detail-actions">
                        <a href="{{ route('books.edit', $book) }}">Edit book</a>
                        @if (auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('books.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this book?')">Delete</button>
                            </form>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </article>
@endsection
