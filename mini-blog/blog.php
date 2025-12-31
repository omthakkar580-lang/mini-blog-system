<?php
require_once 'includes/functions.php';

if (!isset($_GET['slug'])) {
    header('Location: index.php');
    exit;
}

$slug = $_GET['slug'];
$stmt = $conn->prepare("SELECT * FROM blogs WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$blog = $stmt->get_result()->fetch_assoc();

if (!$blog) { echo "Post not found!"; exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog['title']); ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo"><h1>Mini<span>Blog</span></h1></div>
            <nav><a href="index.php">← Back to Feed</a></nav>
        </div>
    </header>

    <main class="container">
        <article class="content-wrapper">
            <small class="category">Published on <?php echo date('M d, Y', strtotime($blog['created_at'])); ?></small>
            <h1 style="font-size: 2.5rem; margin: 10px 0 30px 0;"><?php echo htmlspecialchars($blog['title']); ?></h1>
            
            <div class="blog-body" style="font-size: 1.2rem; line-height: 1.8; color: #334155;">
                <?php echo nl2br(htmlspecialchars($blog['content'])); ?>
            </div>
            
            <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">
            
            <div class="admin-actions" style="justify-content: flex-end;">
                <span style="margin-right: 15px; align-self: center; color: var(--text-muted);">Manage post:</span>
                <a href="edit.php?id=<?php echo $blog['id']; ?>" class="icon-btn edit">✏️</a>
                <a href="delete.php?id=<?php echo $blog['id']; ?>" class="icon-btn delete" onclick="return confirm('Are you sure?')">🗑️</a>
            </div>
        </article>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>