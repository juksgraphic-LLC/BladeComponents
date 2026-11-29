@extends('layout')

@section('content')

    @php
        $at = '@';
        $pageLoaderCode = <<<BLADE
<body hx-boost:inherited="true" hx-indicator:inherited="#jkc-page-loader">

    {$at}include('jkc.feedbacks.loader', [
        'id' => 'jkc-page-loader',
        'overlay' => true,
        'size' => 'lg',
    ])

    ...
</body>
BLADE;

        $rows = [
            [
                'Properties & Configuration',
                [
                    ['id', 'string', "'jkc-page-loader'", 'HTML id. Point <code>hx-indicator</code> at it: <code>#jkc-page-loader</code>.'],
                    ['size', 'string', "'md'", 'Spinner size: <code>sm</code>, <code>md</code> or <code>lg</code>.'],
                    [
                        'position',
                        'string',
                        "'top-right'",
                        'Placement: <code>top-right</code>, <code>top-left</code>, <code>bottom-right</code>, <code>bottom-left</code>, <code>center</code> (fixed) or <code>inline</code>.',
                    ],
                    ['label', 'string', "'Loading…'", 'Accessible text read by screen readers.'],
                    ['overlay', 'bool', 'false', 'Centers the spinner on a full-screen blurred backdrop that blocks clicks while loading. <code>position</code> is ignored.'],
                    ['class', 'string', "''", 'Extra CSS classes for the wrapper.'],
                    ['attrs', 'string', "''", 'Extra HTML attributes as a trusted string.'],
                ],
            ],
            [
                'Behavior',
                [
                    ['htmx-request', 'class', '—', 'The loader is hidden until htmx adds this class to it (or to an ancestor) during a request.'],
                    ['hx-indicator', 'attribute', '—', 'Use <code>hx-indicator:inherited="#id"</code> on <code>&lt;body&gt;</code> (htmx 4) to show it on every boosted page change.'],
                ],
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

        {{-- ── LEFT COLUMN: USAGE (2/3) ──────────────── --}}
        <section id="usage" class="scroll-mt-6 lg:col-span-2">

            <header class="mb-10">
                <p class="font-code text-xs uppercase tracking-wide text-primary dark:text-primary-dark">
                    Feedback
                </p>
                <h1 class="mt-1 font-title text-3xl font-semibold text-on-surface-strong dark:text-on-surface-dark-strong">
                    Loader
                </h1>
                <p class="mt-2 max-w-2xl font-paragraph text-on-surface/70 dark:text-on-surface-dark/70">
                    A simple spinner driven by htmx. It stays hidden and appears while a request is running, which makes
                    it the perfect page loader for <code>hx-boost</code> navigation.
                </p>
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span
                        class="rounded-full border border-primary/30 bg-primary/10 px-3 py-1 font-code text-xs text-primary dark:border-primary-dark/30 dark:bg-primary-dark/10 dark:text-primary-dark">3
                        sizes</span>
                    <span
                        class="rounded-full border border-primary/30 bg-primary/10 px-3 py-1 font-code text-xs text-primary dark:border-primary-dark/30 dark:bg-primary-dark/10 dark:text-primary-dark">6
                        positions</span>
                    <span
                        class="rounded-full border border-outline bg-surface-alt px-3 py-1 font-code text-xs text-on-surface dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark">No
                        JavaScript</span>
                </div>
            </header>

            <h2 class="font-title text-2xl font-semibold text-on-surface-strong dark:text-on-surface-dark-strong">
                Usage & Examples
            </h2>
            <p class="mt-2 font-paragraph text-on-surface/70 dark:text-on-surface-dark/70">
                Add the loader once in your layout and let htmx show it.
            </p>

            <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- Page loader --}}
                <div class="md:col-span-2">
                    @component('partials.section', [
                        'title' => 'Page Loader',
                        'description' => 'Put the loader in your layout and target it from the body. With overlay, every boosted link or form blurs the page and shows a centered spinner. This site uses exactly this setup: click any sidebar link.',
                    ])
                        <div class="mt-5 overflow-hidden rounded-radius border border-outline dark:border-outline-dark">
                            @include('partials.code', ['label' => 'layout.blade.php', 'code' => $pageLoaderCode])
                        </div>
                    @endcomponent
                </div>

                {{-- Sizes --}}
                <div>
                    @component('partials.section', [
                        'title' => 'Sizes',
                        'description' => 'Forced visible here with the htmx-request class.',
                    ])
                        @component('partials.example')
                            @verbatim
                                <div class="flex items-center gap-6">
                                    @include('jkc.feedbacks.loader', ['id' => 'demo-sm', 'size' => 'sm', 'position' => 'inline', 'class' => 'htmx-request'])
                                    @include('jkc.feedbacks.loader', ['id' => 'demo-md', 'size' => 'md', 'position' => 'inline', 'class' => 'htmx-request'])
                                    @include('jkc.feedbacks.loader', ['id' => 'demo-lg', 'size' => 'lg', 'position' => 'inline', 'class' => 'htmx-request'])
                                </div>
                            @endverbatim
                        @endcomponent
                    @endcomponent
                </div>

                {{-- Live request --}}
                <div>
                    @component('partials.section', [
                        'title' => 'Live Request',
                        'description' => 'An inline loader next to a button that sends an htmx request.',
                    ])
                        @component('partials.example')
                            @verbatim
                                <div class="flex items-center gap-3">
                                    <button type="button" hx-get="/tables/users/table" hx-swap="none"
                                        hx-indicator="#demo-inline-loader"
                                        class="rounded-radius bg-primary px-4 py-2 text-sm font-medium text-on-primary dark:bg-primary-dark dark:text-on-primary-dark">
                                        Send request
                                    </button>

                                    @include('jkc.feedbacks.loader', [
                                        'id' => 'demo-inline-loader',
                                        'size' => 'sm',
                                        'position' => 'inline',
                                    ])
                                </div>
                            @endverbatim
                        @endcomponent
                    @endcomponent
                </div>

            </div>
        </section>

        {{-- ── RIGHT COLUMN: PROPS + SOURCE (1/3) ────────────── --}}
        <aside id="properties" class="scroll-mt-6 lg:col-span-1">
            <h2 class="font-title text-2xl font-semibold text-on-surface-strong dark:text-on-surface-dark-strong">
                Properties
            </h2>
            <p class="mt-2 font-paragraph text-on-surface/70 dark:text-on-surface-dark/70">
                All configuration properties of the loader component.
            </p>

            <div class="mt-6">
                @foreach ($rows as $group)
                    <div class="mb-6 overflow-hidden rounded-radius border border-outline last:mb-0 dark:border-outline-dark">
                        <h3
                            class="border-b border-outline bg-surface-alt px-4 py-2.5 font-title text-sm font-semibold uppercase tracking-wide text-on-surface-strong dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark-strong">
                            {{ $group[0] }}
                        </h3>
                        <div>
                            @foreach ($group[1] as $row)
                                <div class="border-b border-outline px-4 py-3 last:border-b-0 dark:border-outline-dark">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <code
                                            class="rounded bg-primary/10 px-2 py-0.5 font-code text-xs font-semibold text-primary dark:bg-primary-dark/10 dark:text-primary-dark">{{ $row[0] }}</code>
                                        <span class="font-code text-xs text-on-surface/50 dark:text-on-surface-dark/50">{{ $row[1] }}</span>
                                        <code
                                            class="ml-auto rounded bg-surface-alt px-2 py-0.5 font-code text-xs text-on-surface/60 dark:bg-surface-dark-alt dark:text-on-surface-dark/60">{{ $row[2] }}</code>
                                    </div>
                                    <p class="mt-1.5 font-paragraph text-xs leading-relaxed text-on-surface/70 dark:text-on-surface-dark/70">
                                        {!! $row[3] !!}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="source" class="mt-8 scroll-mt-6">
                @component('partials.section', [
                    'title' => 'Source Code',
                    'description' => 'Full source of the jkc.feedbacks.loader component view.',
                ])
                    @include('partials.source', ['view' => 'jkc.feedbacks.loader'])
                @endcomponent
            </div>
        </aside>

    </div>
@endsection
