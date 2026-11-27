@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="page-head">
    <h1>{{ $course->title }}</h1>
    <span class="badge {{ strtolower($course->status) }}">{{ $course->status }}</span>
</div>

<div class="card">
    <dl class="details">
        <dt>Course ID</dt><dd>{{ $course->course_id }}</dd>
        <dt>Category</dt><dd>{{ $course->category }}</dd>
        <dt>Instructor</dt><dd>{{ $course->instructor }}</dd>
        <dt>Description</dt><dd>{{ $course->description }}</dd>
        <dt>Duration</dt><dd>{{ $course->duration_weeks }} weeks</dd>
        <dt>Fee</dt><dd>{{ $course->isFree() ? 'Free' : '₹' . number_format($course->fee, 2) }}</dd>
        <dt>Start Date</dt><dd>{{ $course->start_date->format('d-m-Y') }}</dd>
    </dl>

    <div class="form-actions">
        <a class="btn primary" href="{{ route('courses.edit', $course) }}">Edit</a>
        <a class="btn danger" href="{{ route('courses.delete', $course) }}">Delete</a>
        <a class="btn" href="{{ route('courses.index') }}">Back to List</a>
    </div>
</div>
@endsection
