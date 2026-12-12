@extends('layouts.app')
@section('title', $chapterRecord->title . ' - ' . $book->title)
@section('content')
    <style>
        .reader-shell {
            --reader-bg: #faf5ff;
            --reader-panel: #fff;
            --reader-text: #2e1065;
            --reader-accent: #6d28d9;
            min-height: 70vh;
            margin: -1rem calc(50% - 50vw) 0;
            padding: 1.25rem max(1rem, calc((100vw - 980px) / 2));
            background: var(--reader-bg);
        }

        .reader-shell[data-theme="sepia"] {
            --reader-bg: #f5eddd;
            --reader-panel: #fffaf0;
            --reader-text: #3f3222;
        }

        .reader-shell[data-theme="dark"] {
            --reader-bg: #17121f;
            --reader-panel: #211828;
            --reader-text: #f5efff;
        }

        .reader-progress {
            position: sticky;
            top: 0;
            z-index: 20;
            width: 100%;
            height: 4px;
            background: #ddd6fe;
        }

        .reader-progress-bar {
            width: 0;
            height: 100%;
            background: var(--reader-accent);
        }

        .reader-toolbar {
            max-width: 980px;
            margin: 0 auto 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .reader-toolbar a {
            color: var(--reader-accent);
            font-weight: 700;
            text-decoration: none;
        }

        .reader-controls {
            display: flex;
            gap: 0.45rem;
        }

        .reader-controls button,
        .reader-controls select {
            width: auto;
            min-height: 36px;
            margin: 0;
            padding: 0.35rem 0.55rem;
            border: 1px solid #ddd6fe;
            border-radius: 5px;
            background: var(--reader-panel);
            color: var(--reader-accent);
        }

        .reader-content {
            max-width: 70ch;
            margin: 0 auto;
            padding: 2.25rem;
            border: 1px solid #ddd6fe;
            border-radius: 8px;
            background: var(--reader-panel);
            color: var(--reader-text);
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 18px;
            line-height: 1.9;
        }

        .reader-content h1 {
            margin: 0 0 1.5rem;
            color: var(--reader-accent);
            font-size: 1.65rem;
            text-align: center;
        }

        .reader-content p {
            margin: 0 0 1.25rem;
        }

        .reader-position {
            margin: 0 0 1.25rem;
            color: var(--reader-accent);
            font-family: Arial, sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            text-align: center;
        }

        .reader-navigation {
            max-width: 70ch;
            margin: 1.25rem auto 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .reader-navigation a {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--reader-accent);
            border-radius: 5px;
            color: var(--reader-accent);
            font-weight: 700;
            text-decoration: none;
        }

        .reader-navigation a:hover {
            background: var(--reader-accent);
            color: #fff;
        }

        .reader-footer {
            max-width: 70ch;
            margin: 1.5rem auto 0;
            color: #6b7280;
            font-size: 0.82rem;
            text-align: center;
        }

        @media (max-width: 700px) {
            .reader-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .reader-content {
                padding: 1.25rem;
            }

            .reader-navigation {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div id="reader-shell" class="reader-shell" data-theme="light">
        <div class="reader-progress" aria-hidden="true">
            <div id="reader-progress-bar" class="reader-progress-bar"></div>
        </div>

        <div class="reader-toolbar">
            <a href="{{ route('books.show', $book) }}">&larr; Back to book</a>

            <div class="reader-controls" aria-label="Reader controls">
                <button type="button" id="font-small" aria-label="Decrease font size">A-</button>
                <button type="button" id="font-large" aria-label="Increase font size">A+</button>
                <select id="reader-theme" aria-label="Reading theme">
                    <option value="light">Light</option>
                    <option value="sepia">Sepia</option>
                    <option value="dark">Dark</option>
                </select>
            </div>
        </div>

        <article class="reader-content" id="reader-content">
            <p class="reader-position">Chapter {{ $chapterRecord->number }} of {{ $chapterCount }}</p>
            <h1>{{ $chapterRecord->title }}</h1>
            {!! nl2br(e($chapterRecord->content)) !!}
        </article>

        <nav class="reader-navigation" aria-label="Chapter navigation">
            @if ($previousChapter)
                <a id="previous-chapter" href="{{ route('books.read', ['book' => $book, 'chapter' => $previousChapter]) }}">&larr; Previous</a>
            @else
                <span></span>
            @endif

            @if ($nextChapter)
                <a id="next-chapter" href="{{ route('books.read', ['book' => $book, 'chapter' => $nextChapter]) }}">Next &rarr;</a>
            @endif
        </nav>

        <footer class="reader-footer">
            Text provided by Project Gutenberg. Public domain in the United States.
        </footer>
    </div>

    <script>
        (() => {
            const shell = document.getElementById('reader-shell');
            const content = document.getElementById('reader-content');
            const theme = document.getElementById('reader-theme');
            const progress = document.getElementById('reader-progress-bar');
            const storageKey = 'reader-{{ $book->id }}';

            let fontSize = Number(localStorage.getItem('reader-font-size')) || 18;
            content.style.fontSize = fontSize + 'px';

            document.getElementById('font-small')?.addEventListener('click', () => {
                fontSize = Math.max(14, fontSize - 2);
                content.style.fontSize = fontSize + 'px';
                localStorage.setItem('reader-font-size', fontSize);
            });

            document.getElementById('font-large')?.addEventListener('click', () => {
                fontSize = Math.min(28, fontSize + 2);
                content.style.fontSize = fontSize + 'px';
                localStorage.setItem('reader-font-size', fontSize);
            });

            const savedTheme = localStorage.getItem('reader-theme') || 'light';
            shell.dataset.theme = savedTheme;
            theme.value = savedTheme;

            theme?.addEventListener('change', (event) => {
                shell.dataset.theme = event.target.value;
                localStorage.setItem('reader-theme', event.target.value);
            });

            localStorage.setItem(storageKey, '{{ $chapterRecord->number }}');

            const updateProgress = () => {
                const pageHeight = document.documentElement.scrollHeight - window.innerHeight;
                const amount = pageHeight > 0 ? Math.min(100, (window.scrollY / pageHeight) * 100) : 100;
                progress.style.width = amount + '%';
            };

            window.addEventListener('scroll', updateProgress, { passive: true });
            updateProgress();

            document.addEventListener('keydown', (event) => {
                if (event.target.matches('input, textarea, select')) return;

                if (event.key === 'ArrowLeft') {
                    document.getElementById('previous-chapter')?.click();
                }

                if (event.key === 'ArrowRight') {
                    document.getElementById('next-chapter')?.click();
                }
            });
        })();
    </script>
@endsection
