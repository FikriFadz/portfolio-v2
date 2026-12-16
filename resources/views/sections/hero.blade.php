<section class="hero" id="home">
  <div class="hero-bg">
    <img src="{{ $p['images']['hero'] }}" alt="Circuit board and electronic components" width="1900" height="1267" loading="eager" fetchpriority="high" decoding="async">
  </div>
  <div class="container hero-inner">
    <div>
      <h1>
        <span class="line"><span>Software</span></span>
        <span class="line"><span class="accent">Developer</span></span>
        <span class="line"><span class="outline">{{ $p['name'] }}</span></span>
      </h1>
      <p class="hero-sub">I build <b>websites, apps, and tools</b> that work well. Clean code, fast pages, and a design that looks good. I work in English and Malay.</p>
      <div class="hero-cta">
        <a href="#library" class="btn btn-primary">View My Work <span class="play">▶</span></a>
        <a href="#about" class="btn">About Me</a>
      </div>
      <div class="hero-meta">
        @foreach (array_slice($p['stats'], 0, 2) as $stat)
          <div><span>{{ $stat['label'] }}</span><b>{{ $stat['count'] }}{{ $stat['suffix'] }}</b></div>
        @endforeach
        <div><span>Location</span><b>{{ $p['location'] }}</b></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="profile reveal">
        <img src="{{ $p['images']['portrait'] }}" alt="{{ $p['name'] }}, software developer in Malaysia" width="900" height="1125" loading="eager" fetchpriority="high" decoding="async">
        <div class="cap"><h3>{{ $p['name'] }}</h3><p>Full-stack developer · Malaysia</p></div>
      </div>
    </div>
  </div>
  <div class="scroll-cue"><span>Scroll</span><i></i></div>
</section>
