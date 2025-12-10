<x-admin-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Manage Pet Surrender Applications</h1>
      <p class="text-sm text-gray-600 mt-1">Review and process pet surrender applications.</p>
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
                <p class="text-xs text-blue-700">Review <strong>confirmed applications</strong>. Check animal type and contact information.</p>
            </div>

            <!-- Step 2 -->
            <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-blue-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">2</div>
                    <h4 class="font-semibold text-blue-800 text-sm">Process by Type</h4>
                </div>
                <p class="text-xs text-blue-700">
                    <strong>Domestic:</strong> Move to scheduling<br>
                    <strong>Wild/Other:</strong> Contact & arrange retrieval
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-blue-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">3</div>
                    <h4 class="font-semibold text-blue-800 text-sm">Schedule/Approve</h4>
                </div>
                <p class="text-xs text-blue-700">
                    <strong>Domestic:</strong> User schedules within 48h<br>
                    <strong>Wild/Other:</strong> Approve after contact
                </p>
            </div>

            <!-- Step 4 -->
            <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-blue-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">4</div>
                    <h4 class="font-semibold text-blue-800 text-sm">Surrendered & Archive</h4>
                </div>
                <p class="text-xs text-blue-700">Mark as surrendered when animal is received, send notifications, and archive.</p>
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
                        {{ \App\Models\SurrenderApplication::withTrashed()->where('status', 'confirmed')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'to be scheduled']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'to be scheduled' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-calendar mr-2"></i>
                    To Be Scheduled
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'to be scheduled' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\SurrenderApplication::withTrashed()->where('status', 'to be scheduled')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'surrender on-going']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'surrender on-going' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-hourglass mr-2"></i>
                    On-going
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'surrender on-going' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\SurrenderApplication::withTrashed()->where('status', 'surrender on-going')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'completed' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-check-square mr-2"></i>
                    Surrendered
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\SurrenderApplication::withTrashed()->where('status', 'completed')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'to be confirmed']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'to be confirmed' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-clock mr-2"></i>
                    Waiting Confirmation
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'to be confirmed' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\SurrenderApplication::withTrashed()->where('status', 'to be confirmed')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'rejected' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-x-circle mr-2"></i>
                    Rejected
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\SurrenderApplication::withTrashed()->where('status', 'rejected')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'all' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-files mr-2"></i>
                    All Applications
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'all' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\SurrenderApplication::withTrashed()->where('status', '!=', 'archived')->count() }}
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
      {{ $surrenderApplications->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>

    @if($surrenderApplications->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
      <i class="ph-fill ph-file-search text-6xl text-gray-300 mb-4"></i>
      <p class="text-lg text-gray-500">No surrender applications found.</p>
    </div>
    @else

    <!-- Applications Grid -->
    <div class="space-y-6">
      @foreach($surrenderApplications as $application)
      <div class="bg-white rounded-lg shadow-sm border overflow-hidden mb-6 {{ $application->cardStyle }}" id="application-{{ $application->id }}" data-application-id="{{ $application->id }}">
        <!-- Application Header -->
        <div class="p-4">
          <div class="flex flex-col lg:flex-row gap-4">
            <!-- Animal Image + Details -->
            <div class="flex gap-4 lg:flex-1">
              <!-- Animal Image -->
              <div class="flex-shrink-0 w-24 h-24 bg-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group cursor-zoom-in"
                   onclick="openFullSize('{{ $application->animal_photos ? asset('storage/' . json_decode($application->animal_photos)[0]) : '#' }}', {{ $application->id }})">
                @if($application->animal_photos)
                <img src="{{ asset('storage/' . json_decode($application->animal_photos)[0]) }}" alt="{{ $application->pet_name ?? 'Animal' }}"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                  <i class="ph-fill ph-paw-print text-4xl text-gray-400"></i>
                </div>
                @endif
              </div>

              <!-- Animal Details -->
              <div class="flex-1 min-w-0 space-y-2">
                <div class="flex items-start justify-between gap-2">
                  <h2 class="text-lg font-bold text-gray-900 truncate cursor-pointer hover:text-blue-600 transition-colors group relative" 
                      onclick="copyToClipboard('{{ $application->transaction_number }}', this)"
                      title="Click to copy">
                    {{ $application->transaction_number }}
                    <i class="ph-fill ph-copy text-sm ml-1 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                  </h2>
                  <span class="px-2.5 py-1 text-xs font-medium rounded-full whitespace-nowrap flex-shrink-0
                    {{ $application->status === 'to be confirmed' ? 'bg-orange-100 text-orange-700' : '' }}
                    {{ $application->status === 'confirmed' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $application->status === 'to be scheduled' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $application->status === 'surrender on-going' ? 'bg-indigo-100 text-indigo-700' : '' }}
                    {{ $application->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $application->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                    @switch($application->status)
                      @case('to be confirmed') <i class="ph-fill ph-clock"></i> Waiting @break
                      @case('confirmed') <i class="ph-fill ph-check-circle"></i> Confirmed @break
                      @case('to be scheduled') <i class="ph-fill ph-calendar"></i> To Be Scheduled @break
                      @case('surrender on-going') <i class="ph-fill ph-hourglass"></i> On-going @break
                      @case('completed') <i class="ph-fill ph-check-square"></i> Surrendered @break
                      @case('rejected') <i class="ph-fill ph-x-circle"></i> Rejected @break
                    @endswitch
                  </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 text-sm">
                  <div>
                    <span class="text-gray-500">Animal Name:</span>
                    <span class="text-gray-900 font-medium ml-1">{{ ucfirst($application->pet_name ?? 'Unnamed') }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Animal Type:</span>
                    <span class="text-gray-900 ml-1">
                        @if($application->animal_type === 'domestic')
                            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                <i class="ph-fill ph-house-simple mr-1"></i>Domestic Animal
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                <i class="ph-fill ph-tree mr-1"></i>Wild/Endangered/Other
                            </span>
                        @endif
                    </span>
                  </div>
                  <div>
                    <span class="text-gray-500">Species:</span>
                    <span class="text-gray-900 ml-1">{{ ucfirst($application->species) }}</span>
                  </div>
                  @if($application->breed)
                  <div>
                    <span class="text-gray-500">Breed:</span>
                    <span class="text-gray-900 ml-1">{{ ucwords($application->breed) }}</span>
                  </div>
                  @endif
                  <div>
                    <span class="text-gray-500">Sex:</span>
                    <span class="text-gray-900 ml-1">{{ ucfirst($application->sex) }}</span>
                  </div>
                  <div class="col-span-1 sm:col-span-2">
                    <span class="text-gray-500">Applied:</span>
                    <span class="text-gray-900 ml-1">{{ $application->created_at->format('M d, Y') }} <span class="text-gray-500 text-xs">({{ $application->created_at->diffForHumans() }})</span></span>
                  </div>
                </div>

                @if($application->confirmed_at && $application->status === 'confirmed')
                <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded text-xs">
                  <i class="ph-fill ph-check-circle text-blue-700"></i>
                  <span class="text-blue-800 font-medium ml-1">Confirmed:</span>
                  <span class="text-blue-700 ml-1">{{ \Carbon\Carbon::parse($application->confirmed_at)->format('M d, Y h:i A') }}</span>
                </div>
                @endif

                @if($application->surrender_date && in_array($application->status, ['surrender on-going', 'completed', 'rejected']))
                <div class="mt-2 p-2 {{ $application->is_overdue ? 'bg-red-50 border-red-200' : 'bg-indigo-50 border-indigo-200' }} border rounded text-xs">
                  <i class="ph-fill ph-calendar-check {{ $application->is_overdue ? 'text-red-700' : 'text-indigo-700' }}"></i>
                  <span class="{{ $application->is_overdue ? 'text-red-800' : 'text-indigo-800' }} font-medium ml-1">Scheduled Surrender:</span>
                  <span class="{{ $application->is_overdue ? 'text-red-700' : 'text-indigo-700' }} ml-1">{{ \Carbon\Carbon::parse($application->surrender_date)->format('l, F d, Y') }}</span>
                  @if($application->is_overdue)
                  <div class="mt-1 flex items-center gap-1">
                    <i class="ph-fill ph-warning text-red-700"></i>
                    <span class="text-red-800 font-semibold">{{ $application->overdue_message }}</span>
                  </div>
                  @endif
                </div>
                @endif

                @if($application->isUserDeleted ?? false)
                <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded text-xs">
                  <div class="flex items-center gap-2 text-red-700">
                    <i class="ph-fill ph-warning text-base"></i>
                    <div>
                      <div class="font-semibold">User Account Deleted</div>
                      <div>This user has deleted their account.</div>
                    </div>
                  </div>
                </div>
                @endif

                @if($application->status === 'rejected' && $application->reject_reason)
                <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded text-xs">
                  <div>
                    <span class="text-red-800 font-medium">Reason:</span>
                    <p class="text-red-700 mt-1">{{ $application->reject_reason }}</p>
                  </div>
                </div>
                @endif
              </div>
            </div>

            <!-- Applicant Details -->
            <div class="w-full lg:w-auto lg:flex-1 space-y-2 pt-4 border-t lg:border-t-0 lg:border-l lg:pl-4 border-gray-200">
              <button onclick="toggleApplicant('{{ $application->id }}')" 
                class="w-full text-left lg:cursor-default">
                <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center justify-between lg:justify-start">
                  <span><i class="ph-fill ph-user-circle mr-1"></i>Applicant Details</span>
                  <i id="applicant-icon-{{ $application->id }}" class="ph-fill ph-caret-right text-sm lg:hidden"></i>
                </h3>
              </button>
              
              <div id="applicant-{{ $application->id }}" class="hidden lg:block">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-2 gap-y-1.5 text-sm">
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Name:</span>
                    <div class="flex flex-col gap-1">
                      <span class="text-gray-900 font-medium">{{ ucwords(strtolower($application->full_name)) }}</span>
                      @if($application->isUserDeleted ?? false)
                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full {{ $application->userDeletedBadge }} self-start">
                          <i class="ph-fill ph-user-minus mr-1"></i>User Deleted
                        </span>
                      @endif
                    </div>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Age:</span>
                    <span class="text-gray-900">{{ $application->age }} years</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Email:</span>
                    <span class="text-gray-900 break-all">{{ $application->email }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Phone:</span>
                    <span class="text-gray-900">{{ $application->contact_number }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Citizenship:</span>
                    <span class="text-gray-900">{{ $application->citizenship }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Status:</span>
                    <span class="text-gray-900">{{ $application->civil_status }}</span>
                  </div>
                  <div class="flex items-start sm:col-span-2">
                    <span class="text-gray-500 w-20 flex-shrink-0">Address:</span>
                    <span class="text-gray-900">{{ $application->address }}</span>
                  </div>
                </div>

                <!-- Collapsible Reason -->
                <div class="mt-2">
                  <button onclick="toggleReason('{{ $application->id }}')" 
                    class="text-xs text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
                    <i id="reason-icon-{{ $application->id }}" class="ph-fill ph-caret-right text-sm"></i>
                    View Surrender Reason
                  </button>
                  <div id="reason-{{ $application->id }}" class="hidden mt-2 p-2 bg-gray-50 rounded text-xs text-gray-700 border border-gray-200">
                    {{ $application->reason }}
                  </div>
                </div>

                <!-- Animal Photos Preview -->
                @if($application->animal_photos)
                <div class="mt-2">
                  <button onclick="togglePhotos('{{ $application->id }}')" 
                    class="text-xs text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
                    <i id="photos-icon-{{ $application->id }}" class="ph-fill ph-caret-right text-sm"></i>
                    View Animal Photos ({{ count(json_decode($application->animal_photos)) }})
                  </button>
                  <div id="photos-{{ $application->id }}" class="hidden mt-2 flex flex-wrap gap-2">
                    @foreach(json_decode($application->animal_photos) as $index => $photo)
                    <div class="w-16 h-16 rounded-lg overflow-hidden border border-gray-300 hover:border-blue-500 transition shadow-sm cursor-zoom-in"
                         onclick="openFullSize('{{ asset('storage/' . $photo) }}', {{ $application->id }})">
                      <img src="{{ asset('storage/' . $photo) }}" alt="Animal photo {{ $index + 1 }}"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-200">
                    </div>
                    @endforeach
                  </div>
                </div>
                @endif
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-3 pt-3 border-t border-gray-200 flex flex-wrap gap-2">
            @if($application->status === 'to be confirmed')
            <button type="button" onclick="openResendModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs border border-orange-300 text-orange-600 rounded hover:bg-orange-50 transition">
              <i class="ph-fill ph-envelope-simple-open mr-1"></i>Resend Confirmation
            </button>
            @endif

            @if($application->status === 'confirmed')
              @if($application->animal_type === 'domestic')
              <button type="button" onclick="openMoveToScheduleModal('{{ $application->id }}')"
                class="px-3 py-1.5 text-xs bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                <i class="ph-fill ph-arrow-right mr-1"></i>Move to Scheduling
              </button>
              @else
              <button type="button" onclick="openApproveWildModal('{{ $application->id }}')"
                class="px-3 py-1.5 text-xs bg-green-600 text-white rounded hover:bg-green-700 transition">
                <i class="ph-fill ph-check-circle mr-1"></i>Approve Wild Animal
              </button>
              @endif
            @endif

            @if($application->status === 'surrender on-going')
            <button type="button" onclick="openCompleteModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs bg-green-600 text-white rounded hover:bg-green-700 transition">
              <i class="ph-fill ph-check-square mr-1"></i>Mark as Surrendered
            </button>
            @endif

            @if(in_array($application->status, ['to be confirmed', 'confirmed', 'to be scheduled']))
            <button type="button" onclick="openRejectModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs border border-red-300 text-red-600 rounded hover:bg-red-50 transition">
              <i class="ph-fill ph-x-circle mr-1"></i>Reject
            </button>
            @endif

            <button type="button" onclick="openFullSize('{{ asset('storage/' . $application->valid_id_path) }}', {{ $application->id }})"
              class="px-3 py-1.5 text-xs border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition inline-flex items-center">
              <i class="ph-fill ph-image mr-1"></i>View ID
            </button>

            @if(in_array($application->status, ['confirmed', 'surrender on-going', 'completed']))
            <button type="button" onclick="openAddNoteModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition">
              <i class="ph-fill ph-note-pencil mr-1"></i>Add Note
            </button>
            @endif

            @if(in_array($application->status, ['completed', 'rejected']))
            <button type="button" onclick="openArchiveModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs bg-gray-600 text-white rounded hover:bg-gray-700 transition">
              <i class="ph-fill ph-archive mr-1"></i>Archive
            </button>
            @endif

            @if($application->status === 'rejected')
              <div class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded text-xs font-medium">
                <i class="ph-fill ph-x-circle mr-1"></i>Rejected on {{ $application->updated_at->format('M d, Y \a\t h:i A') }}
              </div>
            @endif

            @if($application->status === 'completed')
              <div class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 rounded text-xs font-medium">
                <i class="ph-fill ph-check-circle mr-1"></i>Surrendered on {{ $application->updated_at->format('M d, Y \a\t h:i A') }}
              </div>
            @endif
          </div>

          <!-- Admin Notes Section -->
          @if(in_array($application->status, ['confirmed', 'surrender on-going', 'completed']))
          <div class="mt-3 pt-3 border-t border-gray-200">
            <button onclick="toggleAdminNotes('{{ $application->id }}')" 
              class="w-full text-left px-3 py-2 hover:bg-gray-50 rounded-lg transition-colors flex items-center justify-between group">
              <h4 class="text-sm font-semibold text-gray-700 flex items-center">
                <i class="ph-fill ph-note-pencil mr-1"></i>
                Admin Notes
                @if($application->admin_notes)
                <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-600">
                  {{ count(json_decode($application->admin_notes, true)) }}
                </span>
                @endif
              </h4>
              <i id="notes-icon-{{ $application->id }}" class="ph-fill ph-caret-right text-sm text-gray-400 group-hover:text-gray-600 transition-colors"></i>
            </button>
            
            <div id="admin-notes-{{ $application->id }}" class="hidden mt-2">
              @php
              $adminNotes = $application->admin_notes ? json_decode($application->admin_notes, true) : [];
              $adminNotes = array_reverse($adminNotes);
              @endphp

              @if(count($adminNotes) > 0)
              <div class="space-y-2 max-h-48 overflow-y-auto bg-gray-50 rounded-lg p-3 border border-gray-200">
                @foreach($adminNotes as $note)
                <div class="bg-white rounded-lg p-3 border border-gray-100">
                  <div class="flex items-start justify-between gap-2 mb-1">
                    <span class="text-xs font-medium text-gray-700">{{ $note['admin_name'] ?? 'Admin' }}</span>
                    <span class="text-gray-500 text-xs whitespace-nowrap">{{ \Carbon\Carbon::parse($note['created_at'])->format('M d, Y h:i A') }}</span>
                  </div>
                  <p class="text-sm text-gray-600">{{ $note['note'] }}</p>
                </div>
                @endforeach
              </div>
              @else
              <div class="p-3 bg-gray-50 rounded-lg border border-gray-200 text-center">
                <p class="text-sm text-gray-500 italic">No notes added yet.</p>
              </div>
              @endif
            </div>
          </div>
          @endif
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>

  <!-- Toast Notification -->
  <div id="copyToast" class="fixed bottom-4 right-4 bg-gray-900 text-white px-4 py-3 rounded-lg shadow-lg transform translate-x-20 opacity-0 transition-all duration-300 z-50 flex items-center gap-2">
    <i class="ph-fill ph-check-circle text-green-400"></i>
    <span class="whitespace-nowrap">Transaction number copied!</span>
  </div>

  <!-- Full Size Image Modal -->
  <div id="fullSizeModal" class="fixed inset-0 bg-black/90 z-50 hidden flex-col items-center justify-center p-4">
    <!-- Image Container -->
    <div class="relative flex-1 flex items-center justify-center w-full max-h-full pt-12">
      <div class="relative group">
        <img id="fullSizeImage" src="" alt="Full size view" 
          class="max-w-[90vw] max-h-[calc(100vh-16rem)] object-contain rounded-lg">
        
        <!-- Previous Button -->
        <button onclick="navigateFullSize(-1)"
          class="absolute left-2 top-1/2 -translate-y-1/2 z-10 text-white hover:text-blue-400 transition-all bg-black/50 hover:bg-black/70 rounded-full p-3 opacity-0 group-hover:opacity-100">
          <i class="ph ph-caret-left text-2xl"></i>
        </button>
        
        <!-- Next Button -->
        <button onclick="navigateFullSize(1)"
          class="absolute right-2 top-1/2 -translate-y-1/2 z-10 text-white hover:text-blue-400 transition-all bg-black/50 hover:bg-black/70 rounded-full p-3 opacity-0 group-hover:opacity-100">
          <i class="ph ph-caret-right text-2xl"></i>
        </button>
        
        <!-- Close Button - Top Right of Image -->
        <button onclick="closeFullSize()"
          class="absolute top-2 right-2 w-8 h-8 flex items-center justify-center text-white hover:text-blue-400 transition-colors bg-black/80 hover:bg-black rounded-full shadow-lg border border-white/20">
          <i class="ph ph-x text-base"></i>
        </button>
      </div>
    </div>
    
    <!-- Bottom Info - Centered -->
    <div class="flex flex-col items-center justify-center gap-2 py-6 w-full">
      <div class="bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur-sm">
        <span id="imageCounter">1 / 1</span>
      </div>
      <div id="imageType" class="bg-black/70 text-white px-3 py-1 rounded-full text-xs backdrop-blur-sm"></div>
    </div>
  </div>

  <!-- Add Note Modal -->
  <div id="addNoteModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('addNoteModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="ph-fill ph-note-pencil"></i>
            Add Admin Note
        </h2>
        <p class="text-sm text-gray-700 mb-4">Add internal notes about this surrender application. These notes are only visible to admins.</p>
        <form id="addNoteForm" method="POST" action="{{ route('admin.surrender.add-note') }}">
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

  <!-- Move to Schedule Modal -->
  <div id="moveToScheduleModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('moveToScheduleModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Move to Scheduling</h2>
        <p class="text-sm text-gray-700 mb-3">This will set the status to <span class="font-medium">To be scheduled</span> for this domestic animal surrender.</p>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
          <p class="text-sm text-yellow-800">
            <i class="ph-fill ph-warning mr-1"></i>
            The applicant will have <strong>48 hours</strong> to schedule a surrender date.
          </p>
        </div>
        <form id="moveToScheduleForm" method="POST" action="{{ route('surrender-applications.move-to-schedule') }}">
            @csrf
            <input type="hidden" name="application_id" id="moveToScheduleId">
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('moveToScheduleModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Move to Scheduling
                </button>
            </div>
        </form>
    </div>
  </div>

  <!-- Approve Wild Animal Modal -->
  <div id="approveWildModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('approveWildModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Approve Wild Animal Surrender</h2>
        <p class="text-sm text-gray-700 mb-3">This will approve the wild animal surrender and move it to <span class="font-medium">On-going</span> status.</p>
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
          <p class="text-sm text-green-800">
            <i class="ph-fill ph-check-circle mr-1"></i>
            The retrieval process can now begin. Make sure you have contacted the applicant and arranged the retrieval.
          </p>
        </div>
        <form id="approveWildForm" method="POST" action="{{ route('surrender-applications.approve-wild') }}">
            @csrf
            <input type="hidden" name="application_id" id="approveWildId">
            <div class="mb-4">
                <label for="approveNote" class="block text-sm font-medium text-gray-700 mb-2">
                    Optional Note
                </label>
                <textarea id="approveNote" name="note" rows="3" maxlength="1000"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    placeholder="Add any notes about the retrieval arrangement..."></textarea>
                <p class="text-xs text-gray-500 mt-1">Maximum 1000 characters</p>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('approveWildModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Approve Surrender
                </button>
            </div>
        </form>
    </div>
  </div>

  <!-- Complete Modal -->
  <div id="completeModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('completeModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Mark as Surrendered</h2>
        <p class="text-sm text-gray-700 mb-4">Are you sure you want to mark this as surrendered?</p>
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
          <p class="text-sm text-green-800">
            <i class="ph-fill ph-check-circle mr-1"></i>
            This will notify the applicant that the surrender process is complete.
          </p>
        </div>
        <form id="completeForm" method="POST" action="{{ route('surrender-applications.completed') }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="application_id" id="completeApplicationId">
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('completeModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    <i class="ph-fill ph-check-square mr-2"></i>Mark as Surrendered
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
        <form id="rejectForm" method="POST" action="{{ route('surrender-applications.reject') }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="application_id" id="rejectApplicationId">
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
        <p class="text-sm text-gray-700 mb-4">Are you sure you want to archive this surrender application?</p>
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 mb-4">
          <p class="text-sm text-gray-700">
            Archived applications will be moved to a separate section and won't appear in the main list.
          </p>
        </div>
        <form id="archiveForm" method="POST" action="{{ route('admin.surrender-applications.archive') }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="application_id" id="archiveApplicationId">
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

  <!-- Resend Confirmation Modal -->
  <div id="resendModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button onclick="closeModal('resendModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Resend Confirmation Email</h2>
        <p class="text-gray-700 mb-4">Are you sure you want to resend the confirmation email for this surrender application?</p>
        <form id="resendForm" method="POST" action="" class="space-y-4">
            @csrf
            <input type="hidden" name="application_id" id="resendApplicationId">
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('resendModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600">
                    <i class="ph-fill ph-envelope-simple-open mr-2"></i>Resend Email
                </button>
            </div>
        </form>
    </div>
  </div>

  <script>
    let currentFullSizeIndex = 0;
    let fullSizeImages = [];
    let currentApplicationId = null;

    function toggleApplicant(applicationId) {
      const element = document.getElementById(`applicant-${applicationId}`);
      const icon = document.getElementById(`applicant-icon-${applicationId}`);
      
      element.classList.toggle('hidden');
      icon.classList.toggle('ph-caret-right');
      icon.classList.toggle('ph-caret-down');
    }

    function toggleReason(applicationId) {
      const element = document.getElementById(`reason-${applicationId}`);
      const icon = document.getElementById(`reason-icon-${applicationId}`);
      
      element.classList.toggle('hidden');
      icon.classList.toggle('ph-caret-right');
      icon.classList.toggle('ph-caret-down');
    }

    function togglePhotos(applicationId) {
      const element = document.getElementById(`photos-${applicationId}`);
      const icon = document.getElementById(`photos-icon-${applicationId}`);
      
      element.classList.toggle('hidden');
      icon.classList.toggle('ph-caret-right');
      icon.classList.toggle('ph-caret-down');
    }

    function copyToClipboard(text, element) {
      navigator.clipboard.writeText(text).then(() => {
        const toast = document.getElementById('copyToast');
        toast.classList.remove('translate-x-20', 'opacity-0');
        toast.classList.add('translate-x-0', 'opacity-100');
        
        const originalText = element.innerHTML;
        element.innerHTML = text + ' <i class="ph-fill ph-check text-xs ml-1 text-green-600"></i>';
        element.classList.add('text-green-600');
        
        setTimeout(() => {
          toast.classList.remove('translate-x-0', 'opacity-100');
          toast.classList.add('translate-x-20', 'opacity-0');
        }, 3000);
        
        setTimeout(() => {
          element.innerHTML = originalText;
          element.classList.remove('text-green-600');
        }, 2000);
      }).catch((err) => {
        console.error('Failed to copy: ' + err);
      });
    }

    function openFullSize(imageSrc, applicationId) {
        const modal = document.getElementById('fullSizeModal');
        const fullSizeImage = document.getElementById('fullSizeImage');
        
        currentApplicationId = applicationId;
        
        // Get the specific application element using the data attribute
        const applicationElement = document.querySelector(`[data-application-id="${applicationId}"]`);
        if (!applicationElement) return;
        
        // Collect all images from THIS SPECIFIC application only
        fullSizeImages = [];
        const imageTypes = [];
        
        // Get animal photos from the photos section within this application
        const photosContainer = applicationElement.querySelector(`#photos-${applicationId}`);
        if (photosContainer) {
            const animalPhotos = photosContainer.querySelectorAll('img[alt^="Animal photo"]');
            animalPhotos.forEach(img => {
                fullSizeImages.push(img.src);
                imageTypes.push('Animal Photo');
            });
        }
        
        // Find the clicked image index
        currentFullSizeIndex = fullSizeImages.findIndex(src => src === imageSrc);
        
        // If it's the valid ID (not found in animal photos)
        if (currentFullSizeIndex === -1) {
            fullSizeImages.push(imageSrc);
            imageTypes.push('Valid ID');
            currentFullSizeIndex = fullSizeImages.length - 1;
        }
        
        // Store image types for display
        window.imageTypes = imageTypes;
        
        fullSizeImage.src = imageSrc;
        updateImageInfo();
        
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

    function navigateFullSize(direction) {
      currentFullSizeIndex += direction;
      
      // Loop around
      if (currentFullSizeIndex < 0) {
        currentFullSizeIndex = fullSizeImages.length - 1;
      } else if (currentFullSizeIndex >= fullSizeImages.length) {
        currentFullSizeIndex = 0;
      }
      
      const fullSizeImage = document.getElementById('fullSizeImage');
      fullSizeImage.src = fullSizeImages[currentFullSizeIndex];
      updateImageInfo();
    }

    function updateImageInfo() {
      const counter = document.getElementById('imageCounter');
      const typeLabel = document.getElementById('imageType');
      
      counter.textContent = `${currentFullSizeIndex + 1} / ${fullSizeImages.length}`;
      
      if (window.imageTypes && window.imageTypes[currentFullSizeIndex]) {
        typeLabel.textContent = window.imageTypes[currentFullSizeIndex];
        typeLabel.style.display = 'block';
      } else {
        typeLabel.style.display = 'none';
      }
    }

    function openAddNoteModal(appId) {
      document.getElementById('addNoteApplicationId').value = appId;
      document.getElementById('adminNote').value = '';
      document.getElementById('addNoteModal').classList.remove('hidden');
    }

    function toggleAdminNotes(applicationId) {
      const notesDiv = document.getElementById(`admin-notes-${applicationId}`);
      const icon = document.getElementById(`notes-icon-${applicationId}`);
      
      notesDiv.classList.toggle('hidden');
      icon.classList.toggle('ph-caret-right');
      icon.classList.toggle('ph-caret-down');
    }

    function openMoveToScheduleModal(appId) {
      document.getElementById('moveToScheduleId').value = appId;
      document.getElementById('moveToScheduleModal').classList.remove('hidden');
    }

    function openApproveWildModal(appId) {
      document.getElementById('approveWildId').value = appId;
      document.getElementById('approveNote').value = '';
      document.getElementById('approveWildModal').classList.remove('hidden');
    }

    function openCompleteModal(appId) {
      document.getElementById('completeApplicationId').value = appId;
      document.getElementById('completeModal').classList.remove('hidden');
    }

    function openRejectModal(appId) {
      document.getElementById('rejectApplicationId').value = appId;
      document.getElementById('rejectReason').value = '';
      document.getElementById('rejectModal').classList.remove('hidden');
    }

    function openArchiveModal(appId) {
      document.getElementById('archiveApplicationId').value = appId;
      document.getElementById('archiveModal').classList.remove('hidden');
    }

    function openResendModal(appId) {
      const form = document.getElementById('resendForm');
      form.action = `/transactions/${appId}/resend-surrender-email`;
      document.getElementById('resendApplicationId').value = appId;
      document.getElementById('resendModal').classList.remove('hidden');
    }

    function closeModal(modalId) {
      document.getElementById(modalId).classList.add('hidden');
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(event) {
      const modal = document.getElementById('fullSizeModal');
      if (!modal.classList.contains('hidden')) {
        if (event.key === 'Escape') {
          closeFullSize();
        } else if (event.key === 'ArrowLeft') {
          navigateFullSize(-1);
        } else if (event.key === 'ArrowRight') {
          navigateFullSize(1);
        }
      }

      // Close other modals with escape
      if (event.key === 'Escape') {
        ['addNoteModal', 'moveToScheduleModal', 'approveWildModal', 'completeModal', 'rejectModal', 'archiveModal', 'resendModal'].forEach(modalId => {
          const modal = document.getElementById(modalId);
          if (modal && !modal.classList.contains('hidden')) {
            closeModal(modalId);
          }
        });
      }
    });

    // Click outside to close modals
    document.getElementById('fullSizeModal')?.addEventListener('click', function(event) {
        // Get the image and its container
        const fullSizeImage = document.getElementById('fullSizeImage');
        const imageContainer = fullSizeImage?.parentElement;
        
        // Close if click is NOT on the image or its direct container
        if (fullSizeImage && imageContainer && !imageContainer.contains(event.target)) {
            closeFullSize();
        }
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

      // Close modals on background click
      ['addNoteModal', 'moveToScheduleModal', 'approveWildModal', 'completeModal', 'rejectModal', 'archiveModal', 'resendModal'].forEach(modalId => {
        document.getElementById(modalId)?.addEventListener('click', (e) => {
          if (e.target === e.currentTarget) {
            closeModal(modalId);
          }
        });
      });
    });
  </script>
</x-admin-layout>