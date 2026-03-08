<?php 
    /**
     * Home class
     */ 
    class Home
    {
        use Controller;
        
        public function index()
        {
            if(!$_SESSION['USER']){
                redirect('login');
            }
            $_SESSION['USER']->parentInfo = (new ParentInfo())->first(['user_id' => $_SESSION['USER']->id]);
            $data['user'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER'];

            // load student data
            if (in_array('user', array_column($_SESSION['USER']->roles, 'role'))){
                $studentData = $this->get_student_data();
                $data['students'] = $studentData ?? [];
            }
            

            $this->view('home', $data);
        }

        public function updateInfo()
        {   
                $parentInfo = new ParentInfo();
                
                $data = [
                    'user_id' => $_SESSION['USER']->id,
                    'name' => $_POST['name'] ?? null,
                    'contact_number' => $_POST['contact_number'] ?? null,
                    'relation_id' => $_POST['relation_id'] ?? null
                ];
              
                $parentInfo->update($_SESSION['USER']->id, $data, 'user_id');
        
                $userdata['user'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER'];
                $this->index();
        }

        public function get_student_data()
        {
            $studentView = new StudentView();
            $data['parent_id'] = $_SESSION['USER']->parentInfo->id;
            $result = $studentView->where($data);

            return $result;
        }

        public function addStudent()
        {
            // INPUT VALIDATION

            $student = new Student();
            if($student->validate($_POST)){
                $year = date('Y'); // Gets current year, e.g., 2026
                $lastSequence = (new Student())->max(); //
                $newSequence = $lastSequence + 1;

                // Format: 2026-0001
                $formattedID = sprintf("%s-%04d", $year, $newSequence);


                $data = [
                    'parent_id' => $_SESSION['USER']->parentInfo->id,
                    'name' => $_POST['name'],
                    'birthdate' => $_POST['birth_date'],
                    'status_id' => 1, 
                    'student_id' => $formattedID
                ];
                $student->insert($data);

                $userdata['user'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER'];

                $user = new UserWithRole();
                $recipient = $user->getUserStaff();

                // SEND EMAIL HERE 
                $this->sendMail($recipient[0]->email, $data);
                $this->index();
            }
            $data['user'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER'];
            $data['errors'] = $student->errors;
            $this->index();

        }

        public function updateStudent(){
            $data = [
                'name' => $_POST['name'],
                'birthdate' => $_POST['birth_date'],
            ];
            $student = new Student();
            $student->update($_POST['student_id'], $data, 'student_id');
            $this->index();

        }

        public function deleteStudent(){
            $student = new Student();
            $student->delete($_POST['student_id'], 'student_id');
            $this->index();
        }

        public function sendMail($to, $data)
        {
           
            $subject = "New student enrollment";

            if(mail($to, $subject, "A new student application named {$data['name']} has been submitted")){
                return false;
            } else {
                     return false;
                $data['errors'] = "Email failed";
            }
        }
    }

