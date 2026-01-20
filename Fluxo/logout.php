<?php
session_start();
session_unset();
session_destroy();

header("Location: /fluxo/login.php");
exit();
