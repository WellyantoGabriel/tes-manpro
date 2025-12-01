@extends('layouts.customer')

@section('content')
    <!-- Konten Profil -->
    <div id="profil" class="customer-content">
        <div class="bg-white p-8 rounded-xl shadow-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Akun</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-500">Nama Lengkap</label>
                    <p class="text-lg text-gray-800">{{ Auth::user()->name }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Email</label>
                    <p class="text-lg text-gray-800">{{ Auth::user()->email }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Nomor Member</label>
                    <p class="text-lg text-gray-800 font-mono">{{ sprintf('%07d', Auth::user()->id) }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Tanggal Bergabung</label>
                    <p class="text-lg text-gray-800">{{ Auth::user()->created_at }}</p>
                </div>
            </div>
            <div class="mt-8 border-t pt-6">
                <h3 class="text-xl font-bold text-gray-700">Saldo Poin Anda</h3>
                <div class="flex items-center space-x-3 mt-3 text-yellow-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <p class="text-4xl font-bold text-gray-800">{{ Auth::user()->point }} Poin</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten Riwayat Belanja -->
    <div id="riwayat" class="customer-content hidden">
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Riwayat Belanja</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Belanja</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Poin Didapat</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($purchases as $purchase)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $purchase->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-mono">INV/{{ $purchase->created_at->format('Y') }}/{{ $purchase->created_at->format('m') }}/{{ $purchase->created_at->format('d') }}/{{ str_pad($purchase->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($purchase->sales_total, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-green-600 font-semibold">+{{ $purchase->accumulated_points }} Poin</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($purchase->status == 'completed')
                                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-800">SELESAI</span>
                                    @elseif ($purchase->status == 'pending')
                                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">PENDING</span>
                                    @elseif ($purchase->status == 'canceled')
                                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-red-100 text-red-800">DIBATALKAN</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        {{-- <tr>
                            <td class="px-6 py-4 whitespace-nowrap">12 Sep 2025</td>
                            <td class="px-6 py-4 whitespace-nowrap font-mono">INV/2025/09/12/001</td>
                            <td class="px-6 py-4 whitespace-nowrap">Rp 250.500</td>
                            <td class="px-6 py-4 whitespace-nowrap text-green-600 font-semibold">+25 Poin</td>
                        </tr> --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Konten Poin & Promo -->
    <div id="promo" class="customer-content hidden">


        <h2 class="text-2xl font-bold text-gray-800 mb-6">Promo & Voucher Untuk Anda</h2>
        <div class="flex border-b border-gray-200 mb-10">
            <button onclick="switchTab('available')" id="btn-available" class="tab-btn w-1/3 py-3 text-sm font-semibold text-blue-600 border-b-2 border-blue-600 focus:outline-none transition-colors">
                Available
            </button>
            <button onclick="switchTab('claimed')" id="btn-claimed" class="tab-btn w-1/3 py-3 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition-colors">
                Claimed
            </button>
            <button onclick="switchTab('expired')" id="btn-expired" class="tab-btn w-1/3 py-3 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition-colors">
                Expired
            </button>
        </div>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @elseif($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <strong class="font-bold">Validation Error!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @elseif(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="available_vouchers">
            @foreach ($vouchers->whereNotIn('id', $claimedIds)->where('voucher_end', '>=', now())->where('voucher_start', '<=', now()) as $voucher)
                @if($voucher->voucher_type === 'discount')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">Diskon Belanja</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Diskon {{ $voucher->voucher_discount }}% {{ $voucher->discountedProduct->product_name }}</h3>
                            <p class="text-gray-500 mt-2">Dapatkan potongan harga {{ $voucher->voucher_discount }}% untuk produk {{ $voucher->discountedProduct->product_name }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>
                        @if ($voucher->voucher_quantity <= 0)
                            <button disabled type="submit" class="w-full mt-auto bg-blue-600 text-white font-semibold py-2">HABIS</button>
                        @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700">Gunakan Voucher</button>
                            </form>
                        @endif
                    </div>
                @elseif($voucher->voucher_type === 'free')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">Produk Gratis</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Gratis 1 {{ $voucher->freeProduct->product_name }}</h3>
                            <p class="text-gray-500 mt-2">Gratis 1 pcs {{ $voucher->freeProduct->product_name }} dengan poin sebesar {{ number_format($voucher->voucher_required_points, 0, ',', '.') }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>

                        @if ($voucher->voucher_quantity <= 0)
                            <button disabled type="submit" class="w-full mt-auto bg-purple-600 text-white font-semibold py-2">HABIS</button>
                         @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-purple-600 text-white font-semibold py-2 rounded-lg hover:bg-purple-700">Tukar {{ $voucher->voucher_required_points }} Poin</button>
                            </form>
                        @endif
                    </div>
                @elseif($voucher->voucher_type === 'cashback')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">Cashback</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Voucher Belanja Rp {{ number_format($voucher->voucher_cashback, 0, ',', '.') }}</h3>
                            <p class="text-gray-500 mt-2">Minimal pembelian Rp{{ number_format($voucher->voucher_minimum_spend, 0, ',', '.') }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>

                        @if ($voucher->voucher_quantity <= 0)
                            <button disabled type="submit" class="w-full mt-auto bg-green-600 text-white font-semibold py-2">HABIS</button>
                        @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-green-600 text-white font-semibold py-2 rounded-l"> Gunakan Voucher </button>
                            </form>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 hidden" id="claimed_vouchers">
            @foreach ($vouchers->whereIn('id', $claimedIds)->where('voucher_end', '>=', now())->where('voucher_start', '<=', now()) as $voucher)
                @if($voucher->voucher_type === 'discount')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">Diskon Belanja</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Diskon {{ $voucher->voucher_discount }}% {{ $voucher->discountedProduct->product_name }}</h3>
                            <p class="text-gray-500 mt-2">Dapatkan potongan harga {{ $voucher->voucher_discount }}% untuk produk {{ $voucher->discountedProduct->product_name }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>
                        @if ($voucher->userVoucher()->where('user_id',Auth::user()->id)->exists())
                            <button disabled type="submit" class="w-full mt-auto bg-blue-600 text-white font-semibold py-2">Claimed</button>
                        @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700">Gunakan Voucher</button>
                            </form>
                        @endif
                    </div>
                @elseif($voucher->voucher_type === 'free')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">Produk Gratis</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Gratis 1 {{ $voucher->freeProduct->product_name }}</h3>
                            <p class="text-gray-500 mt-2">Gratis 1 pcs {{ $voucher->freeProduct->product_name }} dengan poin sebesar {{ number_format($voucher->voucher_required_points, 0, ',', '.') }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>
                        @if ($voucher->userVoucher()->where('user_id',Auth::user()->id)->exists())
                            <button disabled type="submit" class="w-full mt-auto bg-purple-600 text-white font-semibold py-2">Claimed</button>
                        @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-purple-600 text-white font-semibold py-2 rounded-lg hover:bg-purple-700">Tukar {{ $voucher->voucher_required_points }} Poin</button>
                            </form>
                        @endif
                    </div>
                @elseif($voucher->voucher_type === 'cashback')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">Cashback</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Voucher Belanja Rp {{ number_format($voucher->voucher_cashback, 0, ',', '.') }}</h3>
                            <p class="text-gray-500 mt-2">Minimal pembelian Rp{{ number_format($voucher->voucher_minimum_spend, 0, ',', '.') }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>
                        @if ($voucher->userVoucher()->where('user_id',Auth::user()->id)->exists())
                            <button disabled type="submit" class="w-full mt-auto bg-green-600 text-white font-semibold py-2">Claimed</button>
                        @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-green-600 text-white font-semibold py-2 rounded-l"> Gunakan Voucher </button>
                            </form>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 hidden" id="expired_vouchers">
            @foreach ($vouchers->whereIn('id', $claimedIds)->where('voucher_end', '<', now()) as $voucher)
                @if($voucher->voucher_type === 'discount')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">Diskon Belanja</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Diskon {{ $voucher->voucher_discount }}% {{ $voucher->discountedProduct->product_name }}</h3>
                            <p class="text-gray-500 mt-2">Dapatkan potongan harga {{ $voucher->voucher_discount }}% untuk produk {{ $voucher->discountedProduct->product_name }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>
                        @if ($voucher->userVoucher()->where('user_id',Auth::user()->id)->exists())
                            <button disabled type="submit" class="w-full mt-auto bg-blue-600 text-white font-semibold py-2">EXPIRED</button>
                        @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700">Gunakan Voucher</button>
                            </form>
                        @endif
                    </div>
                @elseif($voucher->voucher_type === 'free')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">Produk Gratis</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Gratis 1 {{ $voucher->freeProduct->product_name }}</h3>
                            <p class="text-gray-500 mt-2">Gratis 1 pcs {{ $voucher->freeProduct->product_name }} dengan poin sebesar {{ number_format($voucher->voucher_required_points, 0, ',', '.') }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>
                        @if ($voucher->userVoucher()->where('user_id',Auth::user()->id)->exists())
                            <button disabled type="submit" class="w-full mt-auto bg-purple-600 text-white font-semibold py-2">EXPIRED</button>
                        @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-purple-600 text-white font-semibold py-2 rounded-lg hover:bg-purple-700">Tukar {{ $voucher->voucher_required_points }} Poin</button>
                            </form>
                        @endif
                    </div>
                @elseif($voucher->voucher_type === 'cashback')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">Cashback</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-3">Voucher Belanja Rp {{ number_format($voucher->voucher_cashback, 0, ',', '.') }}</h3>
                            <p class="text-gray-500 mt-2">Minimal pembelian Rp{{ number_format($voucher->voucher_minimum_spend, 0, ',', '.') }}.</p>
                            <p class="text-xs text-gray-400 mt-3">Berlaku hingga: {{ \Carbon\Carbon::parse($voucher->voucher_end)->format('d M Y') }}</p>
                        </div>
                        @if ($voucher->userVoucher()->where('user_id',Auth::user()->id)->exists())
                            <button disabled type="submit" class="w-full mt-auto bg-green-600 text-white font-semibold py-2">EXPIRED</button>
                        @else
                            <form class="mt-auto bg-gray-50 p-4" action="{{ route('claimVoucher') }}" method="POST">
                                @csrf
                                <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $voucher->id }}">
                                <button type="submit" class="w-full bg-green-600 text-white font-semibold py-2 rounded-l"> Gunakan Voucher </button>
                            </form>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>
    <!-- Konten Feedback -->
    <div id="feedback" class="customer-content hidden">
        <div class="bg-white p-6 rounded-xl shadow-lg min-w-max  mx-auto">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Feedback & Keluhan</h2>
            <p class="text-gray-500 mb-6">Kami menghargai masukan Anda. Silahkan sampaikan feedback atau keluhan Anda kepada kami.</p>
            <button onclick="showFeedbackModal()" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 mb-6">Sampaikan Feedback/Keluhan</button>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @elseif($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <strong class="font-bold">Validation Error!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @elseif(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3     rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diajukan Pada</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Selesai Pada</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($feedbacks as $feedback)
                        <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $feedback->subject }}</td>
                                @if ($feedback->category == 'generic')
                                    <td class="px-6 py-4 whitespace-nowrap">Feedback Umum</td>
                                @elseif ($feedback->category == 'complaint')
                                    <td class="px-6 py-4 whitespace-nowrap">Komplain</td>
                                @elseif ($feedback->category == 'service')
                                    <td class="px-6 py-4 whitespace-nowrap">Keluhan Pelayanan</td>
                                @elseif ($feedback->category == 'product issue')
                                    <td class="px-6 py-4 whitespace-nowrap">Masalah Produk</td>
                                @elseif ($feedback->category == 'suggestion')
                                    <td class="px-6 py-4 whitespace-nowrap">Saran</td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap">{{ Str::limit( $feedback->details, 10, '...') }}</td>

                                <td class="px-6 py-4 whitespace-nowrap">{{ $feedback->created_at }}</td>
                                @if ($feedback->status == 'selesai' || $feedback->status == "batal")
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $feedback->updated_at }}</td>
                                @else
                                    <td class="px-6 py-4 whitespace-nowrap">Belum Selesai</td>
                                @endif

                                @if ($feedback->status == 'baru')
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-blue-100 text-blue-800">{{ Str::upper($feedback->status)  }}</span>
                                    </td>
                                @elseif ($feedback->status == "sedang diproses")
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">{{ Str::upper($feedback->status) }}</span>
                                    </td>
                                @elseif ($feedback->status == "batal")
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-red-100 text-red-800">{{ Str::upper($feedback->status) }}</span>
                                    </td>
                                @elseif ($feedback->status == "selesai")
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-800">{{ Str::upper($feedback->status) }}</span>
                                    </td>
                                @endif
                                <td>
                                    @if ($feedback->status == 'selesai')
                                        <span class="text-sm font-semibold text-green-600">Feedback Selesai</span>
                                    @elseif ($feedback->status == 'batal')
                                        <span class="text-sm font-semibold text-red-600">Feedback Batal</span>
                                    @else
                                    <div class="flex gap-3">
                                        <form action="{{ route('cancelFeedback') }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin membatalkan feedback ini?');">
                                            @csrf
                                            <input type="hidden" name="feedback_id" id="feedback_id" value="{{ $feedback->id }}">
                                            <button type="submit" class="text-white bg-red-600 p-2 rounded-md cursor-pointer">Batalkan
                                            </button>
                                        </form>
                                        <a href="{{ route('customerFeedbackView', ['feedback'=> $feedback]) }}" type="submit" class="text-white bg-blue-600 p-2 rounded-md cursor-pointer">Detail</a>

                                    </div>
                                    @endif
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div id="feedback_modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-white p-8 rounded-xl shadow-lg max-w-2xl mx-auto">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Sampaikan Feedback atau Keluhan</h2>
                <p class="text-gray-500 mb-6">Kami senang mendengar masukan dari Anda untuk menjadi lebih baik.</p>
                <form action="{{ route('addFeedback') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subjek</label>
                        <input type="text" name="subject" id="subject" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Ketersediaan Produk">
                    </div>
                    <div class="mb-4">
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select id="category" name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 bg-white">
                            <option value="generic">Feedback Umum</option>
                            <option value="complaint">Komplain</option>
                            <option value="product issue">Masalah Produk</option>
                            <option value="suggestion">Saran</option>
                            <option value="service">Keluhan Pelayanan</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="details" class="block text-sm font-medium text-gray-700 mb-1">Pesan Anda</label>
                        <textarea id="details" name="details" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Tuliskan pesan Anda di sini..."></textarea>
                    </div>
                    <div class="flex gap-6">
                        <button id="closeBtn" class="w-full px-4 py-3 font-semibold  bg-gray-300 rounded-lg hover:bg-gray-400">Batal</button>
                        <button type="submit" class="w-full px-4 py-3 font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showFeedbackModal() {
            document.getElementById('feedback_modal').classList.remove('hidden');
        }

        document.getElementById('closeBtn').addEventListener('click', function(event) {
            event.preventDefault();
            document.getElementById('feedback_modal').classList.add('hidden');
        });


        function switchTab(tabName) {
            // 1. Define the mapping of Tab Names to Element IDs
            const tabs = ['available', 'claimed', 'expired'];

            tabs.forEach(tab => {
                const contentDiv = document.getElementById(tab + '_vouchers');
                const buttonBtn = document.getElementById('btn-' + tab);

                if (tab === tabName) {
                    // --- ACTIVE STATE ---
                    // Show the content
                    contentDiv.classList.remove('hidden');

                    // Add Active Button Styles (Blue text, bottom border)
                    buttonBtn.classList.add('text-blue-600', 'border-b-2', 'border-blue-600', 'font-semibold');
                    // Remove Inactive Styles
                    buttonBtn.classList.remove('text-gray-500', 'font-medium', 'hover:text-gray-700');
                } else {
                    // --- INACTIVE STATE ---
                    // Hide the content
                    contentDiv.classList.add('hidden');

                    // Remove Active Button Styles
                    buttonBtn.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600', 'font-semibold');
                    // Add Inactive Styles (Gray text)
                    buttonBtn.classList.add('text-gray-500', 'font-medium', 'hover:text-gray-700');
                }
            });
        }

    </script>
@endsection
