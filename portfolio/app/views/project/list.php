<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <h1>Mes projets</h1>

    <div style="margin-bottom:20px;">
        <a href="index.php?route=create_project">Ajouter un projet</a>
    </div>

    <?php foreach ($projects as $project): ?>
        <div class="project-card">
            <?php if(!empty($project['video'])): ?>
                <video class="project-video" autoplay muted loop>
                    <source src="videos/<?= htmlspecialchars($project['video']) ?>" type="video/webm">
                </video>
            <?php endif; ?>
            <h2><?= htmlspecialchars($project['title']) ?></h2>
            <p><?= htmlspecialchars($project['description']) ?></p>
            <?php if(!empty($project['github'])): ?>
                <a href="<?= htmlspecialchars($project['github']) ?>" target="_blank">Voir GitHub</a>
            <?php endif; ?>
            <div style="margin-top:10px;">
                <a href="index.php?route=edit_project&id=<?= $project['id'] ?>">Éditer</a>
                <a href="index.php?route=show_project&id=<?= $project['id'] ?>">Voir</a>
                <a href="index.php?route=delete_project&id=<?= $project['id'] ?>" onclick="return confirm('Supprimer ce projet ?')">Supprimer</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>