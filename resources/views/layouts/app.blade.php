@php
    $categoryTabs = [
        'All Books',
        'Horror',
        'Romance',
        'Fiction',
        'Adventure',
        'Fantasy',
        "Children's Reading",
        'Action',
    ];
@endphp
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <style>
        :root {
            --library-primary: #6d28d9;
            --library-primary-hover: #5b21b6;
            --library-light: #ede9fe;
            --library-border: #ddd6fe;
            --library-page: #faf5ff;
            --library-heading: #2e1065;
        }

        body {
            background: var(--library-page);
        }

        .library-header-inner,
        .library-category-inner {
            width: min(1180px, calc(100% - 2rem));
            margin: 0 auto;
        }

        .library-account-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .library-account-actions form {
            margin: 0;
        }

        .library-account-actions button {
            width: auto;
            min-height: 34px;
            margin: 0;
            padding: 0.25rem 0.65rem;
            border: 1px solid var(--library-primary);
            border-radius: 4px;
            background: #fff;
            color: var(--library-primary);
            font-size: 0.78rem;
        }

        .library-account-actions button:hover {
            background: var(--library-primary);
            color: #fff;
        }

        .library-header {
            background: #fff;
            border-bottom: 1px solid var(--library-border);
        }

        .library-header-inner {
            min-height: 82px;
            display: grid;
            grid-template-columns: 220px minmax(220px, 1fr) auto;
            align-items: center;
            gap: 1.25rem;
        }

        .library-brand {
            color: var(--library-heading);
            font-size: 1.25rem;
            font-weight: 800;
            text-decoration: none;
        }

        .library-search {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            margin: 0;
        }

        .library-search input {
            min-width: 0;
            height: 42px;
            margin: 0;
            border-right: 0;
            border-radius: 6px 0 0 6px;
        }

        .library-search input:focus {
            border-color: var(--library-primary);
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.14);
        }

        .library-search button {
            width: 46px;
            height: 42px;
            margin: 0;
            padding: 0;
            border-radius: 0 6px 6px 0;
            background: var(--library-primary);
            border-color: var(--library-primary);
        }

        .library-header-actions {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: #4b5563;
            font-size: 0.9rem;
        }

        .library-header-actions a {
            color: var(--library-heading);
            text-decoration: none;
        }

        .library-category-nav {
            background: #fff;
            border-bottom: 1px solid var(--library-border);
        }

        .library-category-inner {
            min-height: 52px;
            display: flex;
            align-items: center;
            gap: 1.35rem;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .library-category-inner a {
            flex: 0 0 auto;
            color: #3f3f46;
            font-size: 0.86rem;
            font-weight: 650;
            text-decoration: none;
        }

        .library-category-inner a:hover,
        .library-category-inner a.active {
            color: var(--library-primary);
        }

        .library-category-sort {
            flex: 0 0 auto;
            width: auto;
            min-height: 36px;
            margin: 0 0 0 auto;
            padding: 0.35rem 2rem 0.35rem 0.6rem;
            border: 1px solid var(--library-border);
            border-radius: 5px;
            color: var(--library-heading);
            background: #fff;
        }

        .library-promo {
            min-height: 74px;
            display: grid;
            place-items: center;
            margin: 0;
            background:
                radial-gradient(circle at 10% 20%, rgba(255,255,255,.35) 0 2px, transparent 3px),
                linear-gradient(135deg, #ede9fe 0%, #c4b5fd 45%, #7c3aed 100%);
            background-size: 26px 26px, auto;
            color: #fff;
            text-align: center;
        }

        .library-promo-inner {
            width: min(1180px, calc(100% - 2rem));
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
        }

        .library-promo strong {
            color: #fff;
            font-family: Georgia, serif;
            font-size: 1.35rem;
        }

        .library-promo a {
            flex: 0 0 auto;
            padding: 0.55rem 0.9rem;
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 4px;
            color: #fff;
            background: rgba(46, 16, 101, 0.38);
            text-decoration: none;
        }

        main.container {
            max-width: 1180px;
        }

        @media (max-width: 768px) {
            .library-header-inner {
                grid-template-columns: 1fr;
                gap: 0.6rem;
                padding-top: 0.8rem;
                padding-bottom: 0.8rem;
            }

            .library-brand {
                text-align: center;
            }

            .library-header-actions {
                justify-content: center;
            }

            .library-promo-inner {
                flex-direction: column;
                gap: 0.5rem;
                padding: 0.75rem 0;
            }

            .library-promo strong {
                font-size: 1.05rem;
            }
        }
    </style>
</head>

<body>
    <header class="library-header">
        <div class="library-header-inner">
            <a class="library-brand" href="{{ route('books.index') }}">Library System</a>

            <form class="library-search" method="GET" action="{{ route('books.index') }}">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if (request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or author" aria-label="Search title or author">
                <button type="submit" aria-label="Search">&#8981;</button>
            </form>

            <div class="library-header-actions">
                <a href="{{ route('books.index') }}">Featured</a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <span>Admin: {{ auth()->user()->name }}</span>
                    @else
                        <span>Signed in as {{ auth()->user()->name }}</span>
                    @endif
                    <a href="{{ route('books.create') }}">Add Book</a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button type="submit">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <nav class="library-category-nav" aria-label="Book categories">
        <div class="library-category-inner">
            @foreach ($categoryTabs as $category)
                @php
                    $categoryCount = $category === 'All Books'
                        ? \App\Models\Book::where('featured', true)->count()
                        : \App\Models\Book::where('featured', true)->whereHas('category', fn ($query) => $query->where('name', $category))->count();
                @endphp
                @if ($category === 'All Books')
                    <a class="{{ ! request('category') ? 'active' : '' }}" href="{{ route('books.index', array_filter(['search' => request('search'), 'sort' => request('sort')])) }}">All Books ({{ $categoryCount }})</a>
                @else
                    <a class="{{ request('category') === $category ? 'active' : '' }}" href="{{ route('books.index', array_filter(['category' => $category, 'search' => request('search'), 'sort' => request('sort')])) }}">
                        {{ $category }} ({{ $categoryCount }})
                    </a>
                @endif
            @endforeach
            <select class="library-category-sort" id="rating-sort" aria-label="Sort books">
                <option value="" @selected(! request('sort'))>Sort by: Default</option>
                <option value="rating" @selected(request('sort') === 'rating')>Sort by: Highest rated</option>
            </select>
        </div>
        <script>
            document.getElementById('rating-sort')?.addEventListener('change', function () {
                const url = new URL(window.location.href);
                if (this.value) {
                    url.searchParams.set('sort', this.value);
                } else {
                    url.searchParams.delete('sort');
                }
                window.location.href = url.toString();
            });
        </script>
    </nav>

    <section class="library-promo">
        <div class="library-promo-inner">
            <strong>Discover a featured book and continue the story</strong>
            <a href="{{ route('books.index') }}">Browse Books</a>
        </div>
    </section>

    <main class="container">
        @if (session('success'))
            <article role="alert" class="alert-success">{{ session('success') }}</article>
        @endif
        @yield('content')
    </main>

</body>

</html>
