<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];

    
    if ($id_to_delete == $_SESSION['user_id']) {
        echo "<script>alert('No puedes eliminar tu propia cuenta desde aquí.'); window.location='admin.php';</script>";
        exit;
    }

  
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id_to_delete);

    if ($stmt->execute()) {
        header("Location: admin.php?msg=deleted");
    } else {
        echo "Error al eliminar.";
    }
    $stmt->close();
} else {
    header("Location: admin.php");
}
?>