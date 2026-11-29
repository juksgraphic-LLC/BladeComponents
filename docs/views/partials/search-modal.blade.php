@php
    $json = json_encode(
        array_map(fn($c, $i) => ['id' => 'c' . $i] + $c, $components, array_keys($components)),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
    );
@endphp

<article>
    <div x-data="{
        searchTerm: '',
        panelHeight: null,
        components: {{ $json }},
        get hasQuery() { return this.searchTerm.trim().length > 0; },
        get filteredComponents() {
            const q = this.searchTerm.toLowerCase().trim();
            if (!q) return [];
            return this.components.filter(c =>
                c.title.toLowerCase().includes(q) || c.description.toLowerCase().includes(q));
        },
        onOpen() {
            this.searchTerm = '';
            setTimeout(() => document.getElementById('site-search-input')?.focus(), 50);
        }
    }" x-on:open-command-palette.window="$dispatch('jkc-open-modal', 'site-search-modal')"
        x-on:keydown.window.ctrl.k.prevent="$dispatch('jkc-open-modal', 'site-search-modal')"
        x-on:keydown.window.meta.k.prevent="$dispatch('jkc-open-modal', 'site-search-modal')"
        x-on:keydown.window.escape="$dispatch('jkc-close-modal', 'site-search-modal')"
        x-on:jkc-on-open-modal="if ($event.detail.id === 'site-search-modal') onOpen()">

        @component('jkc.modals.modal', [
            'id' => 'site-search-modal',
            'size' => 'lg',
            'animation' => 'zoom',
            'showClose' => false,
        ])
            @slot('header')
                <div class="flex w-full items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="shrink-0 text-primary dark:text-primary-dark">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <input id="site-search-input" type="text" x-model="searchTerm"
                        x-on:keydown.enter.prevent="document.querySelector('#site-search-results a')?.click()"
                        placeholder="Write the component name (ex: Modal, Carousel, Alert)..."
                        class="flex-1 bg-transparent text-sm text-on-surface outline-none placeholder:text-on-surface/40 dark:text-on-surface-dark dark:placeholder:text-on-surface-dark/40"
                        autocomplete="off" spellcheck="false">
                </div>
            @endslot

            @slot('body')
                {{-- The outer box animates its height to the inner content height, measured by x-resize --}}
                <div x-bind:style="panelHeight !== null && { height: panelHeight + 'px' }"
                    class="overflow-hidden transition-[height] duration-250 ease-out motion-reduce:transition-none">
                    <div x-resize="panelHeight = $height">

                        {{-- Idle state --}}
                        <div x-show="!hasQuery" class="py-8 text-center">
                            <i class="bx bx-search mb-2 text-3xl text-on-surface/30 dark:text-on-surface-dark/30" aria-hidden="true"></i>
                            <p class="text-xs text-on-surface/60 dark:text-on-surface-dark/60">Start typing to find a component…</p>
                        </div>

                        {{-- Results --}}
                        <ul id="site-search-results" x-cloak x-show="hasQuery && filteredComponents.length > 0"
                            class="-mx-2 max-h-[50vh] space-y-1 overflow-y-auto py-1" role="listbox" aria-label="Components">
                            <template x-for="(comp, index) in filteredComponents" :key="comp.id">
                                <li role="option">
                                    <a :href="comp.url" x-on:click="$dispatch('jkc-close-modal', 'site-search-modal')"
                                        class="group flex items-center gap-3 rounded-radius px-2 py-2 outline-none transition-colors animate-[jkc-search-in_.25s_ease-out_both] hover:bg-primary/5 focus-visible:bg-primary/10 focus-visible:ring-2 focus-visible:ring-primary motion-reduce:animate-none dark:hover:bg-primary-dark/5 dark:focus-visible:bg-primary-dark/10 dark:focus-visible:ring-primary-dark"
                                        :class="index === 0 && 'bg-primary/5 dark:bg-primary-dark/5'">
                                        <span
                                            class="flex size-9 shrink-0 items-center justify-center rounded-radius bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-on-primary dark:bg-primary-dark/10 dark:text-primary-dark dark:group-hover:bg-primary-dark dark:group-hover:text-on-primary-dark">
                                            <i :class="comp.icon" class="text-lg" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate text-sm font-semibold text-on-surface group-hover:text-primary dark:text-on-surface-dark dark:group-hover:text-primary-dark"
                                                x-text="comp.title"></span>
                                            <span class="mt-0.5 block truncate text-xs text-on-surface/70 dark:text-on-surface-dark/70"
                                                x-text="comp.description"></span>
                                        </span>
                                        <kbd x-show="index === 0"
                                            class="hidden shrink-0 rounded border border-outline px-1.5 py-0.5 text-[10px] text-on-surface/60 sm:inline dark:border-outline-dark dark:text-on-surface-dark/60">Enter</kbd>
                                        <i class="bx bx-right-arrow-alt shrink-0 text-lg text-primary opacity-0 transition-all -translate-x-1 group-hover:translate-x-0 group-hover:opacity-100 motion-reduce:transition-none dark:text-primary-dark"
                                            aria-hidden="true"></i>
                                    </a>
                                </li>
                            </template>
                        </ul>

                        {{-- Only when the user typed something that matches nothing --}}
                        <div x-cloak x-show="hasQuery && filteredComponents.length === 0" x-transition.opacity.duration.200ms
                            class="py-8 text-center">
                            <i class="bx bx-folder-open mb-2 text-3xl text-on-surface/30 dark:text-on-surface-dark/30" aria-hidden="true"></i>
                            <p class="text-xs text-on-surface/60 dark:text-on-surface-dark/60">
                                No component found for "<span x-text="searchTerm.trim()"
                                    class="font-semibold text-on-surface dark:text-on-surface-dark"></span>"
                            </p>
                        </div>
                    </div>
                </div>
            @endslot

            @slot('footer')
                <div
                    class="flex w-full items-center justify-between text-[11px] text-on-surface/50 dark:text-on-surface-dark/50">
                    <span>Enter to open the first result · Escape to close</span>
                    <span x-cloak x-show="hasQuery" class="font-code" x-text="filteredComponents.length + (filteredComponents.length === 1 ? ' result' : ' results')"></span>
                </div>
            @endslot
        @endcomponent
    </div>

</article>
