<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Dashboard</title>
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
            <h1 class="text-3xl font-bold text-gray-800">Management Dashboard</h1>
            <!-- In a real Laravel app, this would be a form for logout -->
            <button onclick="window.location.href='/'"
                    class="bg-red-500 text-white px-4 py-2 rounded-md font-semibold hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                Logout
            </button>
        </header>

        <!-- Management-specific content areas -->
        <div id="management-dashboard-content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Manage Timetables -->
                <div class="bg-teal-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-medium text-teal-800 mb-3">Manage Timetables</h3>
                    <form class="space-y-4">
                        <div>
                            <label for="class-name" class="block text-sm font-medium text-gray-700 mb-1">Class Name</label>
                            <input type="text" id="class-name" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label for="day" class="block text-sm font-medium text-gray-700 mb-1">Day</label>
                            <select id="day" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option>Monday</option>
                                <option>Tuesday</option>
                                <option>Wednesday</option>
                            </select>
                        </div>
                        <div>
                            <label for="time" class="block text-sm font-medium text-gray-700 mb-1">Time</label>
                            <input type="time" id="time" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <button type="submit" class="w-full bg-teal-600 text-white py-2 rounded-md font-semibold hover:bg-teal-700">Update Timetable</button>
                    </form>
                </div>
                <!-- Organize Events -->
                <div class="bg-pink-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-medium text-pink-800 mb-3">Organize Events</h3>
                    <form class="space-y-4">
                        <div>
                            <label for="event-title" class="block text-sm font-medium text-gray-700 mb-1">Event Title</label>
                            <input type="text" id="event-title" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label for="event-date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                            <input type="date" id="event-date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <button type="submit" class="w-full bg-pink-600 text-white py-2 rounded-md font-semibold hover:bg-pink-700">Create Event</button>
                    </form>
                </div>
                <!-- Assign Teachers / Set Syllabus -->
                <div class="bg-orange-50 p-6 rounded-lg shadow-md col-span-full">
                    <h3 class="text-xl font-medium text-orange-800 mb-3">Assign Teachers / Set Syllabus</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-lg font-medium text-orange-700 mb-2">Assign Teacher</h4>
                            <form class="space-y-3">
                                <div>
                                    <label for="assign-teacher-class" class="block text-sm font-medium text-gray-700 mb-1">Class</label>
                                    <input type="text" id="assign-teacher-class" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                </div>
                                <div>
                                    <label for="assign-teacher-name" class="block text-sm font-medium text-gray-700 mb-1">Teacher</label>
                                    <input type="text" id="assign-teacher-name" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                </div>
                                <button type="submit" class="w-full bg-orange-600 text-white py-2 rounded-md font-semibold hover:bg-orange-700">Assign</button>
                            </form>
                        </div>
                        <div>
                            <h4 class="text-lg font-medium text-orange-700 mb-2">Set Syllabus</h4>
                            <form class="space-y-3">
                                <div>
                                    <label for="syllabus-subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                                    <input type="text" id="syllabus-subject" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                </div>
                                <div>
                                    <label for="syllabus-file" class="block text-sm font-medium text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">Upload File</label>
                                    <input type="file" id="syllabus-file" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                                <button type="submit" class="w-full bg-orange-600 text-white py-2 rounded-md font-semibold hover:bg-orange-700">Upload Syllabus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>