<?php
require_once 'includes/functions.php';
$errors = [];
$title = $content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    
    if (empty($title)) {
        $errors[] = 'Title is required.';
    } elseif (strlen($title) < 5) {
        $errors[] = 'Title must be at least 5 characters.';
    } elseif (strlen($title) > 50) {
        $errors[] = 'Title cannot be more than 50 characters.';
    }
    
    if (empty($content)) {
        $errors[] = 'Content is required.';
    } elseif (strlen($content) < 20) {
        $errors[] = 'Content must be at least 20 characters.';
    }
    
    if (empty($errors)) {
        $slug = generateSlug($title);
        $stmt = $conn->prepare("INSERT INTO blogs (title, content, slug) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $content, $slug);
        $stmt->execute();
        header('Location: index.php?success=Blog published successfully!');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Post</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo"><h1>Mini<span>Blog</span></h1></div>
            <nav><a href="index.php">Cancel</a></nav>
        </div>
    </header>

    <main class="container">
        <div class="content-wrapper">
            <h2>📝 Write a New Story</h2>
            
            <?php if ($errors): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error) echo "<p>⚠️ $error</p>"; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="blog-form">
                <label>Title (5 - 50 characters)</label>
                <input type="text" name="title" id="titleInput" maxlength="50" value="<?php echo htmlspecialchars($title); ?>" required placeholder="Enter title...">
                <small class="hint">Current: <span id="titleCount">0</span>/50 (Min 5 required)</small>

                <label style="margin-top:20px;">Content (Min 20 characters)</label>
                <textarea name="content" id="contentArea" rows="10" required placeholder="Start your story..."><?php echo htmlspecialchars($content); ?></textarea>
                <small class="hint">Current: <span id="contentCount">0</span> characters (Min 20 required)</small>
                
                <button type="submit" class="btn-full" style="margin-top:30px;">Publish Blog</button>
            </form>
        </div>
    </main>

    <script>
        // Real-time Character Counter
        const titleInput = document.getElementById('titleInput');
        const contentArea = document.getElementById('contentArea');
        const titleCount = document.getElementById('titleCount');
        const contentCount = document.getElementById('contentCount');

        // Initial counts on load
        titleCount.innerText = titleInput.value.length;
        contentCount.innerText = contentArea.value.length;

        titleInput.oninput = () => {
            let len = titleInput.value.length;
            titleCount.innerText = len;
            titleCount.style.color = (len < 5) ? 'red' : 'green';
        };

        contentArea.oninput = () => {
            let len = contentArea.value.length;
            contentCount.innerText = len;
            contentCount.style.color = (len < 20) ? 'red' : 'green';
        };
    </script>
    <?php include 'includes/footer.php'; ?>
</body>
</html>