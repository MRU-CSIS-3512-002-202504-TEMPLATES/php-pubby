<?php

require path_to('core/DatabaseHelper.php');

class DatabaseQueries
{
    private $db_helper;

    public function __construct()
    {
        $config = require 'config.php';
        $this->db_helper = new DatabaseHelper($config);
    }

    public function __destruct()
    {
        $this->disconnect();
    }

    public function disconnect()
    {
        $this->db_helper->close_connection();
    }

    public function movie_from_id($id)
    {
        $sql = <<<SQL
            SELECT tmdb_id AS id,title
            FROM movies 
            WHERE tmdb_id = :id
        SQL;

        return $this->db_helper->run(
            $sql,
            [
                ':id' => $id
            ]
        )->fetch();
    }

    public function theatres_in($prov)
    {
        $sql = <<<SQL
            SELECT theatre_name, id
            FROM theatres 
            WHERE province_abbr = :prov
            ORDER BY 1
        SQL;

        return $this->db_helper->run(
            $sql,
            [
                ':prov' => $prov
            ]
        )->fetchAll();
    }
}
