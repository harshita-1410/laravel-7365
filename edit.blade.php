@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<h1>Edit Course</h1>

<form method="POST" action="{{ route('courses.update', $course) }}" class="card" data-course-form="edit" novalidate>
    @csrf
    @method('PUT')
    @include('courses._form')

    <div class="form-actions">
        <button type="submit" class="btn primary">Update Course</button>
        <a class="btn" href="{{ route('courses.index') }}">Cancel</a>
    </div>
</form>
@endsection
