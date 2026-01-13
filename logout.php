<?php
session_start();
session_unset();
session_destroy();

header("Location: /techstore/login.php");
exit;
