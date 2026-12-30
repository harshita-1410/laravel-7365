@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
<h1>Add New Course</h1>

<form method="POST" action="{{ route('courses.store') }}" class="card" data-course-form="new" novalidate>
    @csrf
    @include('courses._form', ['course' => null])

    <div class="form-actions">
        <button type="submit" class="btn primary">Save Course</button>
        <a class="btn" href="{{ route('courses.index') }}">Cancel</a>
    </div>
</form>
@endsection
