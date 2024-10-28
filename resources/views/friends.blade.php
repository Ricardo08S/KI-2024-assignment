<x-app-layout>
    <div class="py-12">
        <!-- Container for Friend List -->
        <div class="container mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-5" style="margin-top: 30px">
                <div class="col">
                    <!-- Title Friend List -->
                    <h1 class="text-3xl font-bold mb-4">Friend List</h1>
                    
                    <!-- Search Box -->
                    <form class="form-inline d-flex justify-content-center mb-4">
                        <input class="form-control form-control-lg w-3/5 rounded-lg shadow-sm border-gray-300" id="filter" type="search" placeholder="Search" aria-label="Search" autocomplete="off" />
                    </form>
                </div>
            </div>

            <!-- Larger Card Container with Shadow and Rounded Corners -->
            <div id="mycard" class="bg-white shadow-lg rounded-lg p-8 max-w-5xl mx-auto">
                <!-- User Card 1 -->
                <div class="border-b border-gray-200 mb-6 pb-4">
                    <div class="flex justify-between items-center">
                        <div class="text-lg font-semibold text-gray-700">SampleUser1</div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 mt-2 lg:mt-0">
                            <a href="/data/firstname" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View First Name</a>
                            <a href="/data/lastname" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View Last Name</a>
                            <a href="/data/nik" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View NIK</a>
                            <a href="/data/idcard" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View ID Card</a>
                            <a href="/data/document" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View Document File</a>
                            <a href="/data/video" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View Video File</a>
                        </div>
                    </div>
                </div>

                <!-- User Card 2 -->
                <div class="border-b border-gray-200 mb-6 pb-4">
                    <div class="flex justify-between items-center">
                        <div class="text-lg font-semibold text-gray-700">SampleUser2</div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 mt-2 lg:mt-0">
                            <a href="#" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View First Name</a>
                            <a href="#" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View Last Name</a>
                            <a href="#" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View NIK</a>
                            <a href="#" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View ID Card</a>
                            <a href="#" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View Document File</a>
                            <a href="#" class="btn btn-primary text-xs py-1.5 px-2.5 rounded bg-blue-500 text-white hover:bg-blue-600 text-center">View Video File</a>
                        </div>
                    </div>
                </div>

                <!-- Additional static user cards if needed -->
            </div>

            <!-- Filter Script -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById("filter").addEventListener("keyup", function() {
                        var value = this.value.toLowerCase();
                        document.querySelectorAll("#mycard > div").forEach(function(card) {
                            card.style.display = card.innerText.toLowerCase().includes(value) ? "block" : "none";
                        });
                    });
                });
            </script>
        </div>
    </div>
</x-app-layout>
