<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['declarant','admin']);
$pageTitle='Nouveau signalement';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1>Déclarer un problème</h1><form class="form" method="post" enctype="multipart/form-data" action="../backend/ajouter_signalement.php">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Titre</label><input name="titre" required maxlength="150">
<label>Catégorie</label><select name="categorie" required><option value="">Choisir</option><?php foreach(['Voirie','Éclairage','Propreté','Déchets','Espaces verts','Eau et assainissement','Autre'] as $c): ?><option><?= e($c) ?></option><?php endforeach; ?></select>
<label>Description</label><textarea name="description" required></textarea>
<label>Quartier</label><input name="quartier" required>
<label>Latitude (facultatif)</label><input type="number" step="any" name="latitude">
<label>Longitude (facultatif)</label><input type="number" step="any" name="longitude">
<label>Photo (JPG, PNG ou WEBP, 5 Mo max.)</label><input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
<button class="btn">Envoyer le signalement</button></form>
<?php require __DIR__.'/../../../shared/includes/footer.php'; ?>
