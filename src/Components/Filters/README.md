# Filters

A filter bar and a pager for lists loaded as JSON. They draw the **controls only**: your page draws the results.

| Folder | Component | View |
|---|---|---|
| [`Bars/`](Bars/README.md) | `Bar`: search, selects, sorting, loading | `jkc.filters.bar` |
| [`Pagers/`](Pagers/README.md) | `Pager`: pages, rows per page, summary | `jkc.filters.pager` |

Use [`Tables`](../Tables/README.md) for a ready-made table, and these two for cards, grids or your own table.

```blade
@include('jkc.filters.bar', [
    'options' => [
        'id'       => 'products',
        'endpoint' => '/api/products',
        'search'   => true,
        'filters'  => [['key' => 'status', 'label' => 'Status', 'options' => ['on' => 'Online', 'off' => 'Hidden']]],
    ],
])

<div x-data="{ items: [] }"
     x-on:filterbar:loaded.window="if ($event.detail.barId === 'products') items = $event.detail.items">
    <template x-for="item in items" :key="item.id"><p x-text="item.name"></p></template>
</div>

@include('jkc.filters.pager', ['options' => ['bar' => 'products']])
```

## How they talk

The bar owns the state and makes the requests. Everything goes through events on `window`, and each event carries `barId`:

```
Pager / your page ── commands (filterbar:set-page...) ──► Bar ── fetch ──► server
Pager / your page ◄── events (filterbar:loaded...) ────── Bar ◄── JSON ─── server
```

So several bars can live on one page, if each has its own `id`.

## Dependency rule

`Pagers` uses `BarEvents` and `BarCommands`. `Bars` never uses `Pagers`.
The JavaScript is in [`resources/js/filters`](../../../resources/js/filters/README.md).
