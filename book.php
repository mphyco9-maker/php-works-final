<?php

class Book {

    public $title;
    public $author;

    public function __construct() {
        $this->title = "PHP Basics";
    }
}

$myBook = new Book();

$myBook->author = "Ripban Winkle";

echo "Book Title: " . $myBook->title . "<br>";
echo "Book Author: " . $myBook->author;

?>

