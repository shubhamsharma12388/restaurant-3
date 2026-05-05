<?php
// ============================================
// Order API Handler
// Student: Shubham Sharma | P2837596
// ============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'includes/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ---- Submit a new order ----
    case 'submit_order':
        $conn = getDBConnection();
        $table  = intval($_POST['table_number']);
        $waiter = $conn->real_escape_string($_POST['waiter_name']);
        $notes  = $conn->real_escape_string($_POST['notes'] ?? '');
        $items  = json_decode($_POST['items'], true);

        if (!$table || !$waiter || empty($items)) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
            exit;
        }

        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO orders (table_number, waiter_name, notes) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $table, $waiter, $notes);
            $stmt->execute();
            $order_id = $conn->insert_id;
            $stmt->close();

            $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, item_name, quantity, special_request) VALUES (?, ?, ?, ?)");
            foreach ($items as $item) {
                $name    = $item['name'];
                $qty     = intval($item['quantity']);
                $special = $item['special'] ?? '';
                $stmt2->bind_param("isis", $order_id, $name, $qty, $special);
                $stmt2->execute();
            }
            $stmt2->close();
            $conn->commit();
            echo json_encode(['success' => true, 'order_id' => $order_id, 'message' => "Order #$order_id sent to kitchen!"]);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        $conn->close();
        break;

    // ---- Fetch all active orders (for kitchen) ----
    case 'get_orders':
        $conn = getDBConnection();
        $status_filter = $_GET['status'] ?? 'all';

        if ($status_filter === 'all') {
            $result = $conn->query("SELECT * FROM orders WHERE status != 'served' ORDER BY created_at ASC");
        } else {
            $stmt = $conn->prepare("SELECT * FROM orders WHERE status = ? ORDER BY created_at ASC");
            $stmt->bind_param("s", $status_filter);
            $stmt->execute();
            $result = $stmt->get_result();
        }

        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $oid = $row['id'];
            $items_result = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
            $row['items'] = [];
            while ($item = $items_result->fetch_assoc()) {
                $row['items'][] = $item;
            }
            $orders[] = $row;
        }
        $conn->close();
        echo json_encode(['success' => true, 'orders' => $orders]);
        break;

    // ---- Update order status ----
    case 'update_status':
        $conn = getDBConnection();
        $order_id = intval($_POST['order_id']);
        $new_status = $conn->real_escape_string($_POST['status']);
        $allowed = ['pending', 'preparing', 'ready', 'served'];
        if (!in_array($new_status, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Invalid status.']);
            exit;
        }
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
        $conn->close();
        echo json_encode(['success' => true, 'message' => "Order #$order_id updated to '$new_status'."]);
        break;

    // ---- Get menu items ----
    case 'get_menu':
        $conn = getDBConnection();
        $result = $conn->query("SELECT * FROM menu_items WHERE available = 1 ORDER BY category, item_name");
        $menu = [];
        while ($row = $result->fetch_assoc()) {
            $menu[$row['category']][] = $row;
        }
        $conn->close();
        echo json_encode(['success' => true, 'menu' => $menu]);
        break;

    // ---- Get order history (all including served) ----
    case 'get_history':
        $conn = getDBConnection();
        $result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 50");
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $oid = $row['id'];
            $items_result = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
            $row['items'] = [];
            while ($item = $items_result->fetch_assoc()) {
                $row['items'][] = $item;
            }
            $orders[] = $row;
        }
        $conn->close();
        echo json_encode(['success' => true, 'orders' => $orders]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
?>
