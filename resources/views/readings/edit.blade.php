@extends('layout') <!-- Use the base layout -->

@section('content') <!-- Content section start -->

    <!-- Back Link -->
    <div class="mb-6">
        <a href="{{ route('readings.index') }}" class="text-blue-600 hover:underline">&larr; Cancel and Back</a>
    </div>

    <!-- Edit Form Card -->
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Reading</h2>

        <!-- Show all validation errors at the top of the form -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li> <!-- Display each error clearly -->
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Edit form — POST to /readings/update/{id} -->
        <form action="{{ route('readings.update', $reading->id) }}" method="POST">
            @csrf <!-- Security token -->

            <!-- Type Dropdown — pre-selected based on the stored reading type -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Reading Type</label>
                <select name="type" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    <!-- Use old() helper with fallback to $reading->type for pre-filling -->
                    <option value="water"       {{ old('type', $reading->type) == 'water'       ? 'selected' : '' }}>Water</option>
                    <option value="electricity" {{ old('type', $reading->type) == 'electricity' ? 'selected' : '' }}>Electricity</option>
                </select>
            </div>

            <!-- Reading Value — pre-filled with old() helper or the stored value -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Reading Value (New Meter Total)</label>
                <input type="number" step="0.01" name="reading_value"
                    value="{{ old('reading_value', $reading->reading_value) }}"
                    required
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <!-- Date — pre-filled with the stored date -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Date Recorded</label>
                <input type="date" name="date"
                    value="{{ old('date', $reading->date) }}"
                    required
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 shadow-lg transition">
                Update Reading
            </button>
        </form>
    </div>

@endsection
