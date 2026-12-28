<?php
require_once 'includes/functions.php';
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('apply_leave.php');
}
if (!csrf_valid()) {
    // Also happens when the upload is bigger than PHP's post_max_size
    $_SESSION['errors'] = ['Your form could not be accepted. Refresh the page, use a file under 2 MB and try again.'];
    redirect('apply_leave.php');
}

// Read and trim every text field
$fields = ['employee_id', 'employee_name', 'email', 'phone', 'department', 'other_department',
           'designation', 'leave_type', 'start_date', 'end_date', 'reason', 'address'];
$data = [];
foreach ($fields as $field) {
    $value = $_POST[$field] ?? '';
    $data[$field] = is_string($value) ? trim($value) : '';
}
$options = array_intersect(LEAVE_OPTIONS, (array) ($_POST['leave_options'] ?? []));
$errors = [];

// Required fields
foreach ($data as $field => $value) {
    if ($value === '' && $field !== 'other_department') {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
    }
}
if (!preg_match('/^[A-Za-z0-9-]{2,20}$/', $data['employee_id'])) $errors[] = 'Employee ID: use 2-20 letters, numbers or hyphens.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[6-9][0-9]{9}$/', $data['phone'])) $errors[] = 'Enter a valid 10-digit mobile number.';
if (!in_array($data['department'], DEPARTMENTS)) $errors[] = 'Choose a valid department.';
if (!in_array($data['leave_type'], LEAVE_TYPES)) $errors[] = 'Choose a valid leave type.';
if ($data['department'] === 'Other' && $data['other_department'] === '') $errors[] = 'Enter your department name.';

// Column length limits
$limits = ['employee_name' => 100, 'email' => 100, 'designation' => 100, 'other_department' => 50, 'reason' => 1000, 'address' => 500];
foreach ($limits as $field => $max) {
    if (mb_strlen($data[$field]) > $max) $errors[] = ucfirst(str_replace('_', ' ', $field)) . " is longer than $max characters.";
}

// Dates and number of days (calculated again on the server)
$start = DateTime::createFromFormat('!Y-m-d', $data['start_date']);
$end = DateTime::createFromFormat('!Y-m-d', $data['end_date']);
$total_days = 0;
if (!$start || !$end || $start->format('Y-m-d') !== $data['start_date'] || $end->format('Y-m-d') !== $data['end_date']) {
    $errors[] = 'Enter valid dates.';
} elseif ($end < $start) {
    $errors[] = 'End date cannot be before the start date.';
} else {
    $total_days = $start->diff($end)->days + 1;
    if ($total_days > 365) $errors[] = 'Leave cannot be longer than 365 days.';
}

// File checks
$file = $_FILES['document'] ?? null;
$has_file = $file && $file['error'] !== UPLOAD_ERR_NO_FILE;
$extension = '';
if ($has_file) {
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_FILE_SIZE) {
        $errors[] = 'Upload failed. The file must be 2 MB or smaller.';
    } else {
        $allowed = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$extension]) || $allowed[$extension] !== $mime) {
            $errors[] = 'Only real PDF, JPG or PNG files are allowed.';
        }
    }
} elseif (in_array('Medical Certificate Attached', $options)) {
    $errors[] = 'Attach the medical certificate, or untick that box.';
}

// Save the file under a random name
$document = null;
if (!$errors && $has_file) {
    $document = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $document)) {
        $errors[] = 'The file could not be saved. Check the uploads folder permission.';
    }
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data + ['leave_options' => $options];
    redirect('apply_leave.php');
}

$application_id = 'LV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$department = $data['department'] === 'Other' ? $data['other_department'] : $data['department'];
$option_text = implode(', ', $options);

$stmt = $conn->prepare('INSERT INTO leave_applications
    (application_id, employee_id, employee_name, email, phone, department, designation, leave_type,
     start_date, end_date, total_days, reason, address_during_leave, document_path, leave_options)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->bind_param('ssssssssssissss',
    $application_id, $data['employee_id'], $data['employee_name'], $data['email'], $data['phone'],
    $department, $data['designation'], $data['leave_type'], $data['start_date'], $data['end_date'],
    $total_days, $data['reason'], $data['address'], $document, $option_text);
$stmt->execute();

unset($_SESSION['csrf']);
$_SESSION['my_apps'][] = $application_id; // lets this visitor open the confirmation page
$_SESSION['success'] = 'Application submitted successfully.';
redirect('success.php?id=' . $application_id);
