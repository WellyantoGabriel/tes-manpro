@extends('layouts.admin')

@section('content')
  <h1 class="text-2xl font-bold mb-6">Manajemen Pelanggan</h1>

  <div id="pelanggan" class="admin-content">
        <div class="bg-white p-6 rounded-xl shadow-md">
            <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-700">Daftar Pelanggan</h3>
                    {{-- <input type="text" placeholder="Cari pelanggan..." class="px-4 py-2 border rounded-lg"> --}}
            </div>
                <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Transaksi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Poin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($customers as $customer)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $customer->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $customer->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($customer->getAllTransactionsTotals(), 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($customer->getAllPoints(), 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><a href="{{ route('admin.pelanggan.details', ['customer' => $customer]) }}" class="text-blue-600 hover:text-blue-900">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
                    <div class="mt-6 mb-6">
                        {{ $customers->links() }}
                    </div>
        </div>
    </div>
@endsection
