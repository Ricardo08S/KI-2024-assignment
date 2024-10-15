<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Horizontal Layout for AES, RC4, DES -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        
                        <!-- AES Section -->
                        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">AES</h2>
                            <h3 class="text-sm font-semibold">Full Name: {{ Auth::user()->name }}</h3>
                            <a href="#" class="block mt-2 bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">Download ID Card</a>
                            <a href="#" class="block mt-2 bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">Download Document</a>
                            <a href="#" class="block mt-2 bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">Download Video</a>
                        </div>

                        <!-- RC4 Section -->
                        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">RC4</h2>
                            <h3 class="text-sm font-semibold">Full Name: {{ Auth::user()->name }}</h3>
                            <a href="#" class="block mt-2 bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">Download ID Card</a>
                            <a href="#" class="block mt-2 bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">Download Document</a>
                            <a href="#" class="block mt-2 bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">Download Video</a>
                        </div>

                        <!-- DES Section -->
                        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">DES</h2>
                            <h3 class="text-sm font-semibold">Full Name: {{ Auth::user()->name }}</h3>
                            <a href="#" class="block mt-2 bg-purple-500 text-white py-2 px-4 rounded hover:bg-purple-600">Download ID Card</a>
                            <a href="#" class="block mt-2 bg-purple-500 text-white py-2 px-4 rounded hover:bg-purple-600">Download Document</a>
                            <a href="#" class="block mt-2 bg-purple-500 text-white py-2 px-4 rounded hover:bg-purple-600">Download Video</a>
                        </div>
                    
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    
        <h1 class="text-center display-5 fw-bold" style="margin-top: 100px">Hi {{ Auth::user()->name }}, please complete your Biodata !</h1>
   
</x-app-layout>
