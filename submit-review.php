<?php
/**
 * RUDRAKSH - Customer Review Submission Endpoint
 * Supports both AJAX asynchronous submission and standard POST redirect
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
    || (isset($_POST['ajax']) && $_POST['ajax'] == '1');

$response = [
    'success' => false,
    'message' => ''
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method.';
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    flash_set('danger', $response['message']);
    redirect(BASE_URL . 'index.php#reviews-section');
}

// 1. Anti-spam Honeypot Check (hidden input field that bots fill)
if (!empty($_POST['website_url'])) {
    // Silently pretend success to fool bots
    $fakeMsg = 'Thank you for sharing your experience with RUDRAKSH GLOBAL COMPANY Your review has been submitted successfully and is awaiting approval.';
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => $fakeMsg]);
        exit;
    }
    flash_set('success', $fakeMsg);
    redirect(BASE_URL . 'index.php#reviews-section');
}

// 2. Session Rate-limiting / Debounce (prevent double rapid clicks)
$lastSubmitTime = $_SESSION['last_review_submit_time'] ?? 0;
if (time() - $lastSubmitTime < 10) {
    $response['message'] = 'You have already submitted a review recently. Please wait a few moments before submitting another.';
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    flash_set('warning', $response['message']);
    redirect(BASE_URL . 'index.php#reviews-section');
}

// 3. Extract & Sanitize Input Fields
$customer_name     = sanitize($_POST['customer_name'] ?? '');
$company_name      = sanitize($_POST['company_name'] ?? '');
$country           = sanitize($_POST['country'] ?? '');
$email             = sanitize($_POST['email'] ?? '');
$product_purchased = sanitize($_POST['product_purchased'] ?? '');
$rating            = (int)($_POST['rating'] ?? 5);
$review_text       = sanitize($_POST['review_text'] ?? '');

// 4. Server-Side Validation
$errors = [];

if (empty($customer_name) || mb_strlen($customer_name) < 2) {
    $errors[] = 'Please enter your full name.';
}

if (empty($country)) {
    $errors[] = 'Please select or enter your country.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if ($rating < 1 || $rating > 5) {
    $rating = 5;
}

if (empty($review_text) || mb_strlen($review_text) < 10) {
    $errors[] = 'Please share your review / feedback (minimum 10 characters).';
}

if (!empty($errors)) {
    $errorMsg = implode(' ', $errors);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $errorMsg]);
        exit;
    }
    flash_set('danger', $errorMsg);
    redirect(BASE_URL . 'index.php#reviews-section');
}

// 5. Database Insertion (Status is strictly PENDING until Admin approves)
try {
    $stmt = $pdo->prepare("
        INSERT INTO reviews 
        (customer_name, company_name, country, email, product_purchased, rating, review_text, status, created_at)
        VALUES (:cname, :comp, :country, :email, :prod, :rating, :rev, 'PENDING', NOW())
    ");

    $stmt->execute([
        ':cname'   => $customer_name,
        ':comp'    => !empty($company_name) ? $company_name : null,
        ':country' => $country,
        ':email'   => $email,
        ':prod'    => !empty($product_purchased) ? $product_purchased : null,
        ':rating'  => $rating,
        ':rev'     => $review_text
    ]);

    $_SESSION['last_review_submit_time'] = time();

    // Required exact thank-you message
    $successMessage = 'Thank you for sharing your experience with RUDRAKSH GLOBAL COMPANY Your review has been submitted successfully and is awaiting approval.';

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => $successMessage
        ]);
        exit;
    }

    flash_set('success', $successMessage);
    redirect(BASE_URL . 'index.php#reviews-section');

} catch (PDOException $e) {
    $errorMsg = 'An unexpected database error occurred. Please try again later.';
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $errorMsg]);
        exit;
    }
    flash_set('danger', $errorMsg);
    redirect(BASE_URL . 'index.php#reviews-section');
}

