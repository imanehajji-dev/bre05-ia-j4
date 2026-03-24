<?php
require_once __DIR__ . '/../app/controllers/ProjectController.php';
require_once __DIR__ . '/../app/controllers/PageController.php';

class Router
{
    public function handleRequest()
    {
        $route = $_GET['route'] ?? 'home';

        switch($route) {
            case 'home':
                (new PageController())->home();
                break;
            case 'contact':
                (new PageController())->contact();
                break;
            case 'send_contact':
                (new PageController())->sendContact();
                break;
            case 'list_projects':
                (new ProjectController())->list();
                break;
            case 'show_project':
                (new ProjectController())->show($_GET['id'] ?? null);
                break;
            case 'create_project':
                (new ProjectController())->create();
                break;
            case 'store_project':
                (new ProjectController())->store();
                break;
            case 'edit_project':
                (new ProjectController())->edit($_GET['id'] ?? null);
                break;
            case 'update_project':
                (new ProjectController())->update($_GET['id'] ?? null);
                break;
            case 'delete_project':
                (new ProjectController())->delete($_GET['id'] ?? null);
                break;
            default:
                echo "Page introuvable";
        }
    }
}