@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<form method="POST" action="{{ route('login') }}" class="card confirm">
    @csrf
    <h1>Admin login</h1>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        @error('password') <span class="error">{{ $message }}</span> @enderror
    </div>
    <button class="btn primary">Log in</button>
</form>
@endsection
