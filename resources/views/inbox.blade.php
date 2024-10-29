<x-app-layout>
    <div class="py-12">
        <!-- Container for Friend List -->
        <div class="container mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-5" style="margin-top: 30px">
                <div class="col">
                    <!-- Title Friend List -->
                    <h1 class="text-3xl font-bold mb-4">Inboxes</h1>
                </div>
            </div>

            <!-- Larger Card Container with Shadow and Rounded Corners -->
            <!-- User Card 1 -->
            <div id="mycard" class="bg-white shadow-lg rounded-lg p-8 max-w-5xl mx-auto">
                @forelse ( $mails as $mail )
                <div class="border-b border-gray-200 mb-6 pb-4">
                    <div class="flex justify-between items-center">
                        <div class="text-lg font-semibold text-gray-700">{{ $mail->user_name }} is requesting your {{ $mail->filetype }}</div>
                        <div class="mt-2 lg:mt-0">
                            <form action="{{route('mail.'.$mail->filetype, ['main_key' => $mail->user_id, 'client_key' => $mail->req_user_id])}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <button type="submit" class="btn btn-primary text-sm py-2 px-4 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">Accept Request</button>
                            </form>
                            {{-- <a href="#" class="btn btn-primary text-sm py-2 px-4 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">Accept Request</a> --}}
                            <form action="/inbox/reject/{{ $mail->mail_id }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE') 
                                <button type="submit" class="btn btn-primary text-sm py-2 px-4 rounded bg-red-500 text-white hover:bg-red-600 text-center">
                                    Deny Request
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                    <h1 class="font-bold">No Request!</h1>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
