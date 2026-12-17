<?php

namespace Models;

use Exception;
use PDO;


class Student extends Database
{

    private $id;
    private $first_name;
    private $last_name;
    private $tag_list;
    private $description;
    private $id_user;

    public function getID()
    {
        return $this->id;
    }
    public function setId($value)
    {
        if (empty($value))
            throw new Exception("id must be completed");
        $this->id = $value;
    }

    public function getFirstName()
    {
        return $this->first_name;
    }
    public function setFirstName($value)
    {
        if (empty($value))
            throw new Exception('first name is required');
        if (strlen($value) < 3)
            throw new Exception('first name must be at least 3 characters');
        $this->first_name = $value;
    }

    public function getLastName()
    {
        return $this->last_name;
    }
    public function setLastName($value)
    {
        if (empty($value))
            throw new Exception("last name must exist");
        if (strlen($value) < 3)
            throw new Exception("Error Processing Request");

        $this->last_name = $value;
    }


    public function getTagList()
    {
        return $this->tag_list;
    }
    public function setTagList($value)
    {
        $queryExecute = $this->db->prepare("SELECT `name` FROM `tag` 
            INNER JOIN `student_tag` ON 
            `tag`.`id` = `student_tag`.`id_tag` 
            WHERE `student_tag`.`id_student` = :id;");

        $queryExecute->bindValue(':id', $value, PDO::PARAM_INT);
        $queryExecute->execute();

        $this->tag_list = $queryExecute->fetchAll(PDO::FETCH_COLUMN);
    }
    public function getDescription()
    {
        return $this->description;
    }
    public function setDescription($value)
    {
        if (empty($value))
            throw new Exception("description must exist");
        if (strlen($value) < 3)
            throw new Exception("Error Processing Request");

        $this->description = $value;
    }

    public function getIdUser()
    {
        return $this->id_user;
    }
    public function setIdUser($value)
    {
        if (empty($value))
            throw new Exception("id user must exist");
        $this->id_user = $value;
    }

    public function getAllStudent()
    {
        $queryExecute = $this->db->prepare("SELECT * FROM `student` WHERE 1");
        $queryExecute->execute();

        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateTags($tagIds)
    {
        $queryExecute = $this->db->prepare("DELETE FROM `student_tag` WHERE `id_student` = :id_student");
        $queryExecute->bindValue(':id_student', $this->id, PDO::PARAM_INT);
        $queryExecute->execute();

        if (!empty($tagIds)) {
            $insertTag = $this->db->prepare("INSERT INTO `student_tag` (`id_student`, `id_tag`) VALUES (:id_student, :id_tag)");
            foreach ($tagIds as $idTag) {
                $insertTag->bindValue(':id_student', $this->id, PDO::PARAM_INT);
                $insertTag->bindValue(':id_tag', (int) $idTag, PDO::PARAM_INT);
                $insertTag->execute();
            }
        }

        return true;
    }

    public function deleteStudent(){
        $queryExecute = $this->db->prepare("DELETE FROM `student` WHERE id = :id");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

        return $queryExecute->execute();
    }


}