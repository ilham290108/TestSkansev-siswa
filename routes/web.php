<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.index', ['showSidebar' => false]);
})->name('home');


/* === HOME === */
//Bank Soal
Route::prefix('ujian/bank')->name('ujian.bank.')->group(function () {
    Route::get('/', function () {
        return view('ujian.bank.index', [
            'showSidebar' => true,
            'sidebarType' => 'ujian'
        ]);
    })->name('index');
});

//Jadwal ujian
Route::prefix('ujian/jadwal')->name('ujian.jadwal.')->group(function () {
    Route::get('/', function () {
        return view('ujian.jadwal.index', [
            'showSidebar' => true,
            'sidebarType' => 'ujian'
        ]);
    })->name('index');
});
// Data Akademik Kelas
Route::prefix('akademik/kelas')->name('akademik.kelas.')->group(function () {
    Route::get('/', function () {
        return view('akademik.kelas.index', [
            'showSidebar' => true,
            'sidebarType' => 'akademik'
        ]);
    })->name('index');
});

Route::prefix('ujiansaya')->name('ujiansaya.')->group(function () {
    Route::get('/', function () {
        return view('ujiansaya.index', [
            'showSidebar' => true,
            'sidebarType' => 'ujiansaya'
        ]);
    })->name('index');
});
Route::prefix('nilaisaya')->name('nilaisaya.')->group(function () {
    Route::get('/', function () {
        return view('nilaisaya.index', [
            'showSidebar' => true,
            'sidebarType' => 'nilaisaya'
        ]);
    })->name('index');
});
// Route::prefix('ujiansaya/halaman')->name('ujiansaya.konfirmasi.')->group(function () {
//     Route::get('/', function () {
//         return view('ujiansaya.halaman', [
//             'showSidebar' => false,
//             'sidebarType' => 'halaman'
//         ]);
//     })->name('index');
// });


Route::get('ujiansaya/konfirmasi', function () {
    return view('ujiansaya.konfirmasi', [
        'showSidebar' => false,
        'sidebarType' => 'ujiansaya'
    ]);
})->name('ujiansaya.konfirmasi');

Route::post('ujiansaya/konfirmasi', function () {
    return redirect()->route('halaman');
})->name('ujiansaya.konfirmasi.submit');


Route::get('ujiansaya/halaman', function () {
    return view('ujiansaya.halaman', [
        'showSidebar' => false,
        'sidebarType' => 'ujiansaya'
    ]);
})->name('halaman');

