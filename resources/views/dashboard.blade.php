<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    @if($is_biodata_complete)
                        <!-- Horizontal Layout for AES, RC4, DES -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            
                            <!-- AES Section -->
                            @if($aes)
                                <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow">
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">AES</h2>
                                    <h3 class="text-sm font-semibold">Full Name: {{ $decrypted_aes_fullname }}</h3>
                                    <a href="{{ route('file.download', ['algo' => 'aes', 'type' => 'id_card', 'id' => $aes->id]) }}" class="block mt-2 bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">Download ID Card</a>
                                    <a href="{{ route('file.download', ['algo' => 'aes', 'type' => 'document', 'id' => $aes->id]) }}" class="block mt-2 bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">Download Document</a>
                                    <a href="{{ route('file.download', ['algo' => 'aes', 'type' => 'video', 'id' => $aes->id]) }}" class="block mt-2 bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">Download Video</a>
                                </div>
                            @endif

                            <!-- RC4 Section -->
                            @if($rc4)
                                <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow">
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">RC4</h2>
                                    <h3 class="text-sm font-semibold">Full Name: {{ $decrypted_aes_fullname }}</h3>
                                    <a href="{{ route('file.download', ['algo' => 'rc4', 'type' => 'id_card', 'id' => $rc4->id]) }}" class="block mt-2 bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">Download ID Card</a>
                                    <a href="{{ route('file.download', ['algo' => 'rc4', 'type' => 'document', 'id' => $rc4->id]) }}" class="block mt-2 bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">Download Document</a>
                                    <a href="{{ route('file.download', ['algo' => 'rc4', 'type' => 'video', 'id' => $rc4->id]) }}" class="block mt-2 bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">Download Video</a>
                                </div>
                            @endif

                            <!-- DES Section -->
                            @if($des)
                                <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow">
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">DES</h2>
                                    <h3 class="text-sm font-semibold">Full Name: {{ $decrypted_aes_fullname }}</h3>
                                    <a href="{{ route('file.download', ['algo' => 'des', 'type' => 'id_card', 'id' => $des->id]) }}" class="block mt-2 bg-purple-500 text-white py-2 px-4 rounded hover:bg-purple-600">Download ID Card</a>
                                    <a href="{{ route('file.download', ['algo' => 'des', 'type' => 'document', 'id' => $des->id]) }}" class="block mt-2 bg-purple-500 text-white py-2 px-4 rounded hover:bg-purple-600">Download Document</a>
                                    <a href="{{ route('file.download', ['algo' => 'des', 'type' => 'video', 'id' => $des->id]) }}" class="block mt-2 bg-purple-500 text-white py-2 px-4 rounded hover:bg-purple-600">Download Video</a>
                                </div>
                            @endif
                        
                        </div>
                    @else
                        <div class="flex items-center justify-center h-[80vh]">
                            <h1 class="text-center text-3xl font-bold text-gray-700 dark:text-gray-100">
                                Hi {{ Auth::user()->name }}, please complete your Biodata!
                            </h1>
                        </div>
                    @endif
                    
                    <a href="/sign/{{ Auth::user()->id }}" class="block mt-4 bg-yellow-500 text-white py-2 px-4 rounded hover:bg-yellow-600 text-center">Sign PDF</a>
                    @if(session('error'))
                        <div class="alert alert-danger bg-red-500 text-white p-4 mt-4 rounded-lg text-center" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success bg-green-400 text-white p-4 mt-4 rounded-lg text-center" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
