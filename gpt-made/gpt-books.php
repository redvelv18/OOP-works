<?php 
class Book {
    public $title;
    public $author;
  

    //-------  usually you must include a construct so it knows how to make things
    function __construct($title, $author) {
        $this->title = $title;
        $this->author = $author;
    }

    function set_title($title) {
        $this->title = $title;
    }
    function get_title() {
        return $this->title;
    }

    function set_author($author) {
        $this->author = $author;
    }
    function get_author() {
        return $this->author;
    }
}


    //-------  the main operator here, really
class BookCollection {
    private $books = [];

        //-------  we set an array here, but instead of a regular array it's one that's
            //-------  connected to classes and instances.

    //-------  set an empty array to put data into
    public function addBook($book) {
        $this->books[] = $book;
    }

    public function deleteBook($id) {
        if (isset($this->books[$id])) {
            unset($this->books[$id]);
        }
    }
    //-------  if a book exists, you take it out of the shelf and burn it.

    public function getBooks() {
        return $this->books;
    }

    public function getBook($id) {
        return isset($this->books[$id]) ? $this->books[$id] : null;
    }
    //-------  we pull a specific book out of the shelf for display.
}
?>
