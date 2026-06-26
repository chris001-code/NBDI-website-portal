<?php
// CORE/permissions.php

function hasPermission($permission_name) {
    global $conn;

    if (!isset($_SESSION['official_id'])) {
        return false;
    }

    $official_id = $_SESSION['official_id'];

    $query = "SELECT p.permission_name
                FROM officials o
                JOIN role_permissions rp ON o.role_id = rp.role_id
                JOIN permissions p ON rp.permission_id = p.id
                WHERE o.id = ? AND p.permission_name = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $official_id, $permission_name);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->num_rows > 0;
}