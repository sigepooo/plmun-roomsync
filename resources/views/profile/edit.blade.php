<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-white leading-tight">
                Account & Profile Settings
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">Manage your custodian/admin account details and security credentials</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Profile Information -->
            <div class="p-6 sm:p-8 bg-slate-900 border border-slate-800 shadow-xl rounded-2xl">
                <div class="max-w-xl">
                    <header>
                        <h3 class="text-lg font-bold text-white">Profile Information</h3>
                        <p class="mt-1 text-xs text-slate-400">Update your account's display name and institutional email address.</p>
                    </header>

                    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                        @csrf
                        @method('patch')

                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-200 mb-1">Full Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus
                                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('name') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-200 mb-1">Email Address</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('email') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-200 mb-1">Assigned System Role</label>
                            <input type="text" value="{{ strtoupper($user->role) }}" disabled
                                class="w-full rounded-lg bg-slate-950/60 border-slate-800 text-emerald-400 font-mono text-xs font-bold cursor-not-allowed">
                        </div>

                        <div class="flex items-center gap-4 pt-2">
                            <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition shadow">
                                Save Changes
                            </button>

                            @if (session('status') === 'profile-updated')
                                <p class="text-xs text-emerald-400 font-medium">Saved successfully.</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Update Password -->
            <div class="p-6 sm:p-8 bg-slate-900 border border-slate-800 shadow-xl rounded-2xl">
                <div class="max-w-xl">
                    <header>
                        <h3 class="text-lg font-bold text-white">Update Password</h3>
                        <p class="mt-1 text-xs text-slate-400">Ensure your account uses a strong, secure password.</p>
                    </header>

                    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
                        @csrf
                        @method('put')

                        <div>
                            <label for="update_password_current_password" class="block text-sm font-medium text-slate-200 mb-1">Current Password</label>
                            <input id="update_password_current_password" name="current_password" type="password"
                                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('current_password', 'updatePassword') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="update_password_password" class="block text-sm font-medium text-slate-200 mb-1">New Password</label>
                            <input id="update_password_password" name="password" type="password"
                                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('password', 'updatePassword') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="update_password_password_confirmation" class="block text-sm font-medium text-slate-200 mb-1">Confirm New Password</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('password_confirmation', 'updatePassword') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center gap-4 pt-2">
                            <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition shadow">
                                Update Password
                            </button>

                            @if (session('status') === 'password-updated')
                                <p class="text-xs text-emerald-400 font-medium">Password updated.</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>