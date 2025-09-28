<?php

require_once "../classes/books.php";
$booksObj = new Books();

$books = [];
$error = [];

if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(isset($_GET["id"])){
        $bid = trim(htmlspecialchars($_GET["id"]));
        $books = $booksObj->fetchBooks($bid);
        
        if(!$books){
            echo "<a href='viewBooks.php'>View Books</a>";
            exit("No book found");
        }
    }else{
        echo "<a href='viewBooks.php'>View Books</a>";
        exit("No book found");
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $books["title"] = trim(htmlspecialchars($_POST["title"] ?? ""));
    if(empty($books["title"])){
        $error["title"] = "Title is required";
    }
    $books["author"] = trim(htmlspecialchars($_POST["author"] ?? ""));
    if(empty($books["author"])){
        $error["author"] = "Author is required";
    }
    $books["genre"] = trim(htmlspecialchars($_POST["genre"] ?? ""));
    if(empty($books["genre"])){
        $error["genre"] = "Genre is required";
    }
    $books["publication_year"] = trim(htmlspecialchars($_POST["publication_year"] ?? ""));
if(!empty($books["publication_year"])) {
    if(!is_numeric($books["publication_year"])) {
        $error["publication_year"] = "Publication year must be a number";
    } elseif(strlen($books["publication_year"]) != 4) {
        $error["publication_year"] = "Publication year must be 4 digits";
    } elseif((int)$books["publication_year"] > date("Y")) {
        $error["publication_year"] = "Publication year cannot be in the future";
    }elseif (empty($books["publication_year"])) {
        $error["publication_year"] = "Publication year is required";
    }
}
}

if(empty($error["title"]) && empty($error["author"]) && empty($error["genre"]) && empty($error["publication_year"])){
    $db = new Database();
    $booksObj = new Books($db);
    $booksObj->title = $books["title"];
    $booksObj->author = $books["author"];
    $booksObj->genre = $books["genre"];
    $booksObj->publication_year = $books["publication_year"];
    
    // Check if book already exists (assuming a method exists in Books class)
    if(method_exists($booksObj, 'isBookExist') && $booksObj->isBookExist($books["title"], $books["author"])) {
        $error["title"] = "Book already exists.";
    } else {
        if($booksObj->addBook()){
            echo "Book added successfully.";
            $books = ["title"=>"", "author"=>"", "genre"=>"", "publication_year"=>""];
        }else{
            echo "Failed to add book.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Books</title>
    <style> 
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background-color: white;
      text-align: center;
    }

    h1 {
      text-align: center;
      margin-top: 20px;
      margin-bottom: 20px;
      font-size: 28px;
    }

    form {
     width: 400px;
      margin: 0 auto; 
       display: inline-block;  
      text-align: left;     
      padding: 20px;
      border: 1px solid black;
      background-color: white;
      border-radius: 6px;
    }

    label {
      display: block;
      margin-top: 10px;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input, select {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
      border: 1px solid black;
      border-radius: 4px;
    }

    .btn-submit {
      background-color: blue;
      color: white;
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
    }

    .btn-submit:disabled {
      background-color: gray;
    }

    .error, span {
      color: red;
      margin: 0;
      font-size: 14px;
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 15px;
    }

    .back-link a {
      background-color: blue;
      color: white;
      padding: 8px 15px;
      border-radius: 6px;
      text-decoration: none;
    }
    </style>
</head>
<body>
     <h1>Edit Product</h1>
    <label>Fields with <span>*</span> are required</label>
    <form action="" method="post">
         <label>Title: <span>*</span></label><br>
        <input type="text" name="title" id="name" value="<?= $product["title"] ?? "" ?>">
        <p class="error"><?= $errors["title"] ?? "" ?></p>
        <label for="author">Author: <span>*</span></label>
        <input type="text" name="author" id="author" value="<?= $product["author"] ?? "" ?>">
        <p class="error"><?= $errors["author"] ?? "" ?></p>
        <label>Genre:<span>*</span></label><br>
        <select name="genre" id="genre">
            <option value="">--Select Genre--</option>
            <option value="Fiction"<?= (isset($product["genre"]) && $product["genre"] == "Fiction")? "selected":""; ?>>Fiction</option>
            <option value="Non-Fiction"<?= (isset($product["genre"]) && $product["genre"] == "Non-Fiction")? "selected":""; ?>>Non-Fiction</option>
            <option value="Science"<?= (isset($product["genre"]) && $product["genre"] == "Science")? "selected":"";  ?>>Science</option>
            <option value="History"<?= (isset($product["genre"]) && $product["genre"] == "History")? "selected":"";  ?>>History</option>
        </select>
        <p class="error"><?= $errors["genre"] ?? "" ?></p>
        <label for="publication_year">Publication Year: <span>*</span></label>
        <input type="text" name="publication_year" id="publication_year" value="<?= $product["publication_year"] ?? "" ?>">
        <p class="error"><?= $errors["publication_year"] ?? "" ?></p>
        <input type="submit" value="Update Product">
    </form>
</body>
</html>