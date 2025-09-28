<?php

require_once __DIR__ . '/Database.php';

class Books extends Database {
    
    public $id = "";
    public $title = "";
    public $author = "";
    public $genre = "";
    public $publicationYear = "";

   
    protected $db;

    
    public function __construct() {
        $this->db = new Database();
    }

   
    // Parameter constants
    const PARAM_TITLE = ':title';
    const PARAM_AUTHOR = ':author';
    const PARAM_GENRE = ':genre';
    const PARAM_PUBLICATION_YEAR = ':publication_year';

    public function addBook() {

        $sql = "INSERT INTO books (title, author, genre, publication_year)
                VALUES (:title, :author, :genre, :publication_year)";
        
        $query = $this->connect()->prepare($sql);

        // Bind parameters using constants
        $query->bindParam(self::PARAM_TITLE, $this->title);
        $query->bindParam(self::PARAM_AUTHOR, $this->author);
        $query->bindParam(self::PARAM_GENRE, $this->genre);
        $query->bindParam(self::PARAM_PUBLICATION_YEAR, $this->publicationYear);

        return $query->execute();
    }

    public function searchBooks($keyword) {
        $sql = "SELECT * FROM books WHERE title LIKE :keyword OR author LIKE :keyword OR genre LIKE :keyword ORDER BY title ASC";
        $query = $this->connect()->prepare($sql);
        $searchParam = "%" . $keyword . "%";
        $query->bindParam(":keyword", $searchParam);

        if ($query->execute()) {
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return null;
        }
    }
    
    public function viewBooks() {
        $sql = "SELECT * FROM books ORDER BY title ASC";
        $query = $this->db->connect()->prepare($sql);

        if ($query->execute()) {
            return $query->fetchAll();
        } else {
            return null;
        }
    }

public function isBookExist($title, $id = "") {
    $sql = "SELECT COUNT(*) as total FROM books WHERE title = :title AND id <> :id";
    $query = $this->connect()->prepare($sql);
    $query->bindParam(":title", $title);
    $query->bindParam(":id", $id);

    if ($query->execute()) {
        $record = $query->fetch();
        return $record["total"] > 0;
    } else {
        return false;
    }
}

public function fetchBooks($bid) {
    $sql = "SELECT * FROM books WHERE id = :id";
    $query = $this->connect()->prepare($sql);
    $query->bindParam(":id", $bid);

    if ($query->execute()) {
        return $query->fetch();
    } else {
        return null;
    }
}


    public function editBooks($bid) {
        $sql = "UPDATE books SET title=:title, author=:author, genre=:genre, publication_year=:publication_year WHERE id = :id";
        
        $query = $this->connect()->prepare($sql);

         $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre", $this->genre);
        $query->bindParam(":publication_year", $this->publication_year);
        $query->bindParam(":id", $bid);

        return $query->execute();
    }

    public function delete($bid) {
        $sql = "DELETE FROM books WHERE id = 0:id";
        
}
// View books
// var_dump($obj->viewBooks());

}