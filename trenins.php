<?php
echo "<pre>";
// $vards = "Anna";
// $vecums = 18;
// $pilseta = "Jelgava";

// echo $vards;
// echo "<br>";
// $vecums = 19;
// echo $vecums;
// echo "<br>";

// $produkts = "Pele";
// $cena = 19.99;
// echo "Produkts {$produkts} maksā {$cena} EUR.";


// echo "<br>";
// echo "<hr>";
// $students["vecums"] = 19;
// $students["pilseta"] = "Jelgava";
// print_r($students);

echo "<hr>";
echo "<hr>";
echo "<table border='1'>";
echo "<tr><th>Vārds</th><th>Atzīme</th></tr>";

foreach ($studenti as $students) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($students["vards"]) . "</td>";
    echo "<td>" . $students["atzime"] . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<hr>";
echo "<hr>";
$krasa = ["sarkanā", "zaļa"];
$krasa[] = "zila";
array_push($krasa, "melna", "balta");
print_r($krasa);
