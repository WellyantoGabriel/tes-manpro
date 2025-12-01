@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Analitik</h1>
    <div id="analitik" class="admin-content">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-gray-700">Produk Paling Laris</h3>
                <canvas id="topProductsChart"></canvas>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-gray-700">Segmentasi Pelanggan</h3>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('warning'))
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{{ session('warning') }}</span>
                    </div>
                @endif

                <canvas id="customerSegmentChart"></canvas>

                <form action="{{ route('admin.analitik.segmentasi') }}" method="POST">
                    @csrf
                    <button type="submit" class="mt-4 w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded">
                        Segmentasi Ulang Pelanggan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // --- Data from Controller ---

        // FIX: Process $topProducts collection from the controller
        const topProductsRaw = @json($topProducts);

        // FIX: Process $segmentedCustomers collection from the controller
        const segmentDataRaw = @json($segmentedCustomers);


        // --- 1. Top Products Chart Setup ---

        // Prepare data for Chart.js
        const topProductsChartData = {
            labels: topProductsRaw.map(product => product.product_name), // Get product names
            datasets: [{
                label: 'Jumlah Terjual',
                data: topProductsRaw.map(product => product.sale_details_sum_qty), // Get sales totals
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        };

        // --- 2. Customer Segment Chart Setup ---

        // Prepare data for Chart.js
        const customerSegmentChartData = {
            labels: segmentDataRaw.map(segment => segment.segment), // Get segment names
            datasets: [{
                label: 'Jumlah Pelanggan',
                data: segmentDataRaw.map(segment => segment.total), // Get segment totals
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',  // Blue
                    'rgba(75, 192, 192, 0.7)',  // Green
                    'rgba(255, 206, 86, 0.7)', // Yellow
                    'rgba(255, 99, 132, 0.7)',  // Red
                    'rgba(153, 102, 255, 0.7)', // Purple
                    'rgba(255, 159, 64, 0.7)'   // Orange
                ],
                hoverOffset: 4
            }]
        };

        // --- 3. Chart Initialization ---

        let topProductsChartInstance, customerSegmentChartInstance;

        function initAdminCharts() {
            // Check if chart instances exist and destroy them first for re-rendering
            if (topProductsChartInstance) {
                topProductsChartInstance.destroy();
            }
            if (customerSegmentChartInstance) {
                customerSegmentChartInstance.destroy();
            }

            // Top Products Chart (Bar)
            const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
            topProductsChartInstance = new Chart(topProductsCtx, {
                type: 'bar',
                data: topProductsChartData, // Use processed data
                options: {
                    indexAxis: 'y', // Makes it a horizontal bar chart
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false // Hide legend for cleaner look
                        }
                    }
                }
            });

            // Customer Segment Chart (Doughnut)
            const customerSegmentCtx = document.getElementById('customerSegmentChart').getContext('2d');
            customerSegmentChartInstance = new Chart(customerSegmentCtx, {
                type: 'doughnut',
                data: customerSegmentChartData, // Use processed data
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    }
                }
            });
        }

        // Run the chart init function when the page loads
        document.addEventListener("DOMContentLoaded", initAdminCharts);
    </script>
@endsection
