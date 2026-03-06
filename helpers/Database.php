<?php
/**
 * Database Helper - PDO wrapper with prepared statements
 */
class Database
{
    private static $instance = null;
    private $pdo;

    private function __construct($config)
    {
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";
        $this->pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function init($config)
    {
        if (self::$instance === null) {
            self::$instance = new self($config);
        }
        return self::$instance;
    }

    public static function getInstance()
    {
        return self::$instance;
    }

    public static function getConnection()
    {
        return self::$instance->pdo;
    }

    public static function query($sql, $params = [])
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetch($sql, $params = [])
    {
        return self::query($sql, $params)->fetch();
    }

    public static function fetchAll($sql, $params = [])
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function insert($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        self::query($sql, array_values($data));
        return self::getConnection()->lastInsertId();
    }

    public static function update($table, $data, $where, $whereParams = [])
    {
        $set = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $sql = "UPDATE {$table} SET {$set} WHERE {$where}";
        return self::query($sql, array_merge(array_values($data), $whereParams));
    }

    public static function delete($table, $where, $params = [])
    {
        return self::query("DELETE FROM {$table} WHERE {$where}", $params);
    }

    public static function beginTransaction()
    {
        self::getConnection()->beginTransaction();
    }

    public static function commit()
    {
        self::getConnection()->commit();
    }

    public static function rollback()
    {
        self::getConnection()->rollBack();
    }

    public static function lastInsertId()
    {
        return self::getConnection()->lastInsertId();
    }
}
