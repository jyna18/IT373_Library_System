@props(['rating' => 0, 'count' => 0])

@php
    $rating = max(0, min(5, round((float) $rating * 2) / 2));
    $ratingLabel = number_format($rating, 1);
@endphp

<div class="star-rating" aria-label="{{ $count > 0 ? 'Rated ' . $ratingLabel . ' out of 5 stars' : 'No ratings yet' }}">
    <span class="star-rating-stars" aria-hidden="true">
        @for ($star = 1; $star <= 5; $star++)
            @php
                $fill = $rating >= $star ? 100 : ($rating >= $star - 0.5 ? 50 : 0);
                $gradientId = 'star-' . $star . '-' . crc32((string) $rating);
            @endphp
            <svg class="star-rating-svg" viewBox="0 0 24 24" width="18" height="18" role="img">
                <defs>
                    @if ($fill === 50)
                        <linearGradient id="{{ $gradientId }}">
                            <stop offset="50%" stop-color="#f5a623"/>
                            <stop offset="50%" stop-color="#d1d5db"/>
                        </linearGradient>
                    @endif
                </defs>
                <path d="M12 2.2l2.93 5.94 6.56.95-4.75 4.63 1.12 6.53L12 17.17l-5.86 3.08 1.12-6.53-4.75-4.63 6.56-.95L12 2.2z" fill="{{ $fill === 100 ? '#f5a623' : ($fill === 50 ? 'url(#' . $gradientId . ')' : '#d1d5db') }}"/>
            </svg>
        @endfor
    </span>
    @if ($count > 0)
        <span class="star-rating-text">{{ $ratingLabel }} ({{ $count }})</span>
    @else
        <span class="star-rating-text">No ratings yet</span>
    @endif
</div>
