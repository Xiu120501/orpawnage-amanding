<x-layout>
 <!-- ========== START OF HERO SECTION ========== -->
  <section class="relative min-h-[70vh] flex items-center justify-center bg-gray-900 overflow-hidden" id="mainContent">
    <!-- Background image with darker overlay -->
    <div class="absolute inset-0 w-full h-full">
      <img src="{{ asset('images/abuse-img.jpg') }}" alt="Animal Rescue"
        class="w-full h-full object-cover object-center brightness-50" />
      <div class="absolute inset-0 bg-black/40"></div>
    </div>

    <!-- Content container -->
    <div class="container mx-auto px-6 sm:px-8 relative z-10 text-center">
      <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white leading-tight mb-4 sm:mb-6">
          <span class="block">Witness Animal Abuse or Found a Stray?</span>
          <span class="text-yellow-400 block">Help Us Take Action</span>
        </h1>

        <p class="text-base sm:text-lg md:text-xl text-white/90 mb-8 sm:mb-10 max-w-2xl mx-auto leading-relaxed">
          Report incidents of animal abuse, illegal activities, or stray animals in need of rescue. Your report helps us protect vulnerable animals and bring them to safety.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <a href="#reportForm"
            class="px-8 py-3 bg-orange-500 hover:bg-yellow-500 text-white font-medium rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center">
            <i class="ph-fill ph-warning-circle mr-2"></i>Report an Abuse or Request a Rescue
          </a>
          <a href="/gallery?category=rescued&direction=desc"
            class="px-8 py-3 bg-white/10 hover:bg-yellow-500/20 text-white font-medium rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center border border-white/20">
            <i class="ph-fill ph-heart mr-2"></i>See Featured Rescued Animals
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- ========== END OF HERO SECTION ========== -->

  <!-- ========== START OF INFO SECTION ========== -->
  <section class="bg-gray-100 pt-12 pb-6 px-6 sm:px-8">
    <div class="max-w-5xl mx-auto text-center mb-10">
      <h2 class="text-3xl sm:text-4xl font-bold text-gray-800">How It Works</h2>
      <p class="mt-4 text-gray-600">Help us protect animals in need. <i class="ph-fill ph-paw-print mr-1 text-orange-500"></i></p>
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
            <p class="text-sm text-gray-700">Fill out the report form with all details about the incident and upload supporting photos.</p>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">2</div>
              <h4 class="font-semibold text-lg leading-tight">Team Review</h4>
            </div>
            <p class="text-sm text-gray-700">Our team reviews your submission and may contact you for further details or investigation.</p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">3</div>
              <h4 class="font-semibold text-lg leading-tight">Emergency Cases</h4>
            </div>
            <p class="text-sm text-gray-700">For urgent emergencies requiring immediate attention, you may visit the City Veterinary Office directly.</p>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="group">
          <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">4</div>
              <h4 class="font-semibold text-lg leading-tight">Case Resolution</h4>
            </div>
            <p class="text-sm text-gray-700">Once resolved, your report will be marked as completed. You can check status in your transactions.</p>
          </div>
        </div>

        <!-- Info Banner -->
        <div class="md:col-span-2 lg:col-span-4">
          <div class="h-full bg-orange-500/10 border border-orange-400 rounded-lg p-6 text-orange-700 shadow-md">
            <div class="flex items-center gap-4">
              <i class="ph-fill ph-info text-2xl mt-1 flex-shrink-0"></i>
              <div>
                <h4 class="font-semibold text-lg mb-2">Important Reminders</h4>
                <p class="text-sm text-orange-700">While we review all reports, please understand that we may not be able to immediately investigate or resolve every case due to resource limitations. For life-threatening emergencies, contact local authorities or visit the City Veterinary Office directly. Check your transactions regularly for updates on your report.</p>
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
            <i class="ph-fill ph-warning-circle mr-2 text-orange-500"></i>Report an Incident
          </h2>
          <p class="text-gray-600">Fill out the form below to report animal abuse, illegal activities, or request rescue assistance for stray animals. All fields marked with <span class="text-red-500">*</span> are required.</p>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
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

        <!-- Error Alert -->
        @if ($errors->any())
        <div id="error-alert"
          class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border-l-4 border-red-400" role="alert">
          <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
            viewBox="0 0 20 20">
            <path fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
              clip-rule="evenodd" />
          </svg>
          <span class="sr-only">Error</span>
          <div class="ms-3 text-sm font-medium">
            Please review the form to check for any errors.
          </div>
          <button type="button"
            class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8"
            data-dismiss-target="#error-alert" aria-label="Close">
            <span class="sr-only">Close</span>
            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
            </svg>
          </button>
        </div>
        @endif

        <!-- Form Start -->
        <form id="reportForm" action="{{ route('report.animal.abuse') }}" method="POST" enctype="multipart/form-data" class="space-y-8" data-preview-enabled="true" data-form-type="abuse">
          @csrf

          @guest
          <x-login-required-banner />
          @endguest

          <!-- Section 1: Reporter's Information -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
              <i class="ph-fill ph-user-circle mr-2 text-orange-500"></i>Reporter's Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name (Optional)</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="Your full name" />
                <x-form-error name="full_name" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number <span class="text-red-500">*</span></label>
                <input type="text" name="contact_no"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="Your contact number (e.g., 09123456789)" value="{{ old('contact_no') }}" pattern="^09\d{9}$" maxlength="11" required />
                <x-form-error name="contact_no" />
              </div>
            </div>
          </div>

          <!-- Section 2: Incident Information -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
              <i class="ph-fill ph-map-pin mr-2 text-orange-500"></i>Incident Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Where did it happen? <span class="text-red-500">*</span></label>
                <input type="text" name="incident_location" value="{{ old('incident_location') }}"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="Where the incident occurred" required />
                <x-form-error name="incident_location" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">When did it happen? <span class="text-red-500">*</span></label>
                <input type="date" name="incident_date" value="{{ old('incident_date') }}" max="{{ date('Y-m-d') }}"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  required />
                <x-form-error name="incident_date" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type of Animal <span class="text-red-500">*</span></label>
                <input type="text" name="species" value="{{ old('species') }}"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  placeholder="e.g. dog, cat, monkey..." required />
                <x-form-error name="species" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">What happened to the animal? <span class="text-red-500">*</span></label>
                <select name="animal_condition"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  required>
                  <option value="" disabled selected>Select condition</option>
                  <option value="Illegal Meat Trading or Consumption" {{
                    old('animal_condition')=='Illegal Meat Trading or Consumption' ? 'selected' : '' }}>Illegal Meat
                    Trading/Consumption</option>
                  <option value="Wounded" {{ old('animal_condition')=='Wounded' ? 'selected' : '' }}>Wounded</option>
                  <option value="Physically Abused" {{ old('animal_condition')=='Physically Abused' ? 'selected' : '' }}>
                    Physically Abused</option>
                  <option value="Stray" {{ old('animal_condition')=='Stray' ? 'selected' : '' }}>Stray</option>
                  <option value="Other" {{ old('animal_condition')=='Other' ? 'selected' : '' }}>Other</option>
                </select>
                <x-form-error name="animal_condition" />
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes <span class="text-red-500">*</span></label>
                <textarea name="additional_notes"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  rows="5" placeholder="Provide additional details about the incident"
                  required>{{ old('additional_notes') }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Include any relevant details that can help us understand and respond to the situation effectively.</p>
                <x-form-error name="additional_notes" />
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
                  <label class="block text-sm font-medium text-gray-700">Upload Image of Valid ID (Max 15MB)
                    <span class="text-red-500">*</span></label>
                  <button type="button" onclick="openValidIdModal()"
                    class="text-sm text-orange-600 hover:text-orange-700 font-medium cursor-pointer">View Accepted Valid
                    IDs</button>
                </div>
                <input type="file" name="valid_id" accept="image/*" required
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" />
                <x-form-error name="valid_id" />
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Photos of Incident and Its Location
                  (Max 5, Max 15MB each) <span class="text-red-500">*</span></label>
                <input type="file" name="incident_photos[]" id="incident_photos_input" multiple accept="image/*"
                  class="hidden" required />
                <div id="imagePreviews" class="my-2 grid grid-cols-3 gap-2"></div>
                @if($errors->has('incident_photos') || $errors->has('files') ||
                collect($errors->getMessages())->keys()->contains(fn($key) => str_starts_with($key,
                'incident_photos.')))
                <div class="mt-1 text-sm text-red-600">
                  {{ $errors->first('incident_photos') ?: $errors->first('files') ?: 'One or more photos are too large
                  or invalid. Please check file sizes and formats.' }}
                </div>
                @endif
                <button type="button" id="addMoreBtn"
                  class="px-4 py-2 bg-orange-100 text-orange-700 text-sm font-medium rounded-md border border-orange-300 hover:bg-orange-200 transition w-fit flex items-center gap-2">
                  <i class="ph-fill ph-plus-circle"></i> Add Photos
                </button>
                <p class="text-xs text-gray-500 mt-1">Clear photos help us assess the situation and take appropriate action.</p>
              </div>
            </div>
          </div>

          <!-- Section 4: Agreements -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
              <i class="ph-fill ph-hand-palm mr-2 text-orange-500"></i>Declaration & Agreement
            </h3>

            <div class="space-y-4">
              <div class="p-4 bg-orange-50 rounded-lg border border-orange-100">
                <h4 class="text-sm font-medium text-orange-800 mb-2 flex items-center">
                  <i class="ph-fill ph-hand-palm mr-2"></i>Declaration
                </h4>
                <div class="text-sm text-gray-700 leading-relaxed">
                  <p class="mb-3">I certify that the information provided is true and accurate. I understand that false reporting may result in legal consequences. Once submitted, our team will review this report and may contact me for additional information or to inform me of any actions taken.</p>
                </div>
              </div>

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
                    OrPAWnage. I understand that the information I provide will be used solely for processing my
                    report and verifying my identity. <span class="text-red-500">*</span>
                  </label>
                </div>
                <x-form-error name="terms_agreement" />
              </div>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="flex justify-end pt-4">
            @auth
            <button type="submit" id="submitReport"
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
    // Valid ID Modal functions
    function openValidIdModal() {
      document.getElementById('validIdModal').classList.remove('hidden');
    }

    function closeValidIdModal() {
      document.getElementById('validIdModal').classList.add('hidden');
    }

    // Image preview functionality
    const input = document.getElementById('incident_photos_input');
    const previewContainer = document.getElementById('imagePreviews');
    const addMoreBtn = document.getElementById('addMoreBtn');
    const dataTransfer = new DataTransfer();

    addMoreBtn.addEventListener('click', () => input.click());

    input.addEventListener('change', (event) => {
      const newFiles = Array.from(event.target.files);

      if (dataTransfer.files.length + newFiles.length > 5) {
        alert('You can upload a maximum of 5 images.');
        return;
      }

      newFiles.forEach((file, index) => {
        if (!file.type.match('image.*')) return;

        const reader = new FileReader();
        reader.onload = function (e) {
          const previewDiv = document.createElement('div');
          previewDiv.className = 'relative';

          const img = document.createElement('img');
          img.src = e.target.result;
          img.className = 'h-24 w-full object-cover rounded-lg border border-gray-300';

          const removeBtn = document.createElement('i');
          removeBtn.className = 'absolute top-[-3px] right-[-1px] text-white rounded-full p-1 text-sm ph-fill ph-x-circle hover:text-red-400 cursor-pointer bg-black bg-opacity-50';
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

    // Enable/disable submit button based on terms checkbox
    document.addEventListener('DOMContentLoaded', function() {
      const termsCheckbox = document.getElementById('terms_agreement');
      const submitBtn = document.getElementById('submitReport');

      if (termsCheckbox && submitBtn) {
        const updateSubmitButton = () => {
          submitBtn.disabled = !termsCheckbox.checked;
        };

        updateSubmitButton();
        termsCheckbox.addEventListener('change', updateSubmitButton);
      }
    });

    // Smooth scroll to form when clicking button
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });

    // Header spacer function
    document.addEventListener('DOMContentLoaded', function () {
      const header = document.getElementById('main-header');
      const mainContent = document.getElementById('mainContent');

      const EXTRA_TOP_SPACING_PX = 8;

      function computeHeights() {
        const headerHeight = header ? header.offsetHeight : 0;
        return { headerHeight };
      }

      function updateHeaderSpacer() {
        if (!mainContent) return;
        const { headerHeight } = computeHeights();
        const totalTop = headerHeight;

        mainContent.style.paddingTop = `${totalTop + EXTRA_TOP_SPACING_PX}px`;
        mainContent.style.paddingBottom = `${totalTop + EXTRA_TOP_SPACING_PX}px`;
      }

      updateHeaderSpacer();
      window.addEventListener('resize', updateHeaderSpacer);

      if (window.ResizeObserver) {
        const ro = new ResizeObserver(updateHeaderSpacer);
        if (header) ro.observe(header);
      }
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