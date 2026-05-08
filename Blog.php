<?php require 'fonctions.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog — Mohamed Diop</title>
  <link rel="shortcut icon" href="Image/Favicon.ico" type="image/x-icon" />
  <link rel="stylesheet" href="css/Style.css" />

<body>

  <?php require 'composants/navigation.php'; ?>

  <main>
    <div class="video-page" style="text-align: left;">
      <span class="section-label">Partage d'expérience</span>
      <h1>Blog &amp; réflexions</h1>
      <p class="lead" style="color: var(--muted); max-width: 600px;">Mes articles sur le développement web et mes
        astuces pour progresser.</p>
      <div class="blog-grid">
        <article class="blog-card">
          <img src="Image/Class2.jpg" alt="TechEdu" class="blog-img" />
          <div class="blog-content">
            <div class="blog-date">15 mars 2025</div>
            <h3 class="blog-title">Pourquoi j'ai choisi HTML/CSS comme point de départ</h3>
            <p class="blog-excerpt">Découvrir le web par les bases : structure et style avant tout.</p>
            <a href="#" class="btn btn-outline" style="padding: 0.4rem 1rem;">Lire →</a>
          </div>
        </article>
        <article class="blog-card">
          <img src="Image/top-view-wi-fi-router-with-laptop-vacuum-cleaner.jpg" alt="Réseaux" class="blog-img" />
          <div class="blog-content">
            <div class="blog-date">2 avril 2025</div>
            <h3 class="blog-title">Les bases des réseaux : IP et routage</h3>
            <p class="blog-excerpt">Comment j'ai configuré mon premier réseau virtuel avec Cisco.</p>
            <a href="#" class="btn btn-outline">Lire →</a>
          </div>
        </article>
        <article class="blog-card">
          <img src="Image/JavaScript.png.jpg" alt="JavaScript" class="blog-img" />
          <div class="blog-content">
            <div class="blog-date">10 avril 2025</div>
            <h3 class="blog-title">JavaScript : premières victoires et erreurs</h3>
            <p class="blog-excerpt">Apprendre en autodidacte, surmonter les difficultés.</p>
            <a href="#" class="btn btn-outline">Lire →</a>
          </div>
        </article>
      </div>
      <div style="margin-top: 3rem; display: flex; gap: 1rem; justify-content: center;">
        <a href="Contact.php" class="btn btn-primary">Me contacter</a>
        <a href="Project.php" class="btn btn-outline">Voir mes projets</a>
      </div>
    </div>
  </main>

  <?php require 'composants/pied-de-page.php'; ?>
</body>

</html>
