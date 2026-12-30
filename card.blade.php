<article class="course">
    @php
        $key = strtolower($course->category);
        $image = file_exists(public_path("images/$key.jpg")) ? "images/$key.jpg" : "images/$key.svg";
    @endphp
    <img class="cover" src="{{ asset($image) }}" alt="{{ $course->category }} course">
    <span class="tag">{{ $course->category }}</span>
    <h3>{{ $course->title }}</h3>
    <p>{{ $course->description }}</p>
    <p class="meta">By {{ $course->instructor }}<br>{{ $course->duration_weeks }} weeks, starts {{ $course->start_date->format('d-m-Y') }}</p>
    <p class="fee">{{ $course->isFree() ? 'Free' : '₹' . number_format($course->fee, 2) }}</p>
</article>
