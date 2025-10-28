<?php
namespace App\Models;

class User extends CRUD 
{
	public $id;
	public $username;
	public $email;
	public $password;
	public $created_at;
	
	public function create() {
		$data = [
			'username' => $this->username,
			'email'    => $this->email,
			'password' => $this->password
		];
		
		return $this->insert('Users', $data); 
	}
	
	public function read_all() {
		return $this->select('Users', 'username', 'ASC'); 
	}
	
	public function read_single($id) {
		return $this->selectId('Users', $id, 'id'); 
	}

	public function updateUser() {
		$data = [
			'username' => $this->username,
			'email'    => $this->email
		];
		
		return $this->update('Users', $data, $this->id, 'id');
	}

	public function deleteUser($id) {
		return $this->delete('Users', $id, 'id');
	}

	public function find_by_email($email) {
		return $this->selectId('Users', $email, 'email');
	}
}