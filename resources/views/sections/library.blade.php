<section class="sec" id="library">
  <div class="container">
    <div class="sec-head">
      <div>
        <span class="sec-tag reveal">My Library</span>
        <h2 class="reveal d1">Continue Building</h2>
      </div>
      <p class="reveal d2">Selected projects. Hover a card to see the details.</p>
    </div>
    <div class="lib-grid">
      @foreach ($p['projects'] as $project)
        <article class="proj reveal {{ $loop->index ? 'd' . min($loop->index, 3) : '' }}">
          <div class="thumb">
            <img src="{{ $project['image'] }}" alt="Screenshot preview for {{ $project['title'] }}" width="1000" height="562" loading="lazy" decoding="async">
            <span class="play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
          </div>
          <div class="body">
            <h3>{{ $project['title'] }}</h3>
            <p>{{ $project['text'] }}</p>
            <div class="stack">
              @foreach ($project['stack'] as $tech)
                <span class="chip">{{ $tech }}</span>
              @endforeach
            </div>
            <div class="foot">
              <div class="prog">
                <div class="lbl">Project Progress</div>
                <div class="track"><i data-w="{{ $project['progress'] }}%"></i></div>
              </div>
              @if (!empty($project['url']))
                <a href="{{ $project['url'] }}" class="go" target="_blank" rel="noopener noreferrer">Open ↗</a>
              @endif
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
