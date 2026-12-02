<?php



// Display games
function show($rows) {
    if (!$rows) {
        echo "No games found<br>";
        return;
    }

    foreach ($rows as $game) {
        $price = $game['price'] / 100;

        echo $game['id'] . " " .
             htmlspecialchars($game['title']) . " | " .
             htmlspecialchars($game['genre']) . " | £" .
             number_format($price, 2) . "<br>";
    }
}


// Display all games
function all_games($connection) {
    $sql = "SELECT id, title, genre, price
            FROM games
            ORDER BY title";

    return $connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


// Search for games
function find_games($connection, $text) {
    $sql = "SELECT id, title, genre, price
            FROM games
            WHERE title LIKE ?";

    $statement = $connection->prepare($sql);
    $statement->execute(["%" . $text . "%"]);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}


// Menu
$choice = "";

while ($choice != "q") {

    echo "<br>1 All games<br>";
    echo "2 Search<br>";
    echo "q Quit<br>";

    $choice = $_GET['choice'] ?? '';

    if ($choice == "1") {
        show(all_games($connection));

    } elseif ($choice == "2") {
        $search = $_GET['search'] ?? '';

        if ($search != '') {
            show(find_games($connection, $search));
        }
    }

    break;
}

?>