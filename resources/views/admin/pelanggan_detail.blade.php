@extends('layouts.admin')
@section('content')
<div class="bg-white p-6 rounded-xl shadow-md">
    <h1 class="text-2xl font-bold mb-6">Detail Pelanggan</h1>
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-gray-700">Nama: {{ $customer->name }}</h3>
        <h3 class="text-lg font-semibold text-gray-700">Email: {{ $customer->email }}</h3>
        <h3 class="text-lg font-semibold text-gray-700">Total Transaksi: Rp {{ number_format($customer->getAllTransactionsTotals(), 0, ',', '.') }}</h3>
        <h3 class="text-lg font-semibold text-gray-700">Poin: {{ number_format($customer->getAllPoints(), 0, ',', '.') }}</h3>
        <h3 class="text-lg font-semibold text-gray-700">Customer Lifetime Value (CLV): Rp {{ number_format($clv, 0, ',', '.') }}</h3>
    </div>
    <div>
        <h2 class="text-xl font-bold mb-4">Riwayat Transaksi</h2>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50"> <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Belanja</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Poin Didapat</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($transactions as $transaction)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $transaction->created_at }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($transaction->sales_total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ number_format($transaction->accumulated_points, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table> <div class="mt-6 mb-6">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
