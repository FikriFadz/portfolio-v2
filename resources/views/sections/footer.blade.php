<footer>
  <div class="container footer-grid">
    <div>
      <a href="#home" class="brand"><span class="mark"></span>{{ $p['brand'] }}</a>
      <p>© {{ date('Y') }} {{ $p['name'] }}. Built with clean code.</p>
    </div>
    <nav class="footer-group" aria-label="Navigate">
      <h3>Navigate</h3>
      <a href="#library">Library</a>
      <a href="#skills">Skills</a>
      <a href="#about">About</a>
    </nav>
    <div class="footer-group">
      <h3>Contact</h3>
      <a href="mailto:{{ $p['email'] }}">{{ $p['email'] }}</a>
      <a href="{{ $p['whatsapp']['url'] }}">{{ $p['whatsapp']['label'] }}</a>
    </div>
    <div class="footer-group">
      <h3>Social</h3>
      <div class="socials">
        @foreach ($p['socials'] as $s)
          <a href="{{ $s['url'] }}" aria-label="{{ $s['label'] }}" target="_blank" rel="noopener noreferrer">{{ $s['text'] }}</a>
        @endforeach
      </div>
    </div>
  </div>
</footer>
