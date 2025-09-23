<?php 

require_once "book.php";
$bookObj = new Book();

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
        else
        {
            $bookObj->deleteBook($bookId);
            header("Location: viewBooks.php");
        }
    }
    else
    {
        echo "<a href='viewBooks.php'>View Books</a>";
        exit("No book found");
    }
}

?>