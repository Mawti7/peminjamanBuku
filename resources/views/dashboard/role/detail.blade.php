@extends('dashboard.layouts.main')

@section('title')
    Dashboard Admin | Detail Hak Akses
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Detail Hak Akses</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('role.index') }}">Hak Akses</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">Detail</a></li>
            </ul>
        </div>
    </div>

    <div class="space-y-4 text-[15px] min-w-[300px] w-full rounded-xl mt-5 bg-gray-50 p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-600">Hak Akses</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-gray-800">{{ $role->role }}</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-600">Dibuat Pada</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-gray-800">{{ $role->created_at }}</span>
        </div>

        <div class="pt-4 mt-4">
            <h3 class="font-semibold text-gray-700 mb-3">User dengan Role Ini ({{ $role->users->count() }})</h3>
            <div class="flex flex-wrap gap-3">
                @forelse($role->users as $user)
                    <a href="{{ route('user.show', $user->id_user) }}" class="group flex gap-2 items-center bg-white hover:bg-blue-50 border border-gray-200 hover:border-blue-300 transition rounded-full px-3 py-1.5 cursor-pointer">
                        <img src="{{ $user->profil ? asset('storage/image/profil/' . $user->profil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->nama) . '&background=random&length=2' }}"
                             class="size-6 rounded-full object-cover"
                             alt="{{ $user->nama }}">
                        <span class="text-sm font-medium group-hover:text-blue-600 group-hover:underline transition">
                            {{ Str::limit($user->nama, 20) }}
                        </span>
                    </a>
                @empty
                    <p class="text-gray-500 italic">Belum ada user dengan role ini</p>
                @endforelse
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 mt-4">
            <a href="{{ route('role.edit', $role) }}" class="rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                <i class='bx bxs-pencil'></i> Edit
            </a>
            <form action="{{ route('role.destroy', $role) }}" method="POST">
                @method('DELETE')
                @csrf
                <button id="btn-delete" data-pesan='Apakah Anda Yakin Ingin Menghapus Data Ini' type="submit" class="rounded-lg bg-red-500 px-5 py-2 text-sm font-medium text-white hover:bg-red-600 flex items-center gap-2">
                    <i class='bx bxs-trash'></i> Hapus
                </button>
            </form>
        </div>
    </div>

@endsection