<?php 

/**
 * ParentInfo class
 */

class ParentInfo
{
    use Model;

    protected $table = 'parent_info';
    protected $allowedColumns = [
        'user_id',
        'name',
        'contact_number',
        'relation_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    
}