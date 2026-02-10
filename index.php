<?php
include "config.php";

$visitTime = date("d-m-Y H:i:s");
$currentHour = date("H");

echo "<h2>Welcome to $universityName Eco-Track Portal</h2>";
echo "<p>Your visit time: $visitTime</p>";


if ($currentHour >= 0 && $currentHour < 2) {
    echo "<p><strong>System Maintenance</strong></p>";
} else {
    echo "<p><strong>System Active</strong></p>";
}
?>