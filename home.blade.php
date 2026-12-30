@extends('layouts.app')

@section('title', 'Home')

@section('hero')
<section class="hero">
    <div>
        <h1>Learn a new skill, one week at a time.</h1>
        <p>Online courses in programming, design, marketing, language and business. See the instructor, duration, start date and fee before you choose.</p>
        <a class="btn accent" href="{{ route('learn') }}">Browse courses</a>
    </div>
    <img src="{{ asset(file_exists(public_path('images/hero.jpg')) ? 'images/hero.jpg' : 'images/hero.svg') }}" alt="Online learning">
</section>
@endsection

@section('content')
<h2>Choose a subject</h2>
<div class="subjects">
    @foreach ($categories as $name => $total)
        <a href="{{ route('learn') }}?category={{ $name }}">
            <img src="{{ asset('images/' . strtolower($name) . (file_exists(public_path('images/' . strtolower($name) . '.jpg')) ? '.jpg' : '.svg')) }}" alt="">
            <strong>{{ $name }}</strong>
            <span>{{ $total }} {{ Str::plural('course', $total) }}</span>
        </a>
    @endforeach
</div>

<h2>Upcoming courses</h2>
<div class="grid">
    @forelse ($courses as $course)
        @include('courses.card')
    @empty
        <p>New courses will appear here soon.</p>
    @endforelse
</div>
<p class="center"><a class="btn primary" href="{{ route('learn') }}">See all courses</a></p>

<h2>Why VidyaPath</h2>
<div class="grid">
    <div class="card"><h3>Clear details</h3><p>Every course shows its instructor, length, start date and fee.</p></div>
    <div class="card"><h3>Free and paid</h3><p>Start with a free course or pick a paid one that suits your budget.</p></div>
    <div class="card"><h3>Many subjects</h3><p>Technical, creative and communication skills in one place.</p></div>
</div>

<h2>How it works</h2>
<ol class="steps">
    <li><strong>Find a course</strong> Look through the published courses.</li>
    <li><strong>Check the details</strong> Compare duration, start date and fee.</li>
    <li><strong>Get in touch</strong> Contact us to ask about joining.</li>
</ol>

<div class="cta">
    <h2>Have a question about a course?</h2>
    <a class="btn accent" href="{{ route('contact') }}">Contact us</a>
</div>
@endsection
