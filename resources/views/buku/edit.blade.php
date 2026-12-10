@extends('layouts.app')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Data Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title font-weight-bold text-dark mb-0">
            <i class="fas fa-edit text-teal mr-2"></i>Form Edit Buku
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

        <form action="{{ route('buku.update', $buku->kd_buku) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kd_buku">Kode Buku</label>
                <input type="text" name="kd_buku" id="kd_buku" class="form-control" value="{{ old('kd_buku', $buku->kd_buku) }}" readonly>
            </div>

            <div class="form-group">
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" class="form-control" value="{{ old('judul_buku', $buku->judul_buku) }}" required>
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>
            </div>

            <div class="form-group">
                <label for="kd_kategori">Kategori</label>
                <select name="kd_kategori" id="kd_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->kd_kategori }}" {{ old('kd_kategori', $buku->kd_kategori) == $kat->kd_kategori ? 'selected' : '' }}>
                            {{ $kat->kd_kategori }} - {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-teal px-4">
                <i class="fas fa-check mr-1"></i> Update
            </button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary ml-1" style="border-radius: 8px;">Kembali</a>
        </form>
    </div>
</div>
@endsection