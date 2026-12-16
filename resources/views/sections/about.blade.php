<section class="sec" id="about">
  <div class="container about">
    <div class="profile reveal">
      <img src="{{ $p['images']['about'] }}" alt="{{ $p['name'] }} working on a software project" width="900" height="1125" loading="lazy" decoding="async">
      <div class="cap"><h3>Since {{ $p['since'] }}</h3><p>Building software in Malaysia</p></div>
    </div>
    <div>
      <span class="sec-tag reveal">Profile</span>
      <h2 style="font-size:clamp(28px,4vw,46px);margin-bottom:20px" class="reveal d1">A developer who cares about the details.</h2>
      <p class="reveal d1">My name is <b>{{ $p['name'] }}</b>. I am a software developer from Kuala Lumpur. I write code for websites and apps that people actually use.</p>
      <p class="reveal d2">I start with a clear plan, then build step by step. I test the work, fix problems, and make sure the final result looks good and works well.</p>
      <p class="reveal d2">I speak <b>English and Malay</b>. I like clean code, fast pages, and solving small problems in a simple way.</p>
      <div class="stats">
        @foreach ($p['stats'] as $stat)
          @php
            $count = match ($stat['id']) {
              'projects' => count($p['projects']),
              'public-repos' => $p['public_repos']['count'],
              'experience' => $p['experience_years'],
              default => $stat['count'],
            };
          @endphp
          <div class="reveal {{ $loop->index ? 'd' . $loop->index : '' }}">
            <b><span data-count="{{ $count }}">0</span>{{ $stat['suffix'] }}</b>
            <span>{{ $stat['label'] }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
