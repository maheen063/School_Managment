<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter font from Google Fonts -->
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
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <!-- Main Container -->
    <div id="app" class="bg-white rounded-lg shadow-xl p-8 w-full max-w-4xl transition-all duration-300 ease-in-out">
        <header class="flex justify-between items-center mb-8 pb-4 border-b border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800">Teacher Dashboard</h1>
            <!-- In a real Laravel app, this would be a form for logout -->
            <button onclick="window.location.href='/'"
                    class="bg-red-500 text-white px-4 py-2 rounded-md font-semibold hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                Logout
            </button>
        </header>

        <!-- Teacher-specific content areas -->
        <div id="teacher-dashboard-content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Assign Marks -->
                <div class="bg-yellow-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-medium text-yellow-800 mb-3">Assign Marks</h3>
                    <form class="space-y-4">
                        <div>
                            <label for="student-name" class="block text-sm font-medium text-gray-700 mb-1">Student Name</label>
                            <input type="text" id="student-name" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label for="test-name" class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
                            <input type="text" id="test-name" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label for="score" class="block text-sm font-medium text-gray-700 mb-1">Score</label>
                            <input type="number" id="score" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <button type="submit" class="w-full bg-yellow-600 text-white py-2 rounded-md font-semibold hover:bg-yellow-700">Submit Marks</button>
                    </form>
                    <p class="text-sm text-gray-600 mt-4">
                        <!-- In a real Laravel app, this form would submit to a PHP endpoint. -->
                        <!-- Example: <form action="/teacher/assign-marks" method="POST"> -->
                        <!-- @csrf (for Laravel CSRF protection) -->
                    </p>
                </div>
                <!-- View Classes -->
                <div class="bg-green-50 p-6 rounded-lg shadow-md col-span-full">
                    <h3 class="text-xl font-medium text-green-800 mb-3">Your Timetable</h3>
                    <table class="min-w-full bg-white rounded-md overflow-hidden shadow-sm">
                        <thead>
                            <tr class="bg-green-100 text-green-800 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Day</th>
                                <th class="py-3 px-6 text-left">Time</th>
                                <th class="py-3 px-6 text-left">Subject</th>
                                <th class="py-3 px-6 text-left">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 text-sm font-light">
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-left whitespace-nowrap">Monday</td>
                                <td class="py-3 px-6 text-left">9:00 - 10:00 AM</td>
                                <td class="py-3 px-6 text-left">Mathematics</td>
                                <td class="py-3 px-6 text-left">Grade 7</td>
                            </tr>
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-left whitespace-nowrap">Monday</td>
                                <td class="py-3 px-6 text-left">10:00 - 11:00 AM</td>
                                <td class="py-3 px-6 text-left">Physics</td>
                                <td class="py-3 px-6 text-left">Grade 6</td>
                            </tr>
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-left whitespace-nowrap">Tuesday</td>
                                <td class="py-3 px-6 text-left">9:00 - 10:00 AM</td>
                                <td class="py-3 px-6 text-left">Physics</td>
                                <td class="py-3 px-6 text-left">Grade 10</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>