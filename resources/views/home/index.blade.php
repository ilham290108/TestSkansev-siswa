@extends('layouts.main')

@section('title', 'Home')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- HEADER -->
    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }

        .home-header {
            background: linear-gradient(10deg, #FFC107, #008f4c);
            border-radius: 25px;
            margin-top: 0;
            margin-bottom: 60px;
            padding: 40px 50px 80px 50px;
            color: #fff;
            position: relative;
            overflow: visible;
        }

        .home-header::before {
            content: "";
            position: absolute;
            top: -40px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.15);
            transform: rotate(45deg);
            border-radius: 30px;
        }

        .home-header h2 {
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 5px;
            position: relative;
            z-index: 2;
        }

        .home-header span {
            font-weight: 700;
        }

        .home-header p {
            font-weight: 500;
            font-size: 13px;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }

        .status-container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 2px 8px #9dffd17b;
            padding: 20px;
            margin-top: 40px;
            position: relative;
            z-index: 10;
            background: #9dffd17b;
        }

        .status-container h5 {
            font-weight: 900;
            color: #ffffff;
            font-size: 30px;
            margin-bottom: 5px;
            padding-left: 20px;
        }

        .card-ujian {
            background: linear-gradient(120deg, #00994e, #00b86b, #00994e);
            background-size: 250% 250%;
            border: none;
            border-radius: 10px;
            color: white;
            padding: 10px 12px;
            width: 190px;
            margin: 4px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            flex-shrink: 0;
            animation: gradientMove 6s ease infinite;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .card-ujian:hover {
            transform: scale(0.97);
            box-shadow: 0 0 10px 3px rgba(0, 255, 128, 0.5);
        }

        .card-ujian small {
            font-size: 11px;
            display: block;
            line-height: 1.4;
        }

        .countdown {
            background: #fff;
            color: #e02b2b;
            font-weight: 700;
            font-size: 11px;
            border-radius: 5px;
            padding: 2px 6px;
            display: inline-block;
            margin: 5px 0;
        }

        .status-badge {
            background: rgba(0, 60, 30, 0.85);
            color: #fff;
            border-radius: 5px;
            font-size: 10px;
            padding: 3px 6px;
            display: inline-block;
        }

        .ujian-scroll {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding: 8px;
            gap: 12px;
        }

        .ujian-scroll::-webkit-scrollbar {
            height: 5px;
        }

        .ujian-scroll::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 3px;
        }

        /* RINGKASAN + NOTIFIKASI */
        .dashboard-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            /* masing-masing 50% */
            gap: 25px;
            align-items: start;
            margin-top: -30px;
        }

        /* Responsif biar rapi di HP */
        @media (max-width: 992px) {
            .dashboard-section {
                grid-template-columns: 1fr;
                /* jadi 1 kolom di layar kecil */
            }
        }

        .ringkasan-container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 20px 30px;
        }

        .ringkasan-header h5 {
            font-weight: 700;
            color: #00994e;
            border-bottom: 3px solid #00994e;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .modern-card {
            position: relative;
            border-radius: 12px;
            background: linear-gradient(to top, #b7ffd7 20%, #ffffff 80%);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
            padding: 20px;
            transition: all 0.25s ease;
        }

        .modern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 153, 78, 0.25);
        }

        .modern-card .card-top {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
        }

        .modern-card .card-top i {
            font-size: 22px;
            color: #00994e;
        }

        .modern-card h6 {
            font-weight: 600;
            color: #00994e;
            font-size: 16px;
            margin: 0;
        }

        .modern-card .card-bottom {
            position: relative;
        }

        .modern-card p {
            font-weight: 700;
            font-size: 22px;
            color: #00994e;
            margin: 0;
        }

        .modern-card small {
            font-size: 12px;
            color: #555;
        }

        .modern-card .arrow {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #00994e;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: 0.3s;
        }

        .modern-card .arrow:hover {
            background: #00b65a;
        }

        .notifikasi-container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 0 20px 10px 20px;
            max-height: 250px;
            overflow-y: auto;
            position: relative;
        }

        .notifikasi-header {
            position: sticky;
            top: 0;
            background: #ffffff;
            z-index: 10;
            padding-top: 10px;
            padding-bottom: 8px;
        }

        .notifikasi-header h5 {
            font-weight: 700;
            color: #00994e;
            border-bottom: 3px solid #00994e;
            padding-bottom: 5px;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .notif-item {
            border-left: 4px solid #00a85a;
            background: #f7fff9;
            padding: 8px 12px;
            margin-bottom: 6px;
            border-radius: 8px;
        }

        .notif-item small {
            color: #777;
            display: block;
            font-size: 12px;
        }

        .notif-item p {
            margin: 0;
            font-size: 13px;
            font-weight: 500;
        }
    </style>

    <!-- HEADER BAGIAN ATAS -->
    <div class="home-header">
        <h2>Selamat Datang <span>Muhammad Febriansyah Ghazali!</span></h2>
        <p>Hidup Jokowi</p>

        <div class="status-container">
            <h5>Sedang Berlangsung</h5>
            <div class="ujian-scroll">
                @for ($i = 1; $i <= 7; $i++)
                    <div class="card-ujian">
                        <small><strong>UAS | Matematika XII</strong></small>
                        <small><i class="fa-regular fa-calendar"></i> 22/10/2025</small>
                        <small><i class="fa-regular fa-clock"></i> 09:30 - 11:30</small>
                        <div class="countdown">03 : 45 : 30</div>
                        <div class="status-badge">Belum dimulai</div>
                    </div>
                @endfor
            </div>
        </div>
    </div>


@endsection