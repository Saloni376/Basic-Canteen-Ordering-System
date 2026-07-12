<?php
require_once "includes/auth_check.php";
require_once "includes/db_connect.php";

header("Content-Type: application/json");

// -----------------------------
// GET JSON FROM FRONTEND
// -----------------------------
$data = json_decode(file_get_contents("php://input"), true);

// -----------------------------
// VALIDATION: JSON CHECK
// -----------------------------
if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON data"
    ]);
    exit();
}

// -----------------------------
// VALIDATION: EMPTY CART CHECK
// -----------------------------
$cart = $data['cart'] ?? [];

if (empty($cart)) {
    echo json_encode([
        "status" => "error",
        "message" => "Cart is empty"
    ]);
    exit();
}

// -----------------------------
// USER ID FROM SESSION
// -----------------------------
$user_id = $_SESSION['user_id'];

// -----------------------------
// DATA FROM FRONTEND
// -----------------------------
$slot = $data['slot'] ?? '';
$date = $data['date'] ?? date('d-m-Y');

// -----------------------------
// CALCULATE TOTAL
// -----------------------------
$total_price = 0;

foreach ($cart as $item) {
    $total_price += $item['price'] * $item['qty'];
}

// -----------------------------
// TOKEN NUMBER (UNIQUE + BETTER)
// -----------------------------
$token_number = time() + rand(100, 999);

// -----------------------------
// START TRANSACTION (IMPORTANT SAFETY)
// -----------------------------
$conn->begin_transaction();

try {

    // -----------------------------
    // INSERT INTO ORDERS TABLE
    // -----------------------------
    $stmt = $conn->prepare("
        INSERT INTO orders (user_id, token_number, total_price, pickup_time)
        VALUES (?, ?, ?, ?)
    ");

    if (!$stmt) {
        throw new Exception("Order prepare failed");
    }

    $stmt->bind_param("iids", $user_id, $token_number, $total_price, $slot);

    if (!$stmt->execute()) {
        throw new Exception("Order insert failed");
    }

    $order_id = $stmt->insert_id;

    // -----------------------------
    // INSERT ORDER ITEMS (FIXED FOOD LINKING)
    // -----------------------------
    foreach ($cart as $item) {

        $food_name = $item['item'];
        $qty = $item['qty'];
        $price = $item['price'];
        $subtotal = $qty * $price;

        // ✔ PROPER FOOD ID LOOKUP (FIXED)
        $stmt_food = $conn->prepare("SELECT food_id FROM food_items WHERE item_name = ?");
        $stmt_food->bind_param("s", $food_name);
        $stmt_food->execute();
        $res = $stmt_food->get_result();
        $row = $res->fetch_assoc();

        $food_id = $row['food_id'] ?? 0;

        $stmt2 = $conn->prepare("
            INSERT INTO order_items (order_id, food_id, quantity, subtotal)
            VALUES (?, ?, ?, ?)
        ");

        if (!$stmt2) {
            throw new Exception("Order items prepare failed");
        }

        $stmt2->bind_param("iiid", $order_id, $food_id, $qty, $subtotal);

        if (!$stmt2->execute()) {
            throw new Exception("Order items insert failed");
        }
    }

    // -----------------------------
    // COMMIT TRANSACTION
    // -----------------------------
    $conn->commit();

    // -----------------------------
    // SUCCESS RESPONSE
    // -----------------------------
    echo json_encode([
        "status" => "success",
        "message" => "Order placed successfully",
        "order_id" => $order_id,
        "token_number" => $token_number,
        "total" => $total_price,
        "pickup_time" => $slot,
        "date" => $date
    ]);

} catch (Exception $e) {

    // -----------------------------
    // ROLLBACK ON FAILURE
    // -----------------------------
    $conn->rollback();

    echo json_encode([
        "status" => "error",
        "message" => "Order failed: " . $e->getMessage()
    ]);
}
?>