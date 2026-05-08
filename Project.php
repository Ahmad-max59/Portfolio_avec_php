<?php
require 'fonctions.php';

$projets = [
    [
        'titre'        => 'TechEdu Africa',
        'description'  => 'Plateforme fictive d\'une école de technologie, conçue pour promouvoir l\'apprentissage de l\'informatique en Afrique.',
        'technologies' => ['HTML', 'CSS', 'Design'],
        'image'        => 'Image/Class2.jpg',
        'outils'       => ['VS Code', 'CSS Gradient Generator'],
        'role'         => [
            'Créer la structure HTML et les styles CSS',
            'Concevoir une mise en page fluide',
            'Intégrer des images et des liens',
        ],
    ],
    [
        'titre'        => 'Configuration Réseaux',
        'description'  => 'Exploration des bases de la configuration réseau avec Cisco Packet Tracer.',
        'technologies' => ['Cisco', 'Réseaux', 'IP'],
        'image'        => 'Image/top-view-wi-fi-router-with-laptop-vacuum-cleaner.jpg',
        'outils'       => ['Cisco Packet Tracer'],
        'role'         => [
            'Créer un réseau virtuel',
            'Configurer les adresses IP',
            'Tester la connectivité',
        ],
    ],
    [
        'titre'        => 'Apprentissage JavaScript',
        'description'  => 'Projet autodidacte pour découvrir les bases du langage.',
        'technologies' => ['JavaScript', 'VS Code'],
        'image'        => 'Image/JavaScript.png.jpg',
        'outils'       => ['VS Code'],
        'role'         => [
            'Apprendre les bases en autonomie',
            'Expérimenter sur un mini-projet',
        ],
    ],
];

$mot_cle   = nettoyer($_GET['q'] ?? '');
$resultats = $mot_cle !== ''
    ? array_filter($projets, fn($p) =>
        stripos($p['titre'], $mot_cle) !== false ||
        stripos($p['description'], $mot_cle) !== false)
    : $projets;

$erreurs_req = [];
$succes_req  = false;
$demande     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $demande = [
        'nom'         => nettoyer($_POST['req-nom']         ?? ''),
        'email'       => nettoyer($_POST['req-email']       ?? ''),
        'type_projet' => nettoyer($_POST['req-type']        ?? ''),
        'description' => nettoyer($_POST['req-description'] ?? ''),
    ];
    if (!champ_requis($demande['nom']))                              $erreurs_req['nom']         = 'Le nom est obligatoire.';
    if (!filter_var($demande['email'], FILTER_VALIDATE_EMAIL))      $erreurs_req['email']       = "L'adresse e-mail est invalide.";
    if (!champ_requis($demande['type_projet']))                      $erreurs_req['type_projet'] = 'Veuillez choisir un type de projet.';
    if (!champ_requis($demande['description']))                      $erreurs_req['description'] = 'La description est obligatoire.';
    if (empty($erreurs_req)) $succes_req = true;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Projets — Mohamed Diop</title>
  <link rel="shortcut icon" href="Image/Favicon.ico" type="image/x-icon" />
  <link rel="stylesheet" href="css/Style.css" />
</head>

