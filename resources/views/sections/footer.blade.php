<footer>
  <div class="container foot">
    <p>© {{ date('Y') }} {{ $p['name'] }}. Built with clean code.</p>
    <div class="socials">
      @foreach ($p['socials'] as $s)
        <a href="{{ $s['url'] }}" aria-label="{{ $s['label'] }}">{{ $s['text'] }}</a>
      @endforeach
    </div>
  </div>
</footer>
