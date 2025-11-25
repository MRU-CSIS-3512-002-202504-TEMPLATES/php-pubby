<?php

session_start();
// Initialize the incidents array in the session if it doesn't exist.
if (!isset($_SESSION['incidents'])) {
    $_SESSION['incidents'] = [];
}
