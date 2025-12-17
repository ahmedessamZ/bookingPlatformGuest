import "./bootstrap";
import Swiper from "swiper";
import { Navigation, Pagination } from "swiper/modules";
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";
import flatpickr from "flatpickr";
import Swal from "sweetalert2";
import "flatpickr/dist/flatpickr.min.css";
import "@fortawesome/fontawesome-free/css/all.css";
import "sweetalert2/dist/sweetalert2.min.css";
import Alpine from "alpinejs";
import "preline";

window.Alpine = Alpine;
window.Swal = Swal;

document.addEventListener("DOMContentLoaded", () => {
    const userMenuButton = document.getElementById("user-menu-button");

    if (userMenuButton) {
        const userMenuId = userMenuButton.getAttribute("aria-controls");
        const userMenu = document.getElementById(userMenuId);

        if (userMenu) {
            userMenuButton.addEventListener("click", () => {
                const isExpanded =
                    userMenuButton.getAttribute("aria-expanded") === "true";

                // Toggle aria-expanded and visibility
                userMenuButton.setAttribute("aria-expanded", !isExpanded);
                userMenu.classList.toggle("hidden", isExpanded);
            });
        } else {
            console.error("Menu element not found using aria-controls.");
        }
    }
});

//--------------------------------Navbar-----------------------------------------------------//
window.addEventListener("scroll", function () {
    const navbar = document.getElementById("navbar");
    if (window.scrollY > 0) {
        navbar.classList.add("shadow");
    } else {
        navbar.classList.remove("shadow");
    }
});

//-------------------------------- Login Modals ----------------------------------//

document.addEventListener("DOMContentLoaded", function () {
    const loginBtns = document.querySelectorAll(".login-btn");
    const phoneLoginModal = document.getElementById("phone-login-modal");
    const emailLoginModal = document.getElementById("email-login-modal");
    const closePhoneLogin = document.getElementById("close-phone-login");
    const closeEmailLogin = document.getElementById("close-email-login");
    const userMenu = document.getElementById("user-menu");
    const loginWithEmail = document.getElementById("login-with-email");
    const loginWithPhone = document.getElementById("login-with-phone");
    const loginWithEmailVerification = document.getElementById("login-with-email-verification");
    const loginWithPhoneVerification = document.getElementById("login-with-phone-verification");
    const otpModal = document.getElementById("otp-modal");

    loginBtns.forEach((loginBtn) => {
        loginBtn?.addEventListener("click", function (e) {
            e.preventDefault();
            userMenu.classList.add("hidden");
            phoneLoginModal.classList.remove("hidden");
            setTimeout(() => {
                phoneLoginModal.classList.add("opacity-100");
                phoneLoginModal
                    .querySelector(".bg-white")
                    .classList.remove("scale-75");
                phoneLoginModal
                    .querySelector(".bg-white")
                    .classList.add("scale-100");
            }, 10);
        });
    });

    loginWithEmail?.addEventListener("click", function (e) {
        e.preventDefault();
        userMenu.classList.add("hidden");
        phoneLoginModal.classList.add("hidden");
        emailLoginModal.classList.remove("hidden");
        setTimeout(() => {
            emailLoginModal.classList.add("opacity-100");
            phoneLoginModal.classList.add("opacity-0");

            phoneLoginModal
                .querySelector(".bg-white")
                .classList.remove("scale-100");

            emailLoginModal
                .querySelector(".bg-white")
                .classList.add("scale-100");
        }, 10);
    });

    loginWithPhone.addEventListener("click", function (e) {
        e.preventDefault();
        userMenu.classList.add("hidden");
        emailLoginModal.classList.add("hidden");
        phoneLoginModal.classList.remove("hidden");
        setTimeout(() => {
            phoneLoginModal.classList.add("opacity-100");
            phoneLoginModal.classList.add("opacity-0");

            phoneLoginModal
                .querySelector(".bg-white")
                .classList.remove("scale-100");

            phoneLoginModal
                .querySelector(".bg-white")
                .classList.add("scale-100");
        }, 10);
    });

    loginWithEmailVerification?.addEventListener("click", function (e) {
        e.preventDefault();
        userMenu.classList.add("hidden");
        otpModal.classList.add("hidden");
        emailLoginModal.classList.remove("hidden");
        setTimeout(() => {
            emailLoginModal.classList.add("opacity-100");
            otpModal.classList.add("opacity-0");

            otpModal
                .querySelector(".bg-white")
                .classList.remove("scale-100");

            emailLoginModal
                .querySelector(".bg-white")
                .classList.add("scale-100");
        }, 10);
    });

    loginWithPhoneVerification.addEventListener("click", function (e) {
        e.preventDefault();
        userMenu.classList.add("hidden");
        otpModal.classList.add("hidden");
        phoneLoginModal.classList.remove("hidden");
        setTimeout(() => {
            phoneLoginModal.classList.add("opacity-100");
            phoneLoginModal.classList.add("opacity-0");

            phoneLoginModal
                .querySelector(".bg-white")
                .classList.remove("scale-100");

            phoneLoginModal
                .querySelector(".bg-white")
                .classList.add("scale-100");
        }, 10);
    });

    // loginWithPhone.addEventListener("click", function (e) {
    //     e.preventDefault();
    //     userMenu.classList.add("hidden");
    //     emailLoginModal.classList.add("hidden");
    //     phoneLoginModal.classList.remove("hidden");
    //     setTimeout(() => {
    //         phoneLoginModal.classList.add("opacity-100");
    //         emailLoginModal.classList.add("opacity-0");

    //         emailLoginModal
    //             .querySelector(".bg-white")
    //             .classList.remove("scale-100");

    //         phoneLoginModal
    //             .querySelector(".bg-white")
    //             .classList.add("scale-100");
    //     }, 10);
    // });

    const phoneInputField = document.querySelector("#phone");
    let homePhoneCountryCode;

    if (phoneInputField !== null) {
        const phoneInput = window.intlTelInput(phoneInputField, {
            initialCountry: "auto",
            separateDialCode: true,
            geoIpLookup: function (callback) {
                fetch("https://ipapi.co/json")
                    .then((res) => res.json())
                    .then((data) => {
                        callback(data.country_code);
                        document.getElementById("country_code").value =
                            data.country_calling_code;
                    })
                    .catch(() => {
                        callback("US");
                        document.getElementById("country_code").value = +966;
                    });
            },
        });

        phoneInputField.addEventListener("countrychange", function () {
            homePhoneCountryCode = phoneInput.getSelectedCountryData().dialCode;
            document.querySelector("#country_code").value = homePhoneCountryCode;
        });
    }

    const updatePhoneInputField = document.querySelector("#updatePhone");
    let updateHomePhoneCountryCode;

    if (updatePhoneInputField !== null) {
        const initialCountryCode = document.getElementById("updateCountryCode").value;

        fetch("/data/country-code-mapping.json")
            .then((response) => response.json())
            .then((countryCodeMapping) => {
                const initialCountry = countryCodeMapping[initialCountryCode] || "auto";

                const updatePhoneInput = window.intlTelInput(updatePhoneInputField, {
            initialCountry: initialCountry,
                    separateDialCode: true,
                    geoIpLookup: function (callback) {
                        fetch("https://ipapi.co/json")
                            .then((res) => res.json())
                            .then((data) => {
                                callback(data.country_code);
                                document.getElementById("updateCountryCode").value =
                                    data.country_calling_code;
                            })
                            .catch(() => {
                                callback("US");
                        document.getElementById("updateCountryCode").value = +966;
                            });
                    },
                });

                updatePhoneInputField.addEventListener("countrychange", function () {
                    updateHomePhoneCountryCode = updatePhoneInput.getSelectedCountryData().dialCode;
                    document.querySelector("#updateCountryCode").value = updateHomePhoneCountryCode;
                });
            })
            .catch((error) => {
                console.error("Failed to load country code mapping:", error);
            });
    }

    closePhoneLogin?.addEventListener("click", function () {
        phoneLoginModal.classList.remove("opacity-100");
        phoneLoginModal
            .querySelector(".bg-white")
            .classList.remove("scale-100");
        phoneLoginModal.querySelector(".bg-white").classList.add("scale-75");
        setTimeout(() => {
            phoneLoginModal.classList.add("hidden");
        }, 300);
    });

    closeEmailLogin?.addEventListener("click", function () {
        emailLoginModal.classList.remove("opacity-100");
        emailLoginModal
            .querySelector(".bg-white")
            .classList.remove("scale-100");
        emailLoginModal.querySelector(".bg-white").classList.add("scale-75");
        setTimeout(() => {
            emailLoginModal.classList.add("hidden");
        }, 300);
    });
});

