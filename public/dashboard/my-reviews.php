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
                <!-- Main Content -->
                <div class="">
                    <!-- Header & Stats -->
                    <div class="mb-10">
                        <h1 class="text-3xl font-bold text-[#c4372ffd] mb-2">My Reviews</h1>
                        <p class="text-gray-500 mb-8">Track and manage your feedback history</p>

                        <!-- Stats Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Stat Card 1 -->
                            <div class="bg-gradient-to-br from-[#c4372ffd] to-[#e65a50] rounded-2xl p-6 text-white shadow-lg shadow-red-200 transform hover:scale-[1.02] transition-transform">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-red-100 text-sm font-medium">Total Reviews</p>
                                        <h3 class="text-3xl font-bold">24</h3>
                                    </div>
                                </div>
                            </div>

                            <!-- Stat Card 2 -->
                            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm font-medium">Avg. Given Rating</p>
                                        <h3 class="text-3xl font-bold text-gray-800">4.2</h3>
                                    </div>
                                </div>
                            </div>

                            <!-- Stat Card 3 -->
                            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm font-medium">Helpfulness Impact</p>
                                        <h3 class="text-3xl font-bold text-gray-800">856</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs & Filters -->
                    <div class="bg-gray-50 p-1.5 rounded-xl inline-flex mb-8">
                        <button class="px-6 py-2.5 rounded-lg text-sm font-semibold transition-all shadow-sm bg-white text-[#c4372ffd]"
                                onclick="switchTab('published', this)">
                            Published
                        </button>
                        <button class="px-6 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 transition-all hover:bg-white/50"
                                onclick="switchTab('pending', this)">
                            Pending
                        </button>
                        <button class="px-6 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 transition-all hover:bg-white/50"
                                onclick="switchTab('drafts', this)">
                            Drafts
                        </button>
                    </div>

                    <!-- Reviews Content -->
                    <div id="reviews-container" class="space-y-6">
                        <!-- Content injected via JS for now (mock) -->
                    </div>

                </div>

                <script>
                    // Mock Data
                    const reviews = {
                        published: [
                            {
                                course: "CSC 401 - Advanced Software Engineering",
                                rating: 5,
                                date: "Jan 12, 2026",
                                content: "This course was absolutely practical. The project-based approach really helped me understand design patterns better. Highly recommended for anyone wanting to be a serious dev.",
                                helpful: 124
                            },
                            {
                                course: "MTH 201 - Mathematical Logic",
                                rating: 4,
                                date: "Dec 05, 2025",
                                content: "Tough course but fair. The lecturer, Dr. Adebayo, explains concepts clearly. Just make sure you solve the past questions.",
                                helpful: 45
                            }
                        ],
                        pending: [
                            {
                                course: "GST 101 - Use of English",
                                rating: 3,
                                date: "Jan 25, 2026",
                                content: "A bit repetitive but necessary. The textbook needs an update though.",
                                helpful: 0
                            }
                        ],
                        drafts: [
                            {
                                course: "PHY 102 - General Physics II",
                                rating: 0,
                                date: "Last edited 2 days ago",
                                content: "The practical sessions were...",
                                helpful: 0
                            }
                        ]
                    };

                    function renderReviews(type) {
                        const container = document.getElementById('reviews-container');
                        const data = reviews[type];
                        
                        if (!data || data.length === 0) {
                            container.innerHTML = `
                                <div class="text-center py-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                                    <p class="text-gray-400">No reviews found in this category.</p>
                                </div>
                            `;
                            return;
                        }

                        container.innerHTML = data.map(review => `
                            <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="font-bold text-lg text-gray-800">${review.course}</h3>
                                        <div class="flex items-center gap-2 mt-1">
                                            <div class="flex text-yellow-400">
                                                ${'★'.repeat(review.rating)}${'☆'.repeat(5-review.rating)}
                                            </div>
                                            <span class="text-xs text-gray-400">• ${review.date}</span>
                                        </div>
                                    </div>
                                    ${type === 'published' ? `
                                    <div class="flex items-center gap-1.5 text-green-600 bg-green-50 px-3 py-1 rounded-full text-xs font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Live
                                    </div>` : ''}
                                    ${type === 'pending' ? `
                                    <div class="flex items-center gap-1.5 text-yellow-600 bg-yellow-50 px-3 py-1 rounded-full text-xs font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Pending
                                    </div>` : ''}
                                    ${type === 'drafts' ? `
                                    <button class="text-sm font-semibold text-[#c4372ffd] hover:underline">Resume</button>
                                    ` : ''}
                                </div>
                                <p class="text-gray-600 leading-relaxed">${review.content}</p>
                                ${type === 'published' ? `
                                <div class="mt-4 flex items-center text-sm text-gray-400 border-t pt-4 border-gray-50">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                                    <span>${review.helpful} people found this helpful</span>
                                </div>` : ''}
                            </div>
                        `).join('');
                    }

                    function switchTab(type, btn) {
                        // Reset all buttons
                        const buttons = btn.parentElement.querySelectorAll('button');
                        buttons.forEach(b => {
                            b.className = "px-6 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 transition-all hover:bg-white/50";
                        });

                        // Set active button
                        btn.className = "px-6 py-2.5 rounded-lg text-sm font-semibold transition-all shadow-sm bg-white text-[#c4372ffd]";

                        // Render content
                        renderReviews(type);
                    }

                    // Init
                    document.addEventListener('DOMContentLoaded', () => {
                        renderReviews('published');
                    });
                </script>            
            </div>
        </div>
    </main>
</body>
</html>