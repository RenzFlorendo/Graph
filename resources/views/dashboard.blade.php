<x-app-layout>

    <div class="min-h-screen bg-gray-950 p-10">

        <div class="max-w-6xl mx-auto">

            <!-- Header -->

            <div class="mb-8">
                <h1 class="text-4xl font-bold text-white">
                    Sales Analytics Dashboard
                </h1>

                <p class="text-gray-400 mt-2">
                    Laravel Breeze + Chart.js Integration
                </p>
            </div>

            <!-- Cards -->

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <!-- Total Months -->

                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 rounded-2xl shadow-lg">
                    <h2 class="text-white text-lg">
                        Total Months
                    </h2>

                    <p class="text-4xl font-bold text-white mt-2">
                        {{ count($labels) }}
                    </p>
                </div>

                <!-- Highest Sales -->

                <div class="bg-gradient-to-r from-pink-500 to-red-500 p-6 rounded-2xl shadow-lg">
                    <h2 class="text-white text-lg">
                        Highest Sales
                    </h2>

                    <p class="text-4xl font-bold text-white mt-2">
                        ₱{{ count($data) ? max($data->toArray()) : 0 }}
                    </p>
                </div>

                <!-- Total Revenue -->

                <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 rounded-2xl shadow-lg">
                    <h2 class="text-white text-lg">
                        Total Revenue
                    </h2>

                    <p class="text-4xl font-bold text-white mt-2">
                        ₱{{ count($data) ? array_sum($data->toArray()) : 0 }}
                    </p>
                </div>

            </div>

            <!-- Chart Section -->

            <div class="bg-gray-900 rounded-2xl shadow-2xl p-8">

                <h2 class="text-2xl font-bold text-white mb-6">
                    Monthly Sales Overview
                </h2>

                <canvas id="salesChart"></canvas>

            </div>

        </div>

    </div>

    <!-- Vite -->

    @vite(['resources/js/app.js'])

    <!-- Chart Script -->

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const ctx = document.getElementById('salesChart');

            const labels = @json($labels);

            const data = @json($data);

            new Chart(ctx, {

                type: 'line',

                data: {

                    labels: labels,

                    datasets: [{

                        label: 'Monthly Sales',

                        data: data,

                        borderWidth: 3,

                        tension: 0.4,

                        fill: true,

                        backgroundColor: 'rgba(99, 102, 241, 0.2)',

                        borderColor: 'rgb(99, 102, 241)',

                        pointBackgroundColor: 'white',

                        pointBorderColor: 'rgb(99, 102, 241)',

                        pointRadius: 5

                    }]
                },

                options: {

                    responsive: true,

                    plugins: {

                        legend: {

                            labels: {

                                color: 'white'
                            }
                        }
                    },

                    scales: {

                        x: {

                            ticks: {

                                color: 'white'
                            }
                        },

                        y: {

                            ticks: {

                                color: 'white'
                            }
                        }
                    }
                }
            });
        });

    </script>

</x-app-layout>