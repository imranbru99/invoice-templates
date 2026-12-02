@extends('layouts.app')

@section('title', 'Invoicestencil')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Invoicestencil</h1>
        <p>Invoicestencil is a reusable invoice shape: the name, the default note, and the tax mark.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Templates</a>
        </div>
        <ul><li><strong>Template</strong> — stored on each Invoice Templates record.</li><li><strong>Default note</strong> — stored on each Invoice Templates record.</li><li><strong>Tax line</strong> — stored on each Invoice Templates record.</li><li><strong>Currency</strong> — stored on each Invoice Templates record.</li></ul>
    </div>
</section>
@endsection
