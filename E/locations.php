<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$dsn = 'mysql:host=127.0.0.1;dbname=ateliers_velo;charset=utf8mb4';
$dbUser = 'root';
$dbPass = ''; 

$pdo = new PDO($dsn, $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$sql = '
    SELECT
        locations.client,
        velos.modele,
        locations.date_debut,
        locations.date_fin,
        locations.prix_total
    FROM locations
    INNER JOIN velos ON locations.velo_id = velos.id
    ORDER BY locations.id ASC
';

$locations = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Atelier E - Locations</title>
</head>
<body>
  <table border="1" cellpadding="6">
    <thead>
      <tr>
        <th>Client</th>
        <th>Modèle</th>
        <th>Date de début</th>
        <th>Date de fin</th>
        <th>Prix total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($locations as $location): ?>
        <tr>
          <td><?= e($location['client']) ?></td>
          <td><?= e($location['modele']) ?></td>
          <td><?= e($location['date_debut']) ?></td>
          <td><?= e($location['date_fin']) ?></td>
          <td><?= e($location['prix_total']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