//-------------------------------- Login Modals ----------------------------------//

//--------------------------------Categories--------------------------------------//
document.addEventListener("DOMContentLoaded", function () {
    const swiperExplore = new Swiper(".exploreSwiper", {
        modules: [Navigation],
        slidesPerView: 2.1,
        spaceBetween: 0,
        centeredSlides: true,
        loop: true,
        autoplay: {
            delay: 6000,
            disableOnInteraction: false,
        },
        slidesPerGroup: 1,
        navigation: {
            nextEl: "#categorynextArrow",
            prevEl: "#categoryprevArrow",
        },
        breakpoints: {
            1024: {
                slidesPerView: 5.2,
            },
            768: {
                slidesPerView: 2,
            },
            480: {
                slidesPerView: 1,
            },
        },
    });
});

//---------------------------------- Media Slider ------------------------------------//
document.addEventListener("DOMContentLoaded", function () {
    const swiper = new Swiper(".custom-media-swiper", {
        modules: [Navigation, Pagination],
        slidesPerView: 2.1,
        spaceBetween: 0,
        loop: true,
        autoplay: {
            delay: 6000,
        },
        slidesPerGroup: 1,
        navigation: {
            nextEl: "#medianextArrow",
            prevEl: "#mediaprevArrow",
            hideOnClick: false,
            hiddenClass: "",
            disabledClass: "swiper-button-disabled",
        },
        pagination: {
            el: ".mediaswiper-pagination",
            clickable: true,
        },
        breakpoints: {
            1024: { slidesPerView: 5.2 },
            768: { slidesPerView: 2 },
            480: { slidesPerView: 1 },
        },
    });
});
//--------------------------------Popular Experience Image Slider--------------------------------------//
window.addEventListener("load", function () {
    const popularSliderWrappers = document.querySelectorAll(
        ".PopularSliderWrapper"
    );

    popularSliderWrappers.forEach(function (element) {
        const slider = element.querySelector(".PopularSlider"); // Get the current slider
        const popularPrevArrow = element.querySelector(".popular-prev-arrow"); // Get the current prevArrow
        const popularNextArrow = element.querySelector(".popular-next-arrow"); // Get the current nextArrow
        const pagination = element.querySelector(".popularswiper-pagination"); // Get pagination

        // Initialize Swiper with modules
        const swiper = new Swiper(slider, {
            modules: [Navigation, Pagination],
            loop: true,
            speed: 500,
            slidesPerView: 1,
            slidesPerGroup: 1,
            navigation: {
                prevEl: popularPrevArrow,
                nextEl: popularNextArrow,
            },
            pagination: {
                el: pagination,
                clickable: true,
                type: "bullets",
                dynamicBullets: false,
                renderBullet: function (index, className) {
                    return '<span class="' + className + '"></span>';
                },
            },
            on: {
                slideChange: function () {
                    this.pagination.render();
                    this.pagination.update();
                },
            },
        });
        swiper.update();
    });
});

