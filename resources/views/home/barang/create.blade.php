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
                                    <h5 class="card-header">Tambah Data Barang</h5>
                                    <div class="card-body p-3">
                                        <div class="container-fluid">
                                        <div class="table-responsive mt-3">

                                            <form action="{{ route('barang.store') }}" method="post" enctype="multipart/form-data" autocomplete="off">
                                            @csrf

                                                <div class="mb-3">
                                                    <label for="nama_barang" class="form-label">Nama Baju</label>
                                                    <input type="text" class="form-control" name="nama_barang" value="{{ old('nama_barang') }}" required>
                                                    @error('nama_barang')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                                                                <div class="mb-3">
                                                    <label for="harga_barang" class="form-label">Harga Baju</label>
                                                    <input type="number" class="form-control" name="harga_barang" value="{{ old('harga_barang') }}" required>
                                                    @error('harga_barang')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                                                                <div class="mb-3">
                                                    <label for="satuan" class="form-label">Satuan</label>
                                                    <input type="text" class="form-control" name="satuan" value="{{ old('satuan') }}" required>
                                                    @error('satuan')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                                                                                                                <div class="mb-3">
                                                    <label for="stok" class="form-label">Stok</label>
                                                    <input type="number" class="form-control" name="stok" value="{{ old('stok') }}" required>
                                                    @error('stok')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                                                                                                                <div class="mb-3">
                                                    <label for="photo" class="form-label">photo</label>
                                                    <input type="file" class="form-control" name="photo" value="{{ old('photo') }}" required>
                                                    @error('photo')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>


                                                <button type="submit" class="btn btn-sm btn-primary ">Submit</button>
                                            </form>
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