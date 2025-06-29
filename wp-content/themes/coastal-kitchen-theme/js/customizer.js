/**
 * Coastal Kitchen Bistro - Customizer JavaScript
 * 
 * Handles real-time preview of customizer changes
 */

(function($) {
    'use strict';

    // Site title and description
    wp.customize('blogname', function(value) {
        value.bind(function(to) {
            $('.site-title a').text(to);
        });
    });
    
    wp.customize('blogdescription', function(value) {
        value.bind(function(to) {
            $('.site-description').text(to);
        });
    });

    // Color Settings
    wp.customize('coastal_kitchen_primary_color', function(value) {
        value.bind(function(to) {
            // Update CSS variables
            document.documentElement.style.setProperty('--ck-primary', to);
            
            // Update inline styles for elements that don't use CSS variables
            let customCSS = `
                a { color: ${to}; }
                .btn-primary { background-color: ${to}; border-color: ${to}; }
                .btn-primary:hover { color: ${to}; }
            `;
            
            // Check if the style element exists, create it if not
            let styleElement = $('#coastal-kitchen-primary-color-css');
            if (styleElement.length === 0) {
                styleElement = $('<style type="text/css" id="coastal-kitchen-primary-color-css"></style>').appendTo('head');
            }
            
            styleElement.html(customCSS);
        });
    });
    
    wp.customize('coastal_kitchen_secondary_color', function(value) {
        value.bind(function(to) {
            // Update CSS variables
            document.documentElement.style.setProperty('--ck-secondary', to);
            
            // Update inline styles
            let customCSS = `
                a:hover { color: ${to}; }
                .btn-secondary { background-color: ${to}; border-color: ${to}; }
                .btn-secondary:hover { color: ${to}; }
                .main-navigation a::after { background-color: ${to}; }
                .menu-tab.active { color: ${to}; border-color: ${to}; }
                .menu-category-title::after { background-color: ${to}; }
                .menu-item-price { color: ${to}; }
                .site-footer a:hover { color: ${to}; }
                .social-icon:hover { background-color: ${to}; }
            `;
            
            let styleElement = $('#coastal-kitchen-secondary-color-css');
            if (styleElement.length === 0) {
                styleElement = $('<style type="text/css" id="coastal-kitchen-secondary-color-css"></style>').appendTo('head');
            }
            
            styleElement.html(customCSS);
        });
    });
    
    wp.customize('coastal_kitchen_accent_color', function(value) {
        value.bind(function(to) {
            document.documentElement.style.setProperty('--ck-accent', to);
        });
    });
    
    wp.customize('coastal_kitchen_dark_color', function(value) {
        value.bind(function(to) {
            document.documentElement.style.setProperty('--ck-dark', to);
            
            let customCSS = `
                h1, h2, h3, h4, h5, h6 { color: ${to}; }
            `;
            
            let styleElement = $('#coastal-kitchen-dark-color-css');
            if (styleElement.length === 0) {
                styleElement = $('<style type="text/css" id="coastal-kitchen-dark-color-css"></style>').appendTo('head');
            }
            
            styleElement.html(customCSS);
        });
    });
    
    wp.customize('coastal_kitchen_background_color', function(value) {
        value.bind(function(to) {
            document.documentElement.style.setProperty('--ck-background', to);
            $('body').css('background-color', to);
        });
    });
    
    wp.customize('coastal_kitchen_text_color', function(value) {
        value.bind(function(to) {
            document.documentElement.style.setProperty('--ck-text', to);
            $('body').css('color', to);
        });
    });
    
    // Typography Settings
    wp.customize('coastal_kitchen_heading_font', function(value) {
        value.bind(function(to) {
            // Load the font if it's not already loaded
            if (to) {
                const fontUrl = 'https://fonts.googleapis.com/css2?family=' + to.replace(' ', '+') + ':wght@400;500;600;700&display=swap';
                if (!$('link[href*="' + to.replace(' ', '+') + '"]').length) {
                    $('head').append('<link href="' + fontUrl + '" rel="stylesheet">');
                }
                
                // Apply the font to headings
                let customCSS = `
                    h1, h2, h3, h4, h5, h6 { font-family: '${to}', serif; }
                `;
                
                let styleElement = $('#coastal-kitchen-heading-font-css');
                if (styleElement.length === 0) {
                    styleElement = $('<style type="text/css" id="coastal-kitchen-heading-font-css"></style>').appendTo('head');
                }
                
                styleElement.html(customCSS);
            }
        });
    });
    
    wp.customize('coastal_kitchen_body_font', function(value) {
        value.bind(function(to) {
            // Load the font if it's not already loaded
            if (to) {
                const fontUrl = 'https://fonts.googleapis.com/css2?family=' + to.replace(' ', '+') + ':wght@400;500;600;700&display=swap';
                if (!$('link[href*="' + to.replace(' ', '+') + '"]').length) {
                    $('head').append('<link href="' + fontUrl + '" rel="stylesheet">');
                }
                
                // Apply the font to body
                let customCSS = `
                    body { font-family: '${to}', sans-serif; }
                `;
                
                let styleElement = $('#coastal-kitchen-body-font-css');
                if (styleElement.length === 0) {
                    styleElement = $('<style type="text/css" id="coastal-kitchen-body-font-css"></style>').appendTo('head');
                }
                
                styleElement.html(customCSS);
            }
        });
    });
    
    wp.customize('coastal_kitchen_base_font_size', function(value) {
        value.bind(function(to) {
            $('body').css('font-size', to + 'px');
        });
    });
    
    // Header Settings
    wp.customize('coastal_kitchen_sticky_header', function(value) {
        value.bind(function(to) {
            if (to) {
                $('.site-header').addClass('sticky-enabled');
            } else {
                $('.site-header').removeClass('sticky-enabled');
            }
        });
    });
    
    wp.customize('coastal_kitchen_transparent_header', function(value) {
        value.bind(function(to) {
            if (to && $('body').hasClass('home')) {
                $('.site-header').addClass('transparent-header');
            } else {
                $('.site-header').removeClass('transparent-header');
            }
        });
    });
    
    wp.customize('coastal_kitchen_header_reservation_button', function(value) {
        value.bind(function(to) {
            if (to) {
                if ($('.header-reservation-button').length === 0) {
                    const buttonText = wp.customize('coastal_kitchen_reservation_button_text').get();
                    const buttonUrl = wp.customize('coastal_kitchen_reservation_button_url').get();
                    $('.main-navigation').after(`<a href="${buttonUrl}" class="btn btn-primary header-reservation-button">${buttonText}</a>`);
                } else {
                    $('.header-reservation-button').show();
                }
            } else {
                $('.header-reservation-button').hide();
            }
        });
    });
    
    wp.customize('coastal_kitchen_reservation_button_text', function(value) {
        value.bind(function(to) {
            $('.header-reservation-button').text(to);
        });
    });
    
    wp.customize('coastal_kitchen_reservation_button_url', function(value) {
        value.bind(function(to) {
            $('.header-reservation-button').attr('href', to);
        });
    });
    
    // Hero Section Settings
    wp.customize('coastal_kitchen_hero_image', function(value) {
        value.bind(function(to) {
            $('.hero-section').css('background-image', 'url(' + to + ')');
        });
    });
    
    wp.customize('coastal_kitchen_hero_overlay_opacity', function(value) {
        value.bind(function(to) {
            const opacity = to / 100;
            let customCSS = `
                .hero-section::before {
                    background-color: rgba(0, 0, 0, ${opacity});
                }
            `;
            
            let styleElement = $('#coastal-kitchen-hero-overlay-css');
            if (styleElement.length === 0) {
                styleElement = $('<style type="text/css" id="coastal-kitchen-hero-overlay-css"></style>').appendTo('head');
            }
            
            styleElement.html(customCSS);
        });
    });
    
    wp.customize('coastal_kitchen_hero_title', function(value) {
        value.bind(function(to) {
            $('.hero-title').text(to);
        });
    });
    
    wp.customize('coastal_kitchen_hero_subtitle', function(value) {
        value.bind(function(to) {
            $('.hero-subtitle').text(to);
        });
    });
    
    wp.customize('coastal_kitchen_hero_cta_text', function(value) {
        value.bind(function(to) {
            $('.hero-primary-cta').text(to);
        });
    });
    
    wp.customize('coastal_kitchen_hero_cta_url', function(value) {
        value.bind(function(to) {
            $('.hero-primary-cta').attr('href', to);
        });
    });
    
    wp.customize('coastal_kitchen_hero_secondary_cta_text', function(value) {
        value.bind(function(to) {
            $('.hero-secondary-cta').text(to);
        });
    });
    
    wp.customize('coastal_kitchen_hero_secondary_cta_url', function(value) {
        value.bind(function(to) {
            $('.hero-secondary-cta').attr('href', to);
        });
    });
    
    // Featured Sections
    wp.customize('coastal_kitchen_show_about_section', function(value) {
        value.bind(function(to) {
            if (to) {
                $('.about-section').show();
            } else {
                $('.about-section').hide();
            }
        });
    });
    
    wp.customize('coastal_kitchen_show_menu_section', function(value) {
        value.bind(function(to) {
            if (to) {
                $('.menu-section').show();
            } else {
                $('.menu-section').hide();
            }
        });
    });
    
    wp.customize('coastal_kitchen_show_testimonials_section', function(value) {
        value.bind(function(to) {
            if (to) {
                $('.testimonials-section').show();
            } else {
                $('.testimonials-section').hide();
            }
        });
    });
    
    wp.customize('coastal_kitchen_show_events_section', function(value) {
        value.bind(function(to) {
            if (to) {
                $('.events-section').show();
            } else {
                $('.events-section').hide();
            }
        });
    });
    
    // Section Order - This requires a page reload to take effect
    
    // Footer Settings
    wp.customize('coastal_kitchen_footer_bg_color', function(value) {
        value.bind(function(to) {
            $('.site-footer').css('background-color', to);
        });
    });
    
    wp.customize('coastal_kitchen_footer_text_color', function(value) {
        value.bind(function(to) {
            $('.site-footer').css('color', to);
            $('.site-footer h3').css('color', to);
            
            // Handle footer links with opacity
            let customCSS = `
                .site-footer a {
                    color: ${hexToRgba(to, 0.7)};
                }
            `;
            
            let styleElement = $('#coastal-kitchen-footer-text-color-css');
            if (styleElement.length === 0) {
                styleElement = $('<style type="text/css" id="coastal-kitchen-footer-text-color-css"></style>').appendTo('head');
            }
            
            styleElement.html(customCSS);
        });
    });
    
    wp.customize('coastal_kitchen_copyright_text', function(value) {
        value.bind(function(to) {
            $('.footer-copyright').html(to);
        });
    });
    
    // Mobile Settings
    wp.customize('coastal_kitchen_mobile_menu_style', function(value) {
        value.bind(function(to) {
            // Remove existing classes
            $('.main-navigation').removeClass('menu-style-slide menu-style-drawer menu-style-full');
            // Add the new class
            $('.main-navigation').addClass('menu-style-' + to);
        });
    });
    
    wp.customize('coastal_kitchen_back_to_top', function(value) {
        value.bind(function(to) {
            if (to) {
                if ($('.back-to-top').length === 0) {
                    $('body').append('<a href="#" class="back-to-top"><i class="fas fa-arrow-up" aria-hidden="true"></i><span class="screen-reader-text">Back to top</span></a>');
                } else {
                    $('.back-to-top').show();
                }
            } else {
                $('.back-to-top').hide();
            }
        });
    });
    
    // Helper function to convert hex color to rgba
    function hexToRgba(hex, alpha) {
        // Remove the hash if it exists
        hex = hex.replace('#', '');
        
        // Parse the hex values
        const r = parseInt(hex.length === 3 ? hex.slice(0, 1).repeat(2) : hex.slice(0, 2), 16);
        const g = parseInt(hex.length === 3 ? hex.slice(1, 2).repeat(2) : hex.slice(2, 4), 16);
        const b = parseInt(hex.length === 3 ? hex.slice(2, 3).repeat(2) : hex.slice(4, 6), 16);
        
        // Return the rgba value
        return `rgba(${r}, ${g}, ${b}, ${alpha})`;
    }

})(jQuery);