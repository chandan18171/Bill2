@extends('layout') <!-- Use the base layout -->

@section('content') <!-- Content section start -->

    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('readings.index') }}" class="text-blue-600 hover:underline">&larr; Back to List</a>
    </div>

    <!-- Form Card -->
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Add New Reading</h2>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-500 text-white p-4 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li> <!-- Show each validation error -->
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Create Form -->
        <form action="{{ route('readings.store') }}" method="POST">
            @csrf <!-- Security token -->

            <div class="mb-4"> <!-- Type Dropdown -->
                <label class="block text-gray-700 font-bold mb-2">Reading Type</label>
                <select name="type" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Select Type</option>
                    <option value="water">Water</option>
                    <option value="electricity">Electricity</option>
                </select>
            </div>

            <div class="mb-4"> <!-- Reading Value Field -->
                <label class="block text-gray-700 font-bold mb-2">Reading Value (New Meter Total)</label>
                <input type="number" step="0.01" name="reading_value" required placeholder="e.g. 1045.20" 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="mb-6"> <!-- Date Picker -->
                <label class="block text-gray-700 font-bold mb-2">Date Recorded</label>
                <input type="date" name="date" required value="{{ date('Y-m-d') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 shadow-lg transition">
                Save Reading
            </button>
        </form>
    </div>

@endsection
