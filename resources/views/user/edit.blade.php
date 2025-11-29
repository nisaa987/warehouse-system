@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width: 600px;">
    <h3>Edit User</h3>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}">
        </div>

        <div class="mb-3">
            <label>Password Baru (opsional)</label>
            <input type="password" name="password" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin" {{ (old('role', $user->role) == 'admin') ? 'selected' : '' }}>Admin</option>
                <option value="petugas" {{ (old('role', $user->role) == 'petugas') ? 'selected' : '' }}>Petugas</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Foto Profil</label><br>
            @if($user->foto)
                <img src="{{ asset('storage/foto_user/'.$user->foto) }}" alt="Foto Profil" width="70" height="70" style="border-radius:50%; object-fit:cover; margin-bottom:10px;">
            @else
                <img src="{{ asset('images/default-profile.png') }}" alt="Foto Default" width="70" height="70" style="border-radius:50%; object-fit:cover; margin-bottom:10px;">
            @endif
            <input type="file" name="foto" class="form-control mt-2" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
