@php

    $componentCategories = [
        'Layout & Containers' => [
            [
                'title' => 'Cards',
                'description' => 'Flexible containers with headers, footers, and slot support.',
                'url' => '/components/card',
                'icon' => 'bx bx-id-card',
            ],
            [
                'title' => 'Accordion',
                'description' => 'Collapsible content panels with multiple variants and custom icons.',
                'url' => '/components/accordion',
                'icon' => 'bx bx-list-plus',
            ],
            [
                'title' => 'Tabs',
                'description' => 'Organize content into multiple panels with various design variants.',
                'url' => '/components/tab',
                'icon' => 'bx bx-tab',
            ],
            [
                'title' => 'List Group',
                'description' =>
                    'Flexible item lists supporting links, badges, checkboxes, avatars, and custom layouts.',
                'url' => '/components/list',
                'icon' => 'bx bx-list-ul',
            ],
        ],
        'Forms & Inputs' => [
            [
                'title' => 'Forms',
                'description' => 'Dynamic modular form containers supporting array data, SlimSelect, and Quill JS.',
                'url' => '/components/form',
                'icon' => 'bx bx-clipboard',
            ],
        ],
        'Navigation' => [
            [
                'title' => 'Pagination',
                'description' => 'Autonomous pagination component with customizable window size and total items.',
                'url' => '/components/pagination',
                'icon' => 'bx bx-chevrons-right',
            ],
            [
                'title' => 'Breadcrumb',
                'description' => 'Navigation trail indicating current page location with multiple separator styles.',
                'url' => '/components/breadcrumb',
                'icon' => 'bx bx-chevron-right',
            ],
        ],
        'Overlays & Modals' => [
            [
                'title' => 'Dropdowns',
                'description' => 'Toggleable menu overlays for actions, links, and contextual options.',
                'url' => '/components/dropdown',
                'icon' => 'bx bx-menu',
            ],
            [
                'title' => 'Modals',
                'description' => 'Dialog windows with various sizes, positions, and animations.',
                'url' => '/components/modal',
                'icon' => 'bx bx-windows',
            ],
            [
                'title' => 'Offcanvas',
                'description' => 'Sliding side panels supporting 4 different directions.',
                'url' => '/components/offcanvas',
                'icon' => 'bx bx-layout',
            ],
        ],
        'Feedback & Messages' => [
            [
                'title' => 'Alerts',
                'description' => 'Short contextual messages with 8 types and 9 styles.',
                'url' => '/components/alert',
                'icon' => 'bx bx-bell',
            ],
            [
                'title' => 'Loader',
                'description' => 'Simple spinner shown during htmx requests and boosted page changes.',
                'url' => '/components/loader',
                'icon' => 'bx bx-loader-alt',
            ],
            [
                'title' => 'Toasts & Notifications',
                'label' => 'Toasts',
                'description' => 'Push notifications and brief messages with a built-in stack manager.',
                'url' => '/components/toast',
                'icon' => 'bx bx-message-square-detail',
            ],
        ],
        'Data Visualization' => [
            [
                'title' => 'Carousel',
                'description' => 'Image and content sliders powered by Alpine.js.',
                'url' => '/components/carousel',
                'icon' => 'bx bx-slideshow',
            ],
            [
                'title' => 'Tables',
                'description' => 'Dynamic tables using fetch',
                'url' => '/components/table',
                'icon' => 'bx bx-table',
            ],
            [
                'title' => 'Filter Bar',
                'description' => 'Search, filters, sort and pagination driven by events, with any display style.',
                'url' => '/components/filterbar',
                'icon' => 'bx bx-filter-alt',
            ],
            [
                'title' => 'ApexCharts',
                'description' => 'Interactive charts and data visualizations powered by ApexCharts.',
                'url' => '/components/apexcharts',
                'icon' => 'bx bx-bar-chart-alt-2',
            ],
        ],
    ];

    $components = [];
    foreach ($componentCategories as $catComponents) {
        foreach ($catComponents as $comp) {
            $components[] = $comp;
        }
    }

    $sidebarItems = [
        ['label' => 'Welcome', 'href' => '/', 'icon' => 'bx bx-rocket'],
        ['label' => 'Introduction', 'href' => '/docs', 'icon' => 'bx bx-home'],
    ];

    foreach ($componentCategories as $categoryName => $catComponents) {
        $sidebarItems[] = ['heading' => $categoryName];
        foreach ($catComponents as $c) {
            $sidebarItems[] = [
                'label' => $c['label'] ?? $c['title'],
                'href' => $c['url'],
                'icon' => $c['icon'],
            ];
        }
    }
