@extends('layouts.main')

@section('title', 'Ujian Saya')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #eafff2, #fff8e1, #ffeaea);

        }

        /* === HEADER SEARCH === */
        .ujian-header {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 25px 0 10px 0;
        }

        .search-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-section input {
            border: 1px solid #ccc;
            border-radius: 25px;
            padding: 8px 18px;
            width: 260px;
            outline: none;
            transition: 0.3s;
        }

        .search-section input:focus {
            border-color: #00a86b;
            box-shadow: 0 0 6px rgba(0, 168, 107, 0.3);
        }

        .search-section button {
            border: 1px solid #ccc;
            border-radius: 25px;
            background: white;
            padding: 7px 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .search-section button:hover {
            background: #e9ecef;
        }

        /* === SECTION TITLE === */
        .section-title {
            font-weight: 800;
            font-size: 18px;
            margin: 35px 0 10px 40px;
        }

        .title-green {
            color: #00994e;
        }

        .title-yellow {
            color: #f59e0b;
        }

        .title-red {
            color: #dc2626;
        }

        /* === WRAPPER === */
        .exam-wrapper {
            background: #eafff2;
            border-radius: 15px;
            padding: 20px 25px;
            margin: 0 40px 40px 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        /* === SCROLL CONTAINER === */
        .ujian-scroll {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding: 12px 5px;
            gap: 16px;
            scroll-behavior: smooth;
        }

        .ujian-scroll::-webkit-scrollbar {
            height: 7px;
        }

        .ujian-scroll::-webkit-scrollbar-thumb {
            background: #b5e8c7;
            border-radius: 10px;
        }

        /* === CARD UJIAN === */
        .card-ujian {
            flex: 0 0 auto;
            width: 210px;
            background: linear-gradient(135deg, #00994e, #00b86b);
            border-radius: 14px;
            color: white;
            padding: 14px 16px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
            transition: all 0.25s ease;
            position: relative;
        }

        .card-ujian:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0, 168, 107, 0.4);
        }

        .card-ujian small {
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
            line-height: 1.4;
        }

        .card-ujian strong {
            font-size: 13px;
        }

        .countdown {
            background: #fff;
            color: #e02b2b;
            font-weight: 700;
            font-size: 11px;
            border-radius: 6px;
            padding: 3px 8px;
            display: inline-block;
            margin: 8px 0 4px;
        }

        .status-badge {
            background: rgba(0, 60, 30, 0.85);
            color: #fff;
            border-radius: 6px;
            font-size: 10px;
            padding: 4px 7px;
            display: inline-block;
        }

        /* === ICON PANAH === */
        .arrow-btn {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: 0.3s;
        }

        .arrow-btn:hover {
            background: #fff;
            color: #00994e;
        }

        /* === VARIAN BACKGROUND === */
        .wrapper-green {
            background: #eafff2;
        }

        .wrapper-yellow {
            background: #fff8e1;
        }

        .wrapper-red {
            background: #ffeaea;
        }
    </style>

    <div class="ujian-header">
        <div class="search-section">
            <button><i class="fa-solid fa-rotate-right"></i> Reset</button>
            <input type="text" placeholder="Cari ujian...">
            <button><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
    </div>

    {{-- BERLANGSUNG --}}
    <h5 class="section-title title-green">Berlangsung</h5>
    <div class="exam-wrapper wrapper-green">
        <div class="ujian-scroll">
            @for ($i = 1; $i <= 6; $i++)
                <div class="card-ujian">
                    <small><strong>UAS | Matematika XII</strong></small>
                    <small><i class="fa-regular fa-calendar"></i> 27/08/2025</small>
                    <small><i class="fa-regular fa-clock"></i> 07:15 - 08:05</small>
                    <div class="countdown">00 : 27 : 56</div>
                    <div class="status-badge">Sedang berlangsung</div>
                    <div class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></div>
                </div>
            @endfor
        </div>
    </div>

    {{-- AKAN DATANG --}}
    <h5 class="section-title title-yellow">Akan Datang</h5>
    <div class="exam-wrapper wrapper-yellow">
        <div class="ujian-scroll">
            @for ($i = 1; $i <= 6; $i++)
                <div class="card-ujian">
                    <small><strong>UAS | Bahasa Inggris XI</strong></small>
                    <small><i class="fa-regular fa-calendar"></i> 30/08/2025</small>
                    <small><i class="fa-regular fa-clock"></i> 09:00 - 09:50</small>
                    <div class="countdown">02 : 15 : 00</div>
                    <div class="status-badge">Belum dimulai</div>
                    <a href="{{ route('ujiansaya.konfirmasi') }}" class="arrow-btn">
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            @endfor
        </div>
    </div>

    {{-- TELAH BERAKHIR --}}
    <h5 class="section-title title-red">Telah Berakhir</h5>
    <div class="exam-wrapper wrapper-red">
        <div class="ujian-scroll">
            @for ($i = 1; $i <= 6; $i++)
                <div class="card-ujian">
                    <small><strong>UAS | Fisika XII</strong></small>
                    <small><i class="fa-regular fa-calendar"></i> 21/08/2025</small>
                    <small><i class="fa-regular fa-clock"></i> 10:00 - 10:50</small>
                    <div class="countdown">Selesai</div>
                    <div class="status-badge">Telah berakhir</div>
                    <div class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></div>
                </div>
            @endfor
        </div>
    </div>
@endsection