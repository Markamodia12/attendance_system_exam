<?php
require_once 'Model.php';

class ExcuseLetter extends Model {
    public function submit($student_id, $course_id, $date, $reason){
        $stmt = $this->db->prepare('INSERT INTO excuse_letters (student_id, course_id, date, reason, status, created_at) VALUES (?,?,?,?,"pending", NOW())');
        return $stmt->execute([$student_id, $course_id, $date, $reason]);
    }

    public function forStudent($student_id){
        $stmt = $this->db->prepare('SELECT el.*, c.program_name FROM excuse_letters el JOIN courses c ON el.course_id = c.id WHERE el.student_id = ? ORDER BY el.created_at DESC');
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }

    public function byCourse($course_id){
        $stmt = $this->db->prepare('SELECT el.*, u.name, u.year_level, c.program_name FROM excuse_letters el JOIN users u ON el.student_id = u.id JOIN courses c ON el.course_id = c.id WHERE el.course_id = ? ORDER BY el.created_at DESC');
        $stmt->execute([$course_id]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status){
        $stmt = $this->db->prepare('UPDATE excuse_letters SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    public function find($id){
        $stmt = $this->db->prepare('SELECT * FROM excuse_letters WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}


