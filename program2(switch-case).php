<?php
$marks = 72;

switch (true) {
    case ($marks >= 90):
        echo "Grade: A+";
        break;

    case ($marks >= 80):
        echo "Grade: A";
        break;

    case ($marks >= 70):
        echo "Grade: B";
        break;

    case ($marks >= 60):
        echo "Grade: C";
        break;

    default:
        echo "Fail";
}
?>
