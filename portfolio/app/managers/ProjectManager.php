<?php
require_once __DIR__ . '/../../config/Database.php';

class ProjectManager
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getDb();
    }

    public function findAll()
    {
        $stmt = $this->db->query("SELECT * FROM projects ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("INSERT INTO projects (title, description, github, video) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['title'] ?? '',
            $data['description'] ?? '',
            $data['github'] ?? '',
            $data['video'] ?? ''
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("UPDATE projects SET title = ?, description = ?, github = ?, video = ? WHERE id = ?");
        $stmt->execute([
            $data['title'] ?? '',
            $data['description'] ?? '',
            $data['github'] ?? '',
            $data['video'] ?? '',
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$id]);
    }
}