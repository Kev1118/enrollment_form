<?php 
    /**
     * Home class
     */ 
    class Register
    {
        use Controller;
        
        public function index()
        {
            if(!empty($_SESSION['USER'])){
                redirect('home');
            }

            $data = [];
                
            if($_SERVER['REQUEST_METHOD'] == 'POST'){
                $user = new User();
                $userWithRoles = new UserWithRole();
                $parentInfo = new ParentInfo();
                
                if($user->validate($_POST)){
                    #Simple password encryption
                    $hash_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $_POST['password'] = $hash_password;
                    $user_id = $user->insertGetId($_POST);
                    $userWithRoles->assignRole($user_id, 'user');
                    $parentInfo->insert([
                        'user_id' => $user_id
                    ]);
                    redirect('login');
                }
                
                $data['errors'] = $user->errors;
            }
     
                
             $this->view('register', $data);
        }
      
    }

