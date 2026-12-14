@extends('layout.main')

@section('title', 'Buku')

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
        .book-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
            max-width: 800px;
            margin: 50px auto;
            text-align: center;
        }
        .book-container h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .table th, .table td {
            padding: 12px;
            border-color: rgba(0, 0, 0, 0.1);
            text-align: left;
        }
        .table th {
            background: rgba(0, 0, 0, 0.1);
        }
        .badge-success {
            background-color: #28a745;
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
        }
        .badge-danger {
            background-color: #dc3545;
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
        }
        .img-thumbnail {
            width: 240px;
            height: 384px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease-in-out;
        }
        .img-thumbnail:hover {
            transform: scale(1.05);
        }
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
    </style>

    <div class="overlay"></div>
    <div class="container">
        <div class="book-container">
            <h1>{{ $bookData->name }}</h1>
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Pengarang</th>
                    <td>{{ $bookData->author }}</td>
                </tr>
                <tr>
                    <th>Penerbit</th>
                    <td>{{ $bookData->publisher }}</td>
                </tr>
                <tr>
                    <th>Tahun Terbit</th>
                    <td>{{ $bookData->year }}</td>
                </tr>
                <tr>
                    <th>Nomor Klasifikasi</th>
                    <td>{{ $bookData->isbn }}</td>
                </tr>
                <tr>
                    <th>Jenis Buku</th>
                    <td>{{ $bookData->type }}</td>
                </tr>
                <tr>
                    <th>Ketersediaan Buku</th>
                    <td>
                        <div class="badge {{ $bookData->status == 'Tersedia' ? 'badge-success' : 'badge-danger'}}">{{ $bookData->status }}</div>
                    </td>
                </tr>
                <tr>
                    <th>Sampul Buku</th>
                    <td>
                        <img src="{{ $bookData->cover_url != '' ? asset('storage/cover/'.$bookData->cover_url) : 'https://via.placeholder.com/240x384' }}" alt="{{ $bookData->title }}" class="img-thumbnail">
                    </td>
                </tr>
            </table>
            <a href="{{ url()->previous() }}" class="back-button">Kembali</a>
        </div>
    </div>
@endsection
