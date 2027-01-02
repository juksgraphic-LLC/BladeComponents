# jkc-internal

Parts of the table and the filter bar. **Never include them from an app**: names and variables can change in any version.
`BladeComponents::all()` does not list them.

## tables/

Included by `jkc.tables.table`. They share its Alpine state.

| View | Shows |
|---|---|
| `toolbar` | Search field, filters, rows per page |
| `select`, `filter`, `per-page` | The dropdown, and its two uses |
| `head`, `row` | Header and one line |
| `checkbox`, `actions` | First and last cell of a line |
| `cells/*` | One view per column `type`, found by its file name |
| `pagination` | Page buttons |
| `empty`, `error` | No result, loading error |
| `delete-modal` | Confirmation, built with `jkc.modals.modal` |
| `icon` | Every SVG icon of the table, chosen with `jkcIcon` |

Variables start with `jkc` (`$jkcTable`, `$jkcColumn`), so they never collide with the variables of the page.
`icon` must get its four variables each time (`jkcIcon`, `jkcIconClass`, `jkcIconStroke`, `jkcIconAttrs`): a missing one
would take the value of the parent view.

## filters/

Included by `jkc.filters.bar`.

| View | Shows |
|---|---|
| `layouts/row` | `inline`, `compact` and `stacked` variants |
| `layouts/panel` | `sidebar` variant, folded on small screens |
| `partials/search`, `partials/filters`, `partials/select`, `partials/reset` | Each part |

The names of these views are in `BarViews`: change them there when you move a file.
