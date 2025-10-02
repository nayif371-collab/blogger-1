<?php
session_start();
 
// Create default blog posts if not already set
if (!isset($_SESSION['blogs'])) {
    $_SESSION['blogs'] = [
        [
            'title' => 'Welcome to My Blog',
            'author' => 'Admin',
            'date' => 'August 15, 2025',
            'content' => 'This is the first post on my new blog. Stay tuned for updates!',
            'image' => 'images/blog1.jpg'
        ],
        [
            'title' => 'How to Stay Productive',
            'author' => 'Admin',
            'date' => 'August 18, 2025',
            'content' => 'Productivity is key. Here are 5 tips to help you get more done each day.',
            'image' => 'images/blog2.jpg'
        ]
    ];
}
 
// Handle new blog post submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_blog'])) {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? 'Anonymous';
    $content = $_POST['content'] ?? '';
    $image = $_POST['image'] ?? 'images/default.jpg';
 
    if ($title && $content) {
        $_SESSION['blogs'][] = [
            'title' => htmlspecialchars($title),
            'author' => htmlspecialchars($author),
            'date' => date('F d, Y'),
            'content' => htmlspecialchars($content),
            'image' => htmlspecialchars($image)
        ];
    }
}
 
$blogs = array_reverse($_SESSION['blogs']); // newest first
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Blogger Site</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f9f9f9;
            color: #333;
        }
        header {
            background: #333;
            color: white;
            padding: 20px 30px;
            text-align: center;
            font-size: 28px;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .blog-post {
            background: white;
            margin-bottom: 30px;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.06);
        }
        .blog-post img {
            width: 100%;
            height: auto;
            display: block;
        }
        .blog-content {
            padding: 20px;
        }
        .blog-content h2 {
            margin-top: 0;
            color: #cc0000;
        }
        .meta {
            font-size: 14px;
            color: #777;
            margin-bottom: 15px;
        }
        .form-box {
            background: #fff;
            padding: 20px;
            margin-bottom: 40px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-radius: 5px;
        }
        .form-box h3 {
            margin-top: 0;
        }
        .form-box input, .form-box textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-family: inherit;
        }
        .form-box button {
            background: #cc0000;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 16px;
            border-radius: 4px;
        }
        .form-box button:hover {
            background: #a30000;
        }
        footer {
            background: #222;
            color: #bbb;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>
<body>
 
<header>My Personal Blog</header>
 
<div class="container">
 
    <div class="form-box">
        <h3>Add New Blog Post</h3>
        <form method="post">
            <input type="text" name="title" placeholder="Blog Title" required>
            <input type="text" name="author" placeholder="Author Name (optional)">
            <input type="text" name="image" placeholder="Image Path (e.g. images/blog4.jpg)">
            <textarea name="content" rows="5" placeholder="Blog Content" required></textarea>
            <button type="submit" name="add_blog">Post Blog</button>
        </form>
    </div>
 
    <?php foreach ($blogs as $blog): ?>
        <div class="blog-post">
            <img src="<?php echo $blog['image']; ?>" alt="<?php echo $blog['title']; ?>">
            <div class="blog-content">
                <h2><?php echo $blog['title']; ?></h2>
                <div class="meta">By <?php echo $blog['author']; ?> | <?php echo $blog['date']; ?></div>
                <p><?php echo $blog['content']; ?></p>
            </div>
        </div>
    <?php endforeach; ?>
 
</div>
 
<footer>
    &copy; <?php echo date('Y'); ?> My Blog. All rights reserved.
</footer>
 
</body>
</html>
