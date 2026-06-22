@extends('layouts.app')

@section('title', 'Order Laundry')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Order Laundry</h1>
        <p class="text-gray-600">Buat dan kelola pesanan laundry</p>
    </div>
    <button onclick="openCreateModal()" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700">Buat Order Baru</button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">No. Order</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tgl Order</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estimasi Selesai</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody id="orders-table-body" class="divide-y divide-gray-200">
                <tr><td colspan="7" class="px-4 py-4 text-center text-gray-500">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div id="create-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4">
        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Buat Order Baru</h3>
            <button onclick="closeCreateModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <form id="create-order-form" class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Pelanggan</label>
                <select name="customer_id" id="customer-select" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
                    <option value="" selected>Pilih pelanggan (opsional)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe Layanan</label>
                <select name="service_type" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
                    <option value="cuci">Cuci</option>
                    <option value="setrika">Setrika</option>
                    <option value="komplit" selected>Komplit</option>
                    <option value="express">Express</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Berat/Qty</label>
                <input type="number" name="total_weight_or_qty" step="0.01" min="0.01" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tgl Masuk</label>
                <input type="date" name="order_date" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Estimasi Selesai</label>
                <input type="date" name="estimated_completion_date" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Pengambilan</label>
                <select name="pickup_type" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
                    <option value="ambil_di_toko">Ambil di Toko</option>
                    <option value="antar">Antar</option>
                    <option value="jemput">Jemput</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat Pengambilan</label>
                <input type="text" name="pickup_address" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Catatan</label>
                <textarea name="notes" rows="2" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Item Layanan</label>
                <div id="items-container" class="space-y-2"></div>
                <button type="button" onclick="addItemRow()" class="mt-2 text-sm text-indigo-600 hover:underline">+ Tambah Item</button>
            </div>
            <div class="md:col-span-2 text-right">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Simpan Order</button>
            </div>
        </form>
    </div>
</div>

<div id="edit-order-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4">
        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Ubah Order</h3>
            <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <form id="edit-order-form" class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="hidden" name="order_id" id="edit-order-id">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Pelanggan</label>
                <select name="customer_id" id="edit-customer-select" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3"></select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe Layanan</label>
                <select name="service_type" id="edit-service-type" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
                    <option value="cuci">Cuci</option>
                    <option value="setrika">Setrika</option>
                    <option value="komplit">Komplit</option>
                    <option value="express">Express</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Berat/Qty</label>
                <input type="number" name="total_weight_or_qty" id="edit-total-weight-or-qty" step="0.01" min="0.01" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tgl Masuk</label>
                <input type="date" name="order_date" id="edit-order-date" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Estimasi Selesai</label>
                <input type="date" name="estimated_completion_date" id="edit-estimated-completion-date" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Pengambilan</label>
                <select name="pickup_type" id="edit-pickup-type" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
                    <option value="ambil_di_toko">Ambil di Toko</option>
                    <option value="antar">Antar</option>
                    <option value="jemput">Jemput</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat Pengambilan</label>
                <input type="text" name="pickup_address" id="edit-pickup-address" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="edit-status" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
                    <option value="baru">Baru</option>
                    <option value="diproses">Diproses</option>
                    <option value="siap_diambil">Siap Diambil</option>
                    <option value="sedang_diantar">Sedang Diantar</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Catatan</label>
                <textarea name="notes" id="edit-notes" rows="2" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Item Layanan</label>
                <div id="edit-items-container" class="space-y-2"></div>
                <button type="button" onclick="addEditItemRow()" class="mt-2 text-sm text-indigo-600 hover:underline">+ Tambah Item</button>
            </div>
            <div class="md:col-span-2 text-right">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update Order</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const apiBase = '/api';
let cachedCustomers = [];
let cachedServices = [];

async function requestJson(url, options = {}) {
    options.credentials = 'same-origin';
    options.headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        ...(options.headers || {}),
    };
    const res = await fetch(url, options);
    const data = res.status === 204 ? null : await res.json().catch(() => null);
    if (!res.ok) {
        throw new Error(data?.message || 'Request failed');
    }
    return data;
}

function statusColor(status) {
    const map = {
        'baru': 'bg-gray-200 text-gray-800',
        'diproses': 'bg-yellow-200 text-yellow-800',
        'siap_diambil': 'bg-blue-200 text-blue-800',
        'sedang_diantar': 'bg-purple-200 text-purple-800',
        'selesai': 'bg-green-200 text-green-800',
        'dibatalkan': 'bg-red-200 text-red-800',
    };
    return map[status] || 'bg-gray-100 text-gray-800';
}

