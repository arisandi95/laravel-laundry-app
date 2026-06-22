@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="mb-6 flex justify-between items-center">
  <div>
    <h1 class="text-2xl font-bold text-gray-900">Manajemen User</h1>
    <p class="text-gray-600">Daftar akun pengguna sistem</p>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
  <div class="p-4">
    <div class="flex justify-between items-center mb-4">
      <input type="text" id="search" placeholder="Cari nama/email..." class="border border-gray-300 rounded-md py-2 px-3 w-64">
      <button onclick="openCreateModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Tambah User</button>
    </div>
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody id="users-table-body" class="divide-y divide-gray-200">
          <tr><td colspan="6" class="px-4 py-4 text-center text-gray-500">Memuat data...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Create User Modal -->
<div id="create-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
    <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
      <h3 class="font-semibold text-gray-800">Tambah User</h3>
      <button onclick="closeCreateModal()" class="text-gray-500 hover:text-gray-700">✕</button>
    </div>
    <form id="create-user-form" class="p-4 space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" name="name" required class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" required class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Role</label>
        <select name="role" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Telepon</label>
        <input type="text" name="phone" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Kata Sandi</label>
        <input type="password" name="password" required class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" required class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
      </div>
      <div class="text-right">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit User Modal -->
<div id="edit-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
    <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
      <h3 class="font-semibold text-gray-800">Edit User</h3>
      <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700">✕</button>
    </div>
    <form id="edit-user-form" class="p-4 space-y-4">
      <input type="hidden" name="id" id="edit-user-id">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" name="name" id="edit-name" required class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="edit-email" required class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Role</label>
        <select name="role" id="edit-role" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Telepon</label>
        <input type="text" name="phone" id="edit-phone" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Status Aktif</label>
        <select name="is_active" id="edit-is_active" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
          <option value="1">Aktif</option>
          <option value="0">Nonaktif</option>
        </select>
      </div>
      <div class="text-right">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
    <div class="px-4 py-3 border-b border-gray-200">
      <h3 class="font-semibold text-gray-800">Konfirmasi Hapus User</h3>
    </div>
    <div class="p-4">
      <p class="text-gray-700">Apakah Anda yakin ingin menghapus user ini? Aksi ini tidak dapat dibatalkan.</p>
      <input type="hidden" id="delete-user-id">
      <div class="mt-4 flex justify-end space-x-2">
        <button onclick="closeDeleteModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</button>
        <button onclick="confirmDeleteUser()" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Hapus</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const token = localStorage.getItem('token');
const api = '/api';

function openCreateModal() { document.getElementById('create-modal').classList.remove('hidden'); }
function closeCreateModal() { document.getElementById('create-modal').classList.add('hidden'); }

function openEditModal(user) {
  document.getElementById('edit-user-id').value = user.id;
  document.getElementById('edit-name').value = user.name;
  document.getElementById('edit-email').value = user.email;
  document.getElementById('edit-role').value = user.role;
  document.getElementById('edit-phone').value = user.phone ?? '';
  document.getElementById('edit-is_active').value = user.is_active ? '1' : '0';
  document.getElementById('edit-modal').classList.remove('hidden');
}

function closeEditModal() { document.getElementById('edit-modal').classList.add('hidden'); }

function openDeleteModal(id) {
  document.getElementById('delete-user-id').value = id;
  document.getElementById('delete-modal').classList.remove('hidden');
}

function closeDeleteModal() { document.getElementById('delete-modal').classList.add('hidden'); }

async function loadUsers() {
  const q = document.getElementById('search').value;
  const url = q ? `${api}/users?q=${encodeURIComponent(q)}` : `${api}/users`;
  const res = await fetch(url, { headers: { 'Authorization': `Bearer ${token}` }});
  const data = await res.json();
  const tbody = document.getElementById('users-table-body');

  if (!data.data || !data.data.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-4 text-center text-gray-500">Tidak ada user</td></tr>';
    return;
  }

  tbody.innerHTML = data.data.map(u => `
    <tr>
      <td class="px-4 py-2 text-sm text-gray-800">${u.name}</td>
      <td class="px-4 py-2 text-sm text-gray-800">${u.email}</td>
      <td class="px-4 py-2 text-sm text-gray-800">${u.role}</td>
      <td class="px-4 py-2 text-sm text-gray-800">${u.phone ?? ''}</td>
      <td class="px-4 py-2 text-sm"><span class="px-2 py-1 rounded text-xs ${u.is_active ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800'}">${u.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
      <td class="px-4 py-2 text-sm">
        <button data-action="edit" data-id="${u.id}" class="text-indigo-600 hover:underline mr-2">Edit</button>
        <button data-action="delete" data-id="${u.id}" class="text-red-600 hover:underline">Hapus</button>
      </td>
    </tr>
  `).join('');
}

document.getElementById('create-user-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const formData = new FormData(e.target);
  const payload = Object.fromEntries(formData.entries());
  try {
    const res = await fetch(`${api}/users`, {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    if (!res.ok) throw new Error('Gagal menambahkan user');
    closeCreateModal();
    e.target.reset();
    loadUsers();
  } catch (err) { alert(err.message); }
});

document.getElementById('edit-user-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.getElementById('edit-user-id').value;
  const formData = new FormData(e.target);
  const payload = Object.fromEntries(formData.entries());
  try {
    const res = await fetch(`${api}/users/${id}`, {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'X-HTTP-Method-Override': 'PUT' },
      body: JSON.stringify(payload)
    });
    if (!res.ok) throw new Error('Gagal memperbarui user');
    closeEditModal();
    loadUsers();
  } catch (err) { alert(err.message); }
});

async function confirmDeleteUser() {
  const id = document.getElementById('delete-user-id').value;
  try {
    const res = await fetch(`${api}/users/${id}`, {
      method: 'DELETE',
      headers: { 'Authorization': `Bearer ${token}` }
    });
    if (!res.ok) throw new Error('Gagal menghapus user');
    closeDeleteModal();
    loadUsers();
  } catch (err) { alert(err.message); }
}

document.getElementById('search').addEventListener('input', loadUsers);
document.getElementById('users-table-body').addEventListener('click', (e) => {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const action = btn.getAttribute('data-action');
  const id = btn.getAttribute('data-id');
  if (action === 'edit') {
    const row = btn.closest('tr');
    const cols = row.querySelectorAll('td');
    const user = {
      id: Number(id),
      name: cols[0].textContent.trim(),
      email: cols[1].textContent.trim(),
      role: cols[2].textContent.trim(),
      phone: cols[3].textContent.trim(),
      is_active: cols[4].textContent.trim() === 'Aktif' ? 1 : 0,
    };
    openEditModal(user);
  }
  if (action === 'delete') openDeleteModal(id);
});

loadUsers();
</script>
@endpush