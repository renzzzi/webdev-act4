<?php

require_once "book.php";
$bookObj = new Book();

$book = [];
$errors = [];
$bookId = "";

if ($_SERVER["REQUEST_METHOD"] == "GET")
{
    if (isset($_GET["id"]))
    {
        $bookId = trim(htmlspecialchars($_GET["id"]));
        $book = $bookObj->fetchBook($bookId);
        
        if (!$book)
        {
            echo "<a href='viewBooks.php'>View Books</a>";
            exit("No book found");
        }
    }
    else
    {
        echo "<a href='viewBooks.php'>View Books</a>";
        exit("No book found");
    }
}
elseif ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $bookId = trim(htmlspecialchars($_GET["id"]));
    
    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["publicationYear"] = trim(htmlspecialchars($_POST["publicationYear"]));

    if (empty($book["title"]))
    {
        $errors["title"] = "Book title is required.";
    }
    elseif ($bookObj->doesBookExist($book["title"]))
    {
        $errors["title"] = "Book title already exist.";
    }

    if (empty($book["author"]))
    {
        $errors["author"] = "Book author is required.";
    }

    if (empty($book["genre"]))
    {
        $errors["genre"] = "Please select a genre.";
    }

    if (empty($book["publicationYear"]))
    {
        $errors["publicationYear"] = "Book publication year is required.";
    }
    elseif (!(is_numeric($book["publicationYear"])))
    {
        $errors["publicationYear"] = "Publication year must be a number";
    }
    elseif ($book["publicationYear"] > date("Y"))
    {
        $errors["publicationYear"] = "Publication year must be on or before the current year.";
    }

    if (empty(array_filter($errors)))
    {
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre = $book["genre"];
        $bookObj->publicationYear = $book["publicationYear"];

        if ($bookObj->editBook($bookId))
        {
            header("Location: viewBooks.php");
        }
        else
        {
            echo "Failed";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <style>
        label {
            display: block;
        }

        span {
            color: red;
        }

        .error {
            color: red;
            margin: 0;
        }
    </style>
</head>
<body>
    <h1>Edit Book</h1>
    <label>Fields with <span>*</span> are required</label>
    <br>
    <form action="" method="POST">
        <label for="title">Book Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?= $book["title"] ?? "" ?>">
        <p class="error"><?= $errors["title"] ?? "" ?></p>
        <br>
        <label for="author">Author <span>*</span></label>
        <input type="text" name="author" id="author" value="<?= $book["author"] ?? "" ?>">
        <p class="error"><?= $errors["author"] ?? "" ?></p>
        <br>
        <label for="genre">Genre <span>*</span></label>
        <select name="genre" id="genre">
            <option value="">--Select--</option>
            <option value="History" <?= (isset($book["genre"]) && $book["genre"] == "History") ? "selected" : "" ?>>History</option>
            <option value="Science" <?= (isset($book["genre"]) && $book["genre"] == "Science") ? "selected" : "" ?>>Science</option>
            <option value="Fiction" <?= (isset($book["genre"]) && $book["genre"] == "Fiction") ? "selected" : "" ?>>Fiction</option>
        </select>
        <p class="error"><?= $errors["genre"] ?? "" ?></p>
        <br>
        <label for="publicationYear">Publication Year <span>*</span></label>
        <input type="number" name="publicationYear" id="publicationYear" value="<?= $book["publicationYear"] ?? "" ?>">
        <p class="error"><?= $errors["publicationYear"] ?? "" ?></p>
        <br>
        <input type="submit" value="Edit Book">
    </form>
</body>
</html>