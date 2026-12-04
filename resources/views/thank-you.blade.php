@extends('layouts.public')
@section('title', 'Thank You | BR Tata Motors')

@section('content')
  <section class="relative w-full overflow-hidden bg-ink pt-[74px]">
    <img src="{{ asset('storage/sliders/tata-showroom-banner.jpg') }}" alt="BR Tata Motors" class="block max-h-[380px] w-full object-cover">
  </section>

  <section class="mx-auto max-w-3xl px-5 py-20 text-center">
    <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-emerald-100 text-4xl font-black text-emerald-600">✓</div>
    <h1 class="mt-6 text-3xl font-black text-tata sm:text-4xl">
      {{ $isService ? 'Your Service Appointment Request is Received!' : 'Thank You for Contacting BR Tata Motors!' }}
    </h1>
    <p class="mt-4 text-base leading-7 text-slate-600">
      {{ $isService
          ? 'Our authorized Tata Motors service advisor in Charbagh, Lucknow will call you shortly to confirm your slot.'
          : 'Our sales specialist at BR Tata Motors Lucknow will get back to you shortly with the best on-road price and offers.' }}
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-4">
      <a href="{{ route('home') }}" class="rounded-full bg-tata px-7 py-3.5 text-sm font-extrabold text-white hover:bg-electric hover:text-ink">← Back to Showroom</a>
      <a href="{{ route('service') }}" class="rounded-full border border-tata px-7 py-3.5 text-sm font-extrabold text-tata hover:bg-tata hover:text-white">Book Car Service</a>
    </div>
  </section>
@endsection
