@extends('layout') <!-- Extend the base layout -->

@section('content') <!-- Define the content section -->

    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Welcome, {{ Auth::user()->name }}!</h1> <!-- Personalized welcome message -->
        <p class="text-gray-600">Here is your utility consumption overview.</p> <!-- Subtitle -->
    </div>

    <!-- Alert Banner (Show only if there are unread alerts) -->
    @if($unreadAlerts->count() > 0)
        <div class="bg-red-500 text-white p-4 rounded-lg shadow-md mb-8 flex justify-between items-center animate-pulse"> <!-- Red pulsing banner -->
            <div>
                <span class="font-bold">Alert!</span> You have {{ $unreadAlerts->count() }} unread consumption alerts.
            </div>
            <a href="{{ route('alerts.index') }}" class="bg-white text-red-600 px-4 py-1 rounded-full font-bold hover:bg-gray-100 transition">View Alerts</a> <!-- Link to alerts page -->
        </div>
    @endif
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Current Cycle</p>
                <p class="text-sm font-bold dark:text-white">{{ date('F Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Monthly Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <!-- Water Consumption Card -->
        <div class="group relative bg-white dark:bg-white/5 p-10 rounded-[3rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-50 dark:border-white/5 overflow-hidden transition-all duration-500 hover:-translate-y-2">
            <div class="absolute top-0 right-0 p-8 text-blue-500/10 group-hover:text-blue-500/20 transition-colors duration-500">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21c-4.418 0-8-3.582-8-8 0-4.418 8-13 8-13s8 8.582 8 13c0 4.418-3.582 8-8 8z"/></svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-gray-400 font-bold uppercase text-[10px] tracking-[0.2em] mb-2 font-display">Hydration Analytics</h3>
                <p class="text-6xl font-display font-black text-premium-900 dark:text-white tracking-tighter mb-4">{{ $waterMonthly }} <span class="text-xl text-gray-400">Units</span></p>
                <div class="w-24 h-1.5 bg-blue-100 dark:bg-blue-900/30 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-500" style="width: {{ min(100, ($waterMonthly / ($settings->limit_water ?? 1)) * 100) }}%"></div>
                </div>
            </div>
        </div>

        <!-- Electricity Consumption Card -->
        <div class="group relative bg-white dark:bg-white/5 p-10 rounded-[3rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-50 dark:border-white/5 overflow-hidden transition-all duration-500 hover:-translate-y-2">
            <div class="absolute top-0 right-0 p-8 text-yellow-500/10 group-hover:text-yellow-500/20 transition-colors duration-500">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-gray-400 font-bold uppercase text-[10px] tracking-[0.2em] mb-2 font-display">Thermal Power</h3>
                <p class="text-6xl font-display font-black text-premium-900 dark:text-white tracking-tighter mb-4">{{ $electricityMonthly }} <span class="text-xl text-gray-400">Units</span></p>
                <div class="w-24 h-1.5 bg-yellow-100 dark:bg-yellow-900/30 rounded-full overflow-hidden">
                    <div class="h-full bg-yellow-500" style="width: {{ min(100, ($electricityMonthly / ($settings->limit_electricity ?? 1)) * 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Trend Chart -->
        <div class="lg:col-span-2 bg-white dark:bg-white/5 p-10 rounded-[3.5rem] shadow-2xl shadow-gray-200/50 dark:shadow-none border border-gray-50 dark:border-white/5">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-display font-black text-premium-900 dark:text-white tracking-tight">Timeline</h2>
                    <p class="text-gray-400 text-sm font-medium mt-1">Consumption history over 6 sequences</p>
                </div>
                <div class="flex bg-gray-50 dark:bg-white/5 p-1 rounded-2xl">
                    <button class="px-4 py-2 bg-white dark:bg-premium-800 shadow-sm rounded-xl text-xs font-black text-premium-900 dark:text-white uppercase tracking-widest">Active</button>
                    <button class="px-4 py-2 text-xs font-black text-gray-400 uppercase tracking-widest">Archived</button>
                </div>
            </div>
            <div class="w-full h-[450px]">
                <canvas id="consumptionChart"></canvas>
            </div>
        </div>

        <!-- Split Threshold Charts -->
        <div class="space-y-8">
            <!-- Water Pie Chart -->
            <div class="bg-blue-600 dark:bg-blue-500/10 p-8 rounded-[3rem] shadow-2xl shadow-blue-600/20 dark:shadow-none border border-transparent dark:border-blue-500/20 flex flex-col items-center">
                <div class="w-full mb-6">
                    <h3 class="text-lg font-display font-black text-white tracking-tight">Water Allocation</h3>
                    <p class="text-blue-100/60 dark:text-blue-400 text-[10px] font-bold uppercase tracking-widest">Threshold Monitoring</p>
                </div>
                <div class="relative w-full aspect-square max-w-[180px]">
                    <canvas id="waterPieChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        @php
                            $waterLimit = $settings->limit_water ?? 1;
                            $waterPercent = round(($waterMonthly / $waterLimit) * 100);
                        @endphp
                        <span class="text-3xl font-display font-black text-white tracking-tighter">{{ $waterPercent }}%</span>
                    </div>
                </div>
                <div class="mt-6 w-full flex justify-between text-white/80 text-[10px] font-black uppercase tracking-widest">
                    <span>Used: {{ $waterMonthly }} u</span>
                    <span>Limit: {{ $waterLimit }} u</span>
                </div>
            </div>

            <!-- Electricity Pie Chart -->
            <div class="bg-yellow-500 dark:bg-yellow-500/10 p-8 rounded-[3rem] shadow-2xl shadow-yellow-500/20 dark:shadow-none border border-transparent dark:border-yellow-500/20 flex flex-col items-center">
                <div class="w-full mb-6">
                    <h3 class="text-lg font-display font-black text-white tracking-tight">Energy Load</h3>
                    <p class="text-yellow-100/60 dark:text-yellow-500 text-[10px] font-bold uppercase tracking-widest">Current Safety Zone</p>
                </div>
                <div class="relative w-full aspect-square max-w-[180px]">
                    <canvas id="electPieChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        @php
                            $electLimit = $settings->limit_electricity ?? 1;
                            $electPercent = round(($electricityMonthly / $electLimit) * 100);
                        @endphp
                        <span class="text-3xl font-display font-black text-white tracking-tighter">{{ $electPercent }}%</span>
                    </div>
                </div>
                <div class="mt-6 w-full flex justify-between text-white/80 text-[10px] font-black uppercase tracking-widest">
                    <span>Used: {{ $electricityMonthly }} u</span>
                    <span>Limit: {{ $electLimit }} u</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Scripts -->
    <script>
        // Global Config
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#94a3b8';

        const isDark = document.documentElement.classList.contains('dark');

        // Consumption History (Line Chart)
        const trendCtx = document.getElementById('consumptionChart').getContext('2d');
        const months = @json($months ?? []);
        const waterData = @json($waterData ?? []);
        const electricityData = @json($electricityData ?? []);

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Water',
                        data: waterData,
                        borderColor: '#3b82f6',
                        backgroundColor: (context) => {
                            const gradient = trendCtx.createLinearGradient(0, 0, 0, 400);
                            gradient.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
                            gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');
                            return gradient;
                        },
                        fill: true,
                        tension: 0.4,
                        borderWidth: 5,
                        pointRadius: 0,
                        pointHoverRadius: 8,
                        pointHoverBackgroundColor: '#3b82f6',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 4
                    },
                    {
                        label: 'Electricity',
                        data: electricityData,
                        borderColor: '#f59e0b',
                        backgroundColor: (context) => {
                            const gradient = trendCtx.createLinearGradient(0, 0, 0, 400);
                            gradient.addColorStop(0, 'rgba(245, 158, 11, 0.2)');
                            gradient.addColorStop(1, 'rgba(245, 158, 11, 0.0)');
                            return gradient;
                        },
                        fill: true,
                        tension: 0.4,
                        borderWidth: 5,
                        pointRadius: 0,
                        pointHoverRadius: 8,
                        pointHoverBackgroundColor: '#f59e0b',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)', drawBorder: false },
                        ticks: { padding: 15 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { padding: 15 }
                    }
                }
            }
        });

        // Water Doughnut Chart
        const waterPieCtx = document.getElementById('waterPieChart').getContext('2d');
        const waterMax = {{ $settings->limit_water ?? 1 }};
        const waterVal = {{ $waterMonthly }};
        const waterRem = Math.max(0, waterMax - waterVal);

        new Chart(waterPieCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [waterVal, waterRem],
                    backgroundColor: ['#fff', 'rgba(255,255,255,0.2)'],
                    borderWidth: 0,
                }]
            },
            options: { cutout: '85%', plugins: { legend: { display: false }, tooltip: { enabled: false } } }
        });

        // Electricity Doughnut Chart
        const electPieCtx = document.getElementById('electPieChart').getContext('2d');
        const electMax = {{ $settings->limit_electricity ?? 1 }};
        const electVal = {{ $electricityMonthly }};
        const electRem = Math.max(0, electMax - electVal);

        new Chart(electPieCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [electVal, electRem],
                    backgroundColor: ['#fff', 'rgba(255,255,255,0.2)'],
                    borderWidth: 0,
                }]
            },
            options: { cutout: '85%', plugins: { legend: { display: false }, tooltip: { enabled: false } } }
        });
    </script>

@endsection
