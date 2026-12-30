@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<h1>Contact</h1>
<div class="card prose">
    <p>VidyaPath is a student project. The details below are Marwadi University's public contact details.</p>
    <dl class="details">
        <dt>University</dt><dd>Marwadi University</dd>
        <dt>Address</dt><dd>Rajkot-Morbi Road, Rajkot 360003, Gujarat, India</dd>
        <dt>Office</dt><dd><a href="tel:+912817123456">+91 281 712 3456</a></dd>
        <dt>Admission helpline</dt><dd><a href="tel:+918980030090">+91 89800 30090</a></dd>
        <dt>Website</dt><dd><a href="https://www.marwadiuniversity.ac.in/" target="_blank" rel="noopener">marwadiuniversity.ac.in</a></dd>
    </dl>
    <a class="btn primary" href="https://www.google.com/maps/search/?api=1&query=Marwadi+University+Rajkot" target="_blank" rel="noopener">Open in Google Maps</a>
</div>
@endsection
