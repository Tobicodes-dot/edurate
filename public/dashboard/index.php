<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.html");
    exit();
}

$user_id = $_SESSION['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($_SESSION['name']); ?> | EduRate</title>
  <link rel="stylesheet" href="../assets/css/output.css">
</head>
<body class="bg-[#c4372ffd]">
    <?php include "../components/sidebar.php"; ?>
    <main>
        <div class="rounded-3xl p-[4px]">
            <div class="bg-white rounded-3xl min-h-screen p-6 ml-[17.5rem]" >
                <?php include "../components/header.php"; ?>
                  
                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Left Column (Stats & Pending) -->
                    <div class="lg:col-span-2 space-y-8">
                        
                        <!-- Quick Stats Row -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Enrolled -->
                            <div class="bg-blue-50 p-6 rounded-2xl flex flex-col justify-between h-32 relative overflow-hidden group hover:shadow-md transition-shadow">
                                <div class="absolute right-[-10px] top-[-10px] bg-blue-100 w-16 h-16 rounded-full opacity-50"></div>
                                <div>
                                    <p class="text-blue-600 font-medium text-sm">Courses Enrolled</p>
                                    <h3 class="text-3xl font-bold text-gray-800 mt-1">5</h3>
                                </div>
                                <div class="text-blue-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                </div>
                            </div>

                            <!-- Reviewed (Anonymous) -->
                            <div class="bg-green-50 p-6 rounded-2xl flex flex-col justify-between h-32 relative overflow-hidden group hover:shadow-md transition-shadow">
                                <div class="absolute right-[-10px] top-[-10px] bg-green-100 w-16 h-16 rounded-full opacity-50"></div>
                                <div>
                                    <p class="text-green-600 font-medium text-sm flex items-center gap-1">
                                        Reviews Given
                                        <span class="bg-green-200 text-green-700 text-[10px] px-1.5 py-0.5 rounded-full uppercase font-bold tracking-wide">Anon</span>
                                    </p>
                                    <h3 class="text-3xl font-bold text-gray-800 mt-1">12</h3>
                                </div>
                                <div class="text-green-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                </div>
                            </div>

                            <!-- Pending -->
                            <div class="bg-orange-50 p-6 rounded-2xl flex flex-col justify-between h-32 relative overflow-hidden group hover:shadow-md transition-shadow">
                                <div class="absolute right-[-10px] top-[-10px] bg-orange-100 w-16 h-16 rounded-full opacity-50"></div>
                                <div>
                                    <p class="text-orange-600 font-medium text-sm">Pending Reviews</p>
                                    <h3 class="text-3xl font-bold text-gray-800 mt-1">3</h3>
                                </div>
                                <div class="text-orange-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Reviews / Action List -->
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-lg font-bold text-gray-800">Pending Feedback</h2>
                                <a href="#" class="text-sm text-[#c4372ffd] font-medium hover:underline">View All</a>
                            </div>
                            
                            <div class="space-y-4">
                                <!-- Card 1 -->
                                <div class="bg-white border border-gray-100 rounded-xl p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-2xl">🤖</div>
                                        <div>
                                            <h3 class="font-bold text-gray-800 group-hover:text-[#c4372ffd] transition-colors">Intro to Artificial Intelligence</h3>
                                            <p class="text-xs text-gray-500">Waitlist • Dr. Alan Turing</p>
                                        </div>
                                    </div>
                                    <button class="bg-gray-900 text-white text-sm px-5 py-2.5 rounded-full font-medium hover:bg-[#c4372ffd] transition-colors flex items-center gap-2">
                                        <span>Rate</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                    </button>
                                </div>

                                <!-- Card 2 -->
                                <div class="bg-white border border-gray-100 rounded-xl p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-2xl">💾</div>
                                        <div>
                                            <h3 class="font-bold text-gray-800 group-hover:text-[#c4372ffd] transition-colors">Advanced Database Systems</h3>
                                            <p class="text-xs text-gray-500">Waitlist • Prof. Ada Lovelace</p>
                                        </div>
                                    </div>
                                    <button class="bg-gray-900 text-white text-sm px-5 py-2.5 rounded-full font-medium hover:bg-[#c4372ffd] transition-colors flex items-center gap-2">
                                        <span>Rate</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                    </button>
                                </div>

                                <!-- Card 3 -->
                                <div class="bg-white border border-gray-100 rounded-xl p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-2xl">🎨</div>
                                        <div>
                                            <h3 class="font-bold text-gray-800 group-hover:text-[#c4372ffd] transition-colors">UI/UX Design Principles</h3>
                                            <p class="text-xs text-gray-500">Waitlist • Sarah Connor</p>
                                        </div>
                                    </div>
                                    <button class="bg-gray-900 text-white text-sm px-5 py-2.5 rounded-full font-medium hover:bg-[#c4372ffd] transition-colors flex items-center gap-2">
                                        <span>Rate</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column (Guidelines & Activity) -->
                    <div class="space-y-8">
                        
                        <!-- Guidelines Widget -->
                        <div class="bg-gradient-to-br from-[#c4372ffd] to-pink-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full translate-x-10 -translate-y-10"></div>
                            
                            <h3 class="text-xl font-bold mb-1 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Guidelines
                            </h3>
                            <p class="text-white/80 text-sm mb-4">Remember to keep your feedback:</p>
                            
                            <ul class="space-y-2 text-sm">
                                <li class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-xs">✓</div>
                                    <span>Respectful & Constructive</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-xs">✓</div>
                                    <span>Objective & Factual</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-xs">✓</div>
                                    <span>Completely Anonymous</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Recent Activity -->
                        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                                Recent Activity
                            </h3>
                            
                            <div class="relative pl-4 border-l-2 border-gray-200 space-y-6">
                                <!-- Item 1 -->
                                <div class="relative">
                                    <div class="absolute -left-[21px] top-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white box-content"></div>
                                    <p class="text-sm font-medium text-gray-800">You reviewed <span class="font-bold">Software Eng.</span></p>
                                    <p class="text-xs text-gray-400 mt-0.5">2 days ago</p>
                                </div>

                                <!-- Item 2 -->
                                <div class="relative">
                                    <div class="absolute -left-[21px] top-1 w-3 h-3 bg-gray-300 rounded-full border-2 border-white box-content"></div>
                                    <p class="text-sm font-medium text-gray-800">Enrolled in <span class="font-bold">Web Dev</span></p>
                                    <p class="text-xs text-gray-400 mt-0.5">1 week ago</p>
                                </div>
                                
                                <!-- Item 3 -->
                                <div class="relative">
                                    <div class="absolute -left-[21px] top-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white box-content"></div>
                                    <p class="text-sm font-medium text-gray-800">You reviewed <span class="font-bold">Calculus I</span></p>
                                    <p class="text-xs text-gray-400 mt-0.5">2 weeks ago</p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </main>
</body>
</html>
