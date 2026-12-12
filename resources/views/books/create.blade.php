@extends('layouts.app')
@section('content')
    <h1>Add a Book</h1>
    <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
        @csrf
        <label>Cover photo</label>
        <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-cover-preview="new-cover-preview">
        @error('cover')
            <span>{{ $message }}</span>
        @enderror
        <img id="new-cover-preview" alt="New cover preview" style="display:none; width:240px; aspect-ratio:2/3; object-fit:cover; border-radius:8px; margin-top:0.75rem;">

        <script>
            document.querySelector('[data-cover-preview="new-cover-preview"]')?.addEventListener('change', function (event) {
                const preview = document.getElementById('new-cover-preview');
                const file = event.target.files[0];

                if (!file) {
                    preview.removeAttribute('src');
                    preview.style.display = 'none';
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            });
        </script>

        <label>Title
            <input type="text" name="title" value="{{ old('title') }}" @error('title') aria-invalid="true" @enderror>
        </label>
        @error('title')
            <small>{{ $message }}</small>
        @enderror
        <label>Author
            <input type="text" name="author" value="{{ old('author') }}" @error('author') aria-invalid="true" @enderror>
        </label>
        @error('author')
            <small>{{ $message }}</small>
        @enderror

        <label>Synopsis
            <textarea name="synopsis" @error('synopsis') aria-invalid="true" @enderror>{{ old('synopsis') }}</textarea>
        </label>
        @error('synopsis')
            <small>{{ $message }}</small>
        @enderror

        <label>Introduction
            <textarea name="introduction" maxlength="1000" @error('introduction') aria-invalid="true" @enderror>{{ old('introduction') }}</textarea>
        </label>
        @error('introduction')
            <small>{{ $message }}</small>
        @enderror

        <label>Full Story
            <textarea name="full_story" minlength="200" @error('full_story') aria-invalid="true" @enderror>{{ old('full_story') }}</textarea>
        </label>
        @error('full_story')
            <small>{{ $message }}</small>
        @enderror

        <label>Source URL
            <input type="url" name="source_url" value="{{ old('source_url') }}" placeholder="https://www.gutenberg.org/ebooks/...">
        </label>
        @error('source_url')
            <small>{{ $message }}</small>
        @enderror

        <label>Year
            <input type="text" name="year" value="{{ old('year') }}" @error('year') aria-invalid="true" @enderror>
        </label>
        @error('year')
            <small>{{ $message }}</small>
        @enderror
        <label>Category
            <select name="category_id">
                <option value="">-- Choose a category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', isset($book) ? $book->category_id : null) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        @error('category_id')
            <small>{{ $message }}</small>
        @enderror

        <button type="submit">Save</button>
    </form>
@endsection
