document.addEventListener("DOMContentLoaded", function () {
  document.getElementById("large-logo");
  let e = document.getElementById("small-logo"),
    t = document.getElementById("nav-menu"),
    n = document.getElementById("nav-toggle"),
    o = !1;
  e.classList.add("opacity-0", "pointer-events-none"),
    t.classList.add("opacity-0", "pointer-events-none"),
    window.addEventListener("scroll", function () {
      50 < window.scrollY &&
        !o &&
        ((o = !0),
        e.classList.remove("opacity-0", "pointer-events-none"),
        e.classList.add("opacity-1"),
        n.classList.remove("opacity-0", "pointer-events-none"),
        n.classList.add("opacity-1"),
        t.classList.remove("opacity-0", "pointer-events-none"),
        t.classList.add("opacity-100"),
        AOS.refreshHard());
    });
}),
  document.addEventListener("DOMContentLoaded", function () {
    var e = document.querySelector(".intro-section")?.dataset.lang || "ar",
      t = {
        ar: [
          "الأحد",
          "الاثنين",
          "الثلاثاء",
          "الأربعاء",
          "الخميس",
          "الجمعة",
          "السبت",
        ],
        de: [
          "Sonntag",
          "Montag",
          "Dienstag",
          "Mittwoch",
          "Donnerstag",
          "Freitag",
          "Samstag",
        ],
      },
      n = new Date(),
      e =
        (t[e]?.[n.getDay()] || t.ar[n.getDay()]) +
        ` . ${String(n.getDate()).padStart(2, "0")},${String(
          n.getMonth() + 1
        ).padStart(2, "0")},` +
        n.getFullYear(),
      t = document.getElementById("dateDisplay");
    t && (t.textContent = e);
  }),
  document.addEventListener("DOMContentLoaded", function () {
    let e = document.getElementById("navbar");
    window.addEventListener("scroll", function () {
      80 < window.scrollY
        ? (e.classList.remove("bg-transparent"), e.classList.add("bg-gray-900"))
        : (e.classList.remove("bg-gray-900"),
          e.classList.add("bg-transparent"));
    });
  }),
  document.addEventListener("DOMContentLoaded", () => {
    let s = document.querySelectorAll(".tab-btn");
    document.querySelectorAll(".tab-content");
    let e = 0;
    function o(o) {
      s.forEach((e, t) => {
        var n = document.querySelector(e.dataset.tabTarget);
        e.setAttribute("aria-selected", t === o ? "true" : "false"),
          e.setAttribute("tabindex", t === o ? "0" : "-1"),
          e.classList.toggle("text-gray-800", t === o),
          e.classList.toggle("border-red-500", t === o),
          e.classList.toggle("text-gray-600", t !== o),
          e.classList.toggle("border-transparent", t !== o),
          n.classList.toggle("opacity-100", t === o),
          n.classList.toggle("pointer-events-auto", t === o),
          n.classList.toggle("opacity-0", t !== o),
          n.classList.toggle("pointer-events-none", t !== o);
      }),
        (e = o);
    }
    s.forEach((e, n) => {
      e.addEventListener("click", () => o(n)),
        e.addEventListener("keydown", (e) => {
          var t;
          "ArrowRight" === e.key || "ArrowDown" === e.key
            ? (e.preventDefault(), (t = (n + 1) % s.length), s[t].focus(), o(t))
            : ("ArrowLeft" !== e.key && "ArrowUp" !== e.key) ||
              (e.preventDefault(),
              (t = (n - 1 + s.length) % s.length),
              s[t].focus(),
              o(t));
        });
    });
  }),
  window.addEventListener("load", function () {
    AOS.init({ duration: 1e3, once: !0, easing: "ease-out-cubic", offset: 10 });
  });
let swiper = new Swiper(".services-swiper", {
  loop: !0,
  spaceBetween: 30,
  slidesPerView: 1,
  pagination: { el: ".swiper-pagination", clickable: !0 },
  navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
  breakpoints: {
    640: { slidesPerView: 1 },
    768: { slidesPerView: 2 },
    1024: { slidesPerView: 3 },
    1280: { slidesPerView: 4 },
  },
});
function toggleAccordion(e) {
  var t = e.nextElementSibling,
    e = e.querySelector("span");
  t.classList.contains("hidden")
    ? (t.classList.remove("hidden"),
      (e.textContent = "-"),
      e.classList.remove("rotate-45"))
    : (t.classList.add("hidden"),
      (e.textContent = "+"),
      e.classList.add("rotate-45"));
}
let advertisementsSwiper = new Swiper(".advertisements-swiper", {
  slidesPerView: 3,
  spaceBetween: 30,
  loop: !0,
  navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
  breakpoints: {
    0: { slidesPerView: 1 },
    768: { slidesPerView: 2 },
    1024: { slidesPerView: 3 },
  },
});
function updateFileName() {
  var e = document.getElementById("image_url_contact"),
    t = document.querySelector(
      'label[for="image_url_contact"].custom-file-label'
    );
  0 < e.files.length && (t.textContent = e.files[0].name);
}
function smoothScroll() {
  window.requestAnimationFrame(function () {
    window.scrollTo({
      top: document.documentElement.scrollTop + 1,
      behavior: "smooth",
    });
  });
}
jQuery(document).ready(function (n) {
  n('a[href^="#"]').on("click", function (e) {
    var t = n(this.getAttribute("href"));
    t.length &&
      (e.preventDefault(),
      n("html, body").animate({ scrollTop: t.offset().top - 80 }, 800));
  });
}),
  $(document).ready(function () {
    let e = $("#mobile-menu"),
      t = $(".mobile-link");
    function n() {
      e.removeClass("open"),
        setTimeout(() => {
          e.addClass("hidden");
        }, 400),
        $(t.get().reverse()).each(function (e) {
          $(this)
            .delay(100 * e)
            .queue(function (e) {
              $(this).removeClass("show"), e();
            });
        });
    }
    $("#nav-toggle").click(function () {
      e.hasClass("open")
        ? n()
        : (e.removeClass("hidden"),
          setTimeout(() => {
            e.addClass("open");
          }, 10));
    }),
      t.click(function () {
        n();
      });
  }),
  document.addEventListener("DOMContentLoaded", () => {
    const fileInput = document.getElementById("image_url_contact");
    const arLabel = document.getElementById("upload-label-ar");
    const deLabel = document.getElementById("upload-label-de");

    if (!fileInput) return console.error("فشل العثور على input");

    const activeLabel = window.location.pathname.includes("hayat_d")
      ? deLabel
      : arLabel;

    if (!activeLabel) {
      return console.error("فشل العثور على label نشط");
    }

    fileInput.addEventListener("change", function () {
      const has = this.files.length > 0;

      activeLabel.textContent = has
        ? activeLabel === arLabel
          ? "تم رفع صورة"
          : "Bild hochgeladen"
        : activeLabel === arLabel
        ? "تحميل صورة"
        : "Bild hochladen";

      activeLabel.classList.toggle("bg-green-500", has);
      activeLabel.classList.toggle("hover:bg-green-700", has);
      activeLabel.classList.toggle("text-white", has);

      activeLabel.classList.toggle("bg-red-500", !has);
      activeLabel.classList.toggle("hover:bg-white", !has);
      activeLabel.classList.toggle("hover:text-gray-900", !has);
    });
  });
