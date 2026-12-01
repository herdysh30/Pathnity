<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard — Pathnity' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <link rel="stylesheet" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    <x-dashboard.sidebar />

    <div class="p-4 sm:ml-64 pt-20 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <x-flash-alert />
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <script src="{{ asset('js/location-autocomplete.js') }}"></script>
    <script>
        const titleInput = document.querySelector('#title');
        const slugInput = document.querySelector('#slug');
        if (titleInput && slugInput) {
            titleInput.addEventListener('change', function () {
                fetch('/dashboard/Blog/checkSlug?title=' + encodeURIComponent(titleInput.value))
                    .then(r => r.json())
                    .then(data => { slugInput.value = data.slug; })
                    .catch(() => {});
            });
        }
        document.addEventListener('trix-file-accept', e => e.preventDefault());
    </script>
</body>
</html>
