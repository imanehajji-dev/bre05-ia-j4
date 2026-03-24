<?php

class Database
{
    private PDO $db;

    public function __construct()
    {
        $host = "db.3wa.io";
        $port = "3306";
        $dbname = "imanehajji_portfolio";
        $user = "imanehajji";
        $password = "7cd2720849fe8bc55a5feb72a64cfc0c";

        $connexionString = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";

        $this->db = new PDO($connexionString, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }

    public function getDb(): PDO
    {
        return $this->db;
    }
}