//--------------------------------Featured Experience Slider--------------------------------------//
document.addEventListener("DOMContentLoaded", function () {
    const swiperOptions = {
        modules: [Navigation, Pagination],
        slidesPerView: 1,
        spaceBetween: 20,
        navigation: {
            nextEl: "#featured-swiper-next",
            prevEl: "#featured-swiper-prev",
        },
        breakpoints: {
            640: { slidesPerView: 1 },
            768: { slidesPerView: 1 },
            1024: { slidesPerView: 1 },
        },
        pagination: {
            el: ".featuredswiper-pagination",
            clickable: true,
        },
        on: {
            init: function () {
                const nextButton = document.querySelector(
                    "#featured-swiper-next"
                );
                const prevButton = document.querySelector(
                    "#featured-swiper-prev"
                );

                if (this.slides.length <= 1) {
                    if (prevButton)
                        prevButton.classList.add("swiper-button-disabled");
                    if (nextButton)
                        nextButton.classList.add("swiper-button-disabled");
                }
            },
        },
    };

    const swiper = new Swiper(".featured-swiper-container", swiperOptions);
});

//--------------------------------Top Rated Image Slider--------------------------------------//
window.addEventListener("load", function () {
    const topRatedSliderWrappers = document.querySelectorAll(
        ".PopularSliderWrapper"
    );

    topRatedSliderWrappers.forEach(function (element) {
        const slider = element.querySelector(".PopularSlider");
        const prevArrow = element.querySelector(".rated-prev-arrow");
        const nextArrow = element.querySelector(".rated-next-arrow");
        const pagination = element.querySelector(".popularswiper-pagination");

        const swiper = new Swiper(slider, {
            modules: [Navigation, Pagination],
            loop: true,
            speed: 500,
            slidesPerView: 1,
            slidesPerGroup: 1,
            navigation: {
                prevEl: prevArrow,
                nextEl: nextArrow,
            },
            pagination: {
                el: pagination,
                clickable: true,
                type: "bullets",
                dynamicBullets: false,
                renderBullet: function (index, className) {
                    return '<span class="' + className + '"></span>';
                },
            },
            on: {
                slideChange: function () {
                    this.pagination.render();
                    this.pagination.update();
                },
            },
        });
        swiper.update();
    });
});

//--------------------------------Similar Experience Image Slider--------------------------------------//
window.addEventListener("load", function () {
    const similarSliderWrappers = document.querySelectorAll(
        ".PopularSliderWrapper"
    );

    similarSliderWrappers.forEach(function (element) {
        const slider = element.querySelector(".PopularSlider");
        const prevArrow = element.querySelector(".similarPrevArrow");
        const nextArrow = element.querySelector(".similarNextArrow");
        const pagination = element.querySelector(".popularswiper-pagination");

        const swiper = new Swiper(slider, {
            modules: [Navigation, Pagination],
            loop: true,
            speed: 500,
            slidesPerView: 1,
            slidesPerGroup: 1,
            navigation: {
                prevEl: prevArrow,
                nextEl: nextArrow,
            },
            pagination: {
                el: pagination,
                clickable: true,
                type: "bullets",
                dynamicBullets: false,
                renderBullet: function (index, className) {
                    return '<span class="' + className + '"></span>';
                },
            },
            on: {
                slideChange: function () {
                    this.pagination.render();
                    this.pagination.update();
                },
            },
        });
        swiper.update();
    });
});
//----------------------------- Testimonials -----------------------------------//
document.addEventListener("DOMContentLoaded", function () {
    const swiper = new Swiper("#testimonialscarousel", {
        modules: [Navigation, Pagination],
        slidesPerView: 1,
        loop: true,
        navigation: {
            nextEl: ".testimonials-nextArrow",
            prevEl: ".testimonials-prevArrow",
            hideOnClick: false,
            hiddenClass: "",
            disabledClass: "swiper-button-disabled",
        },
        pagination: {
            el: ".testimonialswiper-pagination",
            clickable: true,
        },
        on: {
            init: function () {
                if (this.slides.length <= 1) {
                    this.navigation.prevEl.classList.add(
                        "swiper-button-disabled"
                    );
                    this.navigation.nextEl.classList.add(
                        "swiper-button-disabled"
                    );
                }
            },
        },
    });
});

