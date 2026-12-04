@extends('layouts.admin')
@section('title', 'Sign in')
@section('content')
<div class="mx-auto mt-10 max-w-md">
    <div class="mb-6 text-center">
        <img src="{{ asset('storage/logo.png') }}" alt="BR Tata Motors logo" class="mx-auto h-16 w-auto rounded-2xl bg-white p-2 object-contain shadow-lg">
        <h1 class="mt-5 text-3xl font-black text-slate-900">BR Tata Motors CMS</h1>
        <p class="mt-2 text-sm text-slate-500">Sign in to manage cars, sliders, offers, FAQs, and CRM leads.</p>
    </div>
    <form class="space-y-5 rounded-2xl border border-slate-100 bg-white p-6 shadow-xl sm:p-8" method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <label class="block text-sm font-bold">
            Email<span class="required-marker" aria-hidden="true">*</span><span class="sr-only">(required)</span>
            <input class="admin-input" type="email" name="email" placeholder="admin@brtatamotors.com" required value="{{ old('email') }}">
        </label>
        <label class="block text-sm font-bold">
            Password<span class="required-marker" aria-hidden="true">*</span><span class="sr-only">(required)</span>
            <input class="admin-input" type="password" name="password" placeholder="••••••••" required>
        </label>
        <button class="w-full rounded-xl bg-[#003366] py-3 font-bold text-white shadow-lg transition hover:bg-sky-600">Sign in to dashboard</button>
    </form>
</div>
@endsection
