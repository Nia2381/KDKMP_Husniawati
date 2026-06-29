@extends('layouts.app')

@section('content')

<h2>Dashboard KDKMP</h2>

<div class="row mt-4">

    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Total Simpanan</h5>
                <h3>Rp150.000.000</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5>Total Pinjaman</h5>
                <h3>Rp85.000.000</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>Jumlah Anggota</h5>
                <h3>120 Orang</h3>
            </div>
        </div>
    </div>

</div>

<div class="card mt-4 shadow">

    <div class="card-body">

        <h3>Selamat Datang</h3>

        <p>
            Website Unit Simpan Pinjam KDKMP digunakan untuk memberikan
            informasi mengenai simpanan, pinjaman, serta pengajuan pinjaman
            anggota secara cepat dan mudah.
        </p>

    </div>

</div>

@endsection