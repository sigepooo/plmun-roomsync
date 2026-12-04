<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/40 text-emerald-400 text-xs font-medium">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-200 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                placeholder="admin@plmun.edu.ph"
                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('email')
                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-slate-200 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="••••••••"
                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('password')
                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded bg-slate-950 border-slate-700 text-emerald-500 shadow-sm focus:ring-emerald-500">
                <span class="ms-2 text-xs text-slate-400">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-slate-400 hover:text-emerald-400 transition">
                    Forgot your password?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition shadow-lg">
                Sign In to Portal
            </button>
        </div>

        <div class="pt-3 border-t border-slate-800 text-center">
            <a href="{{ route('directory') }}" class="text-xs text-slate-400 hover:text-white transition">
                ← Back to Live Public Room Board
            </a>
        </div>
    </form>
</x-guest-layout>