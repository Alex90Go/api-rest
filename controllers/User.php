<?php
/**
 * User resource handlers.
 */
class User_Resource {
    public static function index() {
        $rows = Database::fetch('SELECT id, name, email FROM users');
        return array('users' => $rows);
    }

    public static function show($params) {
        $u = Database::fetchOne(
            'SELECT id, name, email FROM users WHERE id = ?',
            array($params['id']));
        if (!$u) return array('error' => 'not found');
        return $u;
    }

    public static function create($params) {
        Database::run(
            'INSERT INTO users (name, email) VALUES (?, ?)',
            array($params['name'], $params['email']));
        return array('id' => Database::pdo()->lastInsertId());
    }
}
