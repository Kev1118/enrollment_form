<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="<?=ROOT?>/assets/css/main.css" rel="stylesheet" />
</head>
<body>
    <div id="main_form_bg">
     
        <div class="min-h-full flex justify-center items-center">
            <form class="bg-gray-500 p-5 rounded-md" method="post">
                 <?php if(!empty($errors)){ ?>
                    <div class="p-3  text-red-800 bg-red-200 rounded focus:outline-none ">
                        * <?= implode('<br>', $errors)?>
                    </div>
                <?php } ?>
                <h5 class="text-xl text-white flex justify-center">Registration Form</h5>
                <hr class="my-3">
                <div class="flex flex-col">
                    <label for="email" class="block mb-2  font-medium text-white">
                        Email address
                    </label>

                    <input 
                        class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
                        type="email" 
                        name="email" 
                        required
                    >
                </div>
                <div class="flex flex-col">
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-700">
                        Password
                    </label>

                    <input 
                        class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
                        type="password" 
                        name="password" 
                        required
                    >
                </div>
                <div class="flex flex-col mb-3">
                    <label for="confirmpassword" class="block mb-2 text-sm font-medium text-gray-700">
                        Confirm Password
                    </label>

                    <input 
                        class="w-full bg-white px-3 py-2 text-gray-900 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
                        type="password" 
                        name="confirmpassword" 
                        required
                    >
                </div>

                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full mb-3" type="submit">Submit</button>
                <a href="<?=ROOT?>/login"></a>
            </form>
        </div>
    </div>
    
</body>
</html>

