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
            <div id="mycard" class="bg-white shadow-lg rounded-lg p-8 max-w-5xl mx-auto">
                <!-- User Card 1 -->
                <div class="border-b border-gray-200 mb-6 pb-4">
                    <div class="flex justify-between items-center">
                        <div class="text-lg font-semibold text-gray-700">SampleUser1</div>
                        <div class="mt-2 lg:mt-0">
                            <a href="#" class="btn btn-primary text-sm py-2 px-4 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">Accept Request</a>
                        </div>
                    </div>
                </div>

                <!-- User Card 2 -->
                <div class="border-b border-gray-200 mb-6 pb-4">
                    <div class="flex justify-between items-center">
                        <div class="text-lg font-semibold text-gray-700">SampleUser2</div>
                        <div class="mt-2 lg:mt-0">
                            <a href="#" class="btn btn-primary text-sm py-2 px-4 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">Accept Request</a>
                        </div>
                    </div>
                </div>

                <!-- Additional static user cards if needed -->
            </div>

        </div>
    </div>
</x-app-layout>
