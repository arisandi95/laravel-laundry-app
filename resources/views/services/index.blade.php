@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Services</h1>
        <p class="text-gray-600">Daftar layanan laundry</p>
    </div>
    <button onclick="openCreateServiceModal()" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700">Tambah Layanan</button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody id="services-table-body" class="divide-y divide-gray-200">
                <tr><td colspan="3" class="px-4 py-4 text-center text-gray-500">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div id="create-service-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-xl mx-4">
        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Tambah Layanan</h3>
            <button onclick="closeCreateServiceModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <form id="create-service-form" class="p-4 grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                <input type="text" name="name" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe Unit</label>
                <select name="unit_type" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
                    <option value="kilo">Kilo</option>
                    <option value="pcs">Pcs</option>
                    <option value="set">Set</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="category" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
                    <option value="cuci">Cuci</option>
                    <option value="setrika">Setrika</option>
                    <option value="komplit">Komplit</option>
                    <option value="express">Express</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Harga / Unit</label>
                <input type="number" name="unit_price" min="0" step="0.01" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div class="text-right">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="edit-service-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-xl mx-4">
        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Ubah Layanan</h3>
            <button onclick="closeEditServiceModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <form id="edit-service-form" class="p-4 grid grid-cols-1 gap-4">
            <input type="hidden" name="service_id" id="edit-service-id">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                <input type="text" name="name" id="edit-service-name" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe Unit</label>
                <select name="unit_type" id="edit-service-unit-type" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
                    <option value="kilo">Kilo</option>
                    <option value="pcs">Pcs</option>
                    <option value="set">Set</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="category" id="edit-service-category" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
                    <option value="cuci">Cuci</option>
                    <option value="setrika">Setrika</option>
                    <option value="komplit">Komplit</option>
                    <option value="express">Express</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Harga / Unit</label>
                <input type="number" name="unit_price" id="edit-service-unit-price" min="0" step="0.01" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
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
let servicesData = [];

function openCreateServiceModal() {
    document.getElementById('create-service-modal').classList.remove('hidden');
}

function closeCreateServiceModal() {
    document.getElementById('create-service-modal').classList.add('hidden');
}

function closeEditServiceModal() {
    document.getElementById('edit-service-modal').classList.add('hidden');
}

async function requestJson(url, options = {}) {
    options.credentials = 'include';
    options.headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        ...(options.headers || {}),
    };
    const res = await fetch(url, options);
    if (!res.ok) {
        const error = await res.json().catch(() => ({}));
        throw new Error(error.message || 'Request failed');
    }
    if (res.status === 204) {
        return null;
    }
    return res.json().catch(() => null);
}

async function loadServicesUI() {
    servicesData = await requestJson(`${apiBase}/services`);
    const tbody = document.getElementById('services-table-body');
    if (!servicesData.length) {
        tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada layanan</td></tr>';
        return;
    }
    tbody.innerHTML = servicesData.map(s => `
        <tr>
            <td class="px-4 py-2 text-sm text-gray-800">${s.name}</td>
            <td class="px-4 py-2 text-sm text-gray-800">${s.unit_type}</td>
            <td class="px-4 py-2 text-sm text-gray-800">Rp ${Number(s.unit_price).toLocaleString('id-ID')}</td>
            <td class="px-4 py-2 text-sm text-gray-800 space-x-2">
                <button type="button" onclick="openEditServiceModal(${s.id})" class="px-2 py-1 rounded bg-yellow-100 text-yellow-800 hover:bg-yellow-200">Edit</button>
                <button type="button" onclick="deleteService(${s.id})" class="px-2 py-1 rounded bg-red-100 text-red-800 hover:bg-red-200">Hapus</button>
            </td>
        </tr>
    `).join('');
}

function openEditServiceModal(serviceId) {
    const service = servicesData.find(s => s.id === serviceId);
    if (!service) return;
    document.getElementById('edit-service-id').value = service.id;
    document.getElementById('edit-service-name').value = service.name;
    document.getElementById('edit-service-unit-type').value = service.unit_type;
    document.getElementById('edit-service-category').value = service.category;
    document.getElementById('edit-service-unit-price').value = service.unit_price;
    document.getElementById('edit-service-modal').classList.remove('hidden');
}

async function submitCreateServiceForm(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const payload = {
        name: formData.get('name'),
        unit_type: formData.get('unit_type'),
        category: formData.get('category'),
        unit_price: parseFloat(formData.get('unit_price')),
    };

    await requestJson(`${apiBase}/services`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });

    closeCreateServiceModal();
    form.reset();
    await loadServicesUI();
}

async function submitEditServiceForm(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = formData.get('service_id');
    const payload = {
        name: formData.get('name'),
        unit_type: formData.get('unit_type'),
        category: formData.get('category'),
        unit_price: parseFloat(formData.get('unit_price')),
    };

    await requestJson(`${apiBase}/services/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });

    closeEditServiceModal();
    form.reset();
    await loadServicesUI();
}

async function deleteService(id) {
    if (!confirm('Hapus layanan ini?')) {
        return;
    }
    try {
        await requestJson(`${apiBase}/services/${id}`, { method: 'DELETE' });
        await loadServicesUI();
    } catch (error) {
        console.error('Delete service failed:', error);
        alert('Gagal menghapus layanan: ' + (error.message || 'Periksa konsol untuk detail.'));
    }
}

document.getElementById('create-service-form').addEventListener('submit', submitCreateServiceForm);
document.getElementById('edit-service-form').addEventListener('submit', submitEditServiceForm);

loadServicesUI();
</script>
@endpush
