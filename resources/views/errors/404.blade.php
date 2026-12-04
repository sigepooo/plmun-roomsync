<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Page Not Found — PLMun RoomSync</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center shadow-2xl space-y-4">
        <div class="w-12 h-12 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 font-bold text-lg flex items-center justify-center mx-auto">
            404
        </div>
        <h1 class="text-xl font-bold text-white">Campus Page Not Found</h1>
        <p class="text-sm text-slate-400">
            The room record or page you are looking for does not exist or may have been removed.
        </p>
        <div class="pt-2">
            <a href="{{ route('directory') }}" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition">
                ← Back to Live Public Board
            </a>
        </div>
    </div>
</body>
</html>