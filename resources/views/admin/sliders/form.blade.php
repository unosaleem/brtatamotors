@extends('layouts.admin')
@section('title', ($item->exists ? 'Edit ' : 'Add ') . 'Slider Banner')
@section('page_heading', ($item->exists ? 'Edit ' : 'Add ') . 'Slider Banner')
@section('content')
<div class="mb-6">
    <a class="text-sm font-bold text-sky-600 hover:text-sky-800" href="{{ route('admin.sliders.index') }}">← Back to Hero Sliders</a>
    <h2 class="mt-3 text-3xl font-black">{{ $item->exists ? 'Edit' : 'Add' }} Slider Banner</h2>
</div>
<form class="max-w-3xl space-y-6 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-8" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.sliders.update', $item) : route('admin.sliders.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="text-sm font-bold sm:col-span-2">Banner Title<input class="admin-input" name="title" value="{{ old('title', $item->title) }}" placeholder="e.g. Tata Nexon - Think Tata Motors Think BR"></label>
        <label class="text-sm font-bold">Badge<input class="admin-input" name="badge" value="{{ old('badge', $item->badge) }}" placeholder="e.g. Festive Deal"></label>
        <label class="text-sm font-bold">Display Order<input class="admin-input" type="number" min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"></label>
        <label class="text-sm font-bold sm:col-span-2">Click Action / Link<input class="admin-input" name="link" value="{{ old('link', $item->link) }}" placeholder="e.g. #models, #offers, or /service"></label>
        <div class="sm:col-span-2">
            <label class="text-sm font-bold">Desktop Banner Image @if(!$item->exists)<span class="required-marker">*</span>@endif
                <input class="admin-input" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/avif" {{ $item->exists ? '' : 'required' }}>
            </label>
            @if($item->image_url)<img class="mt-3 h-28 w-56 rounded-xl border border-slate-200 object-cover" src="{{ $item->image_url }}" alt="Desktop preview">@endif
        </div>
        <div class="sm:col-span-2">
            <label class="text-sm font-bold">Mobile Banner Image <span class="font-normal text-slate-500">(Optional)</span>
                <input class="admin-input" type="file" name="mobile_image" accept="image/jpeg,image/png,image/webp,image/avif">
            </label>
            @if($item->mobile_image)<img class="mt-3 h-28 w-20 rounded-xl border border-slate-200 object-cover" src="{{ $item->mobile_image_url }}" alt="Mobile preview">@endif
        </div>
        <label class="text-sm font-bold">Starts At<input class="admin-input" type="date" name="starts_at" value="{{ old('starts_at', optional($item->starts_at)->format('Y-m-d')) }}"></label>
        <label class="text-sm font-bold">Ends At<input class="admin-input" type="date" name="ends_at" value="{{ old('ends_at', optional($item->ends_at)->format('Y-m-d')) }}"></label>
    </div>
    <label class="flex items-center gap-3 text-sm font-bold">
        <input class="h-5 w-5 rounded text-sky-600" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
        Publish this slider banner
    </label>
    <button class="rounded-xl bg-[#003366] px-6 py-3 font-bold text-white transition hover:bg-sky-600">Save Slider Banner</button>
</form>
@endsection
