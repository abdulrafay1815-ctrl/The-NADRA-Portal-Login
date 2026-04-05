<?php

function checkVotingAge() {

    $name = $_POST['full_name'];
    $birthYear = $_POST['birth_year'];

    $currentYear = 2026;
    $age = $currentYear - $birthYear;

    if ($age >= 18) {
        echo "<h2 style='color:green;'>Verification Successful</h2>";
    } else {
        echo "<h2 style='color:red;'>Access Denied: Under 18</h2>";
    }
}

checkVotingAge();

?>