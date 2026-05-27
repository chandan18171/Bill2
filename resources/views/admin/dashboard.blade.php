@extends('admin.layout')

@section('content')

    <!-- Dashboard Header -->
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-5xl font-display font-black text-premium-900 dark:text-white tracking-tight leading-tight">System <span class="text-accent underline decoration-8 decoration-accent/20 underline-offset-4">Pulse</span></h1>
            <p class="text-gray-500 dark:text-gray-400 font-medium mt-3 text-lg">Real-time intelligence and utility consumption metrics across the network.</p>
        </div>
        <div class="flex items-center space-x-2 bg-white dark:bg-white/5 p-2 rounded-2xl shadow-sm border border-gray-100 dark:border-white/5">
            <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-pulse ml-2"></span>
            <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest pr-2">Live Monitoring Active</span>
        </div>
    </div>

    <!-- Stat Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <!-- Users Card -->
        <div class="group bg-white dark:bg-white/5 p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-white/5 hover:border-accent/30 transition-all duration-500 hover:-translate-y-2">
            <div class="flex justify-between items-start mb-6">
                <div class="p-4 bg-indigo-50 dark:bg-accent/10 rounded-2xl text-indigo-600 dark:text-accent group-hover:bg-accent group-hover:text-white transition-colors duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
            </div>
            <h3 class="text-gray-400 dark:text-gray-500 font-bold uppercase text-[10px] tracking-[0.2em] mb-1">Registered Users</h3>
            <p class="text-5xl font-display font-black text-premium-900 dark:text-white tracking-tighter">{{ $totalUsers }}</p>
        </div>

        <!-- Readings Card -->
        <div class="group bg-white dark:bg-white/5 p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-white/5 hover:border-emerald-500/30 transition-all duration-500 hover:-translate-y-2">
            <div class="flex justify-between items-start mb-6">
                <div class="p-4 bg-emerald-50 dark:bg-emerald-500/10 rounded-2xl text-emerald-600 dark:text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                </div>
            </div>
            <h3 class="text-gray-400 dark:text-gray-500 font-bold uppercase text-[10px] tracking-[0.2em] mb-1">Consumption Data</h3>
            <p class="text-5xl font-display font-black text-premium-900 dark:text-white tracking-tighter">{{ $totalReadings }}</p>
        </div>

        <!-- Alerts Card -->
        <div class="group bg-white dark:bg-white/5 p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-white/5 hover:border-rose-500/30 transition-all duration-500 hover:-translate-y-2">
            <div class="flex justify-between items-start mb-6">
                <div class="p-4 bg-rose-50 dark:bg-rose-500/10 rounded-2xl text-rose-600 dark:text-rose-400 group-hover:bg-rose-500 group-hover:text-white transition-colors duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </div>
            </div>
            <h3 class="text-gray-400 dark:text-gray-500 font-bold uppercase text-[10px] tracking-[0.2em] mb-1">Active Anomalies</h3>
            <p class="text-5xl font-display font-black text-rose-600 dark:text-rose-500 tracking-tighter">{{ $unreadAlerts }}</p>
        </div>
    </div>

    <!-- Charts Container -->
    <div class="bg-white dark:bg-white/5 p-10 rounded-[3rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-white/5">
        <!-- Canvas element for Chart.js line chart with fixed height -->
        <canvas id="usageChart" height="100"></canvas>
    </div>

    <!-- Chart Logic -->
    <script>
        // Convert PHP array containing months to JavaScript array using Laravel's json directive
        var months = @json($months);
        // Convert PHP array containing water consumption data to JavaScript array using Laravel's json directive
        var waterData = @json($waterData);
        // Convert PHP array containing electricity consumption data to JavaScript array using Laravel's json directive
        var electricityData = @json($electricityData);

        // Get the drawing context for the usageChart canvas element
        var ctx = document.getElementById('usageChart').getContext('2d');

        // Instantiate a new Chart.js instance for the line chart
        var chart = new Chart(ctx, {
            // Specify the chart type as 'line'
            type: 'line',
            // Set the datasets and labels for the chart
            data: {
                // Set the X-axis labels to the months array
                labels: months,
                // Define the datasets for water and electricity
                datasets: [
                    {
                        // Label for the water consumption dataset
                        label: 'Water (units)',
                        // Pass the water data array
                        data: waterData,
                        // Set the border color of the water line to blue
                        borderColor: '#3B82F6',
                        // Set the background fill color of the area under the water line
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        // Set line tension for a smooth curved line
                        tension: 0.4,
                        // Enable background area filling under the line
                        fill: true
                    },
                    {
                        // Label for the electricity consumption dataset
                        label: 'Electricity (units)',
                        // Pass the electricity data array
                        data: electricityData,
                        // Set the border color of the electricity line to amber/yellow
                        borderColor: '#F59E0B',
                        // Set the background fill color of the area under the electricity line
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        // Set line tension for a smooth curved line
                        tension: 0.4,
                        // Enable background area filling under the line
                        fill: true
                    }
                ]
            },
            // Options configuration block for Chart.js
            options: {
                // Make the chart adjust size automatically to fit containers
                responsive: true,
                // Plugins configuration for additional features
                plugins: {
                    // Legend configuration
                    legend: {
                        // Place legend labels at the top of the chart
                        position: 'top'
                    },
                    // Title configuration
                    title: {
                        // Display the chart title
                        display: true,
                        // Set the text of the chart title
                        text: 'Last 6 Months Usage (All Users)'
                    }
                },
                // Scales configuration for axes styling
                scales: {
                    // Y-axis configuration
                    y: {
                        // Start the Y-axis scale at zero
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

@endsection