// Calendar code
flatpickr("#end-date", {
    dateFormat: "Y-m-d",
    minDate: "today",
    mode: "range",
    disable: [
        function (date) {
            return date < new Date().setHours(0, 0, 0, 0);
        },
    ],
});

//--------------------------------Client Reviews Slider--------------------------------------//

document.addEventListener("DOMContentLoaded", function () {
    const reviewSliders = document.querySelectorAll(".review-slider");

    const isMobile = window.innerWidth < 768;
    const itemsPerSlide = isMobile ? 2 : 3;

    reviewSliders.forEach((slider) => {
        new Swiper(slider, {
            modules: [Navigation],
            slidesPerView: 1,
            centeredSlides: true,
            spaceBetween: 10,
            centerInsufficientSlides: true,
            autoplay: {
                delay: 3200,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: "#review-nextArrow",
                prevEl: "#review-prevArrow",
            },
            breakpoints: {
                320: {
                    slidesPerGroup: 2,
                    slidesPerView: 1,
                },
                768: {
                    slidesPerGroup: 3,
                    slidesPerView: 1,
                },
            },
        });
    });
});

//--------------------------------Language, Currency dropdown --------------------------------------//

document.addEventListener("DOMContentLoaded", function () {
    const dropdownToggle = document.getElementById("dropdown-toggle");
    const dropdownMenu = document.getElementById("dropdown-menu");
    const dropdownArrow = document.getElementById("dropdown-arrow");
    const selectedDisplay = document.getElementById("selected-display");
    const currencyInputs = document.getElementsByName("currency");

    let selectedLang = "En";
    let selectedCurrency = "USD";

    // Toggle dropdown
    dropdownToggle.addEventListener("click", function () {
        dropdownMenu.classList.toggle("hidden");
        dropdownArrow.classList.toggle("rotate-180");
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", function (event) {
        if (!event.target.closest("#lang-currency-dropdown")) {
            dropdownMenu.classList.add("hidden");
            dropdownArrow.classList.remove("rotate-180");
        }
    });

    // Handle currency selection
    currencyInputs.forEach((input) => {
        input.addEventListener("change", function () {
            selectedCurrency = this.value;
            updateDisplay();
        });
    });

    function updateDisplay() {
        selectedDisplay.textContent = `${selectedLang}/${selectedCurrency}`;
    }

    // Handle escape key
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            dropdownMenu.classList.add("hidden");
            dropdownArrow.classList.remove("rotate-180");
        }
    });
});

//--------------------------------Navbar --------------------------------------//

// Mobile Menu Toggle
const mobileMenuBtn = document.getElementById("mobile-menu-btn");
const mobileMenu = document.getElementById("mobile-menu");
const closeMobileMenu = document.getElementById("close-mobile-menu");

if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener("click", () => {
        mobileMenu.classList.remove("translate-x-full");
    });
}

if (closeMobileMenu) {
    closeMobileMenu.addEventListener("click", () => {
        mobileMenu.classList.add("translate-x-full");
    });
}

// Language Menu Toggle (Desktop)
const languageBtn = document.getElementById("language-btn");
const languageMenu = document.getElementById("language-menu");

if (languageBtn) {
    languageBtn.addEventListener("click", (e) => {
        e.stopPropagation(); // Prevent closing when clicking inside
        languageMenu.classList.toggle("hidden");
    });
}

// User Menu Toggle (Desktop)
const userBtn = document.getElementById("user-btn");
const userMenu = document.getElementById("user-menu");

if (userBtn) {
    userBtn.addEventListener("click", (e) => {
        e.stopPropagation(); // Prevent closing when clicking inside
        userMenu.classList.toggle("hidden");
    });

    // Close dropdown when clicking anywhere on the document
    document.addEventListener("click", () => {
        userMenu.classList.add("hidden");
    });

    // Prevent immediate closing when clicking the menu itself
    userMenu.addEventListener("click", (e) => {
        e.stopPropagation();
    });
}

// Language Menu Toggle (Mobile)
const languageBtnMobile = document.getElementById("language-btn-mobile");
const languageMenuMobile = document.getElementById("language-menu-mobile");

if (languageBtnMobile) {
    languageBtnMobile.addEventListener("click", (e) => {
        e.stopPropagation(); // Prevent closing when clicking inside
        languageMenuMobile.classList.toggle("hidden");
    });
}

// User Menu Toggle (Mobile)
const userBtnMobile = document.getElementById("user-btn-mobile");
const userMenuMobile = document.getElementById("user-menu-mobile");

if (userBtnMobile) {
    userBtnMobile.addEventListener("click", (e) => {
        e.stopPropagation(); // Prevent closing when clicking inside
        userMenuMobile.classList.toggle("hidden");
    });
}

// Close dropdown when clicking outside
document.addEventListener("click", (e) => {
    if (!languageMenu?.contains(e.target) && !languageBtn?.contains(e.target)) {
        languageMenu?.classList?.add("hidden");
    }
    if (!userMenu.contains(e.target) && !userBtn.contains(e.target)) {
        userMenu?.classList?.add("hidden");
    }
});

//--------------------------------date for experience details --------------------------------------//

// Suitable date or time
const toggleDateTime = document.getElementById("toggleDateTime");
const dateTimeContent = document.getElementById("dateTimeContent");

