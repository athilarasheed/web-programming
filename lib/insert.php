<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

echo "Insert.php is working!";

<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $acc = $_POST['accession_no'] ?? '';
    $title = $_POST['title'] ?? '';
    $authors = $_POST['authors'] ?? '';
    $edition = $_POST['edition'] ?? '';
    $publisher = $_POST['publisher'] ?? '';

    if ($acc == '') {
        die("Error: Accession Number is missing!");
    }

    $sql = "INSERT INTO books
    (accession_no, title, authors, edition, publisher)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issss",
        $acc,
        $title,
        $authors,
        $edition,
        $publisher
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Book details inserted successfully!";
    }
    else {
        echo "Error: " . mysqli_error($conn);
    }

    echo "<br><a href='add.php'>Add Another Book</a>";
    echo "<br><a href='search.php'>Search Books</a>";

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
