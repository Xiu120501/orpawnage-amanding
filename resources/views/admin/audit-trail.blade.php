<x-admin-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Admin Audit Trail</h1>
            <p class="text-sm text-gray-600 mt-1">Track all admin actions and modifications across the platform</p>
        </div>
        
        <div class="flex gap-2 sm:gap-3">
            <a href="{{ route('admin.audit-trail.download') }}" 
            class="inline-flex items-center justify-center
                    px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors
                    sm:px-4 sm:py-2 sm:rounded-lg
                    xs:px-3 xs:py-3 xs:rounded-full xs:w-10 xs:h-10">
                <i class="ph-fill ph-download-simple sm:mr-2"></i>
                <span class="hidden sm:inline">Download CSV</span>
            </a>
            <a href="{{ route('admin.users') }}" 
            class="inline-flex items-center justify-center
                    px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors
                    sm:px-4 sm:py-2 sm:rounded-lg
                    xs:px-3 xs:py-3 xs:rounded-full xs:w-10 xs:h-10">
                <i class="ph-fill ph-arrow-left sm:mr-2"></i>
                <span class="hidden sm:inline">Back to Users</span>
            </a>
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

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="p-3 sm:p-4 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('admin.audit-trail') }}" class="space-y-3">
                <!-- Search Input -->
                <div class="w-full">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                              placeholder="Search actions, descriptions, or users..."
                              class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
                        <div class="absolute left-3 inset-y-0 flex items-center h-full pointer-events-none">
                            <i class="ph-fill ph-magnifying-glass text-gray-500"></i>
                        </div>
                    </div>
                </div>

                <!-- Date Range Inputs -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                              class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                              class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <button type="submit" class="flex-1 sm:flex-initial px-4 py-2 bg-blue-500 text-white rounded-lg text-sm hover:bg-blue-600 transition whitespace-nowrap">
                        <i class="ph-fill ph-magnifying-glass mr-1"></i>Apply Filters
                    </button>

                    @if(request('search') || request('start_date') || request('end_date'))
                    <a href="{{ route('admin.audit-trail') }}"
                      class="flex-1 sm:flex-initial px-3 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition text-center whitespace-nowrap">
                        <i class="ph-fill ph-x mr-1"></i>Clear Filters
                    </a>
                    @endif
                </div>

                <!-- Active Filters Badges -->
                @if(request('search') || request('start_date') || request('end_date'))
                <div class="flex flex-wrap gap-2 pt-2 border-t border-gray-200">
                    @if(request('search'))
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        Search: "{{ request('search') }}"
                        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="ml-1 hover:text-blue-900">
                            <i class="ph-fill ph-x"></i>
                        </a>
                    </span>
                    @endif
                    @if(request('start_date'))
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        From: {{ \Carbon\Carbon::parse(request('start_date'))->format('M d, Y') }}
                        <a href="{{ request()->fullUrlWithQuery(['start_date' => null]) }}" class="ml-1 hover:text-green-900">
                            <i class="ph-fill ph-x"></i>
                        </a>
                    </span>
                    @endif
                    @if(request('end_date'))
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        To: {{ \Carbon\Carbon::parse(request('end_date'))->format('M d, Y') }}
                        <a href="{{ request()->fullUrlWithQuery(['end_date' => null]) }}" class="ml-1 hover:text-green-900">
                            <i class="ph-fill ph-x"></i>
                        </a>
                    </span>
                    @endif
                </div>
                @endif
            </form>
        </div>

        <!-- Stats Summary -->
        <div class="p-4 border-b border-gray-200">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <div class="flex items-center gap-2">
                        <i class="ph-fill ph-clipboard-text text-blue-600 text-lg"></i>
                        <span class="text-sm font-medium text-blue-800">Total Records</span>
                    </div>
                    <p class="text-2xl font-bold text-blue-900 mt-1">{{ $auditTrails->total() }}</p>
                </div>
                <div class="bg-purple-50 border border-purple-200 rounded-lg p-3">
                  <div class="flex items-center gap-2">
                      <i class="ph-fill ph-calendar text-purple-600 text-lg"></i>
                      <span class="text-sm font-medium text-purple-800">
                        Filtered Date Range
                      </span>
                  </div>
                  <p class="text-sm text-purple-900 mt-1">
                    {{ \Carbon\Carbon::parse(request('start_date'))->format('M d, Y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('M d, Y') }}
                  </p>
                  @if(request('start_date') || request('end_date'))
                  <p class="text-xs text-purple-600 mt-1">
                      Showing filtered results
                  </p>
                  @endif
              </div>
            </div>
        </div>
    </div>

    <!-- Audit Trail Content -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        @if($auditTrails->isEmpty())
        <div class="text-center py-12">
            <i class="ph-fill ph-clipboard-text text-4xl sm:text-6xl text-gray-300 mb-4"></i>
            <p class="text-base sm:text-lg text-gray-500">No audit trail records found.</p>
            @if(request('search') || request('date'))
            <p class="text-xs sm:text-sm text-gray-400 mt-2">Try adjusting your search filters</p>
            @endif
        </div>
        @else

        <!-- Pagination -->
          <div class="p-4 border-b border-gray-200">
              {{ $auditTrails->appends(request()->except('page'))->links() }}
          </div>

        <div class="space-y-3 sm:space-y-4 p-3 sm:p-6">
            @foreach($auditTrails as $audit)
            <div class="border border-gray-200 rounded-lg p-3 sm:p-4 hover:bg-gray-50 transition-colors">
                <div class="flex flex-col space-y-3">
                    <!-- Header Section -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                        <!-- Admin Info -->
                        <div class="flex items-center gap-2 flex-1 min-w-0">
                            <img class="h-8 w-8 sm:h-10 sm:w-10 rounded-full flex-shrink-0" 
                                src="{{ asset('images/profile_pic.png') }}" 
                                alt="Admin Avatar">
                            <div class="min-w-0 flex-1">
                                <div class="font-medium text-gray-900 text-sm sm:text-base truncate">
                                    {{ $audit->user->username ?? 'System' }}
                                </div>
                                <div class="text-xs sm:text-sm text-gray-500 truncate">
                                    {{ $audit->user->email ?? 'system@example.com' }}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Badge -->
                        <span class="px-2 py-1 text-xs font-medium rounded-full self-start sm:self-auto whitespace-nowrap
                            @if(str_contains($audit->action, 'update')) bg-blue-100 text-blue-800
                            @elseif(str_contains($audit->action, 'delete')) bg-red-100 text-red-800
                            @elseif(str_contains($audit->action, 'create')) bg-green-100 text-green-800
                            @elseif(str_contains($audit->action, 'ban')) bg-orange-100 text-orange-800
                            @elseif(str_contains($audit->action, 'grant')) bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst(str_replace('_', ' ', $audit->action)) }}
                        </span>
                    </div>
                    
                    <!-- Description -->
                    <p class="text-sm sm:text-base text-gray-700 break-words">{{ $audit->description }}</p>
                    
                    <!-- Metadata -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 text-xs sm:text-sm text-gray-500">
                        <span class="flex items-center gap-1 flex-shrink-0">
                            <i class="ph-fill ph-clock"></i>
                            <span class="truncate">{{ $audit->created_at->format('M d, Y g:i A') }}</span>
                        </span>
                        @if($audit->ip_address)
                        <span class="flex items-center gap-1 flex-shrink-0">
                            <i class="ph-fill ph-globe"></i>
                            <span class="truncate">{{ $audit->ip_address }}</span>
                        </span>
                        @endif
                    </div>

                    <!-- Additional Data (Optional - uncomment if needed) -->
                    {{-- @if($audit->data && !empty($audit->data))
                    <div class="mt-1">
                        <details class="group">
                            <summary class="cursor-pointer font-medium text-gray-700 text-sm hover:text-gray-900 flex items-center gap-1">
                                <i class="ph-fill ph-caret-right group-open:rotate-90 transition-transform"></i>
                                Additional Data
                            </summary>
                            <pre class="mt-2 p-2 bg-gray-100 rounded text-xs overflow-x-auto">{{ json_encode($audit->data, JSON_PRETTY_PRINT) }}</pre>
                        </details>
                    </div>
                    @endif --}}
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
      const startDateInput = document.querySelector('input[name="start_date"]');
      const endDateInput = document.querySelector('input[name="end_date"]');
      
      // Set end date min to start date when start date changes
      if (startDateInput) {
          startDateInput.addEventListener('change', function() {
              if (endDateInput && this.value) {
                  endDateInput.min = this.value;
              }
          });
      }
      
      // Set start date max to end date when end date changes
      if (endDateInput) {
          endDateInput.addEventListener('change', function() {
              if (startDateInput && this.value) {
                  startDateInput.max = this.value;
              }
          });
      }
  });
  </script>
</x-admin-layout>