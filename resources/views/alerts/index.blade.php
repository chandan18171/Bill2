@extends('layout')

@section('content')

    <!-- Alerts Header -->
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-5xl font-display font-black text-premium-900 dark:text-white tracking-tighter leading-none">
                Anomaly <span class="text-rose-500 underline decoration-[8px] decoration-rose-500/10 underline-offset-4">Alerts</span>
            </h1>
            <p class="text-gray-500 dark:text-gray-400 font-medium mt-4 text-lg">System-generated notifications regarding threshold breaches and utility anomalies.</p>
        </div>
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

    <!-- Alerts Collection -->
    <div class="bg-white dark:bg-white/5 rounded-[2.5rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-50 dark:border-white/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-white/5 border-b border-gray-100 dark:border-white/5">
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Timestamp</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Classification</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Intelligence</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">Status</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-white/5">
                    @forelse($alerts as $alert)
                    <tr class="group {{ !$alert->is_read ? 'bg-rose-50/30 dark:bg-rose-500/[0.03]' : '' }} hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors duration-300">
                        <td class="px-8 py-6">
                            <span class="text-gray-500 dark:text-gray-400 font-mono text-xs">{{ $alert->created_at->format('Y-m-d') }}</span>
                        </td>
                        <td class="px-8 py-6">
                            @if($alert->type == 'water')
                                <span class="text-blue-500 font-black text-[10px] tracking-widest uppercase">Hydraulic Buffer</span>
                            @else
                                <span class="text-yellow-500 font-black text-[10px] tracking-widest uppercase">Energy Surge</span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-premium-900 dark:text-white font-bold leading-snug">{{ $alert->message }}</p>
                        </td>
                        <td class="px-8 py-6 text-center">
                            @if($alert->is_read)
                                <span class="bg-gray-100 dark:bg-white/10 text-gray-400 dark:text-gray-500 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-gray-200 dark:border-white/5">Read</span>
                            @else
                                <span class="bg-rose-500 text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg shadow-rose-500/20">Critical</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right">
                            @if(!$alert->is_read)
                                <a href="{{ route('alerts.mark-read', $alert->id) }}" class="bg-premium-900 dark:bg-white/10 text-white dark:text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-black dark:hover:bg-white/20 transition-all duration-300 border border-transparent dark:border-white/10">
                                    Acknowledge
                                </a>
                            @else
                                <span class="text-gray-300 dark:text-gray-600 italic text-[10px] font-bold uppercase tracking-widest leading-none">Archived</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="max-w-xs mx-auto text-gray-300 dark:text-gray-600">
                                <svg class="w-20 h-20 mx-auto mb-6 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <p class="font-bold uppercase tracking-widest text-xs">Zero Infrindgments</p>
                                <p class="text-[10px] mt-2 opacity-50">Operational environment is currently within safety parameters.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
