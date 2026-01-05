<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Security Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="h-16 flex items-center justify-center border-b border-gray-800">
                <h2 class="text-xl font-bold tracking-wider">SECURE<span class="text-blue-500">ADMIN</span></h2>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="/emsi-proj/public/admin/dashboard" class="flex items-center px-4 py-3 bg-gray-800 text-white rounded-lg transition-colors">
                    <i class="fas fa-home w-6"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="/emsi-proj/public/admin/agents" class="flex items-center px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-users w-6"></i>
                    <span class="font-medium">Agents</span>
                </a>
                <a href="/emsi-proj/public/admin/sites" class="flex items-center px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-building w-6"></i>
                    <span class="font-medium">Sites</span>
                </a>
                <a href="/emsi-proj/public/admin/assignments" class="flex items-center px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded-lg transition-colors">
                    <i class="fas fa-calendar-alt w-6"></i>
                    <span class="font-medium">Schedule</span>
                </a>
            </nav>
            <div class="border-t border-gray-800 p-4">
                <a href="/emsi-proj/public/logout" class="flex items-center px-4 py-2 text-gray-400 hover:text-white transition-colors">
                    <i class="fas fa-sign-out-alt w-6"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navbar -->
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6">
                <button class="md:hidden text-gray-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <h1 class="text-xl font-semibold text-gray-800">Dashboard</h1>
                <div class="flex items-center">
                    <span class="text-gray-600 mr-2">Administrator</span>
                    <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" alt="Profile" class="h-8 w-8 rounded-full">
                </div>
            </header>

            <!-- Content Body -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
