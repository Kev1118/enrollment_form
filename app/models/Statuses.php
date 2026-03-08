<?php 

/**
 * Statuses class
 */

class Statuses
{
    use Model;

    protected $table = 'statuses';
    protected $allowedColumns = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    
}