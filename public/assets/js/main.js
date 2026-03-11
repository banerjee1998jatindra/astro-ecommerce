document.querySelectorAll(".section-header-acc").forEach(header => {
        header.addEventListener("click", () => {
            const section = header.parentElement;
            section.classList.toggle("active");
        });
    });

    function changeImage(element) {
        document.getElementById("zoomImage").src = element.src;
    }

    new Swiper(".thumb-slider", {
        slidesPerView: 4,
        spaceBetween: 12,
        freeMode: true,
    });

    const tabs = document.querySelectorAll(".tab");
    const panes = document.querySelectorAll(".tab-pane");

    tabs.forEach(tab => {
        tab.addEventListener("click", () => {
        tabs.forEach(t => t.classList.remove("active"));
        panes.forEach(p => p.classList.remove("active"));

        tab.classList.add("active");
        document.getElementById(tab.dataset.tab).classList.add("active");
        });
    });

    new Swiper(".relatedSwiper", {
        slidesPerView: 4,
        spaceBetween: 20,
        loop: true,
        pagination: {
        el: ".swiper-pagination",
        clickable: true,
        },
        navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
        },
        breakpoints: {
        0: { slidesPerView: 1 },
        576: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
        1200: { slidesPerView: 4 }
        }
    });

    var swiper = new Swiper(".categorySwiper", {
        slidesPerView: 4,
        spaceBetween: 20,
        loop: true,
        autoplay: {
        delay: 3000,
        },
        navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
        },
        breakpoints: {
        320: { slidesPerView: 1.5 },
        576: { slidesPerView: 2 },
        768: { slidesPerView: 3 },
        1024: { slidesPerView: 4 },
        },
    });

    $('.owl-carousel').owlCarousel({
        loop: true,
        margin: 10,
        autoplay: true,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,
        nav: true,
        dots: true,
        navText: ["‹", "›"],
        responsive: {
            0: {
                items: 1
            },
            576: {
                items: 2
            },
            768: {
                items: 3
            },
            992: {
                items: 3
            }
        }
    });

    $(document).ready(function() {
        $('.courses-carousel').owlCarousel({
            loop: true,
            margin: 20,
            nav: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 4000,
            smartSpeed: 900,
            responsive: {
                0: {
                    items: 1
                },
                576: {
                    items: 2
                },
                992: {
                    items: 4
                }
            }
        });
    });

    $(document).ready(function() {
        $('.gemstones-carousel').owlCarousel({
            loop: true,
            margin: 15,
            nav: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 3500,
            smartSpeed: 800,
            responsive: {
                0: {
                    items: 1
                },
                576: {
                    items: 2
                },
                992: {
                    items: 4
                }
            }
        });
    });

    AOS.init({
        duration: 900,
        once: true,
        easing: 'ease-in-out'
    });

    document.querySelectorAll('.counter').forEach(counter => {
        const update = () => {
            const target = +counter.getAttribute('data-count');
            const value = +counter.innerText;
            const speed = 200;

            if (value < target) {
                counter.innerText = Math.ceil(value + target / speed);
                setTimeout(update, 20);
            } else {
                counter.innerText = target;
            }
        };
        update();
    });

    // Tabs
    document.querySelectorAll(".tab-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
            document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

            btn.classList.add("active");
            document.getElementById(btn.dataset.tab).classList.add("active");
        });
    });

    // Zodiac selection
    document.querySelectorAll(".zodiac-item").forEach(item => {
        item.addEventListener("click", () => {
            document.querySelectorAll(".zodiac-item").forEach(z => z.classList.remove("active"));
            item.classList.add("active");
        });
    });

    // Vertical Tabs
    document.querySelectorAll(".prediction-categories li").forEach(tab => {
        tab.addEventListener("click", () => {
            document.querySelectorAll(".prediction-categories li").forEach(t => t.classList.remove("active"));
            document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

            tab.classList.add("active");
            document.getElementById(tab.dataset.tab).classList.add("active");
        });
    });

    // Date Navigation
    document.querySelectorAll(".date-nav span").forEach(day => {
        day.addEventListener("click", () => {
            document.querySelectorAll(".date-nav span").forEach(d => d.classList.remove("active"));
            day.classList.add("active");
        });
    });

    function toggleCart() {
        document.getElementById("miniCart").classList.toggle("active");
    }

    // Close cart on outside click
    document.addEventListener("click", function(e) {
        const cart = document.getElementById("miniCart");
        const icon = document.querySelector(".cart-icon");
        if (!icon.contains(e.target) && !cart.contains(e.target)) {
            cart.classList.remove("active");
        }
    });

    function toggleSearch() {
        const searchBox = document.getElementById('searchBox');
        searchBox.classList.toggle('active');
        searchBox.focus();
    }

    window.addEventListener("load", function () {
        setTimeout(() => {
            document.getElementById("videoPopup").classList.add("active");
        }, 500);
    });

    function closePopup() {
        const popup = document.getElementById("videoPopup");
        popup.classList.remove("active");

        const video = popup.querySelector("video");
        video.pause();
        video.currentTime = 0;
    }