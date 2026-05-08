<?php require 'fonctions.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mohamed Diop — Portfolio</title>
  <meta name="description"
    content="Portfolio de Mohamed Diop, étudiant en génie logiciel à Dakar. HTML, CSS, JavaScript." />
  <link rel="shortcut icon" href="Image/Favicon.ico" type="image/x-icon" />
  <link rel="stylesheet" href="css/Style.css" />
</head>

<body>

  <?php require 'composants/navigation.php'; ?>

  <section class="hero">
    <div class="hero-content">
      <span class="hero-tag">Disponible pour des projets</span>
      <h1 class="hero-title">Bonjour, je suis<br /><span class="accent">Mohamed Diop</span></h1>
      <p class="hero-subtitle">Étudiant en génie logiciel, passionné par le développement web et la création
        d'interfaces interactives. Je construis des expériences numériques soignées en HTML &amp; CSS.</p>
      <div class="hero-actions">
        <a href="Project.php" class="btn btn-primary">Voir mes projets</a>
        <a href="Contact.php" class="btn btn-outline">Me contacter</a>
      </div>
    </div>
    <div class="hero-visual">
      <img src="Image/Moi.jpg" alt="Photo de Mohamed Diop" class="hero-photo" />
    </div>
  </section>

  <main>
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">3+</div>
        <div class="stat-label">Projets réalisés</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">2</div>
        <div class="stat-label">Technologies maîtrisées</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">1</div>
        <div class="stat-label">An d'apprentissage</div>
      </div>
    </div>

    <div class="section-title"><span class="section-label">Qui suis-je ?</span></div>
    <p style="color: var(--muted); max-width: 700px; font-size: 1.05rem; line-height: 1.8;">
      Actuellement étudiant, je développe mes compétences en <strong style="color: var(--text);">HTML/CSS</strong>
      à travers des projets pratiques et concrets. Mon approche est méthodique et orientée vers les détails.
    </p>

    <div class="section-title"><span class="section-label">Compétences techniques</span></div>
    <div class="skills-group">
      <p class="skills-group-title">Langages</p>
      <div class="skills-badges">
        <span class="skill-badge"><span class="dot"></span>HTML<span class="skill-level">Intermédiaire / Avancé</span></span>
        <span class="skill-badge"><span class="dot"></span>CSS<span class="skill-level">Intermédiaire</span></span>
        <span class="skill-badge"><span class="dot"></span>JavaScript<span class="skill-level">Débutant</span></span>
      </div>
    </div>
    <div class="skills-group">
      <p class="skills-group-title">Outils</p>
      <div class="skills-badges">
        <span class="skill-badge"><span class="dot"></span>VS Code</span>
        <span class="skill-badge"><span class="dot"></span>GitHub</span>
        <span class="skill-badge"><span class="dot"></span>Cisco Packet Tracer</span>
      </div>
    </div>

    <div style="margin-top: 3rem; padding: 2.5rem; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
      <div>
        <h3 style="margin-bottom: 0.4rem;">Envie d'en savoir plus ?</h3>
        <p style="color: var(--muted); font-size: 0.95rem;">Découvrez mon parcours complet et mes centres d'intérêt.</p>
      </div>
      <a href="About.php" class="btn btn-primary">Voir mon profil complet</a>
    </div>
  </main>

  <?php require 'composants/pied-de-page.php'; ?>
</body>

</html>
