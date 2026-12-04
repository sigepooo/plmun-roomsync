<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Access Restricted — PLMun RoomSync</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center shadow-2xl space-y-4">
        <div class="w-12 h-12 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 font-bold text-lg flex items-center justify-center mx-auto">
            403
        </div>
        <h1 class="text-xl font-bold text-white">Administrator Access Required</h1>
        <p class="text-sm text-slate-400">
            {{ $exception->getMessage() ?: 'Your current account role does not have permission to access this module.' }}
        </p>
        <div class="pt-2">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition">
                ← Return to Dashboard
            </a>
        </div>
    </div>
</body>
</html>