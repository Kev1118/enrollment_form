<div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
    <div class="flex flex-col">
        <h1 class="text-2xl font-bold mb-4 mt-4 text-white">Welcome, <?= $user->parentInfo->name ?? $user->email ?>!</h1>
        <p class="text-gray-700 text-white">This is your dashboard. You can manage your account and view your activities here.</p>
    </div>
    <div class="my-5 bg-neutral-primary-soft block mx-auto max-w-full px-2 sm:px-6 lg:px-8 p-6 border border-default rounded-lg shadow-xs">
        <div class="flex justify-between mb-3">
            <h5 class=" text-2xl font-semibold tracking-tight text-heading leading-8 text-white">User Information</h5>
            
            <button id="btnOpenInfoDialog" class="cursor-pointer bg-blue-400 hover:bg-blue-800 rounded-md text-white text-xs p-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-sm">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </button>

        </div>
         <div class="flex flex-col">
            <span class="<?= $user->parentInfo->name ? 'text-white' : 'text-red-500' ?>">Name: <?= $user->parentInfo->name ?? '--' ?></span>
            <span class="<?= $user->email ? 'text-white' : 'text-red-500' ?>">Email: <?= $user->email ?></span>
            <span class="<?= $user->parentInfo->contact_number ? 'text-white' : 'text-red-500' ?>">Contact: <?= $user->parentInfo->contact_number ?? 'N/A' ?></span>
            <span class="<?= $user->parentInfo->relation_id ? 'text-white' : 'text-red-500' ?>">Relation: <?= $user->parentInfo->relation_id == 1 ? 'Mother' : ($user->parentInfo->relation_id == 2 ? 'Father' : '--')  ?></span>
        </div>
    </div>

    <div id="student-parent-table flex relative">
        <?php 
            $isDisabled = true;
            if(
                !empty($user->parentInfo->name) && 
                !empty($user->parentInfo->contact_number &&
                !empty($user->parentInfo->relation_id)
            )) $isDisabled = false;
        ?>
        <div class="flex justify-end mb-3">
             <button 
                <?= $isDisabled ? 'disabled' : '' ?> 
                id="btnOpenStudentDialog" 
                class="cursor-pointer bg-green-400 hover:bg-green-800 rounded-md text-white text-xs p-1"
                title="Please make sure to update your profile first"
            >
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </button>
        </div>

        <table id="tbl_student_table" class="ui-widget ui-widget-content w-full border-collapse border border-gray-200">
            <thead>
                <tr class="ui-widget-header ">
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Birth Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    // echo json_encode($students);
                    if(!empty($students)){
                        foreach($students as $student){
                            echo "
                                <tr>
                                    <td class='text-center p-2'>{$student->student_id}</td>
                                    <td class='text-center p-2'>{$student->name}</td>
                                    <td class='text-center p-2'>{$student->birthdate}</td>
                                    <td class='text-center p-2'>{$student->status}</td>
                                    <td class='text-center p-2'>
                                        <button 
                                            data-user-id='{$student->student_id}'
                                            data-user-name='{$student->name}'
                                            data-user-birthday='{$student->birthdate}' 
                                            class='btnEditStudent bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded'>
                                            Edit
                                        </button>

                                            <form method='post' action='" . ROOT . "/home/deleteStudent' style='display:inline-block'>
                                                <input type='hidden' name='student_id' value='{$student->student_id}'>
                                                <button type='submit' class='bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded'>Delete</button>
                                            </form>
                                    </td>
                                </tr>
                            ";
                        }
                    }
                    ?>
            </tbody>
        </table>
    </div>
</div>


    


    <div id="user_info_dialog" title="Edit Information">
        <form method="post" action="<?=ROOT?>/home/updateInfo">
            <div class="flex flex-col mb-3">
                <label class="block mb-2  font-medium">Name</label>
                <input 
                    type="text" 
                    name="name"
                    value="<?=$user->parentInfo->name ?? ''?>"
                    class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                    required>
            </div>
            <div class="flex flex-col mb-3">
                <label class="block mb-2  font-medium">Email</label>
                <input 
                    type="email" 
                    name="email"
                    value="<?= $user->email ?>"
                    disabled
                    class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex flex-col mb-3">
                <label class="block mb-2  font-medium">Contact Number</label>
                <input 
                    type="text" 
                    name="contact_number"
                    value="<?= $user->parentInfo->contact_number ?? '' ?>"
                    class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                    required>
            </div>
            <div class="flex flex-col mb-3">
                <label class="block mb-2  font-medium">Relation</label>
                <select
                    class="appearance-none border rounded p-2 w-full"
                    name="relation_id"
                    required
                    value="<?= $user->parentInfo->relation_id ?? '' ?>"
                >
                    <option value="" selected hidden>Select Relation</option>
                    <option value="1">Mother</option>
                    <option value="2" >Father</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full mb-2">Save</button>
        </form>
    
    </div>

    <div id="student_enrollment" title="Enroll Student">
        <form method="post" action="<?=ROOT?>/home/addStudent">
            <?php if(!empty($errors)){ ?>
                <div class="p-3  text-red-800 bg-red-200 rounded focus:outline-none ">
                    * <?= implode('<br>', $errors)?>
                </div>
            <?php } ?>
            <div class="flex flex-col mb-3">
                <label class="block mb-2  font-medium">Name</label>
                <input 
                    type="text" 
                    name="name"
                    class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                    required
                    >
            </div>
            <div class="flex flex-col mb-3">
                <label class="block mb-2  font-medium">Birth Date</label>
                <input 
                    type="date" 
                    name="birth_date"
                    class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                    required>
            </div>
        
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full mb-2">Enroll</button>
        </form>
    
    </div>

    <div id="edit_student_enrollment" title="Enroll Student">
        <form method="post" action="<?=ROOT?>/home/updateStudent">
            <input type="text" name="student_id" id="editStudentId" hidden>
            <div class="flex flex-col mb-3">
                <label class="block mb-2  font-medium">Name</label>
                <input 
                    type="text" 
                    name="name"
                    id="editStudentName"
                    class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex flex-col mb-3">
                <label class="block mb-2  font-medium">Birth Date</label>
                <input 
                    type="date" 
                    name="birth_date"
                    id="editStudentBirthDay"
                    class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
        
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full mb-2">Update</button>
        </form>
    
    </div>
</div>
