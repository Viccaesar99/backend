<?php
namespace App\Config;

class Model {
    /** @var PDO $db **/
    protected $db;

    public function __construct()
    {
        $this->db = DataBase::getConnection();
    }
}
?>