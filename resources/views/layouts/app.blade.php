<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased" x-data="{ sidebarOpen: false }">

    <!-- TOPBAR -->
    <header class="fixed top-0 left-0 right-0 h-16 bg-white shadow z-50">
        <livewire:layout.navigation :toggle-sidebar="true" />
    </header>

    <!-- SIDEBAR (UNDER TOPBAR) -->
    <aside
        class="fixed left-0 top-16 w-64 h-[calc(100vh-4rem)] bg-none shadow-md
               transform -translate-x-full md:translate-x-0
               transition-transform duration-300 ease-in-out z-40"
        :class="{ '-translate-x-full': !sidebarOpen }"
    >
        <livewire:layout.sidebar />
    </aside>

    <!-- MOBILE OVERLAY -->
    <div
        class="fixed inset-0 bg-black bg-opacity-25 z-30 md:hidden"
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        x-cloak
    ></div>

    <!-- MAIN CONTENT -->
    <div class="pt-16 md:ml-64 min-h-screen flex flex-col">
        
        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-100">
            {{ $slot }}
        </main>
    </div>

   @livewireStyles
@livewireScripts
@stack('scripts')

</body>
</html>
