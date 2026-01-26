<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.html");
    exit();
}

$user_id = $_SESSION['id'];
?>
<aside class="w-70 h-screen fixed left-0 top-0 flex flex-col bg-[#c4372ffd] text-white font-sans">

  <!-- Logo -->
  <div class="px-8 py-8 flex items-center gap-3">
    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-[#c4372ffd] font-bold text-xl">
        E
    </div>
    <span class="text-2xl font-bold tracking-wide">EduRate</span>
  </div>

  <!-- Navigation -->
  <nav class="flex-1 px-4 space-y-3 mt-4">

    <!-- Dashboard (Active State Example) -->
    <a href="../dashboard/index.php"
       class="flex items-center gap-4 px-6 py-4 rounded-full transition-all duration-200 group
              hover:bg-white/10 hover:translate-x-1">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 opacity-80 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
      </svg>
      <span class="font-medium text-lg opacity-90 group-hover:opacity-100">Dashboard</span>
    </a>

    <a href="../dashboard/courses.php"
       class="flex items-center gap-4 px-6 py-4 rounded-full transition-all duration-200 group
              hover:bg-white/10 hover:translate-x-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 opacity-80 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        <span class="font-medium text-lg opacity-90 group-hover:opacity-100">Courses</span>
    </a>

    <a href="../dashboard/my-reviews.php"
       class="flex items-center gap-4 px-6 py-4 rounded-full transition-all duration-200 group
              hover:bg-white/10 hover:translate-x-1">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 opacity-80 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
      </svg>
      <span class="font-medium text-lg opacity-90 group-hover:opacity-100">My Reviews</span>
    </a>

    <a href="../dashboard/feedback.php"
       class="flex items-center gap-4 px-6 py-4 rounded-full transition-all duration-200 group
              hover:bg-white/10 hover:translate-x-1">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 opacity-80 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
      </svg>
      <span class="font-medium text-lg opacity-90 group-hover:opacity-100">Submit Feedback</span>
    </a>

    <a href="../dashboard/guidelines.php"
       class="flex items-center gap-4 px-6 py-4 rounded-full transition-all duration-200 group
              hover:bg-white/10 hover:translate-x-1">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 opacity-80 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
      <span class="font-medium text-lg opacity-90 group-hover:opacity-100">Guidelines</span>
    </a>

  </nav>

  <!-- Bottom Section -->
  <div class="px-6 py-8 border-t border-white/20 space-y-2">

    <a href="../dashboard/profile.php"
       class="flex items-center gap-4 px-6 py-4 rounded-full transition-all duration-200 group
              hover:bg-white/10 hover:translate-x-1">
      <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
            </svg>
      </div>
      <span class="font-medium text-lg opacity-90 group-hover:opacity-100">Profile</span>
    </a>

    <a href="../../server/auth/logout.php"
       class="flex items-center gap-4 px-6 py-4 rounded-full transition-all duration-200 group
              justify-center bg-white/15 hover:bg-white/25 mt-4">
       <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-200 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
      </svg>
      <span class="font-bold text-lg">Logout</span>
    </a>
  </div>

</aside>
<script src="../assets/js/sidebar.js"></script>
