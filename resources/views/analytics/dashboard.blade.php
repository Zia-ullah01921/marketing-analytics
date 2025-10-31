<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Active Users - Google Analytics</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-4xl w-full">
            
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Google Analytics</h1>
                    <p class="text-sm text-gray-500">Real-time Dashboard</p>
                </div>
                @if($status === 'success')
                    <span class="flex items-center text-sm font-medium text-green-600">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                        Live
                    </span>
                @else
                    <span class="flex items-center text-sm font-medium text-red-600">
                        <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                        Offline
                    </span>
                @endif
            </div>

            <!-- Main Display -->
            <div class="text-center mb-8">
                <div class="relative inline-block mb-6">
                    <div class="w-24 h-24 bg-gradient-to-br from-green-100 to-green-200 rounded-full flex items-center justify-center shadow-lg">
                        <span class="text-5xl">👥</span>
                    </div>
                    @if($status === 'success' && $activeUsers > 0)
                        <div class="absolute -top-1 -right-1 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <span class="text-white text-xs font-bold">{{ $activeUsers }}</span>
                        </div>
                    @endif
                </div>
                
                <h2 class="text-xl font-bold text-gray-700 mb-2">Active Users Right Now</h2>
                
                <!-- Active Users Count -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8 mb-6">
                    <div class="text-8xl font-bold {{ $activeUsers > 0 ? 'text-green-600' : 'text-gray-300' }} mb-2">
                        {{ $activeUsers }}
                    </div>
                    <p class="text-gray-600 font-medium">
                        {{ $activeUsers === 1 ? 'visitor' : 'visitors' }} online
                    </p>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                
                <!-- Real-time Active Users by Location -->
                @if($status === 'success' && !empty($activeUsersData))
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Live Users by Location</h3>
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <div class="space-y-3">
                            @foreach($activeUsersData as $data)
                            <div class="flex justify-between items-center bg-white rounded-lg p-4 shadow-sm">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $data['country'] }}, {{ $data['city'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $data['device'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-blue-600">{{ $data['users'] }}</p>
                                    <p class="text-xs text-gray-500">users</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Page Views by Page Title -->
                @if($status === 'success' && !empty($pageViewsData))
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Top Pages (Last 7 Days)</h3>
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <div class="space-y-3">
                            @foreach($pageViewsData as $data)
                            <div class="flex justify-between items-center bg-white rounded-lg p-4 shadow-sm">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800">{{ $data['page_title'] }}</p>
                                </div>
                                <div class="text-right ml-4">
                                    <p class="text-2xl font-bold text-purple-600">{{ $data['views'] }}</p>
                                    <p class="text-xs text-gray-500">views</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Error Display -->
            @if(isset($error))
                <div class="bg-red-50 border-l-4 border-red-500 p-5 mb-6 rounded-r-lg">
                    <div class="flex items-start">
                        <span class="text-2xl mr-3">⚠️</span>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-red-800 mb-2">Connection Error</p>
                            <p class="text-xs text-red-700 mb-3 break-words leading-relaxed">{{ $error }}</p>
                            
                            <div class="bg-red-100 rounded p-3 text-xs text-red-600">
                                <p class="mb-1"><strong>Property ID:</strong> {{ $propertyId }}</p>
                                @if(isset($debug))
                                    <p class="mb-1"><strong>File:</strong> {{ basename($debug['file']) }}</p>
                                    <p><strong>Line:</strong> {{ $debug['line'] }}</p>
                                @endif
                            </div>
                            
                            <div class="mt-4 text-xs text-gray-600">
                                <p class="font-medium mb-1">Troubleshooting:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Check service account has Viewer access</li>
                                    <li>Verify Property ID is correct</li>
                                    <li>Ensure JSON file exists and is valid</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Info Panel -->
            <div class="border-t border-gray-200 pt-6">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-1">Last Updated</p>
                        <p class="font-mono text-sm font-bold text-gray-800">{{ $timestamp }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-1">Property ID</p>
                        <p class="font-mono text-sm font-bold text-gray-800">{{ $propertyId }}</p>
                    </div>
                </div>
                
                <!-- Progress Bar -->
                <div class="mb-4">
                    <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                        <div id="progressBar" class="bg-gradient-to-r from-blue-500 via-blue-600 to-purple-600 h-2 rounded-full transition-all duration-1000" style="width: 0%"></div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <p class="text-xs text-gray-500">
                        Auto-refresh in <span id="countdown" class="font-bold text-blue-600">30</span>s
                    </p>
                    <button onclick="location.reload()" class="text-xs font-medium text-blue-600 hover:text-blue-800 transition-colors px-4 py-2 rounded-lg hover:bg-blue-50">
                        🔄 Refresh Now
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let seconds = 30;
        const progressBar = document.getElementById('progressBar');
        const countdown = document.getElementById('countdown');
        
        const interval = setInterval(() => {
            seconds--;
            countdown.textContent = seconds;
            progressBar.style.width = ((30 - seconds) / 30 * 100) + '%';
            
            if (seconds === 0) {
                location.reload();
            }
        }, 1000);
    </script>
</body>
</html>