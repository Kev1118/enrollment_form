<?php 
if($_SERVER['SERVER_NAME'] == 'localhost'){
    /** Database config **/ 
    define('DBNAME', 'enrollment');
    define('DBHOST', 'localhost');
    define('DBUSER', 'root');
    define('DBPASS', 'P@ssw0rd');


    define('ROOT', 'http://localhost/enrollment/public');
}else{
     /** Database config **/ 
    define('DBNAME', '');
    define('DBHOST', '');
    define('DBUSER', '');
    define('DBPASS', '');

    define('ROOT', 'https://www.yourwebsite.com');
}

define('APP_NAME', 'My Website');
define('APP_DESC', 'Test Web app');

/** True means show errors **/ 
define('DEBUG', true);