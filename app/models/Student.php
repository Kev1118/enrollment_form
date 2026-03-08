<?php 

/**
 * Statuses class
 */

class Student
{
    use Model;

    protected $table = 'students';
    protected $allowedColumns = [
        'student_id',
        'parent_id',
        'name',
        'birthdate',
        'status_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

     public function validate($data)
    {
        $this->errors = [];

        if(empty($data['name'])){
            $this->errors['name'] = 'Student name is required';
        }else if(empty($data['birth_date'])){
            $this->errors['birth_date'] = 'Birth date is required';
        }
            
        if(empty($this->errors)){
            return true;
        }

        return false;
    }
    
}