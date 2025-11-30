<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Peserta</title>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800;900&display=swap"
        rel="stylesheet">


    <style>
        body {
            background: #eef2ff;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: 'Nunito', sans-serif;
        }

        /* HEADER */
        .header-top {
            background: linear-gradient(50deg, #01793A, #50ba59);
            background-repeat: no-repeat;
            background-position: left;
            background-size: cover !important;
            height: 90px;
            width: 100%;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-left: 40px;
            padding-right: 40px;
        }

        .header-left,
        .header-right {
            display: flex;
            align-items: center;
        }

        .header-left img {
            height: 70px;
            margin-right: 12px;
        }

        .header-left div b {
            font-size: 20px;
        }

        .header-right {
            margin-left: auto;
            text-align: right;
        }

        #formContent {
            position: fixed;
            top: -80px;
            right: 550px;
            left: 270px;
            width: 1000px;
            border-radius: 14px;
            padding: 30px 35px;
        }

        

        .fadeInDown {
            animation: fadeInDown 1s both;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translate3d(0, -30%, 0);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }
    </style>

</head>

<body>

    <!-- ================= HEADER ================= -->
    <div class="header-top">
        <div class="header-left">
            <img src="{{ asset('logo.png') }}" alt="Logo">
            <div>
                <b>TestSkansev</b><br>
                <small>APLIKASI UJIAN SMKN 7 PEKANBARU</small>
            </div>
        </div>

        <div class="header-right">
            <div style="margin-right:10px;">
                <small>P130100230 - PESERTA TKA</small>
            </div>
            <div class="px-2 py-1" style="background:#01793A;border-radius:3px;color:#50BA59">
                <i class="fa fa-graduation-cap fa-flip-horizontal"></i>
            </div>
        </div>
    </div>

    <!-- ================= HALAMAN UJIAN ================= -->
        <div id="formContent" class="fadeInDown">

    <div class="container-fluid" style="margin-top:120px;">

        <div class="mx-auto" style="max-width:1250px;">

            <!-- CARD PUTIH BESAR -->
            <div style="
            background:#fff;
            border-radius:14px;
            padding:35px 45px;
            box-shadow:0 3px 12px #50ba59;
            min-height:550px;
        ">

                <!-- BAR ATAS -->
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">

                    <div style="font-size:22px; font-weight:700;">
                        Soal nomor 1
                    </div>

                    <div style="display:flex; align-items:center;">

                        <!-- Tombol Informasi Soal -->
                        <button style="
                    background:#ffffff;
                    border:2px solid #50ba59;
                    color:#50ba59;
                    font-weight:600;
                    padding:8px 22px;
                    border-radius:20px;
                    margin-right:10px;
                    font-size:14px;
                ">
                            INFORMASI SOAL
                        </button>

                        <!-- Timer -->
                        <div style="
                    border:2px solid #50ba59;
                    border-radius:20px;
                    padding:8px 20px;
                    font-size:14px;
                    margin-right:10px;
                    font-weight:600;
                    color:#50ba59;
                    background:white;
                ">
                            Sisa Waktu : 00:13:58
                        </div>

                        <!-- Tombol Daftar Soal -->
                        <button style="
                    background:#50ba59;
                    border:none;
                    color:white;
                    font-weight:600;
                    padding:8px 22px;
                    border-radius:20px;
                    font-size:14px;
                ">
                            Daftar Soal <i class="fa fa-list ml-1"></i>
                        </button>

                    </div>
                </div>

                <!-- JUDUL MAPEL -->
                <div style="
                text-align:right;
                font-weight:700;
                font-size:15px;
                margin-bottom:20px;
            ">
                    Matematika Tingkat Lanjut
                </div>

                <!-- AREA ISI -->
                <div class="row">

                    <!-- LEFT (SOAL) -->
                    <div class="col-md-7" style="padding-right:35px;">

                        <div style="min-height:330px; font-size:17px;">
                            Diketahui matriks
                            \( P = \begin{pmatrix} 1 & 2 \\ -1 & -4 \end{pmatrix} \)
                            dan
                            \( Q = \begin{pmatrix} 2 & 5 \\ -1 & 2 \end{pmatrix} \).
                            <br><br>
                            Determinan (P + Q) adalah ....
                        </div>
                    </div>

                    <!-- GARIS PUTUS-PUTUS PEMBATAS -->
                    <div class="col-md-1" style="display:flex; justify-content:center;">
                        <div style="
                        border-left:1px solid  #d0d0d0;
                        height:330px;
                    ">
                    </div>
                </div>

                    <!-- RIGHT (PILIHAN JAWABAN) -->
                    <div class="col-md-4" style="padding-left:25px;">

                        <div style="font-size:17px; line-height:34px;">
                            <label><input type="radio" name="jawaban" style="margin-right:10px;"> 9</label><br>
                            <label><input type="radio" name="jawaban" style="margin-right:10px;"> 8</label><br>
                            <label><input type="radio" name="jawaban" style="margin-right:10px;"> 5</label><br>
                            <label><input type="radio" name="jawaban" style="margin-right:10px;"> -8</label><br>
                            <label><input type="radio" name="jawaban" style="margin-right:10px;"> -20</label>
                        </div>
                    </div>
                </div>
                <hr style="margin-top:40px;">

                <!-- BUTTONS BAWAH -->
                <div class="text-center mt-4">

                    <!-- Soal Sebelumnya -->
                    <button style="
                    background:#e74c3c;
                    border:none;
                    color:white;
                    font-weight:700;
                    border-radius:25px;
                    padding:10px 35px;
                    margin:0 8px;
                     ">
                        <i class="fa fa-arrow-left"></i> Soal sebelumnya
                    </button>

                    <!-- Ragu-ragu -->
                    <button style="
                    background:#f7b500;
                    border:none;
                    color:white;
                    font-weight:700;
                    border-radius:25px;
                    padding:10px 35px;
                    margin:0 8px;
                     ">
                        Ragu-ragu
                    </button>

                    <!-- Soal Berikutnya -->
                    <button style="
                    background:#50ba59;
                    border:none;
                    color:white;
                    font-weight:700;
                    border-radius:25px;
                    padding:10px 35px;
                    margin:0 8px;
                     ">
                        Soal berikutnya <i class="fa fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
        </div>

</body>

</html>