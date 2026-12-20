@props(['name'])
@php
$paths = [
 'box'=>'M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5 M12 12v10 M7.5 4.5l9 5',
 'home'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
 'stock'=>'M3 8l4-4m-4 4h17 M21 16l-4 4m4-4H4',
 'history'=>'M3 11a9 9 0 1 1 2 7 M3 4v7h6 M12 7v5l3 2',
 'exit'=>'M10 4H4v16h6 M9 12h12l-4-4m4 4-4 4',
 'plus'=>'M5 12h14 M12 5v14',
 'alert'=>'M12 3L2 21h20z M12 10v4 M12 17v.2',
 'layers'=>'M2 7l10-5 10 5-10 5z M2 12l10 5 10-5 M2 17l10 5 10-5',
 'money'=>'M3 5h18v14H3z M9 12a3 3 0 1 0 6 0 3 3 0 1 0-6 0 M6 12h.2 M18 12h.2',
 'menu'=>'M3 6h18 M3 12h18 M3 18h18',
 'next'=>'M5 12h14m-6-6 6 6-6 6',
];
@endphp
<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$name] }}"/></svg>
