<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', $setting->meta_title ?: 'BR Tata Motors | Think Tata Motors Think BR')</title>
  <meta name="description" content="{{ $setting->meta_description ?: 'Explore Tata Motors SUVs, sedans, hatchbacks & EVs at BR Tata Motors Lucknow.' }}" />
  @if(!empty($setting->meta_keywords))
  <meta name="keywords" content="{{ $setting->meta_keywords }}" />
  @endif
  <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.ico') }}" />

  @if(!empty($setting->gtm_id))
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','{{ $setting->gtm_id }}');</script>
  <!-- End Google Tag Manager -->
  @endif

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { tata: '#003366', electric: '#00AEEF', ink: '#071426' },
          fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] }
        }
      }
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <style>
    .hp-field { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }
    html { scroll-behavior: smooth; }
    body { overflow-x: hidden; }
    .modal-backdrop { transition: opacity .25s ease; }
    .modal-card { transition: transform .3s ease, opacity .25s ease; }
    .modal-hidden { pointer-events: none; opacity: 0; }
    .modal-hidden .modal-card { transform: translateY(24px) scale(.98); opacity: 0; }
    .modal-visible .modal-card { transform: translateY(0) scale(1); opacity: 1; }
    .contact-rail { right: 1rem; top: 50%; transform: translateY(-50%); }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; scroll-behavior: auto !important; }
    }
  </style>
  @stack('head')
