<?php
require_once 'db.php'; 

// Generate SEO-friendly slug from title
function generateSlug($title, $id = null) {
    global $conn;

    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
    $originalSlug = $slug;
    $counter = 1;

    // id fallback variable (IMPORTANT FIX)
    $checkId = $id ? $id : 0;

    // Ensure uniqueness
    while (true) {
        $stmt = $conn->prepare(
            "SELECT id FROM blogs WHERE slug = ? AND id != ?"
        );
        $stmt->bind_param("si", $slug, $checkId); // ✅ ONLY VARIABLES
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            break;
        }

        $slug = $originalSlug . '-' . $counter;
        $counter++;
    }

    return $slug;
}


// Get blogs with pagination
function getBlogs($page = 1, $perPage = 5) {
    global $conn;
    $offset = ($page - 1) * $perPage;
    $stmt = $conn->prepare("SELECT id, title, LEFT(content, 100) AS short_desc, created_at, slug FROM blogs ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $perPage, $offset);
    $stmt->execute();
    return $stmt->get_result();
}

// Get total blog count for pagination
function getTotalBlogs() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) AS total FROM blogs");
    return $result->fetch_assoc()['total'];
}

// Get a single blog by ID
function getBlogById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
?>