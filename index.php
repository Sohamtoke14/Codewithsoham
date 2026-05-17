<?php
header("Content-Type: application/json");

// DB CONNECTION
$conn = new mysqli("localhost", "root", "", "travel_db");

if ($conn->connect_error) {
    die(json_encode(["error" => "DB Connection Failed"]));
}

// GET REQUEST TYPE
$action = $_GET['action'] ?? '';

// READ INPUT JSON
$data = json_decode(file_get_contents("php://input"), true);

// ================= REGISTER =================
if ($action == "register") {

    $name = $data['name'];
    $email = $data['email'];
    $password = password_hash($data['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        echo json_encode(["message" => "User registered"]);
    } else {
        echo json_encode(["error" => $stmt->error]);
    }
}

// ================= LOGIN =================
elseif ($action == "login") {

    $email = $data['email'];
    $password = $data['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        echo json_encode(["message" => "Login success", "user" => $user]);
    } else {
        echo json_encode(["error" => "Invalid credentials"]);
    }
}

// ================= GET HOTELS =================
elseif ($action == "hotels") {

    $result = $conn->query("SELECT * FROM hotels");

    $hotels = [];

    while ($row = $result->fetch_assoc()) {
        $hotels[] = $row;
    }

    echo json_encode($hotels);
}

// ================= BOOK HOTEL =================
elseif ($action == "book") {

    $user_id = $data['user_id'];
    $hotel_id = $data['hotel_id'];
    $check_in = $data['check_in'];
    $check_out = $data['check_out'];
    $total_price = $data['total_price'];

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, hotel_id, check_in, check_out, total_price)
                            VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("iissd", $user_id, $hotel_id, $check_in, $check_out, $total_price);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Booking successful"]);
    } else {
        echo json_encode(["error" => $stmt->error]);
    }
}

// ================= DEFAULT =================
else {
    echo json_encode([
        "message" => "Invalid action",
        "available_actions" => ["register", "login", "hotels", "book"]
    ]);
}

$conn->close();
?>