@extends('layouts.admin')
@section('title', 'Website Settings')
@section('page_heading', 'Website & CRM Settings')
@section('content')
<div class="mb-6">
    <p class="text-sm text-slate-500">Configure SEO tags, showroom &amp; service addresses, WhatsApp, GTM, and Infoman eCRM Make.</p>
    <h2 class="mt-1 text-3xl font-black">Website Settings</h2>
</div>

<form class="max-w-4xl space-y-8" method="POST" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')

    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
        <h3 class="mb-5 border-b border-slate-100 pb-3 text-lg font-black text-slate-900">SEO &amp; Tracking Configuration</h3>
        <div class="space-y-5">
            <label class="block text-sm font-bold text-slate-800">
                Meta Title
                <input id="meta_title_input" class="admin-input" name="meta_title" value="{{ old('meta_title', $setting->meta_title) }}">
            </label>
            <label class="block text-sm font-bold text-slate-800">
                Meta Description
                <textarea id="meta_desc_input" rows="3" class="admin-input" name="meta_description">{{ old('meta_description', $setting->meta_description) }}</textarea>
            </label>
            <label class="block text-sm font-bold text-slate-800">
                Meta Keywords
                <input class="admin-input" name="meta_keywords" value="{{ old('meta_keywords', $setting->meta_keywords) }}">
            </label>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block text-sm font-bold text-slate-800">
                    Google Tag Manager ID
                    <input class="admin-input" name="gtm_id" value="{{ old('gtm_id', $setting->gtm_id) }}" placeholder="GTM-54DCHZKW">
                </label>
                <label class="block text-sm font-bold text-slate-800">
                    Infoman eCRM Make Value
                    <input class="admin-input" name="crm_make" value="{{ old('crm_make', $setting->crm_make) }}" placeholder="TATA">
                    <span class="mt-1 block text-xs font-normal text-slate-400">Sent as the Make field to Infoman eCRM API</span>
                </label>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
        <h3 class="mb-5 border-b border-slate-100 pb-3 text-lg font-black text-slate-900">Contact, Showroom &amp; Service Center</h3>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block text-sm font-bold text-slate-800">Phone Number<input class="admin-input" name="phone" value="{{ old('phone', $setting->phone) }}"></label>
            <label class="block text-sm font-bold text-slate-800">WhatsApp Number (with country code)<input class="admin-input" name="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}"></label>
            <label class="block text-sm font-bold text-slate-800">Official Email<input class="admin-input" type="email" name="email" value="{{ old('email', $setting->email) }}"></label>
            <label class="block text-sm font-bold text-slate-800">Showroom Hours<input class="admin-input" name="working_hours" value="{{ old('working_hours', $setting->working_hours) }}"></label>
            <label class="block text-sm font-bold text-slate-800">Service Center Hours<input class="admin-input" name="service_hours" value="{{ old('service_hours', $setting->service_hours) }}"></label>
            <label class="block text-sm font-bold text-slate-800">Facebook URL<input class="admin-input" type="url" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url) }}"></label>
            <label class="block text-sm font-bold text-slate-800">Instagram URL<input class="admin-input" type="url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}"></label>
            <label class="block text-sm font-bold text-slate-800">LinkedIn URL<input class="admin-input" type="url" name="linkedin_url" value="{{ old('linkedin_url', $setting->linkedin_url) }}"></label>
            <label class="block text-sm font-bold text-slate-800 sm:col-span-2">Showroom Address<textarea rows="2" class="admin-input" name="showroom_address">{{ old('showroom_address', $setting->showroom_address) }}</textarea></label>
            <label class="block text-sm font-bold text-slate-800 sm:col-span-2">Service Center Address<textarea rows="2" class="admin-input" name="service_address">{{ old('service_address', $setting->service_address) }}</textarea></label>
            <label class="block text-sm font-bold text-slate-800 sm:col-span-2">About / Footer Bio<textarea rows="2" class="admin-input" name="address">{{ old('address', $setting->address) }}</textarea></label>
        </div>
    </div>

    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-[#003366] px-8 py-4 font-bold text-white shadow-lg transition hover:bg-sky-600">
        Save All Settings
    </button>
</form>
@endsection