if (toggleDateTime) {
    toggleDateTime.addEventListener("change", () => {
        if (toggleDateTime.checked) {
            dateTimeContent.classList.remove("hidden");
        } else {
            dateTimeContent.classList.add("hidden");
        }
    });
}

//-------------------------------- hero section slider --------------------------------------//
/*
document.addEventListener("DOMContentLoaded", function () {
    const swiper = new Swiper(".hero-swiper .swiper-container", {
        modules: [Navigation, Pagination],
        loop: true,
        navigation: {
            nextEl: ".hero-nextArrow",
            prevEl: ".hero-prevArrow",
        },
        pagination: {
            el: ".swiper-pagination .swiper-pagination-hero",
            clickable: true,
        },
    });
});
*/
//-------------------------------- Map --------------------------------------//

if (document.getElementById("map")) {
    const mapCoordinates = document.getElementById('map');
    const mapCoordinatesData = JSON.parse(mapCoordinates.dataset.map || '[]');
    function initMap() {
        // Map Center
        const location = {
            lat: parseFloat(mapCoordinatesData.lat), 
            lng: parseFloat(mapCoordinatesData.lng)
        };

        // Load Google Maps script
        if (typeof google === "undefined") {
            const script = document.createElement("script");
            script.src = `https://maps.googleapis.com/maps/api/js?key=AIzaSyCVW2DlJZJPq5-6U62UeREqfAmoIyb2s_Q&callback=initMap`;
            script.async = true;
            script.defer = true;
            document.head.appendChild(script);
            return;
        }

        // Map Initialization
        const map = new google.maps.Map(document.getElementById("map"), {
            center: location,
            zoom: 14,
            disableDefaultUI: false,
        });

        // Add Circle Overlay
        new google.maps.Circle({
            strokeColor: "#FF0000",
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: "#FF0000",
            fillOpacity: 0.35,
            map,
            center: location,
            radius: 900,
        });
    }

    // Make initMap globally available
    window.initMap = initMap;

    // Load map when document is ready
    document.addEventListener("DOMContentLoaded", initMap);
}

//----------------------------Media modal --------------------------------------//
// Video Modal Functions
document.addEventListener("DOMContentLoaded", () => {
    window.openModal = (videoUrl) => {
        const modal = document.getElementById("videoModal");
        const iframe = modal.querySelector("iframe");
        iframe.src = videoUrl;
        modal.style.display = "block";
    };

    window.closeModal = () => {
        const modal = document.getElementById("videoModal");
        const iframe = modal.querySelector("iframe");
        iframe.src = "";
        modal.style.display = "none";
    };

    // Close modal when clicking outside
    document.getElementById("videoModal")?.addEventListener("click", (e) => {
        if (e.target.id === "videoModal") {
            closeModal();
        }
    });

    // Close modal on escape key
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            closeModal();
        }
    });
});

Alpine.data("loginFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",
    verificationToken: "",

    async submitForm(event) {
        const phoneLoginModal = document.getElementById("phone-login-modal");
        const emailLoginModal = document.getElementById("email-login-modal");
        const otpModal = document.getElementById("otp-modal");

        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";
        this.verificationToken = "";

        let form = event.target;
        let formData = new FormData(form);

        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                if (data.showHostRedirect) {
                    Swal.fire({
                        title: data.title,
                        text: data.message,
                        icon: 'info',
                        iconColor: '#184C8A',
                        showCancelButton: true,
                        confirmButtonText: data.confirmText ,
                        cancelButtonText: data.cancelText,
                        confirmButtonColor: '#184C8A',

                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = data.hostUrl;
                        }
                    });
                    form.querySelector('button[type="submit"]').disabled = false;
                    this.loading = false;
                    return;
                }
                throw { status: response.status, data };
            }

            // Store the response and login method
            window.lastLoginResponse = {
                ...data.data,
                login_method: formData.get('login_method') // Get the login method from form data
            };

            this.verificationToken = data.data.token || "";

            // close modal with id login-modal
            phoneLoginModal.classList.add("hidden");
            emailLoginModal.classList.add("hidden");
            setTimeout(() => {
                phoneLoginModal.classList.add("opacity-100");
                phoneLoginModal
                    .querySelector(".bg-white")
                    .classList.remove("scale-75");
                phoneLoginModal
                    .querySelector(".bg-white")
                    .classList.add("scale-100");
            }, 10);

            // open modal with id otp-modal
            otpModal.classList.remove("hidden");
            setTimeout(() => {
                otpModal.classList.add("opacity-100");
                otpModal
                    .querySelector(".bg-white")
                    .classList.remove("scale-75");
                otpModal.querySelector(".bg-white").classList.add("scale-100");
            }, 10);

            // append the data.data.token to input with id verification_token
            document
                .querySelectorAll(".verification_token")
                .forEach((element) => {
                    element.value = data.data.token || "";
                });

            // Update verification type for display
            const verificationType = formData.get('login_method');
            updateVerificationType(verificationType);

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );
                        if (errorField) errorField.innerText = messages[0]; // Show first error message
                    }
                );
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;

            this.loading = false;
        }
    },
}));

