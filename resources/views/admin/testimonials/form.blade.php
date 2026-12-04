@extends('layouts.admin')
@section('title', ($item->exists ? 'Edit ' : 'Add ') . 'Testimonial')
@section('page_heading', ($item->exists ? 'Edit ' : 'Add ') . 'Testimonial')
@section('content')
<div class="mb-6">
    <a class="text-sm font-bold text-sky-600" href="{{ route('admin.testimonials.index') }}">← Back to Testimonials</a>
    <h2 class="mt-3 text-3xl font-black">{{ $item->exists ? 'Edit' : 'Add' }} Testimonial</h2>
</div>
<form class="max-w-3xl space-y-6 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-8" method="POST" action="{{ $item->exists ? route('admin.testimonials.update', $item) : route('admin.testimonials.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="text-sm font-bold">Customer Name<span class="required-marker">*</span><input class="admin-input" required name="customer_name" value="{{ old('customer_name', $item->customer_name) }}" placeholder="e.g. Arif Khan"></label>
        <label class="text-sm font-bold">Car Model / Headline<input class="admin-input" name="car_model" value="{{ old('car_model', $item->car_model) }}" placeholder="e.g. Tata Tigor / Nexon Owner"></label>
        <label class="text-sm font-bold">Rating (1-5)<input class="admin-input" type="number" min="1" max="5" required name="rating" value="{{ old('rating', $item->rating ?? 5) }}"></label>
        <label class="text-sm font-bold">Sort Order<input class="admin-input" type="number" min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"></label>
    </div>
    <label class="block text-sm font-bold">Testimonial Content<span class="required-marker">*</span><textarea class="admin-input" rows="4" required name="content">{{ old('content', $item->content) }}</textarea></label>
    <label class="flex items-center gap-3 text-sm font-bold"><input class="h-5 w-5 rounded text-sky-600" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))> Publish testimonial</label>
    <button class="rounded-xl bg-[#003366] px-6 py-3 font-bold text-white hover:bg-sky-600">Save Testimonial</button>
</form>
@endsection
