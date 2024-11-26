<x-app-layout>
    @php
    $mailController = app('App\Http\Controllers\MailController');
@endphp
    <div class="py-12">
        <div class="container mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-5" style="margin-top: 30px">
                <h1 class="text-3xl font-bold mb-4">{{$user->name}}'s Document</h1>
            </div>

            <!-- Card Container with Shadow and Rounded Corners -->
            <div id="mycard" class="bg-white shadow-lg rounded-lg p-8 max-w-4xl mx-auto">
                
                <!-- User Information Header -->
                <div class="border-b border-gray-200 mb-6 pb-4 text-center">
                    <h2 class="text-lg font-semibold text-gray-700">Request Data for: Document</h2>
                </div>

                <!-- Decryption Key Input Section -->
                <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                    <label class="block font-bold mb-2 text-lg">Decrypt Key from Your Email</label>
                    <textarea id="encsymkey" name="encsymkey" rows="4" class="w-full border rounded-lg p-3 mb-4" placeholder="Enter the key from your email" value=""></textarea>

                    <button id="submitButton1" class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600">Submit</button>
                
                    <label class="block font-bold mb-2 text-lg">Decrypt IV Key from Your Email</label>
                    <textarea id="encivkey" name="encivkey" rows="4" class="w-full border rounded-lg p-3 mb-4" placeholder="Enter the IV key from your email" value=""></textarea>
   
                    <button id="submitButtonIV" class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600">Submit</button>
                    
                </div>

                <!-- Symmetric Key Output Section -->
                <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                    <label class="block font-bold mb-2 text-lg">Here is Your Symmetric Key</label>
                    <textarea id="outputTextarea" class="w-full border rounded-lg p-3 form-control" rows="2" readonly></textarea>
                </div>

                <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                    <label class="block font-bold mb-2 text-lg">Here is Your Decrypted IV Key</label>
                    <textarea id="outputIvTextarea" class="w-full border rounded-lg p-3 form-control" rows="2" readonly></textarea>
                </div>

                <!-- Symmetric Key Verification Section -->
                <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                    <label class="block font-bold mb-2 text-lg">Symmetric Key</label>
                    <textarea id="symkey" rows="4" class="w-full border rounded-lg p-3 mb-4" placeholder="Enter the symmetric key"></textarea>
                    <input type="hidden" class="form-control" id="realsymkey" value="{{$aesuser->key}}">

                    <label class="block font-bold mb-2 text-lg">IV Key</label>
                    <textarea id="ivkey" rows="4" class="w-full border rounded-lg p-3 mb-4" placeholder="Enter the iv key"></textarea>
                    <input type="hidden" class="form-control" id="realivkey" value="{{$aesuser->iv}}">

                    <button id="submitButton2" class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600">Verify</button>
                </div>

                <!-- Request Data Button Section -->
                <form action="/data/document/{{$user->id}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6 p-4 bg-gray-100 rounded-lg text-center">
                        <p class="font-bold mb-4 text-lg">Not requested yet?</p>
                        <button class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600"
                            type="submit">Request</button>
                    </div>
                </form>

                <!-- Decrypted Data Display Section -->
                <div class="form-group mb-2 p-2 d-block hidden" id="hiddendata">
                    <label class="fw-bold mb-2" style="font-size: 20px;">Here is {{$user->name}}'s Document</label>
                    @php
                        $ckey = $user->key;
                        $ckey = str_replace('/', '', $ckey);
                    @endphp
                    <a href="/downloads/aes/document/{{$user->id}}/{{$ckey}}" class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600">Download</a>
                </div>

                <div class="mb-6 p-4 bg-gray-100 rounded-lg text-center">
                <div id="mycard" class="d-flex justify-content-center">
                <div class="card mt-3 mb-5 col-lg-11 mx-3">
                    <div class="card-body">
                        <div class="d-flex flex-column">
                            <form action="/verify/{{(int)$aesuser->id}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group mb-3 p-2">
                                    <label class="w-full rounded block font-bold mb-2 text-lg" style="font-size: 20px;">Verify Document</label>
                                    <input type="file" class="form-control" name="document" required>
                                    @error('document')
                                    <div class="alert alert-danger fs-6 text">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button id="verifybutton" class="w-full btn btn-primary text-lg py-2 rounded bg-blue-500 text-white hover:bg-blue-600" type="submit">Submit</button>
                                </div>
                            </form>
                            
                            @if(session('status') == 'success')
                                <div class="d-flex mt-5">
                                    <div class="form-group col-6 mb-3 p-2">
                                        <label class="block font-bold mb-2 text-lg" style="font-size: 20px;">Digest from Document</label>
                                        <textarea class="w-full border rounded-lg p-3 mb-4" rows="2" readonly>{{session('digest')}}</textarea>
                                    </div>
                                    <div class="form-group col-6 mb-3 p-2">
                                        <label class="block font-bold mb-2 text-lg" style="font-size: 20px;">Decrypted Digital Signature</label>
                                        <textarea class="w-full border rounded-lg p-3 mb-4" rows="2" readonly>{{session('decrypted_digsign')}}</textarea>
                                    </div>
                                </div>
                                @if(session('digest') == session('decrypted_digsign'))
                                <div class="alert alert-success" role="alert">Digest and decrypted digital signature are the same! The document is verified.</div>
                                @else
                                <div class="alert alert-danger" role="alert">Digest and decrypted digital signature are not the same! Something in the document has changed.</div>
                                @endif
                            @elseif(session('status') == 'failed')
                            <div class="alert alert-danger" role="alert">{{session('message')}}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                    </div>
                </div>
            </div>

    

