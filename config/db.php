<?php
session_start();

$host = 'localhost';
$dbname = 'family_system';
$username = 'root';
$password = '';

$conn = mysqli_connect($host, $username, $password, $dbname);
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function sanitize($conn, $value)
{
    return mysqli_real_escape_string($conn, trim($value));
}

function showAlert($message, $type = 'info')
{
    $class = 'alert-info';
    if ($type === 'success') {
        $class = 'alert-success';
    } elseif ($type === 'error') {
        $class = 'alert-danger';
    }
    return '<div class="alert ' . $class . '">' . htmlspecialchars($message) . '</div>';
}

function callProcedure($conn, $procedure, $types, $params)
{
    $placeholders = '';
    if (!empty($params)) {
        $placeholders = implode(',', array_fill(0, count($params), '?'));
    }

    $sql = 'CALL ' . $procedure . '(' . $placeholders . ')';

    try {
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            return false;
        }

        if (!empty($params) && !mysqli_stmt_bind_param($stmt, $types, ...$params)) {
            mysqli_stmt_close($stmt);
            return false;
        }

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    } catch (mysqli_sql_exception $e) {
        error_log('Stored procedure error: ' . $e->getMessage());
        return false;
    }
}

function callProcedureExecute($conn, $procedure, $types, $params)
{
    $placeholders = '';
    if (!empty($params)) {
        $placeholders = implode(',', array_fill(0, count($params), '?'));
    }

    $sql = 'CALL ' . $procedure . '(' . $placeholders . ')';
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }

    if (!empty($params) && !mysqli_stmt_bind_param($stmt, $types, ...$params)) {
        mysqli_stmt_close($stmt);
        return false;
    }

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}

function callProcedureGetRows($conn, $procedure, $types, $params)
{
    $result = callProcedure($conn, $procedure, $types, $params);
    if (!$result) {
        return [];
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    mysqli_free_result($result);
    return $rows;
}
