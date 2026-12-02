@extends('layouts.app')

@section('title', 'Scanlink')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Scanlink</h1>
        <p>Scanlink logs a code you scanned, what it pointed at, and whether you trusted it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Scans</a>
        </div>
        <ul><li><strong>Label</strong> — stored on each QR Code Scanner record.</li><li><strong>Points to</strong> — stored on each QR Code Scanner record.</li><li><strong>Scanned</strong> — stored on each QR Code Scanner record.</li><li><strong>Trusted</strong> — stored on each QR Code Scanner record.</li></ul>
    </div>
</section>
@endsection
