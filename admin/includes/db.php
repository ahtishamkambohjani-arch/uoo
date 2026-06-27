<?php
require_once dirname(__DIR__) . '/config.php';

class Database {
    private static $instance = null;
    private $conn;
    private function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->conn->connect_error) die('DB Error: ' . $this->conn->connect_error);
        $this->conn->set_charset(DB_CHARSET);
    }
    public static function getInstance() {
        if (!self::$instance) self::$instance = new self();
        return self::$instance;
    }
    public function fetchAll($sql, $p = []) {
        $s = $this->prep($sql, $p); if (!$s) return [];
        $s->execute(); return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function fetchOne($sql, $p = []) {
        $s = $this->prep($sql, $p); if (!$s) return null;
        $s->execute(); $r = $s->get_result(); return $r ? $r->fetch_assoc() : null;
    }
    public function execute($sql, $p = []) {
        $s = $this->prep($sql, $p); if (!$s) return false; return $s->execute();
    }
    public function insert($table, $data) {
        $cols = implode(',', array_map(fn($k) => "`$k`", array_keys($data)));
        $ph   = implode(',', array_fill(0, count($data), '?'));
        $s    = $this->prep("INSERT INTO `$table` ($cols) VALUES ($ph)", array_values($data));
        if (!$s) return false; $s->execute(); return $this->conn->insert_id;
    }
    public function update($table, $data, $where, $wp = []) {
        $sets = implode(',', array_map(fn($k) => "`$k`=?", array_keys($data)));
        $s    = $this->prep("UPDATE `$table` SET $sets WHERE $where", array_merge(array_values($data), $wp));
        if (!$s) return false; return $s->execute();
    }
    public function delete($table, $where, $p = []) {
        $s = $this->prep("DELETE FROM `$table` WHERE $where", $p);
        if (!$s) return false; return $s->execute();
    }
    public function lastId() { return $this->conn->insert_id; }
    private function prep($sql, $p = []) {
        $s = $this->conn->prepare($sql);
        if (!$s) return false;
        if (!empty($p)) { $t = str_repeat('s', count($p)); $s->bind_param($t, ...$p); }
        return $s;
    }
}
function db() { return Database::getInstance(); }