window.updateVerificationType = function(type) {
    const emailBtn = document.getElementById('login-with-email-verification');
    const phoneBtn = document.getElementById('login-with-phone-verification');
    
    if (type === 'phone') {
        emailBtn.style.display = 'flex';
        phoneBtn.style.display = 'none';
    } else {
        emailBtn.style.display = 'none';
        phoneBtn.style.display = 'flex';
    }
};

Alpine.data("otpFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);

        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
                credentials: "same-origin",
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }

            this.successMessage = data.message || "Login successful!";

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );
                        if (errorField) errorField.innerText = messages[0]; // Show first error message
                    }
                );
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;

            this.loading = false;
        }
    },
}));

Alpine.data("resendOtpFormHandler", (url) => ({
    errorMessage: "",

    async submitForm(event) {
        let form = event.target;

        let formData = new FormData(form);

        let title = form.getAttribute("data-title");
        let description = form.getAttribute("data-description");
        let confirm = form.getAttribute("data-confirm");
        let cancel = form.getAttribute("data-cancel");
        let successTitle = form.getAttribute("data-success-title");
        let successDescription = form.getAttribute("data-success-description");

        Swal.fire({
            title: title,
            text: description,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: confirm,
            cancelButtonText: cancel,
        }).then(async (result) => {
            if (result.isConfirmed) {
                // try {
                let response = await fetch(url, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector(
                            "meta[name=csrf-token]"
                        ).content,
                        Accept: "application/json",
                    },
                });

                let contentType = response.headers.get("content-type");

                // Ensure response is JSON
                if (!contentType || !contentType.includes("application/json")) {
                    let text = await response.text();
                    console.error("Received non-JSON response:", text);
                    throw new Error("Unexpected server response.");
                }

                let data = await response.json();

                if (!response.ok) {
                    throw { status: response.status, data };
                }

                Swal.fire({
                    title: successTitle,
                    text: successDescription,
                    icon: "success",
                    timer: 1500,
                    showConfirmButton: false,
                }).then(() => {
                    // append the data.data.token to input with id verification_token
                    document
                    .querySelectorAll(".verification_token")
                    .forEach((element) => {
                        element.value = data.data.token || "";
                    });
                    if (data.hasRedirect) {
                        window.location.reload();
                    }
                });
                // } catch (error) {
                //     this.errorMessage =
                //         error?.data?.message || "Invalid request.";

                //     Swal.fire("Error", this.errorMessage, "error");
                // } finally {
                // }
            }
        });
    },
}));

Alpine.data("cancelBookingFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);

        form.querySelector('button[type="submit"]').disabled = true;

        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(url, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text);
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }

            this.successMessage = data.message || __('Booking has been cancelled successfully.');

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                Object.entries(error.data.errors).forEach(([field, messages]) => {
                    let errorField = document.getElementById(`${field}Message`);
                    if (errorField) {
                        errorField.innerText = messages[0];
                    }
                });
            } else if (error.status === 400) {
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;
            this.loading = false;
        }
    },
}));

Alpine.data("profileFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);

        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }

            this.successMessage = data.message || "Login successful!";

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                let firstErrorElement = null;

                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );

                        if (errorField) {
                            errorField.innerText = messages[0]; // Show first error message

                            // Capture the first error element to scroll to
                            if (!firstErrorElement) {
                                firstErrorElement = errorField;
                            }
                        }
                    }
                );

                // Scroll to the first error message
                if (firstErrorElement) {
                    firstErrorElement.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;

            this.loading = false;
        }
    },
}));

Alpine.data("phoneFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);
        const updatePhoneOtpModal = document.getElementById("update-phone-otp-modal");

        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }


            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }

            document.getElementById('update-transfered-phone').value = data.data.phone;
            document.getElementById('update-transfered-country-code').value = data.data.country_code;

            updatePhoneOtpModal.classList.remove("hidden");
            setTimeout(() => {
                updatePhoneOtpModal.classList.add("opacity-100");
                updatePhoneOtpModal
                    .querySelector(".bg-white")
                    .classList.remove("scale-75");
                updatePhoneOtpModal.querySelector(".bg-white").classList.add("scale-100");
            }, 10);

            // append the data.data.token to input with id verification_token
            document
                .querySelectorAll(".verification_token")
                .forEach((element) => {
                    element.value = data.data.token || "";
                });

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                let firstErrorElement = null;

                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );

                        if (errorField) {
                            errorField.innerText = messages[0]; // Show first error message

                            // Capture the first error element to scroll to
                            if (!firstErrorElement) {
                                firstErrorElement = errorField;
                            }
                        }
                    }
                );

                // Scroll to the first error message
                if (firstErrorElement) {
                    firstErrorElement.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;

            this.loading = false;
        }
    },
}));

Alpine.data("emailFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);
        const updateEmailOtpModal = document.getElementById("update-email-otp-modal");

        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }


            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }

            document.getElementById('update-transfered-email').value = data.data.email;

            updateEmailOtpModal.classList.remove("hidden");
            setTimeout(() => {
                updateEmailOtpModal.classList.add("opacity-100");
                updateEmailOtpModal
                    .querySelector(".bg-white")
                    .classList.remove("scale-75");
                    updateEmailOtpModal.querySelector(".bg-white").classList.add("scale-100");
            }, 10);

            // append the data.data.token to input with id verification_token
            document
                .querySelectorAll(".verification_token")
                .forEach((element) => {
                    element.value = data.data.token || "";
                });

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                let firstErrorElement = null;

                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );

                        if (errorField) {
                            errorField.innerText = messages[0]; // Show first error message

                            // Capture the first error element to scroll to
                            if (!firstErrorElement) {
                                firstErrorElement = errorField;
                            }
                        }
                    }
                );

                // Scroll to the first error message
                if (firstErrorElement) {
                    firstErrorElement.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;

            this.loading = false;
        }
    },
}));


