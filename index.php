<?php
/**
 * Online Student Registration Form
 * File: index.php
 * Purpose: Displays the HTML5 registration form, handles POST submission,
 *          performs server-side validation & sanitization, and renders
 *          the formatted Application Receipt when valid.
 */

// Set default timezone so receipt timestamps match local time (IST)
date_default_timezone_set('Asia/Kolkata');

// Helper function to sanitize output and prevent HTML injection (XSS)
function sanitize_output($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Initialize variables for form fields and state
$is_submitted = false;
$is_valid = false;
$errors = [];

$form_data = [
    'full_name'     => '',
    'email'         => '',
    'mobile'        => '',
    'dob'           => '',
    'gender'        => '',
    'course'        => '',
    'qualification' => '',
    'address'       => '',
    'city'          => '',
    'state'         => '',
    'pin_code'      => ''
];

// Allowed options for server-side validation
$allowed_genders = ['Male', 'Female', 'Other'];
$allowed_courses = ['BCA', 'BSc', 'BE', 'BCom', 'BBA', 'BA', 'MCA', 'MSc'];
$allowed_qualifications = ['10th / SSLC', '12th / PUC', 'Diploma', "Bachelor's Degree", "Master's Degree"];

// Process form submission when request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $is_submitted = true;

    // Collect and trim submitted values
    foreach ($form_data as $key => $default) {
        $form_data[$key] = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }

    // 1. Validate Full Name
    if ($form_data['full_name'] === '') {
        $errors['full_name'] = 'Full Name is required.';
    } elseif (strlen($form_data['full_name']) < 2) {
        $errors['full_name'] = 'Full Name must be at least 2 characters.';
    }

    // 2. Validate Email Address
    if ($form_data['email'] === '') {
        $errors['email'] = 'Email Address is required.';
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid Email Address.';
    }

    // 3. Validate Mobile Number (10 digits)
    if ($form_data['mobile'] === '') {
        $errors['mobile'] = 'Mobile Number is required.';
    } elseif (!preg_match('/^[0-9]{10}$/', $form_data['mobile'])) {
        $errors['mobile'] = 'Mobile Number must be exactly 10 digits.';
    }

    // 4. Validate Date of Birth
    if ($form_data['dob'] === '') {
        $errors['dob'] = 'Date of Birth is required.';
    } else {
        $dob_time = strtotime($form_data['dob']);
        if ($dob_time === false || $dob_time > time()) {
            $errors['dob'] = 'Please enter a valid Date of Birth in the past.';
        }
    }

    // 5. Validate Gender
    if ($form_data['gender'] === '' || !in_array($form_data['gender'], $allowed_genders, true)) {
        $errors['gender'] = 'Please select a valid Gender.';
    }

    // 6. Validate Course Selection
    if ($form_data['course'] === '' || !in_array($form_data['course'], $allowed_courses, true)) {
        $errors['course'] = 'Please select a valid Course.';
    }

    // 7. Validate Highest Qualification
    if ($form_data['qualification'] === '' || !in_array($form_data['qualification'], $allowed_qualifications, true)) {
        $errors['qualification'] = 'Please select your Highest Qualification.';
    }

    // 8. Validate Address
    if ($form_data['address'] === '') {
        $errors['address'] = 'Address is required.';
    }

    // 9. Validate City
    if ($form_data['city'] === '') {
        $errors['city'] = 'City is required.';
    }

    // 10. Validate State
    if ($form_data['state'] === '') {
        $errors['state'] = 'State is required.';
    }

    // 11. Validate PIN Code (6 digits)
    if ($form_data['pin_code'] === '') {
        $errors['pin_code'] = 'PIN Code is required.';
    } elseif (!preg_match('/^[0-9]{6}$/', $form_data['pin_code'])) {
        $errors['pin_code'] = 'PIN Code must be exactly 6 digits.';
    }

    // Check if there are no validation errors
    if (empty($errors)) {
        $is_valid = true;
        $application_id = 'APP-' . date('Y') . '-' . rand(1000, 9999);
        $submitted_at = date('d M Y, h:i A');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Registration Form</title>
    <!-- Link to external CSS stylesheet -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Load jQuery from CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <div class="page-wrapper">
        <?php if ($is_submitted && $is_valid): ?>
            <!-- ================= RESULT PAGE (APPLICATION RECEIPT) ================= -->
            <div class="card receipt-card">
                <div class="receipt-header">
                    <div class="status-badge">Submission Confirmed</div>
                    <h1>Student Application Receipt</h1>
                    <p class="subtitle">Online Student Registration Portal</p>
                    <div class="receipt-meta">
                        <span><strong>Application ID:</strong> <?php echo sanitize_output($application_id); ?></span>
                        <span><strong>Date:</strong> <?php echo sanitize_output($submitted_at); ?></span>
                    </div>
                </div>

                <div class="receipt-body">
                    <table class="receipt-table">
                        <tbody>
                            <tr>
                                <th>Student Name</th>
                                <td><?php echo sanitize_output($form_data['full_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Email Address</th>
                                <td><?php echo sanitize_output($form_data['email']); ?></td>
                            </tr>
                            <tr>
                                <th>Mobile Number</th>
                                <td><?php echo sanitize_output($form_data['mobile']); ?></td>
                            </tr>
                            <tr>
                                <th>Date of Birth</th>
                                <td><?php echo sanitize_output(date('d M Y', strtotime($form_data['dob']))); ?></td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td><?php echo sanitize_output($form_data['gender']); ?></td>
                            </tr>
                            <tr>
                                <th>Selected Course</th>
                                <td><?php echo sanitize_output($form_data['course']); ?></td>
                            </tr>
                            <tr>
                                <th>Highest Qualification</th>
                                <td><?php echo sanitize_output($form_data['qualification']); ?></td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td><?php echo nl2br(sanitize_output($form_data['address'])); ?></td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td><?php echo sanitize_output($form_data['city']); ?></td>
                            </tr>
                            <tr>
                                <th>State</th>
                                <td><?php echo sanitize_output($form_data['state']); ?></td>
                            </tr>
                            <tr>
                                <th>PIN Code</th>
                                <td><?php echo sanitize_output($form_data['pin_code']); ?></td>
                            </tr>
                            <tr>
                                <th>Submission Status</th>
                                <td><span class="status-text">Submitted Successfully</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="receipt-actions no-print">
                    <button type="button" class="btn btn-primary" onclick="window.print();">Print Application</button>
                    <a href="index.php" class="btn btn-secondary">Back to Registration Form</a>
                </div>
            </div>

        <?php else: ?>
            <!-- ================= REGISTRATION FORM ================= -->
            <div class="card form-card">
                <div class="form-header">
                    <h1>Online Student Registration Form</h1>
                    <p class="subtitle">Please fill in all required details carefully to submit your application.</p>
                </div>

                <?php if ($is_submitted && !empty($errors)): ?>
                    <div class="server-error-box">
                        <strong>Please fix the following errors:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo sanitize_output($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- novalidate lets our JS/jQuery show custom error messages near each field -->
                <form id="registrationForm" action="index.php" method="POST" novalidate>
                    <div class="form-grid">
                        <!-- Full Name -->
                        <div class="form-group full-width">
                            <label for="full_name">Full Name <span class="required">*</span></label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                placeholder="Enter your full name"
                                value="<?php echo sanitize_output($form_data['full_name']); ?>"
                                required
                            >
                            <span class="error-msg" id="error_full_name">
                                <?php echo isset($errors['full_name']) ? sanitize_output($errors['full_name']) : ''; ?>
                            </span>
                        </div>

                        <!-- Email Address -->
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="example@email.com"
                                value="<?php echo sanitize_output($form_data['email']); ?>"
                                required
                            >
                            <span class="error-msg" id="error_email">
                                <?php echo isset($errors['email']) ? sanitize_output($errors['email']) : ''; ?>
                            </span>
                        </div>

                        <!-- Mobile Number -->
                        <div class="form-group">
                            <label for="mobile">Mobile Number <span class="required">*</span></label>
                            <input
                                type="tel"
                                id="mobile"
                                name="mobile"
                                placeholder="10-digit mobile number"
                                maxlength="10"
                                value="<?php echo sanitize_output($form_data['mobile']); ?>"
                                required
                            >
                            <span class="error-msg" id="error_mobile">
                                <?php echo isset($errors['mobile']) ? sanitize_output($errors['mobile']) : ''; ?>
                            </span>
                        </div>

                        <!-- Date of Birth -->
                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="required">*</span></label>
                            <input
                                type="date"
                                id="dob"
                                name="dob"
                                value="<?php echo sanitize_output($form_data['dob']); ?>"
                                required
                            >
                            <span class="error-msg" id="error_dob">
                                <?php echo isset($errors['dob']) ? sanitize_output($errors['dob']) : ''; ?>
                            </span>
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label>Gender <span class="required">*</span></label>
                            <div class="radio-group">
                                <label class="radio-label" for="gender_male">
                                    <input type="radio" id="gender_male" name="gender" value="Male" <?php echo ($form_data['gender'] === 'Male') ? 'checked' : ''; ?> required>
                                    Male
                                </label>
                                <label class="radio-label" for="gender_female">
                                    <input type="radio" id="gender_female" name="gender" value="Female" <?php echo ($form_data['gender'] === 'Female') ? 'checked' : ''; ?>>
                                    Female
                                </label>
                                <label class="radio-label" for="gender_other">
                                    <input type="radio" id="gender_other" name="gender" value="Other" <?php echo ($form_data['gender'] === 'Other') ? 'checked' : ''; ?>>
                                    Other
                                </label>
                            </div>
                            <span class="error-msg" id="error_gender">
                                <?php echo isset($errors['gender']) ? sanitize_output($errors['gender']) : ''; ?>
                            </span>
                        </div>

                        <!-- Course Selection -->
                        <div class="form-group">
                            <label for="course">Course Selection <span class="required">*</span></label>
                            <select id="course" name="course" required>
                                <option value="">-- Select Course --</option>
                                <?php foreach ($allowed_courses as $course_option): ?>
                                    <option value="<?php echo sanitize_output($course_option); ?>" <?php echo ($form_data['course'] === $course_option) ? 'selected' : ''; ?>>
                                        <?php echo sanitize_output($course_option); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error-msg" id="error_course">
                                <?php echo isset($errors['course']) ? sanitize_output($errors['course']) : ''; ?>
                            </span>
                        </div>

                        <!-- Highest Qualification -->
                        <div class="form-group">
                            <label for="qualification">Highest Qualification <span class="required">*</span></label>
                            <select id="qualification" name="qualification" required>
                                <option value="">-- Select Qualification --</option>
                                <?php foreach ($allowed_qualifications as $qual_option): ?>
                                    <option value="<?php echo sanitize_output($qual_option); ?>" <?php echo ($form_data['qualification'] === $qual_option) ? 'selected' : ''; ?>>
                                        <?php echo sanitize_output($qual_option); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error-msg" id="error_qualification">
                                <?php echo isset($errors['qualification']) ? sanitize_output($errors['qualification']) : ''; ?>
                            </span>
                        </div>

                        <!-- Address -->
                        <div class="form-group full-width">
                            <label for="address">Address <span class="required">*</span></label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="Enter your residential address"
                                required
                            ><?php echo sanitize_output($form_data['address']); ?></textarea>
                            <span class="error-msg" id="error_address">
                                <?php echo isset($errors['address']) ? sanitize_output($errors['address']) : ''; ?>
                            </span>
                        </div>

                        <!-- City -->
                        <div class="form-group">
                            <label for="city">City <span class="required">*</span></label>
                            <input
                                type="text"
                                id="city"
                                name="city"
                                placeholder="Enter your city"
                                value="<?php echo sanitize_output($form_data['city']); ?>"
                                required
                            >
                            <span class="error-msg" id="error_city">
                                <?php echo isset($errors['city']) ? sanitize_output($errors['city']) : ''; ?>
                            </span>
                        </div>

                        <!-- State -->
                        <div class="form-group">
                            <label for="state">State <span class="required">*</span></label>
                            <input
                                type="text"
                                id="state"
                                name="state"
                                placeholder="Enter your state"
                                value="<?php echo sanitize_output($form_data['state']); ?>"
                                required
                            >
                            <span class="error-msg" id="error_state">
                                <?php echo isset($errors['state']) ? sanitize_output($errors['state']) : ''; ?>
                            </span>
                        </div>

                        <!-- PIN Code -->
                        <div class="form-group">
                            <label for="pin_code">PIN Code <span class="required">*</span></label>
                            <input
                                type="text"
                                id="pin_code"
                                name="pin_code"
                                placeholder="6-digit PIN code"
                                maxlength="6"
                                value="<?php echo sanitize_output($form_data['pin_code']); ?>"
                                required
                            >
                            <span class="error-msg" id="error_pin_code">
                                <?php echo isset($errors['pin_code']) ? sanitize_output($errors['pin_code']) : ''; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Form Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Application</button>
                        <button type="reset" class="btn btn-secondary" id="resetBtn">Reset Form</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- Link to external JavaScript & jQuery validation file -->
    <script src="js/script.js"></script>
</body>
</html>
