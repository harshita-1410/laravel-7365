@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<h1>All courses</h1>
<div class="grid">
    @forelse ($courses as $course)
        @include('courses.card')
    @empty
        <p>No published courses yet.</p>
    @endforelse
</div>
@endsection
