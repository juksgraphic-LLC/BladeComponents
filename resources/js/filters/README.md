# filters

JavaScript of the [filter bar and the pager](../../../src/Components/Filters/README.md).

## Alpine components

| File | Component | Job |
|---|---|---|
| `bar.js` | `filterBar` | Owns the state, makes the requests, sends the events |
| `selects/index.js` | `filterSelect` | One select: keyboard, search, multiple choice |
| `pager/index.js` | `filterPager` | Shows the pages, sends commands to the bar |

`filterSelect` does not know the bar: it sends the DOM event `filter-select-change` (`{ key, value }`), caught by the bar's layout.

## Functions without state

| File | Job |
|---|---|
| `query.js` | Builds the query string and the URL |
| `filters.js` | Cleans the filter values |
| `sort.js` | Checks and compares sorting |
| `pagination.js` | Checks a page or a page size, follows the server |
| `pages.js` | List of page numbers with gaps, text with `{placeholders}` |
| `response.js` | Reads `data` and the numbers of the JSON |
| `http.js` | `fetchJson()` and its errors |
| `events.js` | Sends and listens to `window` events, filtered by `barId` |
| `constants.js`, `selects/constants.js` | Names and default texts |
| `selects/options.js` | Options and selection of a select |

## One load

```
setFilter() / setSort()  ─► filterbar:change ─► load()
setSearch()              ─► filterbar:change ─► wait (debounce) ─► load()
load() ─► cancel the old request ─► filterbar:loading ─► fetch ─► filterbar:loaded | filterbar:error
```

- Event names come from PHP (`BarEvents`, `BarCommands`): change them there, not here.
- Each new request cancels the previous one (`AbortController`).
- `destroy()` removes the listeners, so a bar swapped by htmx leaves nothing behind.

Build after a change: `npm run build:filter`.
