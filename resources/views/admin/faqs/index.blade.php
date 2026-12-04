@extends('layouts.admin')
@section('title', 'FAQs')
@section('page_heading', 'Frequently Asked Questions')
@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-sm text-slate-500">Manage Showroom &amp; Service Center FAQs (auto-generates FAQPage SEO schema)</p>
        <h2 class="text-3xl font-black">FAQs</h2>
    </div>
    <a class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-sky-600/20 hover:bg-sky-700" href="{{ route('admin.faqs.create') }}">+ Add FAQ</a>
</div>

<form method="GET" class="mb-5 flex flex-wrap items-center gap-3">
    <label class="text-sm font-bold text-slate-600" for="page_filter">Page</label>
    <select id="page_filter" name="page_filter" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="all" @selected(($pageFilter ?? 'all') === 'all')>All Pages</option>
        <option value="home" @selected(($pageFilter ?? 'all') === 'home')>Showroom / Home</option>
        <option value="service" @selected(($pageFilter ?? 'all') === 'service')>Service Center</option>
    </select>
</form>

<div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-[#071426] text-xs uppercase tracking-wider text-slate-300">
                <tr>
                    <th class="px-5 py-4">Page / Category</th>
                    <th class="px-5 py-4">Question &amp; Answer</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-5 py-4">
                        <span class="rounded bg-sky-100 px-2 py-0.5 text-xs font-bold uppercase text-sky-800">{{ $item->page }}</span>
                        <span class="mt-1 block text-xs font-semibold text-slate-600">{{ $item->category }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-bold text-slate-900">{{ $item->question }}</div>
                        <div class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($item->answer, 120) }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $item->is_active ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a class="mr-4 font-bold text-sky-600 hover:text-sky-800" href="{{ route('admin.faqs.edit', $item) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('admin.faqs.destroy', $item) }}">
                            @csrf @method('DELETE')
                            <button class="font-bold text-red-500 hover:text-red-700" onclick="return confirm('Delete this FAQ?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-12 text-center text-slate-500">No FAQs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $items->links() }}</div>
@endsection
