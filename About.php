<?php require 'fonctions.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>À propos — Mohamed Diop</title>
  <link rel="shortcut icon" href="Image/Favicon.ico" type="image/x-icon" />
  <link rel="stylesheet" href="css/Style.css" />
</head>

<body>

  <?php require 'composants/navigation.php'; ?>

  <main>
    <span class="section-label">Profil</span>
    <h1 style="margin-bottom: 1rem;">À propos de moi</h1>
    <p style="color: var(--muted); max-width: 650px; font-size: 1.05rem; margin-bottom: 1rem;">Passionné par le
      développement web et les nouvelles technologies...</p>

    <div class="section-title">
      <h2>Parcours académique</h2>
    </div>
    <div class="timeline">
      <div class="timeline-item">
        <div class="timeline-year">2023 — 2024</div>
        <div class="timeline-place">Lycée — Complexe Éducatif Symbiose</div>
        <div class="timeline-degree">Baccalauréat série S2</div>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2021 — 2022</div>
        <div class="timeline-place">Collège — Sainte Bernadette</div>
        <div class="timeline-degree">Brevet (BFEM)</div>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2012 — 2013</div>
        <div class="timeline-place">École primaire — Sainte Bernadette</div>
        <div class="timeline-degree">Certificat de Fin d'Études (CFEE)</div>
      </div>
    </div>

    <div class="section-title">
      <h2>Compétences techniques</h2>
    </div>
    <div class="skills-group">
      <p class="skills-group-title">Langages de programmation</p>
      <div class="skills-badges">
        <span class="skill-badge"><span class="dot"></span>HTML<span class="skill-level">Intermédiaire / Avancé</span></span>
        <span class="skill-badge"><span class="dot"></span>CSS<span class="skill-level">Intermédiaire</span></span>
        <span class="skill-badge"><span class="dot"></span>JavaScript<span class="skill-level">Débutant</span></span>
      </div>
    </div>

    <div class="section-title">
      <h2>Compétences transversales</h2>
    </div>
    <section class="softs-skills">
      <article class="softs-skill">
        <img src="Image/Anglais.jpg" alt="Anglais" class="softs-skill-image" />
        <div class="softs-skill-body">
          <h3>Anglais</h3>
          <p>Compétence acquise grâce à Duolingo et contenus en anglais.</p>
        </div>
      </article>
      <article class="softs-skill">
        <img src="Image/Aikido in black and white with the founder.png" alt="Aïkido" class="softs-skill-image" />
        <div class="softs-skill-body">
          <h3>Aïkido</h3>
          <p>Art martial pratiqué à l'UCAD, axé sur la maîtrise de soi.</p>
        </div>
      </article>
      <article class="softs-skill">
        <img src="Image/manga drawing without color.png" alt="Dessin manga" class="softs-skill-image" />
        <div class="softs-skill-body">
          <h3>Dessin manga</h3>
          <p>Patience et précision développées par cette passion artistique.</p>
        </div>
      </article>
      <article class="softs-skill">
        <img src="Image/résillience.jpg" alt="Résilience" class="softs-skill-image" />
        <div class="softs-skill-body">
          <h3>Résilience</h3>
          <p>Motivation face aux échecs grâce au sport et à une mentalité de progrès.</p>
        </div>
      </article>
      <article class="softs-skill">
        <img src="Image/gestion du temp.jpg" alt="Gestion du temps" class="softs-skill-image" />
        <div class="softs-skill-body">
          <h3>Gestion du temps</h3>
          <p>Priorisation et discipline personnelle.</p>
        </div>
      </article>
    </section>

    <div class="section-title">
      <h2>Centres d'intérêt</h2>
    </div>
    <div class="interests-grid">
      <div class="interest-card">
        <h3>Développement web</h3>
        <p>Transformer des idées en expériences interactives.</p>
      </div>
      <div class="interest-card">
        <h3>Programmation créative</h3>
        <p>Allier art et technologie pour des interfaces attrayantes.</p>
      </div>
      <div class="interest-card">
        <h3>Pourquoi ces intérêts ?</h3>
        <p>Curiosité, résolution de problèmes et logique informatique.</p>
      </div>
    </div>
  </main>

  <?php require 'composants/pied-de-page.php'; ?>
</body>

</html>
