@extends('layout')

@section('content')

    <!-- Summary Header -->
    <div class="mb-12">
        <h1 class="text-5xl font-display font-black text-premium-900 dark:text-white tracking-tighter leading-none">
            Fiscal <span class="text-emerald-500 underline decoration-[8px] decoration-emerald-500/10 underline-offset-4">Statement</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 font-medium mt-4 text-lg">Consolidated financial and consumption data grouped by monthly operational cycles.</p>
    </div>

    <!-- Summary Table Card -->
    <div class="bg-white dark:bg-white/5 rounded-[2.5rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-50 dark:border-white/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-white/5 border-b border-gray-100 dark:border-white/5">
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Operational Cycle</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Water Intake</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Water Cost</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Energy Load</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Energy Cost</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Aggregate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-white/5">
                    @forelse($summary as $row)
                    <tr class="group hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors duration-300">
                        <td class="px-8 py-6">
                            <span class="text-premium-900 dark:text-white font-black uppercase text-xs tracking-widest">{{ date('F Y', mktime(0, 0, 0, $row->month, 1)) }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-gray-500 dark:text-gray-400 font-bold tracking-tight">{{ number_format($row->water_usage, 2) }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-blue-600 dark:text-blue-400 font-display font-black tracking-tighter text-lg">Rs. {{ number_format($row->water_bill, 2) }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-gray-500 dark:text-gray-400 font-bold tracking-tight">{{ number_format($row->electricity_usage, 2) }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-yellow-600 dark:text-yellow-500 font-display font-black tracking-tighter text-lg">Rs. {{ number_format($row->electricity_bill, 2) }}</span>
                        </td>
                        <td class="px-8 py-6 bg-emerald-50/30 dark:bg-emerald-500/5 group-hover:bg-emerald-50/50 dark:group-hover:bg-emerald-500/10 transition-colors duration-300">
                            <span class="text-emerald-700 dark:text-emerald-400 font-display font-black tracking-tighter text-2xl">Rs. {{ number_format($row->total_bill, 2) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <div class="max-w-xs mx-auto text-gray-300 dark:text-gray-600">
                                <svg class="w-20 h-20 mx-auto mb-6 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="font-bold uppercase tracking-widest text-xs">No Data Repository</p>
                                <p class="text-[10px] mt-2 opacity-50">Log readings to generate the first fiscal statement.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
