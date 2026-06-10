<?php

ini_set('display_errors', 0);
ini_set('log_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/phpqrcode/qrlib.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// 1. Database Configuration
$host = "localhost";
$dbname = "event_testdb";
$username_db = "admin";
$password_db = "s@anket2004";

// 2. Establish Connection
$conn = new mysqli($host, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Read the raw input stream
    $raw_input = file_get_contents('php://input');
    $decoded_input = json_decode($raw_input, true);

    // If data is JSON, use it. Otherwise, fall back to standard $_POST.
    $data = !empty($decoded_input) ? $decoded_input : $_POST;

    //  FIXED: Read from $data instead of $_POST
    $full_name    = $data['full_name'] ?? '';
    $company_name = $data['company_name'] ?? '';
    $email_id     = $data['email_id'] ?? '';
    $country_code = $data['countryCode'] ?? '';
    $mob_num      = $data['mob_num'] ?? '';
    $country_name = $data['country_name'] ?? '';
    $state_name   = $data['state_name'] ?? '';
    $city_name    = $data['city_name'] ?? '';
    $profession   = $data['profession'] ?? '';

    if ($profession === 'Others') {
        $profession = trim($data['other_profession'] ?? '');
    }
    $agreement    = isset($data['agreement']) && $data['agreement'] ? 1 : 0;

    // Quick validation to prevent empty database rows causing issues
    if (empty($full_name) || empty($email_id)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Required fields (Name/Email) are missing.']);
        exit;
    }

    // Prepare SQL Statement
    $stmt = $conn->prepare("INSERT INTO registrations (full_name, company_name, email_id, country_code, mob_num, country_name, state_name, city_name, profession, agreement) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "sssssssssi",
        $full_name,
        $company_name,
        $email_id,
        $country_code,
        $mob_num,
        $country_name,
        $state_name,
        $city_name,
        $profession,
        $agreement
    );

    try {
        // Execute insert query
        $stmt->execute();

        // Get inserted registration ID
        $registration_id = $conn->insert_id;

        // QR folder path
        // $path = "images/";

        // Create folder if not exists
        // if (!file_exists($path)) {
        //     mkdir($path, 0777, true);
        // }

        // QR file name
        // $qr_file = "QR_" . $registration_id . ".png";
        $base_url = "http://localhost/Test_Form/";

        // Format vCard correctly
        $qr_text = "BEGIN:VCARD\r\n"
            . "VERSION:3.0\r\n"
            . "N:;" . $full_name . ";;;\r\n"
            . "FN:" . $full_name . "\r\n"
            . "ORG:" . $company_name . "\r\n"
            . "EMAIL:" . $email_id . "\r\n"
            . "TEL;TYPE=CELL:" . $country_code . $mob_num . "\r\n" // Combined country code + mobile
            . "ADR;TYPE=WORK:;;" . $city_name . ";" . $state_name . ";;" . $country_name . "\r\n"
            . "NOTE:Reg ID: " . $registration_id . "\r\n"
            . "END:VCARD";

        // Generate QR code
        ob_start();

        QRcode::png($qr_text, null, 'L', 10, 2);

        $qr_image = ob_get_clean();

        // Store QR image in database
        $update_qr = $conn->prepare("
        UPDATE registrations
        SET qr_code = ?
        WHERE id = ?
        ");

        $update_qr->bind_param("si", $qr_image, $registration_id);
        $update_qr->execute();
        $update_qr->close();

        $qr_base64 = base64_encode($qr_image);


        // if (!file_exists($qr_file)) {
        //     http_response_code(500);
        //     echo json_encode([
        //         'status' => 'error',
        //         'message' => 'QR file write permission failed.',
        //         'path' => $qr_file
        //     ]);
        //     exit;
        // }

        // Success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Registration Successful!',
            'qr_code' => $qr_base64,
            'registration_id' => $registration_id
        ]);
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'target' => 'mob_num',
                'message' => 'This mobile number is already registered.'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage() // Shows exact DB issue for now
            ]);
        }
    }

    $stmt->close();
    $conn->close();
}
