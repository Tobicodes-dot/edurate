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
                    <!-- Title & Header -->
                    <div class="mb-8">
                        <h1 class="text-3xl font-bold text-[#c4372ffd]">Submit Feedback</h1>
                        <p class="text-gray-500 mt-1">Help others by sharing your experience in your courses.</p>
                    </div>

                    <!-- Feedback Form Card -->
                    <div class="bg-white border border-gray-100 rounded-2xl p-8 md:p-12 shadow-sm hover:shadow-md transition-all duration-300 max-w-4xl mx-auto">
                        <form id="feedbackForm" class="space-y-8">
                            
                            <!-- Course Selection Row -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Faculty -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Select Faculty</label>
                                    <div class="relative">
                                        <select id="facultySelect" required
                                            class="appearance-none w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#c4372ffd] focus:border-transparent outline-none bg-white cursor-pointer transition-shadow text-gray-600 font-medium">
                                            <option value="" disabled selected>Choose Faculty</option>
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

                                <!-- Course -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Select Course</label>
                                    <div class="relative">
                                        <select id="courseSelect" required disabled
                                            class="appearance-none w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#c4372ffd] focus:border-transparent outline-none bg-white cursor-pointer transition-shadow text-gray-600 font-medium disabled:opacity-50 disabled:bg-gray-50">
                                            <option value="" disabled selected>Select Course</option>
                                        </select>
                                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Detailed Review -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Detailed Narrative</label>
                                <textarea name="review" rows="6" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#c4372ffd] focus:border-transparent outline-none transition-shadow text-gray-600 resize-none h-40"
                                    placeholder="Provide a more detailed explanation of your experience..."></textarea>
                            </div>

                            <!-- Action Button -->
                            <div class="pt-4 flex flex-col md:flex-row items-center justify-between gap-6 overflow-hidden">
                                <p class="text-xs text-gray-400 font-medium italic order-2 md:order-1">
                                    All submissions are anonymous and securely stored.
                                </p>
                                <button type="submit"
                                    class="w-full md:w-auto px-10 py-3.5 bg-[#c4372ffd] text-white font-bold rounded-xl hover:bg-[#a32b24] transition-all duration-300 shadow-lg shadow-red-100 hover:shadow-red-200 active:scale-95 order-1 md:order-2 flex items-center justify-center gap-2">
                                    <span>Submit Feedback</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                    const courseData = {
                        "Engineering": ["CSC 401 - Advanced Software Engineering", "EEE 305 - Digital Logic Design"],
                        "Science": ["MTH 201 - Mathematical Logic", "PHY 102 - General Physics II"],
                        "Arts": ["GST 101 - Use of English"],
                        "Business": ["BUS 204 - Principles of Management"]
                    };

                    const facultySelect = document.getElementById('facultySelect');
                    const courseSelect = document.getElementById('courseSelect');
                    const feedbackForm = document.getElementById('feedbackForm');

                    facultySelect.addEventListener('change', () => {
                        const courses = courseData[facultySelect.value] || [];
                        courseSelect.innerHTML = '<option value="" disabled selected>Select Course</option>';
                        courses.forEach(c => {
                            const option = document.createElement('option');
                            option.value = c;
                            option.textContent = c;
                            courseSelect.appendChild(option);
                        });
                        courseSelect.disabled = courses.length === 0;
                    });

                    feedbackForm.addEventListener('submit', (e) => {
                        e.preventDefault();
                        const btn = feedbackForm.querySelector('button[type="submit"]');
                        btn.disabled = true;
                        btn.classList.add('opacity-70');
                        btn.innerHTML = '<span>Processing...</span>';
                        
                        setTimeout(() => {
                            alert('Thank you for your feedback! It has been submitted anonymously.');
                            feedbackForm.reset();
                            courseSelect.disabled = true;
                            btn.disabled = false;
                            btn.classList.remove('opacity-70');
                            btn.innerHTML = '<span>Submit Feedback</span><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>';
                        }, 1500);
                    });
                </script>
        </div>
    </main>
</body>
</html>