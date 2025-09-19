<?php
session_start();
require 'db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['result_id'])){
    $result_id = intval($_POST['result_id']);
    $stmt = $conn->prepare("DELETE FROM exam_results WHERE id=?");
    $stmt->bind_param("i", $result_id);
    $stmt->execute();
}

header("Location: admin_results.php");
exit();
