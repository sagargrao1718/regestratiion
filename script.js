/*
 * Online Student Registration Form
 * File: js/script.js
 * Purpose: Performs client-side validation using JavaScript and jQuery,
 *          displays inline error messages, and asks for confirmation
 *          before submitting a valid form.
 */

$(document).ready(function () {
    // Helper function to show an error message near a field
    function showError(fieldId, errorId, message) {
        $(errorId).text(message);
        if (fieldId) {
            $(fieldId).addClass('input-error');
        }
    }

    // Helper function to clear an error message
    function clearError(fieldId, errorId) {
        $(errorId).text('');
        if (fieldId) {
            $(fieldId).removeClass('input-error');
        }
    }

    // Individual field validation functions
    function validateFullName() {
        var val = $.trim($('#full_name').val());
        if (val === '') {
            showError('#full_name', '#error_full_name', 'Full Name is required.');
            return false;
        }
        if (val.length < 2) {
            showError('#full_name', '#error_full_name', 'Full Name must be at least 2 characters.');
            return false;
        }
        clearError('#full_name', '#error_full_name');
        return true;
    }

    function validateEmail() {
        var val = $.trim($('#email').val());
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (val === '') {
            showError('#email', '#error_email', 'Email Address is required.');
            return false;
        }
        if (!emailPattern.test(val)) {
            showError('#email', '#error_email', 'Please enter a valid Email Address.');
            return false;
        }
        clearError('#email', '#error_email');
        return true;
    }

    function validateMobile() {
        var val = $.trim($('#mobile').val());
        var mobilePattern = /^[0-9]{10}$/;
        if (val === '') {
            showError('#mobile', '#error_mobile', 'Mobile Number is required.');
            return false;
        }
        if (!mobilePattern.test(val)) {
            showError('#mobile', '#error_mobile', 'Mobile Number must be exactly 10 digits.');
            return false;
        }
        clearError('#mobile', '#error_mobile');
        return true;
    }

    function validateDob() {
        var val = $('#dob').val();
        if (val === '') {
            showError('#dob', '#error_dob', 'Date of Birth is required.');
            return false;
        }
        var selectedDate = new Date(val);
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        if (selectedDate > today) {
            showError('#dob', '#error_dob', 'Date of Birth cannot be in the future.');
            return false;
        }
        clearError('#dob', '#error_dob');
        return true;
    }

    function validateGender() {
        if ($('input[name="gender"]:checked').length === 0) {
            showError(null, '#error_gender', 'Please select your Gender.');
            return false;
        }
        clearError(null, '#error_gender');
        return true;
    }

    function validateCourse() {
        if ($('#course').val() === '') {
            showError('#course', '#error_course', 'Please select a Course.');
            return false;
        }
        clearError('#course', '#error_course');
        return true;
    }

    function validateQualification() {
        if ($('#qualification').val() === '') {
            showError('#qualification', '#error_qualification', 'Please select your Highest Qualification.');
            return false;
        }
        clearError('#qualification', '#error_qualification');
        return true;
    }

    function validateAddress() {
        var val = $.trim($('#address').val());
        if (val === '') {
            showError('#address', '#error_address', 'Address is required.');
            return false;
        }
        clearError('#address', '#error_address');
        return true;
    }

    function validateCity() {
        var val = $.trim($('#city').val());
        if (val === '') {
            showError('#city', '#error_city', 'City is required.');
            return false;
        }
        clearError('#city', '#error_city');
        return true;
    }

    function validateState() {
        var val = $.trim($('#state').val());
        if (val === '') {
            showError('#state', '#error_state', 'State is required.');
            return false;
        }
        clearError('#state', '#error_state');
        return true;
    }

    function validatePinCode() {
        var val = $.trim($('#pin_code').val());
        var pinPattern = /^[0-9]{6}$/;
        if (val === '') {
            showError('#pin_code', '#error_pin_code', 'PIN Code is required.');
            return false;
        }
        if (!pinPattern.test(val)) {
            showError('#pin_code', '#error_pin_code', 'PIN Code must be exactly 6 digits.');
            return false;
        }
        clearError('#pin_code', '#error_pin_code');
        return true;
    }

    // Restrict Mobile and PIN Code inputs to digits only as user types
    $('#mobile, #pin_code').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Live validation when user leaves or changes a field
    $('#full_name').on('blur input', validateFullName);
    $('#email').on('blur input', validateEmail);
    $('#mobile').on('blur input', validateMobile);
    $('#dob').on('blur change', validateDob);
    $('input[name="gender"]').on('change', validateGender);
    $('#course').on('change blur', validateCourse);
    $('#qualification').on('change blur', validateQualification);
    $('#address').on('blur input', validateAddress);
    $('#city').on('blur input', validateCity);
    $('#state').on('blur input', validateState);
    $('#pin_code').on('blur input', validatePinCode);

    // Clear all errors when Reset button is clicked
    $('#resetBtn').on('click', function () {
        $('.error-msg').text('');
        $('.input-error').removeClass('input-error');
    });

    // Validate all fields on form submit
    $('#registrationForm').on('submit', function (event) {
        var isFormValid = true;

        if (!validateFullName()) isFormValid = false;
        if (!validateEmail()) isFormValid = false;
        if (!validateMobile()) isFormValid = false;
        if (!validateDob()) isFormValid = false;
        if (!validateGender()) isFormValid = false;
        if (!validateCourse()) isFormValid = false;
        if (!validateQualification()) isFormValid = false;
        if (!validateAddress()) isFormValid = false;
        if (!validateCity()) isFormValid = false;
        if (!validateState()) isFormValid = false;
        if (!validatePinCode()) isFormValid = false;

        if (!isFormValid) {
            event.preventDefault();
            // Scroll to the first visible error
            var firstError = $('.input-error').first();
            if (firstError.length) {
                $('html, body').animate({
                    scrollTop: firstError.offset().top - 80
                }, 300);
            }
            return false;
        }

        // Ask for user confirmation before submitting
        var confirmed = window.confirm('Are you sure you want to submit your application?');
        if (!confirmed) {
            event.preventDefault();
            return false;
        }
    });
});
