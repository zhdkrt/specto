<span>{{ $title->hasRating() ? number_format((float) $title->ratings_avg_score, 1, ',', '') : '–' }}</span>