function formatDateForInput(dateString) {
    if (!dateString) {
        return '';
    }
    return dateString.split('T')[0];
}

function formatDateForTable(dateString) {
    if (!dateString) {
        return '-';
    }
    return dateString.split('T')[0];
}

function buildServiceSelect(selectedId = null) {
    const options = cachedServices.map(s => `<option value="${s.id}" ${selectedId === s.id ? 'selected' : ''}>${s.name} (${s.unit_type})</option>`).join('');
    return `<select name="items[][laundry_service_id]" class="service-select mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>${options}</select>`;
}

function addItemRow(item = null) {
    const container = document.getElementById('items-container');
    const div = document.createElement('div');
    div.className = 'grid grid-cols-1 md:grid-cols-4 gap-2 items-end';
    div.innerHTML = `
        <div>
            <label class="block text-xs font-medium text-gray-700">Layanan</label>
            ${buildServiceSelect(item?.laundry_service_id ?? null)}
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700">Qty</label>
            <input type="number" name="items[][quantity]" value="${item?.quantity ?? ''}" step="0.01" min="0.01" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700">Catatan</label>
            <input type="text" name="items[][notes]" value="${item?.notes ?? ''}" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
        </div>
        <div>
            <button type="button" onclick="this.closest('.grid').remove()" class="w-full py-2 text-red-600 border border-red-300 rounded-md hover:bg-red-50">Hapus</button>
        </div>
    `;
    container.appendChild(div);
}

function addEditItemRow(item = null) {
    const container = document.getElementById('edit-items-container');
    const div = document.createElement('div');
    div.className = 'grid grid-cols-1 md:grid-cols-4 gap-2 items-end';
    div.innerHTML = `
        <div>
            <label class="block text-xs font-medium text-gray-700">Layanan</label>
            ${buildServiceSelect(item?.laundry_service_id ?? null)}
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700">Qty</label>
            <input type="number" name="items[][quantity]" value="${item?.quantity ?? ''}" step="0.01" min="0.01" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700">Catatan</label>
            <input type="text" name="items[][notes]" value="${item?.notes ?? ''}" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
        </div>
        <div>
            <button type="button" onclick="this.closest('.grid').remove()" class="w-full py-2 text-red-600 border border-red-300 rounded-md hover:bg-red-50">Hapus</button>
        </div>
    `;
    container.appendChild(div);
}

async function loadCustomers() {
    cachedCustomers = await requestJson(`${apiBase}/customers`);
    const customerSelects = [
        document.getElementById('customer-select'),
        document.getElementById('edit-customer-select'),
    ];
    const options = '<option value="" disabled selected>Pilih pelanggan</option>' + cachedCustomers.map(c => `<option value="${c.id}">${c.name} (${c.phone || '-'})</option>`).join('');
    customerSelects.forEach(select => {
        if (select) select.innerHTML = options;
    });
}

async function loadServices() {
    cachedServices = await requestJson(`${apiBase}/services`);
    document.querySelectorAll('.service-select').forEach(el => {
        el.innerHTML = cachedServices.map(s => `<option value="${s.id}">${s.name} (${s.unit_type})</option>`).join('');
    });
}

function openCreateModal() {
    document.getElementById('create-order-form').reset();
    document.getElementById('items-container').innerHTML = '';
    addItemRow();
    document.getElementById('create-modal').classList.remove('hidden');
}

function closeCreateModal() {
    document.getElementById('create-modal').classList.add('hidden');
}

function openEditModal() {
    document.getElementById('edit-order-modal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('edit-order-modal').classList.add('hidden');
}

async function loadOrders() {
    const orders = await requestJson(`${apiBase}/orders`);
    const tbody = document.getElementById('orders-table-body');
    if (!orders.length) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada order</td></tr>';
        return;
    }
    tbody.innerHTML = orders.map(o => `
        <tr>
            <td class="px-4 py-2 text-sm text-gray-800">${o.order_number ?? ('#'+o.id)}</td>
            <td class="px-4 py-2 text-sm text-gray-800">${o.customer?.name ?? 'N/A'}</td>
            <td class="px-4 py-2 text-sm text-gray-800">${formatDateForTable(o.order_date)}</td>
            <td class="px-4 py-2 text-sm text-gray-800">${formatDateForTable(o.estimated_completion_date)}</td>
            <td class="px-4 py-2 text-sm text-gray-800">Rp ${Number(o.total_amount).toLocaleString('id-ID')}</td>
            <td class="px-4 py-2 text-sm"><span class="px-2 py-1 rounded text-xs ${statusColor(o.status)}">${o.status}</span></td>
            <td class="px-4 py-2 text-sm space-x-2">
                <button type="button" onclick="openEditOrder(${o.id})" class="px-2 py-1 rounded bg-yellow-100 text-yellow-800 hover:bg-yellow-200">Edit</button>
                <button type="button" onclick="deleteOrder(${o.id})" class="px-2 py-1 rounded bg-red-100 text-red-800 hover:bg-red-200">Hapus</button>
            </td>
        </tr>
    `).join('');
}

