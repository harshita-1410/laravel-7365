@extends('layouts.app')

@section('title', 'Confirm Delete')

@section('content')
<div class="card confirm">
    <h1>Delete this course?</h1>
    <p>You are about to delete <strong>{{ $course->title }}</strong> by {{ $course->instructor }}.</p>

    <form method="POST" action="{{ route('courses.destroy', $course) }}" class="form-actions">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn danger">Yes, Delete</button>
        <a class="btn" href="{{ route('courses.index') }}">Cancel</a>
    </form>
</div>
@endsection
