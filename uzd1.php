<?php
$vards = "Anna";
echo $vards . "<br>";
$vards2 = "Zane";
echo $vards2 . "<br>";

$vecums = 20;
echo $vards . " ";
echo $vecums . "<br>";
echo "<br>";
$vards = "Annaa";
$uzvards = "Ozola";
$pilnsVards = $vards . " " . $uzvards;
echo "Pilns vārds: " . $pilnsVards;
echo "<br>";
echo "<hr>";
echo "<br>";
$produkts = "Pele";
$cena = 19.99;
echo "Produkts {$produkts} maksā {$cena} EUR.";
echo "<h1>Mācības</h1>";
echo "<br>";
echo "Produkts $produkts maksā $cena EUR.";
echo "<hr>";
for ($i = 1; $i <= 5; $i++) {
    echo "Iterācija: $i<br>";
}
echo "<hr>";
echo "<hr>";
echo "<hr>";
echo "<hr>";

for ($i = 10; $i >= 0; $i--) {
    echo "$i ";
}
echo "Starts!";

echo "<hr>";
echo "<hr>";
echo "<hr>";
echo "<hr>";
echo "<hr>";
$atlikums = 100;

while ($atlikums > 0) {
    echo "Atlikums: $atlikums<br>";
    $atlikums -= 30;
}

echo "Cikls pabeigts";

echo "<hr>";
$skaitlis = 10;

do {
    echo "Izpildās vismaz vienreiz: $skaitlis";
    $skaitlis++;
} while ($skaitlis < 5);

echo "<hr>";
$valodas = ["PHP", "JavaScript", "Python"];

foreach ($valodas as $valoda) {
    echo "<li>$valoda</li>";
}

echo "<hr>";
$valodas = ["PHP", "JavaScript", "Python"];
echo "<table border='1'>";
$i = 1;
foreach ($valodas as $valoda) {
    echo "<tr><td>$i</td><td>$valoda</td></tr>";
    $i++;
}
echo "</table>";

echo "<hr>";
$students = [
    "vards" => "Anna",
    "vecums" => 18,
    "pilseta" => "Jelgava"
];

foreach ($students as $atslega => $vertiba) {
    echo "$atslega: $vertiba<br>";
}

echo "<hr>";
echo "<hr>";
echo "<hr>";
echo "<pre>";
$skaitli = [1, 2, 3];

foreach ($skaitli as &$skaitlis) {
    $skaitlis *= 2;
}
unset($skaitlis);

print_r($skaitli);

echo "<hr>";
echo "<hr>";
echo "<hr>";
echo "<hr>";
echo "<hr>";
$atzimes = [7, 9, 6, 10, 8];
$summa = 0;

foreach ($atzimes as $atzime) {
    $summa += $atzime;
}

$videja = $summa / count($atzimes);
echo "Vidējā: $videja";

echo "<hr>";
echo "<hr>";
echo "<hr>";
echo "<hr>";
$atzimes = [3, 7, 4, 9, 2, 6];
$nesekmigas = 0;

foreach ($atzimes as $atzime) {
    if ($atzime < 4) {
        $nesekmigas++;
    }
}

echo "Nesekmīgo skaits: $nesekmigas";

echo "<hr>";
echo "<hr>";
$temperaturas = [4, 12, 7, 1, 15, 6];
$min = $temperaturas[1];
$max = $temperaturas[0];
// $min = 0;
// $max = 0;
print_r($temperaturas);
echo PHP_EOL;
foreach ($temperaturas as $t) {
    if ($t < $min) $min = $t;
    if ($t > $max) $max = $t;
}

echo "Min: $min, Max: $max";

echo "<hr>";
echo "<hr>";

echo "<table border='1'>";

for ($rinda = 1; $rinda <= 5; $rinda++) {
    echo "<tr>";

    for ($kolonna = 1; $kolonna <= 5; $kolonna++) {
        echo "<td>" . ($rinda * $kolonna) . "</td>";
    }

    echo "</tr>";
}

echo "</table>";

echo "<hr>";
echo "<hr>";
$i = 1;
while ($i <= 2) {
    echo $i;
    $i++; // $i++ ir aizmirsts -> nosacījums nekad nemainās
}

echo "<hr>";
echo "<hr>";

for ($i = 2; $i <= 10; $i++) {
    echo "Iterācija: $i<br>";
}

echo "<hr>";
echo "<hr>";
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= 3; $j++) {
        echo "$i.$j ";
    }
}

echo "<hr>";
$atzimes = [8, 3, 7, 10, 4, 2, 9, 6];
$summa = 0;
$sekmigas = 0;
$nesekmigas = 0;
$max = $atzimes[0];

foreach ($atzimes as $atzime) {
    if ($atzime < 1 || $atzime > 10) {
        continue;
    }

    $summa += $atzime;

    if ($atzime >= 4) {
        $sekmigas++;
    } else {
        $nesekmigas++;
    }

    if ($atzime > $max) {
        $max = $atzime;
    }
}

$derigoSkaits = $sekmigas + $nesekmigas;
$videja = $derigoSkaits > 0 ? $summa / $derigoSkaits : null;

echo "Sekmīgas: $sekmigas<br>";
echo "Nesekmīgas: $nesekmigas<br>";
echo "Maksimālā: $max<br>";
echo "Vidējā: " . ($videja === null ? "nav datu" : round($videja, 2));

echo "<hr>";
for ($i = 1; $i <= 3; $i++) {
    echo "SĀKUMS i=$i<br>";
    // pārbaudāmais kods
    echo "BEIGAS i=$i<br>";
}

echo "<hr>";

$valodas = ["PHP", "JavaScript", "Python"];

echo $valodas[0]; // PHP
echo "<hr>";
echo $valodas[2]; // Python
echo "<hr>";
var_dump($valodas);

echo "<hr>";
$valodas = ["PHP", "JavaScript"];
$valodas[] = "Python";
$valodas[] = "Java";
print_r($valodas);

echo "<hr>";

$students = [
    "vards" => "Anna",
    "uzvards" => "Ozola",
    "vecums" => 18,
    "aktiva" => true
];

echo $students["vards"];
echo " " . $students["uzvards"];
$studenti = [
    ["vards" => "Anna", "atzime" => 8],
    ["vards" => "Jānis", "atzime" => 6],
    ["vards" => "Marta", "atzime" => 10]
];
echo "<table border='1'>";
echo "<tr><th>Vārds</th><th>Atzīme</th></tr>";

foreach ($studenti as $students) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($students["vards"]) . "</td>";
    echo "<td>" . $students["atzime"] . "</td>";
    echo "</tr>";
}

echo "</table>";
