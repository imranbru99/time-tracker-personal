@extends('layouts.app')

@section('title', 'Hourmine')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Hourmine</h1>
        <p>Hourmine logs personal time against a label, the minutes, and whether it was planned.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Hours</a>
        </div>
        <ul><li><strong>Label</strong> — stored on each Time Tracker Personal record.</li><li><strong>Minutes</strong> — stored on each Time Tracker Personal record.</li><li><strong>Date</strong> — stored on each Time Tracker Personal record.</li><li><strong>Planned</strong> — stored on each Time Tracker Personal record.</li></ul>
    </div>
</section>
@endsection
