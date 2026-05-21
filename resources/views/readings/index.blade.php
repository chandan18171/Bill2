@extends('layout')

@section('content')

    <!-- Readings Header -->
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-5xl font-display font-black text-premium-900 dark:text-white tracking-tighter leading-none">
                Historical <span class="text-accent underline decoration-[8px] decoration-accent/10 underline-offset-4">Readings</span>
            </h1>
            <p class="text-gray-500 dark:text-gray-400 font-medium mt-4 text-lg">Detailed ledger of all utility intake recorded at your facility.</p>
        </div>
        <a href="{{ route('readings.create') }}" class="group bg-accent text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-blue-600 transition-all duration-300 shadow-xl shadow-blue-500/20 flex items-center space-x-3 transform hover:-translate-y-1">
            <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span>Log Sequence</span>
        </a>
    </div>

    <!-- Feedback Messages -->
    @if(session('success'))
        <div class="max-w-4xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 rounded-3xl p-6 mb-10 flex items-center shadow-sm">
            <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-emerald-500/20">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
            </div>
            <p class="text-emerald-900 dark:text-emerald-400 font-bold tracking-tight">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Readings Table Card -->
    <div class="bg-white dark:bg-white/5 rounded-[2.5rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-50 dark:border-white/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-white/5 border-b border-gray-100 dark:border-white/5">
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Timestamp</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Source</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Raw Value</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Delta</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-white/5">
                    @forelse($readings as $reading)
                    <tr class="group hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors duration-300">
                        <td class="px-8 py-6">
                            <span class="text-premium-900 dark:text-white font-bold">{{ date('M d, Y', strtotime($reading->date)) }}</span>
                        </td>
                        <td class="px-8 py-6">
                            @if($reading->type == 'water')
                                <span class="bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100/50 dark:border-blue-500/20">Water</span>
                            @else
                                <span class="bg-yellow-50 dark:bg-yellow-500/10 text-yellow-600 dark:text-yellow-400 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-yellow-100/50 dark:border-yellow-500/20">Electricity</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 font-display font-bold text-gray-500 dark:text-gray-400">{{ $reading->reading_value }}</td>
                        <td class="px-8 py-6">
                            <span class="text-premium-900 dark:text-white font-black">+{{ $reading->consumption }}</span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end space-x-4">
                                <a href="{{ route('readings.edit', $reading->id) }}" class="p-2 text-gray-400 hover:text-accent transition-colors duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <a href="/readings/delete/{{ $reading->id }}" 
                                   onclick="return confirm('Initiate record purge?')"
                                   class="p-2 text-gray-400 hover:text-rose-500 transition-colors duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="max-w-xs mx-auto">
                                <div class="w-20 h-20 bg-gray-50 dark:bg-white/5 rounded-[2rem] flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-10 h-10 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <p class="text-gray-400 font-bold">No telemetry recorded yet.</p>
                                <p class="text-gray-500 text-xs mt-2">Begin your data journey by logging your first utility reading.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
