<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_login();
if(user()['role']==='admin'){$q=$pdo->query("SELECT s.*,u.nom FROM signalements s JOIN utilisateurs u ON u.id=s.user_id ORDER BY s.created_at DESC");}
else{$q=$pdo->prepare("SELECT s.*,u.nom FROM signalements s JOIN utilisateurs u ON u.id=s.user_id WHERE s.user_id=? ORDER BY s.created_at DESC");$q->execute([user()['id']]);}
$rows=$q->fetchAll();$pageTitle='Signalements';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1><?= user()['role']==='admin'?'Tous les signalements':'Mes signalements' ?></h1><p><a class="btn" href="declaration.php">+ Nouveau signalement</a></p>
<div class="table-wrap"><table><tr><th>Titre</th><th>Catégorie</th><th>Quartier</th><th>Statut</th><th>Créé le</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= e($r['titre']) ?></td><td><?= e($r['categorie']) ?></td><td><?= e($r['quartier']) ?></td><td><?= e(status_label($r['statut'])) ?><?php if($r['statut']==='rejete'&&$r['motif_rejet']): ?><br><small>Motif : <?= e($r['motif_rejet']) ?></small><?php endif; ?></td><td><?= e($r['created_at']) ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5">Aucun signalement.</td></tr><?php endif; ?></table></div>
<?php require __DIR__.'/../../../shared/includes/footer.php'; ?>
