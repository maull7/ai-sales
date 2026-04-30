<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ data_get($salesPage->content_json, 'headline', $salesPage->product_name ?? 'Sales Page') }}</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: system-ui, -apple-system, sans-serif; background: #0a0a0a; color: #f4f4f5; line-height: 1.6; }
  a { color: inherit; text-decoration: none; }

  /* ── Navbar ── */
  nav { position: sticky; top: 0; z-index: 50; background: rgba(9,9,11,.85); backdrop-filter: blur(12px); border-bottom: 1px solid #27272a; }
  .nav-inner { max-width: 1100px; margin: 0 auto; padding: .9rem 1.5rem; display: flex; align-items: center; justify-content: space-between; }
  .nav-brand { font-weight: 800; font-size: 1.1rem; color: #fff; }
  .nav-links { display: flex; gap: 1.5rem; }
  .nav-links a { font-size: .875rem; color: #a1a1aa; transition: color .2s; }
  .nav-links a:hover { color: #fff; }
  .nav-cta { background: #dc2626; color: #fff !important; padding: .45rem 1.1rem; border-radius: .6rem; font-weight: 600; font-size: .875rem; }

  /* ── Shell ── */
  .shell { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }

  /* ── Hero ── */
  .hero { background: linear-gradient(135deg, #18181b 0%, #0a0a0a 100%); padding: 6rem 1.5rem; text-align: center; }
  .hero-badge { display: inline-block; background: rgba(220,38,38,.15); border: 1px solid rgba(220,38,38,.3); color: #fca5a5; font-size: .75rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; padding: .35rem 1rem; border-radius: 999px; margin-bottom: 1.5rem; }
  .hero h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; color: #fff; line-height: 1.15; max-width: 800px; margin: 0 auto; }
  .hero p { margin-top: 1.25rem; font-size: 1.15rem; color: #a1a1aa; max-width: 600px; margin-left: auto; margin-right: auto; }
  .cta-btn { display: inline-block; margin-top: 2.5rem; background: #dc2626; color: #fff; padding: .9rem 2.75rem; border-radius: .75rem; font-weight: 700; font-size: 1rem; transition: background .2s; }
  .cta-btn:hover { background: #b91c1c; }

  /* ── Section base ── */
  .section { padding: 4.5rem 0; border-top: 1px solid #27272a; }
  .section-label { font-size: .7rem; text-transform: uppercase; letter-spacing: .18em; color: #71717a; margin-bottom: .6rem; }
  .section-title { font-size: 1.75rem; font-weight: 700; color: #fff; margin-bottom: 1rem; }

  /* ── Social Proof ── */
  .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; text-align: center; }
  .stat-value { font-size: 2.25rem; font-weight: 800; color: #fff; }
  .stat-label { font-size: .875rem; color: #a1a1aa; margin-top: .25rem; }

  /* ── Benefits ── */
  .benefits-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: .75rem; }
  .benefit-item { display: flex; gap: .75rem; align-items: flex-start; }
  .check { color: #ef4444; font-size: 1rem; flex-shrink: 0; margin-top: .1rem; }
  .benefit-text { color: #d4d4d8; font-size: .95rem; }

  /* ── Features ── */
  .features-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem; }
  .feature-card { background: #18181b; border: 1px solid #27272a; border-radius: 1rem; padding: 1.25rem; }
  .feature-icon { font-size: 1.75rem; margin-bottom: .6rem; }
  .feature-title { font-weight: 700; color: #fff; font-size: .95rem; }
  .feature-desc { color: #a1a1aa; font-size: .85rem; margin-top: .35rem; line-height: 1.5; }

  /* ── Pricing ── */
  .price-box { background: #18181b; border: 1px solid #27272a; border-radius: 1.25rem; padding: 2.5rem; max-width: 480px; margin: 0 auto; text-align: center; }
  .price-badge { display: inline-block; background: #dc2626; color: #fff; font-size: .75rem; font-weight: 700; padding: .3rem .9rem; border-radius: 999px; margin-bottom: 1rem; }
  .price-amount { font-size: 3.25rem; font-weight: 800; color: #fff; }
  .price-period { font-size: .9rem; color: #a1a1aa; }
  .price-original { font-size: .9rem; color: #71717a; text-decoration: line-through; margin-top: .25rem; }
  .price-includes { list-style: none; margin-top: 1.25rem; text-align: left; display: inline-block; }
  .price-includes li { color: #d4d4d8; font-size: .9rem; padding: .3rem 0; }
  .price-includes li::before { content: "✓ "; color: #ef4444; font-weight: 700; }

  /* ── Testimonials ── */
  .testimonials-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem; }
  .testimonial-card { background: #18181b; border: 1px solid #27272a; border-radius: 1rem; padding: 1.5rem; }
  .testimonial-avatar { width: 2.5rem; height: 2.5rem; border-radius: 50%; background: #3f3f46; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .875rem; color: #fff; margin-bottom: 1rem; }
  .testimonial-quote { font-style: italic; color: #d4d4d8; font-size: .9rem; line-height: 1.6; }
  .testimonial-author { margin-top: .75rem; font-size: .8rem; color: #71717a; }

  /* ── FAQ ── */
  .faq-list { max-width: 720px; margin: 0 auto; }
  .faq-item { border-bottom: 1px solid #27272a; padding: 1.25rem 0; }
  .faq-q { font-weight: 600; color: #fff; font-size: .95rem; }
  .faq-a { color: #a1a1aa; font-size: .9rem; margin-top: .5rem; line-height: 1.6; }

  /* ── CTA Banner ── */
  .cta-section { background: linear-gradient(135deg, #7f1d1d, #450a0a); padding: 4rem 1.5rem; text-align: center; }
  .cta-section h2 { font-size: 2rem; font-weight: 800; color: #fff; }
  .cta-section p { color: #fca5a5; margin-top: .75rem; font-size: 1rem; }

  /* ── Footer ── */
  footer { background: #09090b; border-top: 1px solid #27272a; padding: 2.5rem 1.5rem; text-align: center; }
  .footer-tagline { color: #a1a1aa; font-size: .9rem; }
  .footer-links { display: flex; justify-content: center; gap: 1.5rem; margin-top: 1rem; }
  .footer-links a { color: #71717a; font-size: .8rem; transition: color .2s; }
  .footer-links a:hover { color: #a1a1aa; }
  .footer-copy { color: #52525b; font-size: .75rem; margin-top: 1rem; }

  @media (max-width: 640px) {
    .nav-links { display: none; }
    .stats-grid { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>
@php $c = $salesPage->content_json; @endphp

{{-- Navbar --}}
<nav>
  <div class="nav-inner">
    <span class="nav-brand">{{ data_get($c, 'navbar.brand', $salesPage->product_name ?? 'Brand') }}</span>
    <div class="nav-links">
      @foreach(data_get($c, 'navbar.links', ['Features', 'Pricing', 'FAQ']) as $link)
        <a href="#">{{ $link }}</a>
      @endforeach
      <a href="#cta" class="nav-cta">{{ data_get($c, 'cta_primary', data_get($c, 'CTA', 'Get Started')) }}</a>
    </div>
  </div>
</nav>

{{-- Hero --}}
<div class="hero">
  <div class="shell">
    <div class="hero-badge">{{ $salesPage->product_name ?? 'Premium Product' }}</div>
    <h1>{{ $c['headline'] ?? '' }}</h1>
    <p>{{ $c['subheadline'] ?? '' }}</p>
    <a href="#cta" class="cta-btn">{{ data_get($c, 'cta_primary', data_get($c, 'CTA', 'Get Started')) }}</a>
  </div>
</div>

{{-- Social Proof --}}
@if(!empty($c['social_proof']))
<section class="section">
  <div class="shell">
    <div class="stats-grid">
      @foreach($c['social_proof'] as $stat)
        @if(is_array($stat))
        <div>
          <div class="stat-value">{{ $stat['value'] ?? '' }}</div>
          <div class="stat-label">{{ $stat['label'] ?? '' }}</div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- Benefits --}}
@if(!empty($c['benefits']))
<section class="section" id="features">
  <div class="shell">
    <p class="section-label">Kenapa Pilih Kami</p>
    <h2 class="section-title">Manfaat yang Anda Dapatkan</h2>
    <div class="benefits-grid">
      @foreach($c['benefits'] as $b)
      <div class="benefit-item">
        <span class="check">✓</span>
        <span class="benefit-text">{{ $b }}</span>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- Features --}}
@if(!empty($c['features']))
<section class="section">
  <div class="shell">
    <p class="section-label">Fitur Unggulan</p>
    <h2 class="section-title">Semua yang Anda Butuhkan</h2>
    <div class="features-grid">
      @foreach($c['features'] as $f)
      <div class="feature-card">
        @if(is_array($f))
          <div class="feature-icon">{{ $f['icon'] ?? '⚡' }}</div>
          <div class="feature-title">{{ $f['title'] ?? '' }}</div>
          <div class="feature-desc">{{ $f['description'] ?? '' }}</div>
        @else
          <div class="feature-title">{{ $f }}</div>
        @endif
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- Pricing --}}
@if(!empty($c['price']))
<section class="section" id="pricing">
  <div class="shell">
    <p class="section-label" style="text-align:center">Harga</p>
    <h2 class="section-title" style="text-align:center">Investasi Terbaik untuk Bisnis Anda</h2>
    <div class="price-box">
      @if(is_array($c['price']))
        @if(!empty($c['price']['badge']))
          <div class="price-badge">{{ $c['price']['badge'] }}</div>
        @endif
        <div class="price-amount">{{ $c['price']['amount'] ?? '' }}</div>
        @if(!empty($c['price']['period']))
          <div class="price-period">{{ $c['price']['period'] }}</div>
        @endif
        @if(!empty($c['price']['original']))
          <div class="price-original">{{ $c['price']['original'] }}</div>
        @endif
        @if(!empty($c['price']['includes']))
          <ul class="price-includes">
            @foreach($c['price']['includes'] as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
        @endif
      @else
        <div class="price-amount">{{ $c['price'] }}</div>
      @endif
      <a href="#cta" class="cta-btn" style="margin-top:2rem;display:inline-block">
        {{ data_get($c, 'CTA', 'Get Started') }}
      </a>
    </div>
  </div>
</section>
@endif

{{-- Testimonials --}}
@php
  $testimonials = $c['testimonials'] ?? (isset($c['testimonial']) ? [$c['testimonial']] : []);
  if(is_string($testimonials)) $testimonials = [];
@endphp
@if(!empty($testimonials))
<section class="section">
  <div class="shell">
    <p class="section-label">Testimoni</p>
    <h2 class="section-title">Apa Kata Pelanggan Kami</h2>
    <div class="testimonials-grid">
      @foreach($testimonials as $t)
        @if(is_array($t))
        <div class="testimonial-card">
          <div class="testimonial-avatar">{{ strtoupper(substr($t['name'] ?? $t['avatar'] ?? 'U', 0, 2)) }}</div>
          <div class="testimonial-quote">"{{ $t['quote'] ?? $t['text'] ?? '' }}"</div>
          <div class="testimonial-author">{{ $t['name'] ?? '' }}{{ isset($t['role']) ? ' — '.$t['role'] : '' }}</div>
        </div>
        @elseif(is_string($t))
        <div class="testimonial-card">
          <div class="testimonial-quote">"{{ $t }}"</div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- FAQ --}}
@if(!empty($c['faq']))
<section class="section" id="faq">
  <div class="shell">
    <p class="section-label" style="text-align:center">FAQ</p>
    <h2 class="section-title" style="text-align:center">Pertanyaan yang Sering Ditanyakan</h2>
    <div class="faq-list">
      @foreach($c['faq'] as $item)
        @if(is_array($item))
        <div class="faq-item">
          <div class="faq-q">{{ $item['question'] ?? '' }}</div>
          <div class="faq-a">{{ $item['answer'] ?? '' }}</div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- CTA Banner --}}
<div class="cta-section" id="cta">
  <div class="shell">
    <h2>Siap Memulai?</h2>
    <p>{{ $c['subheadline'] ?? 'Bergabung sekarang dan rasakan manfaatnya.' }}</p>
    <a href="#" class="cta-btn" style="margin-top:2rem;display:inline-block">
      {{ data_get($c, 'CTA', 'Get Started') }}
    </a>
  </div>
</div>

{{-- Footer --}}
<footer>
  <div class="shell">
    @if(!empty($c['footer']['tagline']))
      <div class="footer-tagline">{{ $c['footer']['tagline'] }}</div>
    @endif
    @if(!empty($c['footer']['links']))
      <div class="footer-links">
        @foreach($c['footer']['links'] as $link)
          <a href="#">{{ $link }}</a>
        @endforeach
      </div>
    @endif
    <div class="footer-copy">
      {{ data_get($c, 'footer.copyright', '© '.date('Y').' '.($salesPage->product_name ?? 'Sales AI').'. All rights reserved.') }}
    </div>
  </div>
</footer>

</body>
</html>
