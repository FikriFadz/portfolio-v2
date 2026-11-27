<nav class="bottomnav" id="bottomnav">
  @foreach ($p['nav'] as $item)
    <a href="#{{ $item['id'] }}" data-sec="{{ $item['id'] }}" @class(['active' => $loop->first])>
      <svg viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>{{ $item['label'] }}
    </a>
  @endforeach
</nav>
