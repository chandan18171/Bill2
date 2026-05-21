@extends('admin.layout') <!-- Use admin layout -->

@section('content') <!-- Content section start -->

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Global Readings History</h1>
        <p class="text-gray-600">Audit all consumption data entered by users</p>
    </div>

    <!-- Readings Table card -->
    <div class="bg-white rounded-xl shadow-lg border overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">User</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Utility Type</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-right">Reading Value</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-right">Consumption</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-right">Date Recorded</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 italic">
                @foreach($readings as $reading) <!-- Loop through all global readings -->
                <tr class="hover:bg-gray-50 transition not-italic">
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $reading->user->name }}</td>
                    <td class="px-6 py-4">
                        @if($reading->type == 'water') <!-- Badge for Water -->
                            <span class="px-3 py-1 text-xs font-bold bg-blue-100 text-blue-700 rounded-full uppercase">Water</span>
                        @else <!-- Badge for Electricity -->
                            <span class="px-3 py-1 text-xs font-bold bg-yellow-100 text-yellow-700 rounded-full uppercase">Electricity</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right font-mono text-gray-600">{{ number_format($reading->reading_value, 2) }}</td>
                    <td class="px-6 py-4 text-right font-bold text-gray-800">{{ number_format($reading->consumption, 2) }} units</td>
                    <td class="px-6 py-4 text-right text-gray-500 text-sm">{{ $reading->date }}</td>
                </tr>
                @endforeach

                @if($readings->isEmpty()) <!-- Empty State -->
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic font-normal">No readings have been recorded in the system yet.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

@endsection
