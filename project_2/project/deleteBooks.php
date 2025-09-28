<?php

require_once "../classes/books.php";
$booksObj = new Books();


if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(isset($_GET["id"])){
        $bid = trim(htmlspecialchars($_GET["id"]));
        $books = $booksObj->fetchBooks($bid);
        
        if(!$books){
            echo "<a href='viewBooks.php'>View Books</a>";
            exit("No product found");
    }else{
        echo "<a href='viewBooks.php'>View Books</a>";
        exit("No product found");
    }
}
}