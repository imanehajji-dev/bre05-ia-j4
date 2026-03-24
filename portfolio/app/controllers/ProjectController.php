<?php
require_once __DIR__ . '/../managers/ProjectManager.php';

class ProjectController
{
    private $manager;

    public function __construct()
    {
        $this->manager = new ProjectManager();
    }

    public function list()
    {
        $projects = $this->manager->findAll();
        require __DIR__ . '/../views/project/list.php';
    }

    public function show($id)
    {
        if (!$id) { echo "Projet introuvable"; return; }
        $project = $this->manager->find($id);
        require __DIR__ . '/../views/project/show.php';
    }

    public function create()
    {
        require __DIR__ . '/../views/project/create.php';
    }

    public function store()
    {
        $this->manager->create($_POST);
        header('Location: index.php?route=list_projects');
        exit;
    }

    public function edit($id)
    {
        if (!$id) { echo "Projet introuvable"; return; }
        $project = $this->manager->find($id);
        require __DIR__ . '/../views/project/edit.php';
    }

    public function update($id)
    {
        $this->manager->update($id, $_POST);
        header('Location: index.php?route=list_projects');
        exit;
    }

    public function delete($id)
    {
        $this->manager->delete($id);
        header('Location: index.php?route=list_projects');
        exit;
    }
}