<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <h1>Créer un projet</h1>

    <form method="POST" action="index.php?route=store_project">
        <input type="text" name="title" placeholder="Titre" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="text" name="github" placeholder="Lien GitHub">
        <input type="text" name="video" placeholder="Nom fichier vidéo (ex: archi-design.webm)">
        <button type="submit">Créer</button>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>