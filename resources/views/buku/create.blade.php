@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku Baru')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title font-weight-bold text-dark mb-0">
            <i class="fas fa-plus-circle text-primary mr-2"></i>Form Tambah Buku
        </h3>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger" style="border-radius: 10px;">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('buku.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kd_buku">Kode Buku</label>
                <input type="text" name="kd_buku" id="kd_buku" class="form-control" value="{{ old('kd_buku') }}" placeholder="Contoh: B001" required>
            </div>

            <div class="form-group">
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" class="form-control" value="{{ old('judul_buku') }}" placeholder="Masukkan judul buku" required>
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="{{ old('tahun_terbit') }}" placeholder="Contoh: 2025" required>
            </div>

            <div class="form-group">
                <label for="kd_kategori">Kategori</label>
                <select name="kd_kategori" id="kd_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->kd_kategori }}" {{ old('kd_kategori') == $kat->kd_kategori ? 'selected' : '' }}>
                            {{ $kat->kd_kategori }} - {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-indigo px-4">
                <i class="fas fa-save mr-1"></i> Simpan
            </button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary ml-1" style="border-radius: 8px;">Kembali</a>
        </form>
    </div>
</div>
@endsection