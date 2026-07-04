<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/config.php';

try {
    $conn = getMysqliConnection();
} catch (RuntimeException $e) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'insert_reading':
        insertGasReading($conn);
        break;
    
    case 'get_control':
        getGasControl($conn);
        break;
    
    case 'set_control':
        setGasControl($conn);
        break;
    
    case 'get_readings':
        getReadings($conn);
        break;
    
    case 'get_latest':
        getLatestReading($conn);
        break;
    
    case 'get_alerts':
        getAlerts($conn);
        break;
    case 'delete_reading':
    deleteReading($conn);
    break;

    
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}


// -----------------------------------------------------
// INSERT GAS READING
// -----------------------------------------------------
function insertGasReading($conn) {
    $userId = intval($_GET['user_id'] ?? 0);
    $gasValue = intval($_GET['gas_value'] ?? 0);
    $alert = intval($_GET['alert'] ?? 0);

    if ($userId > 0 && $gasValue > 0) {

        $query = "INSERT INTO gas_readings (user_id, gas_value, alert) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "iii", $userId, $gasValue, $alert);

        if (mysqli_stmt_execute($stmt)) {

            // update device status
            $query2 = "INSERT INTO device_status (user_id, is_online, last_seen)
                        VALUES (?, 1, NOW())
                        ON DUPLICATE KEY UPDATE is_online=1, last_seen=NOW()";
            $stmt2 = mysqli_prepare($conn, $query2);
            mysqli_stmt_bind_param($stmt2, "i", $userId);
            mysqli_stmt_execute($stmt2);

            echo json_encode(['success' => true, 'message' => 'Reading inserted']);
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'Insert failed']);
        }

    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    }
}


// -----------------------------------------------------
// GET GAS CONTROL
// -----------------------------------------------------
function getGasControl($conn) {
    $userId = intval($_GET['user_id'] ?? 0);

    if ($userId > 0) {
        $query = "SELECT gas_flow FROM gas_control WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            echo json_encode(['success' => true, 'gas_flow' => (bool)$row['gas_flow']]);
        } 
        else {
            // Insert default control
            $query2 = "INSERT INTO gas_control (user_id, gas_flow) VALUES (?, 1)";
            $stmt2 = mysqli_prepare($conn, $query2);
            mysqli_stmt_bind_param($stmt2, "i", $userId);
            mysqli_stmt_execute($stmt2);

            echo json_encode(['success' => true, 'gas_flow' => true]);
        }

    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    }
}


// -----------------------------------------------------
// SET GAS CONTROL
// -----------------------------------------------------
function setGasControl($conn) {
    $userId = intval($_POST['user_id'] ?? 0);
    $gasFlow = intval($_POST['gas_flow'] ?? 0);

    if ($userId > 0) {

        $query = "INSERT INTO gas_control (user_id, gas_flow)
                  VALUES (?, ?)
                  ON DUPLICATE KEY UPDATE gas_flow=?, last_updated=NOW()";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "iii", $userId, $gasFlow, $gasFlow);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Control updated']);
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'Update failed']);
        }

    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    }
}


// -----------------------------------------------------
// GET READINGS LIST
// -----------------------------------------------------
function getReadings($conn) {
    $userId = intval($_GET['user_id'] ?? 0);
    $limit = intval($_GET['limit'] ?? 20);

    if ($limit <= 0) $limit = 20;

    if ($userId > 0) {

        $query = "SELECT reading_id, gas_value, alert,
                  DATE_FORMAT(reading_time, '%Y-%m-%d %H:%i:%s') AS reading_time
                  FROM gas_readings
                  WHERE user_id = ?
                  ORDER BY reading_time DESC
                  LIMIT ?";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $userId, $limit);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        echo json_encode(['success' => true, 'data' => $rows]);

    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    }
}


// -----------------------------------------------------
// GET LATEST READING
// -----------------------------------------------------
function getLatestReading($conn) {
    $userId = intval($_GET['user_id'] ?? 0);

    if ($userId > 0) {

        $query = "SELECT gas_value, alert,
                  DATE_FORMAT(reading_time, '%Y-%m-%d %H:%i:%s') AS reading_time
                  FROM gas_readings
                  WHERE user_id = ?
                  ORDER BY reading_time DESC
                  LIMIT 1";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            echo json_encode(['success' => true, 'data' => $row]);
        } else {
            echo json_encode(['success' => true, 'data' => null]);
        }

    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    }
}


// -----------------------------------------------------
// GET ALERT LIST
// -----------------------------------------------------
function getAlerts($conn) {
    $userId = intval($_GET['user_id'] ?? 0);
    $limit = intval($_GET['limit'] ?? 20);

    if ($limit <= 0) $limit = 20;

    if ($userId > 0) {

        $query = "SELECT reading_id, gas_value,
                  DATE_FORMAT(reading_time, '%Y-%m-%d %H:%i:%s') AS reading_time
                  FROM gas_readings
                  WHERE user_id = ? AND alert = 1
                  ORDER BY reading_time DESC
                  LIMIT ?";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $userId, $limit);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        echo json_encode(['success' => true, 'data' => $rows]);

    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    }
}

// -----------------------------------------------------
// DELETE READING
function deleteReading($conn) {
    $readingId = isset($_GET['reading_id']) ? intval($_GET['reading_id']) : 0;

    if ($readingId > 0) {
        $sql = "DELETE FROM gas_readings WHERE reading_id = $readingId";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo json_encode(["success" => true, "message" => "Reading deleted"]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to delete"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Invalid ID"]);
    }
}


?>
