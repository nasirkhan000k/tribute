@extends('layouts.app')

@section('title', 'गैलरी')

@section('content')

<section class="gallery-page">
    <div class="container">

        <div class="page-title">
            <h1>गैलरी</h1>
            <p>झारखंड आदिवासी महोत्सव 2026</p>
        </div>

        <div class="gallery-grid">

            @for($i = 1; $i <= 12; $i++)
                <div class="gallery-item">
                    <img src="{{ asset('images/gallery/'.$i.'.jpg') }}" alt="Gallery {{ $i }}">
                </div>
            @endfor

        </div>

    </div>
</section>

@endsection