async function openEditOrder(orderId) {
    const order = await requestJson(`${apiBase}/orders/${orderId}`);
    document.getElementById('edit-order-id').value = order.id;
    document.getElementById('edit-customer-select').value = order.customer_id;
    document.getElementById('edit-service-type').value = order.service_type;
    document.getElementById('edit-total-weight-or-qty').value = order.total_weight_or_qty;
    document.getElementById('edit-order-date').value = formatDateForInput(order.order_date);
    document.getElementById('edit-estimated-completion-date').value = formatDateForInput(order.estimated_completion_date);
    document.getElementById('edit-pickup-type').value = order.pickup_type;
    document.getElementById('edit-pickup-address').value = order.pickup_address || '';
    document.getElementById('edit-status').value = order.status || 'baru';
    document.getElementById('edit-notes').value = order.notes || '';
    const editItems = document.getElementById('edit-items-container');
    editItems.innerHTML = '';
    (order.items || []).forEach(item => addEditItemRow({
        laundry_service_id: item.laundry_service_id,
        quantity: item.quantity,
        notes: item.notes,
    }));
    openEditModal();
}

async function submitCreateOrderForm(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const customerId = formData.get('customer_id');
    const payload = {
        customer_id: customerId ? parseInt(customerId) : null,
        service_type: formData.get('service_type'),
        total_weight_or_qty: parseFloat(formData.get('total_weight_or_qty')),
        order_date: formData.get('order_date'),
        estimated_completion_date: formData.get('estimated_completion_date') || null,
        pickup_type: formData.get('pickup_type'),
        pickup_address: formData.get('pickup_address') || null,
        notes: formData.get('notes') || null,
        items: [],
    };

    document.querySelectorAll('#items-container .grid').forEach(row => {
        const serviceSelect = row.querySelector('select[name="items[][laundry_service_id]"]');
        const quantityInput = row.querySelector('input[name="items[][quantity]"]');
        const notesInput = row.querySelector('input[name="items[][notes]"]');
        payload.items.push({
            laundry_service_id: parseInt(serviceSelect.value),
            quantity: parseFloat(quantityInput.value),
            notes: notesInput.value || null,
        });
    });

    await requestJson(`${apiBase}/orders`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });

    closeCreateModal();
    await loadOrders();
}

async function submitEditOrderForm(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const orderId = formData.get('order_id');
    const customerId = formData.get('customer_id');
    const payload = {
        customer_id: customerId ? parseInt(customerId) : null,
        service_type: formData.get('service_type'),
        total_weight_or_qty: parseFloat(formData.get('total_weight_or_qty')),
        order_date: formData.get('order_date'),
        estimated_completion_date: formData.get('estimated_completion_date') || null,
        pickup_type: formData.get('pickup_type'),
        pickup_address: formData.get('pickup_address') || null,
        notes: formData.get('notes') || null,
        status: formData.get('status'),
        items: [],
    };

    document.querySelectorAll('#edit-items-container .grid').forEach(row => {
        const serviceSelect = row.querySelector('select[name="items[][laundry_service_id]"]');
        const quantityInput = row.querySelector('input[name="items[][quantity]"]');
        const notesInput = row.querySelector('input[name="items[][notes]"]');
        payload.items.push({
            laundry_service_id: parseInt(serviceSelect.value),
            quantity: parseFloat(quantityInput.value),
            notes: notesInput.value || null,
        });
    });

    await requestJson(`${apiBase}/orders/${orderId}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });

    closeEditModal();
    await loadOrders();
}

async function deleteOrder(orderId) {
    if (!confirm('Hapus order ini?')) {
        return;
    }

    await requestJson(`${apiBase}/orders/${orderId}`, { method: 'DELETE' });
    await loadOrders();
}

async function initializeOrderPage() {
    await Promise.all([loadCustomers(), loadServices()]);
    document.getElementById('create-order-form').addEventListener('submit', submitCreateOrderForm);
    document.getElementById('edit-order-form').addEventListener('submit', submitEditOrderForm);
    document.getElementById('create-modal').classList.add('hidden');
    document.getElementById('edit-order-modal').classList.add('hidden');
    await loadOrders();
}

initializeOrderPage();
</script>
@endpush