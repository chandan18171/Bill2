@extends('layout')

@section('content')

    <!-- Settings Header -->
    <div class="mb-12">
        <h1 class="text-5xl font-display font-black text-premium-900 dark:text-white tracking-tighter leading-none">
            User <span
                class="text-indigo-500 underline decoration-[8px] decoration-indigo-500/10 underline-offset-4">Preferences</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 font-medium mt-4 text-lg">Manage your personal identity and view
            system-wide utility parameters.</p>
    </div>

    @if(session('success'))
        <div
            class="max-w-4xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 rounded-3xl p-6 mb-10 flex items-center shadow-sm">
            <div
                class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-emerald-500/20">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <p class="text-emerald-900 dark:text-emerald-400 font-bold tracking-tight">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Profile Settings Form -->
        <div
            class="lg:col-span-2 bg-white dark:bg-white/5 p-10 rounded-[3rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-white/5">
            <div class="flex items-center mb-10">
                <div class="p-3 bg-indigo-50 dark:bg-indigo-500/10 rounded-2xl text-indigo-600 dark:text-indigo-400 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-display font-bold text-premium-900 dark:text-white tracking-tight">Identity
                        Profile</h2>
                    <p class="text-gray-400 dark:text-gray-500 text-sm font-medium">Your personal details across the network
                    </p>
                </div>
            </div>

            <form action="{{ route('settings.profile.update') }}" method="POST" class="space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label
                            class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-2">Full
                            Name (Alphabets Only)</label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                            class="w-full bg-gray-50 dark:bg-white/[0.03] border-none rounded-2xl p-4 text-premium-900 dark:text-white font-bold focus:ring-2 focus:ring-indigo-500/20 transition-all @error('name') ring-2 ring-rose-500/50 @enderror"
                            placeholder="Enter your name">
                        @error('name')
                            <p class="text-[10px] text-rose-500 font-bold ml-2 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email (Read Only) -->
                    <div class="space-y-2">
                        <label
                            class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-2">Email
                            Address (Primary)</label>
                        <div
                            class="w-full bg-gray-100 dark:bg-white/[0.01] border border-gray-200 dark:border-white/5 rounded-2xl p-4 text-gray-400 dark:text-gray-600 font-bold cursor-not-allowed">
                            {{ Auth::user()->email }}
                        </div>
                    </div>

                    <!-- DOB -->
                    <div class="space-y-2">
                        <label
                            class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-2">Date
                            of Birth</label>
                        <input type="date" name="dob" value="{{ old('dob', Auth::user()->dob) }}"
                            class="w-full bg-gray-50 dark:bg-white/[0.03] border-none rounded-2xl p-4 text-premium-900 dark:text-white font-bold focus:ring-2 focus:ring-indigo-500/20 transition-all @error('dob') ring-2 ring-rose-500/50 @enderror">
                        @error('dob')
                            <p class="text-[10px] text-rose-500 font-bold ml-2 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="space-y-2">
                        <label
                            class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-2">Contact
                            Number (+91 format)</label>
                        <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                            class="w-full bg-gray-50 dark:bg-white/[0.03] border-none rounded-2xl p-4 text-premium-900 dark:text-white font-bold focus:ring-2 focus:ring-indigo-500/20 transition-all @error('phone') ring-2 ring-rose-500/50 @enderror"
                            placeholder="+91XXXXXXXXXX">
                        @error('phone')
                            <p class="text-[10px] text-rose-500 font-bold ml-2 italic">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit"
                        class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase text-xs tracking-widest px-10 py-4 rounded-2xl shadow-xl shadow-indigo-600/20 hover:-translate-y-1 transition-all duration-300">
                        Synchronize Profile
                    </button>
                </div>
            </form>
        </div>

        <!-- Global System Parameters -->
        <div class="space-y-8">
            <!-- Unit Pricing Info -->
            <div class="bg-indigo-900 dark:bg-indigo-600 p-8 rounded-[3rem] text-white shadow-2xl shadow-indigo-900/20">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] mb-4 opacity-60">System Unit Pricing</h3>
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="font-bold">Water Unit</span>
                        <span class="text-2xl font-display font-black">Rs.
                            {{ number_format($settings->price_water, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-bold">Energy Unit</span>
                        <span class="text-2xl font-display font-black">Rs.
                            {{ number_format($settings->price_electricity, 2) }}</span>
                    </div>
                </div>
                <div class="mt-8 pt-6 border-t border-white/10">
                    <p class="text-[10px] text-white/50 italic leading-relaxed">
                        * Unit pricing is globally enforced by system administrators and is non-negotiable at the user
                        level.
                    </p>
                </div>
            </div>

            <!-- Monthly Limits Info -->
            <div class="bg-white dark:bg-white/5 p-8 rounded-[3rem] border border-gray-100 dark:border-white/5 shadow-xl">
                <h3 class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-[0.2em] mb-6">
                    Operational Thresholds</h3>
                <div class="space-y-4">
                    <div
                        class="p-4 bg-blue-50 dark:bg-blue-500/10 rounded-2xl border border-blue-100 dark:border-blue-500/20">
                        <span class="block text-[10px] font-black text-blue-500 uppercase tracking-widest mb-1">Water Safety
                            Limit</span>
                        <span
                            class="text-xl font-display font-black text-premium-900 dark:text-white tracking-tighter">{{ $settings->limit_water }}
                            Units</span>
                    </div>
                    <div
                        class="p-4 bg-yellow-50 dark:bg-yellow-500/10 rounded-2xl border border-yellow-100 dark:border-yellow-500/20">
                        <span class="block text-[10px] font-black text-yellow-600 uppercase tracking-widest mb-1">Energy
                            Safety Limit</span>
                        <span
                            class="text-xl font-display font-black text-premium-900 dark:text-white tracking-tighter">{{ $settings->limit_electricity }}
                            Units</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection