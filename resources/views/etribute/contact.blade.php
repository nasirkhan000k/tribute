@extends('layouts.app')

@section('title','स्थल का मार्ग')

@section('content')

<section class="location-page">

    <div class="container">

        <div class="page-title">
            <h1>कार्यक्रम स्थल तक कैसे पहुँचें</h1>
            <p>झारखंड आदिवासी महोत्सव 2026</p>
        </div>

        <div class="location-wrapper">

            <!-- Left Side -->
            <div class="location-info">

                <h2>📍 कार्यक्रम स्थल</h2>

                <div class="info-box">
                    <h4>स्थान</h4>
                    <p>
                        <strong>मोराबादी मैदान</strong><br>
                        मोराबादी, राँची<br>
                        झारखंड – 834008
                    </p>
                </div>

                <div class="info-box">
                    <h4>कार्यक्रम तिथि</h4>
                    <p>09 अगस्त 2026 - 10 अगस्त 2026</p>
                </div>

                <div class="info-box">
                    <h4>समय</h4>
                    <p>प्रातः 10:00 बजे से रात्रि 09:00 बजे तक</p>
                </div>

                <a href="https://maps.app.goo.gl/9VcAr8rzhzfL1jJQA"
                   target="_blank"
                   class="direction-btn">
                    📍 Google Map में दिशा देखें
                </a>

            </div>

            <!-- Right Side -->
            <div class="location-map">

                <iframe
                    src="https://www.google.com/maps?q=Morabadi+Ground+Ranchi&output=embed"
                    loading="lazy"
                    allowfullscreen>
                </iframe>

            </div>

        </div>

    </div>

</section>

@endsection