</x-app-layout>

<script>
    document.getElementById('submitButton1').addEventListener('click', function() {
        var inputValue = document.getElementById('encsymkey').value;
        console.log(inputValue)
        if (inputValue.trim() !== '') {
            $.ajax({
                url: '/data/documents/{{$user->id}}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    encsymkey: inputValue
                },
                success: function(response) {
                    console.log(response);
                    document.getElementById('outputTextarea').value = response.decrypted;
                },
                error: function(error) {
                    if (error.status === 500) { 
                        console.error('Decryption error:', error.responseJSON.message);
                        alert("An error occurred during decryption. Please try again."); 
                    } else {
                        console.log(error);
                    }
                }
            });
        }
    });

    document.getElementById('submitButtonIV').addEventListener('click', function() {
        var inputValue = document.getElementById('encivkey').value;
        console.log(inputValue)
        if (inputValue.trim() !== '') {
            $.ajax({
                url: '/data/documents_iv/{{$user->id}}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    encsymkey: inputValue
                },
                success: function(response) {
                    console.log(response);
                    document.getElementById('outputIvTextarea').value = response.decrypted;
                },
                error: function(error) {
                    if (error.status === 500) { 
                        console.error('Decryption error:', error.responseJSON.message);
                        alert("An error occurred during decryption. Please try again."); 
                    } else {
                        console.log(error);
                    }
                }
            });
        }
    });

    document.getElementById('submitButton2').addEventListener('click', function() {
        var symKeyInput = document.getElementById('symkey').value.trim();
        var ivKeyInput = document.getElementById('ivkey').value.trim();
        var realSymKey = document.getElementById('realsymkey').value;
        var realIvKey = document.getElementById('realivkey').value;
        var hiddenDataDiv = document.getElementById('hiddendata');

        console.log(symKeyInput,'\n', ivKeyInput, realSymKey, realIvKey);
        
        if (symKeyInput === realSymKey && ivKeyInput === realIvKey && symKeyInput !== '' && ivKeyInput !== '') {
            hiddenDataDiv.classList.remove('hidden'); 
        } else {
            alert("Please make sure both the symmetric key and IV key are filled in correctly.");
            hiddenDataDiv.classList.add('hidden'); 
        }
    });

</script>