</head>
<body class="bg-slate-50 font-sans text-ink antialiased">
  @if(!empty($setting->gtm_id))
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $setting->gtm_id }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  @endif

  <header class="fixed inset-x-0 top-0 z-40 border-b border-white/10 bg-ink/95 text-white backdrop-blur-lg">
    <div class="mx-auto flex h-[74px] max-w-7xl items-center justify-between px-4 lg:px-8">
      <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl bg-white/95 px-3 py-1.5 shadow-sm" aria-label="BR Tata Motors home">
        <img src="{{ asset('storage/logo.png') }}" alt="BR Tata Motors" class="h-9 w-auto object-contain">
      </a>
      <nav class="hidden items-center gap-7 text-sm font-semibold text-white/80 lg:flex">
        <a class="transition hover:text-electric" href="{{ route('home') }}#models">Tata Models</a>
        <a class="transition hover:text-electric" href="{{ route('home') }}#offers">Offers</a>
        <a class="transition hover:text-electric" href="{{ route('home') }}#videos">Videos</a>
        <a class="transition hover:text-electric" href="{{ route('home') }}#why-us">Why BR Tata</a>
        <a class="transition hover:text-electric" href="{{ route('home') }}#faqs">FAQs</a>
        <a class="transition hover:text-electric {{ request()->routeIs('service') ? 'text-electric' : '' }}" href="{{ route('service') }}">Book Service</a>
      </nav>
      <div class="flex items-center gap-3">
        <a href="tel:{{ $setting->clean_phone }}" class="hidden items-center gap-2 text-xs font-bold text-white/90 hover:text-electric xl:inline-flex">
          <svg aria-hidden="true" class="h-4 w-4 text-electric" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.1 5.18 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L9 10.73a16 16 0 0 0 4.27 4.27l1.27-1.27a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"/></svg>
          {{ $setting->phone ?: '+91 82380 80088' }}
        </a>
        <button data-open-form type="button" class="hidden items-center justify-center rounded-full bg-electric px-5 py-2.5 text-xs font-black uppercase tracking-wide text-ink shadow-lg shadow-electric/25 transition hover:-translate-y-0.5 hover:bg-white md:inline-flex">
          GET BEST OFFER
        </button>
        <button id="menu-button" type="button" class="grid h-10 w-10 place-items-center rounded-xl border border-white/20 bg-white/5 transition hover:bg-white/10 lg:hidden" aria-label="Toggle navigation menu" aria-expanded="false">
          <svg id="menu-icon-open" aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
          <svg id="menu-icon-close" aria-hidden="true" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
      </div>
    </div>
    <nav id="mobile-menu" class="hidden max-h-[85vh] overflow-y-auto border-t border-white/10 bg-ink/95 px-5 py-6 shadow-2xl backdrop-blur-xl lg:hidden">
      <div class="flex flex-col gap-2.5 text-base font-semibold text-white/90">
        <a class="mobile-nav-link flex items-center justify-between rounded-xl px-3 py-2 hover:bg-white/10" href="{{ route('home') }}#models"><span>Tata Models</span><span class="text-xs text-electric">→</span></a>
        <a class="mobile-nav-link flex items-center justify-between rounded-xl px-3 py-2 hover:bg-white/10" href="{{ route('home') }}#offers"><span>Current Offers</span><span class="text-xs text-electric">→</span></a>
        <a class="mobile-nav-link flex items-center justify-between rounded-xl px-3 py-2 hover:bg-white/10" href="{{ route('home') }}#videos"><span>Showroom Videos</span><span class="text-xs text-electric">→</span></a>
        <a class="mobile-nav-link flex items-center justify-between rounded-xl px-3 py-2 hover:bg-white/10" href="{{ route('home') }}#why-us"><span>Why BR Tata Motors</span><span class="text-xs text-electric">→</span></a>
        <a class="mobile-nav-link flex items-center justify-between rounded-xl px-3 py-2 hover:bg-white/10" href="{{ route('home') }}#faqs"><span>FAQs</span><span class="text-xs text-electric">→</span></a>
        <a class="mobile-nav-link flex items-center justify-between rounded-xl px-3 py-2 hover:bg-white/10" href="{{ route('service') }}"><span>Book Service</span><span class="text-xs text-electric">→</span></a>
      </div>
      <div class="mt-6 flex flex-col gap-3 border-t border-white/10 pt-5">
        <button data-open-form type="button" class="flex w-full items-center justify-center rounded-xl bg-electric py-3.5 text-xs font-black uppercase tracking-wider text-ink">GET BEST OFFER ↗</button>
        <div class="grid grid-cols-2 gap-3 text-xs font-bold">
          <a href="tel:{{ $setting->clean_phone }}" class="flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/5 py-3 text-white">CALL US</a>
          <a href="https://wa.me/{{ $setting->clean_whatsapp }}?text={{ urlencode('Provide your *Name:* and *Location:* to get started') }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 rounded-xl bg-[#25D366] py-3 text-white">WHATSAPP</a>
        </div>
      </div>
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer class="bg-ink px-5 py-14 text-white lg:px-8">
    <div class="mx-auto grid max-w-7xl gap-10 md:grid-cols-12">
      <div class="md:col-span-4">
        <div class="inline-block rounded-xl bg-white px-3 py-2">
          <img src="{{ asset('storage/logo.png') }}" alt="BR Tata Motors logo" class="h-10 w-auto object-contain">
        </div>
        <p class="mt-4 text-sm leading-6 text-white/60">
          {{ $setting->address ?: 'BR Tata Motors means fixed right, priced right and right on time! Authorized Tata Motors Sales & Service Dealership in Lucknow.' }}
        </p>
        <div class="mt-5 flex items-center gap-3">
          @if($setting->facebook_url)
            <a href="{{ $setting->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="grid h-10 w-10 place-items-center rounded-full bg-white/10 text-white transition hover:bg-electric hover:text-ink">f</a>
          @endif
          @if($setting->instagram_url)
            <a href="{{ $setting->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="grid h-10 w-10 place-items-center rounded-full bg-white/10 text-white transition hover:bg-electric hover:text-ink">ig</a>
          @endif
          @if($setting->linkedin_url)
            <a href="{{ $setting->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="grid h-10 w-10 place-items-center rounded-full bg-white/10 text-white transition hover:bg-electric hover:text-ink">in</a>
          @endif
        </div>
      </div>

      <div class="md:col-span-5 text-sm text-white/70 space-y-4">
        <p class="font-bold uppercase tracking-wider text-white">Dealership Addresses</p>
        <div>
          <p class="font-semibold text-electric">Showroom</p>
          <p class="mt-1">{{ $setting->showroom_address ?: 'UGF & FF, Crescent Mall & Heights, Golfcity park, Lucknow 226002' }}</p>
        </div>
        <div>
          <p class="font-semibold text-electric">Service Center</p>
          <p class="mt-1">{{ $setting->service_address ?: 'Near Ravindralay, Opposite Railway Station, Cash and Pay Colony, Charbagh, Lucknow, Uttar Pradesh 226004' }}</p>
        </div>
      </div>

      <div class="md:col-span-3 text-sm text-white/70 space-y-2">
        <p class="font-bold uppercase tracking-wider text-white">Quick Links &amp; Contact</p>
        <div class="mt-3 flex flex-col gap-2">
          <a href="{{ route('home') }}#models" class="hover:text-electric">Tata Models</a>
          <a href="{{ route('home') }}#offers" class="hover:text-electric">Latest Offers</a>
          <a href="{{ route('service') }}" class="hover:text-electric">Book a Service</a>
          <a href="{{ route('home') }}#faqs" class="hover:text-electric">FAQs</a>
        </div>
        <div class="pt-3 border-t border-white/10 space-y-1">
          <p><a href="tel:{{ $setting->clean_phone }}" class="font-bold text-white hover:text-electric">{{ $setting->phone ?: '+91 82380 80088' }}</a></p>
          <p class="text-xs">{{ $setting->working_hours ?: 'Mon – Sun · 10:00 AM – 7:00 PM' }}</p>
          @if($setting->email)<p class="text-xs"><a href="mailto:{{ $setting->email }}" class="hover:text-electric">{{ $setting->email }}</a></p>@endif
        </div>
      </div>
    </div>
    <div class="mx-auto mt-10 flex max-w-7xl flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-5 text-xs text-white/40">
      <span>© {{ date('Y') }} BR Tata Motors. All rights reserved.</span>
      <a href="{{ route('admin.login') }}" class="hover:text-white/70">Admin Portal</a>
    </div>
  </footer>

  <aside class="contact-rail fixed bottom-6 right-6 z-30 hidden flex-col gap-3 md:flex" aria-label="Contact BR Tata Motors">
    <a href="https://wa.me/{{ $setting->clean_whatsapp }}?text={{ urlencode('Provide your *Name:* and *Location:* to get started') }}" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-xl transition hover:scale-105">
      <svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 3.5A11.8 11.8 0 0 0 12.08 0C5.56 0 .26 5.3.26 11.82c0 2.08.54 4.1 1.57 5.88L.15 24l6.45-1.69a11.8 11.8 0 0 0 5.47 1.35h.01c6.52 0 11.82-5.3 11.82-11.82 0-3.16-1.23-6.13-3.4-8.34ZM12.08 21.6h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.83 1 1.02-3.73-.24-.38a9.8 9.8 0 1 1 8.42 4.69Zm5.38-7.35c-.29-.14-1.71-.84-1.98-.94-.27-.1-.47-.14-.67.14-.2.29-.76.94-.93 1.13-.17.19-.34.22-.63.07-1.71-.85-2.83-1.52-3.96-3.45-.3-.52.3-.48.86-1.6.1-.2.05-.37-.03-.51-.07-.14-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.29-1.03 1.01-1.03 2.47s1.06 2.87 1.2 3.07c.14.2 2.08 3.18 5.04 4.46 1.87.81 2.6.88 3.54.74.57-.09 1.71-.7 1.95-1.38.24-.68.24-1.26.17-1.38-.07-.12-.27-.2-.56-.34Z"/></svg>
    </a>
    <a href="tel:{{ $setting->clean_phone }}" aria-label="Call BR Tata Motors" class="flex h-14 w-14 items-center justify-center rounded-full bg-tata text-white shadow-xl transition hover:scale-105">
      <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.1 5.18 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L9 10.73a16 16 0 0 0 4.27 4.27l1.27-1.27a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"/></svg>
    </a>
  </aside>

  <div id="mobile-cta" class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-around border-t border-slate-200 bg-white/95 px-3 py-2 shadow-2xl backdrop-blur md:hidden">
    <a href="tel:{{ $setting->clean_phone }}" class="flex min-w-[64px] flex-col items-center gap-1 text-[10px] font-bold text-slate-600">
      <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.1 5.18 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L9 10.73a16 16 0 0 0 4.27 4.27l1.27-1.27a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"/></svg>
      <span>CALL</span>
    </a>
    <a href="https://wa.me/{{ $setting->clean_whatsapp }}?text={{ urlencode('Provide your *Name:* and *Location:* to get started') }}" target="_blank" rel="noopener noreferrer" class="flex min-w-[64px] flex-col items-center gap-1 text-[10px] font-bold text-slate-600">
      <svg aria-hidden="true" class="h-5 w-5 text-[#25D366]" viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 3.5A11.8 11.8 0 0 0 12.08 0C5.56 0 .26 5.3.26 11.82c0 2.08.54 4.1 1.57 5.88L.15 24l6.45-1.69a11.8 11.8 0 0 0 5.47 1.35h.01c6.52 0 11.82-5.3 11.82-11.82 0-3.16-1.23-6.13-3.4-8.34ZM12.08 21.6h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.83 1 1.02-3.73-.24-.38a9.8 9.8 0 1 1 8.42 4.69Zm5.38-7.35c-.29-.14-1.71-.84-1.98-.94-.27-.1-.47-.14-.67.14-.2.29-.76.94-.93 1.13-.17.19-.34.22-.63.07-1.71-.85-2.83-1.52-3.96-3.45-.3-.52.3-.48.86-1.6.1-.2.05-.37-.03-.51-.07-.14-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.29-1.03 1.01-1.03 2.47s1.06 2.87 1.2 3.07c.14.2 2.08 3.18 5.04 4.46 1.87.81 2.6.88 3.54.74.57-.09 1.71-.7 1.95-1.38.24-.68.24-1.26.17-1.38-.07-.12-.27-.2-.56-.34Z"/></svg>
      <span>WHATSAPP</span>
    </a>
    <button data-open-form type="button" class="flex h-11 items-center justify-center rounded-full bg-electric px-7 text-xs font-extrabold text-ink shadow-lg">GET OFFER</button>
  </div>

  <!-- Lead Modal -->
  <div id="form-modal" class="modal-hidden fixed inset-0 z-50 grid place-items-end bg-ink/70 p-0 backdrop-blur-sm sm:place-items-center sm:p-5" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal-card max-h-[95vh] w-full overflow-y-auto rounded-t-3xl bg-white p-6 text-ink shadow-2xl sm:max-w-md sm:rounded-3xl sm:p-8">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-extrabold uppercase tracking-[.2em] text-electric">BR Tata Motors</p>
          <h2 id="modal-title" class="mt-2 text-2xl font-extrabold">Get your best offer</h2>
        </div>
        <button id="close-modal" type="button" class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-xl text-slate-500" aria-label="Close form">×</button>
      </div>
      <form id="modal-form" class="mt-6 space-y-3">
        <div class="hp-field" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off" /></label></div>
        <input type="hidden" name="form_started_at" value="" />
        <input type="hidden" name="selected_offer_id" value="" />
        <input type="hidden" name="utm_source" value="{{ request('utm_source') }}" />
        <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}" />
        <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}" />
        <label id="modal-model-field" class="block text-xs font-bold text-slate-600">CHOOSE MODEL
          <select name="model" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-electric">
            <option value="">Select Tata model</option>
            @foreach(($cars ?? []) as $car)
              <option value="{{ $car->name }}">{{ $car->name }}</option>
            @endforeach
          </select>
        </label>
        <label id="modal-offer-field" class="hidden block text-xs font-bold text-slate-600">SELECT OFFER
          <select name="offer_choice" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-electric">
            <option value="">Select an active offer</option>
            @isset($offers)
              @foreach($offers as $offer)
                <option value="{{ $offer->id }}">{{ $offer->title }}</option>
              @endforeach
            @endisset
          </select>
        </label>
        <p id="selected-offer" class="hidden rounded-xl bg-sky-50 px-4 py-3 text-sm font-bold text-tata"></p>
        <label class="block text-xs font-bold text-slate-600">FULL NAME<input name="name" required placeholder="Enter your name" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-electric" /></label>
        <label class="block text-xs font-bold text-slate-600">MOBILE NUMBER<input name="mobile" required type="tel" pattern="[0-9]{10}" placeholder="10-digit mobile number" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-electric" /></label>
        <label class="block text-xs font-bold text-slate-600">EMAIL (OPTIONAL)<input name="email" type="email" placeholder="you@example.com" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-electric" /></label>
        <label class="block text-xs font-bold text-slate-600">CITY<input name="city" required value="Lucknow" placeholder="Your city" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-electric" /></label>
        <button type="submit" class="w-full rounded-xl bg-tata py-4 text-sm font-extrabold text-white transition hover:bg-electric hover:text-ink">GET MY BEST OFFER</button>
        <p class="text-center text-[11px] text-slate-400">🔒 Your information is safe with BR Tata Motors.</p>
      </form>
      <div id="success-state" class="hidden py-8 text-center">
        <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-100 text-3xl text-emerald-600">✓</div>
        <h3 class="mt-5 text-2xl font-extrabold">Thank you!</h3>
        <p id="success-message" class="mt-2 text-sm leading-6 text-slate-500">Your Tata Motors enquiry has been received. Our team will contact you shortly.</p>
        <button id="success-close" type="button" class="mt-6 rounded-full bg-tata px-6 py-3 text-sm font-bold text-white">DONE</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      try {
        const sp = new URLSearchParams(window.location.search);
        const ref = (document.referrer || '').toLowerCase();
        let v = '';
        if (sp.has('fbclid') || /facebook|meta|instagram|fb/i.test(sp.get('utm_source') || '') || /facebook\.com|instagram\.com|fb\.me/i.test(ref)) {
          v = 'Meta';
        } else if (sp.has('gclid') || sp.has('gbraid') || sp.has('wbraid') || /google|adwords/i.test(sp.get('utm_source') || '') || /google\./i.test(ref)) {
          v = 'Google';
        }
        if (v) sessionStorage.setItem('ad_vendor', v);
        ['utm_source', 'utm_medium', 'utm_campaign'].forEach((k) => {
          if (sp.get(k)) sessionStorage.setItem(k, sp.get(k));
        });
      } catch (e) {}

      const modal = document.getElementById('form-modal');
      const modalForm = document.getElementById('modal-form');
      const success = document.getElementById('success-state');
      const successMsg = document.getElementById('success-message');

      const openModal = (model, offerId, offerTitle) => {
        modalForm.classList.remove('hidden');
        success.classList.add('hidden');
        modal.classList.remove('modal-hidden');
        modal.classList.add('modal-visible');
        document.body.classList.add('overflow-hidden');

        const modelField = document.getElementById('modal-model-field');
        const offerField = document.getElementById('modal-offer-field');
        const selectedOffer = document.getElementById('selected-offer');

        modalForm.elements.model.value = model || '';
        modalForm.elements.selected_offer_id.value = offerId || '';
        modalForm.elements.offer_choice.value = offerId || '';

        if (offerId) {
          modelField.classList.add('hidden');
          modalForm.elements.model.required = false;
          offerField.classList.add('hidden');
          modalForm.elements.offer_choice.required = false;
          selectedOffer.textContent = `Selected offer: ${offerTitle || 'Current offer'}`;
          selectedOffer.classList.remove('hidden');
        } else if (modalForm.dataset.enquiry === 'Offer enquiry') {
          modelField.classList.add('hidden');
          modalForm.elements.model.required = false;
          offerField.classList.remove('hidden');
          modalForm.elements.offer_choice.required = true;
          selectedOffer.classList.add('hidden');
        } else {
          modelField.classList.remove('hidden');
          modalForm.elements.model.required = true;
          offerField.classList.add('hidden');
          modalForm.elements.offer_choice.required = false;
          selectedOffer.classList.add('hidden');
        }
      };

      const closeModal = () => {
        modal.classList.add('modal-hidden');
        modal.classList.remove('modal-visible');
        document.body.classList.remove('overflow-hidden');
      };

      document.querySelectorAll('[data-open-form]').forEach((button) => {
        button.addEventListener('click', () => {
          modalForm.dataset.enquiry = button.dataset.enquiry || 'Best Offer';
          openModal(button.dataset.model, button.dataset.offerId, button.dataset.offerTitle);
        });
      });

      modalForm?.elements.offer_choice?.addEventListener('change', (e) => {
        modalForm.elements.selected_offer_id.value = e.target.value;
      });

      document.getElementById('close-modal')?.addEventListener('click', closeModal);
      document.getElementById('success-close')?.addEventListener('click', closeModal);
      modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
      document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

      window.submitTataLead = async (form, onSuccess) => {
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;
        submitButton.disabled = true;
        submitButton.textContent = 'SUBMITTING...';

        const existingStatus = form.querySelector('[data-form-status]');
        if (existingStatus) existingStatus.remove();

        try {
          const payload = new FormData(form);
          if (form.dataset.enquiry) payload.set('enquiry_type', form.dataset.enquiry);

          const savedVendor = sessionStorage.getItem('ad_vendor');
          if (savedVendor) payload.set('vendor', savedVendor);
          ['utm_source', 'utm_medium', 'utm_campaign'].forEach((k) => {
            if (!payload.get(k) && sessionStorage.getItem(k)) {
              payload.set(k, sessionStorage.getItem(k));
            }
          });

          const csrfMeta = document.querySelector('meta[name=csrf-token]');
          const response = await fetch('{{ route('leads.store') }}', {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': csrfMeta ? csrfMeta.content : '',
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: payload
          });

          const result = await response.json().catch(() => null);
          if (!response.ok || !result || !result.success) {
            let errMessage = result?.message;
            if (result?.errors) {
              const firstErr = Object.values(result.errors).flat()[0];
              if (firstErr) errMessage = firstErr;
            }
            throw new Error(errMessage || 'Unable to save your enquiry. Please try again.');
          }

          onSuccess(result);
        } catch (error) {
          const message = error instanceof Error ? error.message : 'Unable to save your enquiry. Please try again.';
          const status = document.createElement('p');
          status.dataset.formStatus = 'true';
          status.className = 'mt-2 text-center text-xs font-semibold text-red-600';
          status.textContent = message;
          form.append(status);
        } finally {
          submitButton.disabled = false;
          submitButton.textContent = originalText;
        }
      };

      modalForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        window.submitTataLead(modalForm, (res) => {
          modalForm.classList.add('hidden');
          if (successMsg && res.message) successMsg.textContent = res.message;
          success.classList.remove('hidden');
        });
      });

      document.querySelectorAll('[data-lead-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
          e.preventDefault();
          window.submitTataLead(form, (res) => {
            const redirectUrl = form.dataset.redirect;
            if (redirectUrl) {
              window.location.href = redirectUrl;
              return;
            }
            form.reset();
            openModal();
            modalForm.classList.add('hidden');
            if (successMsg && res.message) successMsg.textContent = res.message;
            success.classList.remove('hidden');
          });
        });
      });

      const menuButton = document.getElementById('menu-button');
      const mobileMenu = document.getElementById('mobile-menu');
      const iconOpen = document.getElementById('menu-icon-open');
      const iconClose = document.getElementById('menu-icon-close');
      const toggleMobileMenu = (forceClose = false) => {
        if (!mobileMenu || !menuButton) return;
        const willOpen = forceClose ? false : mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', !willOpen);
        menuButton.setAttribute('aria-expanded', String(willOpen));
        iconOpen?.classList.toggle('hidden', willOpen);
        iconClose?.classList.toggle('hidden', !willOpen);
      };
      menuButton?.addEventListener('click', (e) => { e.stopPropagation(); toggleMobileMenu(); });
      mobileMenu?.querySelectorAll('a, button').forEach((item) => item.addEventListener('click', () => toggleMobileMenu(true)));
    })();
  </script>
  @stack('scripts')
</body>
</html>
