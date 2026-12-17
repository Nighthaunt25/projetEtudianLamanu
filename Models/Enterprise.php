<?php

namespace Models;

use Exception;
use PDO;


class Enterprise extends Database
{

    private $id;
    private $enterprise_name;
    private $first_name;
    private $last_name;
    private $phone;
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

    public function getEnterpriseName()
    {
        return $this->enterprise_name;
    }
    public function setEnterpriseName($value)
    {
        if (empty($value))
            throw new Exception('enterprise name is required');
        if (strlen($value) < 3)
            throw new Exception('enterprise name must be at least 3 characters');
        $this->enterprise_name = $value;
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

    public function getPhone()
    {
        return $this->phone;
    }
    public function setPhone($value)
    {
        $value = str_replace(' ', '', $value);

        if (empty($value))
            throw new Exception('phone number name is required');
        if (strlen($value) < 9 || strlen($value) > 11)
            throw new Exception('phone number must be 10 character like 0755223377');
        $this->phone = $value;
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

    public function getEnterprise()
    {
        $queryExecute = $this->db->prepare("SELECT * FROM `enterprise` WHERE 1");
        $queryExecute->execute();

        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteEnterprise()
    {
        $queryExecute = $this->db->prepare("DELETE FROM `enterprise` WHERE id = :id");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

        return $queryExecute->execute();
    }


}