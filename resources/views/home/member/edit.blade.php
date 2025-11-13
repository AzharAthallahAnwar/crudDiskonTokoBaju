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
                                    <h5 class="card-header">Ubah Data Member</h5>
                                    <div class="card-body p-3">
                                        <div class="container-fluid">
                                        <div class="table-responsive mt-3">

                                            <form action="{{ route('member.update', $member->id_member) }}" method="post" enctype="multipart/form-data" autocomplete="off">
                                            @csrf
                                            @method('put')

                                                <div class="mb-3">
                                                    <label for="nama_member" class="form-label">Nama member</label>
                                                    <input type="text" class="form-control" name="nama" value="{{ $member->nama }}" required>
                                                    @error('nama')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="no_tlp" class="form-label">No Telepon</label>
                                                    <input type="text" class="form-control" name="no_tlp" value="{{ $member->no_tlp }}" required>
                                                    @error('no_tlp')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="tgl_daftar" class="form-label">Tanggal Daftar</label>
                                                    <input type="date" class="form-control" name="tgl_daftar" value="{{ $member->tgl_daftar }}" required>
                                                    @error('tgl_daftar')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select name="status" id="status" class="form-control">
                                                    <option value="">Pilih Status</option>
                                                    <option value="aktif" {{ old('status', $member->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                        <option value="tidak" {{ old('status', $member->status) == 'tidak' ? 'selected' : '' }}>Non Aktif</option>
                                                    </select>
                                                    @error('status')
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