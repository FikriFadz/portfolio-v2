(function () {
  var body = document.body;
  var onScroll = function () { body.classList.toggle('scrolled', window.scrollY > 40); };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  /* ---- Bottom nav active state ---- */
  var navLinks = [].slice.call(document.querySelectorAll('#bottomnav a'));
  var secs = navLinks.map(function (l) { return document.getElementById(l.dataset.sec); }).filter(Boolean);
  var spy = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (e.isIntersecting) {
        navLinks.forEach(function (l) { l.classList.toggle('active', l.dataset.sec === e.target.id); });
      }
    });
  }, { rootMargin: '-45% 0px -50% 0px' });
  secs.forEach(function (s) { spy.observe(s); });

  /* ---- Reveal ---- */
  var rev = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('in'); rev.unobserve(e.target); }
    });
  }, { threshold: .12 });
  document.querySelectorAll('.reveal').forEach(function (el) { rev.observe(el); });

  /* ---- Progress bars ---- */
  var barObs = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      e.target.style.width = e.target.dataset.w;
      barObs.unobserve(e.target);
    });
  }, { threshold: .5 });
  document.querySelectorAll('.track i').forEach(function (i) { barObs.observe(i); });

  /* ---- Counters ---- */
  var cObs = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      var el = e.target, target = +el.dataset.count, cur = 0;
      var step = Math.max(1, Math.round(target / 40));
      var t = setInterval(function () {
        cur += step;
        if (cur >= target) { cur = target; clearInterval(t); }
        el.textContent = cur;
      }, 28);
      cObs.unobserve(el);
    });
  }, { threshold: .6 });
  document.querySelectorAll('[data-count]').forEach(function (el) { cObs.observe(el); });

  /* ---- Badge cursor glow ---- */
  document.querySelectorAll('.badge').forEach(function (b) {
    b.addEventListener('mousemove', function (e) {
      var r = b.getBoundingClientRect();
      b.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      b.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });

    /* ---- Copy email ---- */
    var copyEmail = document.querySelector('.copy-email');
    if (copyEmail) {
      copyEmail.addEventListener('click', function () {
        var email = copyEmail.dataset.email;
        var label = copyEmail.querySelector('.copy-email-label');
        var showCopied = function () {
          label.textContent = 'Copied ✓';
          setTimeout(function () { label.textContent = 'Copy email'; }, 2200);
        };
        var fallback = function () {
          var input = document.createElement('textarea');
          input.value = email;
          input.setAttribute('readonly', '');
          input.style.position = 'fixed';
          input.style.opacity = '0';
          document.body.appendChild(input);
          input.select();
          try {
            document.execCommand('copy');
            showCopied();
          } finally {
            document.body.removeChild(input);
          }
        };
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(email).then(showCopied).catch(fallback);
        } else {
          fallback();
        }
      });
    }

    /* ---- Brief chips ---- */
    document.querySelectorAll('.brief-chip').forEach(function (chip) {
      chip.addEventListener('click', function () {
        var message = document.querySelector('#ms');
        if (!message) return;
        message.value = chip.dataset.message + ' ';
        document.getElementById('contact').scrollIntoView({ behavior: 'smooth', block: 'start' });
        setTimeout(function () { message.focus(); message.setSelectionRange(message.value.length, message.value.length); }, 500);
      });
    });
  });

  /* ---- Contact form (posts to Laravel) ---- */
  var f = document.getElementById('contactForm');
  if (!f) return;
  var ok = document.getElementById('formOk');
  var fail = document.getElementById('formFail');
  var btn = f.querySelector('button[type="submit"]');
  var btnHtml = btn.innerHTML;
  var csrf = document.querySelector('meta[name="csrf-token"]').content;

  var fieldOf = function (name) {
    var inp = f.querySelector('[name="' + name + '"]');
    return inp ? inp.closest('.field') : null;
  };

  var clientValid = function () {
    var valid = true;
    var rules = {
      name: function (v) { return v.length > 1; },
      email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); },
      message: function (v) { return v.length > 5; }
    };
    Object.keys(rules).forEach(function (n) {
      var inp = f.querySelector('[name="' + n + '"]');
      var fld = fieldOf(n);
      if (!rules[n](inp.value.trim())) { fld.classList.add('err'); valid = false; }
      else fld.classList.remove('err');
    });
    return valid;
  };

  f.addEventListener('submit', function (e) {
    e.preventDefault();
    ok.classList.remove('show');
    fail.classList.remove('show');
    if (!clientValid()) return;

    btn.disabled = true;
    btn.textContent = 'Sending...';

    fetch(f.action, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({
        name: f.name.value.trim(),
        email: f.email.value.trim(),
        message: f.message.value.trim()
      })
    })
      .then(function (res) { return res.json().then(function (data) { return { res: res, data: data }; }); })
      .then(function (r) {
        if (r.res.status === 422) {
          Object.keys(r.data.errors || {}).forEach(function (n) {
            var fld = fieldOf(n);
            if (fld) {
              fld.classList.add('err');
              fld.querySelector('.msg').textContent = r.data.errors[n][0];
            }
          });
          btn.innerHTML = btnHtml;
          btn.disabled = false;
          return;
        }
        if (!r.res.ok) throw new Error(r.data.message || 'Request failed');

        ok.textContent = '✓ ' + r.data.message;
        ok.classList.add('show');
        btn.textContent = 'Sent ✓';
        setTimeout(function () {
          f.reset();
          ok.classList.remove('show');
          btn.innerHTML = btnHtml;
          btn.disabled = false;
        }, 4200);
      })
      .catch(function () {
        fail.textContent = 'Sorry, the message could not be sent. Please try again or email me directly.';
        fail.classList.add('show');
        btn.innerHTML = btnHtml;
        btn.disabled = false;
      });
  });

  f.querySelectorAll('input,textarea').forEach(function (i) {
    i.addEventListener('input', function () { i.closest('.field').classList.remove('err'); });
  });
})();
