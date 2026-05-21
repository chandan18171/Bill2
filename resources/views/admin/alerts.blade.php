@extends('admin.layout') <!-- Use admin layout -->

@section('content') <!-- Content section start -->

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">System Alerts Log</h1>
        <p class="text-gray-600">Review all threshold violation notifications across all users</p>
    </div>

    <!-- Alerts Table card -->
    <div class="bg-white rounded-xl shadow-lg border overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">User</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Message</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 italic">
                @foreach($alerts as $alert) <!-- Loop through all system alerts -->
                <tr class="hover:bg-gray-50 transition {{ !$alert->is_read ? 'bg-red-50 not-italic' : 'not-italic' }}">
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $alert->user->name }}</td>
                    <td class="px-6 py-4">
                        @if($alert->type == 'water') <!-- Badge for Water alert -->
                            <span class="px-2 py-1 text-[10px] font-black bg-blue-100 text-blue-700 rounded uppercase">Water</span>
                        @else <!-- Badge for Electricity alert -->
                            <span class="px-2 py-1 text-[10px] font-black bg-yellow-100 text-yellow-700 rounded uppercase">Electricity</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-700 text-sm font-medium">{{ $alert->message }}</td>
                    <td class="px-6 py-4 text-xs font-bold uppercase">
                        @if(!$alert->is_read) <!-- Check alert read status -->
                            <span class="text-red-600">● Unread</span>
                        @else
                            <span class="text-green-600">✓ Read</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-xs whitespace-nowrap">
                        {{ $alert->created_at->diffForHumans() }} <!-- Time ago format -->
                    </td>
                </tr>
                @endforeach

                @if($alerts->isEmpty()) <!-- Case for no alerts -->
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic font-normal">No alerts have been generated yet.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

@endsection
