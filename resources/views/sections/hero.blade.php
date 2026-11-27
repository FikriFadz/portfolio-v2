<section class="hero" id="home">
  <div class="hero-bg">
    <img src="{{ $p['images']['hero'] }}" alt="Circuit board">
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
        @foreach ($p['hero_meta'] as $m)
          <div><span>{{ $m['label'] }}</span><b>{{ $m['value'] }}</b></div>
        @endforeach
      </div>
    </div>
    <div class="hero-visual">
      <div class="profile reveal">
        <img src="{{ $p['images']['portrait'] }}" alt="{{ $p['name'] }} portrait">
        <div class="cap"><h3>{{ $p['name'] }}</h3><p>Full-stack developer · Malaysia</p></div>
      </div>
    </div>
  </div>
  <div class="scroll-cue"><span>Scroll</span><i></i></div>
</section>
