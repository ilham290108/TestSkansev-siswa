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

        /* ================= HEADER ================= */
        .header-top {
            background: linear-gradient(50deg, #01793A, #50ba59);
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

        /* ================= FORM CARD ================= */
        #formContent {
            position: fixed;
            top: 50px;
            right: 550px;
            width: 420px;
            background: #fff;
            border-radius: 14px;
            padding: 30px 35px;
            box-shadow: 0 35px 60px rgba(0, 0, 0, 0.25);
        }

        input[type=text],
        select {
            border: none;
            border-bottom: 1px solid #ddd;
            border-radius: 0px;
            background: transparent;
            font-size: 15px;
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


    <!-- ================= FORM MENGAMBANG ================= -->
    <div id="formContent" class="fadeInDown">

        <h4 class="mb-4">Konfirmasi Data Peserta</h4>

        <form action="{{ route('ujiansaya.konfirmasi.submit') }}" method="POST">
            @csrf

            <label><small><b>Kode NIK</b></small></label>
            <input type="text" class="w-100" value="P130100230" readonly>

            <label class="mt-2"><small><b>Nama Peserta</b></small></label>
            <input type="text" class="w-100" value="P130100230 - PESERTA TKA" readonly>

            <label class="mt-2"><small><b>Jenis Kelamin</b></small></label>
            <select class="form-control" name="jenis_kelamin">
                <option value="L">Laki-Laki</option>
                <option value="P">Perempuan</option>
            </select>

            <label class="mt-2"><small><b>Mata Ujian</b></small></label>
            <input type="text" class="w-100" value="Matematika" readonly>

            <label class="mt-2"><small><b>Nama Peserta</b></small></label>
            <input type="text" class="w-100" placeholder="Ketikkan Nama Peserta" name="nama_peserta">

            <label class="mt-3"><small><b>Tanggal Lahir</b></small></label>
            <div class="input-group mb-3">
                <select class="form-control" name="tgl">
                    <option value="">Hari</option>
                    @for($i = 1; $i <= 31; $i++)
                        <option>{{ sprintf('%02d', $i) }}</option>
                    @endfor
                </select>

                <select class="form-control" name="bulan">
                    <option value="">Bulan</option>
                    @foreach(['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>

                <select class="form-control" name="tahun">
                    <option value="">Tahun</option>
                    @for($i = 1990; $i <= 2025; $i++)
                        <option>{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <label><small class="text-success"><b>Token</b></small></label>
            <input type="text" class="w-100" placeholder="Ketikkan token" name="token">

            <button type="submit" class="btn btn-success btn-block mt-4">
                Submit
            </button>
        </form>

    </div>

</body>

</html>