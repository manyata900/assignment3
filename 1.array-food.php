<?php
$foods = ["Sushi", "Lasagna", "Momo", "keema-noodle", "laphing"];

echo "My Favorite Foods:<br>";
$count = 1;
foreach ($foods as $food) {
    echo $count . ". " . $food ."<br>";
    $count++;
}
?>