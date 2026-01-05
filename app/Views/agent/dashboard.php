<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="max-w-md mx-auto bg-white min-h-screen shadow-lg flex flex-col relative">
        <!-- Header -->
        <header class="bg-blue-600 text-white p-6 rounded-b-3xl shadow-md z-10">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h1 class="text-2xl font-bold">Hello, Agent!</h1>
                    <p class="text-blue-100 text-sm">Welcome back to work</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Agent&background=fff&color=2563EB" alt="Profile" class="h-12 w-12 rounded-full border-2 border-white">
            </div>
            
            <div class="flex justify-between items-center text-sm bg-blue-700/50 p-3 rounded-xl mt-2 backdrop-blur-sm">
                <span><i class="fas fa-calendar mr-2"></i> <?= date('d M, Y') ?></span>
                <a href="/emsi-proj/public/logout" class="text-white hover:text-blue-200 transition"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-6 -mt-4 z-0 pt-8">
            
            <!-- Today's Assignment Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-6">
                <div class="bg-gray-50 p-4 border-b border-gray-100 flex justify-between items-center">
                    <h2 class="font-bold text-gray-800 text-lg">Today's Shift</h2>
                    <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded-full uppercase">Scheduled</span>
                </div>
                <div class="p-5">
                    <?php if($today_assignment): ?>
                        <div class="mb-4">
                        <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">Site Location</p>
                        <p class="text-gray-800 font-medium text-lg"><i class="fas fa-map-marker-alt text-blue-500 mr-2"></i><?= $today_assignment['site'] ?></p>
                        <p class="text-gray-500 text-sm ml-6"><?= $today_assignment['address'] ?></p>
                    </div>
                    
                    <div class="mb-6">
                        <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">Shift Time</p>
                        <p class="text-gray-800 font-medium text-lg"><i class="fas fa-clock text-blue-500 mr-2"></i><?= $today_assignment['shift'] ?></p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-4">
                        <?php if(!$attendance): ?>
                            <form action="/emsi-proj/public/agent/check-in" method="POST" class="w-full">
                                <input type="hidden" name="assignment_id" value="<?= $today_assignment['id'] ?>">
                                <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-xl shadow-md transition transform active:scale-95 flex flex-col items-center justify-center">
                                    <i class="fas fa-sign-in-alt text-2xl mb-1"></i>
                                    <span>Check In</span>
                                </button>
                            </form>
                            <button class="bg-gray-200 text-gray-400 cursor-not-allowed font-bold py-3 px-4 rounded-xl flex flex-col items-center justify-center" disabled>
                                <i class="fas fa-sign-out-alt text-2xl mb-1"></i>
                                <span>Check Out</span>
                            </button>
                        <?php elseif($attendance['check_in'] && !$attendance['check_out']): ?>
                            <button class="bg-green-100 text-green-700 cursor-default font-bold py-3 px-4 rounded-xl flex flex-col items-center justify-center">
                                <i class="fas fa-check-circle text-2xl mb-1"></i>
                                <span>Checked In</span>
                                <span class="text-xs font-normal"><?= substr($attendance['check_in'], 11, 5) ?></span>
                            </button>
                            <form action="/emsi-proj/public/agent/check-out" method="POST" class="w-full">
                                <input type="hidden" name="assignment_id" value="<?= $today_assignment['id'] ?>">
                                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-xl shadow-md transition transform active:scale-95 flex flex-col items-center justify-center">
                                    <i class="fas fa-sign-out-alt text-2xl mb-1"></i>
                                    <span>Check Out</span>
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="bg-green-100 text-green-700 cursor-default font-bold py-3 px-4 rounded-xl flex flex-col items-center justify-center">
                                <i class="fas fa-check-circle text-2xl mb-1"></i>
                                <span>Checked In</span>
                                <span class="text-xs font-normal"><?= substr($attendance['check_in'], 11, 5) ?></span>
                            </button>
                            <button class="bg-blue-100 text-blue-700 cursor-default font-bold py-3 px-4 rounded-xl flex flex-col items-center justify-center">
                                <i class="fas fa-check-double text-2xl mb-1"></i>
                                <span>Completed</span>
                                <span class="text-xs font-normal"><?= substr($attendance['check_out'], 11, 5) ?></span>
                            </button>
                        <?php endif; ?>
                    </div>
                    </div>
                    <?php else: ?>
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-mug-hot text-4xl mb-3 text-gray-300"></i>
                            <p>No shift scheduled for today.</p>
                            <p class="text-sm">Enjoy your day off!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- History Link -->
            <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center hover:bg-gray-50 transition">
                <span class="text-gray-700 font-medium"><i class="fas fa-history text-gray-400 mr-3"></i>View Attendance History</span>
                <i class="fas fa-chevron-right text-gray-400"></i>
            </a>

        </main>
    </div>

</body>
</html>
