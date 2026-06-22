<div id="edit-user-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-20">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-xl mx-4">
        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Ubah User</h3>
            <button onclick="closeEditUserModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <form id="edit-user-form" class="p-4 grid grid-cols-1 gap-4">
            <input type="hidden" name="user_id" id="edit-user-id">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name" id="edit-user-name" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="edit-user-email" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Password (biarkan kosong jika tidak berubah)</label>
                <input type="password" name="password" id="edit-user-password" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Role</label>
                <select name="role" id="edit-user-role" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Telepon</label>
                    <input type="text" name="phone" id="edit-user-phone" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <input type="text" name="address" id="edit-user-address" class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="edit-user-active" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <label for="edit-user-active" class="text-sm text-gray-700">Aktif</label>
            </div>
            <div class="text-right">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update</button>
            </div>
        </form>
    </div>
</div>
