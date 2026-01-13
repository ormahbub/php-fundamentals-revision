<?php ?>

<a href="index.php">Home</a><br><br>

<?php


$numbers = [3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14];

$sum = 0;

foreach ( $numbers as $number ) {
  if ( $number % 2 == 1 ) {
    echo $number . "<br>";
    $sum += $number;
  }
}

echo "Sum = " . $sum;

echo "<br><br>";

$adminRole = "admin";
$editorRole = "editor";

function userAccess( $role ) {
  if ( $role == "admin" ) {
    echo "Full access.";
  } else if ( $role == "editor" ) {
    echo "Limited access.";
  }
}

userAccess($editorRole);