<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Program 7 - States Pattern Matching</title>
</head>
<body>
<?php
$states = "Mississippi Alabama Texas Massachusetts Kansas";
$words = explode(" ", $states);
$statesList = [];

echo "<h3>Original Array</h3>";
foreach ($words as $index => $word) {
  echo "states[$index] = $word<br>";
  if (str_ends_with(strtolower($word), "xas")) {
    $statesList[0] = $word;
  }
  if (strtolower(substr($word, 0, 1)) === "k" && str_ends_with(strtolower($word), "s")) {
    $statesList[1] = $word;
  }
  if (str_starts_with($word, "M") && str_ends_with(strtolower($word), "s")) {
    $statesList[2] = $word;
  }
  if (str_ends_with(strtolower($word), "a")) {
    $statesList[3] = $word;
  }
}
ksort($statesList);
echo "<h3>Resultant Array</h3>";
foreach ($statesList as $index => $word) {
  echo "statesList[$index] = $word<br>";
}
?>
</body>
</html>
