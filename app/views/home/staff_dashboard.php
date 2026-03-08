<div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
    <div class="flex flex-col">
        <h1 class="text-2xl font-bold mb-4 mt-4 text-white">Welcome, <?= $user->parentInfo->name ?? $user->email ?>!</h1>
        <p class="text-gray-700 text-white">This is your dashboard. You can manage your account and view your activities here.</p>
    </div>
    <div id="student-parent-table flex relative">
        <div class="flex justify-end mb-3">
            <form method="post" action="staff/download">
                <button 
                    type="submit"
                    id="btnOpenStudentDialog" 
                    class="flex cursor-pointer bg-green-400 hover:bg-green-800 rounded-md text-white p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg> &nbsp;Export

                </button>
            </form>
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
                                            class='btnViewRequest bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded'>View</button>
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

 <div id="view_request_dialog" title="Enroll Student" class="w-full">
    <div class="bg-neutral-primary-soft block max-w-sm p-6 border border-grey-400 rounded-md
     shadow-xs">
        <h5 class="mb-2 text-2xl font-semibold tracking-tight text-heading">Student Information</h5>
        <hr class="my-4 mb-3">
        <div class="flex flex-col">
            <div class="flex flex-row">
                <label for="">Student ID: </label>
                <span id="vStudID"></span>
            </div>
            <div class="flex flex-row">
                <label for="">Name: </label>
                <span id="vStudName"></span>
            </div>
            <div class="flex flex-row">
                <label for="">Birth date: </label>
                <span id="vStudBirthdate"></span>
            </div>
        </div>
        <hr class="my-4 mb-3">
        <h5 class="mb-2 text-2xl font-semibold tracking-tight text-heading">Parent Information</h5>
        <div class="flex flex-col">
            <div class="flex flex-row">
                <label for="">Name: </label>
                <span id="vParName"></span>
            </div>
            <div class="flex flex-row">
                <label for="">Contact Number: </label>
                <span id="vParContact"></span>
            </div>
            <div class="flex flex-row">
                <label for="">Email: </label>
                <span id="vParEmail"></span>
            </div>
            <div class="flex flex-row">
                <label for="">Relation: </label>
                <span id="vParRelation"></span>
            </div>
        </div>
    </div>
    <!-- if request is approved hide this  -->
        <form id="formActionRequest" method="post" action="staff/actionRequest" hidden>
            <div class="flex justify-end mt-3">
                <input type="text" id="vStudID_hidden" name="student_id" hidden>
                <button 
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-2 text-sm"
                    value="approved"
                    name="btnAction"
                >
                    Approve
                </button>
                <button 
                    type="submit"
                    class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded mb-2"
                    value="rejected"
                    name="btnAction"
                >
                    Reject
                </button>
            </div>
        </form>
    
</div>