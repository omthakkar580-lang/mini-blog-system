<?php
require_once 'includes/functions.php';

$id = (int)$_GET['id'];
$blog = getBlogById($id);
if (!$blog) {
    header('Location: index.php');
    exit;
}

$errors = [];
$title = $blog['title'];
$content = $blog['content'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    // Validation
    if (strlen($title) < 5) $errors[] = 'Title must be at least 5 characters.';
    if (strlen($content) < 20) $errors[] = 'Content must be at least 20 characters.';
    
    if (empty($errors)) {
        $slug = generateSlug($title, $id);
        $stmt = $conn->prepare("UPDATE blogs SET title = ?, content = ?, slug = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $content, $slug, $id);
        $stmt->execute();
        header('Location: index.php?success=Blog updated successfully!');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Mini Blog Management</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="create.php">Create Blog</a>
            </nav>
        </div>
    </header>
    
    <main class="container">
        <h2>Edit Blog</h2>
        <?php if ($errors): ?>
            <div class="error-message">
                <ul><?php foreach ($errors as $error) echo "<li>$error</li>"; ?></ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="blog-form">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required minlength="5">
            
            <label for="content">Content:</label>
            <textarea id="content" name="content" required minlength="20"><?php echo htmlspecialchars($content); ?></textarea>
            
            <button type="submit" class="btn">Update Blog</button>
        </form>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>