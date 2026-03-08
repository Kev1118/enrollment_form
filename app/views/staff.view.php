<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="<?=ROOT?>/assets/css/jquery-ui.min.css" rel="stylesheet" />

     <link href="<?=ROOT?>/assets/css/main.css" rel="stylesheet" />
     <script
        src="https://code.jquery.com/jquery-4.0.0.min.js"
        integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao="
        crossorigin="anonymous">
    </script>
    <script src="<?=ROOT?>/assets/js/jquery-ui.min.js"></script>
</head>
<body>
    <div class="min-h-screen bg-gray-800">
        <nav class="relative bg-gray-800 ">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="relative flex h-16 items-center justify-between">
                    
                    <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                        <div class="flex space-x-4">
                            <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
                            <a href="<?=ROOT?>/staff" aria-current="page" class="rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white">Dashboard</a>
                            
                            <?php if (in_array('admin', array_column($_SESSION['USER']->roles, 'role'))): ?>
                                <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">User management</a>
                            <?php endif; ?>
                        </div>
                        <div class="flex flex-1 items-center justify-end">
                            <a href="<?=ROOT?>/logout" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Logout</a>
                        </div>
                    </div>
                
                </div>
            </div>
        </nav>
        
        <!-- Main Content -->
        <div class=" bg-gray-800">
        <?php if(!empty($_SESSION['USER']->roles)): ?>
            <?php if (in_array('user', array_column($_SESSION['USER']->roles, 'role'))): ?>
                <?php include "home/user_dashboard.php"; ?>
            <?php elseif (in_array('staff', array_column($_SESSION['USER']->roles, 'role'))): ?>
                <?php include "home/staff_dashboard.php"; ?>
            <?php endif; ?>
        <?php endif; ?>
        </div>
    </div>
    
    
    
    <script src="<?=ROOT?>/assets/js/main.js"></script>
</body>
</html>