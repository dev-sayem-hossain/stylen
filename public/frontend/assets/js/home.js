let e = $("body"),
    t = $(window);
function i(t, i, n, s) {
    e.on("click", t, function () {
        $(i).addClass("active"), $(n).fadeIn(200);
    }),
        e.on("click", s + "," + n, function () {
            $(i).removeClass("active"), $(n).fadeOut(200);
        });
}
e.on("click", ".menu-icon", () => {
    $(".mobile_menu").addClass("active"), $(".overlay-menu").fadeIn(200);
}),
    e.on("click", ".closeBtn, .overlay-menu", () => {
        $(".mobile_menu").removeClass("active"),
            $(".overlay-menu").fadeOut(200);
    }),
    e.on("click", ".sub-menu-arrow", function () {
        let e = $(this),
            t = e.closest("li").find(".sub-menu-mobile");
        $(".sub-menu-mobile").not(t).slideUp(200),
            $(".sub-menu-arrow").not(e).removeClass("rotate"),
            t.slideToggle(200),
            e.toggleClass("rotate");
    }),
    i(".wishlist", ".wishlist-popup", ".wishlist-overlay", ".wishlist-close"),
    i(".search-icon", ".search-slider", ".search-overlay", ".serch-close"),
    e.on("click", ".cart-icon", () => {
        $(".cart-slider").addClass("active"), $(".cart-overlay").fadeIn(200);
    }),
    e.on("click", ".cart-close, .cart-overlay, #cartClose", () => {
        $(".cart-slider").removeClass("active"),
            $(".cart-overlay").fadeOut(200);
    });
let n = {
    loop: !0,
    autoplay: { delay: 4e3, disableOnInteraction: !1 },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    breakpoints: {
        320: { slidesPerView: 2, spaceBetween: 10 },
        480: { slidesPerView: 2, spaceBetween: 15 },
        640: { slidesPerView: 3, spaceBetween: 20 },
        1024: { slidesPerView: 3, spaceBetween: 30 },
        1280: { slidesPerView: 4, spaceBetween: 30 },
    },
};
window.addEventListener("load", function () {
    new Swiper(".bannerSwiper", {
        loop: !0,
        pagination: { el: ".swiper-pagination" },
        autoplay: { delay: 3e3 },
    });
}),
    new Swiper(".premiumTshirtSwiper", n),
    new Swiper(".luxuryPanjabiSwiper", {
        ...n,
        autoplay: { delay: 2e3, disableOnInteraction: !1 },
    }),
    new Swiper(".premiumShirtsSwiper", {
        ...n,
        autoplay: { delay: 2700, disableOnInteraction: !1 },
        breakpoints: {
            ...n,
            1280: { slidesPerView: 4, spaceBetween: 30 },
        },
    }),
    new Swiper(".reviewSwiper", {
        loop: !0,
        autoplay: { delay: 3500, disableOnInteraction: !1 },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            ...n,
            1280: { slidesPerView: 4, spaceBetween: 30 },
        },
    });
window.addEventListener("load", function () {
    new Swiper(".categoriesSwiper", {
        slidesPerView: 3,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        autoplay: {
            delay: 2700,
            disableOnInteraction: false,
        },
        loop: true,
        lazy: true,
        spaceBetween: 20,
        breakpoints: {
            320: { slidesPerView: 2, spaceBetween: 10 },
            480: { slidesPerView: 3, spaceBetween: 15 },
            640: { slidesPerView: 4, spaceBetween: 20 },
            1024: { slidesPerView: 5, spaceBetween: 30 },
            1280: { slidesPerView: 3, spaceBetween: 30 },
        },
    });
});


var premiumShirtsSwiper = new Swiper(".premiumShirtsSwiper", {
    loop: true,
    autoplay: {
        delay: 2700,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    breakpoints: {
        320: { slidesPerView: 2, spaceBetween: 10 },
        480: { slidesPerView: 2, spaceBetween: 15 },
        640: { slidesPerView: 3, spaceBetween: 20 },
        1024: { slidesPerView: 3, spaceBetween: 30 },
        1280: { slidesPerView: 4, spaceBetween: 30 },
    },
});
    $(".messanger-icon").click(function () {
        $(".messanger-icon-list").slideToggle(200);
    });
    $(".btn-close").click(function () {
        $(".offcanvas").removeClass("show");
        $(".fade").fadeOut();
    });