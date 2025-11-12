<?php
session_start();
session_unset();
session_destroy();
header("Location: /dt-infra-kcp-v2/users/user_login.php");
exit();
?>