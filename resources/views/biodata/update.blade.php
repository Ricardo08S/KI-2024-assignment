<x-app-layout>
    <div class="py-12">
        {{-- @php
        $fileEncryptionController = app('App\Http\Controllers\FileEncryptionController');
        @endphp --}}
        <!-- Main modal -->
    <div class="flex justify-center items-center w-full h-modal mx-auto md:h-full">
        <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
            <!-- Modal content -->
            <div class="relative p-4 bg-white rounded-lg shadow sm:p-5">
                <!-- Modal header -->
                <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Update Your Biodata
                    </h3>
                </div>
                <!-- Modal body -->
                <form action="{{ url('/biodata/update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <label for="first_name" class="block mb-2 text-sm font-medium text-gray-900">First Name</label>
                        <input type="text" name="first_name" id="first_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Type First Name" value="{{ old('first_name', $decrypted_first_name) }}" required autocomplete="off">
                    </div>
                
                    <div class="mb-2">
                        <label for="last_name" class="block mb-2 text-sm font-medium text-gray-900">Last Name</label>
                        <input type="text" name="last_name" id="last_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Type Last Name" value="{{ old('last_name', $decrypted_last_name) }}" required autocomplete="off">
                    </div>
                
                    <div class="mb-2">
                        <label for="nik" class="block mb-2 text-sm font-medium text-gray-900">NIK</label>
                        <input type="text" name="nik" id="nik" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Type NIK" value="{{ old('nik', $decrypted_nik) }}" required autocomplete="off">
                    </div>

                    <!-- ID Card Upload -->
                    <div class="mb-2">
                        <label for="dropzone-idCard" class="block mb-2 text-sm font-medium text-gray-900">ID Card</label>
                        <div id="idCard-upload-field" class="flex items-center justify-center w-full" style="display: block;">
                            <label for="dropzone-idCard" class="flex flex-col items-center justify-center w-full h-44 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload ID Card</span> or drag and drop</p>
                                    <p class="text-xs text-gray-500">Image files</p>
                                </div>
                                <input id="dropzone-idCard" name="id_card" type="file" class="hidden" accept="image/*" />
                            </label>
                        </div>
                        <div id="idCard-file-name-wrapper" class="flex items-center bg-gray-100 p-2 rounded-lg mt-2" style="display: none;">
                            <p id="idCard-file-name" class="text-sm text-gray-600"></p>
                            <button type="button" id="idCard-remove-file" class="ml-2 text-red-500 hover:text-red-700 text-lg">&times;</button>
                        </div>
                    </div>

                    <!-- Document Upload -->
                    <div class="mb-2">
                        <label for="dropzone-document" class="block mb-2 text-sm font-medium text-gray-900">Document File</label>
                        <div id="document-upload-field" class="flex items-center justify-center w-full" style="display: block;">
                            <label for="dropzone-document" class="flex flex-col items-center justify-center w-full h-44 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload Document</span> or drag and drop</p>
                                    <p class="text-xs text-gray-500">PDF, DOC/DOCX, or XLS/XLSX</p>
                                </div>
                                <input id="dropzone-document" name="document_file" type="file" class="hidden" accept=".pdf,.doc,.docx,.xls,.xlsx" />
                            </label>
                        </div>
                        <div id="document-file-name-wrapper" class="flex items-center bg-gray-100 p-2 rounded-lg mt-2" style="display: none;">
                            <p id="document-file-name" class="text-sm text-gray-600"></p>
                            <button type="button" id="document-remove-file" class="ml-2 text-red-500 hover:text-red-700 text-lg">&times;</button>
                        </div>
                    </div>

                    <!-- Video Upload -->
                    <div class="mb-2">
                        <label for="dropzone-video" class="block mb-2 text-sm font-medium text-gray-900">Video File</label>
                        <div id="video-upload-field" class="flex items-center justify-center w-full" style="display: block;">
                            <label for="dropzone-video" class="flex flex-col items-center justify-center w-full h-44 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload Video</span> or drag and drop</p>
                                    <p class="text-xs text-gray-500">Video Files</p>
                                </div>
                                <input id="dropzone-video" name="video_file" type="file" class="hidden" accept="video/*" />
                            </label>
                        </div>
                        <div id="video-file-name-wrapper" class="flex items-center bg-gray-100 p-2 rounded-lg mt-2" style="display: none;">
                            <p id="video-file-name" class="text-sm text-gray-600"></p>
                            <button type="button" id="video-remove-file" class="ml-2 text-red-500 hover:text-red-700 text-lg">&times;</button>
                        </div>
                    </div>

                    <button type="submit" class="text-white mt-2.5 ml-auto inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Update
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function resetInputFile(inputElement) {
            inputElement.value = null; // Reset the input file
        }

        document.getElementById('dropzone-idCard').addEventListener('change', function() {
            const fileName = this.files[0].name;
            document.getElementById('idCard-file-name').textContent = fileName;
            document.getElementById('idCard-upload-field').style.display = 'none';
            document.getElementById('idCard-file-name-wrapper').style.display = 'flex';
        });

        document.getElementById('idCard-remove-file').addEventListener('click', function() {
            document.getElementById('idCard-file-name').textContent = '';
            resetInputFile(document.getElementById('dropzone-idCard')); // Reset the input field
            document.getElementById('idCard-upload-field').style.display = 'block';
            document.getElementById('idCard-file-name-wrapper').style.display = 'none';
        });

        document.getElementById('dropzone-document').addEventListener('change', function() {
            const fileName = this.files[0].name;
            document.getElementById('document-file-name').textContent = fileName;
            document.getElementById('document-upload-field').style.display = 'none';
            document.getElementById('document-file-name-wrapper').style.display = 'flex';
        });

        document.getElementById('document-remove-file').addEventListener('click', function() {
            document.getElementById('document-file-name').textContent = '';
            resetInputFile(document.getElementById('dropzone-document')); // Reset the input field
            document.getElementById('document-upload-field').style.display = 'block';
            document.getElementById('document-file-name-wrapper').style.display = 'none';
        });

        document.getElementById('dropzone-video').addEventListener('change', function() {
            const fileName = this.files[0].name;
            document.getElementById('video-file-name').textContent = fileName;
            document.getElementById('video-upload-field').style.display = 'none';
            document.getElementById('video-file-name-wrapper').style.display = 'flex';
        });

        document.getElementById('video-remove-file').addEventListener('click', function() {
            document.getElementById('video-file-name').textContent = '';
            resetInputFile(document.getElementById('dropzone-video')); // Reset the input field
            document.getElementById('video-upload-field').style.display = 'block';
            document.getElementById('video-file-name-wrapper').style.display = 'none';
        });
    </script>
</x-app-layout>
