<?php include 'db.php'; 
$id = $_GET['id'];
$article = $conn->query("SELECT * FROM articles WHERE id=$id")->fetch(PDO::FETCH_ASSOC);
?>
 
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $article['title']; ?> - CNN Clone</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background: #cc0000; color: white; text-align: center; padding: 20px; }
        .article-container { width: 80%; margin: 30px auto; text-align: center; }
        .article-container img { width: 60%; border-radius: 10px; box-shadow: 0 3px 8px rgba(0,0,0,0.2); }
        .article-container h2 { margin-top: 20px; color: #cc0000; }
        .article-container p { text-align: justify; font-size: 18px; line-height: 1.6; margin-top: 20px; }
 
        @media (max-width: 768px) {
            .article-container img { width: 100%; }
        }
    </style>
</head>
<body>
    <header><h1><?php echo $article['title']; ?></h1></header>
    <div class="article-container">
        <img src="<?php echo $article['image_url']; ?>" alt="news"><br>
        <h2><?php echo $article['title']; ?></h2>
        <p><?php echo $article['content']; ?></p>
    </div>
</body>
</html>
 
