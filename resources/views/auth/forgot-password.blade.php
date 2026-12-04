<x-guest-layout>
    <div class="mb-4 text-xs text-slate-400 leading-relaxed">
        Forgot your password? Enter your institutional email address and we will send you a password reset link.
    </div>

    @if (session('status'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/40 text-emerald-400 text-xs font-medium">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-200 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('email')
                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('login') }}" class="text-xs text-slate-400 hover:text-white transition">← Back to Login</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition">
                Email Reset Link
            </button>
        </div>
    </form>
</x-guest-layout>