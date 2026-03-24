<?php require_once __DIR__ . '/../layout/header.php'; ?>

<section style="max-width:600px; margin:50px auto;">
    <h2>Contactez-moi</h2>
    <form method="POST" action="index.php?route=send_contact">
        <input type="text" name="name" placeholder="Votre nom" required>
        <input type="email" name="email" placeholder="Votre email" required>
        <textarea name="message" rows="6" placeholder="Votre message" required></textarea>
        <button type="submit">Envoyer</button>
    </form>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>