<?php

require_once "book.php";
$bookObj = new Book();

$search = "";

if($_SERVER["REQUEST_METHOD"] == "GET")
{
    $search = isset($_GET["search"]) ? trim(htmlspecialchars($_GET["search"])) : "";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
</head>
<body>
    <h1>Books</h1>
    <form action="" method="GET">
        <label for="search">Search:</label>
        <input type="search" name="search" id="search" value="<?= $search ?>">
        <input type="submit" value="Search">
    </form>
    <button><a href="addBook.php">Add Book</a></button>
    <table border=1>
        <tr>
            <th>No.</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Publication Year</th>
        </tr>
        <?php
            $no = 1;
            foreach($bookObj->viewBooks($search) as $book)
            {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $book["title"] ?></td>
            <td><?= $book["author"] ?></td>
            <td><?= $book["genre"] ?></td>
            <td><?= $book["publicationYear"] ?></td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>