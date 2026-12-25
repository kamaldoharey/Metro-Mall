<?php
// Shared database connection, query helpers, login helpers and image upload.
// Needs PHP 5.6 or later with mysqli (mysqlnd).

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db = mysqli_connect(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    getenv('DB_NAME') ?: 'metro'
);
mysqli_set_charset($db, 'utf8mb4');

// Run a query with ? placeholders. Never put user input into $sql itself.
function db_query($sql, $params = array())
{
    global $db;
    $stmt = mysqli_prepare($db, $sql);
    if ($params) {
        $values = array();
        foreach ($params as $p) {
            $values[] = $p;
        }
        $stmt->bind_param(str_repeat('s', count($values)), ...$values);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    return $result === false ? true : $result;
}

// Text value from the request. Arrays and missing keys become ''.
function input($source, $key)
{
    return isset($source[$key]) && is_string($source[$key]) ? $source[$key] : '';
}

function start_secure_session()
{
    if (session_id() !== '') {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

// Check a password against the stored value. Old plain-text passwords are
// accepted once and replaced with a hash. $table is a fixed name from the code.
function check_password($table, $column, $row, $password)
{
    $stored = $row[$column];
    $info = password_get_info($stored);
    $hashed = !empty($info['algo']);
    $ok = $hashed
        ? password_verify($password, $stored)
        : ($stored !== '' && hash_equals($stored, $password));

    if ($ok && (!$hashed || password_needs_rehash($stored, PASSWORD_DEFAULT))) {
        db_query("UPDATE $table SET $column = ? WHERE sno = ?",
            array(password_hash($password, PASSWORD_DEFAULT), $row['sno']));
    }
    return $ok;
}

// Save an uploaded picture under a new random name. Returns that name, or ''
// if nothing was uploaded or the file is not an image.
function upload_image($field, $dir)
{
    if (empty($_FILES[$field]['tmp_name']) || !is_uploaded_file($_FILES[$field]['tmp_name'])) {
        return '';
    }
    $types = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif');
    $size = getimagesize($_FILES[$field]['tmp_name']);
    if (!$size || !isset($types[$size[2]])) {
        return '';
    }
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = bin2hex(openssl_random_pseudo_bytes(12)) . '.' . $types[$size[2]];
    return move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name) ? $name : '';
}
