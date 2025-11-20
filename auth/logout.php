<?php
session_start();
session_destroy();
header("Location: /fabric-inventory/auth/login.php");
exit;
