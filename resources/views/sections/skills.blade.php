<section class="sec" id="skills">
  <div class="container">
    <div class="sec-head">
      <div>
        <span class="sec-tag reveal">Achievements</span>
        <h2 class="reveal d1">My Skills</h2>
      </div>
      <p class="reveal d2">Tools I use every day. I keep learning new things.</p>
    </div>
    <div class="skills">
      @foreach ($p['skills'] as $skill)
        <div class="badge reveal {{ $loop->index % 4 ? 'd' . ($loop->index % 4) : '' }}">
          <span class="lvl">{{ $skill['level'] }}</span>
          <div class="ic"><svg viewBox="0 0 24 24"><path d="{{ $skill['icon'] }}"/></svg></div>
          <h4>{{ $skill['title'] }}</h4>
          <p>{{ $skill['text'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
