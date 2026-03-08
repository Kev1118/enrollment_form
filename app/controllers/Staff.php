<?php 
    /**
     * Staff class
     */ 
    
    
    class Staff
    {
        use Controller;
       
        public function index()
        {
            if(!$_SESSION['USER']){
                redirect('login');
            }

            $data['user'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER'];
            $studentData = $this->get_student_data();
            $data['students'] = $studentData ?? [];
            $this->view('staff', $data);
        }

        public function get_student_data()
        {
            $studentView = new StudentView();
            $result = $studentView->findAll();
            return $result;
        }
        
        public function getOneData()
        {
            $studentView = new StudentView();
            $data['student_id'] = $_POST['user_id'];
            $result = $studentView->first($data);
            
            echo json_encode($result);
        }

        public function actionRequest()
        {
        
            $student_id = $_POST['student_id'];

            $statuses = new Statuses();
            $whereData['status'] = strtoupper($_POST['btnAction']);
            $getNewStatus = $statuses->where($whereData);
     
            $student = new Student();
            $data['status_id'] = $getNewStatus[0]->id;
            $student->update($student_id, $data, 'student_id');

            // get parent email from viewtable using student_id
            $studentView = new StudentView();
            $parentInfo = $studentView->first(['student_id' => $student_id]);
           
            $mailData = [
                'name' => $parentInfo->name,
                'status' => $getNewStatus[0]->status
            ];
            $this->sendMail($parentInfo->email, $mailData);
            $this->index();
        }

        public function sendMail($to, $data)
        {
            $subject = "New student enrollment";

            if(mail($to, $subject, "Your child application {$data['name']} has been {$data['status']}")){
                return false;
            } else {
                echo 'Email Failed';
                $data['errors'] = "Email failed";
            }
        }

        public function download()
        {
            $data=[];
            $dataHeader=[];
            $studentView = new StudentView();
            $results = $studentView->findAll();

           
          

            $fileName = "exported_data_" . date('Y-m-d') . ".xls";
            
            $output = '<table border="1">';
            $output .= '<tr>
                            <th>Student Name</th>
                            <th>Birth Date</th>
                            <th>Student Id</th>
                            <th>Parent Name</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th>Relation</th>
                        </tr>';
              foreach($results as $result){
                $output .= '<tr>
                            <td>' . $result->name . '</td>
                            <td>' . $result->birthdate . '</td>
                            <td>' . $result->student_id . '</td>
                            <td>' . $result->parent_name . '</td>
                            <td>' . $result->contact_number . '</td>
                            <td>' . $result->email . '</td>
                            <td>' . $result->relation . '</td>
                         </tr>';
            }
            
            $output .= '</table>';
            echo $output;
            // Set headers to trigger a browser download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . urlencode($fileName) . '"');
            header('Cache-Control: max-age=0');

            // Save the file to php://output, which sends it to the browser
          
            exit;
        }
    }

