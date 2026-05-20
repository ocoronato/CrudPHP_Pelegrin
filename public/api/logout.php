<?php
/**
 * Logout - Sair da Aplicação
 */

session_start();
session_destroy();
header('Location: ../index.php');
exit;
?>
