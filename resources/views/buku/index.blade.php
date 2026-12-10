@extends('layouts.app')

@section('title', 'Data Buku')
@section('page-title', 'Daftar Koleksi Buku')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold text-dark mb-0">
            <i class="fas fa-list-ul text-primary mr-2"></i>Data Buku Perpustakaan
        </h3>
        <a href="{{ route('buku.create') }}" class="btn btn-indigo btn-sm ml-auto px-3 py-2">
            <i class="fas fa-plus mr-1"></i> Tambah Buku Baru
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabel-buku" class="table table-hover">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Tahun Terbit</th>
                        <th>Kategori</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($buku as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="font-weight-bold text-primary">{{ $item->kd_buku }}</span></td>
                        <td>{{ $item->judul_buku }}</td>
                        <td>{{ $item->tahun_terbit }}</td>
                        <td>
                            <span class="badge badge-pill px-3 py-2" style="background-color: #ccfbf1; color: #0f766e; font-size: 0.85rem;">
                                <i class="fas fa-tag mr-1"></i> {{ $item->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('buku.edit', $item->kd_buku) }}" class="btn btn-outline-warning btn-sm mr-1" style="border-radius: 6px;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('buku.destroy', $item->kd_buku) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 6px;">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabel-buku').DataTable({
            responsive: true,
            autoWidth: false
        });
    });
</script>
@endpush