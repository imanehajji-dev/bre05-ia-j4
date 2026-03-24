<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <h1><?= htmlspecialchars($project['title']) ?></h1>
    <p><?= htmlspecialchars($project['description']) ?></p>

    <?php if(!empty($project['github'])): ?>
        <a href="<?= htmlspecialchars($project['github']) ?>" target="_blank">Voir GitHub</a>
    <?php endif; ?>

    <?php if(!empty($project['video'])): ?>
    <video class="project-video" controls>
        <source src="public/videos/<?= htmlspecialchars($project['video']) ?>" type="video/webm">
    </video>
<?php endif; ?>

    <br><br>
    <a href="index.php?route=list_projects">Retour</a>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>