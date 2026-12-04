@extends('layouts.admin')
@section('title', ($item->exists ? 'Edit ' : 'Add ') . 'FAQ')
@section('page_heading', ($item->exists ? 'Edit ' : 'Add ') . 'FAQ')
@section('content')
<div class="mb-6">
    <a class="text-sm font-bold text-sky-600" href="{{ route('admin.faqs.index') }}">← Back to FAQs</a>
    <h2 class="mt-3 text-3xl font-black">{{ $item->exists ? 'Edit' : 'Add' }} FAQ</h2>
</div>
<form class="max-w-3xl space-y-6 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-8" method="POST" action="{{ $item->exists ? route('admin.faqs.update', $item) : route('admin.faqs.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-3">
        <label class="text-sm font-bold">Page<span class="required-marker">*</span>
            <select class="admin-input" name="page" required>
                <option value="home" @selected(old('page', $item->page) === 'home')>Showroom / Home</option>
                <option value="service" @selected(old('page', $item->page) === 'service')>Service Center</option>
            </select>
        </label>
        <label class="text-sm font-bold">Category<span class="required-marker">*</span>
            <input class="admin-input" required name="category" value="{{ old('category', $item->category) }}" placeholder="e.g. General Queries">
        </label>
        <label class="text-sm font-bold">Sort Order
            <input class="admin-input" type="number" min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
        </label>
    </div>
    <label class="block text-sm font-bold">Question<span class="required-marker">*</span><input class="admin-input" required name="question" value="{{ old('question', $item->question) }}"></label>
    <label class="block text-sm font-bold">Answer<span class="required-marker">*</span><textarea class="admin-input" rows="4" required name="answer">{{ old('answer', $item->answer) }}</textarea></label>
    <label class="flex items-center gap-3 text-sm font-bold"><input class="h-5 w-5 rounded text-sky-600" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))> Publish FAQ</label>
    <button class="rounded-xl bg-[#003366] px-6 py-3 font-bold text-white hover:bg-sky-600">Save FAQ</button>
</form>
@endsection