Alpine.data("addReviewFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);
        
        // Get URL parameters and add phoneNumber to the form data if it exists
        const urlParams = new URLSearchParams(window.location.search);
        const phoneNumber = urlParams.get('phoneNumber');

        if (phoneNumber) {
            formData.append('phone', phoneNumber);
        }
        
        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }

            this.successMessage = data.message || "Submitted Successfully";
            setTimeout(() => {
                this.successMessage = "";
            }, 5000);

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 5000);
            }
        } catch (error) {
            if (error.status === 422) {
                let firstErrorElement = null;

                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );

                        if (errorField) {
                            errorField.innerText = messages[0]; // Show first error message

                            // Capture the first error element to scroll to
                            if (!firstErrorElement) {
                                firstErrorElement = errorField;
                            }
                        }
                    }
                );

                // Scroll to the first error message
                if (firstErrorElement) {
                    firstErrorElement.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;

            this.loading = false;
        }
    },
}));

Alpine.data("b2bRequestFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);

        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }

            this.successMessage = data.message || "Request submitted successfully!";

            // Reset form after successful submission
            form.reset();

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                let firstErrorElement = null;

                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );

                        if (errorField) {
                            errorField.innerText = messages[0]; // Show first error message

                            // Capture the first error element to scroll to
                            if (!firstErrorElement) {
                                firstErrorElement = errorField;
                            }
                        }
                    }
                );

                // Scroll to the first error message
                if (firstErrorElement) {
                    firstErrorElement.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;
            this.loading = false;
        }
    },
}));

Alpine.data("profileFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);

        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }

            this.successMessage = data.message || "Login successful!";

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                let firstErrorElement = null;

                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );

                        if (errorField) {
                            errorField.innerText = messages[0]; // Show first error message

                            // Capture the first error element to scroll to
                            if (!firstErrorElement) {
                                firstErrorElement = errorField;
                            }
                        }
                    }
                );

                // Scroll to the first error message
                if (firstErrorElement) {
                    firstErrorElement.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;

            this.loading = false;
        }
    },
}));

// Add this to your app.js file along with your other Alpine.js components

// Add this to your app.js file along with your other Alpine.js components

Alpine.data("b2bRequestFormHandler", (url) => ({
    loading: false,
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        this.loading = true;
        this.successMessage = "";
        this.errorMessage = "";

        let form = event.target;
        let formData = new FormData(form);

        // make the submit button disabled
        form.querySelector('button[type="submit"]').disabled = true;

        // Clear previous validation errors
        document.querySelectorAll(".invalid-feedback").forEach((el) => {
            el.innerText = "";
        });

        try {
            let response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            });

            let contentType = response.headers.get("content-type");

            // Check if response is JSON
            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Received non-JSON response:", text); // Debugging
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }

            this.successMessage = data.message || "Request submitted successfully!";

            // Reset form after successful submission
            form.reset();

            if (data.hasRedirect) {
                setTimeout(() => {
                    window.location.href = data.url || window.location.href;
                }, 1000);
            }
        } catch (error) {
            if (error.status === 422) {
                let firstErrorElement = null;

                // Display validation errors under each input
                Object.entries(error.data.errors).forEach(
                    ([field, messages]) => {
                        let errorField = document.getElementById(
                            `${field}Message`
                        );

                        if (errorField) {
                            errorField.innerText = messages[0]; // Show first error message

                            // Capture the first error element to scroll to
                            if (!firstErrorElement) {
                                firstErrorElement = errorField;
                            }
                        }
                    }
                );

                // Scroll to the first error message
                if (firstErrorElement) {
                    firstErrorElement.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            } else if (error.status === 400) {
                // Display general error in the error-container
                this.errorMessage = error.data.message || "Invalid request.";
            } else {
                // Handle unexpected errors
                this.errorMessage = "Something went wrong. Please try again.";
            }
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;
            this.loading = false;
        }
    },
}));

