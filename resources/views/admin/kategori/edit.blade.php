@extends('layout.admin')

@section('title', 'Edit Kategori Menu')
@section('subtitle', 'Ubah nama kategori menu yang sudah ada')

@section('content')
    <div class="card p-4" style="max-width: 640px;">
        <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.kategori._form', ['tombolSimpan' => 'Perbarui Kategori'])
        </form>
    </div>
@endsection
