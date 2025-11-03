<x-layout>
  <!-- ========== START OF HERO SECTION ========== -->
  <section class="relative min-h-[70vh] flex items-center justify-center bg-gray-900 overflow-hidden" id="mainContent">
    <!-- Background image with darker overlay -->
    <div class="absolute inset-0 w-full h-full">
      <img src="{{ asset('images/adopter.jpg') }}" alt="Adopt a Pet"
        class="w-full h-full object-cover object-center brightness-50" />
      <div class="absolute inset-0 bg-black/40"></div>
    </div>

    <!-- Content container -->
    <div class="container mx-auto px-6 sm:px-8 relative z-10 text-center">
      <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white leading-tight mb-6">
          <span class="block"><i class="ph-fill ph-paw-print text-pink-500"></i> Browse Pets at</span>
          <span class="text-orange-500">OR<span class="text-yellow-500">PAW</span>NAGE</span>
          <span class="block mt-2">Adopt. Don't Shop.</span>
        </h1>

        <p class="text-lg sm:text-xl text-white/90 mb-10 max-w-2xl mx-auto leading-relaxed">
          Give a rescued animal a second chance at life. Browse through our adoptable pets and find your perfect companion.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <a href="#adoptionInfo"
            class="px-8 py-3 bg-orange-500 hover:bg-yellow-400 text-white hover:text-black font-medium rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center">
            <i class="ph-fill ph-arrow-circle-down mr-2"></i>Learn About Adoption
          </a>
          <a href="/gallery?category=adopted&direction=desc"
            class="px-8 py-3 bg-white/10 hover:bg-white/20 text-white font-medium rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center border border-white/20">
            <i class="ph-fill ph-heart mr-2"></i>View Featured Adoptions
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- ========== END OF HERO SECTION ========== -->

  <!-- ========== START OF ADOPTION INFO SECTION ========== -->
  <section class="bg-gray-100 pt-12 pb-6 px-6 sm:px-8" id="adoptionInfo">
    <div class="max-w-5xl mx-auto text-center mb-10">
      <h2 class="text-3xl sm:text-4xl font-bold text-gray-800">About Our Adoption Program</h2>
      <p class="mt-4 text-gray-600">Our office and pound are open for adoption for all fur lovers. <i class="ph-fill ph-paw-print mr-1 text-pink-500"></i><i class="ph-fill ph-cat mr-1 text-orange-500"></i><i class="ph-fill ph-dog mr-1 text-yellow-700"></i></p>
    </div>

    <!-- Info Cards -->
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6 mb-8">
      <!-- Card 1: Available Animals -->
      <div class="bg-white shadow-md rounded-2xl p-6 border-l-4 border-orange-500">
        <div class="flex items-start gap-4">
          <div class="flex-shrink-0">
            <i class="ph-fill ph-paw-print text-pink-500 text-4xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Available Animals</h3>
            <p class="text-gray-600 leading-relaxed">
              Currently under our custody are spayed, neutered, and dewormed cats and dogs supplemented with essential vaccines, all in good health conditions. These fur animals are looking for a new home. <i class="ph-fill ph-house text-orange-500"></i>
            </p>
          </div>
        </div>
      </div>

      <!-- Card 2: Eligibility -->
      <div class="bg-white shadow-md rounded-2xl p-6 border-l-4 border-yellow-500">
        <div class="flex items-start gap-4">
          <div class="flex-shrink-0">
            <i class="ph-fill ph-heart text-yellow-500 text-4xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Are You Ready?</h3>
            <p class="text-gray-600 leading-relaxed">
              <strong>Can you be their forever home?</strong> Are you ready to give love and shelter to a dog or cat in need? ❤️ Make sure you have the time, space, and care to provide. <span class="font-medium text-orange-600">Priority is given to Angeles City residents</span>, but open to others as well.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Adoption Process Section -->
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-8">
        <h3 class="text-2xl font-bold text-gray-800">
          <i class="ph-fill ph-clipboard-text text-orange-500 mr-2"></i>Adoption Process
        </h3>
      </div>

      <!-- Process Steps Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Step 1 - Light Yellow -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">1</div>
              <h4 class="font-semibold text-lg leading-tight">Submit Application</h4>
            </div>
            <p class="text-sm text-gray-700">Complete the adoption form with accurate information. You can only have one active application at a time.</p>
          </div>
        </div>

        <!-- Step 2 - Dark Orange -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">2</div>
              <h4 class="font-semibold text-lg leading-tight">Confirm (24h)</h4>
            </div>
            <p class="text-sm text-gray-700">Check your email and confirm within <strong>24 hours</strong> or application auto-cancels.</p>
          </div>
        </div>

        <!-- Step 3 - Light Yellow -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">3</div>
              <h4 class="font-semibold text-lg leading-tight">Background Review</h4>
            </div>
            <p class="text-sm text-gray-700">Our team reviews your application. Priority given to Angeles City residents.</p>
          </div>
        </div>

        <!-- Step 4 - Dark Orange -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">4</div>
              <h4 class="font-semibold text-lg leading-tight">Schedule Pickup (48h)</h4>
            </div>
            <p class="text-sm text-gray-700">Schedule pickup date within <strong>48 hours</strong> or application auto-cancels.</p>
          </div>
        </div>

        <!-- Step 5 - Light Yellow -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">5</div>
              <h4 class="font-semibold text-lg leading-tight">Visit & Verify</h4>
            </div>
            <p class="text-sm text-gray-700">Bring valid ID and transaction number. We'll discuss your pet's care requirements.</p>
          </div>
        </div>

        <!-- Step 6 - Dark Orange -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">6</div>
              <h4 class="font-semibold text-lg leading-tight">Documentation</h4>
            </div>
            <p class="text-sm text-gray-700">Official photo with your pet taken. Health card provided. Featured on our pages.</p>
          </div>
        </div>

        <!-- Step 7 - Light Yellow -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">7</div>
              <h4 class="font-semibold text-lg leading-tight">Post-Adoption</h4>
            </div>
            <p class="text-sm text-gray-700">Our team visits to ensure your new pet is happy and well-cared for.</p>
          </div>
        </div>

        <!-- Tip Card -->
        <div class="md:col-span-2 lg:col-span-4">
          <div class="h-full bg-pink-500/10 border border-pink-400 rounded-lg p-6 text-pink-700 shadow-md">
            <div class="flex items-center gap-4">
              <i class="ph-fill ph-heart text-2xl mt-1 flex-shrink-0"></i>
              <div>
                <h4 class="font-semibold text-lg mb-2">Ready to Give Love?</h4>
                <p class="text-sm text-pink-700">Check your emails, meet deadlines, and bring required documents. Young kittens/puppies (3 months or younger) can go home immediately!</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ========== END OF ADOPTION INFO SECTION ========== -->

  <!-- ========== START OF PET LISTING SECTION ========== -->
  <section class="bg-gray-50 py-8 sm:py-12 min-h-screen">
    <div class="max-w-screen-xl mx-auto px-4 md:px-8">
      <div class="text-center mb-8">
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-3">Available Pets for Adoption</h2>
        <p class="text-gray-600">Browse through these pets looking for their forever home</p>
      </div>

      <!-- Livewire Component -->
      @livewire('pet-listing')
    </div>
  </section>
  <!-- ========== END OF PET LISTING SECTION ========== -->

  @livewireScripts
</x-layout>