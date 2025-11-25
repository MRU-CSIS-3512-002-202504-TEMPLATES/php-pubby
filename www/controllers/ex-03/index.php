<?php

require 'bootstrap.php';
require 'shared.php';

// Prepare data for the view
$new_incident_id = next_ticket();
$incidents = $_SESSION['incidents'];

require path_to('views/ex-03/index.view.php');
