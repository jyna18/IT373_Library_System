<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Models\Category;

class BookController extends Controller
{
    public const CATEGORIES = [
        'Horror',
        'Romance',
        'Fiction',
        'Adventure',
        'Fantasy',
        "Children's Reading",
        'Action',
    ];

    public function index(Request $request)
    {
        $books = Book::with('category')
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->where('featured', true)
            ->where('is_public_domain', true)
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            })
            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', function ($categoryQuery) use ($category) {
                    $categoryQuery->where('name', $category);
                });
            })
            ->when($request->sort === 'rating', function ($query) {
                $query->orderByDesc('ratings_avg_rating')
                    ->orderByDesc('ratings_count')
                    ->orderBy('title');
            }, function ($query) {
                $query->orderBy('title');
            })
            ->paginate(15)
            ->withQueryString();

        return view('books.index', compact('books'));
    }


    public function create()
    {
        $categories = Category::whereIn('name', self::CATEGORIES)->orderBy('name')->get();
        return view('books.create', compact('categories'));
    }


    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        // Book::create($request->validated());
        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'chapters']);
        $book->loadAvg('ratings', 'rating')->loadCount('ratings');

        $yourRating = auth()->check()
            ? $book->ratings()->where('user_id', auth()->id())->value('rating')
            : null;

        return view('books.show', compact('book', 'yourRating'));
    }

    public function rate(Request $request, Book $book)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $book->ratings()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['rating' => $validated['rating']],
        );

        return back()->with('success', 'Your rating was saved.');
    }

    public function read(Request $request, Book $book, int $chapter)
    {
        $chapterRecord = $book->chapters()
            ->where('number', $chapter)
            ->firstOrFail();

        $chapterCount = $book->chapters()->count();
        $previousChapter = $chapter > 1 ? $chapter - 1 : null;
        $nextChapter = $chapter < $chapterCount ? $chapter + 1 : null;

        return view('books.read', compact(
            'book',
            'chapterRecord',
            'chapterCount',
            'previousChapter',
            'nextChapter',
        ));
    }

    public function edit(Book $book)
    {
        $categories = Category::whereIn('name', self::CATEGORIES)->orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }


    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $oldCover = $book->cover;
            $data['cover'] = $request->file('cover')->store('covers', 'public');

            if ($oldCover && Storage::disk('public')->exists($oldCover)) {
                Storage::disk('public')->delete($oldCover);
            }
        } else {
            unset($data['cover']);
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }


    public function destroy(Book $book)
    {
        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();
        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
