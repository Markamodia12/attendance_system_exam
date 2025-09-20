<?php
require_once 'Model.php';

class User extends Model {
    public function create($name, $email, $password, $role, $course_id = null, $year_level = null) {
        // Check if email already exists
        $checkStmt = $this->db->prepare('SELECT id FROM users WHERE email = ?');
        $checkStmt->execute([$email]);

        if ($checkStmt->fetch()) {
            return false; // Email already exists
        }

        // If not exists, proceed with insert
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password, role, course_id, year_level) VALUES (?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$name, $email, $hash, $role, $course_id, $year_level]);
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare('SELECT u.*, c.program_name, c.program_code FROM users u LEFT JOIN courses c ON u.course_id = c.id WHERE u.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function allStudents() {
        $stmt = $this->db->query("SELECT u.*, c.program_name FROM users u LEFT JOIN courses c ON u.course_id = c.id WHERE u.role = 'student'");
        return $stmt->fetchAll();
    }

    public function allAdmins() {
        $stmt = $this->db->query("SELECT * FROM users WHERE role = 'admin'");
        return $stmt->fetchAll();
    }
}
