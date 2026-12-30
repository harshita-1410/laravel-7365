@extends('layouts.app')

@section('title', 'Course List')

@section('content')
<div class="page-head">
    <h1>Course List</h1>
    <a class="btn primary" href="{{ route('courses.create') }}">+ Add Course</a>
</div>

<form method="GET" action="{{ route('courses.index') }}" class="filters">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by title">

    <select name="category">
        <option value="">All Categories</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
        @endforeach
    </select>

    <select name="instructor">
        <option value="">All Instructors</option>
        @foreach ($instructors as $name)
            <option value="{{ $name }}" @selected(request('instructor') === $name)>{{ $name }}</option>
        @endforeach
    </select>

    <select name="status">
        <option value="">All Status</option>
        @foreach ($statuses as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
        @endforeach
    </select>

    <button class="btn primary" type="submit">Search</button>
    <a class="btn" href="{{ route('courses.index') }}">Clear</a>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th><th>Title</th><th>Category</th><th>Instructor</th>
            <th>Fee</th><th>Start Date</th><th>Status</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($courses as $course)
            <tr>
                <td>{{ $course->course_id }}</td>
                <td>{{ $course->title }}</td>
                <td>{{ $course->category }}</td>
                <td>{{ $course->instructor }}</td>
                <td>{{ $course->isFree() ? 'Free' : '₹' . number_format($course->fee, 2) }}</td>
                <td>{{ $course->start_date->format('d-m-Y') }}</td>
                <td><span class="badge {{ strtolower($course->status) }}">{{ $course->status }}</span></td>
                <td class="actions">
                    <a class="btn small" href="{{ route('courses.show', $course) }}">View</a>
                    <a class="btn small" href="{{ route('courses.edit', $course) }}">Edit</a>
                    <a class="btn small danger" href="{{ route('courses.delete', $course) }}">Delete</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">No courses found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
