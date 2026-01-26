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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/output.css">
    <title>Courses | EduRate</title>
</head>
<body class="bg-[#c4372ffd]">
    <?php include "../components/sidebar.php"; ?>
    <main>
        <div class="rounded-3xl p-[6px]">
            <div class="bg-white rounded-3xl min-h-screen p-6 ml-[17.5rem]">
                <!-- Main Content Area -->
                <div>
                    <!-- Title & Controls -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                        <div>
                            <h1 class="text-3xl font-bold text-[#c4372ffd]">My Courses</h1>
                            <p class="text-gray-500 mt-1">Manage and access your enrolled courses</p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <!-- Search -->
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>
                                <input type="text" id="courseSearch" 
                                    class="pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#c4372ffd] focus:border-transparent outline-none w-full sm:w-64 transition-shadow"
                                    placeholder="Search courses...">
                            </div>

                            <!-- Filter -->
                            <div class="relative">
                                <select id="facultyFilter" 
                                    class="appearance-none pl-4 pr-10 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#c4372ffd] focus:border-transparent outline-none bg-white w-full sm:w-48 cursor-pointer transition-shadow text-gray-600">
                                    <option value="All">All Faculties</option>
                                    <option value="Engineering">Engineering</option>
                                    <option value="Science">Science</option>
                                    <option value="Arts">Arts</option>
                                    <option value="Business">Business</option>
                                </select>
                                <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Courses Grid -->
                    <div id="coursesGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <?php
                        // Mock Data for UI Development
                        $courses = [
                            ['code' => 'CSC 401', 'title' => 'Advanced Software Engineering', 'faculty' => 'Engineering', 'units' => 3, 'color' => 'bg-blue-50 text-blue-600'],
                            ['code' => 'MTH 201', 'title' => 'Mathematical Logic', 'faculty' => 'Science', 'units' => 4, 'color' => 'bg-purple-50 text-purple-600'],
                            ['code' => 'GST 101', 'title' => 'Use of English', 'faculty' => 'Arts', 'units' => 2, 'color' => 'bg-orange-50 text-orange-600'],
                            ['code' => 'EEE 305', 'title' => 'Digital Logic Design', 'faculty' => 'Engineering', 'units' => 3, 'color' => 'bg-blue-50 text-blue-600'],
                            ['code' => 'BUS 204', 'title' => 'Principles of Management', 'faculty' => 'Business', 'units' => 3, 'color' => 'bg-green-50 text-green-600'],
                            ['code' => 'PHY 102', 'title' => 'General Physics II', 'faculty' => 'Science', 'units' => 4, 'color' => 'bg-purple-50 text-purple-600'],
                        ];

                        foreach ($courses as $course): ?>
                        <div class="course-card group bg-white border border-gray-100 rounded-2xl p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 relative overflow-hidden"
                             data-title="<?= strtolower($course['title']) ?>" 
                             data-code="<?= strtolower($course['code']) ?>"
                             data-faculty="<?= $course['faculty'] ?>">
                            
                            <!-- decorative blob -->
                            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full <?= $course['color'] ?> opacity-20 group-hover:scale-150 transition-transform duration-500"></div>

                            <div class="relative">
                                <div class="flex justify-between items-start mb-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $course['color'] ?>">
                                        <?= $course['faculty'] ?>
                                    </span>
                                    <span class="text-gray-400 text-sm font-medium"><?= $course['units'] ?> Units</span>
                                </div>

                                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-[#c4372ffd] transition-colors">
                                    <?= $course['code'] ?>
                                </h3>
                                <p class="text-gray-600 text-sm mb-6 line-clamp-2 h-10">
                                    <?= $course['title'] ?>
                                </p>

                                <button class="w-full py-2.5 rounded-xl border border-[#c4372ffd] text-[#c4372ffd] font-semibold hover:bg-[#c4372ffd] hover:text-white transition-all duration-300 flex items-center justify-center gap-2">
                                    <span>View Details</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Empty State (Hidden by default) -->
                    <div id="noCoursesMsg" class="hidden text-center py-20">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">No courses found</h3>
                        <p class="text-gray-500 mt-1">Try adjusting your search or filter</p>
                    </div>

                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const searchInput = document.getElementById('courseSearch');
                        const facultyFilter = document.getElementById('facultyFilter');
                        const courses = document.querySelectorAll('.course-card');
                        const noMsg = document.getElementById('noCoursesMsg');

                        function filterCourses() {
                            const searchTerm = searchInput.value.toLowerCase();
                            const faculty = facultyFilter.value;
                            let visibleCount = 0;

                            courses.forEach(card => {
                                const title = card.dataset.title;
                                const code = card.dataset.code;
                                const cardFaculty = card.dataset.faculty;

                                const matchesSearch = title.includes(searchTerm) || code.includes(searchTerm);
                                const matchesFaculty = faculty === 'All' || cardFaculty === faculty;

                                if (matchesSearch && matchesFaculty) {
                                    card.style.display = 'block';
                                    visibleCount++;
                                } else {
                                    card.style.display = 'none';
                                }
                            });

                            if (visibleCount === 0) {
                                noMsg.classList.remove('hidden');
                            } else {
                                noMsg.classList.add('hidden');
                            }
                        }

                        searchInput.addEventListener('input', filterCourses);
                        facultyFilter.addEventListener('change', filterCourses);
                    });
                </script>            
            </div>
        </div>
    </main>
</body>
</html>