<?php 
include 'gpt-books.php';


$bookCollection = new BookCollection();

$bookCollection->addBook(new Book('The Great Gatsby', 'F. Scott Fitzgerald'));
$bookCollection->addBook(new Book('1984', 'George Orwell'));
$bookCollection->addBook(new Book('Pride and Prejudice', 'Jane Austen'));


function displayBook($id, $book) {
    echo "ID: {$id} // Title: ". $book->get_title() . " // Author: " . $book->get_author(). "\n\n";
}
//-------  the teacher wanted to use get_thing() mainly. 
//-------  you have a function get_thing() in your different file, which shows you
//-------  the thing returned. (return->thing=$thing), and we call on it to give us
//-------  the title from the class (with the ID attached) and pull it out to display.

function viewBooks($bookCollection) {
    $books = $bookCollection->getBooks();
    foreach ($books as $id => $book) {
        displayBook($id, $book);
    }
}


function addBook($bookCollection) {
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $bookCollection->addBook(new Book($title, $author));
}
//-------  using the constructor in our Book class, we pull the inputed title and author
//-------  and add them to an array, which saves as an instance with an ID attached.

function deleteBook($bookCollection) {
    $id = readline("Enter book ID you want to delete: ");
    $bookCollection->deleteBook($id);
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
            viewBooks($bookCollection);
            break;
        case 2:
            $id = readline("Enter book id: ");
            $book = $bookCollection->getBook($id);
            if ($book) {
                displayBook($id, $book);
            } else {
                echo "Book not found!\n";
            }
            break;
        case 3:
            addBook($bookCollection);
            //-------  in the function we call we reference the class itself as the parameter
            //-------  since it's all saved in there!
            break;
        case 4:
            deleteBook($bookCollection);
            break;
        case 5:
            echo "Goodbye!\n";
            exit;
        case 13:
            print_r($bookCollection); 
            break;
        default:
            echo "Invalid choice\n";
    }

} while (true);
?>
