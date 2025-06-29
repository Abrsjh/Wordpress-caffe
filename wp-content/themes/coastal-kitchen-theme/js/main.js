/**
 * Coastal Kitchen Bistro - Main JavaScript File
 * 
 * This file contains the main JavaScript functionality for the Coastal Kitchen Bistro theme.
 */

(function($) {
    'use strict';

    // Global variables
    var $window = $(window),
        $body = $('body'),
        $siteHeader = $('.site-header'),
        $mobileMenuToggle = $('.mobile-menu-toggle'),
        $mainNavigation = $('.main-navigation'),
        $menuTabs = $('.menu-tab'),
        $testimonialSlider = $('.testimonial-slider');

    // Initialize the site
    function initSite() {
        setupMobileMenu();
        setupStickyHeader();
        setupMenuTabs();
        setupTestimonialSlider();
        setupLightbox();
        setupScrollToLinks();
        setupAccessibility();
        setupLazyLoading();
    }

    // Mobile Menu
    function setupMobileMenu() {
        $mobileMenuToggle.on('click', function(e) {
            e.preventDefault();
            $mainNavigation.toggleClass('active');
            $(this).attr('aria-expanded', $mainNavigation.hasClass('active'));
            
            // Toggle menu icon
            if ($(this).find('i').hasClass('fa-bars')) {
                $(this).find('i').removeClass('fa-bars').addClass('fa-times');
            } else {
                $(this).find('i').removeClass('fa-times').addClass('fa-bars');
            }
        });

        // Close menu when clicking outside
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.mobile-menu-toggle, .main-navigation').length) {
                if ($mainNavigation.hasClass('active')) {
                    $mainNavigation.removeClass('active');
                    $mobileMenuToggle.attr('aria-expanded', false);
                    $mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                }
            }
        });

        // Handle sub-menu toggles for mobile
        $('.menu-item-has-children > a').after('<span class="sub-menu-toggle"><i class="fas fa-chevron-down" aria-hidden="true"></i></span>');
        
        $('.sub-menu-toggle').on('click', function(e) {
            e.preventDefault();
            $(this).toggleClass('active');
            $(this).siblings('.sub-menu').slideToggle(200);
            
            if ($(this).hasClass('active')) {
                $(this).find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $(this).attr('aria-expanded', true);
            } else {
                $(this).find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $(this).attr('aria-expanded', false);
            }
        });
    }

    // Sticky Header
    function setupStickyHeader() {
        var headerHeight = $siteHeader.outerHeight(),
            scrollPosition = 0,
            lastScrollPosition = 0;

        $window.on('scroll', function() {
            scrollPosition = $window.scrollTop();
            
            // Add sticky class when scrolled down
            if (scrollPosition > headerHeight) {
                $siteHeader.addClass('sticky');
                $body.css('padding-top', headerHeight);
            } else {
                $siteHeader.removeClass('sticky');
                $body.css('padding-top', 0);
            }
            
            // Hide/show header when scrolling up/down
            if (scrollPosition > lastScrollPosition && scrollPosition > headerHeight) {
                // Scrolling down
                $siteHeader.addClass('header-hidden');
            } else {
                // Scrolling up
                $siteHeader.removeClass('header-hidden');
            }
            
            lastScrollPosition = scrollPosition;
        });
    }

    // Menu Tabs
    function setupMenuTabs() {
        if ($menuTabs.length) {
            // Show the first tab by default
            $('.menu-content').eq(0).show().addClass('active');
            $menuTabs.eq(0).addClass('active');
            
            // Handle tab clicks
            $menuTabs.on('click', function() {
                var tabId = $(this).data('tab');
                
                // Remove active class from all tabs and content
                $menuTabs.removeClass('active');
                $('.menu-content').removeClass('active').hide();
                
                // Add active class to clicked tab and its content
                $(this).addClass('active');
                $('#' + tabId).addClass('active').fadeIn(300);
            });
        }
    }

    // Testimonial Slider
    function setupTestimonialSlider() {
        if ($testimonialSlider.length && typeof $.fn.slick !== 'undefined') {
            $testimonialSlider.slick({
                dots: true,
                arrows: false,
                infinite: true,
                speed: 500,
                fade: true,
                cssEase: 'linear',
                autoplay: true,
                autoplaySpeed: 5000,
                adaptiveHeight: true,
                accessibility: true
            });
        }
    }

    // Lightbox for Gallery
    function setupLightbox() {
        if (typeof $.fn.magnificPopup !== 'undefined') {
            $('.gallery-item a, .menu-item-image').magnificPopup({
                type: 'image',
                gallery: {
                    enabled: true
                },
                image: {
                    titleSrc: function(item) {
                        return item.el.attr('title') || item.el.find('img').attr('alt');
                    }
                }
            });
        }
    }

    // Smooth Scroll to Links
    function setupScrollToLinks() {
        $('a[href^="#"]:not([href="#"])').on('click', function(e) {
            var target = $(this.hash);
            
            if (target.length) {
                e.preventDefault();
                
                $('html, body').animate({
                    scrollTop: target.offset().top - $siteHeader.outerHeight() - 20
                }, 800);
                
                // Update URL hash but don't jump
                if (history.pushState) {
                    history.pushState(null, null, this.hash);
                }
                
                // Set focus to the target element for accessibility
                target.attr('tabindex', '-1').focus();
            }
        });
    }

    // Accessibility Improvements
    function setupAccessibility() {
        // Skip Link Focus Fix
        $('.skip-link').on('click', function() {
            var targetId = $(this).attr('href');
            $(targetId).attr('tabindex', '-1').focus();
        });
        
        // Add ARIA attributes to menu items
        $('.menu-item-has-children > a').attr('aria-haspopup', 'true');
        $('.sub-menu').attr('aria-hidden', 'true');
        
        // Enhance keyboard navigation
        $('.main-navigation a, .social-icon a, .btn').on('focus blur', function() {
            $(this).parents('li, .social-icon').toggleClass('focus');
        });
    }

    // Lazy Loading Images
    function setupLazyLoading() {
        if ('loading' in HTMLImageElement.prototype) {
            // Browser supports native lazy loading
            const images = document.querySelectorAll('img[loading="lazy"]');
            images.forEach(img => {
                img.src = img.dataset.src;
                if (img.dataset.srcset) {
                    img.srcset = img.dataset.srcset;
                }
            });
        } else {
            // Fallback for browsers that don't support native lazy loading
            if (typeof $.fn.lazyload !== 'undefined') {
                $('img[data-src]').lazyload({
                    effect: 'fadeIn',
                    threshold: 200
                });
            }
        }
    }

    // Ajax Menu Filter
    function setupMenuFilter() {
        $('.menu-filter-item').on('click', function(e) {
            e.preventDefault();
            
            var $this = $(this),
                category = $this.data('category');
            
            // Update active state
            $('.menu-filter-item').removeClass('active');
            $this.addClass('active');
            
            // Show loading state
            $('.menu-items').addClass('loading');
            
            // Ajax request
            $.ajax({
                url: coastalKitchenData.ajax_url,
                type: 'post',
                data: {
                    action: 'filter_menu',
                    category: category,
                    nonce: coastalKitchenData.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('.menu-items').html(response.data.html);
                    }
                },
                complete: function() {
                    $('.menu-items').removeClass('loading');
                }
            });
        });
    }

    // Reservation Form Validation
    function setupReservationForm() {
        var $reservationForm = $('#reservation-form');
        
        if ($reservationForm.length) {
            $reservationForm.on('submit', function(e) {
                var isValid = true;
                
                // Validate required fields
                $reservationForm.find('[required]').each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        $(this).addClass('error');
                    } else {
                        $(this).removeClass('error');
                    }
                });
                
                // Validate email format
                var $email = $reservationForm.find('input[type="email"]');
                if ($email.length && $email.val()) {
                    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test($email.val())) {
                        isValid = false;
                        $email.addClass('error');
                    }
                }
                
                // Validate phone format
                var $phone = $reservationForm.find('input[type="tel"]');
                if ($phone.length && $phone.val()) {
                    var phoneRegex = /^\(?([0-9]{3})\)?[-. ]?([0-9]{3})[-. ]?([0-9]{4})$/;
                    if (!phoneRegex.test($phone.val())) {
                        isValid = false;
                        $phone.addClass('error');
                    }
                }
                
                // Show error message if validation fails
                if (!isValid) {
                    e.preventDefault();
                    $reservationForm.find('.form-error-message').show();
                    
                    // Scroll to first error
                    $('html, body').animate({
                        scrollTop: $reservationForm.find('.error').first().offset().top - 100
                    }, 500);
                }
            });
            
            // Clear error on input
            $reservationForm.find('input, select, textarea').on('input', function() {
                $(this).removeClass('error');
                if ($reservationForm.find('.error').length === 0) {
                    $reservationForm.find('.form-error-message').hide();
                }
            });
        }
    }

    // Load content when user scrolls into view
    function setupLazyContentLoading() {
        var $lazyLoadSections = $('.lazy-load-section');
        
        if ($lazyLoadSections.length) {
            $window.on('scroll', function() {
                $lazyLoadSections.each(function() {
                    var $section = $(this);
                    
                    if (!$section.hasClass('loaded') && isElementInViewport($section)) {
                        var contentType = $section.data('content-type');
                        var contentId = $section.data('content-id');
                        
                        // Ajax request to load content
                        $.ajax({
                            url: coastalKitchenData.ajax_url,
                            type: 'post',
                            data: {
                                action: 'load_lazy_content',
                                content_type: contentType,
                                content_id: contentId,
                                nonce: coastalKitchenData.nonce
                            },
                            success: function(response) {
                                if (response.success) {
                                    $section.html(response.data.html);
                                    $section.addClass('loaded');
                                    
                                    // Initialize any components in the loaded content
                                    if (contentType === 'testimonials') {
                                        setupTestimonialSlider();
                                    } else if (contentType === 'gallery') {
                                        setupLightbox();
                                    }
                                }
                            }
                        });
                    }
                });
            });
        }
    }

    // Helper function to check if element is in viewport
    function isElementInViewport(el) {
        var rect = el[0].getBoundingClientRect();
        return (
            rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.left <= (window.innerWidth || document.documentElement.clientWidth) &&
            rect.bottom >= 0 &&
            rect.right >= 0
        );
    }

    // Handle page transitions
    function setupPageTransitions() {
        $('a:not([target="_blank"]):not([href^="#"]):not([href^="mailto:"]):not([href^="tel:"])').on('click', function(e) {
            var href = $(this).attr('href');
            
            // Only for internal links
            if (href.indexOf(window.location.hostname) > -1 || href.indexOf('://') === -1) {
                e.preventDefault();
                
                // Add page transition class
                $body.addClass('page-transition-out');
                
                // After animation completes, navigate to the new page
                setTimeout(function() {
                    window.location = href;
                }, 500);
            }
        });
        
        // Add class when page loads
        $window.on('load', function() {
            $body.addClass('page-transition-in');
        });
    }

    // Initialize on document ready
    $(document).ready(function() {
        initSite();
        setupMenuFilter();
        setupReservationForm();
        setupLazyContentLoading();
        setupPageTransitions();
        
        // Init AOS animation library if available
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        }
    });

    // Handle window resize
    $window.on('resize', function() {
        // Reset mobile menu on window resize
        if ($window.width() > 768 && $mainNavigation.hasClass('active')) {
            $mainNavigation.removeClass('active');
            $mobileMenuToggle.attr('aria-expanded', false);
            $mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
        }
    });

    // Handle window load
    $window.on('load', function() {
        // Remove preloader
        $('.preloader').fadeOut(500, function() {
            $(this).remove();
        });
    });

})(jQuery);