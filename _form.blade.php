{{-- Shared form fields for Add and Edit. Expects $course (array|null), $categories, $statuses --}}
@php
    $c = $course ?? null;
    $startDefault = $c ? $c->start_date->format('d-m-Y') : '';
    $feeDefault = $c ? $c->fee : '';
@endphp

@if ($errors->any())
    <div class="alert error">Please correct the {{ $errors->count() }} error(s) shown below.</div>
@endif

<div class="field">
    <label for="title">Course Title *</label>
    <input type="text" id="title" name="title" value="{{ old('title', $c?->title ?? '') }}" maxlength="120" required>
    @error('title') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label for="category">Category *</label>
    <select id="category" name="category" required>
        <option value="">-- Select category --</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat }}" @selected(old('category', $c?->category ?? '') === $cat)>{{ $cat }}</option>
        @endforeach
    </select>
    @error('category') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label for="instructor">Instructor *</label>
    <input type="text" id="instructor" name="instructor" value="{{ old('instructor', $c?->instructor ?? '') }}" maxlength="80" required>
    @error('instructor') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label for="description">Description * (20-500 characters)</label>
    <textarea id="description" name="description" rows="4" maxlength="500" required>{{ old('description', $c?->description ?? '') }}</textarea>
    @error('description') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="row">
    <div class="field">
        <label for="duration_weeks">Duration (weeks) *</label>
        <input type="number" id="duration_weeks" name="duration_weeks" min="1" max="104" value="{{ old('duration_weeks', $c?->duration_weeks ?? '') }}" required>
        @error('duration_weeks') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="fee">Fee (₹) - leave blank or 0 for free</label>
        <input type="number" id="fee" name="fee" min="0" step="0.01" value="{{ old('fee', $feeDefault) }}">
        @error('fee') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="row">
    <div class="field">
        <label for="start_date">Start Date * (DD-MM-YYYY)</label>
        <input type="text" id="start_date" name="start_date" placeholder="DD-MM-YYYY" value="{{ old('start_date', $startDefault) }}" required>
        @error('start_date') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="status">Publication Status *</label>
        <select id="status" name="status" required>
            @foreach ($statuses as $st)
                <option value="{{ $st }}" @selected(old('status', $c?->status ?? 'Draft') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        @error('status') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>
