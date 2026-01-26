<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.html");
    exit();
}

$user_id = $_SESSION['id'];
?>

<div class="flex items-center justify-between mb-8">
    <!-- Welcome / Title -->
    <div>
        <h1 class="text-2xl font-bold text-[#c4372ffd]">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
        <p class="text-gray-500 text-sm">Here's what's happening today.</p>
    </div>

    <!-- Right Side Actions -->
    <div class="flex items-center gap-6">
        
        <!-- Search (Visual Only) -->
        <div class="relative hidden md:block">
            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 rounded-full border border-gray-200 focus:border-[#c4372ffd] focus:outline-none text-sm w-64 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <!-- Notification -->
        <button class="relative p-2 rounded-full hover:bg-gray-100 transition-colors group">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6 text-gray-600 group-hover:text-[#c4372ffd]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
            </svg>
            <span class="absolute top-1.5 right-2 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
        </button>

        <!-- Profile -->
        <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
            <div class="text-right hidden md:block">
                <p class="text-sm font-semibold text-gray-800 leading-tight"><?php echo htmlspecialchars($_SESSION['name']); ?></p>
                <p class="text-xs text-gray-500">Student</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#c4372ffd] to-pink-500 p-[2px]">
                <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden">
                    <!-- Placeholder Avatar or Initials -->
                    <span class="font-bold text-[#c4372ffd]"><?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?></span>
                    <!-- <img src="path/to/avatar.jpg" class="w-full h-full object-cover"> -->
                </div>
            </div>
        </div>
    </div>
</div>