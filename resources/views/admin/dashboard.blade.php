@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Utama</h1>
  <div id="dashboard" class="admin-content">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Pelanggan</p>
                <p class="text-3xl font-bold text-gray-800">{{ $customersCount }}</p>
            </div>
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Transaksi Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{  $todaySalesCount }}</p>
            </div>
            <div class="bg-green-100 text-green-600 p-3 rounded-full">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Feedback Baru</p>
                <p class="text-3xl font-bold text-gray-800">{{ $feedbacksCount }}</p>
            </div>
              <div class="bg-yellow-100 text-yellow-600 p-3 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Promo Aktif</p>
                <p class="text-3xl font-bold text-gray-800">{{ $promosCount }}</p>
            </div>
              <div class="bg-purple-100 text-purple-600 p-3 rounded-full">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
            </div>
        </div>
    </div>
    <div class="mt-8 bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Tren Penjualan (7 Hari Terakhir)</h3>
        <canvas id="salesChart"></canvas>
    </div>
</div>
<script>
  const salesData = {
      labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
      datasets: [{
          label: 'Total Penjualan (Rp)',
          data: @json($sales->pluck('sale_details_sum_total_price')),
          backgroundColor: 'rgba(59, 130, 246, 0.2)',
          borderColor: 'rgba(59, 130, 246, 1)',
          borderWidth: 2,
          tension: 0.4
      }]
  };
  let salesChartInstance;

  function initAdminCharts() {
    // Inisialisasi hanya jika belum ada
    if (!salesChartInstance) {
      const salesCtx = document.getElementById('salesChart').getContext('2d');
      salesChartInstance = new Chart(salesCtx, { type: 'line', data: salesData, options: { responsive: true } });
    }
  }
  document.addEventListener('DOMContentLoaded', () => {
    initAdminCharts();
  });
</script>
@endsection
