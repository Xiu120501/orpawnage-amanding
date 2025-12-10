<x-layout>
  <!-- ========== START OF HERO SECTION ========== -->
  <section class="relative min-h-[70vh] flex items-center justify-center bg-gray-900 overflow-hidden" id="mainContent">
    <!-- Background image with darker overlay -->
    <div class="absolute inset-0 w-full h-full">
      <img src="{{ asset('images/missing.png') }}" alt="Missing Pet"
        class="w-full h-full object-cover object-center brightness-50" />
      <div class="absolute inset-0 bg-black/40"></div>
    </div>

    <!-- Content container -->
    <div class="container mx-auto px-6 sm:px-8 relative z-10 text-center">
      <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white leading-tight mb-6">
          <span class="block">Lost Your Pet?</span>
          <span class="text-yellow-400 block">We're Here to Help You Find Them</span>
        </h1>

        <p class="text-lg sm:text-xl text-white/90 mb-10 max-w-2xl mx-auto leading-relaxed">
          Report your missing pet and we'll spread the word to our community. Together, we can bring them home.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <a href="#reportForm"
            class="px-8 py-3 bg-orange-500 hover:bg-yellow-500 text-white font-medium rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center">
            <i class="ph-fill ph-clipboard-text mr-2"></i>Post a Missing Pet
          </a>
          <a href="/missing-pets-browse"
            class="px-8 py-3 bg-white/10 hover:bg-yellow-500/20 text-white font-medium rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center border border-white/20">
            <i class="ph-fill ph-magnifying-glass mr-2"></i>Browse Missing Pets
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- ========== END OF HERO SECTION ========== -->

  <!-- ========== START OF INFO SECTION ========== -->
  <section class="bg-gray-100 pt-12 pb-6 px-6 sm:px-8" id="missingInfo">
    <div class="max-w-5xl mx-auto text-center mb-10">
      <h2 class="text-3xl sm:text-4xl font-bold text-gray-800">How It Works</h2>
      <p class="mt-4 text-gray-600">Help us help you find your missing pet. <i class="ph-fill ph-paw-print mr-1 text-orange-500"></i></p>
    </div>

    <!-- Process Steps Grid -->
    <div class="max-w-6xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Step 1 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">1</div>
              <h4 class="font-semibold text-lg leading-tight">Submit Report</h4>
            </div>
            <p class="text-sm text-gray-700">Fill out the missing pet report form with all details about your pet and where they were last seen.</p>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">2</div>
              <h4 class="font-semibold text-lg leading-tight">Team Review</h4>
            </div>
            <p class="text-sm text-gray-700">Our team reviews your submission to ensure all information is complete and accurate.</p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">3</div>
              <h4 class="font-semibold text-lg leading-tight">Post Approved</h4>
            </div>
            <p class="text-sm text-gray-700">Once approved, your missing pet report will be posted on our website for the community to see. You can view it <a href="/missing-pets-browse" class="text-blue-500">here</a>.</p>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">4</div>
              <h4 class="font-semibold text-lg leading-tight">Community Help</h4>
            </div>
            <p class="text-sm text-gray-700">Our community will help search for your pet. You can repost every 5 days if needed. <strong>Please avoid submitting new report for the same pet.</strong></p>
          </div>
        </div>

        <!-- Info Banner -->
        <div class="md:col-span-2 lg:col-span-4">
          <div class="h-full bg-orange-500/10 border border-orange-400 rounded-lg p-6 text-orange-700 shadow-md">
            <div class="flex items-center gap-4">
              <i class="ph-fill ph-info text-2xl mt-1 flex-shrink-0"></i>
              <div>
                <h4 class="font-semibold text-lg mb-2">Important Reminders</h4>
                <p class="text-sm text-orange-700">Please remember to mark your pet as found or take down the post once your pet is safely home. You can repost every 5 days if your pet is still missing. Check your transactions regularly for updates.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ========== END OF INFO SECTION ========== -->

  <!-- ========== START OF REPORT FORM SECTION ========== -->
  <section class="pt-12 pb-12 px-4 sm:px-6 relative overflow-hidden bg-gray-50" id="reportForm">
    <div class="max-w-4xl mx-auto">
      <div class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8 shadow-md">
        <!-- Form Header -->
        <div class="mb-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2 flex items-center">
            <i class="ph-fill ph-clipboard-text mr-2 text-orange-500"></i>Report Missing Pet
          </h2>
          <p class="text-gray-600">Fill out the form below to report your missing pet. All fields marked with <span class="text-red-500">*</span> are required.</p>
        </div>

        @if (session('success'))
        <div id="alert-3"
          class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400"
          role="alert">
          <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
            viewBox="0 0 20 20">
            <path
              d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
          </svg>
          <span class="sr-only">Info</span>
          <div class="ms-3 text-sm font-medium">
            {!! session('success') !!}
          </div>
          <button type="button"
            class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8"
            data-dismiss-target="#alert-3" aria-label="Close">
            <span class="sr-only">Close</span>
            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
            </svg>
          </button>
        </div>
        @endif

        @if (session('error') || $errors->any())
        <div id="alert-error"
          class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border-l-4 border-red-400" role="alert">
          <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
            viewBox="0 0 20 20">
            <path
              d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
          </svg>
          <span class="sr-only">Info</span>
          <div class="ms-3 text-sm font-medium">
            {{ session('error') ?? 'Please correct the errors below.' }}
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

        <form method="POST" action="/report/missing-pet" id="missingForm" enctype="multipart/form-data" class="space-y-8" data-preview-enabled="true" data-form-type="missing">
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
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Your Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="owner_name" value="{{ old('owner_name') }}" required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="Enter your full name" />
                <x-form-error name="owner_name" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Contact Number <span class="text-red-500">*</span>
                </label>
                <input type="text" name="contact_no" value="{{ old('contact_number') }}" required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="09123456789" pattern="^09\d{9}$" maxlength="11" />
                <x-form-error name="contact_no" />
              </div>
            </div>
          </div>

          <!-- Section 2: Pet Information -->
          <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
                  <i class="ph-fill ph-paw-print mr-2 text-orange-500"></i>Pet Information
              </h3>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Pet's Name <span class="text-red-500">*</span>
                      </label>
                      <input type="text" name="pet_name" value="{{ old('pet_name') }}" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          placeholder="Enter pet's name" />
                      <x-form-error name="pet_name" />
                  </div>

                  <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Species <span class="text-red-500">*</span>
                      </label>
                      <select name="pet_species" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400">
                          <option value="">Select species</option>
                          <option value="dog" {{ old('pet_species') == 'dog' ? 'selected' : '' }}>Dog</option>
                          <option value="cat" {{ old('pet_species') == 'cat' ? 'selected' : '' }}>Cat</option>
                          <option value="other" {{ old('pet_species') == 'other' ? 'selected' : '' }}>Other</option>
                      </select>
                      <x-form-error name="pet_species" />
                  </div>

                  <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Age <span class="text-red-500">*</span>
                      </label>
                      <input type="text" name="pet_age" value="{{ old('pet_age') }}" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          placeholder="e.g., 3 years, 5 months" />
                      <x-form-error name="pet_age" />
                  </div>

                  <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Sex <span class="text-red-500">*</span>
                      </label>
                      <select name="pet_sex" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400">
                          <option value="">Select sex</option>
                          <option value="male" {{ old('pet_sex') == 'male' ? 'selected' : '' }}>Male</option>
                          <option value="female" {{ old('pet_sex') == 'female' ? 'selected' : '' }}>Female</option>
                          <option value="unknown" {{ old('pet_sex') == 'unknown' ? 'selected' : '' }}>Unknown</option>
                      </select>
                      <x-form-error name="pet_sex" />
                  </div>

                  <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Breed <span class="text-red-500">*</span>
                      </label>
                      <input type="text" name="pet_breed" value="{{ old('pet_breed') }}" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          placeholder="e.g., Golden Retriever, Persian, Mixed" />
                      <x-form-error name="pet_breed" />
                  </div>

                  <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Color/Markings <span class="text-red-500">*</span>
                      </label>
                      <input type="text" name="pet_color" value="{{ old('pet_color') }}" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          placeholder="e.g., Brown with white patches, Black, Gray tabby" />
                      <x-form-error name="pet_color" />
                  </div>

                  <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Last Seen Date <span class="text-red-500">*</span>
                      </label>
                      <input type="date" name="last_seen_date" value="{{ old('last_seen_date') }}" required
                          max="{{ date('Y-m-d') }}"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" />
                      <x-form-error name="last_seen_date" />
                  </div>

                  <div class="md:col-span-2">
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Last Seen Location <span class="text-red-500">*</span>
                      </label>
                      <input type="text" name="last_seen_location" value="{{ old('last_seen_location') }}" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                          placeholder="Enter the last known location (street, barangay, city)" />
                      <x-form-error name="last_seen_location" />
                  </div>

                  <div class="md:col-span-2">
                      <label class="block text-sm font-medium text-gray-700 mb-1">
                          Message/Description <span class="text-red-500">*</span>
                      </label>
                      <textarea name="pet_description" id="pet_description" rows="8" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400 whitespace-pre-wrap"
                          placeholder="Describe your pet (distinctive features, personality, any medical conditions, etc.). You may also include reward information or any other relevant details that might help in finding your pet.">{{ old('pet_description') }}</textarea>
                      <p class="text-xs text-gray-500 mt-1">
                          <i class="ph-fill ph-info mr-1"></i>Describe your pet in detail. Include any unique markings, behaviors, or other identifying features.
                      </p>
                      <x-form-error name="pet_description" />
                  </div>
              </div>
          </div>

          <!-- Section 3: Documentation -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
              <i class="ph-fill ph-file mr-2 text-orange-500"></i>Documentation
            </h3>

            <!-- Privacy Notice for Valid ID -->
            <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
              <div class="flex items-start">
                <div class="flex-shrink-0">
                  <i class="ph-fill ph-shield-check text-blue-600 text-xl"></i>
                </div>
                <div class="ml-3">
                  <h5 class="text-sm font-semibold text-blue-800 mb-1">Your Privacy is Protected</h5>
                  <p class="text-xs text-blue-700 leading-relaxed">
                    Your ID is used solely for identity verification and eligibility confirmation. We do not share,
                    sell, or use your ID for any other purpose. All documents are securely stored and handled in
                    accordance with our <a href="/privacy-policy" class="underline font-medium hover:text-blue-900"
                      target="_blank">Privacy Policy</a>.
                  </p>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <div class="flex justify-between items-center mb-1">
                  <label class="block text-sm font-medium text-gray-600">
                    Valid ID (Max 15MB) <span class="text-red-500">*</span>
                  </label>
                  <button type="button" onclick="openValidIdModal()"
                    class="text-sm text-orange-600 hover:text-orange-700 font-medium cursor-pointer">
                    View Accepted IDs
                  </button>
                </div>
                <input type="file" name="valid_id" accept="image/*" required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" />
                <x-form-error name="valid_id" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Pet Photos (Max 5, Max 15MB each) <span class="text-red-500">*</span>
                </label>
                <input type="file" name="pet_photos[]" id="pet_photos_input" multiple accept="image/*" class="hidden"
                  required />
                <div id="petPhotosPreviews" class="my-2 grid grid-cols-3 gap-2"></div>
                <button type="button" id="addPetPhotosBtn"
                  class="px-4 py-2 bg-orange-100 text-orange-700 text-sm font-medium rounded-md border border-orange-300 hover:bg-orange-200 transition w-fit flex items-center gap-2">
                  <i class="ph-fill ph-plus-circle"></i> Add Pet Photos
                </button>
                <p class="text-xs text-gray-500 mt-1">Clear, recent photos help the community identify your pet.</p>
                <x-form-error name="pet_photos" />
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Location Photos (Optional, Max 5, Max 15MB each)
                </label>
                <input type="file" name="location_photos[]" id="location_photos_input" multiple accept="image/*"
                  class="hidden" />
                <div id="locationPhotosPreviews" class="my-2 grid grid-cols-3 gap-2"></div>
                <button type="button" id="addLocationPhotosBtn"
                  class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition w-fit flex items-center gap-2">
                  <i class="ph-fill ph-plus-circle"></i> Add Location Photos
                </button>
                <p class="text-xs text-gray-500 mt-1">Photos of the area where your pet was last seen can help others recognize the location.</p>
                <x-form-error name="location_photos" />
              </div>
            </div>
          </div>

          <!-- Section 4: Agreements -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
              <i class="ph-fill ph-hand-palm mr-2 text-orange-500"></i>Agreements
            </h3>

            <div class="space-y-4">
              <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex items-start gap-3">
                  <input type="checkbox" name="terms_agreement" id="terms_agreement"
                    class="mt-1 w-4 h-4 text-orange-500 bg-orange-200 border-orange-300 rounded focus:ring-orange-500 focus:ring-2"
                    required />
                  <label for="terms_agreement" class="text-sm text-gray-700 leading-relaxed">
                    I have read and agree to the <a href="/terms-and-conditions" target="_blank"
                      class="text-orange-600 hover:text-orange-700 font-medium underline">Terms and Conditions</a> and
                    <a href="/privacy-policy" target="_blank"
                      class="text-orange-600 hover:text-orange-700 font-medium underline">Privacy Policy</a> of
                    OrPAWnage. I understand that the information I provide will be used solely for processing my missing
                    pet report. <span class="text-red-500">*</span>
                  </label>
                </div>
                <x-form-error name="terms_agreement" />
              </div>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="flex justify-end pt-4">
            @auth
            <button type="submit" id="missingSubmit"
              class="px-8 py-3 bg-orange-500 text-white text-sm font-medium rounded-lg hover:bg-yellow-400 hover:text-black transition duration-300 flex items-center justify-center shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
              <i class="ph-fill ph-paper-plane-tilt mr-2"></i>Submit Report
            </button>
            @endauth

            @guest
            <button type="button" disabled
              class="px-8 py-3 bg-gray-500 text-white text-sm font-medium rounded-lg cursor-not-allowed opacity-50 flex items-center justify-center shadow-md">
              <i class="ph-fill ph-lock mr-2"></i>Login to Submit
            </button>
            @endguest
          </div>
        </form>
      </div>
    </div>
  </section>
  <!-- ========== END OF REPORT FORM SECTION ========== -->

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

  <script>
  // ========================================
  // MODAL FUNCTIONS
  // ========================================

  function openValidIdModal() {
    document.getElementById('validIdModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeValidIdModal() {
    document.getElementById('validIdModal').classList.add('hidden');
    document.body.style.overflow = '';
  }

  // ========================================
  // IMAGE UPLOAD FUNCTIONALITY
  // ========================================

  function setupImageUpload(inputId, previewContainerId, addButtonId, maxFiles = 5) {
    const input = document.getElementById(inputId);
    const previewContainer = document.getElementById(previewContainerId);
    const addMoreBtn = document.getElementById(addButtonId);
    
    if (!input || !previewContainer || !addMoreBtn) return;

    const dataTransfer = new DataTransfer();

    // Initialize button text
    updateButtonText();

    addMoreBtn.addEventListener('click', () => {
      input.click();
    });

    input.addEventListener('change', (event) => {
      const newFiles = Array.from(event.target.files);

      // Check total file count
      if (dataTransfer.files.length + newFiles.length > maxFiles) {
        alert(`You can upload a maximum of ${maxFiles} images.`);
        event.target.value = '';
        return;
      }

      // Process each new file
      newFiles.forEach((file) => {
        // Validate file type
        if (!file.type.match('image.*')) {
          alert(`File "${file.name}" is not an image. Please select image files only.`);
          return;
        }

        // Validate file size (15MB)
        if (file.size > 15 * 1024 * 1024) {
          alert(`File "${file.name}" is too large (${formatFileSize(file.size)}). Maximum size is 15MB.`);
          return;
        }

        // Add to DataTransfer
        dataTransfer.items.add(file);

        // Create preview
        createImagePreview(file, previewContainer);
      });

      // Update input files
      input.files = dataTransfer.files;
      
      // Update button text
      updateButtonText();
    });

    function createImagePreview(file, container) {
      const reader = new FileReader();
      
      reader.onload = function (e) {
        const previewDiv = document.createElement('div');
        previewDiv.className = 'relative group';

        const img = document.createElement('img');
        img.src = e.target.result;
        img.className = 'h-24 w-full object-cover rounded-lg border border-gray-300 group-hover:opacity-75 transition-opacity';
        img.alt = file.name;

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'absolute top-1 right-1 text-white bg-black bg-opacity-60 hover:bg-opacity-80 rounded-full p-1 text-xs transition-all opacity-0 group-hover:opacity-100';
        removeBtn.title = 'Remove this image';
        removeBtn.innerHTML = '<i class="ph-fill ph-x"></i>';
        
        removeBtn.onclick = function () {
          // Remove from DataTransfer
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
          previewDiv.remove();
          updateButtonText();
        };

        // File info overlay
        const infoDiv = document.createElement('div');
        infoDiv.className = 'absolute bottom-0 left-0 right-0 bg-black bg-opacity-60 text-white text-xs p-1 opacity-0 group-hover:opacity-100 transition-opacity';
        infoDiv.textContent = `${file.name} (${formatFileSize(file.size)})`;

        previewDiv.appendChild(img);
        previewDiv.appendChild(removeBtn);
        previewDiv.appendChild(infoDiv);
        container.appendChild(previewDiv);
      };
      
      reader.readAsDataURL(file);
    }

    function updateButtonText() {
      const currentCount = dataTransfer.files.length;
      const photoType = previewContainerId.includes('pet') ? 'Pet' : 'Location';
      
      if (currentCount === 0) {
        addMoreBtn.innerHTML = `<i class="ph-fill ph-plus-circle"></i> Add ${photoType} Photos`;
      } else {
        addMoreBtn.innerHTML = `<i class="ph-fill ph-plus-circle"></i> Add ${photoType} Photos (${currentCount}/${maxFiles})`;
      }
    }

    function formatFileSize(bytes) {
      if (bytes === 0) return '0 Bytes';
      const k = 1024;
      const sizes = ['Bytes', 'KB', 'MB', 'GB'];
      const i = Math.floor(Math.log(bytes) / Math.log(k));
      return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
  }

  // ========================================
  // IMAGE COMPRESSION CLASS
  // ========================================

  class ImageCompressor {
    constructor(options = {}) {
      this.maxFileSize = options.maxFileSize || 15 * 1024 * 1024;
      this.targetSize = options.targetSize || 200 * 1024;
      this.maxWidth = options.maxWidth || 1200;
      this.maxHeight = options.maxHeight || 1200;
      this.initialQuality = options.initialQuality || 0.85;
      this.minQuality = options.minQuality || 0.1;
      this.format = options.format || 'image/webp';
    }

    validateFileSize(file) {
      if (file.size > this.maxFileSize) {
        throw new Error(
          `File "${file.name}" is too large (${this.formatFileSize(file.size)}). Maximum allowed size is ${this.formatFileSize(this.maxFileSize)}.`
        );
      }
      return true;
    }

    validateFileType(file) {
      const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
      if (!validTypes.includes(file.type)) {
        throw new Error(`File "${file.name}" has an invalid type. Only JPEG, PNG, GIF, WebP, and SVG are allowed.`);
      }
      return true;
    }

    async compressImage(file) {
      try {
        this.validateFileSize(file);
        this.validateFileType(file);

        // Don't compress SVG files
        if (file.type === 'image/svg+xml') {
          return file;
        }

        const img = await this.loadImage(file);
        const dimensions = this.calculateDimensions(img.width, img.height);
        const compressedBlob = await this.compressToTarget(img, dimensions);
        
        const compressedFile = new File(
          [compressedBlob],
          this.getNewFileName(file.name),
          { type: this.format }
        );

        return compressedFile;
      } catch (error) {
        console.error('Compression error:', error);
        throw error;
      }
    }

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

      return { 
        width: Math.round(newWidth), 
        height: Math.round(newHeight) 
      };
    }

    async compressToTarget(img, dimensions) {
      const canvas = document.createElement('canvas');
      const ctx = canvas.getContext('2d');
      
      canvas.width = dimensions.width;
      canvas.height = dimensions.height;
      ctx.drawImage(img, 0, 0, dimensions.width, dimensions.height);

      let quality = this.initialQuality;
      let blob = await this.canvasToBlob(canvas, quality);

      // If already under target size, return
      if (blob.size <= this.targetSize) {
        return blob;
      }

      // Binary search for optimal quality
      let low = this.minQuality;
      let high = quality;
      let iterations = 0;
      const maxIterations = 10;

      while (iterations < maxIterations) {
        quality = (low + high) / 2;
        blob = await this.canvasToBlob(canvas, quality);

        if (blob.size > this.targetSize) {
          high = quality;
        } else {
          low = quality;
        }

        iterations++;
        
        // Check if we're close enough
        if (Math.abs(blob.size - this.targetSize) <= this.targetSize * 0.1) {
          break;
        }
      }

      return blob;
    }

    canvasToBlob(canvas, quality) {
      return new Promise((resolve) => {
        canvas.toBlob(
          (blob) => resolve(blob),
          this.format,
          quality
        );
      });
    }

    getNewFileName(originalName) {
      const ext = this.format.split('/')[1];
      const baseName = originalName.replace(/\.[^/.]+$/, '');
      return `${baseName}_compressed.${ext}`;
    }

    formatFileSize(bytes) {
      if (bytes === 0) return '0 Bytes';
      const k = 1024;
      const sizes = ['Bytes', 'KB', 'MB', 'GB'];
      const i = Math.floor(Math.log(bytes) / Math.log(k));
      return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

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

  // ========================================
  // PREVIEW MODAL FUNCTIONS
  // ========================================

  function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  function formatDate(dateString) {
    if (!dateString) return 'Not provided';
    try {
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      });
    } catch (e) {
      return dateString;
    }
  }

  function capitalizeFirst(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
  }

  function createPreviewSection(title, icon, fields) {
    let html = `
      <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
          <i class="ph-fill ph-${icon} mr-2 text-orange-500"></i>${title}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    `;
    
    fields.forEach(field => {
      const fullWidth = field.fullWidth ? 'md:col-span-2' : '';
      let value = field.value || field.value === 0 ? field.value : 'Not provided';
      
      // Format specific fields
      if (field.type === 'date') {
        value = formatDate(value);
      } else if (field.type === 'capitalize') {
        value = capitalizeFirst(value);
      }
      
      const displayValue = field.isHTML ? value : 
                         (field.multiline ? `<span class="whitespace-pre-line">${escapeHtml(value)}</span>` : 
                         escapeHtml(value));
      
      html += `
        <div class="${fullWidth}">
          <p class="text-sm font-medium text-gray-600 mb-1">${field.label}</p>
          <div class="text-base text-gray-900 bg-gray-50 px-3 py-2 rounded border border-gray-200 min-h-[42px] flex items-center">
            ${displayValue}
          </div>
        </div>
      `;
    });

    html += `
        </div>
      </div>
    `;

    return html;
  }

  function convertToFormattedHTML(text) {
    if (!text || text.trim() === '') {
      return '<span class="text-gray-400 italic">Not provided</span>';
    }
    
    let html = escapeHtml(text);
    
    // Apply rich text formatting
    html = html.replace(/^# (.+)$/gm, '<h3 class="text-lg font-bold mb-2 mt-4 text-gray-800">$1</h3>');
    html = html.replace(/^## (.+)$/gm, '<h4 class="text-base font-bold mb-2 mt-3 text-gray-700">$1</h4>');
    html = html.replace(/\*\*(.+?)\*\*/g, '<strong class="font-bold text-gray-900">$1</strong>');
    html = html.replace(/\*(.+?)\*/g, '<em class="italic">$1</em>');
    html = html.replace(/^• (.+)$/gm, '<li class="ml-4">$1</li>');
    html = html.replace(/(<li class="ml-4">.*<\/li>\n?)+/g, '<ul class="list-disc list-inside space-y-1 my-2">$&</ul>');
    html = html.replace(/^\d+\. (.+)$/gm, '<li class="ml-4">$1</li>');
    html = html.replace(/(<li class="ml-4">.*<\/li>\n?)+/g, '<ol class="list-decimal list-inside space-y-1 my-2">$&</ol>');
    html = html.replace(/^---$/gm, '<hr class="my-4 border-gray-300" />');
    html = html.replace(/\n\n/g, '</p><p class="mt-2">');
    html = html.replace(/\n/g, '<br>');
    
    return `<div class="rich-text-content">${html}</div>`;
  }

  function createFilePreview(label, inputName, maxPreview = 5) {
    const input = document.querySelector(`input[name="${inputName}"], input[name="${inputName}[]"]`);
    if (!input || !input.files || input.files.length === 0) {
      const isRequired = input && input.hasAttribute('required');
      if (isRequired) {
        return `
          <div class="mb-4">
            <p class="text-sm font-medium text-gray-600 mb-2">${label} <span class="text-red-500">*</span></p>
            <div class="text-sm text-red-500 italic bg-red-50 p-3 rounded border border-red-200 flex items-center">
              <i class="ph-fill ph-warning-circle mr-2"></i>
              Required - No files uploaded
            </div>
          </div>
        `;
      }
      return `
        <div class="mb-4">
          <p class="text-sm font-medium text-gray-600 mb-2">${label}</p>
          <div class="text-sm text-gray-500 italic bg-gray-50 p-3 rounded border border-gray-200">
            No files uploaded
          </div>
        </div>
      `;
    }

    let html = `
      <div class="mb-4">
        <p class="text-sm font-medium text-gray-600 mb-2">${label} 
          <span class="text-gray-400 text-xs">(${input.files.length} file${input.files.length > 1 ? 's' : ''})</span>
        </p>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2">
    `;

    const filesToShow = Math.min(input.files.length, maxPreview);
    for (let i = 0; i < filesToShow; i++) {
      const file = input.files[i];
      if (file.type.startsWith('image/')) {
        const url = URL.createObjectURL(file);
        html += `
          <div class="relative group cursor-pointer" onclick="openImageModal('${url}', '${escapeHtml(file.name)}')">
            <img src="${url}" class="w-full h-24 object-cover rounded border border-gray-300 group-hover:opacity-75 transition-opacity" />
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-200 rounded flex items-center justify-center opacity-0 group-hover:opacity-100">
              <span class="text-white text-xs font-medium">View</span>
            </div>
            <span class="absolute top-1 right-1 bg-black bg-opacity-75 text-white text-xs px-1 rounded text-[10px]">${i + 1}</span>
          </div>
        `;
      } else {
        html += `
          <div class="relative h-24 bg-gray-100 rounded border border-gray-300 flex flex-col items-center justify-center p-2">
            <i class="ph-fill ph-file text-gray-400 text-2xl mb-1"></i>
            <span class="text-xs text-gray-600 truncate w-full text-center">${escapeHtml(file.name)}</span>
          </div>
        `;
      }
    }

    if (input.files.length > maxPreview) {
      html += `
        <div class="h-24 bg-gray-100 rounded border border-gray-300 flex items-center justify-center">
          <div class="text-center">
            <i class="ph-fill ph-plus text-gray-400 text-2xl"></i>
            <p class="text-xs text-gray-600 mt-1">+${input.files.length - maxPreview} more</p>
          </div>
        </div>
      `;
    }

    html += `
        </div>
        <p class="text-xs text-gray-500 mt-1">Click on images to view full size</p>
      </div>
    `;

    return html;
  }

  function generateMissingPreview(form) {
    const formData = new FormData(form);
    
    const userInfoSection = createPreviewSection('Your Information', 'user-circle', [
      { label: 'Your Name', value: formData.get('owner_name') },
      { label: 'Contact Number', value: formData.get('contact_no') }
    ]);

    const petInfoSection = createPreviewSection('Pet Information', 'paw-print', [
      { label: 'Pet\'s Name', value: formData.get('pet_name') },
      { label: 'Species', value: capitalizeFirst(formData.get('pet_species')), type: 'capitalize' },
      { label: 'Age', value: formData.get('pet_age') },
      { label: 'Sex', value: capitalizeFirst(formData.get('pet_sex')), type: 'capitalize' },
      { label: 'Breed', value: formData.get('pet_breed') },
      { label: 'Color/Markings', value: formData.get('pet_color') },
      { label: 'Last Seen Date', value: formData.get('last_seen_date'), type: 'date' },
      { label: 'Last Seen Location', value: formData.get('last_seen_location'), fullWidth: true },
      { 
        label: 'Description', 
        value: convertToFormattedHTML(formData.get('pet_description')), 
        fullWidth: true, 
        multiline: true,
        isHTML: true
      }
    ]);

    const documentationSection = `
      <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
          <i class="ph-fill ph-file mr-2 text-orange-500"></i>Documentation
        </h3>
        ${createFilePreview('Valid ID', 'valid_id', 1)}
        ${createFilePreview('Pet Photos', 'pet_photos[]', 5)}
        ${createFilePreview('Location Photos', 'location_photos[]', 5)}
      </div>
    `;

    const agreementsSection = `
      <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
          <i class="ph-fill ph-hand-palm mr-2 text-orange-500"></i>Agreements
        </h3>
        <div class="flex items-start gap-3 bg-green-50 p-4 rounded-lg border border-green-200">
          <i class="ph-fill ph-check-circle text-green-500 text-xl mt-1 flex-shrink-0"></i>
          <div>
            <p class="font-medium text-gray-800">✓ Terms and Conditions Agreement</p>
            <p class="text-sm text-gray-600 mt-1">You have agreed to our Terms and Conditions and Privacy Policy</p>
          </div>
        </div>
      </div>
    `;

    return userInfoSection + petInfoSection + documentationSection + agreementsSection;
  }

  function openPreviewModal() {
    const form = document.querySelector('form[data-preview-enabled]');
    const modal = document.getElementById('previewModal');
    const content = document.getElementById('previewContent');
    
    if (!form || !modal || !content) return;

    // Validate form
    if (!form.checkValidity()) {
      form.reportValidity();
      
      // Find and focus first invalid field
      const firstInvalid = form.querySelector(':invalid');
      if (firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstInvalid.focus();
        
        // Add error styling
        firstInvalid.classList.add('border-red-500', 'ring-2', 'ring-red-200');
        setTimeout(() => {
          firstInvalid.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
        }, 3000);
      }
      return;
    }

    const formType = form.getAttribute('data-form-type');
    let previewHTML = '';

    if (formType === 'missing') {
      previewHTML = generateMissingPreview(form);
    }

    content.innerHTML = `
      <div class="space-y-6">
        <div class="p-4 bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-lg">
          <div class="flex items-start gap-3">
            <div class="flex-shrink-0">
              <i class="ph-fill ph-check-circle text-green-500 text-2xl"></i>
            </div>
            <div>
              <h3 class="font-bold text-gray-800 mb-1">All Required Fields Completed ✓</h3>
              <p class="text-sm text-gray-600">Please review your information below before submitting.</p>
            </div>
          </div>
        </div>
        
        ${previewHTML}
        
        <div class="p-4 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <i class="ph-fill ph-info text-blue-600 text-xl mt-1"></i>
            </div>
            <div class="ml-3">
              <h5 class="font-semibold text-blue-800 mb-1">Important Notice</h5>
              <p class="text-sm text-blue-700">
                <strong>You cannot edit this report after submission.</strong> If you need to make changes, 
                click "Go Back & Edit" below. Once submitted, our team will review your report and contact you 
                if additional information is needed.
              </p>
            </div>
          </div>
        </div>
      </div>
    `;
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closePreviewModal() {
    const modal = document.getElementById('previewModal');
    if (modal) {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  function confirmAndSubmit() {
    const form = document.querySelector('form[data-preview-enabled]');
    const confirmButton = document.querySelector('#previewModal button[onclick="confirmAndSubmit()"]');
    const backButton = document.querySelector('#previewModal button[onclick="closePreviewModal()"]');
    
    if (!form) return;

    // Disable buttons and show loading state
    if (confirmButton) {
      confirmButton.disabled = true;
      confirmButton.classList.add('opacity-50', 'cursor-not-allowed');
      confirmButton.innerHTML = `
        <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Processing Submission...
      `;
    }

    if (backButton) {
      backButton.disabled = true;
      backButton.classList.add('opacity-50', 'cursor-not-allowed');
    }

    // Add loading overlay to form
    const loadingOverlay = document.createElement('div');
    loadingOverlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center';
    loadingOverlay.innerHTML = `
      <div class="bg-white p-8 rounded-lg shadow-xl text-center">
        <svg class="animate-spin h-12 w-12 text-orange-500 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="text-lg font-semibold text-gray-800">Submitting Your Report...</p>
        <p class="text-sm text-gray-600 mt-2">Please wait while we process your submission</p>
      </div>
    `;
    document.body.appendChild(loadingOverlay);

    // Submit form
    setTimeout(() => {
      form.removeAttribute('data-preview-enabled');
      form.submit();
    }, 1500);
  }

  function openImageModal(imageSrc, imageName) {
    const modalHTML = `
      <div id="imagePreviewModal" class="fixed inset-0 bg-black bg-opacity-90 z-[70] flex items-center justify-center p-4">
        <div class="relative max-w-6xl w-full max-h-[90vh]">
          <button onclick="closeImageModal()" 
            class="absolute top-4 right-4 text-white hover:text-gray-300 z-10 bg-black bg-opacity-50 rounded-full p-3 transition-all hover:bg-opacity-70">
            <i class="ph-fill ph-x text-2xl"></i>
          </button>
          <div class="bg-white rounded-lg overflow-hidden">
            <div class="bg-gray-800 text-white px-4 py-2 text-sm">
              <i class="ph-fill ph-image mr-2"></i>${escapeHtml(imageName)}
            </div>
            <div class="flex items-center justify-center p-4 bg-black">
              <img src="${imageSrc}" class="max-w-full max-h-[70vh] object-contain" />
            </div>
          </div>
        </div>
      </div>
    `;
    
    // Remove any existing modal
    const existingModal = document.getElementById('imagePreviewModal');
    if (existingModal) {
      existingModal.remove();
    }
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    document.body.style.overflow = 'hidden';
  }

  function closeImageModal() {
    const modal = document.getElementById('imagePreviewModal');
    if (modal) {
      modal.remove();
      document.body.style.overflow = '';
    }
  }

  // ========================================
  // FORM VALIDATION
  // ========================================

  function initFormValidation() {
    const form = document.getElementById('missingForm');
    if (!form) return;

    // Phone number validation
    const phoneInput = form.querySelector('input[name="contact_no"]');
    if (phoneInput) {
      phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.startsWith('09') && value.length > 11) {
          value = value.substring(0, 11);
        }
        e.target.value = value;
        
        // Validate format
        const isValid = /^09\d{9}$/.test(value);
        if (value && !isValid) {
          e.target.classList.add('border-red-500', 'ring-2', 'ring-red-200');
        } else {
          e.target.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
        }
      });
    }

    // Date validation - cannot be future date
    const dateInput = form.querySelector('input[type="date"]');
    if (dateInput) {
      dateInput.max = new Date().toISOString().split('T')[0];
      
      dateInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate > today) {
          this.classList.add('border-red-500', 'ring-2', 'ring-red-200');
          alert('Last seen date cannot be today or in the future.');
          this.value = '';
        } else {
          this.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
        }
      });
    }

    // File validation
    const fileInputs = form.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
      input.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const maxSize = 15 * 1024 * 1024; // 15MB
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        
        for (const file of files) {
          if (file.size > maxSize) {
            alert(`File "${file.name}" exceeds the 15MB size limit.`);
            e.target.value = '';
            break;
          }
          
          if (!allowedTypes.includes(file.type)) {
            alert(`File "${file.name}" is not a valid image type. Please upload only images.`);
            e.target.value = '';
            break;
          }
        }
      });
    });

    // Real-time validation feedback
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
      input.addEventListener('blur', function() {
        if (!this.checkValidity()) {
          this.classList.add('border-red-500', 'ring-2', 'ring-red-200');
        } else {
          this.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
        }
      });
      
      input.addEventListener('input', function() {
        if (this.checkValidity()) {
          this.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
        }
      });
    });
  }

  // ========================================
  // SMOOTH SCROLLING
  // ========================================

  function initSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#') return;
        
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          const headerOffset = 80;
          const elementPosition = target.getBoundingClientRect().top;
          const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

          window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
          });
        }
      });
    });
  }

  // ========================================
  // AUTO-GROW TEXTAREA
  // ========================================

  function initAutoGrowTextarea() {
    const textarea = document.getElementById('pet_description');
    if (!textarea) return;

    function autoGrow() {
      textarea.style.height = 'auto';
      textarea.style.height = (textarea.scrollHeight) + 'px';
    }

    textarea.addEventListener('input', autoGrow);
    // Initial grow
    setTimeout(autoGrow, 100);
  }

  // ========================================
  // INITIALIZATION
  // ========================================

  document.addEventListener('DOMContentLoaded', function() {
    console.log('Missing Pet Form Initializing...');

    // Initialize image uploads
    setupImageUpload('pet_photos_input', 'petPhotosPreviews', 'addPetPhotosBtn', 5);
    setupImageUpload('location_photos_input', 'locationPhotosPreviews', 'addLocationPhotosBtn', 5);

    // Initialize image compression
    const compressor = new ImageCompressor();
    
    // Add compression to file inputs
    const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    fileInputs.forEach(input => {
      input.addEventListener('change', async function(e) {
        const files = Array.from(e.target.files);
        if (files.length === 0) return;

        const { results, errors } = await compressor.compressFiles(files);
        
        if (errors.length > 0) {
          alert(errors.map(e => e.error).join('\n'));
          e.target.value = '';
          return;
        }

        const dataTransfer = new DataTransfer();
        results.forEach(result => {
          dataTransfer.items.add(result.compressed);
        });

        e.target.files = dataTransfer.files;
      });
    });

    // Initialize form validation
    initFormValidation();

    // Initialize smooth scrolling
    initSmoothScrolling();

    // Initialize auto-grow textarea
    initAutoGrowTextarea();

    // Terms checkbox validation
    const termsCheckbox = document.getElementById('terms_agreement');
    const submitBtn = document.getElementById('missingSubmit');

    if (termsCheckbox && submitBtn) {
      const updateSubmitButton = () => {
        submitBtn.disabled = !termsCheckbox.checked;
        submitBtn.title = termsCheckbox.checked ? 'Submit your missing pet report' : 'Please agree to the terms and conditions';
      };

      updateSubmitButton();
      termsCheckbox.addEventListener('change', updateSubmitButton);
    }

    // Setup preview modal
    const form = document.querySelector('form[data-preview-enabled]');
    if (form) {
      // Create preview modal HTML if it doesn't exist
      if (!document.getElementById('previewModal')) {
        const modalHTML = `
          <div id="previewModal" class="fixed inset-0 bg-black bg-opacity-75 z-[60] hidden flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <div class="bg-orange-500 text-white px-6 py-4 flex items-center justify-between">
                <h2 class="text-xl font-bold flex items-center">
                  <i class="ph-fill ph-eye mr-2"></i>Review Your Missing Pet Report
                </h2>
                <button type="button" onclick="closePreviewModal()" class="text-white hover:text-gray-200 transition">
                  <i class="ph-fill ph-x text-2xl"></i>
                </button>
              </div>

              <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-200">
                <div class="flex items-start gap-3">
                  <i class="ph-fill ph-warning text-yellow-600 text-2xl flex-shrink-0 mt-1"></i>
                  <div>
                    <h3 class="font-semibold text-yellow-800 mb-1">Final Review Required</h3>
                    <p class="text-sm text-yellow-700 leading-relaxed">
                      Once submitted, you <strong>cannot edit</strong> this report. Please verify all details are correct. 
                      If you need to make changes after submission, you'll need to contact support.
                    </p>
                  </div>
                </div>
              </div>

              <div id="previewContent" class="flex-1 overflow-y-auto px-6 py-4">
                <!-- Content will be dynamically inserted here -->
              </div>

              <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <button type="button" onclick="closePreviewModal()" 
                  class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium flex items-center gap-2 w-full sm:w-auto justify-center">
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
        document.body.insertAdjacentHTML('beforeend', modalHTML);
      }

      // Override form submission
      const originalSubmitButton = form.querySelector('button[type="submit"]');
      if (originalSubmitButton) {
        originalSubmitButton.addEventListener('click', function(e) {
          e.preventDefault();
          openPreviewModal();
        });
      }
    }

    // Close modals when clicking outside
    document.addEventListener('click', function(e) {
      // Valid ID Modal
      const validIdModal = document.getElementById('validIdModal');
      if (e.target === validIdModal) {
        closeValidIdModal();
      }
      
      // Preview Modal
      const previewModal = document.getElementById('previewModal');
      if (e.target === previewModal) {
        closePreviewModal();
      }
      
      // Image Preview Modal
      const imageModal = document.getElementById('imagePreviewModal');
      if (e.target === imageModal) {
        closeImageModal();
      }
    });

    // Close modals with Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeValidIdModal();
        closePreviewModal();
        closeImageModal();
      }
    });

    // Alert auto-dismiss
    const alerts = document.querySelectorAll('[data-dismiss-target]');
    alerts.forEach(alert => {
      const dismissButton = alert.querySelector('[data-dismiss-target]');
      if (dismissButton) {
        dismissButton.addEventListener('click', function() {
          alert.style.opacity = '0';
          alert.style.transform = 'translateX(20px)';
          setTimeout(() => {
            alert.style.display = 'none';
          }, 300);
        });
      }
    });

    // Auto-dismiss success alerts after 5 seconds
    const successAlert = document.getElementById('alert-3');
    if (successAlert) {
      setTimeout(() => {
        if (successAlert.parentNode) {
          successAlert.style.opacity = '0';
          successAlert.style.transform = 'translateX(20px)';
          setTimeout(() => {
            successAlert.style.display = 'none';
          }, 300);
        }
      }, 5000);
    }

    console.log('Missing Pet Form Initialized Successfully');
  });

  // ========================================
  // STYLES FOR BETTER UI
  // ========================================

  const additionalStyles = `
    <style>
      /* Modal animations */
      #previewModal, #validIdModal, #imagePreviewModal {
        animation: modalFadeIn 0.3s ease-out;
      }
      
      /* Rich text content */
      .rich-text-content h3 {
        color: #1f2937;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
      }
      
      .rich-text-content h4 {
        color: #374151;
        margin-top: 0.75rem;
        margin-bottom: 0.5rem;
      }
      
      .rich-text-content ul, 
      .rich-text-content ol {
        margin: 0.5rem 0;
        padding-left: 1.5rem;
      }
      
      .rich-text-content li {
        margin: 0.25rem 0;
      }
      
      .rich-text-content hr {
        margin: 1rem 0;
        border-color: #d1d5db;
      }
      
      /* Scrollbar styling */
      #previewContent {
        scrollbar-width: thin;
        scrollbar-color: #f59e0b #fef3c7;
      }
      
      #previewContent::-webkit-scrollbar {
        width: 8px;
      }
      
      #previewContent::-webkit-scrollbar-track {
        background: #fef3c7;
        border-radius: 4px;
      }
      
      #previewContent::-webkit-scrollbar-thumb {
        background-color: #f59e0b;
        border-radius: 4px;
      }
      
      /* Animations */
      @keyframes modalFadeIn {
        from {
          opacity: 0;
          transform: translateY(-20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      
      @keyframes slideIn {
        from {
          opacity: 0;
          transform: translateX(-20px);
        }
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }
      
      /* Loading spinner */
      .spinner {
        animation: spin 1s linear infinite;
      }
      
      @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
      }
      
      /* File upload preview hover effects */
      .group:hover .group-hover\\:opacity-100 {
        opacity: 1;
      }
      
      /* Form focus states */
      input:focus, select:focus, textarea:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
      }
      
      /* Responsive adjustments */
      @media (max-width: 640px) {
        .grid-cols-5 {
          grid-template-columns: repeat(3, 1fr);
        }
      }
      
      @media (max-width: 480px) {
        .grid-cols-5 {
          grid-template-columns: repeat(2, 1fr);
        }
      }
    </style>
  `;

  // Inject styles
  document.head.insertAdjacentHTML('beforeend', additionalStyles);

  // ========================================
  // EXPORT FOR MODULES
  // ========================================

  if (typeof module !== 'undefined' && module.exports) {
    module.exports = { 
      ImageCompressor,
      setupImageUpload,
      openPreviewModal,
      closePreviewModal,
      confirmAndSubmit,
      openValidIdModal,
      closeValidIdModal
    };
  }

</script>
</x-layout>