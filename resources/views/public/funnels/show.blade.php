<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $funnel->name }}</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: system-ui, -apple-system, sans-serif; background: #0a0a0a; color: #f4f4f5; line-height: 1.6; }
  nav { position: sticky; top: 0; z-index: 50; background: rgba(9,9,11,.85); backdrop-filter: blur(12px); border-bottom: 1px solid #27272a; }
  .nav-inner { max-width: 1100px; margin: 0 auto; padding: .9rem 1.5rem; display: flex; align-items: center; justify-content: space-between; }
  .nav-brand { font-weight: 800; font-size: 1.1rem; color: #fff; }
  .nav-links { display: flex; gap: 1.5rem; }
  .nav-links a { font-size: .875rem; color: #a1a1aa; text-decoration: none; }
  .nav-cta { background: #dc2626; color: #fff !important; padding: .45rem 1.1rem; border-radius: .6rem; font-weight: 600; }
  .shell { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }
  .hero { background: linear-gradient(135deg, #18181b 0%, #0a0a0a 100%); padding: 6rem 1.5rem; text-align: center; }
  .hero-badge { display: inline-block; background: rgba(220,38,38,.15); border: 1px solid rgba(220,38,38,.3); color: #fca5a5; font-size: .75rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; padding: .35rem 1rem; border-radius: 999px; margin-bottom: 1.5rem; }
  .hero h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; color: #fff; line-height: 1.15; max-width: 800px; margin: 0 auto; }
  .hero p { margin-top: 1.25rem; font-size: 1.15rem; color: #a1a1aa; max-width: 600px; margin-left: auto; margin-right: auto; }
  .cta-btn { display: inline-block; margin-top: 2rem; background: #dc2626; color: #fff; padding: .9rem 2.75rem; border-radius: .75rem; font-weight: 700; text-decoration: none; }
  .section { padding: 4.5rem 0; border-top: 1px solid #27272a; }
  .section-label { font-size: .7rem; text-transform: uppercase; letter-spacing: .18em; color: #71717a; margin-bottom: .6rem; }
  .section-title { font-size: 1.75rem; font-weight: 700; color: #fff; margin-bottom: 1rem; }
  .benefits-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: .75rem; }
  .benefit-item { color: #d4d4d8; font-size: .95rem; }
  .feature-card { background: #18181b; border: 1px solid #27272a; border-radius: 1rem; padding: 1.25rem; color: #d4d4d8; }
  .form-box { background: #18181b; border: 1px solid #27272a; border-radius: 1.25rem; padding: 2rem; max-width: 640px; margin: 0 auto; }
  .field { display: grid; gap: .5rem; margin-bottom: 1rem; }
  .field label { font-size: .85rem; color: #a1a1aa; }
  .field input, .field textarea { background: #0f0f10; border: 1px solid #2c2c31; color: #f4f4f5; border-radius: .7rem; padding: .75rem .9rem; width: 100%; }
  .flash { margin-bottom: 1rem; border: 1px solid rgba(34,197,94,.4); background: rgba(34,197,94,.15); color: #bbf7d0; border-radius: .75rem; padding: .7rem .9rem; font-size: .9rem; }
</style>
</head>
<body>
@php
    $content = data_get($funnel->pages->first(), 'content.generated', []);
@endphp

<nav>
  <div class="nav-inner">
    <span class="nav-brand">{{ $funnel->product_name ?? $funnel->name }}</span>
    <div class="nav-links">
      <a href="#features">Features</a>
      <a href="#cta">CTA</a>
      <a href="#lead-form" class="nav-cta">{{ data_get($content, 'CTA', $funnel->cta_label) }}</a>
    </div>
  </div>
</nav>

<div class="hero">
  <div class="shell">
    <div class="hero-badge">Published Funnel</div>
    <h1>{{ data_get($content, 'headline', $funnel->headline) }}</h1>
    <p>{{ data_get($content, 'subheadline', $funnel->subheadline) }}</p>
    <a href="#lead-form" class="cta-btn">{{ data_get($content, 'CTA', $funnel->cta_label) }}</a>
  </div>
</div>

<section class="section" id="features">
  <div class="shell">
    <p class="section-label">Benefits</p>
    <h2 class="section-title">Kenapa ini cocok untuk Anda</h2>
    <div class="benefits-grid">
      @foreach(data_get($content, 'benefits', $funnel->features ?? []) as $benefit)
        <div class="benefit-item">- {{ $benefit }}</div>
      @endforeach
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <p class="section-label">Features</p>
    <h2 class="section-title">Fitur utama</h2>
    <div class="benefits-grid">
      @foreach(data_get($content, 'features', $funnel->features ?? []) as $feature)
        <div class="feature-card">
          {{ is_array($feature) ? data_get($feature, 'title', data_get($feature, 'description', '-')) : $feature }}
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section" id="lead-form">
  <div class="shell">
    <p class="section-label">Lead Form</p>
    <h2 class="section-title">Book your strategy call</h2>
    <div class="form-box">
      @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
      @endif
      <form method="POST" action="{{ route('funnels.public.leads.store', $funnel) }}">
        @csrf
        <div class="field">
          <label>Nama</label>
          <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="field">
          <label>Phone</label>
          <input type="text" name="phone" value="{{ old('phone') }}">
        </div>
        <div class="field">
          <label>Catatan</label>
          <textarea name="notes" rows="3">{{ old('notes') }}</textarea>
        </div>
        <button class="cta-btn" type="submit">{{ data_get($content, 'CTA', $funnel->cta_label) }}</button>
      </form>
    </div>
  </div>
</section>

</body>
</html>
