@extends('layout.main')

@section('title', 'Beranda')

@section('content')
    <style>
        body {
            background: url('https://t3.ftcdn.net/jpg/05/74/70/60/360_F_574706059_s4gBUvmVNHeD0XYkVra822kli7NbWsgt.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }
        .content-container {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 82vh;
        }
        .input-box {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            text-align: center;
        }
        .input-box h1 {
            margin-bottom: 15px;
            color: #333;
        }
        .input-box .form-control {
            border-radius: 5px;
        }
        .btn-primary {
            width: 100%;
            border-radius: 5px;
        }
    </style>

    <div class="overlay"></div>
    <div class="content-container">
        <div class="input-box">
            <h1>Input Kunjungan</h1>
            <p class="lead text-muted">Silakan masukkan nomor keanggotaan Anda.</p>
            <form action="{{ route('pengunjung.store') }}" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="number" class="form-control" placeholder="Masukkan nomor anggota" name="nomorAnggota" autofocus>
                </div>
                <button class="btn btn-primary" type="submit">Konfirmasi</button>
            </form>

            <!-- Alert Message -->
            @if (session()->has('danger'))
            <div class="alert alert-danger alert-dismissible mt-3">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h6 class="mb-0"><i class="icon fas fa-ban"></i>
                    {{ session()->get('danger') }}
                </h6>
            </div>
            @endif
            @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible mt-3">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h6 class="mb-0"><i class="icon fas fa-check"></i> {{ session()->get('success') }}</h6>
            </div>
            @endif
        </div>
    </div>
@endsection
