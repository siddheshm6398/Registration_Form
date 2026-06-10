<?php
// Set configuration and logs
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Set clean JSON header output
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allows your frontend to fetch this easily

// 1. Database Connection
$host = "localhost";
$dbname = "event_testdb";
$username_db = "admin";
$password_db = "s@anket2004";

$conn = new mysqli($host, $username_db, $password_db, $dbname);


if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed.'
    ]);
    exit;
}

// 2. Fetch data from your registrations table
$sql = "SELECT id, full_name, company_name, email_id, mob_num, country_name, profession, qr_code
 FROM registrations";
$result = $conn->query($sql);

$registrations = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        $registrations[] = [
            "id"                    => (int)$row['id'],
            "employee_name"         => $row['full_name'],
            "company_name"          => $row['company_name'],
            "employee_email"        => $row['email_id'],
            "employee_phone"        => $row['mob_num'],
            "employee_country"      => $row['country_name'],
            "employee_profession"   => $row['profession'],

            // Convert BLOB QR image to Base64
            "qr_code" => !empty($row['qr_code'])
                ? "data:image/png;base64," . base64_encode($row['qr_code'])
                : null
        ];
    }
}

// 3. Format structural payload to exactly mirror dummy.restapiexample
$responsePayload = [
    "status"  => "success",
    "data"    => $registrations,
    "message" => "Successfully all records fetched."
];

// Output cleanly structured JSON
echo json_encode($responsePayload);

$conn->close();
