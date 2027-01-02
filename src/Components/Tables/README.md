# Tables

A table that loads its rows as JSON: search, filters, sorting, pages, selection, actions. View: `jkc.tables.table`.
Needs Alpine.js.

```blade
@include('jkc.tables.table', [
    'tableId'    => 'users',
    'baseRoute'  => '/admin/users',
    'endpoint'   => '/admin/users/table',
    'withAction' => ['view', 'edit', 'delete'],
    'selectable' => true,
    'perPage'    => 10,
    'headers'    => [
        ['key' => 'name',   'label' => 'Name', 'type' => 'avatar_text', 'avatarKey' => 'photo', 'subtitleKey' => 'email', 'sortable' => true],
        ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'variants' => ['active' => 'success', 'banned' => 'danger']],
        ['key' => 'role.name', 'label' => 'Role'],
    ],
    'filters'    => [['key' => 'status', 'label' => 'Status', 'options' => ['active' => 'Active', 'banned' => 'Banned']]],
])
```

## Props

| Prop | Default | What it does |
|---|---|---|
| `baseRoute` | `''` | Base of the row links. Empty = no links, only events |
| `endpoint` | `baseRoute` | URL of the JSON. Must **not** contain `?` |
| `headers` | `[]` | The columns. `columns` is read only when `headers` is empty |
| `filters` | `[]` | `key`, `label`, `options` (`['a' => 'A']` or `[['value' =>, 'label' =>]]`) |
| `withAction` | `[]` | `view`, `edit`, `delete` |
| `selectable` | `false` | Check boxes |
| `perPage` | `5` | Added to 5, 10, 25, 50, 100 in the select |
| `tableId` | from the endpoint | Same id at each render. Two tables with one endpoint need their own |
| `labels` | see below | Texts and default images |

Used `labels`: `na` (`N/A`), `empty` (`-`), `avatarPlaceholder`, `imagePlaceholder`.
`loadingError` and `deleteError` exist but are **not used yet**: the JavaScript has fixed English texts.

## Columns

Common keys: `key` (dots allowed: `role.name`), `label`, `sortable`, `type`, or `view` for your own cell.

| `type` | Shows | Own keys |
|---|---|---|
| `text` (default) | The value | |
| `avatar_text` | Round image, text, second line | `avatarKey` (`avatar`), `subtitleKey` |
| `badge` | Colored label | `variants` (value → color), `defaultVariant` (`neutral`) |
| `boolean` | Check or cross icon | |
| `progress` | Bar from 0 to 100 | `variant` |
| `image` | Square image | |
| `link` | External link | |
| `date`, `currency` | The value **as sent**: format it on the server | |

Colors: `success`, `warning`, `danger`, `primary`, `info`, `neutral`.

**New cell type:** add `components/jkc-internal/tables/cells/{type}.blade.php`; it is found by its file name.
**Cell in your app:** `'view' => 'tables.cells.price'`. The view gets `$jkcColumn` and the Alpine variable `item`:

```blade
<strong x-text="{{ $jkcColumn->cell()->valueExpr() }} + ' €'"></strong>
```

## Request and response

```
GET /admin/users/table?page=1&per_page=10&search=ana&sort=name&direction=asc&filters[status]=active
```

```json
{ "data": [{ "id": 7, "name": "Ana" }], "total": 42, "current_page": 1, "last_page": 5 }
```

Each row needs an `id`. On the server, accept only known `sort` columns: the value comes from the browser.

## Actions

| | With `baseRoute` | Without |
|---|---|---|
| `view` | Link to `{baseRoute}/{id}`, on the whole row | `jkc-table-view` event |
| `edit` | Link to `{baseRoute}/{id}/edit` | `jkc-table-edit` event |
| `delete` | Confirmation, then `DELETE {baseRoute}/{id}` | `jkc-table-delete` event |

With `baseRoute` the events are sent too, and `event.preventDefault()` stops the link or the confirmation.
Requests send `X-CSRF-TOKEN` when the page has `<meta name="csrf-token">`.

## Events

| Event | Direction | Detail |
|---|---|---|
| `jkc-table-view`, `-edit`, `-delete` | from the table | `{ tableId, item }`, can be cancelled |
| `jkc-table-selection-change` | from the table | `{ tableId, selectedIds, selectedItems }` |
| `jkc-table-refresh` | to the table (`window`) | the table id as a string, or nothing for all |
| `jkc-table-reset-filters` | to the table (`window`) | same |

The selection is cleared each time rows are loaded.

## Classes

| Class | Job |
|---|---|
| `Table` | Setters (`setHeaders()`...), then `toJson()` for Alpine |
| `TableColumn` | Chooses the cell view of a column |
| `TableCell` | Turns `role.name` into the JavaScript `item?.role?.name`; badge and bar colors |
| `TableRow` | Actions of a row: link or button |
| `TableFilters`, `TableLabels`, `TablePagination` | Clean their part of the configuration |

All are `final` and none extends `Component`. `Table` → the six others; `TableColumn` → `TableCell` and `BladeComponents::path()`.
The JavaScript is in [`resources/js/tables`](../../../resources/js/tables/README.md).
