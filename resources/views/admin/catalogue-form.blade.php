@extends('layouts.admin')
@section('title', ($item->exists ? 'Edit ' : 'Add ') . rtrim(ucfirst($type), 's'))
@section('page_heading', ($item->exists ? 'Edit ' : 'Add ') . rtrim(ucfirst($type), 's'))
@section('content')
@php($isCar = $type === 'cars')
@php($isOffer = $type === 'offers')
@php($isVideo = $type === 'videos')
<div class="mb-6">
    <a class="text-sm font-bold text-sky-600" href="{{ route('admin.'.$type.'.index') }}">← Back to {{ ucfirst($type) }}</a>
    <h2 class="mt-3 text-3xl font-black">{{ $item->exists ? 'Edit' : 'Add' }} {{ rtrim(ucfirst($type), 's') }}</h2>
</div>
<form class="max-w-3xl space-y-6 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-8" method="POST" enctype="{{ ($isCar || $isOffer) ? 'multipart/form-data' : 'application/x-www-form-urlencoded' }}" action="{{ $item->exists ? route('admin.'.$type.'.update', $item) : route('admin.'.$type.'.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="text-sm font-bold">{{ $isCar ? 'Car name' : ($isOffer ? 'Offer title' : 'Video title') }}<span class="required-marker">*</span>
            <input class="admin-input" required name="{{ $isCar ? 'name' : 'title' }}" value="{{ old($isCar ? 'name' : 'title', $item->{$isCar ? 'name' : 'title'}) }}">
        </label>
        @if($isCar)
            <label class="text-sm font-bold">Category
                @php($category = old('category', $item->exists ? $item->category : 'SUV'))
                <select class="admin-input" name="category">
                    @foreach(['SUV', 'Sedan', 'Hatchback', 'Electric', 'MPV', 'Other'] as $option)
                        <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-bold">Tagline<input class="admin-input" name="tagline" value="{{ old('tagline', $item->tagline) }}" placeholder="e.g. It's #WayAhead"></label>
            <label class="text-sm font-bold">Variants info<input class="admin-input" name="variants_info" value="{{ old('variants_info', $item->variants_info) }}" placeholder="e.g. 51 Variants available"></label>
            <label class="text-sm font-bold">Engine details<input class="admin-input" name="engine_details" value="{{ old('engine_details', $item->engine_details) }}" placeholder="1.2L Revotron / 1.5L Revotorq"></label>
            <label class="text-sm font-bold">Power details<input class="admin-input" name="power_details" value="{{ old('power_details', $item->power_details) }}" placeholder="e.g. 120 PS @ 5500 rpm"></label>
            <label class="text-sm font-bold">Transmission<input class="admin-input" name="transmission" value="{{ old('transmission', $item->transmission) }}" placeholder="e.g. 6 Speed MT / DCA"></label>
            <label class="text-sm font-bold">Ex-showroom price<input class="admin-input" name="ex_showroom_price" value="{{ old('ex_showroom_price', $item->ex_showroom_price ?: $item->price) }}" placeholder="₹8,89,990*"></label>
            <label class="text-sm font-bold">Display order<input class="admin-input" type="number" min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"></label>
            <label class="text-sm font-bold">Slug<input class="admin-input" name="slug" value="{{ old('slug', $item->slug) }}"></label>
            <div class="sm:col-span-2">
                <label class="text-sm font-bold">Car image <span class="font-normal text-slate-500">(JPG, PNG, WebP or AVIF, max 5 MB)</span>
                    <input id="car-image" class="admin-input" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/avif">
                </label>
                <div class="mt-3 flex items-center gap-4">
                    <img id="image-preview" class="h-28 w-44 rounded-xl border border-slate-200 object-cover {{ $item->image_url ? '' : 'hidden' }}" src="{{ $item->image_url ?? '' }}" alt="Car image preview">
                    <span id="image-placeholder" class="text-sm text-slate-400 {{ $item->image_url ? 'hidden' : '' }}">Choose an image to preview it here.</span>
                </div>
            </div>
        @elseif($isOffer)
            <label class="text-sm font-bold">Badge<input class="admin-input" name="badge" placeholder="Limited time" value="{{ old('badge', $item->badge) }}"></label>
            <div class="sm:col-span-2">
                <label class="text-sm font-bold">Offer image <span class="font-normal text-slate-500">(JPG, PNG, WebP or AVIF, max 5 MB)</span>
                    <input id="offer-image" class="admin-input" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/avif">
                </label>
                <img id="offer-preview" class="mt-3 h-24 w-40 rounded-lg object-cover {{ $item->image_url ? '' : 'hidden' }}" src="{{ $item->image_url ?? '' }}" alt="Offer image preview">
            </div>
            <label class="text-sm font-bold">Starts at<input class="admin-input" type="date" name="starts_at" value="{{ old('starts_at', optional($item->starts_at)->format('Y-m-d')) }}"></label>
            <label class="text-sm font-bold">Ends at<input class="admin-input" type="date" name="ends_at" value="{{ old('ends_at', optional($item->ends_at)->format('Y-m-d')) }}"></label>
        @else
            <label class="text-sm font-bold sm:col-span-2">Video URL<span class="required-marker">*</span>
                <input class="admin-input" type="url" required name="url" value="{{ old('url', $item->url) }}" placeholder="https://www.youtube.com/watch?v=...">
            </label>
        @endif
    </div>
    @if(!$isVideo)
        <label class="block text-sm font-bold">Description<textarea class="admin-input" rows="4" name="description">{{ old('description', $item->description) }}</textarea></label>
    @endif
    <label class="flex items-center gap-3 text-sm font-bold">
        <input class="h-5 w-5 rounded text-sky-600" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
        Publish this {{ rtrim($type, 's') }}
    </label>
    <button class="rounded-xl bg-[#003366] px-6 py-3 font-bold text-white hover:bg-sky-600">Save {{ rtrim($type, 's') }}</button>
</form>
@endsection
