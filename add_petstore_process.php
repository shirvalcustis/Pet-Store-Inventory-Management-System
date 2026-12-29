<?php
require_once('../global/connection.php');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Read pst_* from the form
$pst_name_v       = $_POST['pst_name']       ?? '';
$pst_street_v     = $_POST['pst_street']     ?? '';
$pst_city_v       = $_POST['pst_city']       ?? '';
$pst_state_v      = $_POST['pst_state']      ?? '';
$pst_zip_v        = $_POST['pst_zip']        ?? '';
$pst_phone_v      = $_POST['pst_phone']      ?? '';
$pst_email_v      = $_POST['pst_email']      ?? '';
$pst_url_v        = $_POST['pst_url']        ?? '';
$pst_ytd_sales_v  = $_POST['pst_ytd_sales']  ?? '';
$pst_notes_v      = $_POST['pst_notes']      ?? '';

// Validation patterns
$pattern = '/^[a-zA-Z0-9\-\_\s]+$/';
$valid_name = preg_match($pattern, $pst_name_v);

$pattern = '/^[a-zA-Z0-9,\-\s\.]+$/';
$valid_street = preg_match($pattern, $pst_street_v);

$pattern = '/^[a-zA-Z0-9\s]+$/';
$valid_city = preg_match($pattern, $pst_city_v);

$pattern = '/^[a-zA-Z]{2}$/';
$valid_state = preg_match($pattern, $pst_state_v);

$pattern = '/^\d{5,9}$/';
$valid_zip = preg_match($pattern, $pst_zip_v);

$pattern = '/^\d{10}$/';
$valid_phone = preg_match($pattern, $pst_phone_v);

$pattern = '/^([a-z0-9_\-]+)@([\da-z\-]+)\.([a-z]{2,6})$/i';
$valid_email = preg_match($pattern, $pst_email_v);

$pattern = '/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w\.-]*)*\/?$/';
$valid_url = preg_match($pattern, $pst_url_v);

$pattern = '/^\d{1,8}(\.\d{1,2})?$/';
$valid_ytd_sales = preg_match($pattern, $pst_ytd_sales_v);

// Check for empty required fields
if (
    empty($pst_name_v) ||
    empty($pst_street_v) ||
    empty($pst_city_v) ||
    empty($pst_state_v) ||
    empty($pst_zip_v) ||
    empty($pst_phone_v) ||
    empty($pst_email_v) ||
    empty($pst_url_v) ||
    $pst_ytd_sales_v === ''
) {
    $error = "All fields require data, except <b>Notes</b>. Check all fields and try again.";
    include('../global/error.php');
    exit();
}

// YTD Sales must be numeric >= 0
else if (!is_numeric($pst_ytd_sales_v) || $pst_ytd_sales_v < 0) {
    $error = "YTD Sales must be a number equal to or greater than zero.";
    include('../global/error.php');
    exit();
}

// Regex validation
else if ($valid_street === false || $valid_street === 0) {
    $error = 'Street can only contain numbers, letters, commas, hyphens, and periods.';
    include('../global/error.php');
    exit();
}

else if ($valid_city === false || $valid_city === 0) {
    $error = 'City can only contain letters, numbers, and space character.';
    include('../global/error.php');
    exit();
}

else if ($valid_state === false || $valid_state === 0) {
    $error = 'State must contain exactly 2 letters.';
    include('../global/error.php');
    exit();
}

else if ($valid_zip === false || $valid_zip === 0) {
    $error = 'Zip must contain 5 - 9 digits, and no other characters.';
    include('../global/error.php');
    exit();
}

else if ($valid_phone === false || $valid_phone === 0) {
    $error = 'Phone must contain 10 digits, and no other characters.';
    include('../global/error.php');
    exit();
}

else if ($valid_email === false || $valid_email === 0) {
    $error = 'Must be valid email address.';
    include('../global/error.php');
    exit();
}

else if ($valid_url === false || $valid_url === 0) {
    $error = 'Must be valid URL address.';
    include('../global/error.php');
    exit();
}

else if ($valid_ytd_sales === false || $valid_ytd_sales === 0) {
    $error = 'YTD Sales must contain no more than 10 digits, including a decimal point.';
    include('../global/error.php');
    exit();
}

// If all validation passes, insert into database
else {

    $query = "
    INSERT INTO petstore
    (pst_name, pst_street, pst_city, pst_state, pst_zip, pst_phone, pst_email, pst_url, pst_ytd_sales, pst_notes)
    VALUES
    (:pst_name_p, :pst_street_p, :pst_city_p, :pst_state_p, :pst_zip_p, :pst_phone_p, :pst_email_p, :pst_url_p, :pst_ytd_sales_p, :pst_notes_p)
    ";

    try {
        $statement = $db->prepare($query);

        $statement->bindParam(':pst_name_p', $pst_name_v);
        $statement->bindParam(':pst_street_p', $pst_street_v);
        $statement->bindParam(':pst_city_p', $pst_city_v);
        $statement->bindParam(':pst_state_p', $pst_state_v);
        $statement->bindParam(':pst_zip_p', $pst_zip_v);
        $statement->bindParam(':pst_phone_p', $pst_phone_v);
        $statement->bindParam(':pst_email_p', $pst_email_v);
        $statement->bindParam(':pst_url_p', $pst_url_v);
        $statement->bindParam(':pst_ytd_sales_p', $pst_ytd_sales_v);
        $statement->bindParam(':pst_notes_p', $pst_notes_v);

        $statement->execute();
        $statement->closeCursor();

        // Get the last inserted ID
        $last_auto_increment_id = $db->lastInsertId();

        header('Location: index.php');
        exit();

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
}
?>
