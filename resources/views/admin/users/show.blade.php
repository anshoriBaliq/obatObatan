@extends('layouts.admin')

@section('title', 'Detail User - Admin')
@section('breadcrumb', 'Detail User')

@section('content')

<div class="max-w-3xl mx-auto">
    <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">👤 Detail User</h1>
                <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline">
                    ← Kembali ke Daftar User
                </a>
            </div>

            <!-- User Info Card -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Nama</p>
                        <p class="text-gray-900 text-lg">{{ $user->name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Email</p>
                        <p class="text-gray-900 text-lg">{{ $user->email }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Role</p>
                        <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full
                            {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $user->role === 'kasir' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $user->role === 'customer' ? 'bg-purple-100 text-purple-800' : '' }}
                        ">
                            {{ strtoupper($user->role) }}
                        </span>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Terdaftar Sejak</p>
                        <p class="text-gray-900 text-lg">{{ $user->created_at->format('d F Y, H:i') }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Terakhir Diupdate</p>
                        <p class="text-gray-900 text-lg">{{ $user->updated_at->format('d F Y, H:i') }}</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex space-x-4">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        ✏️ Edit User
                    </a>

                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            🗑️ Hapus User
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>

@endsection