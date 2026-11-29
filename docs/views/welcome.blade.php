@php
    $categories = [
        ['Layout & Containers', 'bx bx-layout', ['Cards' => '/components/card', 'Accordion' => '/components/accordion', 'Tabs' => '/components/tab', 'List Group' => '/components/list']],
        ['Forms & Inputs', 'bx bx-clipboard', ['Forms' => '/components/form']],
        ['Navigation', 'bx bx-directions', ['Pagination' => '/components/pagination', 'Breadcrumb' => '/components/breadcrumb']],
        ['Overlays & Modals', 'bx bx-windows', ['Dropdowns' => '/components/dropdown', 'Modals' => '/components/modal', 'Offcanvas' => '/components/offcanvas']],
        ['Feedback & Messages', 'bx bx-bell', ['Alerts' => '/components/alert', 'Loader' => '/components/loader', 'Toasts' => '/components/toast']],
        ['Data Visualization', 'bx bx-bar-chart-alt-2', ['Carousel' => '/components/carousel', 'Tables' => '/components/table', 'Filter Bar' => '/components/filterbar', 'ApexCharts' => '/components/apexcharts']],
    ];

    $componentCount = array_sum(array_map(fn($c) => count($c[2]), $categories));

    $stack = [
        ['bx bxl-tailwind-css', 'Tailwind CSS v4'],
        ['bx bx-mountain', 'Alpine.js'],
        ['bx bx-transfer-alt', 'htmx'],
        ['bx bxl-php', 'PHP 8.4'],
        ['bx bx-code-curly', 'Laravel Blade'],
        ['bx bx-cube', 'BladeOne'],
        ['bx bx-test-tube', 'Pest'],
        ['bx bx-palette', 'Penguin UI tokens'],
    ];

    $steps = [
        ['Install', 'composer require juksgraphic/bladecomponents'],
        ['Register', 'Add BladeComponents::path() to your Blade view paths.'],
        ['Include', 'Include any component by name with an array of props.'],
    ];

    // Full class names so Tailwind can detect them.
    $swatches = ['bg-brand-50', 'bg-brand-100', 'bg-brand-200', 'bg-brand-300', 'bg-brand-400', 'bg-brand-500', 'bg-brand-600', 'bg-brand-700', 'bg-brand-800', 'bg-brand-900', 'bg-brand-950'];

    /*
     * Scroll reveal with the Alpine intersect plugin: the element fades up once it enters the viewport.
     * Reduced motion users get the final state immediately (motion-reduce:*).
     */
    $reveal = 'x-data="{ shown: false }" x-intersect.once.threshold.15="shown = true" '
        . 'x-bind:class="shown ? \'opacity-100 translate-y-0\' : \'opacity-0 translate-y-8\'"';
    $revealClass = 'transition duration-700 ease-out motion-reduce:transition-none motion-reduce:!translate-y-0 motion-reduce:!opacity-100';
@endphp

<!DOCTYPE html>
<html lang="en" x-data="{ dark: $persist(false).as('dark') }" x-on:jkc-theme-dark.window="dark = true"
    x-on:jkc-theme-light.window="dark = false" x-bind:class="{ 'dark': dark }"
    x-bind:style="{ colorScheme: dark ? 'dark' : 'light' }">

<head>
    @include('partials.head', [
        'title' => 'Juksgraphic Components · Blade UI library',
        'description' => 'A Blade UI component library built with Tailwind CSS v4, Alpine.js and htmx. Works with Laravel and standalone PHP.',
    ])
    <style>
        @keyframes jkc-marquee { to { transform: translateX(-50%); } }
        @keyframes jkc-float { 50% { transform: translateY(-10px); } }
        @keyframes jkc-glow { 50% { opacity: .35; transform: scale(1.08); } }
        @media (prefers-reduced-motion: reduce) {
            .jkc-anim { animation: none !important; }
        }
    </style>
</head>

