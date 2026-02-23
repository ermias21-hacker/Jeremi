<?php
require_once 'database/config.php';

function getProjects($category = null) {
    global $conn;
    try {
        if ($category) {
            $stmt = $conn->prepare("SELECT * FROM projects WHERE category = ? ORDER BY created_at DESC");
            $stmt->execute([$category]);
        } else {
            $stmt = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

function getProjectCategories() {
    global $conn;
    try {
        $stmt = $conn->query("SELECT DISTINCT category FROM projects WHERE category IS NOT NULL");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch(PDOException $e) {
        return [];
    }
}