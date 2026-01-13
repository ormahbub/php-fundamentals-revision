<?php

?>

<a href="task.php">Task</a><br><br>

<?php

echo "A";

function test() {
  echo "B";
}

echo "C";

test();

echo "<br>";

$a = 10;
$b =& $a;
$a = 20;

echo $b;

echo "<br><br>";

$age = 17;

if ($age >= 18) {
    echo "Adult";
} else {
    echo "Minor";
}

echo "<br><br>";

$hasNID = true;
if ($age >= 18 && $hasNID) {
    echo "Eligible";
} else {
  echo "Not eligible";
}

echo "<br><br>";


$isAdmin = false;
$isEditor = true;

if ($isAdmin || $isEditor) {
    echo "Can edit";
}

echo "<br><br>";


$cahrs = ["A", "B", "C", "D"];

foreach ( $cahrs as $index => $char ) {
  echo "<br>" . $index + 1 . ":" . $char . "<br>";
}

echo "<br><br>";

$i = 1;
while ($i <= 5) {
    echo $i;
    $i++;
}

function add($a, $b) {
    return $a + $b;
}

echo "<br><br>";

// function test() {
//     echo "A";
//     return;
//     echo "B";
// }

echo "<br><br>";

function greet($name) { 
    return "Hello $name";
}

echo greet("Mahbub"); 

echo "<br><br>";


$colors = ['red', 'green', 'blue'];
echo $colors[1]; 

echo "<br><br>";

$user = [
    'name' => 'Mahbub',
    'age'  => 25,
    'role' => 'admin'
];

echo $user['role'];

echo "<br><br>";

if ($a = 5) { } // WRONG
if ($a == 5) { } // RIGHT

echo "<br><br>";

// $total += 10; // WRONG

// Correct
$total = 0;
$total += 10;

// $_GET['age']; // shouldn't do this

$age = isset($_GET['age']) ? (int) $_GET['age'] : 0; // Must do this
