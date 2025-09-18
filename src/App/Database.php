<?php

declare(strict_types=1);

namespace App;

use PDO;

class Database
{

    private ?PDO $pdo = null;

    public function __construct(private string $host,
                                private string $name,
                                private string $user,
                                private string $pass,
                                private string $port)
    {
    }
    public function getConnection(): PDO
    {
        if($this->pdo === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->name};charset=utf8;port={$this->port}";
            
            $this->pdo = new PDO($dsn, $this->user, $this->pass,[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        }

        return $this->pdo;
    }
}