/**
 * Coastal Kitchen Bistro - Reservations JavaScript
 * 
 * This file contains functionality specific to the restaurant reservation system,
 * including Setmore integration and form handling.
 */

(function($) {
    'use strict';

    // Reservation system variables
    var $reservationForm = $('#reservation-form'),
        $dateInput = $('#reservation-date'),
        $timeInput = $('#reservation-time'),
        $partyInput = $('#party-size'),
        $specialRequestsInput = $('#special-requests'),
        $availabilityResults = $('.availability-results'),
        $timeSlots = $('.time-slots'),
        $confirmationSection = $('.reservation-confirmation'),
        $loadingIndicator = $('.reservation-loading');

    /**
     * Initialize reservation system
     */
    function initReservationSystem() {
        setupDatepicker();
        setupTimepicker();
        setupAvailabilityCheck();
        setupFormSubmission();
        setupSetmoreIntegration();
    }

    /**
     * Setup datepicker for reservation date
     */
    function setupDatepicker() {
        if ($dateInput.length && $.fn.datepicker) {
            var today = new Date();
            
            $dateInput.datepicker({
                minDate: today,
                maxDate: '+3M',
                dateFormat: 'mm/dd/yy',
                showOtherMonths: true,
                selectOtherMonths: true,
                beforeShowDay: function(date) {
                    // Custom logic for unavailable dates could go here
                    // For now, just making Mondays unavailable as an example
                    var day = date.getDay();
                    return [day !== 1, ''];
                },
                onSelect: function(dateText) {
                    // When a date is selected, check for available time slots
                    checkTimeAvailability(dateText);
                }
            });
            
            // Set default date to tomorrow
            var tomorrow = new Date();
            tomorrow.setDate(today.getDate() + 1);
            $dateInput.datepicker('setDate', tomorrow);
        }
    }

    /**
     * Setup timepicker for reservation time
     */
    function setupTimepicker() {
        if ($timeInput.length && $.fn.timepicker) {
            $timeInput.timepicker({
                'minTime': '11:00am',
                'maxTime': '9:30pm',
                'step': 15,
                'disableTimeRanges': [
                    ['2:30pm', '5:00pm'] // Closed between lunch and dinner
                ],
                'forceRoundTime': true,
                'scrollDefault': '7:00pm'
            });
        }
    }

    /**
     * Check available time slots for selected date
     */
    function checkTimeAvailability(dateText) {
        if (!dateText) return;
        
        $loadingIndicator.show();
        $timeSlots.empty();
        
        // Get day of week from selected date
        var selectedDate = new Date(dateText);
        var dayOfWeek = selectedDate.getDay();
        
        // Make Ajax request to check availability
        $.ajax({
            url: coastalKitchenData.ajax_url,
            type: 'post',
            data: {
                action: 'check_reservation_availability',
                date: dateText,
                nonce: coastalKitchenData.nonce
            },
            success: function(response) {
                if (response.success) {
                    displayTimeSlots(response.data.available_times);
                } else {
                    $timeSlots.html('<p class="error">' + response.data.message + '</p>');
                }
            },
            error: function() {
                $timeSlots.html('<p class="error">There was an error checking availability. Please try again.</p>');
            },
            complete: function() {
                $loadingIndicator.hide();
                $availabilityResults.show();
            }
        });
    }

    /**
     * Display available time slots
     */
    function displayTimeSlots(availableTimes) {
        if (!availableTimes || availableTimes.length === 0) {
            $timeSlots.html('<p>No available times for this date. Please select another date.</p>');
            return;
        }
        
        var html = '<div class="time-slot-list">';
        
        // Group times by meal period
        var lunchTimes = [];
        var dinnerTimes = [];
        
        $.each(availableTimes, function(index, time) {
            var hour = parseInt(time.split(':')[0]);
            if (hour < 16) { // Before 4pm is lunch
                lunchTimes.push(time);
            } else {
                dinnerTimes.push(time);
            }
        });
        
        // Add lunch times
        if (lunchTimes.length > 0) {
            html += '<div class="time-period"><h4>Lunch</h4><div class="time-buttons">';
            $.each(lunchTimes, function(index, time) {
                html += '<button type="button" class="time-slot-button" data-time="' + time + '">' + formatTimeDisplay(time) + '</button>';
            });
            html += '</div></div>';
        }
        
        // Add dinner times
        if (dinnerTimes.length > 0) {
            html += '<div class="time-period"><h4>Dinner</h4><div class="time-buttons">';
            $.each(dinnerTimes, function(index, time) {
                html += '<button type="button" class="time-slot-button" data-time="' + time + '">' + formatTimeDisplay(time) + '</button>';
            });
            html += '</div></div>';
        }
        
        html += '</div>';
        $timeSlots.html(html);
        
        // Handle time slot selection
        $('.time-slot-button').on('click', function() {
            $('.time-slot-button').removeClass('selected');
            $(this).addClass('selected');
            $timeInput.val($(this).data('time'));
            
            // Scroll to party size field
            $('html, body').animate({
                scrollTop: $partyInput.offset().top - 100
            }, 500);
            $partyInput.focus();
        });
    }

    /**
     * Format time for display (24h to 12h)
     */
    function formatTimeDisplay(time) {
        var timeParts = time.split(':');
        var hour = parseInt(timeParts[0]);
        var minute = timeParts[1];
        var period = hour >= 12 ? 'PM' : 'AM';
        
        // Convert 24-hour to 12-hour format
        hour = hour % 12;
        hour = hour ? hour : 12; // Convert 0 to 12 for midnight
        
        return hour + ':' + minute + ' ' + period;
    }

    /**
     * Setup form submission handling
     */
    function setupFormSubmission() {
        if ($reservationForm.length) {
            $reservationForm.on('submit', function(e) {
                e.preventDefault();
                
                // Validate form
                if (!validateReservationForm()) {
                    return;
                }
                
                $loadingIndicator.show();
                
                // Get form data
                var formData = {
                    action: 'submit_reservation',
                    date: $dateInput.val(),
                    time: $timeInput.val(),
                    party_size: $partyInput.val(),
                    name: $('#customer-name').val(),
                    email: $('#customer-email').val(),
                    phone: $('#customer-phone').val(),
                    special_requests: $specialRequestsInput.val(),
                    nonce: coastalKitchenData.nonce
                };
                
                // Submit form via Ajax
                $.ajax({
                    url: coastalKitchenData.ajax_url,
                    type: 'post',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            showConfirmation(response.data);
                        } else {
                            showError(response.data.message);
                        }
                    },
                    error: function() {
                        showError('There was an error submitting your reservation. Please try again or call us directly.');
                    },
                    complete: function() {
                        $loadingIndicator.hide();
                    }
                });
            });
        }
    }

    /**
     * Validate reservation form
     */
    function validateReservationForm() {
        var isValid = true;
        var errorMessage = '';
        
        // Required fields
        if (!$dateInput.val()) {
            isValid = false;
            errorMessage += 'Please select a date. ';
            $dateInput.addClass('error');
        }
        
        if (!$timeInput.val()) {
            isValid = false;
            errorMessage += 'Please select a time. ';
            $timeInput.addClass('error');
        }
        
        if (!$partyInput.val()) {
            isValid = false;
            errorMessage += 'Please enter your party size. ';
            $partyInput.addClass('error');
        }
        
        if (!$('#customer-name').val()) {
            isValid = false;
            errorMessage += 'Please enter your name. ';
            $('#customer-name').addClass('error');
        }
        
        if (!$('#customer-email').val()) {
            isValid = false;
            errorMessage += 'Please enter your email. ';
            $('#customer-email').addClass('error');
        }
        
        if (!$('#customer-phone').val()) {
            isValid = false;
            errorMessage += 'Please enter your phone number. ';
            $('#customer-phone').addClass('error');
        }
        
        // Validate email format
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if ($('#customer-email').val() && !emailRegex.test($('#customer-email').val())) {
            isValid = false;
            errorMessage += 'Please enter a valid email address. ';
            $('#customer-email').addClass('error');
        }
        
        // Validate phone format
        var phoneRegex = /^\(?([0-9]{3})\)?[-. ]?([0-9]{3})[-. ]?([0-9]{4})$/;
        if ($('#customer-phone').val() && !phoneRegex.test($('#customer-phone').val())) {
            isValid = false;
            errorMessage += 'Please enter a valid phone number. ';
            $('#customer-phone').addClass('error');
        }
        
        // Display error message if validation fails
        if (!isValid) {
            $('.form-error-message').text(errorMessage).show();
            
            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.error').first().offset().top - 100
            }, 500);
        }
        
        return isValid;
    }

    /**
     * Show confirmation message
     */
    function showConfirmation(data) {
        $reservationForm.hide();
        $confirmationSection.show();
        
        // Populate confirmation details
        $('#confirmation-name').text(data.name);
        $('#confirmation-date').text(data.formatted_date);
        $('#confirmation-time').text(data.formatted_time);
        $('#confirmation-party').text(data.party_size);
        $('#confirmation-reference').text(data.reference);
        
        // Scroll to confirmation
        $('html, body').animate({
            scrollTop: $confirmationSection.offset().top - 100
        }, 500);
    }

    /**
     * Show error message
     */
    function showError(message) {
        $('.form-error-message').text(message).show();
        
        // Scroll to error message
        $('html, body').animate({
            scrollTop: $('.form-error-message').offset().top - 100
        }, 500);
    }

    /**
     * Setup Setmore integration
     */
    function setupSetmoreIntegration() {
        var $setmoreButton = $('.setmore-button');
        
        if ($setmoreButton.length) {
            $setmoreButton.on('click', function(e) {
                e.preventDefault();
                
                // If form data is filled, pass it to Setmore
                if ($dateInput.val() && $timeInput.val() && $partyInput.val()) {
                    var setmoreUrl = $(this).attr('href');
                    var queryParams = [];
                    
                    // Add date and time params
                    if ($dateInput.val()) {
                        var dateObj = new Date($dateInput.val());
                        var formattedDate = dateObj.getFullYear() + '-' + 
                                           padNumber(dateObj.getMonth() + 1) + '-' + 
                                           padNumber(dateObj.getDate());
                        queryParams.push('date=' + formattedDate);
                    }
                    
                    if ($timeInput.val()) {
                        queryParams.push('time=' + $timeInput.val());
                    }
                    
                    if ($partyInput.val()) {
                        queryParams.push('party=' + $partyInput.val());
                    }
                    
                    // Add query params to URL
                    if (queryParams.length > 0) {
                        setmoreUrl += (setmoreUrl.indexOf('?') > -1 ? '&' : '?') + queryParams.join('&');
                    }
                    
                    window.open(setmoreUrl, '_blank');
                } else {
                    // If no form data, just open Setmore
                    window.open($(this).attr('href'), '_blank');
                }
            });
        }
    }

    /**
     * Helper function to pad number with leading zero
     */
    function padNumber(num) {
        return num.toString().padStart(2, '0');
    }

    /**
     * Modify Setmore widget if available
     */
    function customizeSetmoreWidget() {
        // Wait for Setmore widget to load
        var checkSetmoreInterval = setInterval(function() {
            if ($('#setmore-iframe').length) {
                clearInterval(checkSetmoreInterval);
                
                // Style the iframe container
                $('#setmore-iframe').parent().css({
                    'border-radius': '8px',
                    'overflow': 'hidden',
                    'box-shadow': '0 4px 15px rgba(0, 0, 0, 0.1)'
                });
                
                // If iframe loaded, customize it
                $('#setmore-iframe').on('load', function() {
                    try {
                        var iframe = document.getElementById('setmore-iframe');
                        var iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                        
                        // Add custom CSS to Setmore iframe
                        var customStyle = document.createElement('style');
                        customStyle.textContent = `
                            body { font-family: 'Montserrat', sans-serif !important; }
                            .appt-btn { background-color: #0c5e86 !important; }
                            .appt-btn:hover { background-color: #e08d3c !important; }
                        `;
                        iframeDoc.head.appendChild(customStyle);
                    } catch (e) {
                        console.log('Could not customize Setmore iframe due to cross-origin policy');
                    }
                });
            }
        }, 500);
    }

    /**
     * Initialize on document ready
     */
    $(document).ready(function() {
        initReservationSystem();
        customizeSetmoreWidget();
        
        // Reset form fields on page load
        $reservationForm.find('input, textarea').removeClass('error');
        $('.form-error-message').hide();
        
        // Clear error on input
        $reservationForm.find('input, select, textarea').on('input', function() {
            $(this).removeClass('error');
        });
    });

})(jQuery);