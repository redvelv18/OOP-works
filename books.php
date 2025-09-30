<?php 
class Books {
    
    public $title;
    public $author;
  

//    private $books = [
//         1 => [
//             'title' => 'The Great Gatsby',
//             'author' => 'F. Scott Fitzgerald'
//         ],
//         2 => [
//             'title' => '1984',
//             'author' => 'George Orwell'
//         ],
//         3 => [
//             'title' => 'Pride and Prejudice',
//             'author' => 'Jane Austen'
//         ]
//     ];
private $books = [];


    //-------  the construct is present per requirement.
    function __construct($title, $author) {
        $this->title = $title;
        $this->author = $author;
    }

    function get_title() {
      return $this->title;
    }

    function get_author() {
      return $this->author;
    }
  }

