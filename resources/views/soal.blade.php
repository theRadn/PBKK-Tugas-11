<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal {{ $no }} · Livewire PBKK</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
    <header class="bg-white border-b border-slate-200">
        <nav class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-2 text-sm font-semibold">
            <a href="{{ route('chat') }}" class="mr-4 text-slate-500 hover:text-slate-800">← Chat Hub</a>
            @foreach ($soal as $i => $s)
                <a href="{{ route('soal', $i) }}"
                    class="px-3 py-1.5 rounded-lg {{ $i == $no ? 'bg-blue-600 text-white' : 'bg-slate-100 hover:bg-slate-200' }}">Soal {{ $i }}</a>
            @endforeach
            <span class="ml-auto text-xs text-slate-500">
                @auth {{ auth()->user()->name }} @else <a href="{{ route('login.form') }}" class="underline">Login</a> @endauth
            </span>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold">Soal {{ $no }}: {{ $soal[$no]['judul'] }}</h1>
        <p class="text-slate-500 mb-6">{{ $soal[$no]['ket'] }}</p>
        @livewire($soal[$no]['komponen'])
    </main>
    @livewireScripts
</body>
</html>