<body hx-boost:inherited="true" hx-indicator:inherited="#jkc-page-loader"
    class="min-h-svh overflow-x-hidden bg-surface font-paragraph text-on-surface antialiased selection:bg-primary/30 dark:bg-surface-dark dark:text-on-surface-dark">

    @include('jkc.feedbacks.loader', ['id' => 'jkc-page-loader', 'overlay' => true, 'size' => 'lg'])
    @include('jkc.feedbacks.notification')

    <a href="#main" hx-boost="false"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-radius focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary">
        Skip to content
    </a>

    {{-- ══ Top bar ═══════════════════════════════════════════════════ --}}
    <header
        class="sticky top-0 z-20 border-b border-outline bg-surface/75 backdrop-blur-md dark:border-outline-dark dark:bg-surface-dark/75">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3">
            <a href="/" aria-label="Juksgraphic home"
                class="flex shrink-0 items-center rounded-radius transition-transform hover:scale-105 motion-reduce:transition-none">
                <img src="/favicon/apple-touch-icon.png" alt="Juksgraphic" width="40" height="40" class="size-10">
            </a>

            <nav class="ml-auto flex items-center gap-1 text-sm font-medium sm:gap-2" aria-label="Main">
                <a href="#features" hx-boost="false"
                    class="hidden rounded-radius px-3 py-2 transition-colors hover:text-primary md:inline dark:hover:text-primary-dark">Features</a>
                <a href="#components" hx-boost="false"
                    class="hidden rounded-radius px-3 py-2 transition-colors hover:text-primary md:inline dark:hover:text-primary-dark">Components</a>
                <a href="https://github.com/juksgraphic/bladecomponents" target="_blank" rel="noopener" hx-boost="false"
                    class="flex size-10 items-center justify-center rounded-radius text-xl transition-colors hover:text-primary dark:hover:text-primary-dark"
                    aria-label="GitHub repository">
                    <i class="bx bxl-github" aria-hidden="true"></i>
                </a>
                @include('jkc.switches.theme', ['storageKey' => 'dark', 'size' => 'sm', 'label' => 'Toggle dark mode'])
                <a href="/docs"
                    class="ml-1 hidden items-center gap-1 rounded-radius bg-on-surface-strong px-4 py-2 text-on-surface-dark-strong transition hover:opacity-90 sm:inline-flex dark:bg-on-surface-dark-strong dark:text-on-surface-strong">
                    Docs <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
                </a>
            </nav>
        </div>
    </header>

    <main id="main">

        {{-- ══ Hero ══════════════════════════════════════════════════ --}}
        <section class="relative isolate overflow-hidden">
            {{-- Backdrop: grid + glowing brand orbs --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
                <div
                    class="absolute inset-0 bg-[linear-gradient(to_right,var(--color-outline)_1px,transparent_1px),linear-gradient(to_bottom,var(--color-outline)_1px,transparent_1px)] bg-[size:56px_56px] [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_75%)] dark:bg-[linear-gradient(to_right,var(--color-outline-dark)_1px,transparent_1px),linear-gradient(to_bottom,var(--color-outline-dark)_1px,transparent_1px)]">
                </div>
                <div
                    class="jkc-anim absolute -top-32 left-1/4 size-[32rem] rounded-full bg-brand-300/40 blur-3xl animate-[jkc-glow_9s_ease-in-out_infinite] dark:bg-brand-700/30">
                </div>
                <div
                    class="jkc-anim absolute -right-24 top-40 size-[26rem] rounded-full bg-brand-500/20 blur-3xl animate-[jkc-glow_12s_ease-in-out_infinite_2s] dark:bg-brand-500/15">
                </div>
            </div>

            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-14 px-4 pb-24 pt-16 lg:grid-cols-12 lg:pt-24">

                {{-- Copy --}}
                <div class="min-w-0 lg:col-span-7">
                    <a href="/components/loader"
                        class="group inline-flex items-center gap-2 rounded-full border border-outline bg-surface/70 py-1 pl-1 pr-3 text-xs font-medium backdrop-blur transition hover:border-primary dark:border-outline-dark dark:bg-surface-dark/70 dark:hover:border-primary-dark">
                        <span
                            class="rounded-full bg-primary px-2 py-0.5 font-semibold text-on-primary dark:bg-primary-dark dark:text-on-primary-dark">New</span>
                        Loader component for htmx navigation
                        <i class="bx bx-chevron-right transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                    </a>

                    <h1
                        class="mt-6 font-title text-4xl font-bold leading-[1.05] tracking-tight text-balance text-on-surface-strong sm:text-6xl lg:text-7xl dark:text-on-surface-dark-strong">
                        Blade components
                        <span class="relative whitespace-nowrap">
                            <span
                                class="bg-gradient-to-r from-brand-500 via-brand-400 to-brand-600 bg-clip-text text-transparent">that
                                feel alive.</span>
                            <svg aria-hidden="true" viewBox="0 0 300 12" preserveAspectRatio="none"
                                class="absolute -bottom-2 left-0 h-3 w-full text-primary/60 dark:text-primary-dark/60">
                                <path d="M2 9 C 80 2, 220 2, 298 8" fill="none" stroke="currentColor" stroke-width="3"
                                    stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="mt-7 max-w-xl text-lg leading-relaxed text-on-surface/75 dark:text-on-surface-dark/75">
                        {{ $componentCount }}+ production-ready UI components for Laravel and plain PHP.
                        Tailwind CSS v4 styling, Alpine.js interactivity and htmx navigation, with
                        dark mode and accessibility built in.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="/docs"
                            class="group inline-flex items-center justify-center gap-2 rounded-radius bg-primary px-7 py-3.5 text-sm font-semibold text-on-primary shadow-lg shadow-primary/25 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary motion-reduce:hover:translate-y-0 dark:bg-primary-dark dark:text-on-primary-dark dark:shadow-primary-dark/20">
                            Get Started
                            <i class="bx bx-right-arrow-alt text-lg transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                        </a>
                        <div x-data="{ copied: false, command: 'composer require juksgraphic/bladecomponents' }"
                            class="flex min-w-0 items-center gap-3 rounded-radius border border-outline bg-surface-alt/80 px-4 py-2 font-mono text-sm backdrop-blur dark:border-outline-dark dark:bg-surface-dark-alt/80">
                            <span class="select-none text-primary dark:text-primary-dark" aria-hidden="true">$</span>
                            <code class="min-w-0 flex-1 truncate" x-text="command">composer require juksgraphic/bladecomponents</code>
                            <button type="button"
                                x-on:click="navigator.clipboard.writeText(command); copied = true; setTimeout(() => copied = false, 1600)"
                                class="flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-radius text-lg text-on-surface/60 transition-colors hover:bg-primary/10 hover:text-primary dark:text-on-surface-dark/60 dark:hover:text-primary-dark"
                                x-bind:aria-label="copied ? 'Copied' : 'Copy install command'">
                                <i class="bx" x-bind:class="copied ? 'bx-check text-success' : 'bx-copy'" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <dl class="mt-12 grid max-w-lg grid-cols-3 gap-4 sm:gap-6 border-t border-outline pt-8 dark:border-outline-dark">
                        @foreach ([[$componentCount . '+', 'Components'], ['2', 'Themes'], ['A11y', 'By default']] as [$value, $label])
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-on-surface/60 dark:text-on-surface-dark/60">{{ $label }}</dt>
                                <dd class="mt-1 font-title text-2xl font-bold text-on-surface-strong sm:text-3xl dark:text-on-surface-dark-strong">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                {{-- Live playground: real components rendered by the library --}}
                <div class="relative min-w-0 lg:col-span-5">
                    <div
                        class="jkc-anim relative rounded-radius border border-outline bg-surface/90 shadow-2xl shadow-on-surface/10 backdrop-blur animate-[jkc-float_7s_ease-in-out_infinite] dark:border-outline-dark dark:bg-surface-dark-alt/90 dark:shadow-black/40">
                        <div class="flex items-center gap-2 border-b border-outline px-4 py-3 dark:border-outline-dark">
                            <span class="size-3 rounded-full bg-danger/80"></span>
                            <span class="size-3 rounded-full bg-warning/80"></span>
                            <span class="size-3 rounded-full bg-success/80"></span>
                            <span class="ml-2 font-mono text-xs text-on-surface/50 dark:text-on-surface-dark/50">live-preview.blade.php</span>
                            <span class="ml-auto inline-flex items-center gap-1.5 text-xs font-medium text-primary dark:text-primary-dark">
                                <span class="relative flex size-2">
                                    <span class="jkc-anim absolute inline-flex size-full animate-ping rounded-full bg-primary opacity-60 dark:bg-primary-dark"></span>
                                    <span class="relative inline-flex size-2 rounded-full bg-primary dark:bg-primary-dark"></span>
                                </span>
                                Interactive
                            </span>
                        </div>

                        <div class="space-y-5 p-5">
                            @include('jkc.feedbacks.alert', [
                                'type' => 'success',
                                'title' => 'Deployed!',
                                'message' => 'Your components are live in production.',
                                'icon' => true,
                                'dismissible' => true,
                            ])

                            @include('jkc.tabs.tab', [
                                'id' => 'hero-tabs',
                                'tabs' => [
                                    ['label' => 'Blade', 'content' => 'Same views in Laravel and plain PHP through BladeOne.', 'active' => true],
                                    ['label' => 'Alpine', 'content' => 'Tabs, modals and toasts work without writing JavaScript.'],
                                    ['label' => 'htmx', 'content' => 'Boosted navigation with a built-in loader.', 'badge' => 'new'],
                                ],
                            ])

                            @include('jkc.accordions.accordion', [
                                'id' => 'hero-accordion',
                                'items' => [
                                    ['title' => 'Is it accessible?', 'content' => 'Yes: ARIA roles, keyboard support and visible focus states.'],
                                    ['title' => 'Does it support dark mode?', 'content' => 'Every component ships light and dark styles. Try the switch in the top bar.'],
                                ],
                            ])

                            <button type="button"
                                x-on:click="$dispatch('jkc-notify', { variant: 'success', title: 'Hello from Juksgraphic', message: 'This toast is a real component.' })"
                                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-radius border border-dashed border-primary/50 px-4 py-3 text-sm font-medium text-primary transition-colors hover:bg-primary/10 dark:border-primary-dark/50 dark:text-primary-dark dark:hover:bg-primary-dark/10">
                                <i class="bx bx-bell" aria-hidden="true"></i> Fire a toast
                            </button>
                        </div>
                    </div>

                    {{-- Floating chips --}}
                    <div aria-hidden="true"
                        class="jkc-anim absolute -left-8 bottom-16 hidden rounded-radius border border-outline bg-surface px-3 py-2 font-mono text-xs shadow-lg animate-[jkc-float_6s_ease-in-out_infinite_1s] sm:block dark:border-outline-dark dark:bg-surface-dark">
                        <span class="text-primary dark:text-primary-dark">&lt;/&gt;</span> 100% Blade
                    </div>
                    <div aria-hidden="true"
                        class="jkc-anim absolute -bottom-5 -right-3 hidden items-center gap-2 rounded-radius border border-outline bg-surface px-3 py-2 text-xs font-medium shadow-lg animate-[jkc-float_8s_ease-in-out_infinite_.5s] sm:flex dark:border-outline-dark dark:bg-surface-dark">
                        <i class="bx bx-moon text-primary dark:text-primary-dark"></i> Dark mode ready
                    </div>
                </div>
            </div>
        </section>

        {{-- ══ Stack marquee ═════════════════════════════════════════ --}}
        <section aria-label="Built with"
            class="group border-y border-outline bg-surface-alt py-6 dark:border-outline-dark dark:bg-surface-dark-alt">
            <div class="relative overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_10%,black_90%,transparent)]">
                <ul
                    class="jkc-anim flex w-max animate-[jkc-marquee_40s_linear_infinite] gap-12 pr-12 group-hover:[animation-play-state:paused]">
                    @foreach (array_merge($stack, $stack) as $i => [$icon, $name])
                        <li class="flex items-center gap-2 whitespace-nowrap text-base font-semibold text-on-surface/60 dark:text-on-surface-dark/60"
                            @if ($i >= count($stack)) aria-hidden="true" @endif>
                            <i class="{{ $icon }} text-2xl text-primary dark:text-primary-dark" aria-hidden="true"></i>
                            {{ $name }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ══ Bento features ════════════════════════════════════════ --}}
        <section id="features" class="mx-auto max-w-7xl scroll-mt-20 px-4 py-24">
            <div {!! $reveal !!} class="{{ $revealClass }} max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-widest text-primary dark:text-primary-dark">Features</p>
                <h2 class="mt-3 font-title text-4xl font-bold tracking-tight text-on-surface-strong sm:text-5xl dark:text-on-surface-dark-strong">
                    Everything included.<br>
                    <span class="text-on-surface/50 dark:text-on-surface-dark/50">Nothing to wire up.</span>
                </h2>
            </div>

            <div class="mt-14 grid auto-rows-[minmax(13rem,auto)] gap-4 md:grid-cols-4">

                {{-- Dark mode (2x2) --}}
                <article {!! $reveal !!}
                    class="{{ $revealClass }} group relative overflow-hidden rounded-radius border border-outline bg-surface-alt p-8 md:col-span-2 md:row-span-2 dark:border-outline-dark dark:bg-surface-dark-alt">
                    <div aria-hidden="true"
                        class="absolute -right-20 -top-20 size-72 rounded-full bg-brand-400/20 blur-3xl transition-transform duration-700 group-hover:scale-125 dark:bg-brand-600/20">
                    </div>
                    <i class="bx bx-moon text-3xl text-primary dark:text-primary-dark" aria-hidden="true"></i>
                    <h3 class="mt-4 font-title text-2xl font-bold text-on-surface-strong dark:text-on-surface-dark-strong">Dark mode, built in</h3>
                    <p class="mt-2 max-w-sm text-on-surface/70 dark:text-on-surface-dark/70">
                        Every component ships both themes. The switch saves the choice with Alpine
                        <code class="font-mono text-sm text-primary dark:text-primary-dark">$persist</code>. Go on, flip it.
                    </p>
                    <div class="relative mt-8 flex items-center gap-4">
                        @include('jkc.switches.theme', ['storageKey' => 'dark', 'size' => 'lg', 'label' => 'Toggle dark mode'])
                        <span class="font-mono text-sm text-on-surface/60 dark:text-on-surface-dark/60"
                            x-text="dark ? 'theme: dark' : 'theme: light'"></span>
                    </div>
                    <div class="relative mt-8 grid grid-cols-2 gap-3">
                        <div class="rounded-radius border border-outline bg-surface p-4 dark:border-outline-dark dark:bg-surface-dark">
                            <div class="h-2 w-12 rounded-full bg-primary dark:bg-primary-dark"></div>
                            <div class="mt-3 h-2 w-full rounded-full bg-on-surface/10 dark:bg-on-surface-dark/10"></div>
                            <div class="mt-2 h-2 w-2/3 rounded-full bg-on-surface/10 dark:bg-on-surface-dark/10"></div>
                        </div>
                        <div class="rounded-radius border border-outline bg-surface p-4 dark:border-outline-dark dark:bg-surface-dark">
                            <div class="size-8 rounded-full bg-primary/20 dark:bg-primary-dark/20"></div>
                            <div class="mt-3 h-2 w-3/4 rounded-full bg-on-surface/10 dark:bg-on-surface-dark/10"></div>
                        </div>
                    </div>
                </article>

                {{-- htmx loader (2x1) --}}
                <article {!! $reveal !!} style="transition-delay: 80ms"
                    class="{{ $revealClass }} rounded-radius border border-outline bg-surface-alt p-6 md:col-span-2 dark:border-outline-dark dark:bg-surface-dark-alt">
                    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
                        <div>
                            <i class="bx bx-transfer-alt text-3xl text-primary dark:text-primary-dark" aria-hidden="true"></i>
                            <h3 class="mt-3 font-title text-xl font-bold text-on-surface-strong dark:text-on-surface-dark-strong">htmx native</h3>
                            <p class="mt-1 text-sm text-on-surface/70 dark:text-on-surface-dark/70">
                                Boosted navigation and a loader that follows every request.
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <button type="button" hx-get="/tables/users/table" hx-swap="none" hx-indicator="#bento-loader"
                                class="min-h-11 cursor-pointer rounded-radius bg-primary px-4 text-sm font-semibold text-on-primary transition hover:bg-primary/90 dark:bg-primary-dark dark:text-on-primary-dark">
                                Send request
                            </button>
                            @include('jkc.feedbacks.loader', ['id' => 'bento-loader', 'position' => 'inline', 'size' => 'md'])
                        </div>
                    </div>
                </article>

                {{-- Accessible (1x1) --}}
                <article {!! $reveal !!} style="transition-delay: 160ms"
                    class="{{ $revealClass }} rounded-radius border border-outline bg-surface-alt p-6 dark:border-outline-dark dark:bg-surface-dark-alt">
                    <i class="bx bx-accessibility text-3xl text-primary dark:text-primary-dark" aria-hidden="true"></i>
                    <h3 class="mt-3 font-title text-xl font-bold text-on-surface-strong dark:text-on-surface-dark-strong">Accessible</h3>
                    <p class="mt-1 text-sm text-on-surface/70 dark:text-on-surface-dark/70">
                        ARIA roles, keyboard support and visible focus. Press
                        <kbd class="rounded border border-outline px-1.5 font-mono text-xs dark:border-outline-dark">Tab</kbd>.
                    </p>
                </article>

                {{-- Toasts (1x1) --}}
                <article {!! $reveal !!} style="transition-delay: 240ms"
                    class="{{ $revealClass }} flex flex-col rounded-radius border border-primary/30 bg-primary/10 p-6 dark:border-primary-dark/30 dark:bg-primary-dark/10">
                    <i class="bx bx-bell text-3xl text-primary dark:text-primary-dark" aria-hidden="true"></i>
                    <h3 class="mt-3 font-title text-xl font-bold text-on-surface-strong dark:text-on-surface-dark-strong">Event driven</h3>
                    <p class="mt-1 text-sm text-on-surface/70 dark:text-on-surface-dark/70">Dispatch an event, get a toast.</p>
                    <button type="button"
                        x-on:click="$dispatch('jkc-notify', { variant: 'info', title: 'jkc-notify', message: 'Dispatched from the bento grid.' })"
                        class="mt-auto min-h-11 cursor-pointer self-start pt-4 text-sm font-semibold text-primary underline-offset-4 hover:underline dark:text-primary-dark">
                        Try it &rarr;
                    </button>
                </article>

                {{-- Theme tokens (2x1) --}}
                <article {!! $reveal !!} style="transition-delay: 120ms"
                    class="{{ $revealClass }} rounded-radius border border-outline bg-surface-alt p-6 md:col-span-2 dark:border-outline-dark dark:bg-surface-dark-alt">
                    <i class="bx bx-palette text-3xl text-primary dark:text-primary-dark" aria-hidden="true"></i>
                    <h3 class="mt-3 font-title text-xl font-bold text-on-surface-strong dark:text-on-surface-dark-strong">Your brand, one token away</h3>
                    <p class="mt-1 text-sm text-on-surface/70 dark:text-on-surface-dark/70">
                        Penguin UI tokens drive every color. Change
                        <code class="font-mono text-primary dark:text-primary-dark">--color-primary</code> and the whole library follows.
                    </p>
                    <div class="mt-5 flex overflow-hidden rounded-radius" role="img" aria-label="Brand color scale from 50 to 950">
                        @foreach ($swatches as $swatch)
                            <span class="h-10 flex-1 {{ $swatch }} transition-all duration-300 hover:flex-[2.5] motion-reduce:transition-none"></span>
                        @endforeach
                    </div>
                </article>

                {{-- Code (2x1) --}}
                <article {!! $reveal !!} style="transition-delay: 200ms"
                    class="{{ $revealClass }} overflow-hidden rounded-radius border border-outline bg-neutral-950 md:col-span-2 dark:border-outline-dark">
                    <div class="flex items-center justify-between border-b border-white/10 px-5 py-3">
                        <span class="font-mono text-xs text-white/50">alert.blade.php</span>
                        <span class="text-xs font-semibold text-brand-400">One include</span>
                    </div>
<pre class="overflow-x-auto p-5 font-mono text-[13px] leading-relaxed text-neutral-200"><code><span class="text-brand-400">&#64;include</span>(<span class="text-amber-300">'jkc.feedbacks.alert'</span>, [
    <span class="text-sky-300">'type'</span>        =&gt; <span class="text-amber-300">'success'</span>,
    <span class="text-sky-300">'title'</span>       =&gt; <span class="text-amber-300">'Deployed!'</span>,
    <span class="text-sky-300">'dismissible'</span> =&gt; <span class="text-violet-300">true</span>,
])</code></pre>
                </article>
            </div>
        </section>

        {{-- ══ How it works ══════════════════════════════════════════ --}}
        <section class="border-y border-outline bg-surface-alt dark:border-outline-dark dark:bg-surface-dark-alt">
            <div class="mx-auto max-w-7xl px-4 py-24">
                <div {!! $reveal !!} class="{{ $revealClass }} mx-auto max-w-2xl text-center">
                    <p class="text-sm font-semibold uppercase tracking-widest text-primary dark:text-primary-dark">How it works</p>
                    <h2 class="mt-3 font-title text-4xl font-bold tracking-tight text-on-surface-strong dark:text-on-surface-dark-strong">
                        From zero to UI in three steps
                    </h2>
                </div>

                <div class="relative mt-16">
                    <div aria-hidden="true"
                        class="absolute left-0 right-0 top-7 hidden h-px bg-gradient-to-r from-transparent via-primary/50 to-transparent md:block dark:via-primary-dark/50">
                    </div>
                    <ol class="relative grid gap-10 md:grid-cols-3">
                        @foreach ($steps as $i => [$step, $text])
                            <li {!! $reveal !!} style="transition-delay: {{ $i * 120 }}ms"
                                class="{{ $revealClass }} text-center">
                                <span
                                    class="mx-auto flex size-14 items-center justify-center rounded-full border-4 border-surface-alt bg-primary font-title text-xl font-bold text-on-primary shadow-lg shadow-primary/30 dark:border-surface-dark-alt dark:bg-primary-dark dark:text-on-primary-dark">{{ $i + 1 }}</span>
                                <h3 class="mt-5 font-title text-xl font-bold text-on-surface-strong dark:text-on-surface-dark-strong">{{ $step }}</h3>
                                <p class="mx-auto mt-2 max-w-xs text-sm text-on-surface/70 dark:text-on-surface-dark/70 {{ $i === 0 ? 'font-mono' : '' }}">{{ $text }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        {{-- ══ Components catalogue ══════════════════════════════════ --}}
        <section id="components" class="mx-auto max-w-7xl scroll-mt-20 px-4 py-24">
            <div {!! $reveal !!} class="{{ $revealClass }} flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-primary dark:text-primary-dark">Components</p>
                    <h2 class="mt-3 font-title text-4xl font-bold tracking-tight text-on-surface-strong dark:text-on-surface-dark-strong">
                        Building blocks for every screen
                    </h2>
                </div>
                <a href="/docs" class="group inline-flex items-center gap-1 text-sm font-semibold text-primary dark:text-primary-dark">
                    Read the documentation
                    <i class="bx bx-right-arrow-alt transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $i => [$name, $icon, $links])
                    <div {!! $reveal !!} style="transition-delay: {{ ($i % 3) * 90 }}ms"
                        class="{{ $revealClass }} group relative overflow-hidden rounded-radius border border-outline p-6 transition-colors hover:border-primary/50 dark:border-outline-dark dark:hover:border-primary-dark/50">
                        <div aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100 dark:via-primary-dark">
                        </div>
                        <div class="flex items-center justify-between">
                            <span
                                class="flex size-11 items-center justify-center rounded-radius bg-primary/10 text-2xl text-primary transition-transform duration-300 group-hover:scale-110 motion-reduce:transition-none dark:bg-primary-dark/10 dark:text-primary-dark">
                                <i class="{{ $icon }}" aria-hidden="true"></i>
                            </span>
                            <span class="font-mono text-xs text-on-surface/50 dark:text-on-surface-dark/50">{{ str_pad((string) count($links), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h3 class="mt-5 font-title text-lg font-bold text-on-surface-strong dark:text-on-surface-dark-strong">{{ $name }}</h3>
                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($links as $label => $url)
                                <li>
                                    <a href="{{ $url }}"
                                        class="inline-flex min-h-8 items-center rounded-full border border-outline bg-surface-alt px-3 text-xs font-medium transition-colors hover:border-primary hover:bg-primary hover:text-on-primary dark:border-outline-dark dark:bg-surface-dark-alt dark:hover:border-primary-dark dark:hover:bg-primary-dark dark:hover:text-on-primary-dark">{{ $label }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ══ Call to action ════════════════════════════════════════ --}}
        <section class="px-4 pb-24">
            <div {!! $reveal !!}
                class="{{ $revealClass }} relative isolate mx-auto max-w-6xl overflow-hidden rounded-radius bg-brand-950 px-6 py-20 text-center">
                <div aria-hidden="true" class="absolute inset-0 -z-10">
                    <div
                        class="absolute inset-0 bg-[linear-gradient(to_right,rgb(255_255_255/0.06)_1px,transparent_1px),linear-gradient(to_bottom,rgb(255_255_255/0.06)_1px,transparent_1px)] bg-[size:40px_40px]">
                    </div>
                    <div
                        class="jkc-anim absolute left-1/2 top-full size-[40rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-500/40 blur-3xl animate-[jkc-glow_8s_ease-in-out_infinite]">
                    </div>
                </div>
                <img src="/favicon/apple-touch-icon.png" alt="" width="64" height="64"
                    class="mx-auto size-16 rounded-radius bg-white/5 p-2 ring-1 ring-white/10">
                <h2 class="mt-8 font-title text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Ready to build something <span class="text-brand-400">beautiful?</span>
                </h2>
                <p class="mx-auto mt-4 max-w-xl text-lg text-white/70">
                    Read the guide, copy an example and ship your first component in minutes.
                </p>
                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="/docs"
                        class="group inline-flex items-center gap-2 rounded-radius bg-brand-400 px-7 py-3.5 text-sm font-semibold text-brand-950 transition hover:-translate-y-0.5 hover:bg-brand-300 motion-reduce:hover:translate-y-0">
                        Get Started
                        <i class="bx bx-right-arrow-alt text-lg transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                    </a>
                    <a href="https://github.com/juksgraphic/bladecomponents" target="_blank" rel="noopener" hx-boost="false"
                        class="inline-flex items-center gap-2 rounded-radius border border-white/20 px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-white/10">
                        <i class="bx bxl-github text-lg" aria-hidden="true"></i> Star on GitHub
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-outline dark:border-outline-dark">
        <div
            class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-on-surface/60 sm:flex-row dark:text-on-surface-dark/60">
            <p class="flex items-center gap-2">
                <img src="/favicon/favicon-32x32.png" alt="" width="20" height="20" class="size-5">
                &copy; {{ date('Y') }} Juksgraphic. MIT License.
            </p>
            <nav class="flex gap-6" aria-label="Footer">
                <a href="/docs" class="transition-colors hover:text-primary dark:hover:text-primary-dark">Documentation</a>
                <a href="https://github.com/juksgraphic/bladecomponents" target="_blank" rel="noopener" hx-boost="false"
                    class="transition-colors hover:text-primary dark:hover:text-primary-dark">GitHub</a>
                <a href="https://juksgraphic.com" target="_blank" rel="noopener" hx-boost="false"
                    class="transition-colors hover:text-primary dark:hover:text-primary-dark">juksgraphic.com</a>
            </nav>
        </div>
    </footer>
</body>

</html>
