<section class="sec" id="contact">
  <div class="container contact-wrap">
    <div>
      <span class="sec-tag reveal">Contact</span>
      <h2 class="reveal d1">Let's build something good.</h2>
      <p class="reveal d2" style="color:var(--muted);margin-top:16px;max-width:38ch">Tell me about your project. I will reply within 24 hours with a plan and a price.</p>
      <div class="contact-info">
        <div class="ci reveal"><span>Email</span><a href="mailto:{{ $p['email'] }}">{{ $p['email'] }}</a></div>
        <div class="ci reveal d1"><span>WhatsApp</span><a href="{{ $p['whatsapp']['url'] }}">{{ $p['whatsapp']['label'] }}</a></div>
        <div class="ci reveal d2"><span>Based in</span><p>{{ $p['location'] }}</p></div>
      </div>
    </div>
    <div class="reveal d1">
      <form id="contactForm" action="{{ route('contact.store') }}" method="POST" novalidate>
        @csrf
        <div class="field">
          <label for="nm">Your Name</label>
          <input id="nm" name="name" type="text" placeholder="Name" value="{{ old('name') }}">
          <div class="msg" aria-live="polite">Please write your name</div>
        </div>
        <div class="field">
          <label for="em">Email</label>
          <input id="em" name="email" type="email" placeholder="you@email.com" value="{{ old('email') }}">
          <div class="msg" aria-live="polite">Please write a valid email</div>
        </div>
        <div class="field">
          <label for="ms">Project Message</label>
          <textarea id="ms" name="message" rows="4" placeholder="What do you need?">{{ old('message') }}</textarea>
          <div class="msg" aria-live="polite">Please write a short message</div>
        </div>
        <button class="btn btn-primary" type="submit" style="justify-self:start">Send Message <span class="play">▶</span></button>
        <div class="form-ok" id="formOk" role="status" aria-live="polite"></div>
        <div class="form-fail" id="formFail" role="alert" aria-live="assertive"></div>
      </form>
    </div>
  </div>
</section>
