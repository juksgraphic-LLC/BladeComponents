# Pagers

Page buttons, "rows per page" and a summary, for a [filter bar](../Bars/README.md). View: `jkc.filters.pager`.

```blade
@include('jkc.filters.pager', ['options' => ['bar' => 'products', 'perPageOptions' => [12, 24, 48]]])
```

## Options

| Key | Default | What it does |
|---|---|---|
| `bar` | **required** | `id` of the bar |
| `id` | random | |
| `perPageOptions` | `[10, 25, 50]` | Whole numbers of 1 or more. `[]` hides the select |
| `siblings` | `2` | Pages shown on each side of the current one |
| `summary`, `perPage`, `pages` | `true` | Shows or hides each part |
| `texts` | English | `summary` (`{from}`, `{to}`, `{total}`), `per_page`, `nav`, `previous`, `next`, `page` (`{page}`) |

Here `texts` is **inside** `options`; for the bar it is next to it.

Rules:

- Hidden until the first answer of the bar.
- It never makes a request: it sends `filterbar:set-page` and `filterbar:set-per-page`.
- If the current page no longer exists (last row deleted), it goes back to the last page.
- Put the bar's `perPage` in `perPageOptions`, or the select shows no value.

## Classes

| Class | Job |
|---|---|
| `Pager` | Reads the options, `hasSummary()`, `hasPerPage()`, `hasPages()` |
| `PagerNormalizer` | Checks each option |
| `PagerDefaults` | Default values and texts |
| `PagerErrors` | `pager.error.bar_required`, `pager.error.per_page_options_invalid` |
| `PagerStyles` | Tailwind classes (constant) |

Depends on `Bars\BarEvents` and `Bars\BarCommands`.
