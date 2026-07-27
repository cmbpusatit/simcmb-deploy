<?php
session_start();

$ret['status'] = true;
unset($_SESSION['s_pass']);

echo json_encode($ret);