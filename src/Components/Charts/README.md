# Charts

An [ApexCharts](https://apexcharts.com) chart in a card. View: `jkc.charts.apex`.
Needs Alpine.js and `window.ApexCharts`.

```blade
@include('jkc.charts.apex', [
    'title'   => 'Sales',
    'chartId' => 'sales-chart',
    'options' => [
        'chart'  => ['type' => 'area', 'height' => 300],
        'series' => [['name' => 'Orders', 'data' => [12, 18, 9]]],
        'xaxis'  => ['categories' => ['Mon', 'Tue', 'Wed']],
    ],
])
```

## Props

| Prop | Default | What it does |
|---|---|---|
| `title` | `'Chart'` | Card title; an empty title becomes `Chart` |
| `subtitle` | `null` | Text under the title |
| `chartId` | random | Id of the chart element: must be unique on the page |
| `options` | `[]` | Any ApexCharts option, as a PHP array |
| `mergeDefaults` | `true` | Adds `ApexChart::CHART_DEFAULTS` under your options |
| `wrapClass` | `''` | Extra classes on the card |

## Classes

| Class | Job |
|---|---|
| `ApexChart` | `chartOptions()` merges the defaults, `optionsJson()` gives safe JSON |
| `ApexChartStyles` | Classes of the card, header and canvas |

Rules:

- Merging uses `array_replace_recursive()`: lists are merged **by position**. Two custom `colors` keep the four other
  default colors after them.
- Options are JSON: **no JavaScript function** (formatters) can be passed from PHP.
- The defaults use the dark theme and fixed colors (`#7367F0`...), not the colors of `theme.css`. Pass `colors` and
  `theme` for another look.

Depends on `Component`.
