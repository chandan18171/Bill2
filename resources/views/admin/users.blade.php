@extends('admin.layout') <!-- Use admin layout -->

@section('content') <!-- Content section start -->

    <!-- Page Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">User Management</h1>
            <p class="text-gray-600">Activate or deactivate user accounts</p>
        </div>
    </div>

    <!-- Feedback Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Users Table card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Joined Date</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $user) <!-- Loop through each user -->
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        @if($user->is_active) <!-- Check user status -->
                            <span class="px-3 py-1 text-xs font-bold bg-green-100 text-green-700 rounded-full uppercase">Active</span>
                        @else
                            <span class="px-3 py-1 text-xs font-bold bg-red-100 text-red-700 rounded-full uppercase">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-sm">
                        {{ $user->created_at->format('M d, Y') }} <!-- Format the date -->
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($user->is_active)
                            <!-- Deactivate Link -->
                            <a href="{{ url('/admin/users/deactivate/'.$user->id) }}" 
                               onclick="return confirm('Are you sure you want to deactivate this user?')"
                               class="text-red-600 hover:text-red-800 font-bold underline decoration-2 underline-offset-4 transition">
                               Deactivate
                            </a>
                        @else
                            <!-- Activate Link -->
                            <a href="{{ url('/admin/users/activate/'.$user->id) }}" 
                               class="text-green-600 hover:text-green-800 font-bold underline decoration-2 underline-offset-4 transition">
                               Activate
                            </a>
                        @endif
                    </td>
                </tr>
                @endforeach
                
                @if($users->isEmpty()) <!-- Case for no users -->
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">No users found in the system.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

@endsection
