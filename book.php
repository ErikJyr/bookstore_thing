<?php

require 'database.php';

$id = $_GET['id'];

$isSuccess = $_GET['update'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id;');
$stmt->execute(['id' => $id]);
$book = $stmt->fetch();

$stmt = $pdo->prepare(
    'SELECT authors.first_name, authors.last_name
     FROM book_authors
     JOIN authors ON book_authors.author_id = authors.id
     WHERE book_authors.book_id = :id;'
);
$stmt->execute(['id' => $id]);
$authors = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $book['title']; ?></title>
</head>
<body>
    
<?php if ( $isSuccess == 'success' ) { ?>

<span style="display: flex; justify-content: center; color: forestgreen; font-weight: bold; font-size: larger;">Changes saved</span>

<?php } ?>
<h1><?= $book['title']; ?></h1>
<?php foreach ($authors as $author) { ?>
<h2><?= $author['first_name'] . ' ' . $author['last_name']; ?></h2>
<?php } ?>

<a href="edit.php?id=<?= $book['id']; ?>">Change</a>
<a href="./">Back to list</a>

</body>
</html>
