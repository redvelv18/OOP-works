<?php 
class Books {
    
    public $title;
    public $author;
  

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