Alpine.data("logoutHandler", (url) => ({
    successMessage: "",
    errorMessage: "",

    async submitForm(event) {
        event.preventDefault();

        let form = event.target;
        let formData = new FormData(form);
        let title = form.getAttribute("data-title");
        let description = form.getAttribute("data-description");
        let confirm = form.getAttribute("data-confirm");
        let cancel = form.getAttribute("data-cancel");
        let successTitle = form.getAttribute("data-success-title");
        let successDescription = form.getAttribute("data-success-description");

        Swal.fire({
            title: title,
            text: description,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: confirm,
            cancelButtonText: cancel,
            backdrop: `
                rgba(205,77,51,0.8)
                url("../../images/bye.png")
                left top
                no-repeat
            `,
        }).then(async (result) => {
            if (result.isConfirmed) {
                this.successMessage = "";
                this.errorMessage = "";

                form.querySelector("button[type=submit]").disabled = true;

                try {
                    let response = await fetch(url, {
                        method: "POST",
                        body: formData,
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector(
                                "meta[name=csrf-token]"
                            ).content,
                            Accept: "application/json",
                        },
                    });

                    let contentType = response.headers.get("content-type");

                    // Ensure response is JSON
                    if (
                        !contentType ||
                        !contentType.includes("application/json")
                    ) {
                        let text = await response.text();
                        console.error("Received non-JSON response:", text);
                        throw new Error("Unexpected server response.");
                    }

                    let data = await response.json();

                    if (!response.ok) {
                        throw { status: response.status, data };
                    }

                    this.successMessage = data.message || "Logout successful!";

                    Swal.fire({
                        title: successTitle,
                        text: successDescription,
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false,
                    }).then(() => {
                        if (data.hasRedirect) {
                            window.location.reload();
                        }
                    });
                } catch (error) {
                    this.errorMessage =
                        error.data.message || "Invalid request.";

                    Swal.fire("Error", this.errorMessage, "error");
                } finally {
                }
            }
        });
    },
}));

Alpine.data("favoriteHandler", (experienceId) => ({
    isFavorite: false,
    async toggleFavorite() {
        try {
            let response = await fetch(`/favorite/${experienceId}`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        "meta[name=csrf-token]"
                    ).content,
                    Accept: "application/json",
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({}),
            });

            let contentType = response.headers.get("content-type");

            if (!contentType || !contentType.includes("application/json")) {
                let text = await response.text();
                console.error("Non-JSON response:", text);
                throw new Error("Unexpected server response.");
            }

            let data = await response.json();

            if (!response.ok) {
                throw { status: response.status, data };
            }

            this.isFavorite = data.isFavorite;
        } catch (error) {
            console.error("Error:", error.data?.message || "Invalid request.");
        }
    },
}));

document.addEventListener("DOMContentLoaded", function () {
    let fileInput = document.getElementById("fileInput");
    if (fileInput) {
        fileInput.addEventListener("change", function (event) {
            const preview = document.getElementById("preview_img");
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function () {
                    preview.src = reader.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const loaderContentDivs = document.querySelectorAll(".loader-content");
    const actualContentDivs = document.querySelectorAll(".actual-content");

    // Delay 1 second before hiding the skeleton and showing the real content
    setTimeout(() => {
        loaderContentDivs.forEach((div) => {
            div.classList.add("hidden");
        });

        actualContentDivs.forEach((div) => {
            div.classList.remove("hidden");
        });
    }, 1000);
});

// ✅ Start Alpine after defining components
Alpine.start();

//--------------------------------Tabs Filter Slider--------------------------------------//
document.addEventListener("DOMContentLoaded", function () {
    const tabsFilterSwiper = new Swiper(".tabs-filter-swiper", {
        modules: [Navigation],
        slidesPerView: 1,
        spaceBetween: 8,
        freeMode: false,
        watchSlidesProgress: true,
        breakpoints: {
            320: {
                slidesPerView: 1,
                spaceBetween: 8,
            },
            768: {
                slidesPerView: 1,
                spaceBetween: 8,
                enabled: true
            },
        },
    });
});

const protectedImages = document.querySelectorAll('.protected-img');

protectedImages.forEach((img) => {
  img.addEventListener('contextmenu', (e) => {
    e.preventDefault();
  });
});
// function protectPopupImages() {
//     // Protect main popup image
//     const popupImage = document.getElementById('popup-image');
//     if (popupImage) {
//         popupImage.addEventListener('contextmenu', (e) => {
//             e.preventDefault();
//         });
//     }

//     // Protect all thumbnail images in the popup
//     const popupThumbnails = document.querySelectorAll('#thumbnail-slider-gallery img');
//     popupThumbnails.forEach((img) => {
//         img.addEventListener('contextmenu', (e) => {
//             e.preventDefault();
//         });
//     });
// }
window.protectPopupImages = function() {
    const popupImage = document.getElementById('popup-image');
        if (popupImage) {
            // Multiple event listeners for better protection
            popupImage.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                return false;
            });
            
            popupImage.addEventListener('mousedown', (e) => {
                if (e.button === 2) { // Right click
                    e.preventDefault();
                    return false;
                }
            });
            
            popupImage.addEventListener('dragstart', (e) => {
                e.preventDefault();
                return false;
            });
            
            // Add attributes for extra protection
            popupImage.setAttribute('draggable', 'false');
            popupImage.setAttribute('oncontextmenu', 'return false;');
            popupImage.setAttribute('ondragstart', 'return false;');
        }
        // Protect all thumbnail images in the popup
        const popupThumbnails = document.querySelectorAll('#thumbnail-slider-gallery img');
        popupThumbnails.forEach((img) => {
            img.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                return false;
            });
            
            img.addEventListener('mousedown', (e) => {
                if (e.button === 2) {
                    e.preventDefault();
                    return false;
                }
            });
            
            img.addEventListener('dragstart', (e) => {
                e.preventDefault();
                return false;
            });
            
            img.setAttribute('draggable', 'false');
            img.setAttribute('oncontextmenu', 'return false;');
            img.setAttribute('ondragstart', 'return false;');
        });

        // Protect the entire popup container
        const galleryPopup = document.getElementById('gallery-popup');
        if (galleryPopup) {
            galleryPopup.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                return false;
            });
        }
    }


