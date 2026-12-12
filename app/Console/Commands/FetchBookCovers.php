<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FetchBookCovers extends Command
{
    protected $signature = 'books:fetch-covers {--force : Replace existing placeholder covers and retry real covers}';

    protected $description = 'Download Open Library covers for books and create purple placeholders when unavailable';

    public function handle(): int
    {
        Storage::disk('public')->makeDirectory('covers');

        $query = Book::query();

        if (! $this->option('force')) {
            $query->where(function ($query) {
                $query->whereNull('cover')->orWhere('cover', '');
            });
        }

        $books = $query->orderBy('title')->get();

        $this->info("Checking {$books->count()} book(s) without covers.");

        foreach ($books as $book) {
            try {
                $coverPath = $this->downloadOpenLibraryCover($book);

                if (! $coverPath) {
                    $coverPath = $this->createPlaceholder($book);
                    $this->warn("No Open Library cover found. Created placeholder: {$book->title}");
                    Log::warning('Book cover fallback used', ['title' => $book->title, 'author' => $book->author]);
                } else {
                    $this->info("Downloaded cover: {$book->title}");
                }

                $oldCover = $book->cover;

                if ($oldCover && $oldCover !== $coverPath && Storage::disk('public')->exists($oldCover)) {
                    Storage::disk('public')->delete($oldCover);
                }

                $book->update(['cover' => $coverPath]);
            } catch (\Throwable $exception) {
                $coverPath = $this->createPlaceholder($book);

                if ($coverPath) {
                    $oldCover = $book->cover;

                    if ($oldCover && $oldCover !== $coverPath && Storage::disk('public')->exists($oldCover)) {
                        Storage::disk('public')->delete($oldCover);
                    }

                    $book->update(['cover' => $coverPath]);
                }

                Log::error('Failed to fetch book cover', [
                    'title' => $book->title,
                    'author' => $book->author,
                    'error' => $exception->getMessage(),
                ]);
                $this->error("Cover failed; fallback saved: {$book->title}");
            }
        }

        $this->info('Cover processing completed.');

        return self::SUCCESS;
    }

    private function downloadOpenLibraryCover(Book $book): ?string
    {
        $isbnByTitle = [
            'To Kill a Mockingbird' => '9780061120084',
            '1984' => '9780451524935',
            'Animal Farm' => '9780451526342',
            'Pride and Prejudice' => '9780141439518',
            'The Great Gatsby' => '9780743273565',
            'The Catcher in the Rye' => '9780316769488',
            'The Hobbit' => '9780547928227',
            'Noli Me Tangere' => '9789711020675',
            'El Filibusterismo' => '9789711020897',
            "Harry Potter and the Sorcerer's Stone" => '9780590353427',
            'The Alchemist' => '9780061122415',
            'Brave New World' => '9780060850524',
            'Fahrenheit 451' => '9781451673319',
            'The Little Prince' => '9780156013987',
            'Clean Code' => '9780132350884',
        ];

        $knownIsbn = $isbnByTitle[$book->title] ?? null;

        if ($knownIsbn) {
            $knownCover = $this->downloadCoverUrl(
                $book,
                'https://covers.openlibrary.org/b/isbn/' . $knownIsbn . '-L.jpg'
            );

            if ($knownCover) {
                return $knownCover;
            }
        }

        $response = Http::timeout(12)
            ->withOptions(['verify' => false])
            ->retry(2, 500)
            ->get('https://openlibrary.org/search.json', [
                'title' => $book->title,
                'author' => $book->author,
                'limit' => 5,
            ]);

        if (! $response->successful()) {
            return null;
        }

        $documents = $response->json('docs', []);

        foreach ($documents as $document) {
            $urls = [];

            if (! empty($document['cover_i'])) {
                $urls[] = 'https://covers.openlibrary.org/b/id/' . $document['cover_i'] . '-L.jpg';
            }

            foreach (($document['isbn'] ?? []) as $isbn) {
                $urls[] = 'https://covers.openlibrary.org/b/isbn/' . $isbn . '-L.jpg';
            }

            foreach (array_unique($urls) as $url) {
                $path = $this->downloadCoverUrl($book, $url);

                if ($path) {
                    return $path;
                }
            }
        }

        return null;
    }

    private function downloadCoverUrl(Book $book, string $url): ?string
    {
        try {
            $coverResponse = Http::timeout(12)
                ->withOptions(['verify' => false])
                ->retry(1, 500)
                ->get($url);

            if (! $coverResponse->successful()) {
                return null;
            }

            $contentType = (string) $coverResponse->header('Content-Type');
            $body = $coverResponse->body();

            if (! str_starts_with(strtolower($contentType), 'image/') || strlen($body) < 1000) {
                return null;
            }

            $extension = str_contains(strtolower($contentType), 'png') ? 'png' : 'jpg';
            $filename = Str::slug($book->author . '-' . $book->title) . '.' . $extension;
            $path = 'covers/' . $filename;

            Storage::disk('public')->put($path, $body);

            return $path;
        } catch (\Throwable) {
            return null;
        }
    }

    private function createPlaceholder(Book $book): ?string
    {
        $title = $this->escapeSvgText($book->title);
        $author = $this->escapeSvgText($book->author);

        $titleLines = $this->wrapText($book->title, 24, 5);
        $titleSvg = '';
        $startY = 370 - (count($titleLines) - 1) * 26;

        foreach ($titleLines as $index => $line) {
            $titleSvg .= '<text x="300" y="' . ($startY + ($index * 52)) . '" text-anchor="middle" font-size="38" font-weight="700" fill="#FFFFFF">'
                . $this->escapeSvgText($line)
                . '</text>';
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="900" viewBox="0 0 600 900">'
            . '<defs><linearGradient id="purple" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#ede9fe"/><stop offset="0.45" stop-color="#c4b5fd"/><stop offset="1" stop-color="#6d28d9"/></linearGradient></defs>'
            . '<rect width="600" height="900" rx="24" fill="url(#purple)"/>'
            . '<circle cx="300" cy="250" r="92" fill="#4c1d95" fill-opacity="0.24" stroke="#FFFFFF" stroke-width="5"/>'
            . '<text x="300" y="270" text-anchor="middle" font-size="56" font-weight="700" fill="#FFFFFF">'
            . $this->escapeSvgText($this->initials($book->title))
            . '</text>'
            . $titleSvg
            . '<text x="300" y="610" text-anchor="middle" font-size="25" fill="#ede9fe">by ' . $author . '</text>'
            . '</svg>';

        $filename = Str::slug($book->author . '-' . $book->title) . '-placeholder.svg';
        $path = 'covers/' . $filename;

        if (! Storage::disk('public')->put($path, $svg)) {
            return null;
        }

        return $path;
    }

    private function initials(string $title): string
    {
        $words = array_values(array_filter(preg_split('/\s+/', trim($title)) ?: []));

        return mb_strtoupper(
            mb_substr($words[0] ?? 'B', 0, 1)
            . mb_substr($words[1] ?? '', 0, 1)
        );
    }

    private function wrapText(string $text, int $maxLength, int $maxLines): array
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $candidate = trim($line . ' ' . $word);

            if (mb_strlen($candidate) <= $maxLength) {
                $line = $candidate;
            } else {
                if ($line !== '') {
                    $lines[] = $line;
                }

                $line = $word;

                if (count($lines) >= $maxLines) {
                    break;
                }
            }
        }

        if ($line !== '' && count($lines) < $maxLines) {
            $lines[] = $line;
        }

        if (count($lines) === 0) {
            $lines[] = $text;
        }

        return array_slice($lines, 0, $maxLines);
    }

    private function escapeSvgText(?string $text): string
    {
        return htmlspecialchars($text ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
