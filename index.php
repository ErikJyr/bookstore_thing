<?php
require 'database.php';
$stmt = $pdo->query('SELECT id, title FROM books');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boook</title>
</head>
<h1>Bookstore thing</h1>
<body>
    <ul>
<?php while ( $book = $stmt->fetch() ) { ?>
        <li>
            <a href="book.php?id=<?= $book['id']; ?>">
                <?= $book['title']; ?>
            </a>
        </li>
<?php } ?>
    </ul>
</body>
</html>