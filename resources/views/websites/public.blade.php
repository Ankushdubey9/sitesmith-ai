
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $website->business->name }} - Business information and services in {{ $website->business->city }}.">
    <title>{{ $website->business->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        .hero-glow {
            background:
                radial-gradient(circle at 80% 20%, rgba(99,102,241,.22), transparent 30%),
                radial-gradient(circle at 10% 90%, rgba(14,165,233,.13), transparent 35%);
        }
        .section-card { transition: transform .25s ease, box-shadow .25s ease; }
        .section-card:hover { transform: translateY(-4px); box-shadow: 0 18px 40px rgba(15,23,42,.08); }
    </style>
</head>

<body class="bg-white text-slate-900 antialiased">

    {{-- Navigation --}}
    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-10">
            <a href="#" class="max-w-[65%] truncate text-xl font-extrabold tracking-tight text-slate-950">
                {{ $website->business->name }}
                <span class="text-indigo-600">.</span>
            </a>

            <div class="flex items-center gap-5">
                <a href="#about" class="hidden text-sm font-medium text-slate-600 transition hover:text-indigo-600 sm:inline">About</a>
                <a href="#services" class="hidden text-sm font-medium text-slate-600 transition hover:text-indigo-600 sm:inline">Services</a>
                <a href="#contact" class="rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
                    Contact us <span aria-hidden="true">↗</span>
                </a>
            </div>
        </nav>
    </header>

    <main>
        {{-- Hero --}}
        <section class="hero-glow relative overflow-hidden bg-slate-950 text-white">
            <div class="absolute inset-0 opacity-10" style="background-image:linear-gradient(rgba(255,255,255,.15) 1px, transparent 1px),linear-gradient(90deg,rgba(255,255,255,.15) 1px,transparent 1px);background-size:48px 48px;"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 lg:grid-cols-2 lg:px-10 lg:py-32">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[.18em] text-indigo-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        {{ $website->business->city }}
                    </div>

                    <h1 class="mt-7 text-4xl font-black leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                        {{ $website->business->name }}
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-8 text-slate-300 sm:text-lg">
                        Discover our business, explore what we offer and get in touch with us.
                    </p>

                    <div class="mt-9 flex flex-wrap gap-4">
                        <a href="#contact" class="rounded-xl bg-indigo-500 px-7 py-4 text-sm font-bold text-white shadow-xl shadow-indigo-500/20 transition hover:bg-indigo-400">
                            Get in touch <span aria-hidden="true">→</span>
                        </a>
                        <a href="#about" class="rounded-xl border border-white/20 px-7 py-4 text-sm font-bold text-white transition hover:bg-white/10">
                            Explore more
                        </a>
                    </div>

                    <p class="mt-10 text-xs tracking-wide text-slate-400">
                        Business information for {{ $website->business->city }}
                    </p>
                </div>

                <div class="relative hidden lg:block">
                    <div class="absolute -inset-5 rounded-[2rem] bg-indigo-500/20 blur-3xl"></div>
                    <div class="relative rounded-[2rem] border border-white/15 bg-white/5 p-8 shadow-2xl backdrop-blur-sm">
                        <div class="flex items-center gap-3 border-b border-white/10 pb-6">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-500 text-xl font-bold">
                                {{ strtoupper(substr($website->business->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate font-bold">{{ $website->business->name }}</p>
                                <p class="mt-1 text-sm text-slate-400">{{ $website->business->city }}</p>
                            </div>
                        </div>
                        <div class="space-y-4 pt-7">
                            <div class="rounded-xl bg-white/5 p-5">
                                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-300">Welcome</p>
                                <p class="mt-2 text-lg font-bold">A closer look at our business</p>
                                <p class="mt-2 text-sm leading-6 text-slate-400">Explore our information and discover how to connect with us.</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="rounded-xl border border-white/10 p-4">
                                    <p class="text-2xl">✦</p>
                                    <p class="mt-2 text-sm font-semibold">Our story</p>
                                </div>
                                <div class="rounded-xl border border-white/10 p-4">
                                    <p class="text-2xl">↗</p>
                                    <p class="mt-2 text-sm font-semibold">Connect with us</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Dynamic website sections --}}
        @php
            $visibleSections = $website->sections
                ->where('is_visible', true)
                ->sortBy('sort_order')
                ->values();
        @endphp

        @foreach($visibleSections as $index => $s)
            <section
                id="{{ $index === 0 ? 'about' : ($index === 1 ? 'services' : 'section-' . $s->id) }}"
                class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-slate-50' }} px-6 py-20 lg:px-10 lg:py-24"
            >
                <div class="mx-auto max-w-5xl">
                    <div class="mb-8 flex items-center gap-3">
                        <span class="h-1 w-10 rounded-full bg-indigo-600"></span>
                        <span class="text-xs font-bold uppercase tracking-[.2em] text-indigo-600">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} / {{ $visibleSections->count() }}
                        </span>
                    </div>

                    <div class="section-card rounded-3xl border border-slate-200/80 bg-white p-7 shadow-sm sm:p-10 lg:p-12">
                        <h2 class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                            {{ $s->title }}
                        </h2>
                        <div class="mt-7 whitespace-pre-line text-base leading-8 text-slate-600 sm:text-lg">
                            {{ $s->content }}
                        </div>
                    </div>
                </div>
            </section>
        @endforeach

        {{-- Contact --}}
        <section id="contact" class="bg-slate-950 px-6 py-20 text-white lg:px-10 lg:py-24">
            <div class="mx-auto max-w-7xl">
                <div class="grid gap-12 lg:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.2em] text-indigo-300">Let's connect</p>
                        <h2 class="mt-4 text-4xl font-black tracking-tight sm:text-5xl">Get in touch with us.</h2>
                        <p class="mt-5 max-w-lg leading-8 text-slate-400">
                            Have a question or want to know more? Reach out using the contact information below.
                        </p>
                    </div>

                    <div class="space-y-4">
                        @if($website->business->phone)
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                                <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Phone</p>
                                <a href="tel:{{ $website->business->phone }}" class="mt-2 block text-lg font-semibold transition hover:text-indigo-300">
                                    {{ $website->business->phone }}
                                </a>
                            </div>
                        @endif

                        @if($website->business->email)
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                                <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Email</p>
                                <a href="mailto:{{ $website->business->email }}" class="mt-2 block break-all text-lg font-semibold transition hover:text-indigo-300">
                                    {{ $website->business->email }}
                                </a>
                            </div>
                        @endif

                        @if($website->business->address)
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                                <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Address</p>
                                <p class="mt-2 text-lg font-semibold">{{ $website->business->address }}</p>
                            </div>
                        @endif

                        @if(!$website->business->phone && !$website->business->email && !$website->business->address)
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-slate-300">
                                Contact details have not been provided yet.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-white/10 bg-slate-950 px-6 py-8 text-slate-400 lg:px-10">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <p class="font-bold text-white">{{ $website->business->name }}</p>
            <p class="text-sm">Based in {{ $website->business->city }}</p>
            <a href="#top" class="text-sm transition hover:text-white">Back to top ↑</a>
        </div>
    </footer>

</body>
</html>
