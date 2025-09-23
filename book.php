<?php

require_once "database.php";

class Book extends Database
{
    public $id = "";
    public $title = "";
    public $author = "";
    public $genre = "";
    public $publicationYear = "";

    public function fetchBook($bookId)
    {
        $sql = "SELECT * FROM book WHERE id = :id";

        $query = $this->connect()->prepare($sql);
        $query->bindParam(":id", $bookId);

        if ($query->execute())
        {
            return $query->fetch();
        }
        else
        {
            return null;
        }
    }

    public function addBook() 
    {
        $sql = "INSERT INTO book (title, author, genre, publicationYear) VALUES (:title, :author, :genre, :publicationYear)";
        
        $query = $this->connect()->prepare($sql);

        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre", $this->genre);
        $query->bindParam(":publicationYear", $this->publicationYear);

        return $query->execute();
    }

    public function viewBooks($search = "", $genre = "") 
    {
        $sql = "SELECT * FROM book WHERE title LIKE CONCAT('%', :search, '%')";
        
        if (!empty($genre)) {
            $sql .= " AND genre = :genre";
        }

        $sql .= " ORDER BY title ASC";
        
        $query = $this->connect()->prepare($sql);
        $query->bindParam(":search", $search);
        
        if (!empty($genre)) {
            $query->bindParam(":genre", $genre);
        }
        
        if ($query->execute()) 
        {
            return $query->fetchAll();
        } 
        else 
        {
            return null;
        }
    }

    public function editBook($bookId)
    {
        $sql = "UPDATE book SET title = :title, author = :author,
                genre = :genre, publicationYear = :publicationYear
                WHERE id = :id";
        
        $query = $this->connect()->prepare($sql);
        
        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre", $this->genre);
        $query->bindParam(":publicationYear", $this->publicationYear);
        $query->bindParam(":id", $bookId);

        return $query->execute();
    }

    public function deleteBook($bookId)
    {
        $sql = "DELETE FROM book WHERE id = :id";

        $query = $this->connect()->prepare($sql);
        $query->bindParam(":id", $bookId);

        return $query->execute();
    }

    public function doesBookExist($bookTitle)
    {
        $sql = "SELECT COUNT(*) as total FROM book WHERE title = :title";
        $query = $this->connect()->prepare($sql);
        $query->bindParam(":title", $bookTitle);
        $record = null;
        if ($query->execute()) 
        {
            $record = $query->fetch();
        }

        if($record["total"] > 0)
        {
            return true;
        } 
        else 
        {
            return false;
        }
    }
}