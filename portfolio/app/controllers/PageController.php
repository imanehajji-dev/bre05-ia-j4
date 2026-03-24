<?php
class PageController
{
    public function home()
    {
        require __DIR__ . '/../views/pages/home.php';
    }

    public function contact()
    {
        require __DIR__ . '/../views/pages/contact.php';
    }

    public function sendContact()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $message = $_POST['message'] ?? '';

        echo "<p>Merci $name, votre message a été envoyé !</p>";
        echo "<a href='index.php?route=home'>Retour à l'accueil</a>";
    }
}