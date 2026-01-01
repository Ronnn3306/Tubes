<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Si Kamba')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .text-telkom { color: #8a1b28; }
        .bg-telkom { background-color: #8a1b28; }
        .hover-telkom:hover { background-color: #701420; }
        .item-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    </style>
</head>

<body class="bg-gray-50 font-sans antialiased">
<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- MAIN CONTENT --}}
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        @yield('content')
    </main>

</div>
</body>
</html>

<script>
function openModal() {
    document.getElementById('modal').classList.remove('hidden')
    document.getElementById('modal').classList.add('flex')
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden')
    document.getElementById('modal').classList.remove('flex')
}
</script>

