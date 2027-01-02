# Bars

The filter bar. View: `jkc.filters.bar`. Needs Alpine.js and the Bootstrap Icons font (`bi bi-search`...).
All settings go in **one** `options` array; the translated texts go in a separate `texts` array.

## Options

| Key | Default | What it does |
|---|---|---|
| `endpoint` | **required** | URL that returns the JSON. It may already contain `?` |
| `id` | random | The `barId` of every event. Give one to connect a pager |
| `filters` | `[]` | See below |
| `search` | off | `true`, or `['placeholder' => '...', 'debounce' => 300]` |
| `variant` | `inline` | `inline`, `compact`, `stacked`, `sidebar` |
| `perPage` | `10` | |
| `sort` | none | `'name'` or `['column' => 'name', 'direction' => 'desc']` |
| `autoload` | `true` | First request when the page loads |

Filter: `key` (letters, digits, `_ . -`, unique), `label`, `type` (`select` or `multiselect`), `options`, `default`.
Options: `['on' => 'Online']` or `[['value' => 'on', 'label' => 'Online']]`.

`texts` keys: `title`, `reset`, `search`, `empty`, `clear`, `all`, `selected`.

With no filter and no search, the bar prints a hidden element and still loads the data: useful for a list with only a pager.

## Request and response

```
GET /api/products?page=1&per_page=10&search=bag&filters[status]=on&filters[size][]=M&sort=name&direction=desc
```

```json
{ "data": [{ "id": 1 }], "current_page": 1, "last_page": 4, "per_page": 10, "total": 38, "from": 1, "to": 10 }
```

The numbers may also be inside `"meta"`. This is the JSON of a Laravel paginator.

## Events sent by the bar (`BarEvents`)

| Event | Detail (plus `barId`) |
|---|---|
| `filterbar:change` | `filters`, `search`, `sort`, `query` |
| `filterbar:loading` | `url` |
| `filterbar:loaded` | `items`, `meta`, `raw`, `url`, `sort` |
| `filterbar:error` | `url`, `status`, `message` |
| `filterbar:reset` | – |

## Commands read by the bar (`BarCommands`)

| Event to send | Detail |
|---|---|
| `filterbar:set-page` | `{ barId, page }` |
| `filterbar:set-per-page` | `{ barId, perPage }` |
| `filterbar:set-sort` | `{ barId, sort, direction }` |
| `filterbar:refresh` | `{ barId }` |

## Classes

| Class | Job |
|---|---|
| `Bar` | Reads the options, gives the Alpine configuration (`toArray()`, `toJson()`) |
| `BarNormalizer` | Checks endpoint, search, variant, sort... |
| `FilterNormalizer` | Checks each filter and its options |
| `BarStyles` | Classes of each variant |
| `BarViews` | Names of the internal views |
| `BarDefaults`, `BarDirections`, `BarTypes`, `BarVariants` | Allowed and default values |
| `BarEvents`, `BarCommands` | Event names, given to the JavaScript |
| `BarErrors` | Error keys |

A bad option throws `InvalidArgumentException` with a key of `BarErrors`, for example `filterbar.error.filter_key_duplicate`.

Dependencies: everything points to the small constant classes; `Bar` → normalizers → constants.
