
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-800 px-8 py-9 text-white shadow-xl">
        <div class="relative z-10 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-indigo-300">SiteSmith AI</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Your business workspace</h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-indigo-100/80">
                    Turn real business information into beautiful, editable websites with AI.
                </p>
            </div>
            <a href="{{ route('businesses.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-950 shadow-lg transition hover:-translate-y-0.5 hover:bg-indigo-50">
                <span class="mr-2 text-lg">+</span> Create new website
            </a>
        </div>
        <div class="pointer-events-none absolute -right-12 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute -right-2 -top-14 h-52 w-52 rounded-full border border-white/10"></div>
    </div>

    {{-- Section heading --}}
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Workspace</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Your businesses</h2>
            <p class="mt-1 text-sm text-slate-500">Manage your websites and business information.</p>
        </div>
        <span class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600">
            {{ $businesses->count() }} {{ $businesses->count() === 1 ? 'business' : 'businesses' }}
        </span>
    </div>

    @if($businesses->isEmpty())
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-3xl">✦</div>
            <h3 class="mt-5 text-xl font-bold text-slate-900">Your workspace is ready</h3>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                Create your first business profile, add reliable information, generate your website and publish it.
            </p>
            <a href="{{ route('businesses.create') }}"
               class="mt-6 inline-flex rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                Create your first website →
            </a>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($businesses as $b)
                <a href="{{ route('businesses.show', $b) }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg">
                    <div class="flex items-start justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-xl font-bold text-indigo-600">
                            {{ strtoupper(substr($b->name, 0, 1)) }}
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Workspace</span>
                    </div>

                    <h3 class="mt-5 truncate text-lg font-bold text-slate-900 transition group-hover:text-indigo-700">
                        {{ $b->name }}
                    </h3>
                    <p class="mt-1 flex items-center gap-2 text-sm text-slate-500">
                        <span>⌖</span> {{ $b->city }}
                    </p>

                    <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                        <span class="text-sm font-semibold text-indigo-600">Manage business</span>
                        <span class="text-lg text-indigo-600 transition group-hover:translate-x-1">→</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

</div>
@endsection
