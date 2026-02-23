<?php
require_once 'database/config.php';

function getSkills($category = null) {
    global $conn;
    try {
        if ($category) {
            $stmt = $conn->prepare("SELECT * FROM skills WHERE category = ? ORDER BY proficiency DESC");
            $stmt->execute([$category]);
        } else {
            $stmt = $conn->query("SELECT * FROM skills ORDER BY proficiency DESC");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

function getSkillCategories() {
    global $conn;
    try {
        $stmt = $conn->query("SELECT DISTINCT category FROM skills WHERE category IS NOT NULL");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch(PDOException $e) {
        return [];
    }
} 