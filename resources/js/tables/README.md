# tables

JavaScript of [`jkc.tables.table`](../../../src/Components/Tables/README.md).

## Alpine components

| File | Component | Job |
|---|---|---|
| `table.js` | `jkcTable` | The root. Joins the six parts below |
| `body.js` | `jkcTableBody` | Selection, row clicks and action events |
| `dropdown.js` | `jkcTableFilter`, `jkcTablePerPage` | One dropdown, two uses. Search field above 8 choices |
| `pagination.js` | `jkcTablePagination` | Page list and "go to page" |
| `helpers.js` | – | `checked()`, `plain()`, `buildPageList()`, `compose()` |

The last four are **inside** `jkcTable` in the page, so they read its state (`rows`, `currentPage`...).

## parts/

| File | Adds |
|---|---|
| `with-config.js` | Reads `data-config` and the other `data-jkc-*` attributes; `rowUrl()`, `editUrl()` |
| `with-query.js` | Search, filters, sorting, `buildParams()` |
| `with-paging.js` | `currentPage`, `lastPage`, `goToPage()` |
| `with-commands.js` | `emit()`, `refresh()`, `resetFilters()` |
| `with-deletion.js` | Confirmation and `DELETE` request |
| `with-fetching.js` | `fetchData()`, `applyResponse()`, `loading`, `errorMessage` |

`compose()` joins them and runs their `init()` **in order**: `with-config` must stay first and `with-fetching` last,
because the first request needs the configuration.

## One load

```
search / filter / sort ─► resetAndFetch() ─► page = 1 ─► fetchData() ─► applyResponse() ─► rows
page change            ─► goToPage() ───────────────────►
```

`lastRequestId` ignores an old answer that arrives late. When htmx is present, `htmx.process()` runs on the new rows.

Build after a change: `npm run build:table`.
