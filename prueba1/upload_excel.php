<?php
header('Content-Type: application/json');

include 'conexion.php';

$response = ['success' => false, 'message' => ''];
$log_dir = __DIR__ . '/logs';
if (!file_exists($log_dir)) {
    mkdir($log_dir, 0755, true);
}
$log_file = $log_dir . '/upload.log';

function log_error($message) {
    global $log_file;
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, $log_file);
}

if (isset($_FILES['excelFile'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        // Use 0755 permissions for better security
        if (!mkdir($target_dir, 0755, true)) {
            $error_message = 'Failed to create uploads directory.';
            log_error($error_message);
            $response['message'] = $error_message;
            echo json_encode($response);
            exit;
        }
    }
    $target_file = $target_dir . basename($_FILES["excelFile"]["name"]);

    // Check if file is an Excel file
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    if($fileType != "xlsx") {
        $response['message'] = "Only .xlsx files are allowed.";
    } else {
        if (move_uploaded_file($_FILES["excelFile"]["tmp_name"], $target_file)) {
            $python_command = "python3 data_analysis.py " . escapeshellarg($target_file);
            // Capture stderr from the python script
            $output = shell_exec($python_command . ' 2>&1');

            $response['success'] = true;
            $response['message'] = $output;
        } else {
            $error_message = "Error uploading file.";
            log_error($error_message);
            $response['message'] = $error_message;
        }
    }
} else {
    $error_message = "No file was uploaded.";
    log_error($error_message);
    $response['message'] = $error_message;
}

echo json_encode($response);
?>