<body>

  <?php require 'composants/navigation.php'; ?>

  <main>
    <span class="section-label">Portfolio</span>
    <h1>Mes projets</h1>
    <p style="color: var(--muted); max-width: 620px; margin-bottom: 2.5rem;">Voici une sélection de projets réalisés
      dans le cadre de mes cours et de mon apprentissage personnel.</p>

    <form class="search-bar" role="search" action="Project.php" method="get">
      <input type="search" name="q" class="search-input"
        placeholder="Rechercher un projet (ex: HTML, CSS...)"
        value="<?= htmlspecialchars($mot_cle) ?>" />
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>

    <section class="projet">
      <?php if (empty($resultats)) : ?>
        <p style="color: var(--muted); margin-top: 2rem;">
          Aucun projet ne correspond à "<strong><?= htmlspecialchars($mot_cle) ?></strong>".
        </p>
      <?php endif; ?>

      <?php foreach ($resultats as $projet) : ?>
        <article class="projet1">
          <div class="projet-img-wrapper">
            <img src="<?= htmlspecialchars($projet['image']) ?>"
                 alt="<?= htmlspecialchars($projet['titre']) ?>"
                 class="projet-img" />
          </div>
          <div class="projet-body">
            <h3><?= htmlspecialchars($projet['titre']) ?></h3>
            <p><?= htmlspecialchars($projet['description']) ?></p>
            <div class="projet-tags">
              <?php foreach ($projet['technologies'] as $tech) : ?>
                <span class="tag"><?= htmlspecialchars($tech) ?></span>
              <?php endforeach; ?>
            </div>
            <p class="projet-section-label">Outils utilisés</p>
            <ul class="projet-list">
              <?php foreach ($projet['outils'] as $outil) : ?>
                <li><?= htmlspecialchars($outil) ?></li>
              <?php endforeach; ?>
            </ul>
            <p class="projet-section-label">Mon rôle</p>
            <ul class="projet-list">
              <?php foreach ($projet['role'] as $tache) : ?>
                <li><?= htmlspecialchars($tache) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </article>
      <?php endforeach; ?>
    </section>

    <div class="project-request">
      <span class="section-label">Travaillons ensemble</span>
      <h2>Décrire votre projet</h2>

      <?php if ($succes_req) : ?>
        <div class="form-success">
          <p>✅ Merci <strong><?= htmlspecialchars($demande['nom']) ?></strong>, votre demande a bien été reçue !</p>
          <ul>
            <li><strong>Email :</strong> <?= htmlspecialchars($demande['email']) ?></li>
            <li><strong>Type :</strong> <?= htmlspecialchars($demande['type_projet']) ?></li>
            <li><strong>Description :</strong> <?= htmlspecialchars($demande['description']) ?></li>
          </ul>
        </div>
      <?php else : ?>
        <?php if (!empty($erreurs_req)) : ?>
          <div class="form-errors-summary">
            <p>⚠️ Veuillez corriger les erreurs suivantes :</p>
            <ul><?php foreach ($erreurs_req as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
          </div>
        <?php endif; ?>

        <form class="contact-form" action="Project.php" method="post">
          <div class="form-row">
            <div class="form-group">
              <label for="req-nom">Nom *</label>
              <input type="text" id="req-nom" name="req-nom"
                value="<?= htmlspecialchars($demande['nom'] ?? '') ?>"
                class="<?= isset($erreurs_req['nom']) ? 'input-error' : '' ?>" required />
              <?php afficher_erreur($erreurs_req, 'nom'); ?>
            </div>
            <div class="form-group">
              <label for="req-email">Email *</label>
              <input type="email" id="req-email" name="req-email"
                value="<?= htmlspecialchars($demande['email'] ?? '') ?>"
                class="<?= isset($erreurs_req['email']) ? 'input-error' : '' ?>" required />
              <?php afficher_erreur($erreurs_req, 'email'); ?>
            </div>
          </div>
          <div class="form-group">
            <label for="req-type">Type de projet *</label>
            <select id="req-type" name="req-type"
              class="<?= isset($erreurs_req['type_projet']) ? 'input-error' : '' ?>" required>
              <option value="">Choisir</option>
              <?php foreach (['Site vitrine', 'Portfolio', 'Landing page'] as $opt) : ?>
                <option value="<?= $opt ?>" <?= ($demande['type_projet'] ?? '') === $opt ? 'selected' : '' ?>>
                  <?= $opt ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php afficher_erreur($erreurs_req, 'type_projet'); ?>
          </div>
          <div class="form-group">
            <label for="req-description">Description *</label>
            <textarea id="req-description" name="req-description"
              class="<?= isset($erreurs_req['description']) ? 'input-error' : '' ?>"
              required><?= htmlspecialchars($demande['description'] ?? '') ?></textarea>
            <?php afficher_erreur($erreurs_req, 'description'); ?>
          </div>
          <div class="checkbox-group">
            <input type="checkbox" id="req-conditions" name="req-conditions" required />
            <label for="req-conditions">J'accepte l'utilisation de mes données.</label>
          </div>
          <button type="submit" class="submit-btn">Envoyer</button>
        </form>
      <?php endif; ?>
    </div>
  </main>

  <?php require 'composants/pied-de-page.php'; ?>
</body>

</html>