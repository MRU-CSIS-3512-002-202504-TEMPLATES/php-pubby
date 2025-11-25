<?php

require_once 'bootstrap.php';
require_once 'shared.php';


$incident_id = $_POST['ticket_id'];
$desc = $_POST['incident_description'] ?? '';
$severity = $_POST['incident_severity'] ?? '';

array_unshift($_SESSION['incidents'], [
    "incident_id" => $incident_id,
    "desc" => $desc,
    "severity" => $severity
]);

redirect("/ex-03");
