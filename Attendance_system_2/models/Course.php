<?php
require_once 'Model.php';

class Course extends Model {
    public function create($name,$code){
        $stmt = $this->db->prepare('INSERT INTO courses (program_name, program_code) VALUES (?,?)');
        return $stmt->execute([$name,$code]);
    }

    public function update($id,$name,$code){
        $stmt = $this->db->prepare('UPDATE courses SET program_name = ?, program_code = ? WHERE id = ?');
        return $stmt->execute([$name,$code,$id]);
    }

    public function delete($id){
        $stmt = $this->db->prepare('DELETE FROM courses WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function all(){
        $stmt = $this->db->query('SELECT * FROM courses');
        return $stmt->fetchAll();
    }

    public function find($id){
        $stmt = $this->db->prepare('SELECT * FROM courses WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
