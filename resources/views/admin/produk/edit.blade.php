@extends('layout.admin')

@section('title', 'Edit Data Menu')
@section('subtitle', 'Perbarui informasi, harga, porsi tersedia, atau foto menu')

@section('content')
    <div class="card p-4">
        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.produk._form', ['tombolSimpan' => 'Perbarui Menu'])
        </form>
    </div>
@endsection
