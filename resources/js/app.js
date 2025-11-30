import './bootstrap';

import * as bootstrap from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const collapseBtn = document.getElementById('collapse-btn');
    const mainContent = document.getElementById('main-content');
    const footer = document.getElementById('main-footer');

    // 🔹 Pastikan elemen utama ada
    if (collapseBtn && sidebar) {
        collapseBtn.addEventListener('click', () => {
            sidebar.classList.toggle('sidebar-collapsed');

            // Hanya ubah margin jika halaman pakai sidebar
            if (mainContent.classList.contains('with-sidebar')) {
                if (sidebar.classList.contains('sidebar-collapsed')) {
                    mainContent.style.marginLeft = '80px';
                    if (footer) footer.style.marginLeft = '80px';
                } else {
                    mainContent.style.marginLeft = '250px';
                    if (footer) footer.style.marginLeft = '250px';
                }
            }
        });
    }
    if (!sidebar && mainContent) {
        mainContent.style.marginLeft = '0';
    }
    if (!sidebar && footer) {
        footer.style.marginLeft = '0';
    }

    
    const highlight = document.querySelector('.tab-highlight');
    const buttons = document.querySelectorAll('.tab-btn');

    if (highlight && buttons.length > 0) {
        buttons.forEach((btn, index) => {
            // Tentukan posisi awal berdasarkan tombol aktif
            if (btn.classList.contains('active')) {
                highlight.style.transform = `translateX(${index * 160}px)`;
            }

            // Ketika klik tombol, geser highlight
            btn.addEventListener('click', () => {
                highlight.style.transform = `translateX(${index * 160}px)`;
            });
        });
    }
});
