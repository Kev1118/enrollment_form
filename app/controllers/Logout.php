<?php 
    /**
     * Logout class
     */ 
    class Logout
    {
        use Controller;
        
        public function index()
        {
            if(!empty($_SESSION['USER']))
                unset($_SESSION['USER']);
                session_destroy();
    
            redirect('login');
            
        }
      
    }

