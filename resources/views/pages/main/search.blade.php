@extends('layout.main')

@section('title', 'Hasil Pencarian')

@section('content')
    <style>
        body {
            background-color: #e0e0e0;
            font-family: 'Poppins', sans-serif;
        }
        .search-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://t3.ftcdn.net/jpg/05/74/70/60/360_F_574706059_s4gBUvmVNHeD0XYkVra822kli7NbWsgt.jpg') no-repeat center center;
            background-size: cover;
            padding: 80px 0;
            color: white;
            text-align: center;
        }
        .search-box {
            max-width: 600px;
            margin: auto;
        }
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            justify-items: center;
        }
        .book-item {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            width: 100%;
            max-width: 220px;
        }
        .book-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }
        .book-item img {
            border-radius: 10px;
            width: 150px;
            height: 220px;
            transition: transform 0.3s ease-in-out;
        }
        .book-item:hover img {
            transform: scale(1.1);
        }
        .btn-search {
            background-color: #ff6b6b;
            color: white;
            font-weight: bold;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn-search:hover {
            background-color: #ff4c4c;
        }
    </style>

    <!-- Search Book -->
    <section class="search-section">
        <div class="container">
            <h1 class="fw-bold">Cari Buku</h1>
            <p class="lead">Masukkan kata kunci dari judul atau pengarang buku.</p>
            <form action="{{ route('cari') }}" method="GET" class="search-box">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari buku" name="keyword" value="{{ request()->keyword }}">
                    <div class="input-group-append">
                        <button class="btn btn-search" type="submit">Cari</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Book List -->
    <section class="container py-5">
        <h4 class="text-center mb-4">Ditemukan <span class="text-danger fw-bold">{{ count($bookData) }}</span> hasil pencarian untuk <span class="text-danger fw-bold">"{{ request()->keyword }}"</span></h4>
        <div class="book-grid">
            @foreach ($bookData as $item)
                <div class="book-item">
                    <a href="{{ route('deskripsi', $item->id) }}" title="{{ $item->name }} - {{ $item->author }}">
                        <img src="{{ $item->cover_url != '' ? asset('storage/cover/'.$item->cover_url) : 'https://via.placeholder.com/150x220' }}" alt="{{ $item->title }}" class="img-thumbnail">
                    </a>
                    <h5 class="mt-3 fw-bold text-dark">{{ $item->name }}</h5>
                    <p class="text-muted mb-2">{{ $item->author }}</p>
                    <span class="badge {{ $item->status == 'Tersedia' ? 'bg-success' : 'bg-danger'}}">{{ $item->status }}</span>
                </div>
            @endforeach
        </div>
    </section>
@endsection
