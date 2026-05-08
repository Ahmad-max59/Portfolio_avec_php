<?php
require 'fonctions.php';

// Initialisation des variables
$erreurs  = [];
$succes   = false;
$nom      = '';
$prenom   = '';
$email    = '';
$objet    = '';
$message  = '';

// Traitement du formulaire au moment de la soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $nom     = nettoyer($_POST['nom']     ?? '');
    $prenom  = nettoyer($_POST['prenom']  ?? '');
    $email   = nettoyer($_POST['email']   ?? '');
    $objet   = nettoyer($_POST['objet']   ?? '');
    $message = nettoyer($_POST['message'] ?? '');

    // Validation champ par champ
    if (!champ_requis($nom)) {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "L'adresse e-mail est invalide.";
    }
    if (!champ_requis($objet)) {
        $erreurs['objet'] = "L'objet est obligatoire.";
    }
    if (!champ_requis($message)) {
        $erreurs['message'] = 'Le message ne peut pas être vide.';
    }

    // Succès si aucune erreur
    if (empty($erreurs)) {
        $succes = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact — Mohamed Diop</title>
  <link rel="shortcut icon" href="Image/Favicon.ico" type="image/x-icon" />
  <link rel="stylesheet" href="css/Style.css" />
</head>

<body>

  <?php require 'composants/navigation.php'; ?>

  <main>
    <span class="section-label">Contactez-moi</span>
    <h1>Restons en contact</h1>
    <div class="contact-layout">
      <div class="contact-form-wrapper">
        <h2>Envoyer un message</h2>

        <?php if ($succes) : ?>
          <!-- Message de confirmation affiché après soumission réussie -->
          <div class="form-success">
            <p>✅ Merci <strong><?= htmlspecialchars($nom) ?></strong>, votre message a bien été envoyé !</p>
            <p>Je vous répondrai dès que possible à l'adresse <strong><?= htmlspecialchars($email) ?></strong>.</p>
          </div>
        <?php else : ?>
          <!-- Affichage des erreurs globales s'il y en a -->
          <?php if (!empty($erreurs)) : ?>
            <div class="form-errors-summary">
              <p>⚠️ Veuillez corriger les erreurs suivantes :</p>
              <ul>
                <?php foreach ($erreurs as $erreur) : ?>
                  <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form class="contact-form" action="Contact.php" method="post">
            <div class="form-row">
              <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom"
                  value="<?= htmlspecialchars($nom) ?>"
                  class="<?= isset($erreurs['nom']) ? 'input-error' : '' ?>"
                  required />
                <?php afficher_erreur($erreurs, 'nom'); ?>
              </div>
              <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom"
                  value="<?= htmlspecialchars($prenom) ?>" />
              </div>
            </div>
            <div class="form-group">
              <label for="email">Email *</label>
              <input type="email" id="email" name="email"
                value="<?= htmlspecialchars($email) ?>"
                class="<?= isset($erreurs['email']) ? 'input-error' : '' ?>"
                required />
              <?php afficher_erreur($erreurs, 'email'); ?>
            </div>
            <div class="form-group">
              <label for="objet">Objet *</label>
              <input type="text" id="objet" name="objet"
                value="<?= htmlspecialchars($objet) ?>"
                class="<?= isset($erreurs['objet']) ? 'input-error' : '' ?>"
                required />
              <?php afficher_erreur($erreurs, 'objet'); ?>
            </div>
            <div class="form-group">
              <label for="message">Message *</label>
              <textarea id="message" name="message"
                class="<?= isset($erreurs['message']) ? 'input-error' : '' ?>"
                required><?= htmlspecialchars($message) ?></textarea>
              <?php afficher_erreur($erreurs, 'message'); ?>
            </div>
            <div class="checkbox-group">
              <input type="checkbox" id="conditions" name="conditions" required />
              <label for="conditions">J'accepte le traitement de mes données.</label>
            </div>
            <button type="submit" class="submit-btn">Envoyer</button>
          </form>
        <?php endif; ?>
      </div>

      <div class="contact-info">
        <h2>Coordonnées</h2>
        <div class="contact-links">
          <a href="mailto:ahmaddiop59@gmail.com" class="contact-link-item">✉ ahmaddiop59@gmail.com</a>
          <a href="tel:+221778450716" class="contact-link-item">☎ +221 77 845 07 16</a>
        </div>
        <p class="social-title">Profils professionnels</p>
        <div class="social-links">
          <a href="https://www.linkedin.com/in/ahmad-diop-b24426347/" class="social-link" target="_blank">
            <img src="../Image/linkedin-logo-png-file-116602552329ugq7wgfb8.png" alt="LinkedIn" /> LinkedIn
          </a>
          <a href="https://github.com/Ahmad-max59" class="social-link" target="_blank">
            <img src="../Image/GitHub_(5).png" alt="GitHub" /> GitHub
          </a>
        </div>
        <div style="margin-top: 2rem; padding: 1.5rem; background: var(--surface); border-radius: var(--radius);">
          <h3 style="color: var(--accent);">Disponibilité</h3>
          <p>Étudiant à temps plein, disponible pour des projets ponctuels.</p>
        </div>
      </div>
    </div>
  </main>

  <?php require 'composants/pied-de-page.php'; ?>
</body>

</html>
