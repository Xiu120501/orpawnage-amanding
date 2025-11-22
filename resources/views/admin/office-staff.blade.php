<x-admin-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Manage Team Members</h1>
      <p class="text-sm text-gray-600 mt-1">Add, edit, and organize your team members. Drag and drop to reorder.</p>
    </div>

    <!-- Global Alerts -->
    @if(session('success'))
    <div id="global-alert-success"
      class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400" role="alert">
      <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
        viewBox="0 0 20 20">
        <path
          d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
      </svg>
      <span class="sr-only">Info</span>
      <div class="ms-3 text-sm font-medium">{!! session('success') !!}</div>
      <button type="button"
        class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8"
        onclick="this.parentElement.remove()" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
        </svg>
      </button>
    </div>
    @endif

    @if(session('error'))
    <div id="global-alert-error"
      class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border-l-4 border-red-400" role="alert">
      <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
        viewBox="0 0 20 20">
        <path
          d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
      </svg>
      <span class="sr-only">Info</span>
      <div class="ms-3 text-sm font-medium">{{ session('error') }}</div>
      <button type="button"
        class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8"
        onclick="this.parentElement.remove()" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
        </svg>
      </button>
    </div>
    @endif

    <!-- Tabs and Search Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
      <div class="border-b border-gray-200">
        <nav class="flex overflow-x-auto" aria-label="Tabs">
          <a href="{{ request()->fullUrlWithQuery(['tab' => 'all']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('tab') === 'all' || !request('tab') ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-users mr-2"></i>
            All Members
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('tab') === 'all' || !request('tab') ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\OfficeStaff::count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['tab' => 'recent']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('tab') === 'recent' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-clock mr-2"></i>
            Recently Added
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('tab') === 'recent' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\OfficeStaff::where('created_at', '>=', now()->subDays(30))->count() }}
            </span>
          </a>
        </nav>
      </div>

      <!-- Search and Sort -->
      <div class="p-4 bg-gray-50 border-b border-gray-200">
        <form method="GET" action="{{ route('team.management') }}" class="flex flex-wrap gap-4 items-center">
          <div class="flex-1 min-w-[250px]">
            <div class="relative">
              <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search by name, email, or position"
                class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
              <div class="absolute left-3 inset-y-0 flex items-center h-full pointer-events-none">
                <i class="ph-fill ph-magnifying-glass text-gray-500"></i>
              </div>
            </div>
          </div>

          <select name="sort"
            class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[150px]"
            onchange="this.form.submit()">
            <option value="order" {{ request('sort', 'order')==='order' ? 'selected' : '' }}>Custom Order</option>
            <option value="name_asc" {{ request('sort')==='name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
            <option value="name_desc" {{ request('sort')==='name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
            <option value="newest" {{ request('sort')==='newest' ? 'selected' : '' }}>Newest First</option>
            <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest First</option>
          </select>

          <input type="hidden" name="tab" value="{{ request('tab') }}" />

          @if(request('search'))
          <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}"
            class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition">
            <i class="ph-fill ph-x mr-1"></i>Clear
          </a>
          @endif

          <button type="button" id="openModal"
            class="px-4 py-2 bg-yellow-400 text-black hover:bg-orange-500 hover:text-white font-semibold rounded-lg text-sm transition-colors whitespace-nowrap">
            <i class="ph-fill ph-plus-circle mr-2"></i>Add Member
          </button>
        </form>
      </div>
    </div>

    @if($staff->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
      <i class="ph-fill ph-users text-6xl text-gray-300 mb-4"></i>
      <p class="text-lg text-gray-500">No team members found.</p>
      @if(request('search'))
      <a href="{{ route('team.management') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-700">
        Clear search and view all members
      </a>
      @endif
    </div>
    @else
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-8" id="staffGrid">
      @foreach($staff as $member)
      <div
        class="bg-white rounded-xl shadow-md p-4 sm:p-6 hover:shadow-lg transition-shadow duration-300 text-center draggable-item"
        draggable="true" data-id="{{ $member->id }}" data-order="{{ $member->order }}">
        <!-- Staff Image - Rounded Design -->
        <div class="relative mb-3 sm:mb-4 rounded-full w-20 h-20 sm:w-32 sm:h-32 mx-auto group cursor-pointer"
          onclick="openEditModal({{ $member->id }})">
          <img src="{{ asset('storage/' . $member->image_path) }}" alt="{{ $member->name }}"
            class="w-full h-full object-cover rounded-full duration-500" />
          <div
            class="absolute inset-0 bg-orange-700/30 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
          </div>
        </div>

        <!-- Staff Info -->
        <h3 class="font-bold text-sm sm:text-lg">{{ $member->name }}</h3>
        <p class="text-gray-600 text-xs sm:text-sm">{{ $member->position }}</p>
        @if($member->email)
        <p class="text-xs text-gray-500 mt-1 break-all">{{ $member->email }}</p>
        @endif
      </div>
      @endforeach
    </div>
    @endif

    @if($staff->hasPages())
    <div class="mt-8">
      {{ $staff->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>
    @endif
  </div>

  <!-- Add Staff Modal -->
  <div id="addModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-3xl max-h-[75vh] overflow-hidden relative flex flex-col">
      <!-- Close Button -->
      <button id="closeAddModal" class="absolute top-4 right-4 text-gray-600 hover:text-black z-10">
        <i class="ph-bold ph-x text-xl"></i>
      </button>

      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
          <i class="ph-fill ph-plus-circle mr-2 text-orange-500"></i>Add New Staff Member
        </h2>
      </div>

      <!-- Modal Content -->
      <div class="overflow-y-auto scrollbar-hidden flex-grow p-6">
        <div class="flex flex-col lg:flex-row gap-6">
          <!-- Image Preview -->
          <div class="lg:w-64 flex-shrink-0 bg-gray-50 rounded-lg p-6 flex flex-col items-center justify-center">
            <div class="text-center">
              <div class="mb-4 relative">
                <div id="imagePlaceholder"
                  class="w-48 h-48 rounded-full border-4 border-dashed border-gray-300 bg-gray-100 flex items-center justify-center mx-auto">
                  <div class="text-center">
                    <i class="ph-light ph-image text-3xl text-gray-400 mb-2"></i>
                    <p class="text-xs text-gray-500">Image preview will appear here</p>
                  </div>
                </div>
                <img id="imagePreview" src=""
                  class="w-48 h-48 object-cover rounded-full border-4 border-white shadow-lg mx-auto hidden"
                  alt="Staff Image">
              </div>
              <p class="text-xs text-gray-500 italic">Profile Image Preview</p>
            </div>
          </div>

          <!-- Form -->
          <div class="flex-1">
            <form method="POST" id="addStaffForm" action="{{ route('office-staff.store') }}"
              enctype="multipart/form-data" class="space-y-4">
              @csrf

              <!-- Image Upload -->
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Profile Image (Max 15MB)</label>
                <input type="file" name="image" id="imageInput"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
              </div>

              <!-- Name -->
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Full Name <span
                    class="text-red-500">*</span></label>
                <input type="text" name="name" placeholder="Staff member's full name"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  required>
              </div>

              <!-- Position -->
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Position <span
                    class="text-red-500">*</span></label>
                <input type="text" name="position" placeholder="Staff member's position"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  required>
              </div>

              <!-- Email -->
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Email Address</label>
                <input type="email" name="email" placeholder="Staff member's email (optional)"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400">
              </div>

              <!-- Submit Button -->
              <div class="flex justify-end pt-4 border-t border-gray-200">
                <button type="submit"
                  class="w-full sm:w-fit px-5 bg-orange-500 text-white text-sm font-medium rounded-lg py-2.5 hover:bg-yellow-400 hover:text-black transition duration-300 flex items-center justify-center shadow-md hover:shadow-lg">
                  <i class="ph-fill ph-plus-circle mr-2"></i>Add Staff Member
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Staff Modal -->
  <div id="editModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-3xl max-h-[75vh] overflow-hidden relative flex flex-col">
      <!-- Close Button -->
      <button id="closeEditModal" class="absolute top-4 right-4 text-gray-600 hover:text-black z-10">
        <i class="ph-bold ph-x text-xl"></i>
      </button>

      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
          <i class="ph-fill ph-pencil-simple mr-2 text-orange-500"></i>Edit Staff Member
        </h2>
      </div>

      <!-- Modal Content -->
      <div class="overflow-y-auto scrollbar-hidden flex-grow p-6">
        <div class="flex flex-col lg:flex-row gap-6">
          <!-- Image Preview -->
          <div class="lg:w-64 flex-shrink-0 bg-gray-50 rounded-lg p-6 flex flex-col items-center justify-center">
            <div class="text-center">
              <div class="mb-4">
                <img id="editImagePreview" src=""
                  class="w-48 h-48 object-cover rounded-full border-4 border-white shadow-lg mx-auto" alt="Staff Image">
              </div>
              <p class="text-xs text-gray-500 italic">Profile Image Preview</p>
            </div>
          </div>

          <!-- Form -->
          <div class="flex-1">
            <form method="POST" id="editStaffForm" action="" enctype="multipart/form-data" class="space-y-4">
              @csrf
              @method('PATCH')

              <!-- Image Upload -->
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Update Profile Image</label>
                <input type="file" name="image" id="editImageInput"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
              </div>

              <!-- Name -->
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Full Name <span
                    class="text-red-500">*</span></label>
                <input type="text" name="name" id="editName"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  required>
              </div>

              <!-- Position -->
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Position <span
                    class="text-red-500">*</span></label>
                <input type="text" name="position" id="editPosition"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  required>
              </div>

              <!-- Email -->
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Email Address</label>
                <input type="email" name="email" id="editEmail" placeholder="Staff member's email (optional)"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400">
              </div>

              <!-- Submit and Delete Buttons -->
              <div class="flex flex-col sm:flex-row justify-between gap-3 pt-4 border-t border-gray-200">
                <!-- Delete Button -->
                <button id="deleteStaffBtn" type="button"
                  class="w-full px-5 py-2.5 bg-red-500 text-white text-sm font-medium rounded-lg hover:bg-red-600 transition duration-300 flex items-center justify-center shadow-md hover:shadow-lg">
                  <i class="ph-fill ph-trash mr-2"></i>Delete Staff Member
                </button>

                <!-- Save Button -->
                <button type="submit"
                  class="w-full px-5 bg-orange-500 text-white text-sm font-medium rounded-lg py-2.5 hover:bg-yellow-400 hover:text-black transition duration-300 flex items-center justify-center shadow-md hover:shadow-lg">
                  <i class="ph-fill ph-floppy-disk mr-2"></i>Save Changes
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button id="closeDeleteModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>

      <h2 class="text-xl font-semibold text-gray-800 flex items-center">
        <i class="ph-fill ph-warning mr-2 text-red-500"></i>Confirm Deletion
      </h2>

      <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-r-lg mt-4">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <i class="ph-fill ph-warning text-red-500 text-xl"></i>
          </div>
          <div class="ml-3">
            <p class="text-sm text-red-700">
              Are you sure you want to delete this staff member? This action cannot be undone.
            </p>
          </div>
        </div>
      </div>

      <form id="deleteStaffForm" method="POST" action="" class="mt-6">
        @csrf
        @method('DELETE')

        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" id="cancelDelete"
            class="px-4 py-2.5 border border-gray-300 text-sm font-medium rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-300">
            Cancel
          </button>
          <button type="submit"
            class="px-4 py-2.5 bg-red-500 text-white text-sm font-medium rounded-lg hover:bg-red-600 focus:ring-2 focus:ring-red-300 flex items-center">
            <i class="ph-fill ph-trash mr-2"></i>Delete
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Image Preview for Add Modal
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('imagePlaceholder').classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    // Image Preview for Edit Modal
    document.getElementById('editImageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('editImagePreview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    function openEditModal(staffId) {
        const staffElement = document.querySelector(`[data-id="${staffId}"]`);
        if (!staffElement) return;

        const imgSrc = staffElement.querySelector('img').src;
        const name = staffElement.querySelector('h3').textContent;
        const position = staffElement.querySelector('p.text-gray-600').textContent;
        const email = staffElement.querySelector('p.text-xs.text-gray-500')?.textContent || '';

        document.getElementById('editImagePreview').src = imgSrc;
        document.getElementById('editName').value = name;
        document.getElementById('editPosition').value = position;
        document.getElementById('editEmail').value = email;

        document.getElementById('editStaffForm').action = `/admin/office-staff/${staffId}`;
        document.getElementById('deleteStaffForm').action = `/admin/office-staff/${staffId}`;

        document.getElementById('editModal').classList.remove('hidden');
    }

    // Modal Controls
    document.getElementById('openModal').addEventListener('click', function() {
        document.getElementById('addModal').classList.remove('hidden');
    });

    document.getElementById('closeAddModal').addEventListener('click', function() {
        document.getElementById('addModal').classList.add('hidden');
    });

    document.getElementById('closeEditModal').addEventListener('click', function() {
        document.getElementById('editModal').classList.add('hidden');
    });

    document.getElementById('deleteStaffBtn').addEventListener('click', function() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('deleteModal').classList.remove('hidden');
    });

    document.getElementById('closeDeleteModal').addEventListener('click', function() {
        document.getElementById('deleteModal').classList.add('hidden');
    });

    document.getElementById('cancelDelete').addEventListener('click', function() {
        document.getElementById('deleteModal').classList.add('hidden');
    });

    // Form submission handlers to disable buttons
    document.getElementById('addStaffForm')?.addEventListener('submit', function(e) {
        const submitButton = this.querySelector('button[type="submit"]');
        if (submitButton && !submitButton.disabled) {
            submitButton.disabled = true;
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Adding...';
            submitButton.setAttribute('data-original-text', originalText);
            
            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
                if (submitButton.disabled) {
                    submitButton.disabled = false;
                    const original = submitButton.getAttribute('data-original-text');
                    if (original) submitButton.innerHTML = original;
                }
            }, 10000);
        }
    });

    document.getElementById('editStaffForm')?.addEventListener('submit', function(e) {
        const submitButton = this.querySelector('button[type="submit"]');
        if (submitButton && !submitButton.disabled) {
            submitButton.disabled = true;
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Saving...';
            submitButton.setAttribute('data-original-text', originalText);
            
            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
                if (submitButton.disabled) {
                    submitButton.disabled = false;
                    const original = submitButton.getAttribute('data-original-text');
                    if (original) submitButton.innerHTML = original;
                }
            }, 10000);
        }
    });

    document.getElementById('deleteStaffForm')?.addEventListener('submit', function(e) {
        const submitButton = this.querySelector('button[type="submit"]');
        if (submitButton && !submitButton.disabled) {
            submitButton.disabled = true;
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Deleting...';
            submitButton.setAttribute('data-original-text', originalText);
            
            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
                if (submitButton.disabled) {
                    submitButton.disabled = false;
                    const original = submitButton.getAttribute('data-original-text');
                    if (original) submitButton.innerHTML = original;
                }
            }, 10000);
        }
    });

    // Close modals on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            ['addModal', 'editModal', 'deleteModal'].forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (modal && !modal.classList.contains('hidden')) {
                    modal.classList.add('hidden');
                    
                    // Reset form buttons when closing modals
                    const forms = modal.querySelectorAll('form');
                    forms.forEach(form => {
                        const submitButton = form.querySelector('button[type="submit"]');
                        if (submitButton && submitButton.disabled) {
                            submitButton.disabled = false;
                            const original = submitButton.getAttribute('data-original-text');
                            if (original) submitButton.innerHTML = original;
                        }
                    });
                }
            });
        }
    });

    // Close modals on background click
    ['addModal', 'editModal', 'deleteModal'].forEach(modalId => {
        document.getElementById(modalId)?.addEventListener('click', (e) => {
            if (e.target === e.currentTarget) {
                e.currentTarget.classList.add('hidden');
                
                // Reset form buttons when closing modals
                const forms = e.currentTarget.querySelectorAll('form');
                forms.forEach(form => {
                    const submitButton = form.querySelector('button[type="submit"]');
                    if (submitButton && submitButton.disabled) {
                        submitButton.disabled = false;
                        const original = submitButton.getAttribute('data-original-text');
                        if (original) submitButton.innerHTML = original;
                    }
                });
            }
        });
    });

    // Drag and Drop Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const grid = document.getElementById('staffGrid');
        let draggedItem = null;

        document.querySelectorAll('.draggable-item').forEach(item => {
            item.addEventListener('dragstart', function() {
                draggedItem = this;
                setTimeout(() => {
                    this.style.opacity = '0.5';
                }, 0);
            });

            item.addEventListener('dragend', function() {
                setTimeout(() => {
                    this.style.opacity = '1';
                    draggedItem = null;
                }, 0);
            });

            item.addEventListener('dragover', function(e) {
                e.preventDefault();
                const afterElement = getDragAfterElement(grid, e.clientY);
                if (afterElement == null) {
                    grid.appendChild(draggedItem);
                } else {
                    grid.insertBefore(draggedItem, afterElement);
                }
            });
        });

        grid.addEventListener('drop', function(e) {
            e.preventDefault();
            const items = Array.from(document.querySelectorAll('.draggable-item'));

            items.forEach((item, index) => {
                const newOrder = index + 1;
                const currentOrder = parseInt(item.dataset.order);

                if (newOrder !== currentOrder) {
                    item.dataset.order = newOrder;
                    updateStaffOrder(item.dataset.id, newOrder);
                }
            });
        });

        function getDragAfterElement(container, y) {
            const draggableElements = [...container.querySelectorAll('.draggable-item:not(.dragging)')];

            return draggableElements.reduce((closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;

                if (offset < 0 && offset > closest.offset) {
                    return { offset: offset, element: child };
                } else {
                    return closest;
                }
            }, { offset: Number.NEGATIVE_INFINITY }).element;
        }

        function updateStaffOrder(staffId, newOrder) {
            fetch(`/admin/office-staff/${staffId}/update-order`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ order: newOrder })
            })
            .then(response => {
                if (!response.ok) {
                    console.error('Failed to update order');
                }
            })
            .catch(error => console.error('Error:', error));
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

    function initOfficeStaffImageCompression() {
  const compressor = new ImageCompressor({
    maxFileSize: 15 * 1024 * 1024, // 15MB
    targetSize: 200 * 1024, // 200KB
    maxWidth: 1200,
    maxHeight: 1200
  });

  // Handle Add Modal
  const imageInput = document.getElementById('imageInput');
  if (imageInput) {
    imageInput.addEventListener('change', async function(e) {
      const file = e.target.files[0];
      if (!file) return;

      const statusDiv = document.createElement('div');
      statusDiv.className = 'text-xs text-blue-600 mt-1';
      statusDiv.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-1"></i>Compressing image...';
      this.parentElement.appendChild(statusDiv);

      try {
        const compressed = await compressor.compressImage(file);

        // Create DataTransfer to update file input
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(compressed);
        e.target.files = dataTransfer.files;

        // Update preview
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('imagePreview').src = e.target.result;
          document.getElementById('imagePreview').classList.remove('hidden');
          document.getElementById('imagePlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(compressed);

        statusDiv.className = 'text-xs text-green-600 mt-1';
        statusDiv.innerHTML = '✓ Image compressed successfully';
        setTimeout(() => statusDiv.remove(), 3000);

      } catch (error) {
        statusDiv.className = 'text-xs text-red-600 mt-1';
        statusDiv.innerHTML = `❌ ${error.message}`;
        e.target.value = '';
        setTimeout(() => statusDiv.remove(), 5000);
      }
    });
  }

  // Handle Edit Modal
  const editImageInput = document.getElementById('editImageInput');
  if (editImageInput) {
    editImageInput.addEventListener('change', async function(e) {
      const file = e.target.files[0];
      if (!file) return;

      const statusDiv = document.createElement('div');
      statusDiv.className = 'text-xs text-blue-600 mt-1';
      statusDiv.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-1"></i>Compressing image...';
      this.parentElement.appendChild(statusDiv);

      try {
        const compressed = await compressor.compressImage(file);

        // Create DataTransfer to update file input
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(compressed);
        e.target.files = dataTransfer.files;

        // Update preview
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('editImagePreview').src = e.target.result;
        };
        reader.readAsDataURL(compressed);

        statusDiv.className = 'text-xs text-green-600 mt-1';
        statusDiv.innerHTML = '✓ Image compressed successfully';
        setTimeout(() => statusDiv.remove(), 3000);

      } catch (error) {
        statusDiv.className = 'text-xs text-red-600 mt-1';
        statusDiv.innerHTML = `❌ ${error.message}`;
        e.target.value = '';
        setTimeout(() => statusDiv.remove(), 5000);
      }
    });
  }
}

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function() {
        // Check which page we're on and initialize accordingly
        if (document.getElementById('images_input')) {
          initGalleryImageCompression();
        }
        if (document.getElementById('imageInput') || document.getElementById('editImageInput')) {
          initOfficeStaffImageCompression();
        }
      });
    } else {
      // DOM already loaded
      if (document.getElementById('images_input')) {
        initGalleryImageCompression();
      }
      if (document.getElementById('imageInput') || document.getElementById('editImageInput')) {
        initOfficeStaffImageCompression();
      }
    }
  </script>
</x-admin-layout>