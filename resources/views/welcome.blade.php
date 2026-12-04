@extends('layouts.public')

@push('head')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <style>
    .offers-swiper .swiper-pagination-bullet { background: #cbd5e1; opacity: 1; width: 10px; height: 10px; transition: all .25s ease; }
    .offers-swiper .swiper-pagination-bullet-active { background: #003366; width: 28px; border-radius: 999px; }
    .testimonials-swiper .swiper-pagination-bullet { background: rgba(255,255,255,.35); opacity: 1; width: 10px; height: 10px; transition: all .25s ease; }
    .testimonials-swiper .swiper-pagination-bullet-active { background: #00AEEF; width: 28px; border-radius: 999px; }
    .offers-swiper .swiper-slide, .testimonials-swiper .swiper-slide { height: auto; display: flex; }
  </style>
@endpush

@section('content')
  <!-- Hero Slider Section -->
  <section id="hero-slider-section" class="relative isolate w-full overflow-hidden bg-ink text-white pt-[74px]">
    @if($sliders->count() > 0)
      <div id="hero-carousel" class="relative w-full overflow-hidden" data-slider-count="{{ $sliders->count() }}">
        <div id="slider-track" class="relative flex w-full transition-transform duration-700 ease-out">
          @foreach($sliders as $index => $slider)
            <div class="slider-slide relative w-full shrink-0 flex-none" data-slide-index="{{ $index }}">
              @if($slider->link)<a href="{{ $slider->link }}" class="block w-full focus:outline-none">@endif
              <picture class="block w-full">
                @if($slider->mobile_image)<source media="(max-width: 767px)" srcset="{{ $slider->mobile_image_url }}">@endif
                <img src="{{ $slider->image_url }}" alt="{{ $slider->title ?: 'BR Tata Motors Banner' }}" class="block h-auto w-full object-cover" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
              </picture>
              @if($slider->link)</a>@endif
            </div>
          @endforeach
        </div>
        @if($sliders->count() > 1)
          <button id="slider-prev" type="button" aria-label="Previous banner" class="absolute left-3 top-1/2 -translate-y-1/2 z-20 grid h-11 w-11 place-items-center rounded-full bg-ink/60 text-white backdrop-blur-md hover:bg-electric hover:text-ink">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 19l-7-7 7-7"/></svg>
          </button>
          <button id="slider-next" type="button" aria-label="Next banner" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 grid h-11 w-11 place-items-center rounded-full bg-ink/60 text-white backdrop-blur-md hover:bg-electric hover:text-ink">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
          </button>
          <div id="slider-dots" class="absolute bottom-4 inset-x-0 z-20 flex justify-center gap-2">
            @foreach($sliders as $index => $slider)
              <button type="button" data-index="{{ $index }}" aria-label="Go to banner {{ $index + 1 }}" class="slider-dot h-2.5 rounded-full transition-all duration-300 {{ $loop->first ? 'w-8 bg-electric' : 'w-2.5 bg-white/50 hover:bg-white' }}"></button>
            @endforeach
          </div>
        @endif
      </div>
    @else
      <picture class="block w-full">
        <source media="(max-width: 767px)" srcset="{{ asset('storage/sliders/mobile-banner.jpg') }}">
        <img src="{{ asset('storage/sliders/brtata-banner.jpg') }}" alt="BR Tata Motors Banner" class="block h-auto w-full object-cover" fetchpriority="high">
      </picture>
    @endif
  </section>

  <!-- Featured Tata Cars Section -->
  <section id="models" class="mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-24">
    <div class="flex flex-wrap items-end justify-between gap-5">
      <div>
        <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">BEEAAR Tata Motors Lineup</p>
        <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">Featured Tata Models</h2>
        <p class="mt-3 max-w-xl text-slate-500">Explore Tata SUVs, hatchbacks, sedans, and pure EV cars available at BR Tata Motors, Lucknow.</p>
      </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-2 text-xs font-bold" role="tablist" aria-label="Filter Tata cars">
      <button type="button" data-filter="all" class="model-filter rounded-full bg-tata px-4 py-2 text-white transition" role="tab" aria-selected="true">All Cars</button>
      <button type="button" data-filter="suv" class="model-filter rounded-full bg-slate-100 px-4 py-2 text-slate-600 transition hover:bg-slate-200" role="tab" aria-selected="false">SUVs</button>
      <button type="button" data-filter="hatchback" class="model-filter rounded-full bg-slate-100 px-4 py-2 text-slate-600 transition hover:bg-slate-200" role="tab" aria-selected="false">Hatchbacks</button>
      <button type="button" data-filter="sedan" class="model-filter rounded-full bg-slate-100 px-4 py-2 text-slate-600 transition hover:bg-slate-200" role="tab" aria-selected="false">Sedans</button>
      <button type="button" data-filter="electric" class="model-filter rounded-full bg-slate-100 px-4 py-2 text-slate-600 transition hover:bg-slate-200" role="tab" aria-selected="false">Electric (EV)</button>
    </div>

    <div id="model-track" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @forelse($cars as $car)
        <article class="model-card flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl" data-category="{{ \Illuminate\Support\Str::lower($car->category ?? 'suv') }}">
          <div class="relative h-52 overflow-hidden bg-gradient-to-br from-slate-100 to-slate-200">
            @if($car->image_url)
              <img loading="lazy" class="h-full w-full object-contain p-3 transition duration-500 hover:scale-105" src="{{ $car->image_url }}" alt="{{ $car->name }}" />
            @else
              <div class="grid h-full place-items-center text-5xl font-black text-slate-300">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($car->name, 0, 1)) }}</div>
            @endif
            @if($car->category)
              <span class="absolute right-4 top-4 rounded-full bg-tata/90 px-3 py-1 text-[11px] font-bold text-white">{{ $car->category }}</span>
            @endif
          </div>
          <div class="flex flex-1 flex-col p-6">
            <div class="flex items-start justify-between gap-2">
              <div>
                <h3 class="text-2xl font-black text-ink">{{ $car->name }}</h3>
                @if($car->tagline)<p class="text-xs font-semibold text-sky-600">{{ $car->tagline }}</p>@endif
              </div>
              <div class="text-right">
                <strong class="block text-base font-black text-tata">{{ $car->ex_showroom_price ?: $car->price ?: 'Contact us' }}</strong>
                <span class="text-[11px] text-slate-400">Starting Ex-Showroom</span>
              </div>
            </div>
            @if($car->variants_info)<p class="mt-2 text-xs font-bold text-emerald-700">{{ $car->variants_info }}</p>@endif
            @if($car->description)<p class="mt-2 text-sm leading-6 text-slate-500">{{ $car->description }}</p>@endif

            <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-4 text-[11px]">
              <div><span class="block text-slate-400">Engine</span><strong class="text-slate-800">{{ $car->engine_details ?: 'Revotron' }}</strong></div>
              <div><span class="block text-slate-400">Power</span><strong class="text-slate-800">{{ $car->power_details ?: 'High Torque' }}</strong></div>
              <div><span class="block text-slate-400">Gearbox</span><strong class="text-slate-800">{{ $car->transmission ?: 'MT / AT' }}</strong></div>
            </div>

            <button data-model="{{ $car->name }}" data-open-form type="button" class="mt-5 w-full rounded-xl bg-slate-900 py-3 text-center text-xs font-extrabold uppercase tracking-wider text-white transition hover:bg-tata">
              Get On-Road Price for {{ $car->name }} ↗
            </button>
          </div>
        </article>
      @empty
        <p class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-500">Tata Motors models will appear here shortly.</p>
      @endforelse
    </div>
  </section>

  <!-- Get a Quote in Whatsapp | Email (Matches Reference Banner Section after Featured Tata Models) -->
  <section id="quick-quote" class="relative overflow-hidden bg-[#0a235a] bg-cover bg-center px-4 py-14 text-white sm:py-16 lg:px-8" style="background-image: url('{{ asset('storage/sliders/quote-banner-bg.jpg') }}');">
    <div class="absolute inset-0 bg-[#061844]/75 lg:bg-[#061844]/40"></div>
    <div class="relative z-10 mx-auto max-w-[460px] rounded-3xl bg-[#071c4d]/85 p-6 shadow-2xl ring-1 ring-white/15 backdrop-blur-sm sm:p-8 lg:bg-[#071c4d]/75">
      <div class="text-center">
        <h2 class="text-3xl font-extrabold leading-tight tracking-wide text-white sm:text-[36px]">
          Get a quote in<br />Whatsapp | Email
        </h2>
        <p class="mt-2 text-xs font-medium text-sky-200/90">Instant on-road price &amp; best BR Tata Motors offers</p>
      </div>

      <form data-lead-form data-enquiry="Quick Quote" data-redirect="{{ route('thank-you') }}" class="mt-6 space-y-3.5">
        <div class="hp-field" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off" /></label></div>
        <input type="hidden" name="form_started_at" value="" />
        <input type="hidden" name="utm_source" value="{{ request('utm_source') }}" />
        <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}" />
        <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}" />

        <div>
          <input type="text" name="name" required placeholder="Your Full Name*" aria-label="Your Full Name"
                 class="h-12 w-full rounded-xl border border-transparent bg-white px-4 text-sm font-medium text-slate-900 placeholder-slate-600 shadow-sm outline-none transition focus:border-electric focus:ring-4 focus:ring-electric/30" />
        </div>

        <div>
          <input type="tel" name="mobile" required pattern="[0-9]{10}" maxlength="10" placeholder="Your Phone Number*" aria-label="Your Phone Number"
                 class="h-12 w-full rounded-xl border border-transparent bg-white px-4 text-sm font-medium text-slate-900 placeholder-slate-600 shadow-sm outline-none transition focus:border-electric focus:ring-4 focus:ring-electric/30" />
        </div>

        <div>
          <input type="email" name="email" placeholder="Enter your Email" aria-label="Enter your Email"
                 class="h-12 w-full rounded-xl border border-transparent bg-white px-4 text-sm font-medium text-slate-900 placeholder-slate-600 shadow-sm outline-none transition focus:border-electric focus:ring-4 focus:ring-electric/30" />
        </div>

        <div class="relative">
          <select name="model" required aria-label="Select Model"
                  class="h-12 w-full appearance-none rounded-xl border border-transparent bg-white px-4 pr-10 text-sm font-medium text-slate-900 shadow-sm outline-none transition focus:border-electric focus:ring-4 focus:ring-electric/30">
            <option value="">--Select Model--</option>
            @foreach($cars as $car)
              <option value="{{ $car->name }}">{{ $car->name }}</option>
            @endforeach
          </select>
          <svg aria-hidden="true" class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
        </div>

        <div>
          <input type="text" name="city" required placeholder="Enter City Name*" aria-label="Enter City Name"
                 class="h-12 w-full rounded-xl border border-transparent bg-white px-4 text-sm font-medium text-slate-900 placeholder-slate-600 shadow-sm outline-none transition focus:border-electric focus:ring-4 focus:ring-electric/30" />
        </div>

        <button type="submit"
                class="mt-1 h-12 w-full rounded-xl bg-[#002856] text-sm font-extrabold uppercase tracking-widest text-white shadow-lg ring-1 ring-white/20 transition hover:bg-electric hover:text-ink">
          SUBMIT
        </button>

        <p class="text-center text-[11px] text-white/70">Instant WhatsApp/Email quote · Auto-synced with BR Tata CRM</p>
      </form>
    </div>
  </section>

  <!-- Offers Carousel Section -->
  <section id="offers" class="bg-white px-5 py-20 lg:px-8 lg:py-24">
    <div class="mx-auto max-w-7xl">
      <div class="flex flex-wrap items-end justify-between gap-5">
        <div>
          <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">BR Tata Motors Benefits</p>
          <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">Offers made for your drive</h2>
          <p class="mt-3 max-w-xl text-slate-500">Unlock festive, corporate, exchange, and EV finance offers exclusively at BR Tata Motors.</p>
        </div>
        <div class="flex items-center gap-3">
          <div class="hidden items-center gap-2 sm:flex">
            <button id="offers-prev" type="button" aria-label="Previous offer" class="grid h-11 w-11 place-items-center rounded-full border border-slate-200 bg-white text-tata shadow-sm transition hover:border-tata hover:bg-tata hover:text-white">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button id="offers-next" type="button" aria-label="Next offer" class="grid h-11 w-11 place-items-center rounded-full border border-slate-200 bg-white text-tata shadow-sm transition hover:border-tata hover:bg-tata hover:text-white">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
            </button>
          </div>
          <button data-open-form data-enquiry="Offer enquiry" type="button" class="rounded-full border border-tata px-5 py-3 text-xs font-extrabold text-tata transition hover:bg-tata hover:text-white">GET OFFER ASSISTANCE ↗</button>
        </div>
      </div>

      @if($offers->count() > 0)
        <div class="swiper offers-swiper mt-10 pb-12">
          <div class="swiper-wrapper">
            @foreach($offers as $offer)
              <div class="swiper-slide">
                <article class="group flex w-full flex-col overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                  <div class="relative h-56 overflow-hidden bg-gradient-to-br from-tata to-slate-900">
                    @if($offer->image_url)
                      <img loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $offer->image_url }}" alt="{{ $offer->title }}" />
                    @else
                      <span class="absolute inset-0 grid place-items-center px-8 text-center text-2xl font-black text-white">{{ $offer->title }}</span>
                    @endif
                    @if($offer->badge)
                      <span class="absolute left-4 top-4 rounded-full bg-electric px-3 py-1 text-[11px] font-extrabold uppercase tracking-wide text-ink shadow">{{ $offer->badge }}</span>
                    @endif
                  </div>
                  <div class="flex flex-1 flex-col p-6">
                    <h3 class="text-lg font-black text-ink">{{ $offer->title }}</h3>
                    <p class="mt-2 text-xs leading-5 text-slate-600">{{ $offer->description ?: 'Contact BR Tata Motors for personalised benefits, finance assistance and exchange support.' }}</p>
                    <p class="mt-3 text-xs text-slate-500"><strong class="text-tata">Validity:</strong> {{ $offer->starts_at || $offer->ends_at ? (($offer->starts_at ? $offer->starts_at->format('d M Y') : 'Now') . ' – ' . ($offer->ends_at ? $offer->ends_at->format('d M Y') : 'Until further notice')) : 'Limited Period Offer' }}</p>
                    <button data-open-form data-enquiry="Offer enquiry" data-offer-id="{{ $offer->id }}" data-offer-title="{{ $offer->title }}" type="button" class="mt-auto pt-5 text-left text-sm font-extrabold text-tata transition hover:text-electric">CLAIM THIS OFFER ↗</button>
                  </div>
                </article>
              </div>
            @endforeach
          </div>
          <div id="offers-pagination" class="swiper-pagination !bottom-0"></div>
        </div>
      @else
        <div class="mt-10 rounded-3xl border border-dashed border-slate-300 p-10 text-center">
          <h3 class="text-xl font-extrabold">Personalised Tata offers are available</h3>
          <p class="mt-2 text-sm text-slate-500">Contact our team for the latest Tata Motors benefits and exchange bonus.</p>
          <button data-open-form data-enquiry="Offer enquiry" type="button" class="mt-5 rounded-full bg-tata px-6 py-3 text-sm font-extrabold text-white">GET BEST OFFER</button>
        </div>
      @endif
    </div>
  </section>

  <!-- Videos Section -->
  @if($videos->count() > 0)
  <section id="videos" class="bg-slate-50 px-5 py-20 lg:px-8 lg:py-24">
    <div class="mx-auto max-w-7xl">
      <div class="text-center">
        <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">See it in motion</p>
        <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">BR Tata Motors Videos</h2>
        <p class="mx-auto mt-3 max-w-xl text-slate-500">Explore Tata design, 5-star safety, and EV innovation before your test drive.</p>
      </div>
      <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($videos as $video)
          <article class="overflow-hidden rounded-3xl bg-white shadow-lg shadow-slate-200/70">
            <div class="relative {{ $video->is_shorts ? 'aspect-[9/16]' : 'aspect-video' }} overflow-hidden bg-slate-900">
              <iframe class="absolute inset-0 h-full w-full" src="{{ $video->embed_url }}" title="{{ $video->title }}" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="p-5">
              <h3 class="text-lg font-extrabold">{{ $video->title }}</h3>
              <a href="{{ $video->watch_url }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-extrabold text-tata hover:text-electric">WATCH ON YOUTUBE ↗</a>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- Why Choose Us Section (from brtatamotors.com) -->
  <section id="why-us" class="mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-24">
    <div class="text-center">
      <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">Think Tata Motors Think BR</p>
      <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">Why Choose BR Tata Motors?</h2>
    </div>
    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @foreach ([
        ['icons/trusted.png', 'Most Trusted Automobile Dealership', 'With years of expertise in the automobile industry, we have built a legacy of trust and reliability, making us the go-to destination for car buyers.'],
        ['icons/dealership.png', 'Pioneers in Automobile Dealership', 'We take pride in being at the forefront of automotive retail, offering cutting-edge solutions and an extensive range of Tata vehicles to meet every customer’s needs.'],
        ['icons/best-in-class.png', 'Best-in-Class Customer Experience', 'From inquiry to delivery, our seamless and transparent process ensures a delightful car-buying journey with personalized assistance at every step.'],
        ['icons/reputation.png', 'Customer-Centric Approach', 'Your satisfaction is our top priority. Our team is dedicated to understanding your requirements and providing solutions that best fit your lifestyle and budget.'],
        ['icons/technical-support.png', 'Unmatched Service & After-Sales Support', 'Our state-of-the-art service center, staffed with certified technicians, ensures top-notch maintenance and repair services, keeping your Tata vehicle in peak condition.'],
        ['icons/excellence.png', 'A Commitment to Excellence', 'At BR Tata, we go beyond selling cars—we build lifelong relationships with our customers, ensuring they always drive with confidence and peace of mind.'],
      ] as $pillar)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
          <img src="{{ asset('storage/' . $pillar[0]) }}" alt="{{ $pillar[1] }}" class="h-12 w-12 object-contain">
          <h3 class="mt-5 text-lg font-extrabold text-ink">{{ $pillar[1] }}</h3>
          <p class="mt-2 text-sm leading-6 text-slate-500">{{ $pillar[2] }}</p>
        </div>
      @endforeach
    </div>
  </section>

  <!-- Testimonials Carousel Section -->
  @if($testimonials->count() > 0)
  <section id="testimonials" class="bg-slate-900 px-5 py-20 text-white lg:px-8 lg:py-24">
    <div class="mx-auto max-w-7xl">
      <div class="flex flex-wrap items-end justify-between gap-5">
        <div>
          <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">Customer Stories</p>
          <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">Happy BR Tata Customers</h2>
          <p class="mt-2 max-w-xl text-sm text-white/65">Real ownership &amp; dealership experiences from Tata Motors buyers across Lucknow.</p>
        </div>
        <div class="hidden items-center gap-2 sm:flex">
          <button id="testimonials-prev" type="button" aria-label="Previous testimonial" class="grid h-11 w-11 place-items-center rounded-full border border-white/20 bg-white/5 text-white transition hover:border-electric hover:bg-electric hover:text-ink">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 19l-7-7 7-7"/></svg>
          </button>
          <button id="testimonials-next" type="button" aria-label="Next testimonial" class="grid h-11 w-11 place-items-center rounded-full border border-white/20 bg-white/5 text-white transition hover:border-electric hover:bg-electric hover:text-ink">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
          </button>
        </div>
      </div>

      <div class="swiper testimonials-swiper mt-12 pb-12">
        <div class="swiper-wrapper">
          @foreach($testimonials as $testimonial)
            <div class="swiper-slide">
              <article class="flex w-full flex-col justify-between rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-sm transition hover:border-electric/40 hover:bg-white/[0.08]">
                <div>
                  <div class="flex items-center justify-between">
                    <div class="text-amber-400 text-base tracking-wider">{{ str_repeat('★', $testimonial->rating) }}</div>
                    <img src="{{ asset('storage/icons/testimonials-icon.png') }}" alt="" class="h-7 w-7 opacity-60 object-contain">
                  </div>
                  <p class="mt-5 text-sm leading-7 text-white/85">“{{ $testimonial->content }}”</p>
                </div>
                <div class="mt-6 flex items-center gap-3 border-t border-white/10 pt-4">
                  <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-electric/20 text-sm font-black text-electric">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($testimonial->customer_name, 0, 1)) }}
                  </div>
                  <div>
                    <p class="font-extrabold text-white">{{ $testimonial->customer_name }}</p>
                    @if($testimonial->car_model)<p class="text-xs text-electric">{{ $testimonial->car_model }}</p>@endif
                  </div>
                </div>
              </article>
            </div>
          @endforeach
        </div>
        <div id="testimonials-pagination" class="swiper-pagination !bottom-0"></div>
      </div>
    </div>
  </section>
  @endif

  <!-- Book a Test Drive CTA -->
  <section id="test-drive" class="relative overflow-hidden bg-tata px-5 py-20 text-white lg:px-8">
    <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-electric/20 blur-3xl"></div>
    <div class="relative mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-8">
      <div>
        <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">Feel the Tata Safety &amp; Drive</p>
        <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">Experience your BR Tata today.</h2>
        <p class="mt-4 max-w-xl text-white/75">Schedule a doorstep or showroom test drive at Sushant Golf City, Lucknow.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <button data-open-form data-enquiry="Test Drive Enquiry" type="button" class="rounded-full bg-white px-7 py-4 text-sm font-extrabold text-tata transition hover:bg-electric hover:text-ink">BOOK A TEST DRIVE →</button>
        <a href="{{ route('service') }}" class="rounded-full border border-white/40 px-7 py-4 text-sm font-extrabold text-white transition hover:bg-white/10">BOOK SERVICE →</a>
      </div>
    </div>
  </section>

  <!-- FAQs Section -->
  @if($faqs->count() > 0)
  <section id="faqs" class="mx-auto max-w-5xl px-5 py-20 lg:px-8 lg:py-24">
    <div class="text-center">
      <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">Got Questions?</p>
      <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">Frequently Asked Questions</h2>
    </div>
    <div class="mt-12 space-y-10">
      @foreach($faqs->groupBy('category') as $category => $items)
        <div>
          <h3 class="mb-4 text-lg font-black text-tata">{{ $category }}</h3>
          <div class="space-y-3">
            @foreach($items as $faq)
              <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" @if($loop->parent->first && $loop->first) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-ink">
                  <span>{{ $faq->question }}</span>
                  <span class="text-xl text-tata transition group-open:rotate-45">+</span>
                </summary>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $faq->answer }}</p>
              </details>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </section>
  @php
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f->question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
        ])->values()->all(),
    ];
  @endphp
  <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  // Offers Responsive Autoplay Carousel
  if (document.querySelector('.offers-swiper') && typeof Swiper !== 'undefined') {
    new Swiper('.offers-swiper', {
      slidesPerView: 1,
      spaceBetween: 20,
      rewind: true,
      speed: 650,
      grabCursor: true,
      autoplay: {
        delay: 3500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      pagination: {
        el: '#offers-pagination',
        clickable: true,
      },
      navigation: {
        prevEl: '#offers-prev',
        nextEl: '#offers-next',
      },
      breakpoints: {
        640: { slidesPerView: 1.4, spaceBetween: 20 },
        768: { slidesPerView: 2, spaceBetween: 24 },
        1024: { slidesPerView: {{ $offers->count() > 3 ? 3 : 2.3 }}, spaceBetween: 24 },
      },
    });
  }

  // Testimonials Responsive Autoplay Carousel
  if (document.querySelector('.testimonials-swiper') && typeof Swiper !== 'undefined') {
    new Swiper('.testimonials-swiper', {
      slidesPerView: 1,
      spaceBetween: 20,
      rewind: true,
      speed: 700,
      grabCursor: true,
      autoplay: {
        delay: 4200,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      pagination: {
        el: '#testimonials-pagination',
        clickable: true,
      },
      navigation: {
        prevEl: '#testimonials-prev',
        nextEl: '#testimonials-next',
      },
      breakpoints: {
        640: { slidesPerView: 1.25, spaceBetween: 20 },
        768: { slidesPerView: 2, spaceBetween: 24 },
        1024: { slidesPerView: {{ $testimonials->count() > 3 ? 3 : 2.2 }}, spaceBetween: 24 },
      },
    });
  }

  // Model Category Filtering
  const modelFilters = document.querySelectorAll('.model-filter');
  const modelCards = document.querySelectorAll('#model-track .model-card');
  modelFilters.forEach((filter) => {
    filter.addEventListener('click', () => {
      const selected = filter.dataset.filter;
      modelFilters.forEach((item) => {
        const active = item === filter;
        item.classList.toggle('bg-tata', active);
        item.classList.toggle('text-white', active);
        item.classList.toggle('bg-slate-100', !active);
        item.classList.toggle('text-slate-600', !active);
        item.setAttribute('aria-selected', String(active));
      });
      modelCards.forEach((card) => {
        const cat = (card.dataset.category || '').toLowerCase();
        card.classList.toggle('hidden', selected !== 'all' && cat !== selected);
      });
    });
  });

  // Hero Carousel
  const heroCarousel = document.getElementById('hero-carousel');
  if (heroCarousel) {
    const sliderTrack = document.getElementById('slider-track');
    const slides = heroCarousel.querySelectorAll('.slider-slide');
    const dots = heroCarousel.querySelectorAll('.slider-dot');
    const count = slides.length;
    let currentIndex = 0;
    let autoTimer = null;

    const goToSlide = (index) => {
      if (count <= 1 || !sliderTrack) return;
      currentIndex = (index + count) % count;
      sliderTrack.style.transform = `translateX(-${currentIndex * 100}%)`;
      dots.forEach((dot, i) => {
        dot.classList.toggle('w-8', i === currentIndex);
        dot.classList.toggle('bg-electric', i === currentIndex);
        dot.classList.toggle('w-2.5', i !== currentIndex);
        dot.classList.toggle('bg-white/50', i !== currentIndex);
      });
    };

    const startAuto = () => {
      if (count <= 1) return;
      if (autoTimer) clearInterval(autoTimer);
      autoTimer = setInterval(() => goToSlide(currentIndex + 1), 5000);
    };

    document.getElementById('slider-prev')?.addEventListener('click', () => { goToSlide(currentIndex - 1); startAuto(); });
    document.getElementById('slider-next')?.addEventListener('click', () => { goToSlide(currentIndex + 1); startAuto(); });
    dots.forEach((dot) => dot.addEventListener('click', () => { goToSlide(Number(dot.dataset.index)); startAuto(); }));
    startAuto();
  }
</script>
@endpush
