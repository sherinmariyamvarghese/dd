<?php
$employees = [
  "101" => ["name" => "deric", "department" => "Web Development", "salary" => 50000],
  "102" => ["name" => "dennis", "department" => "Design", "salary" => 45000],
  "103" => ["name" => "manu", "department" => "Marketing", "salary" => 48000]
];

$empId = $_GET['id'] ?? '';

if (array_key_exists($empId, $employees)) {
  echo json_encode($employees[$empId]);
} else {
  echo json_encode(["name" => "Not Found", "department" => "-", "salary" => "0"]);
}
?>
