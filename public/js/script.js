document.addEventListener('DOMContentLoaded', function () {

    const navbar     = document.querySelector('.navbar-top');
    const navToggler = document.getElementById('navToggler');
    const navMenu    = document.getElementById('navMenu');

    /* ===============================
       SAFETY CHECK
    =============================== */
    if (!navbar) return;

    /* ===============================
       MOBILE MENU TOGGLE
    =============================== */
    if (navToggler && navMenu) {
        navToggler.addEventListener('click', function (e) {
            e.stopPropagation();
            navMenu.classList.toggle('show');
            navToggler.classList.toggle('active');
        });
    }

    /* ===============================
       CLOSE MENU WHEN CLICK LINK
    =============================== */
    if (navMenu) {
        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
                navMenu.classList.remove('show');
                navToggler?.classList.remove('active');
                // TIDAK pakai preventDefault
                // biar route Laravel tetap jalan
            });
        });
    }

    /* ===============================
       CLOSE MENU WHEN CLICK OUTSIDE
    =============================== */
    document.addEventListener('click', function (e) {
        if (navMenu?.classList.contains('show')) {
            if (!navbar.contains(e.target)) {
                navMenu.classList.remove('show');
                navToggler?.classList.remove('active');
            }
        }
    });

    /* ===============================
       NAVBAR SCROLL EFFECT
    =============================== */
    function handleScroll() {
        if (window.scrollY > 80) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', handleScroll);
    handleScroll();

});
