/**
 * ESP Theme Main JavaScript
 * 
 * @package ESP_Theme
 */

(function($) {
    'use strict';

    // Document Ready
    $(document).ready(function() {
        ESP.init();
    });

    // ESP Theme Object
    const ESP = {
        init: function() {
            this.heroSlider();
            this.partnersSlider();
            this.mobileMenu();
            this.searchOverlay();
            this.videoModal();
            this.backToTop();
            this.stickyHeader();
            this.smoothScroll();
        },

        // Hero Slider
        heroSlider: function() {
            if ($('.hero-slider').length) {
                new Swiper('.hero-slider', {
                    loop: true,
                    speed: 800,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                });
            }
        },

        // Partners Slider
        partnersSlider: function() {
            // Import/Export Partners Slider
            if ($('#import-export-slider').length) {
                const importExportSlider = new Swiper('#import-export-slider', {
                    loop: true,
                    slidesPerView: 1,
                    spaceBetween: 30,
                    breakpoints: {
                        480: {
                            slidesPerView: 2,
                        },
                        768: {
                            slidesPerView: 3,
                        },
                        1024: {
                            slidesPerView: 4,
                        },
                    },
                });

                // Navigation buttons
                $('[data-slider="import-export"].partners-prev').on('click', function() {
                    importExportSlider.slidePrev();
                });
                $('[data-slider="import-export"].partners-next').on('click', function() {
                    importExportSlider.slideNext();
                });
            }

            // Transport Partners Slider
            if ($('#transport-slider').length) {
                const transportSlider = new Swiper('#transport-slider', {
                    loop: true,
                    slidesPerView: 1,
                    spaceBetween: 30,
                    breakpoints: {
                        480: {
                            slidesPerView: 2,
                        },
                        768: {
                            slidesPerView: 3,
                        },
                        1024: {
                            slidesPerView: 4,
                        },
                    },
                });

                // Navigation buttons
                $('[data-slider="transport"].partners-prev').on('click', function() {
                    transportSlider.slidePrev();
                });
                $('[data-slider="transport"].partners-next').on('click', function() {
                    transportSlider.slideNext();
                });
            }
        },

        // Mobile Menu
        mobileMenu: function() {
            $('.mobile-menu-toggle').on('click', function() {
                $(this).toggleClass('active');
                $('#mobile-nav').toggleClass('active');
                $('body').toggleClass('menu-open');
            });

            // Close menu when clicking on a link
            $('.mobile-nav .mobile-menu a').on('click', function() {
                $('.mobile-menu-toggle').removeClass('active');
                $('#mobile-nav').removeClass('active');
                $('body').removeClass('menu-open');
            });
        },

        // Search Overlay
        searchOverlay: function() {
            $('.search-toggle').on('click', function(e) {
                e.preventDefault();
                $('.search-overlay').addClass('active');
                $('.search-overlay .search-field').focus();
            });

            $('.search-close').on('click', function() {
                $('.search-overlay').removeClass('active');
            });

            // Close on ESC key
            $(document).on('keyup', function(e) {
                if (e.key === 'Escape') {
                    $('.search-overlay').removeClass('active');
                }
            });
        },

        // Video Modal
        videoModal: function() {
            $('.play-button').on('click', function(e) {
                e.preventDefault();
                const videoUrl = $(this).data('video');
                
                if (videoUrl) {
                    // Convert YouTube URL to embed URL
                    let embedUrl = videoUrl;
                    if (videoUrl.includes('youtube.com/watch')) {
                        const videoId = videoUrl.split('v=')[1].split('&')[0];
                        embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                    } else if (videoUrl.includes('youtu.be')) {
                        const videoId = videoUrl.split('youtu.be/')[1];
                        embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                    }

                    $('#video-iframe').attr('src', embedUrl);
                    $('#video-modal').addClass('active');
                }
            });

            // Close video modal
            $('.video-modal-close, #video-modal').on('click', function(e) {
                if (e.target === this) {
                    $('#video-modal').removeClass('active');
                    $('#video-iframe').attr('src', '');
                }
            });
        },

        // Back to Top
        backToTop: function() {
            const $backToTop = $('#back-to-top');

            $(window).on('scroll', function() {
                if ($(this).scrollTop() > 300) {
                    $backToTop.addClass('visible');
                } else {
                    $backToTop.removeClass('visible');
                }
            });

            $backToTop.on('click', function(e) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: 0
                }, 600);
            });
        },

        // Sticky Header
        stickyHeader: function() {
            const $header = $('#site-header');
            let lastScroll = 0;

            $(window).on('scroll', function() {
                const currentScroll = $(this).scrollTop();

                if (currentScroll > 100) {
                    $header.addClass('scrolled');
                } else {
                    $header.removeClass('scrolled');
                }

                lastScroll = currentScroll;
            });
        },

        // Smooth Scroll
        smoothScroll: function() {
            $('a[href^="#"]').on('click', function(e) {
                const target = $(this.getAttribute('href'));
                
                if (target.length) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 600);
                }
            });
        }
    };

})(jQuery);
