<?php 
class Books {
    
    public $title;
    public $author;
    public $status;



    //-------  the construct is present per requirement.
    function __construct($title,$author,$status='available') {
        $this->title = $title;
        $this->author = $author;
        $this->status = $status;
    }
    function get_title() {
      return $this->title;
    }
    function get_author() {
      return $this->author;
    }

    // function displayBook($id, $book) {
    //     echo "ID: {$id} // Title: ". $book->get_title() . " // Author: " . $book->get_author(). "\n\n";
    // }

    function display($id){
        echo "ID: {$id} // Title: { $this->title } // Author:  { $this->author } // Status:  { $this->status } \n\n";
    }

    function settStatus($status){
        if ($this->status == 'available'){
            $this->status = 'unavailable';
        }
    else{
        $this->status = "available";
    }
    }
  }

