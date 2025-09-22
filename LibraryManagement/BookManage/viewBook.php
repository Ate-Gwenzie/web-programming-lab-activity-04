<?php

require_once "../classes/book.php";
$bookObj = new Book();

$search ="";
if($_SERVER["REQUEST_METHOD"]=="GET"){
    $search = isset($_GET["search"])? trim(htmlspecialchars($_GET["search"])) : "";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        a{
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>
    <h1>Book List</h1>
    <form method="GET">
    <label for="search_Book">Search Book</label>
    <input type="search" name="search" id="search" value="<?= $search ?>">
    <input type="submit" value="Search">
    <br><br>
    <form>
    <table border="1">
        <tr>
            <td>Book No.</td>
            <td>Book Title</td>
            <td>Author</td>
            <td>Genre</td>
            <td>Publication Year</td>
        </tr>
        <?php 
        $no =1;
        foreach($bookObj->viewBook($search) as $book){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $book["title"] ?></td>
            <td><?= $book["author"] ?></td>
            <td><?= $book["genre"] ?></td>
            <td><?= $book["publication_year"]?></td>
        </tr>
        <?php
        }
        ?>
    </table>
     <br><br>
        <button><a href="addBook.php">Add Product</a></button>
</body>
</html>