<?php
session_start();
echo 'Session ID: ' . session_id() . '<br>';
echo 'Session Data: <pre>'; print_r($_SESSION); echo '</pre>';
?>
