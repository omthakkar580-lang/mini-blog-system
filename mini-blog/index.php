<?php

require_once 'includes/functions.php';


$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 6;
$totalBlogs = getTotalBlogs();
$totalPages = ceil($totalBlogs / $perPage);
$blogs = getBlogs($page, $perPage);

$success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Blog System</title>
   <link rel="stylesheet" href="assets/css/styles.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1>Mini<span>Blog</span></h1>
            </div>
            <nav>
                <a href="index.php">Home</a>
                <a href="create.php" class="nav-btn">Create Post</a>
            </nav>
        </div>
    </header>
    
    <main class="container">
        <?php if ($success): ?>
            <div class="success-message">
                <span class="icon">✓</span> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="section-header">
            <h2>Latest Stories</h2>
            <p>Explore our latest blog posts and ideas.</p>
        </div>

        <?php if ($blogs->num_rows > 0): ?>
            <div class="blog-grid">
                <?php while ($blog = $blogs->fetch_assoc()): ?>
                    <article class="blog-card">
                        <div class="card-content">
                            <small class="category">Article</small>
                            <h3><a href="blog.php?slug=<?php echo $blog['slug']; ?>"><?php echo htmlspecialchars($blog['title']); ?></a></h3>
                            <p><?php echo htmlspecialchars($blog['short_desc']); ?>...</p>
                            <div class="meta">
                                <span>📅 <?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="main-actions">
                                <a href="blog.php?slug=<?php echo $blog['slug']; ?>" class="btn-text">Read Story →</a>
                            </div>
                            <div class="admin-actions">
                                <a href="edit.php?id=<?php echo $blog['id']; ?>" class="icon-btn edit" title="Edit">✏️</a>
                                <a href="delete.php?id=<?php echo $blog['id']; ?>" class="icon-btn delete" onclick="return confirm('Are you sure?')" title="Delete">🗑️</a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>" class="p-btn">Previous</a>
                <?php endif; ?>
                
                <?php for($i=1; $i<=$totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="p-btn <?php echo ($i==$page)?'active':''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>" class="p-btn">Next</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No blogs yet. Be the first to share a story!</p>
                <a href="create.php" class="btn">Create Blog</a>
            </div>
        <?php endif; ?>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>