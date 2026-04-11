<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PasswordResetModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function createResetToken($email, $userType)
    {
        $token = bin2hex(random_bytes(8));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $data = [
            'email' => $email,
            'token' => $token,
            'user_type' => $userType,
            'expires_at' => $expiresAt
        ];

        $this->db->insert('password_resets', $data);
        return $token;
    }

    public function findValidToken($token)
    {
        $this->db->where('token', $token);
        $this->db->where('used', FALSE);
        $this->db->where('expires_at >', date('Y-m-d H:i:s'));
        $query = $this->db->get('password_resets');

        if ($query->num_rows() > 0) {
            return $query->row();
        }
        return false;
    }

    public function markTokenAsUsed($token)
    {
        $this->db->where('token', $token);
        return $this->db->update('password_resets', ['used' => TRUE]);
    }

    public function invalidateUserTokens($email)
    {
        $this->db->where('email', $email);
        return $this->db->update('password_resets', ['used' => TRUE]);
    }

    public function findUserByEmail($email, $userType)
    {
        $this->db->select('*');
        $this->db->from('users');
        $this->db->where('email', $email);

        switch ($userType) {
            case 'admin':
                $this->db->where_in('role', ['admin', 'sub-admin']);
                break;
            case 'counsellor':
                $this->db->where('role', 'counsellor');
                break;
            case 'franchise':
                $this->db->where('role', 'franchise');
                break;
        }

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row();
        }
        return false;
    }

    public function updateUserPassword($userId, $newPassword)
    {
        $this->db->where('id', $userId);
        return $this->db->update('users', ['password' => password_hash($newPassword, PASSWORD_DEFAULT)]);
    }
}
