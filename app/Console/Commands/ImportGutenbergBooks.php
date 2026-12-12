<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImportGutenbergBooks extends Command
{
    protected $signature = 'books:import-gutenberg';

    protected $description = 'Download featured public-domain books from Project Gutenberg and import chapters';

    public function handle(): int
    {
        $books = Book::query()
            ->where('featured', true)
            ->where('is_public_domain', true)
            ->whereNotNull('gutenberg_id')
            ->orderBy('title')
            ->get();

        $this->info("Importing chapters for {$books->count()} featured public-domain book(s).");

        foreach ($books as $book) {
            try {
                $url = "https://www.gutenberg.org/cache/epub/{$book->gutenberg_id}/pg{$book->gutenberg_id}.txt";

                $response = Http::timeout(30)
                    ->withOptions(['verify' => false])
                    ->retry(3, 1000)
                    ->get($url);

                if (! $response->successful()) {
                    throw new \RuntimeException("HTTP {$response->status()} for {$url}");
                }

                $text = $this->stripGutenbergMarkers($response->body());

                if (trim($text) === '') {
                    throw new \RuntimeException('Downloaded text was empty after stripping Gutenberg markers');
                }

                $chapters = $this->splitIntoChapters($text);

                \DB::transaction(function () use ($book, $chapters) {
                    $book->chapters()->delete();

                    foreach ($chapters as $index => $chapter) {
                        $book->chapters()->create([
                            'number' => $index + 1,
                            'title' => $chapter['title'],
                            'content' => $chapter['content'],
                        ]);
                    }
                });

                $this->info("Imported {$book->title}: " . count($chapters) . ' chapter(s)');
            } catch (\Throwable $exception) {
                Log::error('Gutenberg import failed', [
                    'book_id' => $book->id,
                    'title' => $book->title,
                    'gutenberg_id' => $book->gutenberg_id,
                    'error' => $exception->getMessage(),
                ]);

                $this->error("Failed {$book->title}: {$exception->getMessage()}");
            }
        }

        $this->info('Gutenberg import completed.');

        return self::SUCCESS;
    }

    private function stripGutenbergMarkers(string $text): string
    {
        $text = str_replace("\r\n", "\n", $text);

        if (preg_match('/\*{3}\s*START OF (?:THIS|THE) PROJECT GUTENBERG EBOOK.*?\*{3}\s*/is', $text, $startMatch, PREG_OFFSET_CAPTURE)) {
            $text = substr($text, $startMatch[0][1] + strlen($startMatch[0][0]));
        } elseif (preg_match('/\*{3}\s*START OF.*?\*{3}/is', $text, $startMatch, PREG_OFFSET_CAPTURE)) {
            $text = substr($text, $startMatch[0][1] + strlen($startMatch[0][0]));
        }

        if (preg_match('/\*{3}\s*END OF (?:THIS|THE) PROJECT GUTENBERG EBOOK.*?\*{3}/is', $text, $endMatch, PREG_OFFSET_CAPTURE)) {
            $text = substr($text, 0, $endMatch[0][1]);
        } elseif (preg_match('/\*{3}\s*END OF.*?\*{3}/is', $text, $endMatch, PREG_OFFSET_CAPTURE)) {
            $text = substr($text, 0, $endMatch[0][1]);
        }

        return trim($text);
    }

    private function splitIntoChapters(string $text): array
    {
        $headingPattern = '/^(?:(?:CHAPTER|Chapter|CHAP\.?)\s+(?:[IVXLCDM]+(?:[.:].*)?|\d+(?:[.:].*)?)|(?:Volume|VOLUME|Part|PART)\s+(?:[IVXLCDM]+|\d+|[A-Za-z]+)(?:[.:].*)?)\s*$/m';

        preg_match_all($headingPattern, $text, $matches, PREG_OFFSET_CAPTURE);

        if (count($matches[0]) < 2) {
            return $this->splitByWordCount($text);
        }

        $chapters = [];

        foreach ($matches[0] as $index => $match) {
            $heading = trim(preg_replace('/\s+/', ' ', $match[0]));
            $start = $match[1];
            $end = $matches[0][$index + 1][1] ?? strlen($text);
            $section = trim(substr($text, $start, $end - $start));

            $section = preg_replace('/^.*$/m', '$0', $section, 1);
            $content = preg_replace('/^\s*' . preg_quote($heading, '/') . '\s*(?:\n|\r)/m', '', $section, 1);
            $content = $this->contentToParagraphs($content);

            if (trim($content) !== '') {
                $chapters[] = [
                    'title' => $heading,
                    'content' => $content,
                ];
            }
        }

        return $chapters ?: $this->splitByWordCount($text);
    }

    private function splitByWordCount(string $text): array
    {
        $words = preg_split('/\s+/', trim($text));
        $chapters = [];

        foreach (array_chunk($words, 3000) as $index => $chunk) {
            $section = implode(' ', $chunk);
            $chapters[] = [
                'title' => 'Section ' . ($index + 1),
                'content' => $this->contentToParagraphs($section),
            ];
        }

        return $chapters;
    }

    private function contentToParagraphs(string $text): string
    {
        $text = str_replace("\r\n", "\n", $text);
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        $paragraphs = [];

        foreach (preg_split('/\n\s*\n/', trim($text)) as $paragraph) {
            $paragraph = trim(preg_replace('/\s*\n\s*/', ' ', $paragraph));

            if ($paragraph !== '') {
                $paragraphs[] = $paragraph;
            }
        }

        return implode("\n\n", $paragraphs);
    }
}
