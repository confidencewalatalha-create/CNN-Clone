<?php include 'db.php'; ?>
 
<!DOCTYPE html>
<html>
<head>
    <title>CNN Clone</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background: #cc0000; color: white; text-align: center; padding: 20px; }
        nav { text-align: center; background: #f1f1f1; padding: 10px; }
        nav a { margin: 0 10px; color: black; text-decoration: none; font-weight: bold; }
        nav a:hover { color: #cc0000; }
 
        .featured h2 { text-align: center; color: #cc0000; }
        .news-card { display: inline-block; width: 30%; margin: 1%; vertical-align: top; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .news-card img { width: 100%; height: 200px; object-fit: cover; }
        .news-card h3 { padding: 10px; font-size: 18px; }
        .news-card h3 a { text-decoration: none; color: #333; }
        .news-card h3 a:hover { color: #cc0000; }
 
        @media (max-width: 768px) {
            .news-card { width: 100%; }
        }
    </style>
</head>
<body>
    <header><h1>CNN Clone</h1></header>
 
    <!-- Categories Navigation -->
    <nav>
        <?php
        $categories = $conn->query("SELECT * FROM categories");
        while($cat = $categories->fetch(PDO::FETCH_ASSOC)) {
            echo "<a href='category.php?id={$cat['id']}'>{$cat['name']}</a> ";
        }
        ?>
    </nav>
 
    <!-- Featured News -->
    <section class="featured">
        <h2>Breaking News</h2>
        <?php
        $articles = $conn->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 3");
        while($news = $articles->fetch(PDO::FETCH_ASSOC)) {
            echo "<div class='news-card'>
                    <img src='{$news['image_url']}' alt='news'>
                    <h3><a href='article.php?id={$news['id']}'>{$news['title']}</a></h3>
                  </div>";
        }
        ?>
    </section>
</body>
</html>
 
