<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Módulo Tecnológico Cochabamba</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-6" style="font-family: 'Inter', sans-serif;">

    <div class="w-full max-w-4xl">

        {{-- Header --}}
        <div class="text-center mb-14">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-amber-500 shadow-lg shadow-amber-500/30 mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white tracking-tight">Módulo Tecnológico Cochabamba</h1>
            <p class="mt-3 text-slate-400 text-lg">Sistema de gestión académica</p>
        </div>

        {{-- Panel buttons --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Administrativos --}}
            <a href="/sistema" class="group relative flex flex-col items-center gap-4 rounded-2xl bg-slate-800/60 border border-slate-700/50 p-8 text-center transition-all duration-200 hover:bg-amber-500/10 hover:border-amber-500/50 hover:shadow-xl hover:shadow-amber-500/10 hover:-translate-y-1">
                <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-amber-500/20 text-amber-400 group-hover:bg-amber-500/30 transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-white">Administrativos</h2>
                    <p class="mt-1 text-sm text-slate-400">Panel de gestión y control</p>
                </div>
                <span class="absolute bottom-5 right-5 text-amber-500/40 group-hover:text-amber-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            </a>

            {{-- Docentes --}}
            <a href="/profesor" class="group relative flex flex-col items-center gap-4 rounded-2xl bg-slate-800/60 border border-slate-700/50 p-8 text-center transition-all duration-200 hover:bg-green-500/10 hover:border-green-500/50 hover:shadow-xl hover:shadow-green-500/10 hover:-translate-y-1">
                <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-green-500/20 text-green-400 group-hover:bg-green-500/30 transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-white">Docentes</h2>
                    <p class="mt-1 text-sm text-slate-400">Calificaciones y grupos</p>
                </div>
                <span class="absolute bottom-5 right-5 text-green-500/40 group-hover:text-green-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            </a>

            {{-- Estudiantes --}}
            <a href="/estudiante" class="group relative flex flex-col items-center gap-4 rounded-2xl bg-slate-800/60 border border-slate-700/50 p-8 text-center transition-all duration-200 hover:bg-blue-500/10 hover:border-blue-500/50 hover:shadow-xl hover:shadow-blue-500/10 hover:-translate-y-1">
                <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-blue-500/20 text-blue-400 group-hover:bg-blue-500/30 transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-white">Estudiantes</h2>
                    <p class="mt-1 text-sm text-slate-400">Inscripciones y calificaciones</p>
                </div>
                <span class="absolute bottom-5 right-5 text-blue-500/40 group-hover:text-blue-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            </a>

        </div>

        <p class="text-center text-slate-600 text-sm mt-12">&copy; {{ date('Y') }} Módulo Tecnológico Cochabamba</p>
    </div>

</body>
</html>
