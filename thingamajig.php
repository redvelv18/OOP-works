<?php 
include 'books.php';

$books = [
    1 => new Books(
'The Great Gatsby',
'F. Scott Fitzgerald'
    ),
    2 => new Books(
'1984',
'George Orwell'
    ),
    3 => new Books(
'Pride and Prejudice',
'Jane Austen'
    )
];

function addBook(&$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $books[] = ['title' => $title, 'author' => $author];
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

// function displayBook($id, $book) {
//     echo "ID: {$id} // Title: ". $book->get_title() . " // Author: " . $book->get_author(). "\n\n";
// }

function viewBooks($books){
    //$books = $books->getBooks();
    foreach ($books as $id => $book) {
        //displayBook($id, $book); 
        $book->display($id);
    }
}

function setStatus($books){
    $id = readline("enter book ID: \n");
    $books[$id]->settStatus($books);

}


echo "\n\nWelcome to the Library\n";

do {
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "5 - quit\n\n";
    $choice = readline();

    switch ($choice) {
        case 1:
            viewBooks($books);
            break;
        case 2:
            $id = readline("Enter book id: ");
            displayBook($id, $books[$id]);

            break;
        case 3:
            addBook($books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 7:
            setStatus($books);
            break;
        case 5:
            echo "Goodbye!\n";
            false;
            exit;
        case 13:
            print_r($books); 
            break;
        default:
            echo "Invalid choice\n";
    };

} while (true);