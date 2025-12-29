<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'POS')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-900 text-white">
        <div class="p-4 text-lg font-bold border-b border-slate-700">
            DATIC POS
        </div>

        <nav class="p-4 space-y-2">
            <a href="#" class="block p-2 rounded hover:bg-slate-700">Dashboard</a>
            <a href="#" class="block p-2 rounded hover:bg-slate-700">Ventas</a>
            <a href="#" class="block p-2 rounded hover:bg-slate-700">Productos</a>
            <a href="#" class="block p-2 rounded hover:bg-slate-700">Clientes</a>
            <a href="#" class="block p-2 rounded hover:bg-slate-700">Caja</a>
        </nav>
    </aside>

    {{-- Main --}}
    <main class="flex-1">
        <header class="bg-white shadow p-4 flex justify-between">
            <div>
                @yield('header', 'Dashboard')
            </div>

            <div class="text-sm">
                {{ auth()->user()->name }}
            </div>
        </header>

        <section class="p-6">
            @yield('content')
        </section>
    </main>

</div>

</body>
</html>

