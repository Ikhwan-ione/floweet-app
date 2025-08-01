/**
 * Fungsi untuk menginisialisasi fungsionalitas tab.
 */
function initTabs() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    if (tabButtons.length === 0) return;

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetId = button.dataset.target;
            const targetContent = document.querySelector(targetId);

            // Jika tab yang diklik sudah aktif, jangan lakukan apa-apa
            if (!targetContent || !targetContent.classList.contains('hidden')) {
                return;
            }

            // Nonaktifkan semua tombol
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.classList.add('text-gray-500');
            });

            // Aktifkan tombol yang diklik
            button.classList.add('active');
            button.classList.remove('text-gray-500');

            // Proses transisi fade
            tabContents.forEach(content => {
                // Fade out konten yang sedang aktif
                if (!content.classList.contains('hidden')) {
                    content.style.opacity = '0';
                    setTimeout(() => {
                        content.classList.add('hidden');
                    }, 400); // Sesuaikan dengan durasi transisi di CSS
                }
            });

            // Fade in konten yang baru
            setTimeout(() => {
                targetContent.classList.remove('hidden');
                // Beri sedikit jeda agar 'display' berubah sebelum transisi opacity dimulai
                setTimeout(() => {
                    targetContent.style.opacity = '1';
                }, 10);
            }, 400);
        });
    });

    // Atur keadaan awal
    const initialActiveTab = document.querySelector('.tab-button.active');
    if (initialActiveTab) {
        const initialContent = document.querySelector(initialActiveTab.dataset.target);
        if (initialContent) {
            initialContent.style.opacity = '1';
        }
    }
}

/**
 * Fungsi untuk menginisialisasi animasi saat scroll.
 */
function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('.animate-on-scroll');

    if (animatedElements.length === 0) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            // Jika elemen masuk ke layar
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            } else {
                // Jika elemen KELUAR dari layar, hapus class 'is-visible'
                // agar animasi bisa berjalan lagi saat masuk kembali.
                entry.target.classList.remove('is-visible');
            }
        });
    }, {
        threshold: 0.1
    });

    animatedElements.forEach(element => {
        observer.observe(element);
    });
}

function initLoadAnimations() {
    const elementsToAnimate = document.querySelectorAll('.animate-on-load');
    
    // Beri sedikit jeda agar transisi terlihat setelah halaman selesai digambar (paint).
    setTimeout(() => {
        elementsToAnimate.forEach(el => {
            el.classList.add('is-loaded');
        });
    }, 100); // Jeda 100 milidetik
}

function initFeatureCardHover() {
    const featureCards = document.querySelectorAll('.feature-card');

    featureCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.classList.add('is-hovering');
        });
        card.addEventListener('mouseleave', () => {
            card.classList.remove('is-hovering');
        });
    });
}

/**
 * Panggil semua fungsi inisialisasi setelah seluruh halaman dimuat.
 */
document.addEventListener('DOMContentLoaded', function () {
    initLoadAnimations();
    initTabs();
    initScrollAnimations();
    initFeatureCardHover();
});