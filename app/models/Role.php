<?php 

/**
 * Role class
 */

class Role
{
    use Model;

    protected $table = 'roles';
    protected $allowedColumns = [
        'role',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    
}