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
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Line Chart -->
        <div class="lg:col-span-2 bg-white dark:bg-white/5 p-10 rounded-[3rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-white/5">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h2 class="text-2xl font-display font-bold text-premium-900 dark:text-white tracking-tight">Consumption Trends</h2>
                    <p class="text-gray-400 dark:text-gray-500 text-sm font-medium">Aggregate data over the last 6 thermal cycles</p>
                </div>
                <div class="flex space-x-2">
                    <span class="inline-flex items-center bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest border border-blue-100 dark:border-blue-500/20">Water</span>
                    <span class="inline-flex items-center bg-yellow-50 dark:bg-yellow-500/10 text-yellow-700 dark:text-yellow-400 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest border border-yellow-100 dark:border-yellow-500/20">Electricity</span>
                </div>
            </div>
            <div class="w-full h-[400px]">
                <canvas id="consumptionChart"></canvas>
            </div>
        </div>

        <!-- New Pie Chart for Thresholds -->
        <div class="bg-white dark:bg-white/5 p-10 rounded-[3rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-white/5 flex flex-col items-center">
            <div class="w-full text-center mb-10">
                <h2 class="text-2xl font-display font-bold text-premium-900 dark:text-white tracking-tight">Threshold Allocation</h2>
                <p class="text-gray-400 dark:text-gray-500 text-sm font-medium">Monthly safety limit distribution</p>
            </div>
            <div class="relative w-full aspect-square max-w-[280px]">
                <canvas id="thresholdPieChart"></canvas>
            </div>
            <div class="mt-10 grid grid-cols-2 gap-4 w-full">
                <div class="text-center p-4 bg-blue-50/50 dark:bg-blue-500/10 rounded-2xl border border-blue-100/50 dark:border-blue-500/20">
                    <span class="block text-[10px] font-black text-blue-500 dark:text-blue-400 uppercase tracking-widest mb-1 italic">Water Limit</span>
                    <span class="text-xl font-display font-black text-premium-900 dark:text-white tracking-tighter">{{ $settings->limit_water ?? 0 }} u</span>
                </div>
                <div class="text-center p-4 bg-yellow-50/50 dark:bg-yellow-500/10 rounded-2xl border border-yellow-100/50 dark:border-yellow-500/20">
                    <span class="block text-[10px] font-black text-yellow-600 dark:text-yellow-500 uppercase tracking-widest mb-1 italic">Elect. Limit</span>
                    <span class="text-xl font-display font-black text-premium-900 dark:text-white tracking-tighter">{{ $settings->limit_electricity ?? 0 }} u</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Logic -->
    <script>
        // Set Global Defaults
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#94a3b8';

        // Consumption Trend (Line Chart)
        const trendCtx = document.getElementById('consumptionChart').getContext('2d');
        const labels = @json(collect($waterData)->pluck('month')->reverse());
        const waterValues = @json(collect($waterData)->pluck('total')->reverse());
        const electricityValues = @json(collect($electricityData)->pluck('total')->reverse());

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Water',
                        data: waterValues,
                        borderColor: '#6366f1',
                        backgroundColor: (context) => {
                            const chart = context.chart;
                            const {ctx, chartArea} = chart;
                            if (!chartArea) return null;
                            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                            gradient.addColorStop(0, 'rgba(99, 102, 241, 0.2)');
                            gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');
                            return gradient;
                        },
                        fill: true,
                        tension: 0.4,
                        borderWidth: 4,
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderWidth: 2,
                    },
                    {
                        label: 'Electricity',
                        data: electricityValues,
                        borderColor: '#f59e0b',
                        backgroundColor: (context) => {
                            const chart = context.chart;
                            const {ctx, chartArea} = chart;
                            if (!chartArea) return null;
                            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                            gradient.addColorStop(0, 'rgba(245, 158, 11, 0.2)');
                            gradient.addColorStop(1, 'rgba(245, 158, 11, 0.0)');
                            return gradient;
                        },
                        fill: true,
                        tension: 0.4,
                        borderWidth: 4,
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderWidth: 2,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(226, 232, 240, 0.5)', drawBorder: false },
                        ticks: { padding: 10 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { padding: 10 }
                    }
                }
            }
        });

        // Threshold Allocation (Pie Chart)
        const pieCtx = document.getElementById('thresholdPieChart').getContext('2d');
        const limitWater = {{ $settings->limit_water ?? 1 }};
        const limitElect = {{ $settings->limit_electricity ?? 1 }};

        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Water Limit', 'Electricity Limit'],
                datasets: [{
                    data: [limitWater, limitElect],
                    backgroundColor: ['#6366f1', '#f59e0b'],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '75%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>

@endsection
