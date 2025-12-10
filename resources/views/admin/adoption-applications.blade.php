<x-admin-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Manage Pet Adoption Applications</h1>
      <p class="text-sm text-gray-600 mt-1">Review and process adoption applications. Confirmed applications from Angeles City residents are prioritized.</p>
    </div>

    <!-- Admin Process Steps - Card Layout -->
    <div class="mb-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Step 1 -->
        <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-blue-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">1</div>
            <h4 class="font-semibold text-blue-800 text-sm">Review Confirmed</h4>
          </div>
          <p class="text-xs text-blue-700">Review only <strong>confirmed applications</strong>. Check applicant details and adoption readiness.
        </div>

        <!-- Step 2 -->
        <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-blue-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">2</div>
            <h4 class="font-semibold text-blue-800 text-sm">Select Best Match</h4>
          </div>
          <p class="text-xs text-blue-700">Choose best applicant from confirmed list. Others are auto-rejected with notification.</p>
        </div>

        <!-- Step 3 -->
        <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-blue-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">3</div>
            <h4 class="font-semibold text-blue-800 text-sm">Monitor & Document</h4>
          </div>
          <p class="text-xs text-blue-700">Track on-going applications for pickup schedule, prepare the selected pet, verify ID on-site, and add admin notes throughout process.</p>
        </div>

        <!-- Step 4 -->
        <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-blue-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">4</div>
            <h4 class="font-semibold text-blue-800 text-sm">Complete & Archive</h4>
          </div>
          <p class="text-xs text-blue-700">Mark as adopted, take a photo documentation, provide certificate with official seal, and archive application.</p>
        </div>
      </div>
    </div>

    <!-- Global Alerts -->
    @if (session('success'))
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

    @if (session('error'))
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

    <!-- Status Tabs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex overflow-x-auto" aria-label="Tabs">
                <a href="{{ request()->fullUrlWithQuery(['status' => 'confirmed']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'confirmed' || !request('status') ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-check-circle mr-2"></i>
                    Confirmed
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'confirmed' || !request('status') ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::withTrashed()->where('status', 'confirmed')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'to be scheduled']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'to be scheduled' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-calendar mr-2"></i>
                    To Be Scheduled
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'to be scheduled' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::withTrashed()->where('status', 'to be scheduled')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'adoption on-going']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'adoption on-going' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-hourglass mr-2"></i>
                    On-going
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'adoption on-going' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::withTrashed()->where('status', 'adoption on-going')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'picked up']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'picked up' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-check-square mr-2"></i>
                    Adopted
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'picked up' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::withTrashed()->where('status', 'picked up')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'to be confirmed']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'to be confirmed' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-clock mr-2"></i>
                    Waiting Confirmation
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'to be confirmed' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::withTrashed()->where('status', 'to be confirmed')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'cancelled']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'cancelled' ? 'border-gray-500 text-gray-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-prohibit mr-2"></i>
                    Cancelled
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'cancelled' ? 'bg-gray-100 text-gray-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::withTrashed()->where('status', 'cancelled')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'rejected' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-x-circle mr-2"></i>
                    Rejected
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::withTrashed()->where('status', 'rejected')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'all' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-files mr-2"></i>
                    All Applications
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'all' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::withTrashed()->where('status', '!=', 'archived')->count() }}
                    </span>
                </a>
            </nav>
        </div>

        <!-- Search and Sort -->
        <div class="p-4 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ request()->url() }}" class="flex flex-wrap gap-4 items-center">
                <div class="flex-1 min-w-[250px]">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by transaction number, email, or name"
                            class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
                        <div class="absolute left-3 inset-y-0 flex items-center h-full pointer-events-none">
                            <i class="ph-fill ph-magnifying-glass text-gray-500"></i>
                        </div>
                    </div>
                </div>

                <select name="direction"
                    class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[150px]"
                    onchange="this.form.submit()">
                    <option value="desc" {{ request('direction', 'desc')==='desc' ? 'selected' : '' }}>Newest First</option>
                    <option value="asc" {{ request('direction')==='asc' ? 'selected' : '' }}>Oldest First</option>
                </select>

                <input type="hidden" name="status" value="{{ request('status') }}" />

                @if(request('search'))
                <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}"
                    class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition">
                    <i class="ph-fill ph-x mr-1"></i>Clear
                </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 mb-3">
      {{ $adoptionApplications->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>

    @if($adoptionApplications->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
      <i class="ph-fill ph-file-search text-6xl text-gray-300 mb-4"></i>
      <p class="text-lg text-gray-500">No adoption applications found.</p>
    </div>
    @else

    @php
    $groupedApplications = $adoptionApplications->groupBy('pet_id');
    @endphp

    @foreach($groupedApplications as $petId => $applications)
    @php
        $pet = $applications->first()->pet;
        $confirmedApps = $applications->where('status', 'confirmed')->sortByDesc(function($app) {
            return \App\Helpers\AngelesAddressMatcher::getPriorityScore($app->address);
        });
        $priorityApps = $confirmedApps->filter(function($app) {
            return \App\Helpers\AngelesAddressMatcher::isAngelesCity($app->address);
        });
        $nonPriorityApps = $confirmedApps->filter(function($app) {
            return !\App\Helpers\AngelesAddressMatcher::isAngelesCity($app->address);
        });
        $otherApps = $applications->whereNotIn('status', ['confirmed']);
    @endphp

    <div class="bg-white rounded-lg shadow-sm border overflow-hidden mb-6" id="pet-group-{{ $petId }}">
      <!-- Pet Info Row -->
      <div class="p-4">
        <div class="flex flex-col lg:flex-row gap-4">
          <!-- Pet Image + Details -->
          <div class="flex gap-4 lg:flex-1">
            <a href="/services/{{ $pet->slug }}/adoption-form" target="_blank"
              class="flex-shrink-0 w-24 h-24 bg-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
              <img src="{{ asset('storage/' . $pet->image_path) }}" alt="{{ $pet->pet_name }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
            </a>

            <div class="flex-1 min-w-0 space-y-2">
              <div class="flex items-start justify-between gap-2">
                <div class="flex items-center gap-2 flex-wrap">
                  <h2 class="text-lg font-bold text-gray-900">
                    {{ strtolower($pet->pet_name) !== 'n/a' ? ucwords($pet->pet_name) : 'Unnamed' }}
                    <span class="text-sm text-gray-500">#{{ $pet->pet_number }}</span>
                  </h2>
                  @if($pet->trashed())
                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700 border border-red-200">
                      <i class="ph-fill ph-trash mr-1"></i>Pet Deleted
                    </span>
                  @endif
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 text-sm">
                <div>
                  <span class="text-gray-500">Species:</span>
                  <span class="text-gray-900 ml-1">{{ $pet->species === 'feline' ? 'Cat' : 'Dog' }}</span>
                </div>
                @if($pet->breed)
                <div>
                  <span class="text-gray-500">Breed:</span>
                  <span class="text-gray-900 ml-1">{{ ucwords($pet->breed) }}</span>
                </div>
                @endif
                <div>
                  <span class="text-gray-500">Color:</span>
                  <span class="text-gray-900 ml-1">{{ ucwords($pet->color) }}</span>
                </div>
                <div>
                  <span class="text-gray-500">Age:</span>
                  <span class="text-gray-900 ml-1">{{ $pet->formatted_age }} {{ $pet->age == 1 ? Str::singular($pet->age_unit) : Str::plural($pet->age_unit) }}</span>
                </div>
                <div>
                  <span class="text-gray-500">Sex:</span>
                  <span class="text-gray-900 ml-1">{{ ucfirst($pet->sex) }}</span>
                </div>
                <div>
                  <span class="text-gray-500">Status:</span>
                  <span class="text-gray-900 ml-1">{{ ucwords(str_replace('_', ' ', $pet->reproductive_status)) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Applicants List -->
          <div class="w-full lg:w-80 space-y-2 pt-4 border-t lg:border-t-0 lg:border-l lg:pl-4 border-gray-200">
              <h3 class="text-sm font-semibold text-gray-700 mb-2">
                  <i class="ph-fill ph-users mr-1"></i>Applicants ({{ $applications->count() }})
              </h3>
              
              @php
              // Sort applications: priority first, then by confirmation date
              $sortedApplications = $applications->sortByDesc(function($app) {
                  $priority = \App\Helpers\AngelesAddressMatcher::getPriorityScore($app->address);
                  $dateScore = $app->status === 'confirmed' ? $app->updated_at->timestamp : 0;
                  return [$priority, $dateScore];
              });
              @endphp

              <div class="grid grid-cols-5 gap-1 max-h-32 overflow-y-auto p-0.5">
                  @foreach($sortedApplications as $app)
                  @php
                  $isPriority = $app->status === 'confirmed' && \App\Helpers\AngelesAddressMatcher::isAngelesCity($app->address);
                  @endphp
                  
                  <button 
                      onclick="openApplicationModal('{{ $app->id }}')" 
                      class="relative aspect-square w-full rounded border transition-colors duration-200 flex items-center justify-center
                          {{ $isPriority ? 'bg-green-100 border-green-400 text-green-600 hover:bg-green-200' : 'bg-gray-100 border-gray-300 text-gray-500 hover:bg-gray-200' }}"
                      id="applicant-btn-{{ $app->id }}"
                      title="{{ $app->full_name }} - {{ ucwords(str_replace('-', ' ', $app->status)) }}">
                      
                      <!-- User Icon -->
                      <i class="ph-fill ph-user text-lg"></i>
                  </button>
                  @endforeach
              </div>

              <!-- Priority Legend -->
              @if($applications->where('status', 'confirmed')->count() > 0)
              <div class="mt-1.5 pt-1.5 border-t border-gray-200 text-center">
                  <div class="text-[10px] text-gray-500 flex items-center justify-center gap-1">
                      <div class="w-3 h-3 bg-green-100 border border-green-400 rounded flex items-center justify-center">
                          <i class="ph-fill ph-user text-green-600 text-[8px]"></i>
                      </div>
                      <span>Priority Applicants</span>
                  </div>
              </div>
              @endif
          </div>
        </div>
      </div>
    </div>
    @endforeach
    @endif
  </div>

  <!-- Toast Notification -->
  <div id="copyToast" class="fixed bottom-4 right-4 bg-gray-900 text-white px-4 py-3 rounded-lg shadow-lg transform translate-x-20 opacity-0 transition-all duration-300 z-50 flex items-center gap-2">
    <i class="ph-fill ph-check-circle text-green-400"></i>
    <span class="whitespace-nowrap">Transaction number copied!</span>
  </div>

  <!-- Application Details Modal -->
  @foreach($adoptionApplications as $application)
  <div id="applicationModal-{{ $application->id }}" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden overflow-y-auto py-8 mt-8">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl max-h-[90vh] overflow-hidden relative">
      <div class="p-6 max-h-[85vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
          <h3 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
            <i class="ph-fill ph-user-circle"></i>
            Application Details - {{ $application->full_name }}
          </h3>
          <button onclick="closeApplicationModal('{{ $application->id }}')" 
            class="text-gray-500 hover:text-gray-700 p-1 rounded-full hover:bg-gray-100 transition-colors">
            <i class="ph-fill ph-x text-2xl"></i>
          </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Left Column -->
          <div class="space-y-4">
            @if($application->pickup_date)
            <div class="bg-{{ $application->is_overdue ? 'red' : 'indigo' }}-50 border border-{{ $application->is_overdue ? 'red' : 'indigo' }}-200 rounded-lg p-4">
              <h4 class="font-semibold text-{{ $application->is_overdue ? 'red' : 'indigo' }}-800 mb-2 flex items-center gap-2">
                <i class="ph-fill ph-calendar-check"></i>
                Pickup Schedule
              </h4>
              <p class="text-sm text-{{ $application->is_overdue ? 'red' : 'indigo' }}-700">{{ \Carbon\Carbon::parse($application->pickup_date)->format('l, F d, Y') }}</p>
              @if($application->is_overdue)
              <div class="mt-2 pt-2 border-t border-red-300">
                <div class="flex items-center gap-2 text-red-800">
                  <i class="ph-fill ph-warning"></i>
                  <span class="font-semibold">{{ $application->overdue_message }}</span>
                </div>
              </div>
              @endif
            </div>
            @endif

            @if($application->isUserDeleted ?? false)
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
              <div class="flex items-center gap-2 text-red-700">
                <i class="ph-fill ph-warning text-lg"></i>
                <div>
                  <div class="font-semibold text-sm">User Account Deleted</div>
                  <div class="text-xs">This user has deleted their account.</div>
                </div>
              </div>
            </div>
            @endif
          
            <div class="bg-white rounded-lg p-4 border border-gray-200">
              <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="ph-fill ph-identification-card"></i>
                Personal Information
              </h4>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Transaction #:</span>
                  <span class="text-gray-900 font-medium cursor-pointer hover:text-blue-600 break-all" 
                    onclick="copyToClipboard('{{ $application->transaction_number }}', this)"
                    title="Click to copy">
                    {{ $application->transaction_number }}
                    <i class="ph-fill ph-copy text-xs ml-1"></i>
                  </span>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Full Name:</span>
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-gray-900 break-words">{{ $application->full_name }}</span>
                    @if($application->isUserDeleted ?? false)
                      <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full {{ $application->userDeletedBadge }}">
                        <i class="ph-fill ph-user-minus mr-1"></i>User Deleted
                      </span>
                    @endif
                  </div>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Email:</span>
                  <span class="text-gray-900 break-all">{{ $application->email }}</span>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Phone:</span>
                  <span class="text-gray-900">{{ $application->contact_number }}</span>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Age:</span>
                  <span class="text-gray-900">{{ $application->age }} years</span>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Citizenship:</span>
                  <span class="text-gray-900">{{ $application->citizenship }}</span>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Occupation:</span>
                  <span class="text-gray-900">{{ $application->occupation ?? 'Not specified' }}</span>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Civil Status:</span>
                  <span class="text-gray-900">{{ $application->civil_status }}</span>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Address:</span>
                  <span class="text-gray-900 break-words">{{ $application->address }}</span>
                </div>
                <div class="flex flex-col md:col-span-2">
                  <span class="text-gray-500 mb-1">Applied:</span>
                  <span class="text-gray-900">{{ $application->created_at->format('M d, Y h:i A') }}</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-lg p-4 border border-gray-200">
              <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="ph-fill ph-paw-print"></i>
                Pet Experience
              </h4>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Has Pets:</span>
                  <span class="text-gray-900">{{ $application->existing_pets }} pet(s)</span>
                </div>
                <div class="flex flex-col">
                  <span class="text-gray-500 mb-1">Visits Vet:</span>
                  <span class="text-gray-900">{{ $application->visit_veterinarian }}</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-lg p-4 border border-gray-200">
              <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="ph-fill ph-chat-centered-text"></i>
                Adoption Reason
              </h4>
              <p class="text-sm text-gray-700 whitespace-pre-wrap break-words">{{ $application->reason_for_adoption }}</p>
            </div>
          </div>

          <!-- Right Column -->
          <div class="space-y-4">
            <div class="bg-white rounded-lg p-4 border border-gray-200">
              <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="ph-fill ph-image"></i>
                Valid ID
              </h4>
              <div class="rounded-lg overflow-hidden border border-gray-200 hover:border-blue-400 transition-colors group cursor-zoom-in"
                   onclick="openFullSize('{{ asset('storage/' . $application->valid_id) }}', {{ $application->id }})">
                <img src="{{ asset('storage/' . $application->valid_id) }}" 
                  alt="Valid ID" 
                  class="w-full h-auto max-h-48 object-contain group-hover:opacity-90 transition-opacity">
              </div>
              <button type="button" onclick="openFullSize('{{ asset('storage/' . $application->valid_id) }}', {{ $application->id }})"
                class="mt-3 w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors">
                <i class="ph-fill ph-magnifying-glass-plus mr-2"></i>View Full Size
              </button>
            </div>

            @if(in_array($application->status, ['adoption on-going', 'picked up', 'rejected', 'cancelled', 'archived']))
            <div class="bg-white rounded-lg p-4 border border-gray-200">
              <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="ph-fill ph-note-pencil"></i>
                Admin Notes
              </h4>
              
              @php
              $adminNotes = $application->admin_notes ? json_decode($application->admin_notes, true) : [];
              $adminNotes = array_reverse($adminNotes);
              @endphp

              @if(count($adminNotes) > 0)
              <div class="space-y-3 mb-4 max-h-40 overflow-y-auto">
                @foreach($adminNotes as $note)
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                  <div class="flex items-start justify-between gap-2 mb-1">
                    <span class="text-xs font-medium text-gray-700 break-words">{{ $note['admin_name'] ?? 'Admin' }}</span>
                    <span class="text-xs text-gray-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($note['created_at'])->format('M d, Y h:i A') }}</span>
                  </div>
                  <p class="text-sm text-gray-700 break-words">{{ $note['note'] }}</p>
                </div>
                @endforeach
              </div>
              @else
              <p class="text-sm text-gray-500 mb-4 italic">No notes added yet.</p>
              @endif
            </div>
            @endif

            <div class="bg-white rounded-lg p-4 border border-gray-200">
              <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="ph-fill ph-gear"></i>
                Actions
              </h4>
              <div class="flex flex-wrap gap-2">
                @if($application->trashed() || $application->user->trashed() || $application->pet->trashed())
                  <button type="button" onclick="openArchiveModal('{{ $application->id }}')"
                    class="px-3 py-1.5 text-xs bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                    <i class="ph-fill ph-archive mr-1"></i>Archive
                  </button>
                @else
                  @if(in_array($application->status, ['picked up', 'rejected', 'cancelled']))
                  <button type="button" onclick="openArchiveModal('{{ $application->id }}')"
                    class="px-3 py-1.5 text-xs bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                    <i class="ph-fill ph-archive mr-1"></i>Archive
                  </button>
                  @endif
                  
                  @if($application->status === 'to be confirmed')
                  <button type="button" onclick="openResendModal('{{ $application->id }}')"
                    class="px-3 py-2 text-xs border border-orange-300 text-orange-600 rounded-lg hover:bg-orange-50 transition-colors">
                    <i class="ph-fill ph-envelope-simple-open mr-1"></i>Resend Confirmation
                  </button>
                  @endif

                  @if($application->status === 'confirmed')
                  <button type="button" onclick="openMoveToScheduleModal('{{ $application->id }}')"
                    class="px-3 py-2 text-xs bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="ph-fill ph-arrow-right mr-1"></i>Move to Scheduling
                  </button>
                  @endif

                  @if($application->status === 'adoption on-going' || $application->status === 'picked up')
                  <button type="button" onclick="openAddNoteModal('{{ $application->id }}')"
                    class="px-3 py-2 text-sm bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="ph-fill ph-plus mr-2"></i>Add Note
                  </button>
                  @endif

                  @if($application->status === 'adoption on-going')
                  <button type="button" onclick="openMarkAdoptedModal('{{ $application->id }}')"
                    class="px-3 py-2 text-xs bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    <i class="ph-fill ph-check-square mr-1"></i>Mark as Adopted
                  </button>
                  @endif

                  @if(in_array($application->status, ['adoption on-going', 'to be confirmed', 'confirmed', 'to be scheduled']))
                  <button type="button" onclick="openRejectModal('{{ $application->id }}')"
                    class="px-3 py-2 text-xs border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                    <i class="ph-fill ph-x-circle mr-1"></i>Reject Application
                  </button>
                  @endif

                  @if($application->status === 'picked up')
                    <!-- Attach Pet Card Button -->
                    <button type="button" onclick="openAttachPetCardModal('{{ $application->id }}')"
                      class="inline-flex items-center justify-center px-3 py-2 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition">
                      <i class="ph-fill ph-file-plus mr-2"></i>
                      {{ $application->pet_card_path ? 'Replace' : 'Attach' }} Pet Card
                    </button>

                    <!-- Email Pet Card Button (only if pet card is attached) -->
                    @if($application->pet_card_path)
                    <button type="button" onclick="openEmailPetCardModal('{{ $application->id }}')"
                      class="inline-flex items-center justify-center px-3 py-2 bg-green-600 text-white text-xs rounded hover:bg-green-700 transition">
                      <i class="ph-fill ph-envelope mr-2"></i>Email Pet Card
                    </button>

                    <!-- Delete Pet Card Button -->
                    <button type="button" onclick="openDeletePetCardModal('{{ $application->id }}')"
                      class="inline-flex items-center justify-center px-3 py-2 bg-red-600 text-white text-xs rounded hover:bg-red-700 transition">
                      <i class="ph-fill ph-trash mr-2"></i>Remove Pet Card
                    </button>
                    @endif
                  @endif
                @endif
              </div>
            </div>

            <!-- Show Pet Card Status if attached -->
            @if($application->status === 'picked up' && $application->pet_card_path)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
              <div class="flex items-center gap-2 text-blue-700 mb-2">
                <i class="ph-fill ph-file-pdf text-lg"></i>
                <div>
                  <div class="font-semibold text-sm">Pet Card Attached</div>
                  <div class="text-xs whitespace-nowrap">{{ basename($application->pet_card_path) }}</div>
                </div>
              </div>
              <a href="{{ asset('storage/' . $application->pet_card_path) }}" target="_blank"
                class="text-xs text-blue-600 hover:text-blue-800 underline">
                <i class="ph-fill ph-eye mr-1"></i>View Pet Card
              </a>
            </div>
            @endif

            @if($application->status === 'picked up')
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
              <div class="flex items-center gap-2 text-green-700 mb-3">
                <i class="ph-fill ph-check-circle text-lg"></i>
                <div>
                  <div class="font-semibold text-sm">Adoption Completed</div>
                  <div class="text-xs">{{ $application->updated_at->format('M d, Y \a\t h:i A') }}</div>
                </div>
              </div>
            </div>
            @endif

            @if($application->status === 'rejected')
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
              <div class="flex items-center gap-2 text-red-700">
                <i class="ph-fill ph-x-circle text-lg"></i>
                <div>
                  <div class="font-semibold text-sm">Rejected on</div>
                  <div class="text-xs">{{ $application->updated_at->format('M d, Y \a\t h:i A') }}</div>
                </div>
              </div>
            </div>
            @endif

            @if($application->status === 'rejected' && $application->reject_reason)
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
              <div class="flex items-center gap-2 text-red-700">
                <i class="ph-fill ph-warning text-lg"></i>
                <div>
                  <div class="font-semibold text-sm">Rejection Reason</div>
                  <div class="text-xs mt-1">{{ $application->reject_reason }}</div>
                </div>
              </div>
            </div>
            @endif

            @if($application->status === 'cancelled')
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
              <div class="flex items-center gap-2 text-red-700">
                <i class="ph-fill ph-prohibit text-lg"></i>
                <div>
                  <div class="font-semibold text-sm">Cancelled on</div>
                  <div class="text-xs">{{ $application->updated_at->format('M d, Y \a\t h:i A') }}</div>
                </div>
              </div>
            </div>
            @endif

            @if($application->status === 'cancelled' && $application->reject_reason)
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
              <div class="flex items-center gap-2 text-red-700">
                <i class="ph-fill ph-warning text-lg"></i>
                <div>
                  <div class="font-semibold text-sm">Cancellation Reason</div>
                  <div class="text-xs mt-1">{{ $application->reject_reason }}</div>
                </div>
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
  @endforeach

  <!-- Full Size Image Modal -->
  <div id="fullSizeModal" class="fixed inset-0 bg-black/90 z-50 hidden flex-col items-center justify-center p-4">
    <!-- Image Container -->
    <div class="relative flex-1 flex items-center justify-center w-full max-h-full pt-12">
      <div class="relative group">
        <img id="fullSizeImage" src="" alt="Full size view" 
          class="max-w-[90vw] max-h-[calc(100vh-16rem)] object-contain rounded-lg">
        
        <!-- Close Button - Top Right of Image -->
        <button onclick="closeFullSize()"
          class="absolute top-2 right-2 w-8 h-8 flex items-center justify-center text-white hover:text-blue-400 transition-colors bg-black/80 hover:bg-black rounded-full shadow-lg border border-white/20">
          <i class="ph ph-x text-base"></i>
        </button>
      </div>
    </div>
    
    <!-- Image Type Label - Centered at Bottom -->
    <div class="flex justify-center items-center py-6 w-full">
      <div class="bg-black/70 text-white px-3 py-1 rounded-full text-xs backdrop-blur-sm">
        Valid ID
      </div>
    </div>
  </div>

  <!-- Resend Confirmation Modal -->
  <div id="resendModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('resendModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Resend Confirmation Email</h2>
        <p class="text-gray-700 mb-4">Are you sure you want to resend the confirmation email for this application?</p>
        <form id="resendForm" method="POST" action="" class="space-y-4">
            @csrf
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('resendModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600">
                    <i class="ph-fill ph-envelope-simple-open mr-2"></i>Resend Email
                </button>
            </div>
        </form>
    </div>
  </div>

  <!-- Move to Schedule Modal -->
  <div id="moveToScheduleModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('moveToScheduleModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Move to Scheduling</h2>
        <p class="text-sm text-gray-700 mb-3">This will set the status to <span class="font-medium">To be scheduled</span> and email the applicant with scheduling instructions.</p>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
          <p class="text-sm text-yellow-800">
            <i class="ph-fill ph-warning mr-1"></i>
            Other confirmed applications for this pet will be automatically rejected.
          </p>
        </div>
        <form id="moveToScheduleForm" method="POST" action="{{ route('adoption-applications.move-to-schedule') }}">
            @csrf
            <input type="hidden" name="application_id" id="moveToScheduleId">
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('moveToScheduleModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Confirm Move
                </button>
            </div>
        </form>
    </div>
  </div>

  <!-- Mark as Adopted Modal -->
  <div id="markAdoptedModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('markAdoptedModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Confirm Adoption Completion</h2>
        <p class="text-sm text-gray-700 mb-3">Are you sure you want to mark this adoption as completed?</p>
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
          <p class="text-sm text-green-800 font-medium mb-2">This will:</p>
          <ul class="list-disc list-inside text-sm text-green-700 space-y-1">
            <li>Update the pet's status to adopted</li>
            <li>Send a congratulatory email to the adopter</li>
            <li>Notify other users that this pet has been adopted</li>
          </ul>
        </div>
        <form id="markAdoptedForm" method="POST" action="{{ route('admin.adoption-applications.pickedup') }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="application_id" id="markAdoptedId">
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('markAdoptedModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Confirm Completion
                </button>
            </div>
        </form>
    </div>
  </div>

  <!-- Reject Modal -->
  <div id="rejectModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('rejectModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Reject Application</h2>
        <p class="text-sm text-gray-700 mb-4">Please provide a reason for rejecting this application.</p>
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
          <p class="text-sm text-red-800">
            <i class="ph-fill ph-warning mr-1"></i>
            An email notification will be sent to the applicant.
          </p>
        </div>
        <form id="rejectForm" method="POST" action="{{ route('admin.adoption-applications.reject') }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="application_id" id="rejectId">
            <div class="mb-4">
                <label for="rejectReason" class="block text-sm font-medium text-gray-700 mb-2">
                    Rejection Reason <span class="text-red-600">*</span>
                </label>
                <textarea id="rejectReason" name="reject_reason" rows="4" required maxlength="500"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-red-500 focus:border-red-500"
                    placeholder="Explain why this application is being rejected..."></textarea>
                <p class="text-xs text-gray-500 mt-1">Maximum 500 characters</p>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('rejectModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    Reject Application
                </button>
            </div>
        </form>
    </div>
  </div>

  <!-- Archive Modal -->
  <div id="archiveModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('archiveModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="ph-fill ph-archive"></i>
            Confirm Archive
        </h2>
        <p class="text-sm text-gray-700 mb-4">Are you sure you want to archive this adoption application?</p>
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 mb-4">
          <p class="text-sm text-gray-700">
            Archived applications will be moved to a separate section and won't appear in the main list.
          </p>
        </div>
        <form id="archiveForm" method="POST" action="{{ route('admin.adoption-applications.archive') }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="application_id" id="archiveId">
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('archiveModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 flex items-center gap-2">
                    <i class="ph-fill ph-archive"></i>
                    Confirm Archive
                </button>
            </div>
        </form>
    </div>
  </div>

  <!-- Add Admin Note Modal -->
  <div id="addNoteModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('addNoteModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="ph-fill ph-note-pencil"></i>
            Add Admin Note
        </h2>
        <p class="text-sm text-gray-700 mb-4">Add internal notes about this adoption application. These notes are only visible to admins.</p>
        <form id="addNoteForm" method="POST" action="{{ route('admin.adoption-applications.add-note') }}">
            @csrf
            <input type="hidden" name="application_id" id="addNoteApplicationId">
            <div class="mb-4">
                <label for="adminNote" class="block text-sm font-medium text-gray-700 mb-2">
                    Note <span class="text-red-600">*</span>
                </label>
                <textarea id="adminNote" name="note" rows="4" required maxlength="1000"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter your note here..."></textarea>
                <p class="text-xs text-gray-500 mt-1">Maximum 1000 characters</p>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('addNoteModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center gap-2">
                    <i class="ph-fill ph-floppy-disk"></i>
                    Save Note
                </button>
            </div>
        </form>
    </div>
  </div>

  <!-- Attach Pet Card Modal -->
  <div id="attachPetCardModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeModal('attachPetCardModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-file-plus"></i>
        Attach Pet Card
      </h2>
      <p class="text-sm text-gray-700 mb-4">Upload the official pet card PDF document for this adoption.</p>
      <form id="attachPetCardForm" method="POST" action="{{ route('adoption.pet-card.attach') }}" enctype="multipart/form-data" onsubmit="return validatePetCardFile()">
        @csrf
        <input type="hidden" name="application_id" id="attachPetCardApplicationId">
        <div class="mb-4">
          <label for="petCardFile" class="block text-sm font-medium text-gray-700 mb-2">
            Pet Card (PDF) <span class="text-red-600">*</span>
          </label>
          <input type="file" name="pet_card" id="petCardFile" accept=".pdf" required
            onchange="validatePetCardFileSize(this)"
            class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
          <p class="text-xs text-gray-500 mt-1">Maximum file size: 15MB</p>
          <p id="petCardFileError" class="text-xs text-red-600 mt-1 hidden"></p>
        </div>
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeModal('attachPetCardModal')" 
            class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" id="attachPetCardSubmitBtn" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center gap-2">
            <i class="ph-fill ph-upload"></i>
            Upload Pet Card
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Email Pet Card Modal -->
  <div id="emailPetCardModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeModal('emailPetCardModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-envelope"></i>
        Email Pet Card
      </h2>
      <p class="text-sm text-gray-700 mb-4">Send the attached pet card to the adopter's email address.</p>
      <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-green-800 font-medium">This will email the pet card PDF to the adopter.</p>
      </div>
      <form id="emailPetCardForm" method="POST" action="{{ route('adoption.pet-card.email') }}">
        @csrf
        <input type="hidden" name="application_id" id="emailPetCardApplicationId">
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeModal('emailPetCardModal')" 
            class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 flex items-center gap-2">
            <i class="ph-fill ph-paper-plane-tilt"></i>
            Send Pet Card
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Delete Pet Card Modal -->
  <div id="deletePetCardModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeModal('deletePetCardModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-trash"></i>
        Delete Pet Card
      </h2>
      <p class="text-sm text-gray-700 mb-4">Are you sure you want to delete the attached pet card? This action cannot be undone.</p>
      <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-red-800">
          <i class="ph-fill ph-warning mr-1"></i>
          The PDF file will be permanently deleted from the system.
        </p>
      </div>
      <form id="deletePetCardForm" method="POST" action="{{ route('adoption.pet-card.delete') }}">
        @csrf
        @method('DELETE')
        <input type="hidden" name="application_id" id="deletePetCardApplicationId">
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeModal('deletePetCardModal')" 
            class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 flex items-center gap-2">
            <i class="ph-fill ph-trash"></i>
            Confirm Delete
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openApplicationModal(applicationId) {
        const modal = document.getElementById('applicationModal-' + applicationId);
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeApplicationModal(applicationId) {
        const modal = document.getElementById('applicationModal-' + applicationId);
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function copyToClipboard(text, element) {
      navigator.clipboard.writeText(text).then(function() {
          const toast = document.getElementById('copyToast');
          toast.classList.remove('translate-x-20', 'opacity-0');
          toast.classList.add('translate-x-0', 'opacity-100');
          
          const originalText = element.innerHTML;
          element.innerHTML = text + ' <i class="ph-fill ph-check text-xs ml-1 text-green-600"></i>';
          element.classList.add('text-green-600');
          
          setTimeout(function() {
              toast.classList.remove('translate-x-0', 'opacity-100');
              toast.classList.add('translate-x-20', 'opacity-0');
          }, 3000);
          
          setTimeout(function() {
              element.innerHTML = originalText;
              element.classList.remove('text-green-600');
          }, 2000);
      }).catch(function(err) {
          console.error('Failed to copy: ' + err);
      });
    }

    function openFullSize(imageSrc, applicationId) {
      const modal = document.getElementById('fullSizeModal');
      const fullSizeImage = document.getElementById('fullSizeImage');
      
      fullSizeImage.src = imageSrc;
      
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.body.style.overflow = 'hidden';
    }

    function closeFullSize() {
      const modal = document.getElementById('fullSizeModal');
      modal.classList.remove('flex');
      modal.classList.add('hidden');
      document.body.style.overflow = 'auto';
    }

    function openResendModal(appId) {
      const form = document.getElementById('resendForm');
      form.action = `/transactions/${appId}/resend-email`;
      document.getElementById('resendModal').classList.remove('hidden');
    }

    function openMoveToScheduleModal(appId) {
      document.getElementById('moveToScheduleId').value = appId;
      document.getElementById('moveToScheduleModal').classList.remove('hidden');
    }

    function openMarkAdoptedModal(appId) {
      document.getElementById('markAdoptedId').value = appId;
      document.getElementById('markAdoptedModal').classList.remove('hidden');
    }

    function openRejectModal(appId) {
      document.getElementById('rejectId').value = appId;
      document.getElementById('rejectReason').value = '';
      document.getElementById('rejectModal').classList.remove('hidden');
    }

    function openArchiveModal(appId) {
      document.getElementById('archiveId').value = appId;
      document.getElementById('archiveModal').classList.remove('hidden');
    }

    function openAddNoteModal(appId) {
      document.getElementById('addNoteApplicationId').value = appId;
      document.getElementById('adminNote').value = '';
      document.getElementById('addNoteModal').classList.remove('hidden');
    }

    function closeModal(modalId) {
      document.getElementById(modalId).classList.add('hidden');
    }

    function openAttachPetCardModal(appId) {
      document.getElementById('attachPetCardApplicationId').value = appId;
      document.getElementById('petCardFile').value = '';
      document.getElementById('attachPetCardModal').classList.remove('hidden');
    }

    function openEmailPetCardModal(appId) {
      document.getElementById('emailPetCardApplicationId').value = appId;
      document.getElementById('emailPetCardModal').classList.remove('hidden');
    }

    function openDeletePetCardModal(appId) {
      document.getElementById('deletePetCardApplicationId').value = appId;
      document.getElementById('deletePetCardModal').classList.remove('hidden');
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(event) {
      // Close application modals with escape
      if (event.key === 'Escape') {
        const applicationModals = document.querySelectorAll('[id^="applicationModal-"]');
        applicationModals.forEach(modal => {
          if (!modal.classList.contains('hidden')) {
            const applicationId = modal.id.split('-')[1];
            closeApplicationModal(applicationId);
          }
        });
        
        // Close full size image modal
        const fullSizeModal = document.getElementById('fullSizeModal');
        if (!fullSizeModal.classList.contains('hidden')) {
          closeFullSize();
        }

        // Close other modals with escape
        ['attachPetCardModal', 'emailPetCardModal', 'deletePetCardModal', 'resendModal', 'moveToScheduleModal', 'markAdoptedModal', 'rejectModal', 'archiveModal', 'addNoteModal'].forEach(modalId => {
          const modal = document.getElementById(modalId);
          if (modal && !modal.classList.contains('hidden')) {
            closeModal(modalId);
          }
        });
      }
    });

    // Click outside to close modals
    document.addEventListener('click', function(event) {
      // Close application modals when clicking outside
      const applicationModals = document.querySelectorAll('[id^="applicationModal-"]');
      applicationModals.forEach(modal => {
        if (!modal.classList.contains('hidden') && event.target === modal) {
          const applicationId = modal.id.split('-')[1];
          closeApplicationModal(applicationId);
        }
      });
      
      // Close full size image modal when clicking outside
      const fullSizeModal = document.getElementById('fullSizeModal');
      if (!fullSizeModal.classList.contains('hidden') && event.target === fullSizeModal) {
        closeFullSize();
      }

      // Close other modals when clicking outside
      ['attachPetCardModal', 'emailPetCardModal', 'deletePetCardModal', 'resendModal', 'moveToScheduleModal', 'markAdoptedModal', 'rejectModal', 'archiveModal', 'addNoteModal'].forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal && !modal.classList.contains('hidden') && event.target === modal) {
          closeModal(modalId);
        }
      });
    });

    // Handle all form submissions and auto-disable buttons
    document.addEventListener('DOMContentLoaded', function() {
      const forms = document.querySelectorAll('form');
      forms.forEach(form => {
          form.addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                const originalText = submitButton.innerHTML;
                submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Processing...';
                
                submitButton.setAttribute('data-original-text', originalText);
                
                setTimeout(() => {
                    if (submitButton.disabled) {
                        submitButton.disabled = false;
                        const original = submitButton.getAttribute('data-original-text');
                        submitButton.innerHTML = original;
                    }
                }, 10000);
            }
        });
      });
    });

    const MAX_PET_CARD_SIZE = 15 * 1024 * 1024; // 15MB in bytes

    function validatePetCardFileSize(input) {
        const errorElement = document.getElementById('petCardFileError');
        const submitBtn = document.getElementById('attachPetCardSubmitBtn');
        
        if (input.files && input.files[0]) {
            const fileSize = input.files[0].size;
            const fileName = input.files[0].name;
            const fileExtension = fileName.split('.').pop().toLowerCase();
            
            // Check file type
            if (fileExtension !== 'pdf') {
                errorElement.textContent = 'Only PDF files are allowed.';
                errorElement.classList.remove('hidden');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                input.value = '';
                return false;
            }
            
            // Check file size
            if (fileSize > MAX_PET_CARD_SIZE) {
                const fileSizeMB = (fileSize / (1024 * 1024)).toFixed(2);
                errorElement.textContent = `File size (${fileSizeMB}MB) exceeds the maximum allowed size of 15MB.`;
                errorElement.classList.remove('hidden');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                input.value = '';
                return false;
            }
            
            // Valid file
            errorElement.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            return true;
        }
        return true;
    }

    function validatePetCardFile() {
        const fileInput = document.getElementById('petCardFile');
        
        if (!fileInput.files || !fileInput.files[0]) {
            alert('Please select a PDF file to upload.');
            return false;
        }
        
        return validatePetCardFileSize(fileInput);
    }

    // Reset validation when modal opens
    function openAttachPetCardModal(appId) {
        document.getElementById('attachPetCardApplicationId').value = appId;
        document.getElementById('petCardFile').value = '';
        document.getElementById('petCardFileError').classList.add('hidden');
        
        const submitBtn = document.getElementById('attachPetCardSubmitBtn');
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        
        document.getElementById('attachPetCardModal').classList.remove('hidden');
    }
  </script>
</x-admin-layout>