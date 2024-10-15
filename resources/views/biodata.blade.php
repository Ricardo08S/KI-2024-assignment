<x-app-layout>
    <div class="py-12">
        {{-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg relative">
                <button onclick="document.getElementById('logged-in-message').style.display='none'" class="absolute top-2 right-2 text-green-500 hover:text-green-700">
                    &times;
                </button>
        
                <div id="logged-in-message" class="p-6 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300 rounded-lg">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
        
        <script>
            // Automatically hide the pop-up after 5 seconds
            setTimeout(function() {
                document.getElementById('logged-in-message').style.display = 'none';
            }, 2000);
        </script> --}}

    
    <!-- Main modal -->
    <div class="flex justify-center items-center w-full h-modal mx-auto md:h-full">
        <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
            <!-- Modal content -->
            <div class="relative p-4 bg-white rounded-lg shadow sm:p-5">
                <!-- Modal header -->
                <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Complete Your Profile
                    </h3>
                </div>
                <!-- Modal body -->
                <form action="#">
                    <div class="">
                        <div class="mb-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">First Name</label>
                            <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Type First Name" required="" autocomplete="off">
                        </div>
                        <div class="mb-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Last Name</label>
                            <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Type Last Name" required="" autocomplete="off">
                        </div>
                        <div class="mb-2">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">NIK</label>
                            <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Type NIK" required="" autocomplete="off">
                        </div>
                        <div class="mb-2">
                            <label for="dropzone-idCard" class="block mb-2 text-sm font-medium text-gray-900">ID Card</label>
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-idCard" class="flex flex-col items-center justify-center w-full h-44 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload ID Card</span> or drag and drop</p>
                                        <p class="text-xs text-gray-500">Image files</p>
                                    </div>
                                    <input id="dropzone-idCard" type="file" class="hidden" accept="image/*" />
                                </label>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label for="dropzone-document" class="block mb-2 text-sm font-medium text-gray-900">Document File</label>
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-document" class="flex flex-col items-center justify-center w-full h-44 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                        <p class="text-xs text-gray-500">PDF, DOC/DOCX, or XLS/XLSX </p>
                                    </div>
                                    <input id="dropzone-document" type="file" class="hidden" accept=".pdf,.doc,.docx,.xls,.xlsx" />
                                </label>
                            </div> 
                        </div>
                        <div class="mb-2">
                            <label for="dropzone-video" class="block mb-2 text-sm font-medium text-gray-900">Video File</label>
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-video" class="flex flex-col items-center justify-center w-full h-44 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                        <p class="text-xs text-gray-500">Video Files </p>
                                    </div>
                                    <input id="dropzone-video" type="file" class="hidden" accept="video/*" />
                                </label>
                            </div> 
                        </div>
                    </div>
                    <button type="submit" class="text-white mt-2.5 ml-auto inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        {{-- <svg class="mr-1 -ml-1 w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg> --}}
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
