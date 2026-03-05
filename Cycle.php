<?php
class Cycle{
private $db;

public function __construct($conn){
    $this->db = $conn;
}

//CREATE
public function create($nom){
    $sql ="INSERT INTO cycle (nom) VALUES (:nom)";
    $req = $this->db-> prepare($sql);
    return $req->execute([":$nom" => $nom]);

}
//READ
public function read(){
    $sql="SELECT * FROM cycle";
    $req = $this->db->query($sql);
    return $req->fetchAll(PDO::FETCH_ASSOC);
}
//READ ONE
public function readOne($id){
    $sql = "SELECT * FROM cycle WHERE id = :id";
    $req = $this->db->prepare($sql);
    $req->execute([":id" => $id]);
    return $req->fetch(PDO::FETCH_ASSOC);
}
//UPDATE
public function update($id, $nom){
    $sql = "UPDATE cycle SET nom = :nom WHERE id = :id";
    $req = $this->db->prepare($sql);
    return $req->execute([
             ":nom" => $nom,
             ":id" =>$id
    ]);
}

//DELETE
public function delete($id){
    $sql = "DELETE FROM cycle WHERE id = :id";
    $req = $this->db->prepare($sql);
    return $req->execute([
        ":id" => $id
       ]); 
    }
}
?>