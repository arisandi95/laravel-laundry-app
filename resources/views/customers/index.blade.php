@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Customers</h1>
        <p class="text-gray-600">Daftar pelanggan laundry</p>
    </div>
    <button onclick="openCreateCustomerModal()" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700">Tambah Customer</button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Alamat</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody id="customers-table-body" class="divide-y divide-gray-200">
                <tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div id="create-customer-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-xl mx-4">
        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Tambah Customer</h3>
            <button onclick="closeCreateCustomerModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <form id="create-customer-form" class="p-4 grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Telepon</label>
                <input type="text" name="phone" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                <input type="text" name="address" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Catatan Preferensi</label>
                <textarea name="preferences_notes" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3"></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="create-customer-active" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <label for="create-customer-active" class="text-sm text-gray-700">Aktif</label>
            </div>
            <div class="text-right">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="edit-customer-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-xl mx-4">
        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Ubah Customer</h3>
            <button onclick="closeEditCustomerModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <form id="edit-customer-form" class="p-4 grid grid-cols-1 gap-4">
            <input type="hidden" name="customer_id" id="edit-customer-id">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name" id="edit-customer-name" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Telepon</label>
                <input type="text" name="phone" id="edit-customer-phone" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="edit-customer-email" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                <input type="text" name="address" id="edit-customer-address" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Catatan Preferensi</label>
                <textarea name="preferences_notes" id="edit-customer-preferences_notes" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3"></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="edit-customer-active" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <label for="edit-customer-active" class="text-sm text-gray-700">Aktif</label>
            </div>
            <div class="text-right">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const apiBase = '/api';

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

async function loadCustomersUI() {
    const customers = await requestJson(`${apiBase}/customers`);
    const tbody = document.getElementById('customers-table-body');
    if (!customers.length) {
        tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada pelanggan</td></tr>';
        return;
    }
    tbody.innerHTML = customers.map(c => `
        <tr>
            <td class="px-4 py-2 text-sm text-gray-800">${c.name}</td>
            <td class="px-4 py-2 text-sm text-gray-800">${c.phone || '-'}</td>
            <td class="px-4 py-2 text-sm text-gray-800">${c.email || '-'}</td>
            <td class="px-4 py-2 text-sm text-gray-800">${c.address || '-'}</td>
            <td class="px-4 py-2 text-sm text-gray-800 space-x-2">
                <button type="button" onclick="openEditCustomerModal(${c.id})" class="px-2 py-1 rounded bg-yellow-100 text-yellow-800 hover:bg-yellow-200">Edit</button>
                <button type="button" onclick="deleteCustomer(${c.id})" class="px-2 py-1 rounded bg-red-100 text-red-800 hover:bg-red-200">Hapus</button>
            </td>
        </tr>
    `).join('');
}

function openCreateCustomerModal() {
    document.getElementById('create-customer-form').reset();
    document.getElementById('create-customer-modal').classList.remove('hidden');
}

function closeCreateCustomerModal() {
    document.getElementById('create-customer-modal').classList.add('hidden');
}

async function openEditCustomerModal(customerId) {
    const customer = await requestJson(`${apiBase}/customers/${customerId}`);
    document.getElementById('edit-customer-id').value = customer.id;
    document.getElementById('edit-customer-name').value = customer.name || '';
    document.getElementById('edit-customer-phone').value = customer.phone || '';
    document.getElementById('edit-customer-email').value = customer.email || '';
    document.getElementById('edit-customer-address').value = customer.address || '';
    document.getElementById('edit-customer-preferences_notes').value = customer.preferences_notes || '';
    document.getElementById('edit-customer-active').checked = !!customer.is_active;
    document.getElementById('edit-customer-modal').classList.remove('hidden');
}

function closeEditCustomerModal() {
    document.getElementById('edit-customer-modal').classList.add('hidden');
}

async function submitCreateCustomerForm(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const payload = {
        name: formData.get('name'),
        phone: formData.get('phone'),
        email: formData.get('email') || null,
        address: formData.get('address') || null,
        preferences_notes: formData.get('preferences_notes') || null,
        is_active: formData.get('is_active') === 'on',
    };

    await requestJson(`${apiBase}/customers`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });

    closeCreateCustomerModal();
    form.reset();
    await loadCustomersUI();
}

async function submitEditCustomerForm(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = formData.get('customer_id');
    const payload = {
        name: formData.get('name'),
        phone: formData.get('phone'),
        email: formData.get('email') || null,
        address: formData.get('address') || null,
        preferences_notes: formData.get('preferences_notes') || null,
        is_active: formData.get('is_active') === 'on',
    };

    await requestJson(`${apiBase}/customers/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });

    closeEditCustomerModal();
    await loadCustomersUI();
}

async function deleteCustomer(id) {
    if (!confirm('Hapus customer ini?')) {
        return;
    }
    await requestJson(`${apiBase}/customers/${id}`, { method: 'DELETE' });
    await loadCustomersUI();
}

document.getElementById('create-customer-form').addEventListener('submit', submitCreateCustomerForm);
document.getElementById('edit-customer-form').addEventListener('submit', submitEditCustomerForm);

loadCustomersUI();
</script>
@endpush
