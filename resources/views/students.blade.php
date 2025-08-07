<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Light gray background */
        }
        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #e0e0e0;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #a0a0a0;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #808080;
        }
        .timetable-container {
            width: 100%;
            margin: 2rem auto;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <!-- Main Container -->
    <div id="app" class="bg-white rounded-lg shadow-xl p-8 w-full transition-all duration-300 ease-in-out">
        <header class="flex justify-between items-center mb-8 pb-4 border-b border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800">Student Dashboard</h1>
            <button onclick="window.location.href='/'"
                    class="bg-red-500 text-white px-4 py-2 rounded-md font-semibold hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                Logout
            </button>
        </header>

        <!-- Student-specific content areas -->
        <div id="student-dashboard-content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Upcoming Homework -->
                <div class="bg-blue-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-medium text-blue-800 mb-3">Upcoming Homework</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2"></path></svg>Math Assignment - Due: 2025-08-05</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2"></path></svg>Science Project - Due: 2025-08-10</li>
                    </ul>
                </div>

                <!-- Upcoming Tests -->
                <div class="bg-red-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-medium text-red-800 mb-3">Upcoming Tests</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2"></path></svg>History Midterm - Date: 2025-08-15</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2"></path></svg>English Quiz - Date: 2025-08-20</li>
                    </ul>
                </div>
            </div>
            
            <!-- Timetable Card -->
            <div class="col-span-full">
                <div class="timetable-container w-full bg-white shadow-xl rounded-lg overflow-hidden">
                    <h1 class="text-3xl md:text-4xl font-bold text-center py-6 px-4 bg-blue-600 text-white">Class Timetable</h1>
                    <div class="p-4 md:p-8 overflow-x-auto">
                        <table class="min-w-full table-auto border-collapse">
                            <thead>
                                <tr class="bg-blue-200 text-gray-700">
                                    <th class="p-4 border border-blue-300 text-left font-semibold">Time</th>
                                    <th class="p-4 border border-blue-300 font-semibold">Mon</th>
                                    <th class="p-4 border border-blue-300 font-semibold">Tue</th>
                                    <th class="p-4 border border-blue-300 font-semibold">Wed</th>
                                    <th class="p-4 border border-blue-300 font-semibold">Thu</th>
                                    <th class="p-4 border border-blue-300 font-semibold">Fri</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50">8:10-8:50</td>
                                    <td class="p-4 border border-blue-300 text-center">MATH</td>
                                    <td class="p-4 border border-blue-300 text-center">GS</td>
                                    <td class="p-4 border border-blue-300 text-center">PS</td>
                                    <td class="p-4 border border-blue-300 text-center">ENG</td>
                                    <td class="p-4 border border-blue-300 text-center">MATH</td>
                                </tr>

                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50">8:50-9:30</td>
                                    <td class="p-4 border border-blue-300 text-center">URDU</td>
                                    <td class="p-4 border border-blue-300 text-center">LIBRARY</td>
                                    <td class="p-4 border border-blue-300 text-center">ART</td>
                                    <td class="p-4 border border-blue-300 text-center">PS</td>
                                    <td class="p-4 border border-blue-300 text-center">URDU</td>
                                </tr>

                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50">9:30-10:10</td>
                                    <td class="p-4 border border-blue-300 text-center">ISL</td>
                                    <td class="p-4 border border-blue-300 text-center">ENG</td>
                                    <td class="p-4 border border-blue-300 text-center">ART</td>
                                    <td class="p-4 border border-blue-300 text-center">MATH</td>
                                    <td class="p-4 border border-blue-300 text-center">LIBRARY</td>
                                </tr>

                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50">10:10-10:50</td>
                                    <td class="p-4 border border-blue-300 text-center">GS</td>
                                    <td class="p-4 border border-blue-300 text-center">PT</td>
                                    <td class="p-4 border border-blue-300 text-center">COMP</td>
                                    <td class="p-4 border border-blue-300 text-center">MATH</td>
                                    <td class="p-4 border border-blue-300 text-center">ENG</td>
                                </tr>

                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50 text-center font-bold" colspan="6">10:50-11:20 Break</td>
                                </tr>
                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50">11:20-12:00</td>
                                    <td class="p-4 border border-blue-300 text-center">E</td>
                                    <td class="p-4 border border-blue-300 text-center">GS</td>
                                    <td class="p-4 border border-blue-300 text-center">URDU</td>
                                    <td class="p-4 border border-blue-300 text-center">ISL</td>
                                    <td class="p-4 border border-blue-300 text-center">PS</td>
                                </tr>

                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50">12:00-12:40</td>
                                    <td class="p-4 border border-blue-300 text-center">ENG</td>
                                    <td class="p-4 border border-blue-300 text-center">URDU</td>
                                    <td class="p-4 border border-blue-300 text-center">ENG</td>
                                    <td class="p-4 border border-blue-300 text-center">URDU</td>
                                    <td class="p-4 border border-blue-300 text-center">SOCIETY</td>
                                </tr>

                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50">12:40-13:15</td>
                                    <td class="p-4 border border-blue-300 text-center">COMP</td>
                                    <td class="p-4 border border-blue-300 text-center">ISL</td>
                                    <td class="p-4 border border-blue-300 text-center">MATH</td>
                                    <td class="p-4 border border-blue-300 text-center">GS</td>
                                    <td class="p-4 border border-blue-300 text-center">SOCIETY</td>
                                </tr>

                                <tr>
                                    <td class="p-4 border border-blue-300 font-medium bg-blue-50">13:15-13:50</td>
                                    <td class="p-4 border border-blue-300 text-center">PS</td>
                                    <td class="p-4 border border-blue-300 text-center">M</td>
                                    <td class="p-4 border border-blue-300 text-center">M</td>
                                    <td class="p-4 border border-blue-300 text-center">SP</td>
                                    <td class="p-4 border border-blue-300 text-center">(Packup)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Syllabus -->
            <div class="bg-purple-50 p-6 rounded-lg shadow-md col-span-full">
                <h3 class="text-xl font-medium text-purple-800 mb-3">Course Syllabus</h3>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg><a href="https://drive.google.com/file/d/1Vu_BzQNROSBiZHXoamISb6zSpxNjgAax/view?usp=sharing" class="text-purple-700 hover:underline" target="_blank">Second Term Syllabus (PDF)</a></li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
