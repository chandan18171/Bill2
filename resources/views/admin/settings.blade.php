@extends('admin.layout')

@section('content')

    <!-- Settings Header -->
    <div class="mb-12">
        <h1 class="text-5xl font-display font-black text-premium-900 tracking-tight leading-tight">System <span class="text-accent underline decoration-8 decoration-accent/20 underline-offset-4">Control</span></h1>
        <p class="text-gray-500 font-medium mt-3 text-lg">Define global pricing matrices and consumption safety thresholds.</p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="max-w-4xl bg-emerald-50 border border-emerald-100 rounded-3xl p-6 mb-10 flex items-center shadow-sm">
            <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
            </div>
            <div>
                <p class="text-emerald-900 font-bold tracking-tight">Configuration Updated</p>
                <p class="text-emerald-700 text-sm font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="max-w-4xl">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Section: Unit Pricing -->
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="px-10 py-8 bg-premium-900 flex items-center justify-between">
                    <div>
                        <h3 class="text-white font-display font-bold text-xl tracking-tight">Financial Parameters</h3>
                        <p class="text-gray-400 text-xs uppercase tracking-[0.2em] font-black mt-1">Utility Price Points</p>
                    </div>
                    <div class="p-3 bg-white/5 rounded-xl text-accent">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </div>
                
                <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-2">
                        <label class="text-gray-500 font-black text-[10px] uppercase tracking-widest ml-1">Water Unit Price (Rs.)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Rs.</span>
                            <input type="number" step="0.01" name="price_water" 
                                   value="{{ old('price_water', $settings->price_water) }}" 
                                   class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-accent outline-none transition-all duration-300 font-bold text-premium-900 @error('price_water') border-rose-500 bg-rose-50 @enderror">
                        </div>
                        @error('price_water') <p class="text-rose-600 text-[10px] font-black uppercase mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-gray-500 font-black text-[10px] uppercase tracking-widest ml-1">Electricity Unit Price (Rs.)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Rs.</span>
                            <input type="number" step="0.01" name="price_electricity" 
                                   value="{{ old('price_electricity', $settings->price_electricity) }}" 
                                   class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-accent outline-none transition-all duration-300 font-bold text-premium-900 @error('price_electricity') border-rose-500 bg-rose-50 @enderror">
                        </div>
                        @error('price_electricity') <p class="text-rose-600 text-[10px] font-black uppercase mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Section: Thresholds -->
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="px-10 py-8 bg-premium-900 flex items-center justify-between">
                    <div>
                        <h3 class="text-white font-display font-bold text-xl tracking-tight">Consumption Safety</h3>
                        <p class="text-gray-400 text-xs uppercase tracking-[0.2em] font-black mt-1">Alerting Thresholds</p>
                    </div>
                    <div class="p-3 bg-white/5 rounded-xl text-rose-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                </div>
                
                <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-2">
                        <label class="text-gray-500 font-black text-[10px] uppercase tracking-widest ml-1">Water Monthly Limit</label>
                        <input type="number" step="0.1" name="limit_water" 
                               value="{{ old('limit_water', $settings->limit_water) }}" 
                               class="w-full px-4 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-accent outline-none transition-all duration-300 font-bold text-premium-900 @error('limit_water') border-rose-500 bg-rose-50 @enderror">
                        @error('limit_water') <p class="text-rose-600 text-[10px] font-black uppercase mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-gray-500 font-black text-[10px] uppercase tracking-widest ml-1">Electricity Monthly Limit</label>
                        <input type="number" step="0.1" name="limit_electricity" 
                               value="{{ old('limit_electricity', $settings->limit_electricity) }}" 
                               class="w-full px-4 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-accent outline-none transition-all duration-300 font-bold text-premium-900 @error('limit_electricity') border-rose-500 bg-rose-50 @enderror">
                        @error('limit_electricity') <p class="text-rose-600 text-[10px] font-black uppercase mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Action -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 pt-4">
                <div class="text-gray-400 text-xs font-medium italic flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Adjustments here propagate instantly to all active billing cycles.
                </div>
                <button type="submit" class="w-full md:w-auto bg-accent text-white px-12 py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-indigo-700 transition-all duration-300 shadow-xl shadow-indigo-500/20 transform hover:-translate-y-1 active:translate-y-0">
                    Commit Changes
                </button>
            </div>
        </form>
    </div>

@endsection
