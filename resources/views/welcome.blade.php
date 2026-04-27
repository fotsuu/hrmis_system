<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>HRMIS | DASUTRANSCO</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col font-['Instrument_Sans']">
        <header class="w-full lg:max-w-5xl max-w-[335px] text-sm mb-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                <span class="font-bold text-lg dark:text-white text-[#1b4332]">HRMIS</span>
            </div>
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/admin/dashboard') }}"
                            class="inline-block px-5 py-2 bg-[#2d6a4f] text-white hover:bg-[#1b4332] rounded-md font-medium transition-colors shadow-sm"
                        >
                            Go to Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-2 bg-[#2d6a4f] text-white hover:bg-[#1b4332] rounded-md font-medium transition-colors shadow-sm"
                        >
                            Log in
                        </a>
                    @endauth
                </nav>
            @endif
        </header>

        <div class="flex items-center justify-center w-full lg:grow">
            <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-5xl lg:flex-row overflow-hidden shadow-2xl rounded-2xl bg-white dark:bg-[#161615] border border-gray-100 dark:border-[#3E3E3A]">
                <!-- Left Content Side -->
                <div class="flex-1 p-8 pb-12 lg:p-16 flex flex-col justify-center relative">
                    <div class="absolute top-0 left-0 w-2 h-full bg-[#2d6a4f]"></div>
                    <h1 class="text-4xl lg:text-5xl font-bold text-[#1b4332] dark:text-[#40916c] mb-3 leading-tight">Welcome to <br>HRMIS</h1>
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-6 border-b-2 border-[#2d6a4f]/20 pb-4 inline-block w-fit">Davao del Sur Transport Cooperative</h2>
                    <p class="mb-10 text-gray-600 dark:text-[#A1A09A] text-lg leading-relaxed">
                        The official Human Resource Management Information System for DASUTRANSCO. Securely manage employee records, attendance tracking, and monthly payroll operations all in one unified, modern platform.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        @auth
                            <a href="{{ url('/admin/dashboard') }}" class="inline-flex justify-center items-center px-8 py-3.5 bg-[#2d6a4f] hover:bg-[#1b4332] text-white rounded-lg font-semibold transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-base gap-2">
                                Access Dashboard
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                  <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-8 py-3.5 bg-[#2d6a4f] hover:bg-[#1b4332] text-white rounded-lg font-semibold transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-base gap-2">
                                Login to Account
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                  <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Right Logo Side -->
                <div class="relative w-full lg:w-[480px] shrink-0 overflow-hidden bg-gradient-to-br from-[#1b4332] to-[#081c15] flex flex-col items-center justify-center p-12 min-h-[400px]">
                    <!-- Decorative circles -->
                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white/5 blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 rounded-full bg-[#40916c]/20 blur-2xl"></div>

                    <div class="bg-white p-4 rounded-full shadow-2xl mb-8 transform hover:scale-105 transition-transform duration-500 relative z-10">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Dasutransco Logo" class="w-56 h-56 object-cover rounded-full">
                    </div>
                    <div class="text-center relative z-10">
                        <h3 class="text-white text-2xl font-bold tracking-wider mb-2">DASUTRANSCO</h3>
                        <div class="h-1 w-12 bg-[#52b788] mx-auto rounded-full mb-3"></div>
                        <p class="text-white/80 text-sm tracking-[0.2em] uppercase font-medium">Management System</p>
                    </div>
                </div>
            </main>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
    </body>
</html>
