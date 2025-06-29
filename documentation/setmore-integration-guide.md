# Setmore Booking Integration Guide
## Coastal Kitchen Bistro Website

### Overview

This document outlines the implementation of Setmore's online booking system for Coastal Kitchen Bistro's WordPress website. The integration enables customers to make online reservations 24/7, reducing phone call volume and streamlining the reservation process. This guide covers the technical implementation, customization options, WordPress integration, and maintenance procedures.

### Table of Contents

1. [Setmore Platform Overview](#1-setmore-platform-overview)
2. [Implementation Process](#2-implementation-process)
3. [WordPress Integration](#3-wordpress-integration)
4. [Custom Styling & Branding](#4-custom-styling--branding)
5. [Data Collection & Management](#5-data-collection--management)
6. [Fallback Systems](#6-fallback-systems)
7. [Mobile Optimization](#7-mobile-optimization)
8. [Testing & Validation](#8-testing--validation)
9. [Maintenance & Updates](#9-maintenance--updates)
10. [Troubleshooting Guide](#10-troubleshooting-guide)

---

### 1. Setmore Platform Overview

**Platform Selection Rationale**

Setmore was selected as the booking platform for Coastal Kitchen Bistro based on the following criteria:

- **Restaurant-specific features**: Support for party size, special occasion notes, and table assignment
- **Customization options**: Ability to match the restaurant's branding and user experience
- **Mobile responsiveness**: Optimized booking experience on smartphones and tablets
- **Integration capabilities**: WordPress plugin and JavaScript API for seamless integration
- **Staff management**: Table assignment and staff scheduling tools
- **Cost-effectiveness**: Pricing structure appropriate for a single-location restaurant

**Key Setmore Features Implemented**

| Feature | Implementation Details |
|---------|------------------------|
| **Online Booking Widget** | Embedded on the reservations page and as a floating button on all pages |
| **Booking Calendar** | Synchronized with the restaurant's opening hours and special events |
| **Staff Assignment** | Tables assigned to specific servers for balanced workload |
| **Email/SMS Notifications** | Automated confirmation, reminder, and follow-up messages |
| **Capacity Management** | Real-time updates to prevent overbooking |
| **Customer Database** | Records of customer preferences and visit history |

---

### 2. Implementation Process

**Step 1: Account Setup**

1. Created a Setmore business account at [setmore.com](https://www.setmore.com/) with the following details:
   - Business type: Restaurant
   - Location: Seattle, WA
   - Services: Dining (categorized by party size)
   - Staff members: Added all servers and sections

2. Configured business profile:
   - Uploaded restaurant logo (250×250 PNG with transparent background)
   - Added business description focusing on unique selling points
   - Set business hours matching the restaurant's actual hours
   - Added holidays and special hours exceptions

**Step 2: Service Configuration**

1. Created reservation "services" based on typical dining experiences:
   ```
   Services:
   - Standard Dining (90 minutes)
   - Extended Dining (120 minutes)
   - Private Dining (variable)
   - Special Event (variable)
   ```

2. Set pricing options as "Free" for standard reservations

3. Configured booking parameters:
   - Minimum advance booking: 1 hour
   - Maximum advance booking: 60 days
   - Cancellation/modification window: 24 hours

**Step 3: Staff & Resources Setup**

1. Added staff members representing server sections or dining areas:
   ```
   Staff/Resources:
   - Main Dining (capacity: 40)
   - Window Section (capacity: 20)
   - Bar Seating (capacity: 12)
   - Outdoor Patio (capacity: 24)
   ```

2. Set working hours for each section:
   - Adjusted seasonal availability for outdoor patio
   - Set preparation times between reservations (15 minutes)

**Step 4: Booking Form Customization**

1. Customized required customer information fields:
   - Name (required)
   - Email (required)
   - Phone (required)
   - Party size (required)
   - Special requests (optional)
   - Special occasion (optional)
   - Dietary restrictions (optional)

2. Added custom fields for restaurant-specific needs:
   - Seating preference (window, standard, bar, outdoor)
   - High chairs needed (number)
   - First visit checkbox

3. Configured booking rules:
   - Limited party sizes based on section capacity
   - Applied buffer times between bookings
   - Set special rules for peak hours

---

### 3. WordPress Integration

**Method 1: Setmore WordPress Plugin**

1. Installed and activated the official Setmore WordPress plugin:
   ```bash
   # Navigate to plugins directory
   cd wp-content/plugins
   
   # Install Setmore plugin
   wp plugin install setmore-appointments --activate
   ```

2. Connected the plugin to the Setmore account:
   - Authenticated using API key from Setmore dashboard
   - Verified connection with test booking

3. Created a custom reservation page using the shortcode:
   ```php
   // Full page booking widget
   [setmore_iframe]
   
   // Booking button
   [setmore_button]
   ```

**Method 2: Custom Integration via JavaScript API**

For deeper integration and customization, we implemented the Setmore JavaScript API:

1. Added the Setmore script to the website header:
   ```php
   // In functions.php
   function coastal_kitchen_enqueue_setmore() {
       wp_enqueue_script(
           'setmore-script',
           'https://my.setmore.com/webapp/js/src/others/setmore_iframe.js',
           array(),
           null,
           true
       );
   }
   add_action('wp_enqueue_scripts', 'coastal_kitchen_enqueue_setmore');
   ```

2. Created a booking widget container:
   ```html
   <div id="setmore-booking-widget" data-setmore-id="YOUR_SETMORE_KEY"></div>
   ```

3. Implemented custom booking button triggers:
   ```javascript
   // In reservations.js
   document.querySelectorAll('.reservation-button').forEach(button => {
       button.addEventListener('click', (e) => {
           e.preventDefault();
           
           // Get any pre-selected options
           const date = button.dataset.date || '';
           const time = button.dataset.time || '';
           const service = button.dataset.service || '';
           
           // Open Setmore booking with pre-filled options
           Setmore.open({
               key: 'YOUR_SETMORE_KEY',
               date: date,
               time: time,
               service: service
           });
       });
   });
   ```

**Method 3: Hybrid Implementation**

We used both methods for different contexts:

- Full-page booking widget on the dedicated reservations page
- Booking buttons throughout the site (menu page, homepage)
- Custom pre-filled booking links for special events

---

### 4. Custom Styling & Branding

**CSS Customization**

1. Applied custom styling to match the restaurant's brand identity:
   ```css
   /* In style.css */
   .setmore-iframe-container {
       max-width: 100%;
       border-radius: 8px;
       overflow: hidden;
       box-shadow: 0 4px 12px rgba(0,0,0,0.1);
   }
   
   /* Style the booking buttons */
   .setmore-button {
       background-color: #D64000; /* Restaurant brand color */
       color: white;
       padding: 12px 24px;
       border-radius: 4px;
       font-weight: 600;
       text-transform: uppercase;
       letter-spacing: 0.5px;
       transition: background-color 0.3s ease;
   }
   
   .setmore-button:hover {
       background-color: #B73600;
   }
   ```

2. Created a custom CSS file for Setmore iframe customization:
   ```css
   /* In setmore-custom.css */
   /* These styles are injected into the Setmore iframe */
   body.setmore-body {
       font-family: 'Montserrat', sans-serif;
   }
   
   .sm-header {
       background-color: #002E47 !important;
   }
   
   .sm-primary-button {
       background-color: #D64000 !important;
   }
   ```

3. Injected custom styles into the Setmore iframe:
   ```javascript
   // In reservations.js
   function customizeSetmoreIframe() {
       const setmoreIframe = document.querySelector('#setmore-iframe');
       if (!setmoreIframe) return;
       
       setmoreIframe.addEventListener('load', () => {
           const iframeDocument = setmoreIframe.contentDocument;
           if (!iframeDocument) return;
           
           const styleElement = iframeDocument.createElement('link');
           styleElement.rel = 'stylesheet';
           styleElement.href = themeDir + '/css/setmore-custom.css';
           iframeDocument.head.appendChild(styleElement);
       });
   }
   
   document.addEventListener('DOMContentLoaded', customizeSetmoreIframe);
   ```

**Brand Consistency Elements**

1. Customized email templates in Setmore dashboard:
   - Added restaurant logo to email header
   - Used brand colors for buttons and accents
   - Matched font styles to website typography
   - Added footer with social media links

2. Modified confirmation and reminder messages:
   - Personalized message tone to match restaurant's voice
   - Added suggestions for wine pairings or specials
   - Included parking information and directions
   - Added cancelation policy reminder

---

### 5. Data Collection & Management

**Reservation Data Collection**

The integration collects the following data points for each reservation:

1. **Essential Information**:
   - Customer name, email, and phone
   - Date and time of reservation
   - Party size
   - Special requests

2. **Enhanced Data** (for CRM purposes):
   - Visit frequency
   - Seating preferences
   - Dietary restrictions
   - Special occasions
   - Referral source

**Data Management & Privacy**

1. Privacy considerations implemented:
   ```php
   // In functions.php
   function coastal_kitchen_setmore_privacy_notice() {
       if (is_page('reservations')) {
           echo '<div class="privacy-notice">';
           echo '<p>We collect reservation information to provide you with the best dining experience. ';
           echo 'Your data is securely stored and never shared with third parties. ';
           echo 'See our <a href="/privacy-policy/">Privacy Policy</a> for details.</p>';
           echo '</div>';
       }
   }
   add_action('wp_footer', 'coastal_kitchen_setmore_privacy_notice');
   ```

2. Data retention policies:
   - Customer data retained for 24 months
   - Option for customers to request data deletion
   - Compliance with GDPR and CCPA requirements

**Reservation Analytics**

1. Implemented dashboard for reservation metrics:
   - Bookings by day/time
   - Average party size
   - Cancellation rate
   - Most requested tables/sections
   - Repeat customer percentage

2. Custom reports for business intelligence:
   ```php
   // In admin/reservations-report.php
   function coastal_kitchen_reservation_report() {
       // Get Setmore API data
       $api_key = get_option('setmore_api_key');
       $from_date = isset($_GET['from']) ? sanitize_text_field($_GET['from']) : date('Y-m-d', strtotime('-30 days'));
       $to_date = isset($_GET['to']) ? sanitize_text_field($_GET['to']) : date('Y-m-d');
       
       $api_url = "https://developer.setmore.com/api/v1/bookingapi/appointments?startDate={$from_date}&endDate={$to_date}";
       $response = wp_remote_get($api_url, array(
           'headers' => array('Authorization' => 'Bearer ' . $api_key)
       ));
       
       if (is_wp_error($response)) {
           echo '<div class="error"><p>Error fetching reservation data.</p></div>';
           return;
       }
       
       $appointments = json_decode(wp_remote_retrieve_body($response), true);
       
       // Process and display data
       // ...
   }
   ```

---

### 6. Fallback Systems

**Offline Booking Handling**

1. Implemented a fallback form for when Setmore is unavailable:
   ```php
   // In template-parts/reservation-fallback.php
   function coastal_kitchen_reservation_fallback() {
       // Check if Setmore is accessible
       $setmore_status = get_transient('setmore_api_status');
       
       if ($setmore_status === 'down') {
           // Display fallback form
           include(get_template_directory() . '/template-parts/reservation-fallback-form.php');
       } else {
           // Display standard Setmore widget
           echo do_shortcode('[setmore_iframe]');
       }
   }
   ```

2. Created a monitoring function to check Setmore availability:
   ```php
   // In includes/setmore-monitor.php
   function check_setmore_availability() {
       $test_url = 'https://my.setmore.com/webapp/js/src/others/setmore_iframe.js';
       $response = wp_remote_head($test_url);
       
       if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
           set_transient('setmore_api_status', 'down', 15 * MINUTE_IN_SECONDS);
       } else {
           set_transient('setmore_api_status', 'up', HOUR_IN_SECONDS);
       }
   }
   add_action('wp_footer', 'check_setmore_availability');
   ```

**Alternative Reservation Methods**

1. Added prominent display of phone reservation option:
   ```php
   // In template-parts/reservation-alternatives.php
   function coastal_kitchen_reservation_alternatives() {
       echo '<div class="reservation-alternatives">';
       echo '<h3>Other Ways to Reserve</h3>';
       echo '<p><strong>By Phone:</strong> Call us at (206) 555-1234</p>';
       echo '<p><strong>By Email:</strong> <a href="mailto:reservations@coastalkitchenbistro.com">reservations@coastalkitchenbistro.com</a></p>';
       echo '</div>';
   }
   ```

2. Implemented click-to-call functionality for mobile users:
   ```html
   <a href="tel:+12065551234" class="mobile-call-button">
       <i class="fas fa-phone"></i> Call for Reservations
   </a>
   ```

---

### 7. Mobile Optimization

**Mobile-Specific Customizations**

1. Implemented responsive design for the booking widget:
   ```css
   /* In style.css */
   @media (max-width: 767px) {
       .setmore-iframe-container {
           height: 600px; /* Optimized height for mobile */
       }
       
       .setmore-button {
           display: block;
           width: 100%;
           padding: 16px; /* Larger touch target */
       }
   }
   ```

2. Added a persistent booking button for mobile:
   ```html
   <div class="mobile-booking-fab">
       <button id="mobile-booking-button" aria-label="Make a Reservation">
           <i class="fas fa-calendar-alt"></i>
       </button>
   </div>
   ```

   ```css
   /* In style.css */
   .mobile-booking-fab {
       display: none;
   }
   
   @media (max-width: 767px) {
       .mobile-booking-fab {
           display: block;
           position: fixed;
           bottom: 20px;
           right: 20px;
           z-index: 999;
       }
       
       .mobile-booking-fab button {
           width: 60px;
           height: 60px;
           border-radius: 50%;
           background-color: #D64000;
           color: white;
           box-shadow: 0 4px 12px rgba(0,0,0,0.2);
           border: none;
           font-size: 24px;
       }
   }
   ```

3. Optimized form fields for mobile input:
   ```javascript
   // In reservations.js
   function optimizeMobileInputs() {
       // Set appropriate input types
       document.querySelectorAll('input[name="phone"]').forEach(input => {
           input.type = 'tel';
       });
       
       document.querySelectorAll('input[name="email"]').forEach(input => {
           input.type = 'email';
       });
       
       // Add datepicker for mobile
       document.querySelectorAll('input[name="date"]').forEach(input => {
           input.type = 'date';
           
           // Set min and max dates
           const today = new Date();
           input.min = today.toISOString().split('T')[0];
           
           const maxDate = new Date();
           maxDate.setDate(today.getDate() + 60); // 60 days in advance
           input.max = maxDate.toISOString().split('T')[0];
       });
   }
   ```

**Performance Considerations**

1. Implemented lazy loading for the booking widget:
   ```javascript
   // In reservations.js
   function lazyLoadSetmore() {
       const setmoreContainer = document.getElementById('setmore-booking-widget');
       if (!setmoreContainer) return;
       
       // Only load Setmore when the container is near viewport
       const observer = new IntersectionObserver((entries) => {
           entries.forEach(entry => {
               if (entry.isIntersecting) {
                   // Add the Setmore script
                   const script = document.createElement('script');
                   script.src = 'https://my.setmore.com/webapp/js/src/others/setmore_iframe.js';
                   document.body.appendChild(script);
                   
                   // Stop observing once loaded
                   observer.disconnect();
               }
           });
       }, { rootMargin: '200px' });
       
       observer.observe(setmoreContainer);
   }
   
   document.addEventListener('DOMContentLoaded', lazyLoadSetmore);
   ```

2. Reduced initial load time by deferring widget initialization:
   ```php
   // In functions.php
   function coastal_kitchen_defer_setmore() {
       if (is_page('reservations')) {
           wp_enqueue_script(
               'setmore-loader',
               get_template_directory_uri() . '/js/setmore-loader.js',
               array(),
               COASTAL_THEME_VERSION,
               true
           );
       }
   }
   add_action('wp_enqueue_scripts', 'coastal_kitchen_defer_setmore');
   ```

---

### 8. Testing & Validation

**Cross-Browser Testing**

The Setmore integration was tested across the following browsers:

| Browser | Version | Desktop | Mobile | Issues Identified & Fixed |
|---------|---------|---------|--------|--------------------------|
| Chrome | 96+ | ✅ | ✅ | None |
| Safari | 15+ | ✅ | ✅ | Date picker format inconsistency (fixed with custom styling) |
| Firefox | 94+ | ✅ | ✅ | None |
| Edge | 96+ | ✅ | N/A | None |
| iOS Safari | 15+ | N/A | ✅ | Form zoom issues (fixed with meta viewport settings) |
| Chrome Android | 96+ | N/A | ✅ | None |
| Samsung Internet | 15+ | N/A | ✅ | Button styling inconsistency (fixed with additional CSS) |

**User Flow Testing**

1. Conducted user testing for key reservation flows:
   - New customer booking a table
   - Returning customer booking a table
   - Modifying an existing reservation
   - Canceling a reservation
   - Special requests handling

2. Identified and resolved UX issues:
   - Added clearer confirmation messaging
   - Improved error handling for unavailable times
   - Enhanced form validation feedback
   - Added progress indicators for multi-step process

**Accessibility Testing**

1. Verified WCAG 2.1 AA compliance:
   - Proper focus management
   - Screen reader compatibility
   - Keyboard navigation support
   - Sufficient color contrast

2. Fixed accessibility issues:
   - Added ARIA labels to interactive elements
   - Improved focus visibility
   - Added skip links for keyboard users
   - Ensured form error messages were properly announced

---

### 9. Maintenance & Updates

**Regular Maintenance Tasks**

| Task | Frequency | Description |
|------|-----------|-------------|
| **API Key Rotation** | Annually | Update the Setmore API key for security |
| **Version Compatibility Check** | After WordPress updates | Verify integration works with latest WP version |
| **Setmore Script Updates** | As needed | Update to latest Setmore JS library |
| **Error Log Monitoring** | Weekly | Check for integration errors or issues |
| **Performance Review** | Monthly | Review booking widget load times |

**Update Procedure**

When updating the Setmore integration:

1. **Backup Current Implementation**:
   ```bash
   # Back up theme files
   cp -r wp-content/themes/coastal-kitchen-theme /backup/themes/
   
   # Back up database
   wp db export setmore_pre_update_backup.sql
   ```

2. **Test Updates in Staging**:
   - Implement changes in a staging environment first
   - Test all reservation flows
   - Verify mobile responsiveness
   - Check for regression issues

3. **Implement Update in Production**:
   - Schedule updates during low-traffic periods
   - Add temporary maintenance notice for booking system
   - Deploy changes
   - Verify functionality
   - Monitor error logs for 24 hours

4. **Document Changes**:
   - Update this integration guide
   - Note any API changes or new features
   - Document any known issues or limitations

---

### 10. Troubleshooting Guide

**Common Issues & Solutions**

| Issue | Possible Causes | Solutions |
|-------|-----------------|-----------|
| **Widget Not Loading** | - JavaScript error<br>- API key issue<br>- Network problem | - Check browser console for errors<br>- Verify API key in settings<br>- Test network connection to Setmore |
| **Booking Form Submission Fails** | - Form validation errors<br>- API connection issue<br>- Server timeout | - Check form field requirements<br>- Verify API connection<br>- Implement fallback form |
| **Styling Inconsistencies** | - CSS conflicts<br>- Iframe limitations<br>- Browser differences | - Use more specific CSS selectors<br>- Implement browser-specific fixes<br>- Use feature detection |
| **Double Bookings** | - Caching issues<br>- Multiple submission<br>- Sync delays | - Disable form caching<br>- Implement submission locking<br>- Add real-time availability check |
| **Mobile Display Problems** | - Responsive design issues<br>- Touch target size<br>- Viewport settings | - Test on actual devices<br>- Increase button sizes<br>- Adjust viewport settings |

**Diagnostic Tools**

1. **Setmore API Test Tool**:
   ```php
   // In admin/tools/setmore-test.php
   function test_setmore_connection() {
       $api_key = get_option('setmore_api_key');
       $test_url = 'https://developer.setmore.com/api/v1/bookingapi/services';
       
       $response = wp_remote_get($test_url, array(
           'headers' => array('Authorization' => 'Bearer ' . $api_key)
       ));
       
       if (is_wp_error($response)) {
           return array(
               'status' => 'error',
               'message' => $response->get_error_message()
           );
       }
       
       $code = wp_remote_retrieve_response_code($response);
       
       if ($code !== 200) {
           return array(
               'status' => 'error',
               'message' => 'API returned status code: ' . $code
           );
       }
       
       return array(
           'status' => 'success',
           'message' => 'Connection successful',
           'data' => json_decode(wp_remote_retrieve_body($response))
       );
   }
   ```

2. **Integration Health Check**:
   ```php
   // In admin/tools/integration-health.php
   function coastal_kitchen_check_setmore_health() {
       $results = array();
       
       // Check if scripts are loading
       $results['scripts'] = coastal_kitchen_check_script_loading();
       
       // Check if API connection is working
       $results['api'] = test_setmore_connection();
       
       // Check if booking widget is displaying
       $results['widget'] = coastal_kitchen_check_widget_display();
       
       // Check for JavaScript errors
       $results['js_errors'] = coastal_kitchen_check_js_errors();
       
       return $results;
   }
   ```

---

### Conclusion

The Setmore booking integration provides Coastal Kitchen Bistro with a robust, user-friendly reservation system that enhances the customer experience while streamlining operations. By following the implementation details and maintenance procedures outlined in this guide, the restaurant can ensure a reliable and effective online booking process.

This integration delivers several key benefits:

1. **24/7 Reservation Capability**: Customers can book at any time, not just during business hours
2. **Reduced Staff Workload**: Fewer phone calls and manual reservation entries
3. **Improved Customer Experience**: Simple, mobile-friendly booking process
4. **Better Resource Management**: Optimized table assignments and staff scheduling
5. **Valuable Customer Data**: Insights for marketing and service improvements

Regular maintenance and updates will ensure the system continues to function optimally and adapt to changing business needs.