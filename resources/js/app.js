import './bootstrap';
import Swal from 'sweetalert2';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Daftarkan secara global ke objek window
document.addEventListener('DOMContentLoaded', function() {

// --- LOGIKA ADMIN PANEL ---
    const adminSidebar = document.getElementById('sidebarAdmin');
    const mobileToggle = document.getElementById('mobileToggleAdmin');

    if (adminSidebar && mobileToggle) {
        mobileToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('show');
        });
    }

    // Fungsi Konfirmasi Logout (Global)
    window.confirmLogout = function(e) {
        e.preventDefault();
        const form = document.getElementById('logoutForm');
        if(!form) return;

        Swal.fire({
            title: 'Ingin keluar?',
            text: "Sesi Anda akan berakhir.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    };
});

// Fungsi konfirmasi hapus
window.confirmDelete = function(event) {
    event.preventDefault();
    const form = event.target.closest('form');

    Swal.fire({
        title: 'Hapus Data?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}

// Fungsi menampilkan notifikasi sukses
window.showSuccess = function(message) {
    Swal.fire({
        title: 'Berhasil!',
        text: message,
        icon: 'success',
        timer: 3000,
        showConfirmButton: false,
        customClass: {
            popup: 'rounded-4 shadow',
            title: 'text-success fw-bold',
            confirmButton: 'btn btn-success'
        },
        buttonsStyling: false
    });
}

// Fungsi format input rupiah
window.formatRupiah = function(e) {
    let value = e.target.value.replace(/[^,\d]/g, '').toString();
    let split = value.split(',');
    let sisa  = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    e.target.value = rupiah;

    // Simpan angka tanpa titik ke hidden input untuk database
    const hiddenInput = document.getElementById('hargaAsli');
    if(hiddenInput) {
        hiddenInput.value = value.replace(/\./g, '');
    }
}

// Fungsi alert login
window.alertLogin = function() {
    Swal.fire({
        title: 'Akses Terbatas!',
        text: 'Silakan login terlebih dahulu!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Login Sekarang',
        cancelButtonText: 'Nanti Saja',
        customClass: {
            confirmButton: 'btn btn-primary mx-2',
            cancelButton: 'btn btn-secondary mx-2'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "/login";
        }
    });
}

// Modal Video YouTube
document.addEventListener('DOMContentLoaded', function() {
    const videoModalEl = document.getElementById('videoModal');
    const videoIframe = document.getElementById('ytVideo');

    if (videoModalEl && videoIframe) {
        const modal = new bootstrap.Modal(videoModalEl);
        const originalSrc = videoIframe.src;

        // 1. Deteksi Klik Luar Video (Klik pada Backdrop)
        videoModalEl.addEventListener('mousedown', function(e) {
            if (e.target === videoModalEl) {
                modal.hide();
            }
        });

        // 2. Berhenti Putar Video saat Modal Ditutup
        videoModalEl.addEventListener('hide.bs.modal', function() {
            videoIframe.src = "";
        });

        // 3. Muat Ulang Video & Autoplay saat Modal Dibuka
        videoModalEl.addEventListener('show.bs.modal', function() {
            videoIframe.src = originalSrc + "&autoplay=1";
        });
    }
});

// Navbar Dinamis saat Scroll
window.addEventListener('scroll', function() {
    const nav = document.getElementById('mainNav');
    if (window.scrollY > 50) {
        nav.classList.add('nav-scrolled');
    } else {
        nav.classList.remove('nav-scrolled');
    }
});
