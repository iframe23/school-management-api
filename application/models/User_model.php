<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_model
{
	
	public function __construct()
	{
		parent::__construct();
	}

	public function query_logged_user(){
		if (isset($_SESSION['user_logged']) && $_SESSION['user_logged'] == true) {
			$this->db->select('*');
			$this->db->from('users');
			$this->db->where(array('username' => $_SESSION['username']));
			$this->db->join('roles', 'users.role_id = roles.role_id');
			$query = $this->db->get();

			return $query;
		}
	}

	public function update_logged_user_info($data){
		$this->db->where('username', $_SESSION['username']);
		$this->db->update('users', $data);
	}

	public function query_user_by_id($id){
		$this->db->select('*');
		$this->db->from('users');
		$this->db->where('user_id', $id);
		$query = $this->db->get();

		return $query;
	}

	public function query_users_by_role($role_id){
		$query = $this->db->get_where('users', array('role_id' => $role_id ));

		return $query;

	}

	public function query_password($id){
		$this->db->select('password');
		$query = $this->db->get_where('users', array('user_id' => $id ));

		return $query;
	}

	public function insert_user($data){
		$data['password'] = md5($data['password']);
		$query = $this->db->get_where('users', array('username' => $data['username']))->row();

		if ($query != null) {
			return array(
				'type' => 'danger',
				'result' => 'Failed',
				'message' => 'Username already taken!' 
			);
		} else {
			$this->db->insert('users', $data);
			return array(
				'type' => 'success',
				'result' => 'Success',
				'message' => 'Successfully added new user - '.ucfirst($data['firstname']).' '.ucfirst($data['lastname']) 
			);
		}
	}

	public function update_user($data){
		$this->db->where('user_id', $data['user_id']);
		$this->db->update('users', $data);
		return array(
			'type' => 'success',
			'result' => 'Success',
			'message' => 'Successfully Edited user - '.ucfirst($data['firstname']).' '.ucfirst($data['lastname']) 
		);
	}

	public function delete_data($data){
		$this->db->where($data['id_field'], $data['id']);
		$this->db->delete($data['table']);

		return array(
			'type' => 'warning',
			'result' => 'Success',
			'message' => 'Successfully deleted data!'
		);
	}

	public function insert_profile_pic($pic){
		$user_id = $this->query_logged_user_info()->row()->user_id;
		$data['profile_pic'] = $pic;

		$this->db->where('user_id', $user_id);
		$this->db->update('users', $data);
	}

	public function delete_old_profile_pic(){
		$user = $this->query_logged_user_info()->row();

		unlink('./images/profile_pics/'.$user->profile_pic);
	}

	public function profile_pic($pic){
		if ($pic == '') {
			return base_url().'images/profile_pics/profile.jpg';
		} else {
			return base_url().'images/profile_pics/'.$pic;
		}
	}

	public function role($id){
		$query = $this->db->get_where('roles', array('role_id' => $id ))->row();

		if ($query != null) {
			return $query->role_name;
		} else {
			return 'No role';
		}
		
	}

	public function designation($id){
		$query = $this->db->get_where('designations', array('designation_id' => $id ))->row();

		if ($query != null) {
			return $query->designation_name;
		} else {
			return 'No designation';
		}
	}

	public function job_status($id){
		$query = $this->db->get_where('job_statuses', array('job_status_id' => $id ))->row();

		if ($query != null) {
			return $query->job_status_name;
		} else {
			return 'No Job Status';
		}
	}

}