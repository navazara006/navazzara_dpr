@extends('layout.admin')

@section('title', 'Tambah Menu Baru')
@section('subtitle', 'Tambahkan sajian masakan baru ke daftar menu Dapur Razka')

@section('content')
    <div class="card p-4">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.produk._form', ['tombolSimpan' => 'Simpan Menu Baru'])
        </form>
    </div>
@endsection
