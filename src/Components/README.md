# Components

One folder per component family. Each component is **two classes and one view**:

| Part | Example | Job |
|---|---|---|
| Config class | `Cards\Card` | Default values, validation, questions (`hasHeader()`) |
| Styles class | `Cards\CardStyles` | Tailwind classes only, one method per HTML part |
| Blade view | `components/jkc/cards/card.blade.php` | HTML and Alpine.js |

`Filters` and `Tables` do not extend `Component`: they are built from smaller classes (see their README).

## Component.php (the base class)

| Method | Returns | What it does |
|---|---|---|
| `__construct(array $config)` | | Merges `$defaults` with the given config |
| `get(string $key, mixed $default = null)` | `mixed` | One config value |
| `toArray()` | `array` | Config as plain values. Most components **override** it to return only the Alpine state |
| `toJson(int $flags)` | `string` | `toArray()` as JSON that is safe inside an HTML attribute (`JSON_FLAGS`) |
| `jsonSerialize()` | `array` | For `json_encode()` |

`normalize()` (protected) converts nested values: components to arrays, enums to their value, closures to `null`.

## Folders

| Folder | Components | View (`jkc.…`) |
|---|---|---|
| [`Accordions/`](Accordions/README.md) | Accordion | `accordions.accordion` |
| [`Cards/`](Cards/README.md) | Card | `cards.card` |
| [`Charts/`](Charts/README.md) | ApexChart | `charts.apex` |
| [`Dropdowns/`](Dropdowns/README.md) | Dropdown | `dropdowns.dropdown` |
| [`Feedbacks/`](Feedbacks/README.md) | Alert, Loader, Notification, Toast | `feedbacks.alert`, `.loader`, `.notification`, `.toast` |
| [`Filters/`](Filters/README.md) | Bar, Pager | `filters.bar`, `filters.pager` |
| [`Forms/`](Forms/README.md) | Form, Input, Textarea, Select, CheckBox, Radio, FileInput | `forms.form`, `.input`, `.textarea`, `.select`, `.checkbox`, `.radio`, `.file` |
| [`Lists/`](Lists/README.md) | ListGroup | `lists.list` |
| [`Media/`](Media/README.md) | Carousel | `media.carousel` |
| [`Navigation/`](Navigation/README.md) | BreadCrumb, Pagination, Tabs | `navigations.breadcrumb`, `navigations.pagination`, `tabs.tab` |
| [`Overlays/`](Overlays/README.md) | Modal, Offcanvas | `modals.modal`, `overlays.offcanvas` |
| [`Tables/`](Tables/README.md) | Table | `tables.table` |
| [`Theme/`](Theme/README.md) | ThemeSwitch | `switches.theme` |

The sidebar (`jkc.sidebars.sidebar`) has no PHP class: its view does everything.

**The class folder and the view folder do not always have the same name** (`Navigation\Tabs` → `tabs/tab`,
`Overlays\Modal` → `modals/modal`, `Theme\ThemeSwitch` → `switches/theme`). Use the table above.

## How bad values are handled

| Family | Bad value |
|---|---|
| Every class extending `Component` | Replaced by the default, **silently**: a typo in `type` shows the default look |
| `Filters` | Most throw `InvalidArgumentException` with a key like `filterbar.error.endpoint_required` |
| `Tables` | Wrong types become empty arrays; an unknown cell type becomes `text` |

Ids keep only letters, digits, `_` and `-`. An empty id becomes a **random** one on each render: give an id
when you open the component by event or when htmx swaps the page.

## Add a component

1. `src/Components/Foo/Foo.php`: extend `Component`, fill `$defaults`, clean every key in the constructor, add one
   getter per value.
2. `src/Components/Foo/FooStyles.php`: take the `Foo` object, return full Tailwind class names
   (never `'bg-' . $color`: Tailwind reads the files as text and would miss it).
3. `components/jkc/foos/foo.blade.php`: build both objects at the top, reading **each prop with `??`**.
4. `tests/Features/FooTest.php`: render the view and check the HTML.
5. `docs/views/components/foo.blade.php`: the demo page.
6. Add it to this README, to [`components/README.md`](../../components/README.md) and to the CHANGELOG.

## Add a prop to an existing component

Change **both** places, or the prop is ignored: `$defaults` + the constructor of the class, **and** the array at the
top of the view. For a form field, also `Form::fieldParams()`.
