@extends('layouts.public')
@section('title', 'Book Tata Car Service | BR Tata Motors Lucknow')

@section('content')
  <section class="relative w-full overflow-hidden bg-ink pt-[74px]">
    <img src="{{ asset('storage/sliders/service-banner.jpg') }}" alt="BR Tata Motors Authorized Service Center" class="block h-auto w-full object-cover">
  </section>

  <!-- Book a Service Form -->
  <section id="service-form" class="bg-gradient-to-r from-[#002856] via-tata to-[#004b8d] px-4 py-14 text-white lg:px-8">
    <div class="mx-auto max-w-5xl">
      <div class="mb-8 text-center">
        <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">Authorized Tata Workshop · Charbagh, Lucknow</p>
        <h1 class="mt-2 text-3xl font-black sm:text-4xl">Book A Tata Car Service</h1>
        <p class="mt-2 text-sm text-white/75">Operating Hours: {{ $setting->service_hours ?: 'Mon – Sun · 9:30 AM – 6:30 PM' }}</p>
      </div>
      <form data-lead-form data-enquiry="Service Booking" data-redirect="{{ route('thank-you.service') }}" class="grid gap-4 rounded-3xl bg-white p-6 text-ink shadow-2xl sm:grid-cols-2 sm:p-8">
        <div class="hp-field" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off" /></label></div>
        <input type="hidden" name="utm_source" value="{{ request('utm_source') }}" />
        <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}" />
        <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}" />

        <label class="block text-xs font-bold text-slate-600">YOUR NAME*
          <input type="text" name="name" required placeholder="Enter your full name" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-electric">
        </label>
        <label class="block text-xs font-bold text-slate-600">MOBILE NUMBER*
          <input type="tel" name="mobile" required pattern="[0-9]{10}" placeholder="10-digit mobile number" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-electric">
        </label>
        <label class="block text-xs font-bold text-slate-600">VEHICLE REGISTRATION NUMBER*
          <input type="text" name="vehicle_reg_no" required placeholder="e.g. UP32 AB 1234" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm uppercase outline-none focus:border-electric">
        </label>
        <label class="block text-xs font-bold text-slate-600">TATA MODEL
          <select name="model" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-electric">
            <option value="">Select Tata model (Optional)</option>
            @foreach($cars as $car)
              <option value="{{ $car->name }}">{{ $car->name }}</option>
            @endforeach
          </select>
        </label>
        <label class="block text-xs font-bold text-slate-600">CITY
          <input type="text" name="city" value="Lucknow" placeholder="Lucknow" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-electric">
        </label>
        <label class="block text-xs font-bold text-slate-600">EMAIL (OPTIONAL)
          <input type="email" name="email" placeholder="you@example.com" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-electric">
        </label>
        <div class="sm:col-span-2">
          <button type="submit" class="w-full rounded-xl bg-tata py-4 text-sm font-black uppercase tracking-wider text-white shadow-lg transition hover:bg-electric hover:text-ink">Book Service Appointment →</button>
        </div>
      </form>
    </div>
  </section>

  <!-- Our Services Gallery -->
  <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
    <div class="text-center">
      <p class="text-xs font-extrabold uppercase tracking-[.25em] text-electric">Authorized Workshop</p>
      <h2 class="mt-2 text-3xl font-black sm:text-4xl">Our Service Capabilities</h2>
    </div>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
      @foreach(['service-1.jpg', 'service-2.jpg', 'service-3.jpg', 'service-4.jpg', 'service-5.jpg'] as $idx => $img)
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <img loading="lazy" src="{{ asset('storage/service/' . $img) }}" alt="BR Tata Service {{ $idx + 1 }}" class="h-48 w-full object-cover transition duration-500 hover:scale-105">
        </div>
      @endforeach
    </div>
  </section>

  <!-- Key Service Areas -->
  <section class="bg-white px-5 py-16 lg:px-8">
    <div class="mx-auto max-w-7xl">
      <h2 class="text-center text-3xl font-black sm:text-4xl">Key Service Areas</h2>
      <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
          ['service/Machanical-repair.png', 'Mechanical Repair', 'From engine diagnostics to suspension work, our expert technicians handle all mechanical repairs with precision.'],
          ['service/body-paint.png', 'Body Paint', 'Restore your car’s showroom shine with our professional body paint services and advanced paint booths.'],
          ['service/tyre-workshop.png', 'Tyre Workshop', 'Tyre replacement, wheel balancing, and precision alignment so your ride stays smooth and safe.'],
          ['service/battery.png', 'Battery Care', 'Battery health checks, replacements, and charging solutions from Tata-trained experts.'],
          ['service/genuine-parts.png', 'Tata Genuine Parts', 'We strictly use 100% Tata Motors Genuine Parts for maximum safety and durability.'],
          ['service/pick-up-drop.png', 'Car Pick-up & Drop', 'Convenient doorstep pick-up and drop facility within Lucknow city limits.'],
          ['service/roadside-assistance.png', '24x7 Roadside Assistance', 'Prompt roadside assistance for breakdowns, towing, or jumpstarts anytime.'],
        ] as $area)
          <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
            <img src="{{ asset('storage/' . $area[0]) }}" alt="{{ $area[1] }}" class="h-12 w-12 object-contain">
            <h3 class="mt-4 text-lg font-extrabold text-ink">{{ $area[1] }}</h3>
            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $area[2] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Service FAQs & Location Map -->
  <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-12">
      <div class="lg:col-span-7">
        <h2 class="text-3xl font-black">Service Center FAQs</h2>
        <div class="mt-6 space-y-6">
          @foreach($faqs->groupBy('category') as $category => $items)
            <div>
              <h3 class="mb-3 text-base font-black text-tata">{{ $category }}</h3>
              <div class="space-y-3">
                @foreach($items as $faq)
                  <details class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm" @if($loop->parent->first && $loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-ink">
                      <span>{{ $faq->question }}</span>
                      <span class="text-xl text-tata group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $faq->answer }}</p>
                  </details>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>
      <div class="lg:col-span-5">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
          <h3 class="text-xl font-black text-tata">Service Center Location</h3>
          <p class="mt-2 text-sm text-slate-600">{{ $setting->service_address ?: 'Near Ravindralay, Opposite Railway Station, Cash and Pay Colony, Charbagh, Lucknow, Uttar Pradesh 226004' }}</p>
          <div class="mt-4 overflow-hidden rounded-2xl">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3561.6727527634594!2d80.9911929736659!3d26.786699465497875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399be5004d33883d%3A0x117b27630c21cfdf!2sBR%20Tata%20Motors!5e0!3m2!1sen!2sin!4v1750076740862!5m2!1sen!2sin" width="100%" height="360" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if($faqs->count() > 0)
  @php
    $serviceFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f->question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
        ])->values()->all(),
    ];
  @endphp
  <script type="application/ld+json">{!! json_encode($serviceFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @endif
@endsection
