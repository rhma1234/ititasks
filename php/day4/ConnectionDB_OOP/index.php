<?php
class DB
{
    protected $db_name, $db_type, $db_user, $db_pass, $db_host, $connection;

    function __construct($db_name, $db_type, $db_user, $db_pass, $db_host)
    {
        $this->db_name = $db_name;
        $this->db_type = $db_type;
        $this->db_user = $db_user;
        $this->db_pass = $db_pass;
        $this->db_host = $db_host;

        try {
            $this->connection = new PDO(
                "$this->db_type:host=$this->db_host;dbname=$this->db_name",
                $this->db_user,
                $this->db_pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    function index($table)
    {
        try {
            $query = "SELECT * FROM " . $this->connection->quote($table);
            $stmt = $this->connection->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }

    function show($table, $id)
    {
        try {
            $query = "SELECT * FROM " . $this->connection->quote($table) . " WHERE id = ?";
            $stmt = $this->connection->prepare($query);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }

    function showByEmail($table, $email)
    {
        try {
            $query = "SELECT * FROM " . $this->connection->quote($table) . " WHERE email = ?";
            $stmt = $this->connection->prepare($query);
            $stmt->execute([$email]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }

    function delete($table, $id)
    {
        try {
            $query = "DELETE FROM " . $this->connection->quote($table) . " WHERE id = ?";
            $stmt = $this->connection->prepare($query);
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    function insert($table, $data)
    {
        try {
            $columns = implode(",", array_keys($data));
            $placeholders = implode(",", array_fill(0, count($data), "?"));
            $query = "INSERT INTO " . $this->connection->quote($table) . " ($columns) VALUES ($placeholders)";
            $stmt = $this->connection->prepare($query);
            $stmt->execute(array_values($data));
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    function update($table, $data, $id)
    {
        try {
            $fields = implode(" = ?, ", array_keys($data)) . " = ?";
            $query = "UPDATE " . $this->connection->quote($table) . " SET $fields WHERE id = ?";
            $stmt = $this->connection->prepare($query);
            $values = array_values($data);
            $values[] = $id;
            $stmt->execute($values);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}

$database = new DB("iti_sm_php_g2_2025", "mysql", "root", "", "localhost");
?>