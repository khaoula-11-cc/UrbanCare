<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['declarant','admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();
$id=(int)($_POST['id']??0);$titre=trim($_POST['titre']??'');$description=trim($_POST['description']??'');
$q=$pdo->prepare("SELECT user_id,statut FROM signalements WHERE id=?");$q->execute([$id]);$r=$q->fetch();
if(!$r||($r['user_id']!=user()['id']&&user()['role']!=='admin')||$r['statut']!=='recu'){http_response_code(403);exit('Modification impossible.');}
$u=$pdo->prepare("UPDATE signalements SET titre=?,description=? WHERE id=?");$u->execute([$titre,$description,$id]);flash('Signalement modifié.');header('Location: ../frontend/mes_signalements.php');exit;
