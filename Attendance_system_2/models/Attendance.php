<?php
require_once 'Model.php';

class Attendance extends Model {
    public function add($student_id,$course_id,$date,$time,$status){
        $stmt = $this->db->prepare('INSERT INTO attendance (student_id,course_id,date,time,status) VALUES (?,?,?,?,?)');
        return $stmt->execute([$student_id,$course_id,$date,$time,$status]);
    }

    public function historyForStudent($student_id){
        $stmt = $this->db->prepare('SELECT a.*, c.program_name FROM attendance a JOIN courses c ON a.course_id = c.id WHERE a.student_id = ? ORDER BY a.date DESC, a.time DESC');
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }

    public function attendanceByCourseYear($course_id,$year_level){
        $stmt = $this->db->prepare('SELECT a.*, u.name, u.year_level FROM attendance a JOIN users u ON a.student_id = u.id WHERE a.course_id = ? AND u.year_level = ? ORDER BY a.date DESC, a.time DESC');
        $stmt->execute([$course_id,$year_level]);
        return $stmt->fetchAll();
    }

    public function all(){
        $stmt = $this->db->query('SELECT a.*, u.name, c.program_name FROM attendance a JOIN users u ON a.student_id = u.id JOIN courses c ON a.course_id = c.id ORDER BY a.date DESC, a.time DESC');
        return $stmt->fetchAll();
    }

    public function allAttendance() {
        $sql = "SELECT a.*, u.name, u.year_level, c.program_name
                FROM attendance a
                JOIN users u ON a.student_id = u.id
                JOIN courses c ON a.course_id = c.id
                ORDER BY a.date DESC, a.time DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }    
}
