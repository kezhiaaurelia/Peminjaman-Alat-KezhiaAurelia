<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>
    
    <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Nama User</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required autofocus>
        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
        <input type="text" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required autofocus>
        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
        <input type="text" name="password" value="{{ old('password', $user->password) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required autofocus>

        <label class="block text-sm font-medium text-gray-70a0 mb-2">Role</label>
            <select name="role" required class="w-full rounded border-gray-300 shadow-sm text-sm">
                <option value="">Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
                <option value="user">User</option>
            </select>
    </div>

    <div class="flex items-center gap-4">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md text-sm transition">
            Update Kategori
        </button>

        <a href="{{ route('admin.alat') }}"
           class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
            Batal
        </a>

    </div>
</x-app-layout>
</form>