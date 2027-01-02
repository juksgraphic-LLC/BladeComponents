# Forms

`Form` builds a whole form from an array. Each field also works alone, inside an Alpine scope. Needs Alpine.js.

```blade
@include('jkc.forms.form', [
    'action'      => '/products/4',
    'method'      => 'PUT',
    'submitAttrs' => 'hx-post="/products/4" hx-target="#form-response"',
    'initialData' => ['id' => 4, 'name' => 'Sneakers', 'category' => '2'],
    'fields'      => [
        ['type' => 'text',     'name' => 'name',     'label' => 'Name', 'required' => true],
        ['type' => 'select',   'name' => 'category', 'label' => 'Category', 'options' => [['id' => 1, 'title' => 'Bags'], ['id' => 2, 'title' => 'Shoes']]],
        ['type' => 'textarea', 'name' => 'content',  'label' => 'Description', 'useQuill' => true, 'output' => 'html'],
        ['type' => 'file',     'name' => 'photo',    'accept' => 'image/*'],
    ],
])
```

## How data moves

```
initialData ─► Alpine state "formData" ─► x-model in each field ─► named inputs ─► normal form submit
```

Selects, check boxes, radios and Quill write **hidden inputs**, so the server reads a normal form (`$_POST`).

## Form props

| Prop | Default | What it does |
|---|---|---|
| `fields` | `[]` | List of fields, `type` chooses the view |
| `initialData` | `[]` | Values by field name. An `id` in it means "edit" (`isEdit()`) |
| `action` | `''` | |
| `method` | `POST` | `GET`, `POST`, `PUT`, `PATCH`, `DELETE`. The last three send `POST` + a hidden `_method` |
| `submitAttrs` | `''` | **Raw** attributes on the `<form>` (htmx, `enctype`, `@submit`) |
| `submitText` | `null` | Default: `Save` when editing, else `Validate` |
| `class`, `attrs` | `''` | On the outer `<div>` |
| `submit` | – | Slot that replaces the button |

Rules:

- **No CSRF field is added**: send the token with `submitAttrs` (`hx-headers`) or a meta tag.
- With a file field, add `enctype="multipart/form-data"` in `submitAttrs` (`hx-encoding` for htmx).
- `#form-response` is an empty `<div>` in the form for the server answer. Two forms on one page repeat this id.
- The button reads `loading` of the Alpine state, but the form never changes it: set it yourself if you need it.

## Field types

| `type` | Class | View | Own keys |
|---|---|---|---|
| `text`, `email`, `password`, `number`, `date`... | `Input` | `jkc.forms.input` | `placeholder`, `required` |
| `textarea` | `Textarea` | `jkc.forms.textarea` | see below |
| `select` | `Select` | `jkc.forms.select` | `options`, `multiple` |
| `checkbox` | `CheckBox` | `jkc.forms.checkbox` | one switch (`0` / `1`), or `multiple` + `options` |
| `radio` | `Radio` | `jkc.forms.radio` | `options`, `required`. Without value, the first option is chosen |
| `file` | `FileInput` | `jkc.forms.file` | `accept`, `recommended`, `required`. Shows a preview |

Common keys: `label`, `name`, `class`. An unknown type uses `Input`.

A field used **alone** also takes `model` (the Alpine object that holds the values, default `formData`) and `initialData`.
`Input` and `Textarea` read their value from `model` only:

```blade
<div x-data="{ product: { name: 'Sneakers' } }">
    @include('jkc.forms.input', ['name' => 'name', 'label' => 'Name', 'model' => 'product'])
</div>
```

**Options** are a list of arrays: `['id' => 1, 'title' => 'Shoes']`. `value` also works for `id`; `name` and `label` also
work for `title`. A simple `[1 => 'Shoes']` array does **not** work here (it does in `Filters` and `Tables`).

A multiple value can be an array or `'1,2,3'`; it is sent as `name[]`.

## Textarea

| Key | Default | What it does |
|---|---|---|
| `useQuill` | `null` | Rich editor. Alone, `null` means **Quill on** unless `isSimple`. In a `Form` the default is **off** |
| `output` | `delta` | `delta` (JSON) or `html` |
| `rows`, `placeholder` | `4`, a text | |
| `uploadUrl` | `''` | Sends images to this URL instead of keeping base64 |
| `uploadField` | `image` | Name of the file in the request |
| `maxImageSize` | 5 MB | Bytes, `0` = no limit |
| `imageTypes` | png, jpeg, gif, webp | |
| `uploadHeaders` | `[]` | Example: `['X-CSRF-Token' => $token]` |

Quill needs `window.Quill` and its CSS (`quill.snow.css`). The upload URL must answer `{"url": "..."}`; the full contract is
in the [main README](../../../README.md#rich-text-editor-image-uploads).

With `output => 'html'` the browser can send any HTML: **clean it on the server** if you do not trust the author.

## Classes

| Class | Job |
|---|---|
| `Form` | `viewFor()` chooses the view of a field, `fieldParams()` prepares its props |
| `FormField` | Abstract parent of the fields: cleans names and Alpine paths, normalizes options and values |
| `Input`, `Textarea`, `Select`, `CheckBox`, `Radio`, `FileInput` | One per field |
| `…Styles` | Tailwind classes, one per class above (not for `FormField`) |

`Form::fieldParams()` is a **fixed list**: a new field key must be added there, or the form ignores it.

Dependencies: `Form` → `Component`; fields → `FormField` → `Component`. `Form` knows the field **views**, not the field classes.
