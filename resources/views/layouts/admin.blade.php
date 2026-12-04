<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · BR Tata Motors</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .required-marker { color: #dc2626; margin-left: .2rem; }
        .admin-input {
            margin-top: .5rem;
            display: block;
            width: 100%;
            border-radius: .75rem;
            border: 1px solid #cbd5e1;
            padding: .7rem .85rem;
            font-weight: 400;
            outline: none;
            background: #fff;
        }
        .admin-input:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 3px #e0f2fe;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
@if(session('admin_id'))
<div id="mobile-backdrop" class="fixed inset-0 z-20 hidden bg-slate-950/50 lg:hidden" onclick="toggleSidebar()"></div>
<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-30 flex w-72 -translate-x-full flex-col bg-[#071426] text-white transition-transform lg:translate-x-0">
    <div class="flex items-center gap-3 border-b border-white/10 px-6 py-5">
        <img src="{{ asset('storage/logo.png') }}" alt="BR Tata Motors logo" class="h-10 w-10 rounded-xl bg-white p-1 object-contain">
        <div>
            <p class="font-black tracking-wide text-white">BR TATA MOTORS</p>
            <p class="text-xs text-sky-300">Admin CMS &amp; CRM</p>
        </div>
    </div>
    <nav class="flex-1 space-y-1.5 overflow-y-auto px-4 py-5">
        @foreach ([
            ['admin.dashboard', 'Dashboard', 'grid'],
            ['admin.sliders.index', 'Hero Sliders', 'image'],
            ['admin.cars.index', 'Tata Cars', 'car'],
            ['admin.offers.index', 'Offers', 'tag'],
            ['admin.videos.index', 'Videos', 'play'],
            ['admin.testimonials.index', 'Testimonials', 'quote'],
            ['admin.faqs.index', 'FAQs', 'help'],
            ['admin.leads.index', 'Leads & CRM', 'users'],
            ['admin.settings.edit', 'Settings', 'cog'],
        ] as $nav)
            <a href="{{ route($nav[0]) }}" class="{{ request()->routeIs(str_replace(['.index', '.edit'], '', $nav[0]).'*') ? 'bg-sky-500 text-white shadow-lg shadow-sky-500/25' : 'text-slate-300 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold transition">
                <svg aria-hidden="true" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    @if ($nav[2] === 'grid')
                        <path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>
                    @elseif ($nav[2] === 'image')
                        <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>
                    @elseif ($nav[2] === 'car')
                        <path d="m5 11 1.5-4h11L19 11m-14 0h14v6H5zm3 3h.01M16 14h.01M7 11h10"/>
                    @elseif ($nav[2] === 'tag')
                        <path d="m20 13-7 7-9-9V4h7l9 9Z"/><path d="M7.5 7.5h.01"/>
                    @elseif ($nav[2] === 'play')
                        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m10 9 5 3-5 3V9Z"/>
                    @elseif ($nav[2] === 'quote')
                        <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>
                    @elseif ($nav[2] === 'help')
                        <circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>
                    @elseif ($nav[2] === 'cog')
                        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/>
                    @else
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    @endif
                </svg>
                {{ $nav[1] }}
            </a>
        @endforeach
    </nav>
    <div class="space-y-2 border-t border-white/10 p-4">
        <a href="{{ route('home') }}" target="_blank" class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold text-sky-300 hover:bg-white/10 hover:text-white">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            <span>View Live Site</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button aria-label="Sign out" class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-left text-sm font-semibold text-slate-300 hover:bg-red-500/20 hover:text-red-200">
                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M21 19V5a2 2 0 0 0-2-2h-6"/></svg>
                <span>Sign out</span>
            </button>
        </form>
    </div>
</aside>
<div class="lg:pl-72">
    <header class="sticky top-0 z-10 flex h-20 items-center justify-between border-b border-slate-200 bg-white/90 px-4 shadow-sm backdrop-blur sm:px-8">
        <div class="flex items-center gap-3">
            <button class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" onclick="toggleSidebar()" aria-label="Open navigation">
                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-sky-600">BR Tata Motors · Management Portal</p>
                <h1 class="text-lg font-black text-slate-900">@yield('page_heading', 'Overview')</h1>
            </div>
        </div>
        <div class="hidden items-center gap-3 sm:flex">
            <a href="{{ route('admin.maintenance.clear-cache') }}" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600 hover:border-sky-400 hover:text-sky-700">Clear Cache</a>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">● System online</span>
            <span class="grid h-9 w-9 place-items-center rounded-full bg-sky-100 font-bold text-sky-800">BR</span>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-8 sm:py-8">
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800"><span class="text-lg">✓</span>{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800">{{ session('error') }}</div>
        @endif
        @if (isset($errors) && $errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-bold">Please fix the following:</p>
                <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
<script>function toggleSidebar(){document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');document.getElementById('mobile-backdrop').classList.toggle('hidden');}</script>
@else
<main class="mx-auto max-w-7xl px-4 py-10 sm:px-8">
    @if (session('success'))<div class="mx-auto mb-6 max-w-md rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="mx-auto mb-6 max-w-md rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800">{{ session('error') }}</div>@endif
    @if (isset($errors) && $errors->any())<div class="mx-auto mb-6 max-w-md rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
@endif
</body>
</html>
