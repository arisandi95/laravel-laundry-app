@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600">Ringkasan aktivitas laundry Anda</p>
</div>

@php $isAdmin = auth()->user()?->role === 'admin'; @endphp
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ $isAdmin ? '4' : '3' }} gap-4 mb-8">
    @if($isAdmin)
        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm">Total Pendapatan</div>
            <div class="text-2xl font-bold text-indigo-600" id="total-revenue">Rp 0</div>
        </div>
    @endif
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <div class="text-gray-500 text-sm">Order Aktif</div>
        <div class="text-2xl font-bold text-yellow-600" id="active-orders">0</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <div class="text-gray-500 text-sm">Order Selesai</div>
        <div class="text-2xl font-bold text-green-600" id="completed-orders">0</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <div class="text-gray-500 text-sm">Pelanggan</div>
        <div class="text-2xl font-bold text-blue-600" id="total-customers">0</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
        <h2 class="font-semibold text-gray-800">Order Terbaru</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">No. Order</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
        @if($isAdmin)
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
        @endif
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
    </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="orders-table-body">
                <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">Memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const api = '/api';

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

    let dashboardOrders = null;

    function formatCurrency(amount) {
        return `Rp ${Number(amount || 0).toLocaleString('id-ID')}`;
    }

    function isActiveOrder(order) {
        return ['baru', 'diproses', 'siap_diambil', 'sedang_diantar'].includes(order.status);
    }

    const isAdmin = {{ auth()->user()?->role === 'admin' ? 'true' : 'false' }};

    async function loadDashboard() {
        const [orders, customers] = await Promise.all([
            requestJson(`${api}/orders`),
            requestJson(`${api}/customers`),
        ]);

        dashboardOrders = orders || [];

        const totalRevenue = dashboardOrders.reduce((sum, order) => sum + Number(order.total_amount || 0), 0);
        const activeOrders = dashboardOrders.filter(isActiveOrder).length;
        const completedOrders = dashboardOrders.filter(order => order.status === 'selesai').length;
        const totalCustomers = (customers || []).length;

        document.getElementById('total-revenue').textContent = formatCurrency(totalRevenue);
        document.getElementById('active-orders').textContent = activeOrders;
        document.getElementById('completed-orders').textContent = completedOrders;
        document.getElementById('total-customers').textContent = totalCustomers;
    }

    async function loadOrders() {
        const data = dashboardOrders ?? await requestJson(`${api}/orders`);
        const tbody = document.getElementById('orders-table-body');
        if (!data?.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada order</td></tr>';
            return;
        }
        tbody.innerHTML = data.slice(0, 10).map(order => `
            <tr>
                <td class="px-4 py-2 text-sm text-gray-800">${order.order_number ?? ('#'+order.id)}</td>
                <td class="px-4 py-2 text-sm text-gray-800">${order.customer?.name ?? 'N/A'}</td>
                <td class="px-4 py-2 text-sm"><span class="px-2 py-1 rounded text-xs ${statusColor(order.status)}">${order.status}</span></td>
                ${isAdmin ? `<td class="px-4 py-2 text-sm text-gray-800">Rp ${Number(order.total_amount).toLocaleString('id-ID')}</td>` : ''}
                <td class="px-4 py-2 text-sm text-gray-800">${order.order_date ?? ''}</td>
            </tr>
        `).join('');
    }

    function statusColor(status) {
        const map = {
            'baru': 'bg-gray-200 text-gray-800',
            'diproses': 'bg-yellow-200 text-yellow-800',
            'siap_diambil': 'bg-blue-200 text-blue-800',
            'sedang_diantar': 'bg-purple-200 text-purple-800',
            'selesai': 'bg-green-200 text-green-800',
            'dibatalkan': 'bg-red-200 text-red-800'
        };
        return map[status] || 'bg-gray-100 text-gray-800';
    }

    loadDashboard();
    loadOrders();
});
</script>
@endpush