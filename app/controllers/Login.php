<?php 
    /**
     * Home class
     */ 
    class Login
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
                $arr['email'] = $_POST['email'];

                $row = $user->first($arr);
       
                if($row){
                    if(password_verify($_POST['password'], $row->password)){
                        $userWithRole = new UserWithRole();
                        $row->roles = $userWithRole->findRoles($row->id); 
                        $row->parentInfo = (new ParentInfo())->first(['user_id' => $row->id]);
                        $_SESSION['USER'] = $row;
                        if (in_array('staff', array_column($_SESSION['USER']->roles, 'role'))){
                            redirect('staff');
                        }
                        redirect('home');
                    }
                }
                
                $user->errors['email'] = "Wrong email or password or password confirmation";
                $data['errors'] = $user->errors;
            }
            $this->view('login', $data);
            
        }
      
    }

