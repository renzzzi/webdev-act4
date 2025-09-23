<?php

require_once "book.php";
$bookObj = new Book();

$search = "";
$genre = "";

if($_SERVER["REQUEST_METHOD"] == "GET")
{
    $search = isset($_GET["search"]) ? trim(htmlspecialchars($_GET["search"])) : "";
    $genre = isset($_GET["genre"]) ? htmlspecialchars($_GET["genre"]) : "";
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
    <h1>View Books</h1>
    <br>
    <button><a href="addBook.php">Add Book</a></button>
    <hr>
    <form action="" method="GET">
        <label for="search">Search:</label>
        <input type="search" name="search" id="search" value="<?= $search ?>">
        
        <label for="genre">Genre:</label>
        <select name="genre" id="genre">
            <option value="">All Genres</option>
            <option value="History" <?= ($genre == 'History') ? 'selected' : '' ?>>History</option>
            <option value="Science" <?= ($genre == 'Science') ? 'selected' : '' ?>>Science</option>
            <option value="Fiction" <?= ($genre == 'Fiction') ? 'selected' : '' ?>>Fiction</option>
        </select>

        <input type="submit" value="Search">
    </form>
    <br>
    <table border=1>
        <tr>
            <th>No.</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Publication Year</th>
            <th>Actions</th>
        </tr>
        <?php
            $no = 1;
            foreach($bookObj->viewBooks($search, $genre) as $book)
            {
                $message = "Are you sure you want to delete the book " . $book["title"] . "?";
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $book["title"] ?></td>
            <td><?= $book["author"] ?></td>
            <td><?= $book["genre"] ?></td>
            <td><?= $book["publicationYear"] ?></td>
            <td>
                <button><a href="editBook.php?id=<?= $book["id"] ?>">Edit</a></button>
                <button><a href="deleteBook.php?id=<?= $book["id"] ?>" onclick="return confirm('<?= $message ?>')">Delete</a></button>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>