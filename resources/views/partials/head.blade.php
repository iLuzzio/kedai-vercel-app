<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
{{-- Tailwind (CDN) + Alpine.js: tidak perlu npm / build untuk menjalankan sistem --}}
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
<style>[x-cloak]{display:none !important}</style>
<style type="text/tailwindcss">
  @layer components {
    .card { @apply rounded-xl border border-gray-200 bg-white shadow-sm; }
    .btn-primary { @apply inline-flex items-center justify-center gap-1.5 rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-orange-600 disabled:cursor-not-allowed disabled:opacity-50; }
    .btn-secondary { @apply inline-flex items-center justify-center gap-1.5 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50; }
    .btn-danger { @apply inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50; }
    .btn-success { @apply inline-flex items-center justify-center gap-1.5 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50; }
    .btn-sm { @apply px-3 py-1.5 text-xs; }
    .input { @apply block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500; }
    .label { @apply mb-1 block text-sm font-medium text-gray-700; }
    .th { @apply px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500; }
    .td { @apply px-4 py-3 text-sm text-gray-700; }
  }
</style>
