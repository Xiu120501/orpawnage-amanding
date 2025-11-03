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

      <!-- Process Steps Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <!-- Step 1 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">1</div>
              <h4 class="font-semibold text-lg leading-tight">Submit Form</h4>
            </div>
            <p class="text-sm text-gray-700">Complete the surrender application with all required information about you and your animal.</p>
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
            <p class="text-sm text-gray-700">Our team reviews your application and contacts you to arrange drop-off or animal retrieval.</p>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">4</div>
              <h4 class="font-semibold text-lg leading-tight">Verification</h4>
            </div>
            <p class="text-sm text-gray-700">Bring valid ID and transaction number. We'll verify information and complete the handover.</p>
          </div>
        </div>

        <!-- Step 5 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">5</div>
              <h4 class="font-semibold text-lg leading-tight">Complete</h4>
            </div>
            <p class="text-sm text-gray-700">Surrender is finalized. You'll receive confirmation and your animal begins care with us.</p>
          </div>
        </div>

        <!-- Info Banner -->
        <div class="md:col-span-2 lg:col-span-5">
          <div class="h-full bg-pink-500/10 border border-pink-400 rounded-lg p-6 text-pink-700 shadow-md">
            <div class="flex items-center gap-4">
              <i class="ph-fill ph-heart text-2xl mt-1 flex-shrink-0"></i>
              <div>
                <h4 class="font-semibold text-lg mb-2">Need Help?</h4>
                <p class="text-sm text-pink-700">Check your emails carefully, meet all deadlines, and bring required documents for verification. If you have questions at any stage, contact us.</p>
              </div>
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

        <form method="POST" action="/services/surrender" enctype="multipart/form-data" class="space-y-8">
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
                  placeholder="Your contact number (e.g., 09123456789)" pattern="^09\d{9}$" maxlength="11" value="{{ old('contact_number', auth()->user()->contact_number ?? '') }}" required />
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
                <label for="species" class="block text-sm font-medium text-gray-700 mb-1">
                  Species <span class="text-red-500">*</span>
                </label>
                <input type="text" id="species" name="species" placeholder="Enter the type of animal"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  value="{{ old('species') }}" required />
                <x-form-error name="species" />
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
                  <option value="" disabled selected>Select the sex</option>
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
                    Valid ID Image <span class="text-red-500">*</span> (Max 5MB)
                  </label>
                  <button type="button" onclick="openValidIdModal()"
                    class="text-sm text-orange-600 hover:text-orange-700 font-medium cursor-pointer">
                    View Accepted IDs
                  </button>
                </div>
                <input type="file" name="valid_id"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100"
                  required />
                <x-form-error name="valid_id" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Animal Photos <span class="text-red-500">*</span> (Max 5, 5MB each)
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
                    class="mt-1 h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                  <label for="declaration" class="block text-sm text-gray-700">
                    I certify that the information provided is true and accurate. I understand that by surrendering this animal, I transfer all ownership rights to the shelter and cannot reclaim the animal after completion. <span class="text-red-500">*</span>
                  </label>
                </div>
                <x-form-error name="declaration" />
              </div>

              <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex items-start gap-3">
                  <input type="checkbox" name="terms_agreement" id="terms_agreement"
                    class="mt-1 w-4 h-4 text-orange-500 bg-gray-100 border-gray-300 rounded focus:ring-orange-500 focus:ring-2" required />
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

    document.addEventListener('DOMContentLoaded', function() {
      setupImageUpload('animal_photos_input', 'animalPhotosPreviews', 'addAnimalPhotosBtn');
    });
  </script>
</x-layout>