<?php

namespace Models;

use Exception;
use PDO;

class User extends Database
{
	private $id;
	private $email;
	private $password;
	private $role;



	public function getId()
	{
		return $this->id;
	}
	public function setId($value)
	{
		if (empty($value))
			throw new Exception("Id is required");
		$this->id = $value;
	}
	public function getEmail()
	{
		return $this->email;
	}

	public function setEmail($value)
	{
		if (empty($value))
			throw new Exception('Email is required');
		if (!filter_var($value, FILTER_VALIDATE_EMAIL))
			throw new Exception('Invalid email address');

		$this->email = htmlspecialchars($value);
	}

	public function getPassword()
	{
		return $this->password;
	}
	public function setNewPassword($value)
	{
		if (empty($value))
			throw new Exception('Password is required');
		if (strlen($value) < 8)
			throw new Exception('Password must be at least 8 characters');

		$this->password = password_hash($value, PASSWORD_DEFAULT);
	}
	public function setPassword($value)
	{
		if (empty($value))
			throw new Exception('Password is required');
		if (strlen($value) < 8)
			throw new Exception('Password must be at least 8 characters');

		$this->password = $value;
	}

	public function getRole()
	{
		return $this->role;
	}

	public function setRole($value)
	{
		if (empty($value))
			throw new Exception('Role is required');
		if (strlen($value) < 3 || strlen($value) > 20)
			throw new Exception('role must be between 3 and 20 characters');

		$this->role = htmlspecialchars($value);
	}


	public function register()
	{
		$queryExecute = $this->db->prepare("INSERT INTO `user`(`email`, `password`, `role`) 
			VALUES (:email, :password, :role)");

		$queryExecute->bindValue(':email', $this->email, PDO::PARAM_STR);
		$queryExecute->bindValue(':password', $this->password, PDO::PARAM_STR);
		$queryExecute->bindValue(':role', $this->role, PDO::PARAM_STR);

		return $queryExecute->execute();
	}

	public function delete()
	{
		$queryExecute = $this->db->prepare('DELETE FROM `user` WHERE `id` = :id ');

		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
}
