<?php include 'db.php'; 
$id = $_GET['id'];
$category = $conn->query("SELECT name FROM categories WHERE id=$id")->fetch(PDO::FETCH_ASSOC);
?>
 
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $category['name']; ?> - CNN Clone</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background: #cc0000; color: white; text-align: center; padding: 20px; }
        .category-news { text-align: center; padding: 20px; }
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
    <header><h1><?php echo $category['name']; ?> News</h1></header>
 
    <section class="category-news">
        <?php
        $articles = $conn->query("SELECT * FROM articles WHERE category_id=$id");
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
 
