<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();$id=(int)($_POST['id']??0);
$pdo->prepare("DELETE FROM signalements WHERE id=?")->execute([$id]);flash('Signalement supprimé.');header('Location: ../frontend/mes_signalements.php');exit;
