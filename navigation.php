<?php
// Récupérer le nom du fichier actuellement chargé
$page_courante = basename($_SERVER['PHP_SELF']);
?>
<header>
  <nav class="navigation">
    <a href="index.php" class="nav-logo">MD.</a>
    <ul class="nav-links">
      <li>
        <a href="index.php"
          <?php if ($page_courante === 'index.php') echo 'class="actif"'; ?>>
          Accueil
        </a>
      </li>
      <li>
        <a href="About.php"
          <?php if ($page_courante === 'About.php') echo 'class="actif"'; ?>>
          À propos
        </a>
      </li>
      <li>
        <a href="Project.php"
          <?php if ($page_courante === 'Project.php') echo 'class="actif"'; ?>>
          Projets
        </a>
      </li>
      <li>
        <a href="Blog.php"
          <?php if ($page_courante === 'Blog.php') echo 'class="actif"'; ?>>
          Blog
        </a>
      </li>
      <li>
        <a href="Contact.php"
          <?php if ($page_courante === 'Contact.php') echo 'class="actif"'; ?>>
          Contact
        </a>
      </li>
    </ul>
  </nav>
</header>
