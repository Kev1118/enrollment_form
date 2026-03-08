<?php 

/**
 * UserWithRole class
 */

class UserWithRole
{
    use Model;

    protected $table = 'user_with_roles';
    protected $allowedColumns = [
        'user_id',
        'role_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function assignRole($user_id, $role)
    {
        $table = 'roles';
        $query = "SELECT id FROM $table where role=:role";
        $data['role'] = $role;
        
        $role_id = $this->query($query, $data);

        $table = 'user_with_roles';
        $query = "INSERT INTO $table (user_id, role_id) values (:user_id, :role_id)";
        $role_data['user_id'] = $user_id;
        $role_data['role_id'] = $role_id[0]->id;

        $this->query($query, $role_data);
    }

    public function findRoles($user_id){
        $table = 'roles';
        $query = "SELECT role FROM $table WHERE id IN (SELECT role_id FROM user_with_roles WHERE user_id=:user_id)";
        $data['user_id'] = $user_id;

        return $this->query($query, $data);
    }

    public function getUserStaff()
    {
        $data['role'] = 'staff';

        $query = "SELECT email FROM users AS u
                    LEFT JOIN $this->table AS ur ON u.id = ur.user_id
                WHERE ur.role_id = (SELECT id FROM roles WHERE role=:role)";

        return $this->query($query, $data);
        
    }
  
}