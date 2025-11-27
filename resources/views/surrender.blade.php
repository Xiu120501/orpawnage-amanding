<x-layout>
  <!-- ========== START OF HERO SECTION ========== -->
  <section class="relative min-h-[70vh] flex items-center justify-center bg-gray-900 overflow-hidden" id="mainContent">
    <!-- Background image with darker overlay -->
    <div class="absolute inset-0 w-full h-full">
      <img src="{{ asset('images/surrender.jpg') }}" alt="Surrender a Pet"
        class="w-full h-full object-cover object-center brightness-50" />
      <div class="absolute inset-0 bg-black/40"></div>
    </div>

    <!-- Content container -->
    <div class="container mx-auto px-6 sm:px-8 relative z-10 text-center">
      <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white leading-tight mb-6">
          <span class="block"><i class="ph-fill ph-heart text-pink-500"></i> Rehome. Surrender. Rescue.</span>
          <span class="text-orange-500 block">We're Here to Help</span>
        </h1>

        <p class="text-lg sm:text-xl text-white/90 mb-10 max-w-2xl mx-auto leading-relaxed">
          Whether you're rehoming a pet, surrendering any animal, or getting an animal rescued, we're here to help.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <a href="#surrenderInfo"
            class="px-8 py-3 bg-orange-500 hover:bg-yellow-400 text-white hover:text-black font-medium rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center">
            <i class="ph-fill ph-arrow-circle-down mr-2"></i>Learn About Surrender
          </a>
          <a href="/gallery?category=surrendered&direction=desc"
            class="px-8 py-3 bg-white/10 hover:bg-white/20 text-white font-medium rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center border border-white/20">
            <i class="ph-fill ph-heart mr-2"></i>Featured Surrendered Animals
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- ========== END OF HERO SECTION ========== -->

  <!-- ========== START OF SURRENDER INFO SECTION ========== -->
  <section class="bg-gray-100 pt-12 pb-6 px-6 sm:px-8" id="surrenderInfo">
    <div class="max-w-5xl mx-auto text-center mb-10">
      <h2 class="text-3xl sm:text-4xl font-bold text-gray-800">Our Surrender Program</h2>
      <p class="mt-4 text-gray-600">We provide safe, compassionate care for animals in need. <i class="ph-fill ph-paw-print mr-1 text-pink-500"></i><i class="ph-fill ph-cat mr-1 text-orange-500"></i><i class="ph-fill ph-dog mr-1 text-yellow-700"></i></p>
    </div>

    <!-- Info Cards -->
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6 mb-8">
      <!-- Card 1: What We Accept -->
      <div class="bg-white shadow-md rounded-2xl p-6 border-l-4 border-orange-500">
        <div class="flex items-start gap-4">
          <div class="flex-shrink-0">
            <i class="ph-fill ph-paw-print text-pink-500 text-4xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">What We Accept</h3>
            <p class="text-gray-600 leading-relaxed">
              We accept cats, dogs, and other animals that need rehoming or rescue. All animals receive proper care, health checks, and treatment before finding their new homes. <i class="ph-fill ph-heart text-orange-500"></i>
            </p>
          </div>
        </div>
      </div>

      <!-- Card 2: Our Commitment -->
      <div class="bg-white shadow-md rounded-2xl p-6 border-l-4 border-yellow-500">
        <div class="flex items-start gap-4">
          <div class="flex-shrink-0">
            <i class="ph-fill ph-shield-check text-yellow-500 text-4xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Our Commitment</h3>
            <p class="text-gray-600 leading-relaxed">
              <strong>Your animal is safe with us.</strong> We treat every animal with love and care, ensuring they receive medical attention and find suitable homes. Your surrender is handled with compassion and confidentiality.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Surrender Process Section -->
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-800">
                <i class="ph-fill ph-clipboard-text text-orange-500 mr-2"></i>Surrender Process
            </h3>
        </div>

        <!-- Process Steps Grid - Updated to 3x2 layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            <!-- Step 1 -->
            <div class="group">
                <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">1</div>
                        <h4 class="font-semibold text-lg leading-tight">Submit Form</h4>
                    </div>
                    <p class="text-sm text-gray-700">Complete the surrender application with animal type selection and all required information.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="group">
                <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">2</div>
                        <h4 class="font-semibold text-lg leading-tight">Confirm (24h)</h4>
                    </div>
                    <p class="text-sm text-gray-700">Check your email and confirm within <strong>24 hours</strong> or application auto-cancels.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="group">
                <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">3</div>
                        <h4 class="font-semibold text-lg leading-tight">Review & Contact</h4>
                    </div>
                    <p class="text-sm text-gray-700">
                        Our team reviews your application. If approved, contacts you for:<br>
                        • Domestic: Office drop-off instructions<br>
                        • Wild/Other: Retrieval arrangement
                    </p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="group">
                <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">4</div>
                        <h4 class="font-semibold text-lg leading-tight">Schedule (48h)</h4>
                    </div>
                    <p class="text-sm text-gray-700">
                        <strong>Domestic:</strong> Schedule surrender date within <strong>48 hours</strong> or auto-cancels<br>
                        <strong>Wild/Other:</strong> Skip scheduling, go to retrieval
                    </p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="group">
                <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">5</div>
                        <h4 class="font-semibold text-lg leading-tight">Handover</h4>
                    </div>
                    <p class="text-sm text-gray-700">
                        <strong>Domestic:</strong> Bring animal to office with ID<br>
                        <strong>Wild/Other:</strong> Our team retrieves from your location
                    </p>
                </div>
            </div>

            <!-- Step 6 -->
            <div class="group">
                <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">6</div>
                        <h4 class="font-semibold text-lg leading-tight">Complete</h4>
                    </div>
                    <p class="text-sm text-gray-700">Surrender is finalized. You'll receive confirmation and your animal begins care with us.</p>
                </div>
            </div>
        </div>

        <!-- Info Banner - Now spans full width below the cards -->
        <div class="mb-8">
            <div class="h-full bg-pink-500/10 border border-pink-400 rounded-lg p-6 text-pink-700 shadow-md">
                <div class="flex items-center gap-4">
                    <i class="ph-fill ph-heart text-2xl mt-1 flex-shrink-0"></i>
                    <div>
                        <h4 class="font-semibold text-lg mb-2">Process Depends on Animal Type</h4>
                        <p class="text-sm text-pink-700">
                            <strong>Domestic Animals (Cats/Dogs):</strong> You bring to our office - Must schedule within 48 hours<br>
                            <strong>Wild/Endangered/Other Animals:</strong> Our team retrieves from your location - No need to transport yourself
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </section>
  <!-- ========== END OF SURRENDER INFO SECTION ========== -->

  <!-- ========== START OF SURRENDER FORM SECTION ========== -->
  <section class="pt-12 pb-12 px-4 sm:px-6 relative overflow-hidden bg-gray-50" id="surrenderForm">
    <div class="max-w-4xl mx-auto">
      <div class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8 shadow-md">
        <!-- Form Header -->
        <div class="mb-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2 flex items-center">
            <i class="ph-fill ph-clipboard-text mr-2 text-orange-500"></i>Surrender/Rehome Application
          </h2>
          <p class="text-gray-600">Please fill out all required fields. This information helps us care for your animal.</p>
        </div>

        @if (session('success'))
        <div id="alert-success"
          class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400"
          role="alert">
          <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
            viewBox="0 0 20 20">
            <path
              d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
          </svg>
          <div class="ms-3 text-sm font-medium">
            {!! session('success') !!}
          </div>
          <button type="button"
            class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8"
            data-dismiss-target="#alert-success" aria-label="Close">
            <span class="sr-only">Close</span>
            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
            </svg>
          </button>
        </div>
        @endif

        @if (session('error_request') || session('submission_error'))
        <div id="alert-error" class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border-l-4 border-red-400"
          role="alert">
          <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
            viewBox="0 0 20 20">
            <path
              d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
          </svg>
          <div class="ms-3 text-sm font-medium">
            {{ session('error_request') ?? session('submission_error') }}
          </div>
          <button type="button"
            class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8"
            data-dismiss-target="#alert-error" aria-label="Close">
            <span class="sr-only">Close</span>
            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
            </svg>
          </button>
        </div>
        @endif

        <form method="POST" action="/services/surrender" enctype="multipart/form-data" class="space-y-8" data-preview-enabled="true" data-form-type="surrender">
          @csrf

          @guest
          <x-login-required-banner />
          @endguest

          <!-- Section 1: Your Information -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
              <i class="ph-fill ph-user-circle mr-2 text-orange-500"></i>Your Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="surrenderer-name" class="block text-sm font-medium text-gray-700 mb-1">
                  Full Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="surrenderer-name" name="full_name" placeholder="Enter your full name"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  value="{{ old('full_name') }}" required />
                <x-form-error name="full_name" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                @auth
                <input type="email" name="email"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100"
                  value="{{ auth()->user()->email }}" readonly required />
                @endauth
                @guest
                <input type="email" name="email" placeholder="Your email"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm" value="{{ old('email') }}"
                  required />
                @endguest
                <x-form-error name="email" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Birthdate <span class="text-red-500">*</span>
                </label>
                <input type="date" name="birthdate" id="birthdate"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  value="{{ old('birthdate') }}" required max="{{ date('Y-m-d') }}"
                  onchange="calculateAge(this.value)" />
                <x-form-error name="birthdate" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                <input type="number" name="age" id="age"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100"
                  placeholder="Auto-calculated" value="{{ old('age') }}" readonly required />
                <x-form-error name="age" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Contact Number <span class="text-red-500">*</span>
                </label>
                <input type="text" name="contact_number"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="Your contact number (e.g., 09123456789)" pattern="^09\d{9}$" maxlength="11" value="{{ old('contact_number') }}" required />
                <x-form-error name="contact_number" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Address <span class="text-red-500">*</span>
                </label>
                <input type="text" name="address"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="Your residential address" value="{{ old('address') }}" required />
                <x-form-error name="address" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Civil Status <span class="text-red-500">*</span>
                </label>
                <select name="civil_status"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  required>
                  <option value="" disabled {{ old('civil_status') ? '' : 'selected' }}>Select status</option>
                  <option value="Single" {{ old('civil_status')=='Single' ? 'selected' : '' }}>Single</option>
                  <option value="Married" {{ old('civil_status')=='Married' ? 'selected' : '' }}>Married</option>
                  <option value="Divorced" {{ old('civil_status')=='Divorced' ? 'selected' : '' }}>Divorced</option>
                </select>
                <x-form-error name="civil_status" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Citizenship <span class="text-red-500">*</span>
                </label>
                <input type="text" name="citizenship"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="Your citizenship" value="{{ old('citizenship') }}" required />
                <x-form-error name="citizenship" />
              </div>
            </div>
          </div>

          <!-- Section 2: Animal's Information -->
          <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
                  <i class="ph-fill ph-paw-print mr-2 text-orange-500"></i>Animal's Information
              </h3>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <!-- Animal Type Selection -->
                  <div class="md:col-span-2">
                      <label for="animal_type" class="block text-sm font-medium text-gray-700 mb-1">
                          Type of Animal <span class="text-red-500">*</span>
                      </label>
                      <select id="animal_type" name="animal_type" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          onchange="handleAnimalTypeChange(this.value)">
                          <option value="" disabled {{ old('animal_type') ? '' : 'selected' }}>Select animal type</option>
                          <option value="domestic" {{ old('animal_type') == 'domestic' ? 'selected' : '' }}>Domestic Animal (Cat/Dog)</option>
                          <option value="wild_endangered_other" {{ old('animal_type') == 'wild_endangered_other' ? 'selected' : '' }}>Wild/Endangered/Other Animal</option>
                      </select>
                      <x-form-error name="animal_type" />

                      <!-- Information Banners -->
                      <div id="domestic_banner" class="hidden mt-4 p-4 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
                          <div class="flex items-start">
                              <div class="flex-shrink-0">
                                  <i class="ph-fill ph-info text-blue-600 text-xl"></i>
                              </div>
                              <div class="ml-3">
                                  <h5 class="text-sm font-semibold text-blue-800 mb-1">Domestic Animal Surrender</h5>
                                  <p class="text-xs text-blue-700 leading-relaxed">
                                      For domestic animals (cats and dogs), you will be responsible for bringing the animal to our office for the surrender process. 
                                      Please ensure you can transport the animal safely to our facility at your scheduled appointment time.
                                  </p>
                              </div>
                          </div>
                      </div>

                      <div id="wild_banner" class="hidden mt-4 p-4 bg-orange-50 border-l-4 border-orange-400 rounded-r-lg">
                          <div class="flex items-start">
                              <div class="flex-shrink-0">
                                  <i class="ph-fill ph-warning text-orange-600 text-xl"></i>
                              </div>
                              <div class="ml-3">
                                  <h5 class="text-sm font-semibold text-orange-800 mb-1">Wild/Endangered/Other Animal Retrieval</h5>
                                  <p class="text-xs text-orange-700 leading-relaxed">
                                      For wild, endangered, or other non-domestic animals, our team will contact you to arrange for retrieval of the animal from your location. 
                                      <strong>Do not attempt to transport these animals yourself.</strong> Our trained staff will handle the retrieval process safely.
                                  </p>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Domestic Animal Selection (shown only when domestic is selected) -->
                  <div id="domestic_species_field" class="hidden">
                      <label for="species_domestic" class="block text-sm font-medium text-gray-700 mb-1">
                          Animal Species <span class="text-red-500">*</span>
                      </label>
                      <select id="species_domestic" name="species_domestic"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400">
                          <option value="" disabled selected>Select species</option>
                          <option value="Cat" {{ old('species_domestic') == 'Cat' ? 'selected' : '' }}>Cat</option>
                          <option value="Dog" {{ old('species_domestic') == 'Dog' ? 'selected' : '' }}>Dog</option>
                      </select>
                      <x-form-error name="species_domestic" />
                  </div>

                  <!-- Wild/Endangered/Other Animal Field (shown only when wild/endangered/other is selected) -->
                  <div id="wild_species_field" class="hidden md:col-span-2">
                      <label for="species_wild" class="block text-sm font-medium text-gray-700 mb-1">
                          Animal Species <span class="text-red-500">*</span>
                      </label>
                      <input type="text" id="species_wild" name="species_wild" placeholder="Enter the type of animal (e.g., Bird, Snake, Turtle, etc.)"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          value="{{ old('species_wild') }}" />
                      <p class="text-xs text-gray-500 mt-1">Please specify the exact type of animal</p>
                      <x-form-error name="species_wild" />
                  </div>

                  <!-- Hidden field to store the final species value -->
                  <input type="hidden" id="species" name="species" value="{{ old('species') }}" />

                  <div>
                      <label for="pet_name" class="block text-sm font-medium text-gray-700 mb-1">
                          Animal's Name (Optional)
                      </label>
                      <input type="text" id="pet_name" name="pet_name" placeholder="Enter the animal's name"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          value="{{ old('pet_name') }}" />
                      <x-form-error name="pet_name" />
                  </div>

                  <div>
                      <label for="breed" class="block text-sm font-medium text-gray-700 mb-1">
                          Breed (Optional)
                      </label>
                      <input type="text" id="breed" name="breed" placeholder="Enter the breed if known"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          value="{{ old('breed') }}" />
                      <x-form-error name="breed" />
                  </div>

                  <div>
                      <label for="sex" class="block text-sm font-medium text-gray-700 mb-1">
                          Sex <span class="text-red-500">*</span>
                      </label>
                      <select id="sex" name="sex"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          required>
                          <option value="" disabled {{ old('sex') ? '' : 'selected' }}>Select the sex</option>
                          <option value="Male" {{ old('sex')=='Male' ? 'selected' : '' }}>Male</option>
                          <option value="Female" {{ old('sex')=='Female' ? 'selected' : '' }}>Female</option>
                          <option value="Unknown" {{ old('sex')=='Unknown' ? 'selected' : '' }}>Unknown</option>
                      </select>
                      <x-form-error name="sex" />
                  </div>

                  <div class="md:col-span-2">
                      <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">
                          Reason for Surrendering <span class="text-red-500">*</span>
                      </label>
                      <textarea id="reason" name="reason" placeholder="Please explain why you're surrendering this animal"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          rows="4" required>{{ old('reason') }}</textarea>
                      <x-form-error name="reason" />
                  </div>
              </div>
          </div>

          <!-- Section 3: Documentation -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
              <i class="ph-fill ph-file mr-2 text-orange-500"></i>Documentation
            </h3>

            <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
              <div class="flex items-start">
                <div class="flex-shrink-0">
                  <i class="ph-fill ph-shield-check text-blue-600 text-xl"></i>
                </div>
                <div class="ml-3">
                  <h5 class="text-sm font-semibold text-blue-800 mb-1">Your Privacy is Protected</h5>
                  <p class="text-xs text-blue-700 leading-relaxed">
                    Your ID is used solely for identity verification. We do not share, sell, or use your ID for any other purpose. All documents are securely stored in accordance with our <a href="/privacy-policy" class="underline font-medium hover:text-blue-900" target="_blank">Privacy Policy</a>.
                  </p>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <div class="flex justify-between items-center mb-1">
                  <label class="block text-sm font-medium text-gray-600">
                    Valid ID Image <span class="text-red-500">*</span> (Max 15MB)
                  </label>
                  <button type="button" onclick="openValidIdModal()"
                    class="text-sm text-orange-600 hover:text-orange-700 font-medium cursor-pointer">
                    View Accepted IDs
                  </button>
                </div>
                <input type="file" name="valid_id"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" accept="image/*"
                  required />
                <x-form-error name="valid_id" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Animal Photos <span class="text-red-500">*</span> (Max 5 photos, max 15MB each)
                </label>
                <input type="file" name="animal_photos[]" id="animal_photos_input" multiple accept="image/*"
                  class="hidden" required />
                <div id="animalPhotosPreviews" class="my-2 grid grid-cols-3 gap-2"></div>
                <button type="button" id="addAnimalPhotosBtn"
                  class="px-4 py-2 bg-orange-100 text-orange-700 text-sm font-medium rounded-md border border-orange-300 hover:bg-orange-200 transition w-fit flex items-center gap-2">
                  <i class="ph-fill ph-plus-circle"></i> Add Photos
                </button>
                <p class="text-xs text-gray-500 mt-1">Clear photos help us assess the animal's health.</p>
                @if($errors->has('animal_photos') || $errors->has('files'))
                <div class="mt-1 text-sm text-red-600">
                  {{ $errors->first('animal_photos') ?: $errors->first('files') }}
                </div>
                @endif
              </div>
            </div>
          </div>

          <!-- Section 4: Agreements -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
              <i class="ph-fill ph-hand-palm mr-2 text-orange-500"></i>Agreements
            </h3>

            <div class="space-y-4">
              <div class="p-4 bg-orange-50 rounded-lg border border-orange-100">
                <div class="flex items-start gap-3">
                  <input type="checkbox" id="declaration" name="declaration" required
                    class="mt-1 h-4 w-4 text-orange-600 focus:ring-orange-500 bg-orange-200 border-orange-300 rounded">
                  <label for="declaration" class="block text-sm text-gray-700">
                    I certify that the information provided is true and accurate. I understand that by surrendering this animal, I transfer all ownership rights to the shelter and cannot reclaim the animal after completion. <span class="text-red-500">*</span>
                  </label>
                </div>
                <x-form-error name="declaration" />
              </div>

              <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex items-start gap-3">
                  <input type="checkbox" name="terms_agreement" id="terms_agreement"
                    class="mt-1 w-4 h-4 text-orange-500 bg-orange-200 border-orange-300 rounded focus:ring-orange-500 focus:ring-2" required />
                  <label for="terms_agreement" class="text-sm text-gray-700 leading-relaxed">
                    I have read and agree to the <a href="/terms-and-conditions" target="_blank"
                      class="text-orange-600 hover:text-orange-700 font-medium underline">Terms and Conditions</a> and
                    <a href="/privacy-policy" target="_blank"
                      class="text-orange-600 hover:text-orange-700 font-medium underline">Privacy Policy</a>. I understand my information will be used solely for processing this application and verifying my identity. <span class="text-red-500">*</span>
                  </label>
                </div>
                <x-form-error name="terms_agreement" />
              </div>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="flex justify-end pt-4">
            @auth
             <button type="submit" id="submitSurrender" class="px-6 py-3 bg-orange-500 text-white text-sm font-medium rounded-lg hover:bg-yellow-400 hover:text-black transition duration-300 flex items-center justify-center shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="ph-fill ph-paw-print mr-2"></i>Submit Surrender Request
              </button>
            @endauth

            @guest
            <button type="button" disabled
              class="px-8 py-3 bg-gray-500 text-white text-sm font-medium rounded-lg cursor-not-allowed opacity-50 flex items-center justify-center shadow-md">
              <i class="ph-fill ph-lock mr-2"></i>
              Login to Submit
            </button>
            @endguest
          </div>
        </form>
      </div>
    </div>
  </section>
  <!-- ========== END OF SURRENDER FORM SECTION ========== -->

  <!-- Valid ID Modal -->
  <div id="validIdModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center px-4">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full space-y-4 relative max-h-[90vh] overflow-y-auto">
      <button onclick="closeValidIdModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>

      <h2 class="text-xl font-semibold">Accepted Valid IDs</h2>

      <div class="text-sm text-gray-600 space-y-4">
        <div>
          <strong class="block mb-2">Primary IDs:</strong>
          <ul class="list-disc list-inside ml-4 space-y-1">
            <li>Philippine Identification (PhilID/ePhilID)</li>
            <li>Passport</li>
            <li>Driver's License</li>
            <li>UMID</li>
            <li>PRC ID</li>
            <li>Voter's ID</li>
          </ul>
        </div>

        <div>
          <strong class="block mb-2">Secondary IDs:</strong>
          <ul class="list-disc list-inside ml-4 space-y-1">
            <li>PhilHealth ID</li>
            <li>Postal ID</li>
            <li>Senior Citizen ID</li>
            <li>PWD ID</li>
            <li>School ID</li>
            <li>TIN</li>
            <li>Company ID</li>
            <li>Baptismal Certificate</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Minor Age Modal -->
  <div id="minorAgeModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center px-4">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full space-y-4 relative max-h-[90vh] overflow-y-auto">
      <button onclick="closeMinorAgeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>

      <h2 class="text-xl font-semibold">Assistance Required</h2>

      <div class="text-sm text-gray-600 space-y-2">
        <p>Since you are under 18 years old, you will need assistance from a parent or guardian to proceed with the surrender application.</p>
      </div>

      <div class="flex justify-end">
        <button onclick="closeMinorAgeModal()"
          class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-yellow-400 hover:text-black transition">
          OK
        </button>
      </div>
    </div>
  </div>

  <script>
    function calculateAge(birthdate) {
      if (!birthdate) return;

      const today = new Date();
      const birthDate = new Date(birthdate);

      let age = today.getFullYear() - birthDate.getFullYear();
      const monthDiff = today.getMonth() - birthDate.getMonth();

      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
      }

      document.getElementById('age').value = age;

      if (age < 18) {
        document.getElementById('minorAgeModal').classList.remove('hidden');
      }
    }

    function closeMinorAgeModal() {
      document.getElementById('minorAgeModal').classList.add('hidden');
    }

    function openValidIdModal() {
      document.getElementById('validIdModal').classList.remove('hidden');
    }

    function closeValidIdModal() {
      document.getElementById('validIdModal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function() {
      const birthdate = document.getElementById('birthdate').value;
      if (birthdate) {
        calculateAge(birthdate);
      }

      const termsCheckbox = document.getElementById('terms_agreement');
      const declaration = document.getElementById('declaration');
      const submitBtn = document.getElementById('submitSurrender');

      if (termsCheckbox && declaration && submitBtn) {
        const updateSubmitButton = () => {
          submitBtn.disabled = !(termsCheckbox.checked && declaration.checked);
        };
        
        updateSubmitButton();
        
        termsCheckbox.addEventListener('change', updateSubmitButton);
        declaration.addEventListener('change', updateSubmitButton);
      }
    });

    function setupImageUpload(inputId, previewContainerId, addButtonId, maxFiles = 5) {
      const input = document.getElementById(inputId);
      const previewContainer = document.getElementById(previewContainerId);
      const addMoreBtn = document.getElementById(addButtonId);
      const dataTransfer = new DataTransfer();

      addMoreBtn.addEventListener('click', () => input.click());

      input.addEventListener('change', (event) => {
        const newFiles = Array.from(event.target.files);

        if (dataTransfer.files.length + newFiles.length > maxFiles) {
          alert(`You can upload a maximum of ${maxFiles} images.`);
          return;
        }

        newFiles.forEach((file) => {
          if (!file.type.match('image.*')) return;

          const reader = new FileReader();
          reader.onload = function (e) {
            const previewDiv = document.createElement('div');
            previewDiv.className = 'relative';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'h-24 w-full object-cover rounded-lg border border-gray-300';

            const removeBtn = document.createElement('i');
            removeBtn.className = 'absolute top-[-3px] right-[-1px] text-white rounded-full p-1 text-sm ph-fill ph-x-circle hover:text-red-400 cursor-pointer';
            removeBtn.onclick = function () {
              previewDiv.remove();

              const updated = new DataTransfer();
              for (let i = 0; i < dataTransfer.items.length; i++) {
                if (dataTransfer.items[i].getAsFile() !== file) {
                  updated.items.add(dataTransfer.items[i].getAsFile());
                }
              }

              dataTransfer.items.clear();
              for (let i = 0; i < updated.items.length; i++) {
                dataTransfer.items.add(updated.items[i].getAsFile());
              }

              input.files = dataTransfer.files;
            };

            previewDiv.appendChild(img);
            previewDiv.appendChild(removeBtn);
            previewContainer.appendChild(previewDiv);
          };
          reader.readAsDataURL(file);

          dataTransfer.items.add(file);
        });

        input.files = dataTransfer.files;
      });
    }

    function handleAnimalTypeChange(animalType) {
        const domesticSpeciesField = document.getElementById('domestic_species_field');
        const wildSpeciesField = document.getElementById('wild_species_field');
        const domesticBanner = document.getElementById('domestic_banner');
        const wildBanner = document.getElementById('wild_banner');
        const speciesDomestic = document.getElementById('species_domestic');
        const speciesWild = document.getElementById('species_wild');
        const speciesHidden = document.getElementById('species');

        // Hide all fields and banners first
        domesticSpeciesField.classList.add('hidden');
        wildSpeciesField.classList.add('hidden');
        domesticBanner.classList.add('hidden');
        wildBanner.classList.add('hidden');

        // Clear species values and remove required attributes
        speciesDomestic.value = '';
        speciesWild.value = '';
        speciesHidden.value = '';
        speciesDomestic.required = false;
        speciesWild.required = false;

        // Show appropriate fields and banners based on selection
        if (animalType === 'domestic') {
            domesticSpeciesField.classList.remove('hidden');
            domesticBanner.classList.remove('hidden');
            speciesDomestic.required = true;
        } else if (animalType === 'wild_endangered_other') {
            wildSpeciesField.classList.remove('hidden');
            wildBanner.classList.remove('hidden');
            speciesWild.required = true;
        }
    }

    // Update the hidden species field when either species input changes
    function updateSpeciesValue() {
        const animalType = document.getElementById('animal_type').value;
        const speciesDomestic = document.getElementById('species_domestic');
        const speciesWild = document.getElementById('species_wild');
        const speciesHidden = document.getElementById('species');

        if (animalType === 'domestic') {
            speciesHidden.value = speciesDomestic.value;
        } else if (animalType === 'wild_endangered_other') {
            speciesHidden.value = speciesWild.value;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const animalTypeSelect = document.getElementById('animal_type');
        const speciesDomestic = document.getElementById('species_domestic');
        const speciesWild = document.getElementById('species_wild');

        // Initialize on page load if there's a previous selection
        const initialAnimalType = animalTypeSelect.value;
        if (initialAnimalType) {
            handleAnimalTypeChange(initialAnimalType);
        }

        // Add event listeners for species inputs
        if (speciesDomestic) {
            speciesDomestic.addEventListener('change', updateSpeciesValue);
        }

        if (speciesWild) {
            speciesWild.addEventListener('input', updateSpeciesValue);
        }

        // Form validation before submission
        const form = document.querySelector('form[data-form-type="surrender"]');
        if (form) {
            form.addEventListener('submit', function(e) {
                const animalType = document.getElementById('animal_type').value;
                const speciesHidden = document.getElementById('species');
                
                if (!animalType) {
                    e.preventDefault();
                    alert('Please select the type of animal.');
                    return;
                }

                if (!speciesHidden.value) {
                    e.preventDefault();
                    if (animalType === 'domestic') {
                        alert('Please select the animal species.');
                    } else {
                        alert('Please enter the animal species.');
                    }
                    return;
                }
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
      setupImageUpload('animal_photos_input', 'animalPhotosPreviews', 'addAnimalPhotosBtn');
    });

    // PREVIEW
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.querySelector('form[data-preview-enabled]');
      if (!form) return;

      // Create preview modal HTML
      const modalHTML = `
        <div id="previewModal" class="fixed inset-0 bg-black bg-opacity-75 z-[60] hidden flex items-center justify-center p-4">
          <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <!-- Modal Header -->
            <div class="bg-orange-500 text-white px-6 py-4 flex items-center justify-between">
              <h2 class="text-xl font-bold flex items-center">
                <i class="ph-fill ph-eye mr-2"></i>Review Your Submission
              </h2>
              <button type="button" onclick="closePreviewModal()" class="text-white hover:text-gray-200 transition">
                <i class="ph-fill ph-x text-2xl"></i>
              </button>
            </div>

            <!-- Important Notice -->
            <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-200">
              <div class="flex items-start gap-3">
                <i class="ph-fill ph-warning text-yellow-600 text-2xl flex-shrink-0 mt-1"></i>
                <div>
                  <h3 class="font-semibold text-yellow-800 mb-1">Please Review Carefully</h3>
                  <p class="text-sm text-yellow-700 leading-relaxed">
                    Once submitted, you <strong>cannot edit</strong> this information. Please verify all details are correct. 
                    If you need to make changes after submission, you'll need to cancel and resubmit your application.
                  </p>
                </div>
              </div>
            </div>

            <!-- Modal Body with Preview Content -->
            <div id="previewContent" class="flex-1 overflow-y-auto px-6 py-4">
              <!-- Content will be dynamically inserted here -->
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between gap-4">
              <button type="button" onclick="closePreviewModal()" 
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium flex items-center gap-2">
                <i class="ph-fill ph-arrow-left"></i>
                Go Back & Edit
              </button>
              <button type="button" onclick="confirmAndSubmit()" 
                class="px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-yellow-400 hover:text-black transition font-medium flex items-center gap-2 shadow-md hover:shadow-lg">
                <i class="ph-fill ph-check-circle"></i>
                Confirm & Submit
              </button>
            </div>
          </div>
        </div>
      `;

      // Insert modal into body
      document.body.insertAdjacentHTML('beforeend', modalHTML);

      // Override form submission
      const originalSubmitButton = form.querySelector('button[type="submit"]');
      if (!originalSubmitButton) return;

      originalSubmitButton.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Validate form first
        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        // Show preview modal
        openPreviewModal();
      });
    });

    function openPreviewModal() {
      const form = document.querySelector('form[data-preview-enabled]');
      const modal = document.getElementById('previewModal');
      const content = document.getElementById('previewContent');
      
      if (!form || !modal || !content) return;

      // Generate preview content based on form type
      const formType = form.getAttribute('data-form-type');
      let previewHTML = '';

      switch(formType) {
        case 'adoption':
          previewHTML = generateAdoptionPreview(form);
          break;
        case 'surrender':
          previewHTML = generateSurrenderPreview(form);
          break;
        case 'missing':
          previewHTML = generateMissingPreview(form);
          break;
        case 'abuse':
          previewHTML = generateAbusePreview(form);
          break;
      }

      content.innerHTML = previewHTML;
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    // Close preview modal
    function closePreviewModal() {
      const modal = document.getElementById('previewModal');
      if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      }
    }

    // Confirm and actually submit the form
    function confirmAndSubmit() {
      const form = document.querySelector('form[data-preview-enabled]');
      const confirmButton = document.querySelector('#previewModal button[onclick="confirmAndSubmit()"]');
      
      if (!form) return;

      // Disable the confirm button and show loading state
      if (confirmButton) {
        confirmButton.disabled = true;
        confirmButton.classList.add('opacity-50', 'cursor-not-allowed');
        confirmButton.innerHTML = `
          <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Submitting...
        `;
      }

      // Disable the back button as well
      const backButton = document.querySelector('#previewModal button[onclick="closePreviewModal()"]');
      if (backButton) {
        backButton.disabled = true;
        backButton.classList.add('opacity-50', 'cursor-not-allowed');
      }

      // Remove the preview prevention and submit
      form.removeAttribute('data-preview-enabled');
      form.submit();
    }

    // Helper function to create preview sections
    function createPreviewSection(title, icon, fields) {
      let html = `
        <div class="mb-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
            <i class="ph-fill ph-${icon} mr-2 text-orange-500"></i>${title}
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      `;

      fields.forEach(field => {
        const fullWidth = field.fullWidth ? 'md:col-span-2' : '';
        html += `
          <div class="${fullWidth}">
            <p class="text-sm font-medium text-gray-600 mb-1">${field.label}</p>
            <p class="text-base text-gray-900 bg-gray-50 px-3 py-2 rounded border border-gray-200">${field.value || 'Not provided'}</p>
          </div>
        `;
      });

      html += `
          </div>
        </div>
      `;

      return html;
    }

    // Helper function to preview files
    function createFilePreview(label, inputName, maxPreview = 3) {
      const input = document.querySelector(`input[name="${inputName}"], input[name="${inputName}[]"]`);
      if (!input || !input.files || input.files.length === 0) {
        return `
          <div class="mb-4">
            <p class="text-sm font-medium text-gray-600 mb-2">${label}</p>
            <p class="text-sm text-gray-500 italic">No files uploaded</p>
          </div>
        `;
      }

      let html = `
        <div class="mb-4">
          <p class="text-sm font-medium text-gray-600 mb-2">${label} (${input.files.length} file${input.files.length > 1 ? 's' : ''})</p>
          <div class="grid grid-cols-3 gap-2">
      `;

      const filesToShow = Math.min(input.files.length, maxPreview);
      for (let i = 0; i < filesToShow; i++) {
        const file = input.files[i];
        if (file.type.startsWith('image/')) {
          const url = URL.createObjectURL(file);
          html += `
            <div class="relative">
              <img src="${url}" class="w-full h-24 object-cover rounded border border-gray-300" />
              <span class="absolute bottom-1 right-1 bg-black bg-opacity-50 text-white text-xs px-1 rounded">${i + 1}</span>
            </div>
          `;
        } else {
          html += `
            <div class="flex items-center justify-center h-24 bg-gray-100 rounded border border-gray-300">
              <i class="ph-fill ph-file text-gray-400 text-3xl"></i>
            </div>
          `;
        }
      }

      if (input.files.length > maxPreview) {
        html += `
          <div class="flex items-center justify-center h-24 bg-gray-100 rounded border border-gray-300">
            <span class="text-sm text-gray-600">+${input.files.length - maxPreview} more</span>
          </div>
        `;
      }

      html += `
          </div>
        </div>
      `;

      return html;
    }

    // Generate adoption form preview
    function generateAdoptionPreview(form) {
      const formData = new FormData(form);
      
      let html = createPreviewSection('Personal Information', 'user-circle', [
        { label: 'Full Name', value: formData.get('full_name') },
        { label: 'Email', value: formData.get('email') },
        { label: 'Birthdate', value: formData.get('birthdate') },
        { label: 'Age', value: formData.get('age') },
        { label: 'Contact Number', value: formData.get('contact_number') },
        { label: 'Address', value: formData.get('address') },
        { label: 'Civil Status', value: formData.get('civil_status') },
        { label: 'Citizenship', value: formData.get('citizenship') }
      ]);

      html += createPreviewSection('Pet Information', 'paw-print', [
        { label: 'Reason for Adoption', value: formData.get('reason_for_adoption'), fullWidth: true },
        { label: 'Visit Veterinarian', value: formData.get('visit_veterinarian') },
        { label: 'Existing Pets', value: formData.get('existing_pets') }
      ]);

      html += createFilePreview('Valid ID', 'valid_id', 1);

      return html;
    }

    // Generate surrender form preview
    function generateSurrenderPreview(form) {
      const formData = new FormData(form);
      
      let html = createPreviewSection('Your Information', 'user-circle', [
        { label: 'Full Name', value: formData.get('full_name') },
        { label: 'Email', value: formData.get('email') },
        { label: 'Birthdate', value: formData.get('birthdate') },
        { label: 'Age', value: formData.get('age') },
        { label: 'Contact Number', value: formData.get('contact_number') },
        { label: 'Address', value: formData.get('address') },
        { label: 'Civil Status', value: formData.get('civil_status') },
        { label: 'Citizenship', value: formData.get('citizenship') }
      ]);

      html += createPreviewSection('Animal Information', 'paw-print', [
        { label: 'Animal Type', value: formData.get('animal_type') === 'domestic' ? 'Domestic Animal (Cat/Dog)' : 'Wild/Endangered/Other Animal' },
        { label: 'Species', value: formData.get('species') },
        { label: 'Pet Name', value: formData.get('pet_name') || 'Not provided' },
        { label: 'Breed', value: formData.get('breed') || 'Not provided' },
        { label: 'Sex', value: formData.get('sex') },
        { label: 'Reason for Surrendering', value: formData.get('reason'), fullWidth: true }
      ]);

      html += createFilePreview('Valid ID', 'valid_id', 1);
      html += createFilePreview('Animal Photos', 'animal_photos[]', 5);

      return html;
    }

    // Generate missing pet form preview
    function generateMissingPreview(form) {
      const formData = new FormData(form);
      
      let html = createPreviewSection('Your Information', 'user-circle', [
        { label: 'Your Name', value: formData.get('owner_name') },
        { label: 'Contact Number', value: formData.get('contact_no') }
      ]);

      html += createPreviewSection('Pet Information', 'paw-print', [
        { label: 'Pet\'s Name', value: formData.get('pet_name') },
        { label: 'Last Seen Date', value: formData.get('last_seen_date') },
        { label: 'Last Seen Location', value: formData.get('last_seen_location'), fullWidth: true },
        { label: 'Description', value: formData.get('pet_description'), fullWidth: true }
      ]);

      html += createFilePreview('Valid ID', 'valid_id', 1);
      html += createFilePreview('Pet Photos', 'pet_photos[]', 5);
      html += createFilePreview('Location Photos', 'location_photos[]', 5);

      return html;
    }

    // Generate abuse/stray report preview
    function generateAbusePreview(form) {
      const formData = new FormData(form);
      
      let html = createPreviewSection('Reporter Information', 'user-circle', [
        { label: 'Full Name', value: formData.get('full_name') || 'Anonymous' },
        { label: 'Contact Number', value: formData.get('contact_no') }
      ]);

      html += createPreviewSection('Incident Information', 'map-pin', [
        { label: 'Location', value: formData.get('incident_location') },
        { label: 'Date', value: formData.get('incident_date') },
        { label: 'Type of Animal', value: formData.get('species') },
        { label: 'Animal Condition', value: formData.get('animal_condition') },
        { label: 'Additional Notes', value: formData.get('additional_notes'), fullWidth: true }
      ]);

      html += createFilePreview('Valid ID', 'valid_id', 1);
      html += createFilePreview('Incident Photos', 'incident_photos[]', 5);

      return html;
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
      const modal = document.getElementById('previewModal');
      if (e.target === modal) {
        closePreviewModal();
      }
    });

    class ImageCompressor {
      constructor(options = {}) {
        this.maxFileSize = options.maxFileSize || 15 * 1024 * 1024; // 15MB
        this.targetSize = options.targetSize || 200 * 1024; // 200KB
        this.maxWidth = options.maxWidth || 1200;
        this.maxHeight = options.maxHeight || 1200;
        this.initialQuality = options.initialQuality || 0.85;
        this.minQuality = options.minQuality || 0.1;
      }

      /**
      * Validate file size before processing
      */
      validateFileSize(file) {
        if (file.size > this.maxFileSize) {
          throw new Error(
            `File "${file.name}" is too large (${this.formatFileSize(file.size)}). Maximum allowed size is ${this.formatFileSize(this.maxFileSize)}.`
          );
        }
        return true;
      }

      /**
      * Validate file type
      */
      validateFileType(file) {
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        if (!validTypes.includes(file.type)) {
          throw new Error(`File "${file.name}" has an invalid type. Only JPEG, PNG, GIF, WebP, and SVG are allowed.`);
        }
        return true;
      }

      /**
      * Compress a single image file
      */
      async compressImage(file) {
        try {
          // Validate file
          this.validateFileSize(file);
          this.validateFileType(file);

          // Skip compression for SVG files
          if (file.type === 'image/svg+xml') {
            return file;
          }

          // Load image
          const img = await this.loadImage(file);
          
          // Calculate new dimensions
          const dimensions = this.calculateDimensions(img.width, img.height);
          
          // Compress image
          const compressedBlob = await this.compressToTarget(img, dimensions, file.type);
          
          // Create new file from blob
          const compressedFile = new File(
            [compressedBlob],
            file.name.replace(/\.[^/.]+$/, '.webp'), // Change extension to webp
            { type: 'image/webp' }
          );

          return compressedFile;
        } catch (error) {
          throw error;
        }
      }

      /**
      * Load image from file
      */
      loadImage(file) {
        return new Promise((resolve, reject) => {
          const reader = new FileReader();
          reader.onload = (e) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = () => reject(new Error('Failed to load image'));
            img.src = e.target.result;
          };
          reader.onerror = () => reject(new Error('Failed to read file'));
          reader.readAsDataURL(file);
        });
      }

      /**
      * Calculate new dimensions maintaining aspect ratio
      */
      calculateDimensions(width, height) {
        let newWidth = width;
        let newHeight = height;

        if (width > this.maxWidth || height > this.maxHeight) {
          const aspectRatio = width / height;
          
          if (width > height) {
            newWidth = this.maxWidth;
            newHeight = this.maxWidth / aspectRatio;
          } else {
            newHeight = this.maxHeight;
            newWidth = this.maxHeight * aspectRatio;
          }
        }

        return { width: Math.round(newWidth), height: Math.round(newHeight) };
      }

      /**
      * Compress image to target size using binary search
      */
      async compressToTarget(img, dimensions, originalType) {
        const canvas = document.createElement('canvas');
        canvas.width = dimensions.width;
        canvas.height = dimensions.height;
        
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, dimensions.width, dimensions.height);

        let quality = this.initialQuality;
        let blob = await this.canvasToBlob(canvas, quality);

        // If already under target, return
        if (blob.size <= this.targetSize) {
          return blob;
        }

        // Binary search for optimal quality
        let minQ = this.minQuality;
        let maxQ = quality;
        let iterations = 0;
        const maxIterations = 10;

        while (iterations < maxIterations && Math.abs(blob.size - this.targetSize) > this.targetSize * 0.1) {
          quality = (minQ + maxQ) / 2;
          blob = await this.canvasToBlob(canvas, quality);

          if (blob.size > this.targetSize) {
            maxQ = quality;
          } else {
            minQ = quality;
          }

          iterations++;
        }

        return blob;
      }

      /**
      * Convert canvas to blob
      */
      canvasToBlob(canvas, quality) {
        return new Promise((resolve) => {
          canvas.toBlob(
            (blob) => resolve(blob),
            'image/webp',
            quality
          );
        });
      }

      /**
      * Format file size for display
      */
      formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
      }

      /**
      * Compress multiple files
      */
      async compressFiles(files) {
        const results = [];
        const errors = [];

        for (let i = 0; i < files.length; i++) {
          try {
            const compressed = await this.compressImage(files[i]);
            results.push({
              original: files[i],
              compressed: compressed,
              originalSize: files[i].size,
              compressedSize: compressed.size,
              reduction: ((1 - compressed.size / files[i].size) * 100).toFixed(1)
            });
          } catch (error) {
            errors.push({
              file: files[i],
              error: error.message
            });
          }
        }

        return { results, errors };
      }
    }

    function initImageCompression() {
      const compressor = new ImageCompressor({
        maxFileSize: 15 * 1024 * 1024, // 15MB
        targetSize: 200 * 1024, // 200KB
        maxWidth: 1200,
        maxHeight: 1200
      });

      // Find all file inputs that need compression
      const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');

      fileInputs.forEach(input => {
        // Store original files for reference
        let originalFiles = null;
        let compressedFiles = null;

        // Create a hidden container for compression status
        const statusDiv = document.createElement('div');
        statusDiv.className = 'compression-status mt-2 text-sm';
        statusDiv.style.display = 'none';
        input.parentElement.appendChild(statusDiv);

        input.addEventListener('change', async function(e) {
          const files = Array.from(e.target.files);
          
          if (files.length === 0) {
            statusDiv.style.display = 'none';
            return;
          }

          // Show loading state
          statusDiv.style.display = 'block';
          statusDiv.innerHTML = '<p class="text-blue-600">⏳ Compressing images...</p>';

          try {
            // Compress files
            const { results, errors } = await compressor.compressFiles(files);

            // Show errors if any
            if (errors.length > 0) {
              const errorMessages = errors.map(e => `❌ ${e.error}`).join('<br>');
              statusDiv.innerHTML = `<div class="text-red-600">${errorMessages}</div>`;
              
              // Clear input
              e.target.value = '';
              return;
            }

            // Create DataTransfer to update file input
            const dataTransfer = new DataTransfer();
            results.forEach(result => {
              dataTransfer.items.add(result.compressed);
            });

            // Update input files
            e.target.files = dataTransfer.files;
            compressedFiles = dataTransfer.files;

            // Show success message with compression stats
            const totalOriginal = results.reduce((sum, r) => sum + r.originalSize, 0);
            const totalCompressed = results.reduce((sum, r) => sum + r.compressedSize, 0);
            const avgReduction = ((1 - totalCompressed / totalOriginal) * 100).toFixed(1);

            statusDiv.innerHTML = `
              <div class="text-green-600">
                ✓ ${results.length} image(s) compressed successfully<br>
              </div>
            `;

          } catch (error) {
            statusDiv.innerHTML = `<p class="text-red-600">❌ ${error.message}</p>`;
            e.target.value = '';
          }
        });
      });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initImageCompression);
    } else {
      initImageCompression();
    }

    // Export for use in modules
    if (typeof module !== 'undefined' && module.exports) {
      module.exports = { ImageCompressor, initImageCompression };
    }
  </script>
</x-layout>