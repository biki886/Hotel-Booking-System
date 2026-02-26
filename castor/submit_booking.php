<?php
// submit_booking.php — Handle reservation form submission
session_start();
require_once 'db.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: booking.php');
    exit;
}

// ── CAPTCHA CHECK
$captchaInput = strtoupper(trim($_POST['captcha_input'] ?? ''));
$captchaStored = $_SESSION['captcha'] ?? '';

if ($captchaInput !== $captchaStored) {
    $_SESSION['error'] = 'Security code is incorrect. Please try again.';
    header('Location: booking.php');
    exit;
}

// Regenerate CAPTCHA after use
unset($_SESSION['captcha']);

// ── CONSENT CHECK
if (empty($_POST['consent'])) {
    $_SESSION['error'] = 'Please agree to the Privacy Policy before submitting.';
    header('Location: booking.php');
    exit;
}

// ── SANITIZE & VALIDATE INPUTS
function clean(string $v): string {
    return htmlspecialchars(strip_tags(trim($v)));
}

$checkin   = clean($_POST['checkin']   ?? '');
$checkout  = clean($_POST['checkout']  ?? '');
$hotel     = clean($_POST['hotel']     ?? '');
$room      = clean($_POST['room']      ?? '');
$rooms     = (int)($_POST['rooms']     ?? 0);
$adults    = (int)($_POST['adults']    ?? 0);
$children  = (int)($_POST['children']  ?? 0);
$full_name = clean($_POST['full_name'] ?? '');
$phone     = clean($_POST['phone']     ?? '');
$email     = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$address   = clean($_POST['address']   ?? '');
$message   = clean($_POST['message']   ?? '');

// Hotel name lookup
$hotelNames = [
    '1' => 'Hotel Surya Grand Siliguri By Castor',
    '2' => 'Hotel Surya Grand - Eco Retreat By Castor, Bagdogra',
    '3' => 'Hotel Surya Grand - Dzongkar Residency By Castor, Gangtok',
];
$hotelName = $hotelNames[$hotel] ?? '';

// Required field check
$errors = [];
if (!$checkin)   $errors[] = 'Check-in date is required.';
if (!$checkout)  $errors[] = 'Check-out date is required.';
if (!$hotelName) $errors[] = 'Please select a valid hotel.';
if (!$room)      $errors[] = 'Please select a room type.';
if ($rooms < 1)  $errors[] = 'Please select number of rooms.';
if ($adults < 1) $errors[] = 'Please select number of adults.';
if (!$full_name) $errors[] = 'Full name is required.';
if (!$phone)     $errors[] = 'Phone number is required.';
if (!$email)     $errors[] = 'A valid email address is required.';

if ($errors) {
    $_SESSION['error'] = implode(' | ', $errors);
    header('Location: booking.php');
    exit;
}

// Convert date strings (e.g. "25 Jun 2026") to MySQL DATE format
function parseDate(string $d): ?string {
    $dt = DateTime::createFromFormat('d M Y', $d);
    if (!$dt) $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt ? $dt->format('Y-m-d') : null;
}

$checkinDate  = parseDate($checkin);
$checkoutDate = parseDate($checkout);

if (!$checkinDate || !$checkoutDate) {
    $_SESSION['error'] = 'Invalid date format. Please use the date picker.';
    header('Location: booking.php');
    exit;
}

if ($checkinDate >= $checkoutDate) {
    $_SESSION['error'] = 'Check-out date must be after check-in date.';
    header('Location: booking.php');
    exit;
}

// ── INSERT INTO DATABASE
try {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        INSERT INTO bookings
            (checkin, checkout, hotel, room, rooms, adults, children,
             full_name, phone, email, address, message, created_at)
        VALUES
            (:checkin, :checkout, :hotel, :room, :rooms, :adults, :children,
             :full_name, :phone, :email, :address, :message, NOW())
    ");
    $stmt->execute([
        ':checkin'   => $checkinDate,
        ':checkout'  => $checkoutDate,
        ':hotel'     => $hotelName,
        ':room'      => $room,
        ':rooms'     => $rooms,
        ':adults'    => $adults,
        ':children'  => $children,
        ':full_name' => $full_name,
        ':phone'     => $phone,
        ':email'     => $email,
        ':address'   => $address,
        ':message'   => $message,
    ]);

    $bookingId = $pdo->lastInsertId();

    // Optional: Send confirmation email
    // mail($email, 'Booking Received — Castor Retreat', "Dear $full_name,\n\nThank you for your enquiry (Ref: #$bookingId).\nOur team will contact you within 2-4 hours.\n\nCastor Retreat");

    $_SESSION['success'] = "Thank you, {$full_name}! Your reservation enquiry (Ref: #CR-{$bookingId}) has been received. Our team will contact you within 2-4 hours.";
    header('Location: booking.php');
    exit;

} catch (PDOException $e) {
    error_log('Booking Insert Error: ' . $e->getMessage());
    $_SESSION['error'] = 'A database error occurred. Please try again or call us at +91 91444 01072.';
    header('Location: booking.php');
    exit;
}
