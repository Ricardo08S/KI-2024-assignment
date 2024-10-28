<x-app-layout>

    @php
        $FileEncryptionController = app('App\Http\Controllers\FileEncryptionController');
    @endphp
    <div class="py-12">
        <div class="container mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-5" style="margin-top: 30px">
                <h1 class="text-3xl font-bold mb-4">{{$user->name}}'s First Name</h1>
            </div>

            <!-- Card Container with Shadow and Rounded Corners -->
            <div id="mycard" class="bg-white shadow-lg rounded-lg p-8 max-w-4xl mx-auto">

                <!-- User Information Header -->
                <div class="border-b border-gray-200 mb-6 pb-4 text-center">
                    <h2 class="text-lg font-semibold text-gray-700">Request Data for: First Name</h2>
                </div>

                <!-- Decryption Key Input Section -->
                <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                    <label class="block font-bold mb-2 text-lg">Decrypt Key from Your Email</label>
                    <textarea id="encsymkey" rows="4" class="w-full border rounded-lg p-3 mb-4"
                        placeholder="Enter the key from your email"></textarea>
                    <button id="submitButton1"
                        class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600">Submit</button>
                </div>

                <!-- Symmetric Key Output Section -->
                <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                    <label class="block font-bold mb-2 text-lg">Here is Your Symmetric Key</label>
                    <textarea id="outputTextarea" class="w-full border rounded-lg p-3" rows="2" readonly></textarea>
                </div>

                <!-- Symmetric Key Verification Section -->
                <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                    <label class="block font-bold mb-2 text-lg">Symmetric Key</label>
                    <textarea id="symkey" rows="4" class="w-full border rounded-lg p-3 mb-4" placeholder="Enter the symmetric key"></textarea>
                    <button id="submitButton2"
                        class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600">Verify</button>
                </div>

                <!-- Request Data Button Section -->
                <form action="/data/firstname/{{$user->id}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6 p-4 bg-gray-100 rounded-lg text-center">
                        <p class="font-bold mb-4 text-lg">Not requested yet?</p>
                        <button class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600"
                            type="submit">Request</button>
                    </div>
                </form>

                <!-- Decrypted Data Display Section -->
                <div id="hiddendata" class="p-4 bg-gray-100 rounded-lg visually-hidden">
                    <label class="block font-bold mb-2 text-lg">Here is SampleUser's First Name</label>
                    <p class="text-muted">[Decrypted First Name Data Here]</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.getElementById('submitButton1').addEventListener('click', function() {
        var inputValue = document.getElementById('encsymkey').value;

        if (inputValue.trim() !== '') {
            // Simulasi respons dekripsi tanpa backend
            document.getElementById('outputTextarea').value = "Decrypted Symmetric Key";
        }
    });

    document.getElementById('submitButton2').addEventListener('click', function() {
        var inputValue = document.getElementById('symkey').value;
        var simulatedKey = "Decrypted Symmetric Key";
        var hiddenDataDiv = document.getElementById('hiddendata');

        // Simulasi verifikasi kunci simetris tanpa backend
        if (inputValue === simulatedKey) {
            hiddenDataDiv.classList.remove('visually-hidden');
        } else {
            hiddenDataDiv.classList.add('visually-hidden');
        }
    });
</script>
