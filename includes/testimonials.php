<?php
require_once 'database/config.php';

function getTestimonials() {
    global $conn;
    try {
        $stmt = $conn->query("SELECT * FROM testimonials ORDER BY rating DESC, created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

function getTestimonialById($id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT * FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return null;
    }
} 