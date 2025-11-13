@extends('layouts.master')

@section('content')
                    <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content ">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="page-header">
                                <h2 class="pageheader-title">E-commerce Dashboard Template </h2>
                                <p class="pageheader-text">Nulla euismod urna eros, sit amet scelerisque torton lectus vel mauris facilisis faucibus at enim quis massa lobortis rutrum.</p>
                                <div class="page-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">Dashboard</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">E-Commerce Dashboard Template</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="ecommerce-widget">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <h5 class="card-header">Tabel barang <a href="{{ route('barang.create') }}" class="btn btn-primary">Tambah Data barang</a></h5>
                                    <div class="card-body p-3">
                                        <div class="container-fluid">
                                        <div class="table-responsive mt-3">
                                            <table class="table" id="dataTable">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">#</th>
                                                        <th class="border-0">Kode Barang</th>
                                                        <th class="border-0">Nama Barang</th>
                                                        <th class="border-0">Harga Barang</th>
                                                        <th class="border-0">Satuan</th>
                                                        <th class="border-0">Stok</th>
                                                        <th class="border-0 text-center">Photo</th>
                                                        <th class="border-0 text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($barang as $b )
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $b->kd_barang }}</td>
                                                        <td>{{ $b->nama_barang}}</td>
                                                        <td>{{ $b->harga_barang }}</td>
                                                        <td>{{ $b->satuan }}</td>
                                                        <td>{{ $b->stok }}</td>
                                                        <td class="text-center">
                                                            @if ($b->photo)
                                                                <img src="{{ asset('storage/' . $b->photo) }}" alt="{{ $b->nama_barang }}" class="rounded m-r-10" width="100">
                                                                @else
                                                            <img src="{{ asset('assets/images/product-pic.jpg') }}" alt="gambar" class="rounded m-r-10" width="100">
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="{{ route('barang.edit', $b->kd_barang) }}" class="btn btn-sm btn-warning">Edit</a>
                                                            <form action="{{ route('barang.destroy', $b->kd_barang) }}" method="post" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger btn-delete" data-nama="{{ $b->nama_barang }}">Hapus</button>
                                                            </form>

                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
@endsection
