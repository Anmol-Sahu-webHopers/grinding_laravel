<!DOCTYPE html>
<html lang="en">

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Curd</title>
</head>

<body class="bg-slate-100 text-slate-900 min-h-screen p-6">
    <div class="max-w-3xl mx-auto">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>
</body>

</html>