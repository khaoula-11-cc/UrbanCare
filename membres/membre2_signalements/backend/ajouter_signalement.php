<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['declarant','admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();
$t=trim($_POST['titre']??'');$c=trim($_POST['categorie']??'');$d=trim($_POST['description']??'');$q=trim($_POST['quartier']??'');
$allowed=['Voirie','Éclairage','Propreté','Déchets','Espaces verts','Eau et assainissement','Autre'];
if($t===''||$d===''||$q===''||!in_array($c,$allowed,true)){flash('Veuillez remplir correctement le formulaire.','error');header('Location: ../frontend/declaration.php');exit;}
try{$photo=upload_image('photo','signalements');$lat=$_POST['latitude']!==''?filter_var($_POST['latitude'],FILTER_VALIDATE_FLOAT):null;$lng=$_POST['longitude']!==''?filter_var($_POST['longitude'],FILTER_VALIDATE_FLOAT):null;
$s=$pdo->prepare("INSERT INTO signalements(user_id,titre,categorie,description,quartier,latitude,longitude,photo) VALUES(?,?,?,?,?,?,?,?)");$s->execute([user()['id'],$t,$c,$d,$q,$lat,$lng,$photo]);
$admins=$pdo->query("SELECT id FROM utilisateurs WHERE role IN ('agent','admin') AND actif=1")->fetchAll();foreach($admins as $a)notify($pdo,(int)$a['id'],"Nouveau signalement : ".$t);
flash('Votre signalement a été enregistré.');header('Location: ../frontend/mes_signalements.php');
}catch(Throwable $e){flash($e->getMessage(),'error');header('Location: ../frontend/declaration.php');}exit;
