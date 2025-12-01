@extends('layouts.admin')

@section('content')
  <h1 class="text-2xl font-bold mb-6">Manajemen Promo</h1>

  <div id="admin_promo" class="admin-content">
    <div class="bg-white p-6 rounded-xl shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Daftar Promo Aktif</h3>
            <button
                id="openModalBtn"
                class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                + Tambah Promo
            </button>
        </div>
        <div>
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
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Promo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Promosi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kuantitas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Masa Berlaku</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">

                @foreach($vouchers as $promo)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $promo->voucher_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($promo->voucher_type == 'discount')
                            Diskon Persentase
                        @elseif($promo->voucher_type == 'free')
                            Produk Gratis
                        @elseif($promo->voucher_type == 'cashback')
                            Cashback
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($promo->voucher_type == 'discount')
                            {{ $promo->voucher_discount }}% ({{ $promo->discountedProduct->product_name ?? 'Produk Tidak Ditemukan' }})
                        @elseif($promo->voucher_type == 'free')
                            {{ $promo->freeProduct->product_name ?? 'Produk Tidak Ditemukan' }} ({{ $promo->voucher_required_points ?? 0}} Poin)
                        @elseif($promo->voucher_type == 'cashback')
                            Rp{{ $promo->voucher_cashback }}  (Min Rp{{ $promo->voucher_minimum_spend }})
                        @endif
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">{{ $promo->voucher_quantity }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($promo->voucher_start)->format('d M Y') }} - {{ \Carbon\Carbon::parse($promo->voucher_end)->format('d M Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($promo->voucher_end >= \Carbon\Carbon::now() && $promo->voucher_start <= \Carbon\Carbon::now())
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class= "text-white bg-yellow-500 p-2 inline-flex rounded-md editButton"
                        data-id="{{ $promo->id }}"
                        data-name="{{ $promo->voucher_name }}"
                        data-type="{{ $promo->voucher_type }}"
                        data-discount="{{ $promo->voucher_discount }}"
                        data-cashback="{{ $promo->voucher_cashback }}"
                        data-product="{{ $promo->voucher_free_product_id }}"
                        data-start="{{ \Carbon\Carbon::parse($promo->voucher_start)->format('Y-m-d') }}"
                        data-end="{{ \Carbon\Carbon::parse($promo->voucher_end)->format('Y-m-d') }}"
                        data-required-points="{{ $promo->voucher_required_points }}"
                        data-minimum-spend="{{ $promo->voucher_minimum_spend }}"
                        data-discounted-product="{{ $promo->voucher_discounted_product_id }}"
                        data-qty="{{ $promo->qty }}"
                            >
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                            <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z"/>
                            </svg>
                        </button>
                        <form action="{{ route('deletePromo') }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus promo ini?');">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="voucher_id" id="voucher_id" value="{{ $promo->id }}">
                            <button type="submit" class="text-white bg-red-600 p-2 rounded-md ml-4 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
            <div class="mt-6 mb-6">
                {{ $vouchers->links() }}
            </div>
    </div>

    <!-- Modal Tambah Promo -->
    <div id="promoModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
        <div class="bg-white w-full max-w-lg p-6 rounded-lg shadow-lg" x-data="{ tipe: 'discount' }">
            <h2 class="text-xl font-semibold mb-4">Tambah Promo Baru</h2>
            <form action="{{ route("addPromo") }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700">Nama Promo</label>
                    <input type="text" name="nama_promo" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Tipe Promo</label>
                    <select name="tipe" x-model="tipe" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                        <option value="discount">Diskon Persentase</option>
                        <option value="free">Produk Gratis</option>
                        <option value="cashback">Cashback</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Kuantitas Voucher</label>
                    <input type="text" name="qty" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                </div>
                <div class="mb-4" x-show="tipe === 'discount'">
                    <label class="block text-gray-700">Persentase Diskon</label>
                    <input type="number" name="persentase_promo" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    <label class="block text-gray-700 mt-3 ">Produk Diskon</label>
                    <select name="discounted_product" id="discounted_product" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4" x-show="tipe === 'free'">
                    <label class="block text-gray-700">Produk Gratis</label>
                    <select name="product" id="product" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                    <div class="flex-1 mt-2">
                        <label class="block text-gray-700">Harga Poin</label>
                        <input type="integer" name="required_points" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>
                </div>
                <div class="mb-4 flex flex-col" x-show="tipe === 'cashback'">
                    <label class="block text-gray-700">Cashback</label>
                    <input type="text" name="cashback" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    <div class="flex-1 mt-3">
                        <label class="block text-gray-700">Minimal Pembelian</label>
                        <input type="integer" name="minimum_spend" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>
                </div>
                <div class="mb-4 flex space-x-4">
                    <div class="flex-1">
                        <label class="block text-gray-700">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-700">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" id="closeModalBtn" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Promo -->
    <div id="editModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
        <div class="bg-white w-full max-w-lg p-6 rounded-lg shadow-lg" >
            <h2 class="text-xl font-semibold mb-4">Edit Promo</h2>
            <form action="{{ route("editPromo", ['voucher'=>'ID_PLACEHOLDER']) }}" method="POST" id="editForm" x-data="{ tipe: '' }">
                @csrf
                @method('PATCH')
                <input type="hidden" name="voucher_id" id="voucher_id">
                <div class="mb-4">
                    <label class="block text-gray-700">Nama Promo</label>
                    <input type="text" name="nama_promo" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Tipe Promo</label>
                    <select name="tipe" x-model="tipe" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                        <option value="discount">Diskon Persentase</option>
                        <option value="free">Produk Gratis</option>
                        <option value="cashback">Cashback</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Kuantitas Voucher</label>
                    <input type="text" name="qty" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                </div>
                <div class="mb-4" x-show="tipe === 'discount'">
                    <label class="block text-gray-700">Persentase Diskon</label>
                    <input type="number" name="persentase_promo" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    <label class="block text-gray-700 mt-3">Produk Diskon</label>
                    <select name="product" id="product" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4" x-show="tipe === 'free'">
                    <label class="block text-gray-700">Produk Gratis</label>
                    <select name="product" id="product" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                    <div class="flex-1 mt-2">
                        <label class="block text-gray-700">Harga Poin</label>
                        <input type="integer" name="required_points" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>
                </div>
                <div class="mb-4 flex flex-col" x-show="tipe === 'cashback'">
                    <label class="block text-gray-700">Cashback</label>
                    <input type="text" name="cashback" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    <div class="flex-1 mt-3">
                        <label class="block text-gray-700">Minimal Pembelian</label>
                        <input type="integer" name="minimum_spend" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>
                </div>
                <div class="mb-4 flex space-x-4">
                    <div class="flex-1">
                        <label class="block text-gray-700">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-700">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" id="closeEditModalBtn" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
  </div>



  <script>
    const openBtn = document.getElementById('openModalBtn');
    const closeBtn = document.getElementById('closeModalBtn');
    const modal = document.getElementById('promoModal');
    const editModal = document.getElementById('editModal');
    const editForm = document.querySelector('#editForm');

    openBtn.addEventListener('click', () => {
      modal.classList.remove('hidden');
    });

    closeBtn.addEventListener('click', () => {
      modal.classList.add('hidden');
    });

    // Tutup modal kalau klik di luar box
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.classList.add('hidden');
      }
    });

    // Edit Modal Logic
    const editButtons = document.querySelectorAll('.editButton');
    const closeEditBtn = document.getElementById('closeEditModalBtn');

    editButtons.forEach(button => {
      button.addEventListener('click', () => {

        const data = button.dataset;

        const newAction = "{{ route('editPromo', ['voucher'=>'ID_PLACEHOLDER']) }}".replace('ID_PLACEHOLDER', button.getAttribute('data-id'));
        editForm.setAttribute('action', newAction);

        const tipeSelect = editForm.querySelector('[name="tipe"]');
        tipeSelect.value = data.type;

        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const type = button.getAttribute('data-type');
        const discount = button.getAttribute('data-discount');
        const cashback = button.getAttribute('data-cashback');
        const product = button.getAttribute('data-product');
        const start = button.getAttribute('data-start');
        const end = button.getAttribute('data-end');
        const requiredPoints = button.getAttribute('data-required-points');
        const minimumSpend = button.getAttribute('data-minimum-spend');
        const qty = button.getAttribute('data-qty');

        // Isi form dengan data dari tombol
        editForm.voucher_id.value = id;
        editForm.nama_promo.value = name;
        editForm.tipe.value = type;
        editForm.persentase_promo.value = discount || '';
        editForm.cashback.value = cashback || '';
        editForm.product.value = product || '';
        editForm.tanggal_mulai.value = start;
        editForm.tanggal_selesai.value = end;
        editForm.required_points.value = requiredPoints || '';
        editForm.minimum_spend.value = minimumSpend || '';
        editForm.qty.value = qty || '';

        tipeSelect.dispatchEvent(new Event('change'));

        editModal.classList.remove('hidden');
      });
    });

    closeEditBtn.addEventListener('click', () => {
      editModal.classList.add('hidden');
    });

    editModal.addEventListener('click', (e) => {
      if (e.target === editModal) {
        editModal.classList.add('hidden');
      }
    });

  </script>
@endsection
