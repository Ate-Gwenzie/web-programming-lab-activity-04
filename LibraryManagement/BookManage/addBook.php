<?php
require_once "../classes/book.php";
$bookObj = new Book();

$book = ["title"=>"","author"=>"","genre"=>"","publication_year"=>""];
$errors = ["title"=>"","author"=>"","genre"=>"","publication_year"=>""];

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $book["title"]=trim(htmlspecialchars($_POST["title"]));
    $book["author"]=trim(htmlspecialchars($_POST["author"]));
    $book["genre"]=trim(htmlspecialchars($_POST["genre"]));
    $book["publication_year"]=trim(htmlspecialchars($_POST["publication_year"]));

    if(empty($book["title"])){
        $errors["title"] = "Title is needed";
    }

    if(empty($book["author"])){
        $errors["author"] = "Author name is needed";
    }

    if(empty($book["genre"])){
        $errors["genre"] = "Please select a Genre ";
    }

    if(empty($book["publication_year"])){
        $errors["publication_year"] = "Publication Year is needed";
    }
    elseif(!is_numeric($book["publication_year"])||$book["publication_year"]>= 2026){
        $errors["publication_year"] ="Year Must be in the past, not present and forward";
    }

    if(empty(array_filter($errors))){
        $bookObj->title =$book["title"];
        $bookObj->author =$book["author"];
        $bookObj->genre =$book["genre"];
        $bookObj->publication_year =$book["publication_year"];

        if($bookObj->addBook()){
            header("Location: viewBook.php");
            exit();
        }else{
            echo "book added failed";
        }
    }
    //$bookObj->AddNewBook();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
    <style>
        label{
            display:block;
        }
        span, .error{
            color: red;
            margin: 0;
        }
    </style>
</head>
<body>
    <h1>Add New Book</h1>
    <form action="" method="POST">
        <label for="">Field with <span>*</span> Are required to be inputted.</label><br>

        <label for="title">Book Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?=$book["title"] ?>">
        <p class="error"><?= $errors["title"] ?? "";?></p>
        <br>
        
        <label for="title">Name of Author <span>*</span></label>
        <input type="text" name="author" id="author" value="<?=$book["author"] ?>">
        <p class="error"><?= $errors["author"]; ?></p>
        <br>

        <label for="genre">Genre <span>*</span></label>
        <select name="genre" id="genre">
           <option value="">Select Genre</option>
           <option value="History" <?= ($book["genre"]=="History")?"selected":"" ?>>History</option>
           <option value="Science" <?= ($book["genre"]=="Science")?"selected":"" ?>>Science</option>
           <option value="Fiction" <?= ($book["genre"]=="Fiction")?"selected":"" ?>>Fiction</option>
        </select>
        <p class="error"><?= $errors["genre"];?></p><br>

        <label for="publication_year">Publication Year <span>*</span></label>
        <input type="number" name="publication_year" id="publication_year" value="<?=$book["publication_year"] ?>">
        <p class="error"><?= $errors["publication_year"]; ?></p>
        <br>
        <input type="submit" value="Enter Book">
    </form>
</body>
</html>