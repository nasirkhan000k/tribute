@extends('layouts.app')

@section('content')

    <main class="hero">
        <Section class="hero-bg">
            <img src="{{ asset('images/Hoarding.webp') }}" alt="Hero Background" />
        </Section>
        <section class="hero-section">
            <div class="hero-left">
                <div class="title-box">
                    <p>दिशोम गुरु</p>
                    <h1>श्री सिबू सोरेन</h1>
                    <h3>को विनम्र श्रद्धांजलि</h3>
                    <div class="line"></div>
                </div>
                <div class="count-card ">
                    <div class="icon">
                        <img src="{{ asset('images/deep.webp') }}" alt="Tribute" width="40" height="40" />
                    </div>
                    <div>
                        <p>अब तक अर्पित श्रद्धांजलियाँ</p>
                        <h2 id="totalTributes">{{ number_format($totalTributes) }}+</h2>
                    </div>
                </div>
            </div>
            <div class="">
                <aside class="live-panel">
                    <div class="panel-header">
                        <span>श्रद्धांजलि अर्पित करने वाले</span>
                        <b>LIVE ●</b>
                    </div>
                    <div id="liveTributes">
                        @foreach($liveTributes as $tribute)
                            <div class="person">

                                <span>{{ strtoupper(substr($tribute['name'],0,1)) }}</span>

                                <div>

                                    <b>{{ $tribute['name'] }}</b>

                                    <p>
                                        <img src="{{ asset('images/location.webp') }}" width="14">
                                        {{ $tribute['location'] }}
                                    </p>

                                </div>

                                <small>{{ $tribute['time'] }}</small>

                            </div>

                        @endforeach

                    </div>
                </aside>
            </div>
        </section>
        <section class="thanks-section">
          <div class="tribute-left-box">
            <div class="">
              <div class="thanks-card">
                  <div class="thanks-header">
                      <img src="{{ asset('images/tick.webp') }}" alt="Thanks" width="40" height="40" />
                      <h3>धन्यवाद! आपकी श्रद्धांजलि अर्पित की गई</h3>
                  </div>

                  <div class="thanks-info">
                      <div class="thanks-user thanks-user-wrap">
                          <img src="{{ asset('images/user.webp') }}" alt="User" width="40" height="40" />
                          <div>
                              <span>आपका नाम</span>
                              <b id="showName"></b>
                          </div>
                      </div>

                      <div class="thanks-user thanks-user-map-cnt">
                          <div class="thanks-user-wrap">
                              <img src="{{ asset('images/location.webp') }}" alt="Location" width="40" height="40" />
                              <div>
                                  <span>आपका स्थान</span>
                                  <b id="showLocation"></b>
                              </div>
                          </div>

                          <img src="{{ asset('images/map.webp') }}" alt="Map" class="state-map" />
                      </div>
                  </div>
              </div>
            </div>
          </div>
          <div class="tribute-right-box">
            <div class="stats ">
                <div class="stats-wrap">
                    <img src="{{ asset('images/deepak.webp') }}" alt="Tribute"/>
                    <div class="stats-info">
                        <b>{{ number_format($totalTributes) }}+</b>
                        <p>श्रद्धांजलि अर्पित की गई</p>
                    </div>
                </div>
                <div class="stats-wrap">
                    <img src="{{ asset('images/message.webp') }}" alt="Message"/>
                    <div class="stats-info">
                        <b>{{ number_format($totalTributes) }}+</b>
                        <p>संदेश भेजे गए</p>
                    </div>
                </div>
                <div class="stats-wrap">
                    <img src="{{ asset('images/user-2.webp') }}" alt="User" />
                    <div class="stats-info">
                        <b>{{ number_format($totalTributes) }}+</b>
                        <p>लोग जुड़े इस श्रद्धांजलि से</p>
                    </div>
                </div>
                <div class="stats-wrap">
                    <img src="{{ asset('images/flower.webp') }}" alt="Flower"/>
                    <div class="stats-info">
                        <b>{{ number_format($totalTributes) }}+</b>
                        <p>पुष्प अर्पित किए गए</p>
                    </div>
                </div>
            </div>
          </div>
        </section>
        <section>
            <div class="share-row">
                <p>अपनी श्रद्धांजलि साझा करें</p>

                <div class="socials">
                    <a href="#"><img src="{{ asset('images/whatsapp.webp') }}" width="20"></a>
                    <a href="#"><img src="{{ asset('images/facebook.webp') }}" width="20"></a>
                    <a href="#"><img src="{{ asset('images/twitter.webp') }}" width="20"></a>
                    <a href="#"><img src="{{ asset('images/link.webp') }}" width="20"></a>
                </div>

                <button class="certificate-btn" id="certificateLink">
                    <img src="{{ asset('images/deep.webp') }}" width="32">
                    e-Certificate डाउनलोड करें
                </button>
                <a id="certificateLink" class="certificate-btn">
                    <img src="{{ asset('images/deep.webp') }}" width="32">
                    e-Certificate डाउनलोड करें
                </a>
            </div>
        </section>
          <div style="text-align:center; margin:30px 0;" id="nodisplay">
            <button type="button"
                    class="landing-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#exampleModal">
                श्रद्धांजलि अर्पित करें
            </button>
        </div>
        </section>
    </main>    
@endsection