@extends('layouts.admin')
@section('title', 'Testimonials')
@section('page_heading', 'Customer Testimonials')
@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-sm text-slate-500">Manage verified customer stories displayed on the homepage</p>
        <h2 class="text-3xl font-black">Testimonials</h2>
    </div>
    <a class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-sky-600/20 hover:bg-sky-700" href="{{ route('admin.testimonials.create') }}">+ Add Testimonial</a>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-[#071426] text-xs uppercase tracking-wider text-slate-300">
                <tr>
                    <th class="px-5 py-4">Customer</th>
                    <th class="px-5 py-4">Review</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-5 py-4 font-bold">
                        {{ $item->customer_name }}
                        @if($item->car_model)<span class="block text-xs font-normal text-slate-500">{{ $item->car_model }}</span>@endif
                        <span class="mt-1 inline-block text-xs text-amber-500">{{ str_repeat('★', $item->rating) }}</span>
                    </td>
                    <td class="px-5 py-4 text-slate-600 max-w-md">{{ \Illuminate\Support\Str::limit($item->content, 130) }}</td>
                    <td class="px-5 py-4">
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $item->is_active ? 'Active' : 'Inactive' }}</span>
                        <form class="mt-2 inline-block" method="POST" action="{{ route('admin.testimonials.toggle', $item) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="is_active" value="{{ $item->is_active ? 0 : 1 }}">
                            <button class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold text-slate-600 hover:border-sky-400">{{ $item->is_active ? 'Hide' : 'Show' }}</button>
                        </form>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a class="mr-4 font-bold text-sky-600 hover:text-sky-800" href="{{ route('admin.testimonials.edit', $item) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('admin.testimonials.destroy', $item) }}">
                            @csrf @method('DELETE')
                            <button class="font-bold text-red-500 hover:text-red-700" onclick="return confirm('Delete this testimonial?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-12 text-center text-slate-500">No testimonials found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $items->links() }}</div>
@endsection