@endphp


<!DOCTYPE html>
{{-- Theme state lives on <html>, saved by the Alpine persist plugin under the "dark" key (same key as the switch). --}}
<html lang="en"
    x-data="{ dark: $persist(false).as('dark') }"
    x-on:jkc-theme-dark.window="dark = true"
    x-on:jkc-theme-light.window="dark = false"
    x-bind:class="{ 'dark': dark }"
    x-bind:style="{ colorScheme: dark ? 'dark' : 'light' }">

<head>
    @include('partials.head')
</head>

{{-- Every boosted page change shows the loader (htmx adds .htmx-request to #jkc-page-loader) --}}
<body hx-boost:inherited="true" hx-indicator:inherited="#jkc-page-loader"
    class="bg-surface dark:bg-surface-dark scroll-smooth text-on-surface dark:text-on-surface-dark font-paragraph">

    @include('jkc.feedbacks.loader', ['id' => 'jkc-page-loader', 'overlay' => true, 'size' => 'lg'])

    <div x-cloak x-data="{ sidebarIsOpen: false }" class="relative flex w-full flex-col md:flex-row">

        <a class="sr-only" href="#main-content" hx-boost="false">Skip to main content</a>

        @include('jkc.sidebars.sidebar', [
            'items' => $sidebarItems,
            'searchLabel' => 'Search',
            'search' => false,
            'navLabel' => 'Navigation',
            'logo' => '<img src="/favicon/apple-touch-icon.png" alt="Juksgraphic" width="40" height="40" class="size-10">',
        ])

        <div id="page-scroll" class="h-svh w-full min-w-0 overflow-y-auto bg-surface dark:bg-surface-dark">

            <header
                class="sticky top-0 z-20 flex items-center gap-4 border-b border-outline bg-surface-alt px-4 py-4 dark:border-outline-dark dark:bg-surface-dark-alt">

                {{-- Sidebar toggle (mobile) --}}
                <button type="button" class="md:hidden" x-on:click="sidebarIsOpen = true">
                    <i class="bx bx-menu text-2xl text-primary dark:text-primary-dark"></i>
                    <span class="sr-only">Open sidebar</span>
                </button>

                @include('jkc.switches.theme', [
                    'storageKey' => 'dark',
                    'label' => 'Toggle dark mode',
                    'class' => 'shrink-0',
                ])

                {{-- Search: a single button, icon only on mobile, full field from md --}}
                <button type="button" aria-label="Search a component"
                    x-on:click="$dispatch('jkc-open-modal', 'site-search-modal')"
                    class="ml-auto flex h-9 w-9 items-center justify-center gap-4 rounded-full border border-outline bg-surface text-sm text-on-surface/70 transition-colors hover:border-primary/30 dark:border-outline-dark dark:bg-surface-dark dark:text-on-surface-dark/70 md:mx-auto md:ml-0 md:w-full md:max-w-xl md:flex-1 md:justify-between md:px-3">
                    <span class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <span class="hidden text-on-surface/50 dark:text-on-surface-dark/50 md:inline">Search a
                            component...</span>
                    </span>
                    <span class="hidden items-center gap-1 md:flex">
                        @foreach (['Ctrl', 'K'] as $key)
                            <kbd
                                class="inline-flex h-5 items-center rounded border border-outline bg-surface-alt px-1.5 text-[10px] font-medium text-on-surface/60 dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark/60">{{ $key }}</kbd>
                        @endforeach
                    </span>
                </button>
            </header>

            <main id="main-content" class="p-4">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.search-modal', ['components' => $components])
</body>
<script>
    @stack('scripts')
</script>

</html>