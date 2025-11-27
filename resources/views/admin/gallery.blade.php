<x-admin-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900" id="mainContent">Manage Gallery</h1>
        <p class="text-sm text-gray-600 mt-1">Create and manage gallery posts with multiple images.</p>
      </div>
      
      <button onclick="openCreateModal()"
        class="bg-yellow-400 text-black hover:bg-orange-500 hover:text-white font-semibold py-2 px-4 md:px-4 flex items-center justify-center md:rounded-md rounded-full w-10 h-10 md:w-auto md:h-auto">
        <i class="ph-fill ph-plus-circle"></i>
        <span class="hidden md:inline-flex ml-2">Create New Post</span>
      </button>
    </div>

    <!-- Category Guidelines - Card Layout -->
    <div class="mb-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
        <!-- Adopted Pets -->
        <div class="bg-green-100 border border-green-300 rounded-lg p-3">
          <div class="flex items-center gap-2 mb-2">
            <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
              <i class="ph-fill ph-heart text-white text-sm"></i>
            </div>
            <h4 class="font-semibold text-green-800 text-xs">Adopted Pets</h4>
          </div>
          <p class="text-xs text-green-700 leading-tight">Photos of successfully adopted pets with their new families.</p>
        </div>

        <!-- Surrendered Animals -->
        <div class="bg-blue-100 border border-blue-300 rounded-lg p-3">
          <div class="flex items-center gap-2 mb-2">
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
              <i class="ph-fill ph-hand-heart text-white text-sm"></i>
            </div>
            <h4 class="font-semibold text-blue-800 text-xs">Surrendered Animals</h4>
          </div>
          <p class="text-xs text-blue-700 leading-tight">Animals being surrendered to our facility and intake process.</p>
        </div>

        <!-- Rescued Animals -->
        <div class="bg-orange-100 border border-orange-300 rounded-lg p-3">
          <div class="flex items-center gap-2 mb-2">
            <div class="w-8 h-8 bg-orange-600 rounded-full flex items-center justify-center flex-shrink-0">
              <i class="ph-fill ph-first-aid text-white text-sm"></i>
            </div>
            <h4 class="font-semibold text-orange-800 text-xs">Rescued Animals</h4>
          </div>
          <p class="text-xs text-orange-700 leading-tight">Rescue operations and recovery progress from abuse cases.</p>
        </div>

        <!-- Other Operations -->
        <div class="bg-purple-100 border border-purple-300 rounded-lg p-3">
          <div class="flex items-center gap-2 mb-2">
            <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
              <i class="ph-fill ph-camera text-white text-sm"></i>
            </div>
            <h4 class="font-semibold text-purple-800 text-xs">Other Operations</h4>
          </div>
          <p class="text-xs text-purple-700 leading-tight">Daily activities, veterinary procedures, and community events.</p>
        </div>
      </div>
    </div>

    <!-- Global Alerts -->
    @if(session('success'))
    <div id="alert-success" class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400" role="alert">
      <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
      </svg>
      <span class="sr-only">Info</span>
      <div class="ms-3 text-sm font-medium">{{ session('success') }}</div>
      <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
      </button>
    </div>
    @endif

    @if(session('error'))
    <div id="alert-error" class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border-l-4 border-red-400" role="alert">
      <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
      </svg>
      <span class="sr-only">Info</span>
      <div class="ms-3 text-sm font-medium">{{ session('error') }}</div>
      <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
      </button>
    </div>
    @endif

    <!-- Status Tabs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex overflow-x-auto" aria-label="Tabs">
                <a href="{{ request()->fullUrlWithQuery(['category' => 'all']) }}"
                    class="whitespace-nowrap py-3 px-4 border-b-2 font-medium text-sm transition-colors
                      {{ $category === 'all' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-images mr-1"></i>
                    All Posts
                    <span class="ml-1 px-1.5 py-0.5 text-xs rounded-full {{ $category === 'all' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\GalleryPost::count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['category' => 'adopted']) }}"
                    class="whitespace-nowrap py-3 px-4 border-b-2 font-medium text-sm transition-colors
                      {{ $category === 'adopted' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-heart mr-1"></i>
                    Adopted
                    <span class="ml-1 px-1.5 py-0.5 text-xs rounded-full {{ $category === 'adopted' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\GalleryPost::where('category', 'adopted')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['category' => 'surrendered']) }}"
                    class="whitespace-nowrap py-3 px-4 border-b-2 font-medium text-sm transition-colors
                      {{ $category === 'surrendered' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-hand-heart mr-1"></i>
                    Surrendered
                    <span class="ml-1 px-1.5 py-0.5 text-xs rounded-full {{ $category === 'surrendered' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\GalleryPost::where('category', 'surrendered')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['category' => 'rescued']) }}"
                    class="whitespace-nowrap py-3 px-4 border-b-2 font-medium text-sm transition-colors
                      {{ $category === 'rescued' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-first-aid mr-1"></i>
                    Rescued
                    <span class="ml-1 px-1.5 py-0.5 text-xs rounded-full {{ $category === 'rescued' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\GalleryPost::where('category', 'rescued')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['category' => 'other']) }}"
                    class="whitespace-nowrap py-3 px-4 border-b-2 font-medium text-sm transition-colors
                      {{ $category === 'other' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-camera mr-1"></i>
                    Other
                    <span class="ml-1 px-1.5 py-0.5 text-xs rounded-full {{ $category === 'other' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\GalleryPost::where('category', 'other')->count() }}
                    </span>
                </a>
            </nav>
        </div>

        <!-- Filter, Sort and Bulk Actions -->
        <div class="p-4 bg-gray-50 border-b border-gray-200">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <!-- Filter and Sort -->
                <form method="GET" action="{{ request()->url() }}" class="flex flex-wrap gap-4 items-center">
                    <select name="direction"
                        class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[150px]"
                        onchange="this.form.submit()">
                        <option value="desc" {{ request('direction', 'desc')==='desc' ? 'selected' : '' }}>Newest First</option>
                        <option value="asc" {{ request('direction')==='asc' ? 'selected' : '' }}>Oldest First</option>
                    </select>

                    <input type="hidden" name="category" value="{{ request('category', 'all') }}" />
                </form>

                <!-- Bulk Actions -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                    <label for="selectAll" class="text-sm text-gray-700">Select All</label>
                    
                    <div id="bulkActions" class="hidden flex items-center gap-2">
                        <button id="selectedCount" onclick="openBulkDeleteModal()" 
                                class="px-3 py-1.5 text-xs bg-red-600 text-white rounded-lg hover:bg-red-700 flex items-center gap-1">
                            <i class="ph-fill ph-trash"></i>
                            Delete <span id="selectedCount">0 post</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        </div>

          <div>
          <!-- Gallery Posts Grid -->
          @if($galleryPosts->isEmpty())
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
            <i class="ph-fill ph-image text-6xl text-gray-300 mb-4"></i>
            <p class="text-lg text-gray-500">No gallery posts found.</p>
            <p class="text-sm text-gray-400 mt-1">Create your first gallery post to get started.</p>
          </div>
          @else
          @foreach($galleryPosts as $month => $posts)

          <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <!-- Month Header -->
            <div class="p-3 bg-gray-50 border-b border-gray-200">
              <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                <i class="ph-fill ph-calendar-blank"></i>
                {{ $month }}
                <span class="text-xs font-normal text-gray-500">({{ $posts->count() }} post{{ $posts->count() !== 1 ? 's' : '' }})</span>
              </h3>
            </div>

            
            <!-- Posts Grid -->
            <div class="p-3 space-y-6">
            @foreach($posts as $post)
              <div class="gallery-post bg-gray-50 rounded-lg border border-gray-200 overflow-hidden" data-category="{{ $post->category }}">
                <!-- Post Header -->
                <div class="p-4 border-b border-gray-200 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="post_ids[]" value="{{ $post->id }}" 
                                  class="post-checkbox rounded bg-gray-200 border-gray-300 text-orange-500 focus:ring-orange-500">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ 
                                $post->category === 'adopted' ? 'green' : 
                                ($post->category === 'surrendered' ? 'blue' : 
                                ($post->category === 'rescued' ? 'orange' : 'purple')) 
                            }}-100 text-{{ 
                                $post->category === 'adopted' ? 'green' : 
                                ($post->category === 'surrendered' ? 'blue' : 
                                ($post->category === 'rescued' ? 'orange' : 'purple')) 
                            }}-800 capitalize">
                                {{ str_replace('_', ' ', $post->category) }}
                            </span>
                            <span class="text-xs text-gray-500">{{ $post->created_at->format('M d, Y \a\t h:i A') }}</span>
                        </div>
                        
                        <div class="flex items-center gap-1">
                            <button onclick="openEditModal({{ $post->id }})" 
                                    class="p-1.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded transition"
                                    title="Edit Post">
                                <i class="ph-fill ph-pencil-simple text-sm"></i>
                            </button>
                            <button onclick="openDeleteModal({{ $post->id }})"
                                    class="p-1.5 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded transition"
                                    title="Delete Post">
                                <i class="ph-fill ph-trash text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Post Content -->
                <div class="p-4">
                  <!-- Images Grid -->
                  @php
                    $images = json_decode($post->images, true);
                  @endphp
                  
                  @if(count($images) > 0)
                  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2">
                      @foreach($images as $index => $image)
                      <div class="relative group">
                          <div class="aspect-square overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                              <img src="{{ asset('storage/' . $image) }}" 
                                  alt="Gallery image {{ $index + 1 }}" 
                                  class="w-full h-full object-cover cursor-zoom-in"
                                  onclick="openFullSize('{{ asset('storage/' . $image) }}', {{ $post->id }})">
                              
                              <!-- Remove Image Button -->
                              <button onclick="openRemoveImageModal({{ $post->id }}, '{{ $image }}', this.previousElementSibling)"
                                      class="absolute top-1 right-1 h-5 w-5 flex justify-center items-center bg-red-500 text-white rounded-full hover:bg-red-600 transition opacity-0 group-hover:opacity-100"
                                      title="Remove Image">
                                  <i class="ph ph-x text-xs"></i>
                              </button>
                          </div>
                      </div>
                      @endforeach
                  </div>
                  @endif
                </div>
              </div>
              @endforeach
            </div>
          </div>
          @endforeach
          @endif
          </div>

          <!-- Create Post Modal -->
          <div id="createModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black/50 z-50 hidden overflow-y-auto">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full my-8 max-h-[70vh] overflow-y-auto">
              <div class="flex items-center justify-between p-4 border-b sticky top-0 bg-white z-10">
                <h3 class="text-lg font-semibold flex items-center gap-2">
                  <i class="ph-fill ph-plus-circle"></i>
                  Create New Gallery Post
                </h3>
                <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                  <i class="ph ph-x text-xl"></i>
                </button>
              </div>

              <div class="p-4">
                <form id="uploadForm" action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                  @csrf
                  
                  <!-- Category Selection -->
                  <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                      Category <span class="text-red-600">*</span>
                    </label>
                    <select name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm">
                      @foreach($categories as $value => $label)
                      <option value="{{ $value }}">{{ $label }}</option>
                      @endforeach
                    </select>
                    <x-form-error name="category" />
                  </div>

                  <!-- Image Upload -->
                  <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                      Select Images <span class="text-red-600">*</span>
                    </label>
                    <input type="file" id="images_input" name="images[]" multiple accept="image/*" class="hidden">
                    
                    <!-- Preview Container -->
                    <div id="imagesPreviews" class="mb-2 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2"></div>
                    
                    <!-- Add Images Button -->
                    <button type="button" id="addImagesBtn" class="px-3 py-2 bg-orange-100 text-orange-700 text-xs font-medium rounded border border-orange-300 hover:bg-orange-200 transition w-50 flex items-center justify-center gap-1">
                      <i class="ph-fill ph-plus-circle"></i> Add Images
                    </button>
                    
                    <p class="text-xs text-gray-500 mt-1">Max 5 images per post. Max 15MB each.</p>
                    <x-form-error name="images" />
                    <div id="images-error" class="text-red-600 text-xs mt-1 hidden">Please select at least one image.</div>
                  </div>

                  <div class="flex justify-end gap-2 pt-3 border-t border-gray-200">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 text-xs font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                      Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-orange-500 rounded-lg hover:bg-orange-600 flex items-center gap-1">
                        <i class="ph-fill ph-plus-circle"></i>
                        Create Post
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <!-- Edit Modal -->
          <div id="editModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black/50 z-50 hidden">
              <div class="bg-white rounded-lg shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
                  <div class="flex items-center justify-between p-4 border-b">
                      <h3 class="text-lg font-semibold flex items-center gap-2">
                          <i class="ph-fill ph-pencil-simple"></i>
                          Edit Gallery Post
                      </h3>
                      <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-gray-600">
                          <i class="ph ph-x text-xl"></i>
                      </button>
                  </div>
                  
                  <form id="editForm" method="POST" class="p-4 space-y-4">
                      @csrf
                      @method('PUT')
                      
                      <div>
                          <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                          <select name="category" id="edit_category" required 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm">
                              @foreach($categories as $value => $label)
                              <option value="{{ $value }}">{{ $label }}</option>
                              @endforeach
                          </select>
                      </div>
                      
                      <div class="flex justify-end gap-2 pt-3">
                          <button type="button" onclick="closeModal('editModal')" 
                                  class="px-3 py-2 text-xs font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                              Cancel
                          </button>
                          <button type="submit" 
                                  class="px-3 py-2 text-xs font-medium text-white bg-orange-500 rounded-lg hover:bg-orange-600 transition">
                              Save Changes
                          </button>
                      </div>
                  </form>
              </div>
          </div>

          <!-- Delete Modal -->
          <div id="deleteModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black/50 z-50 hidden">
            <div class="bg-white p-4 rounded-lg shadow-lg w-full max-w-md relative">
              <button onclick="closeModal('deleteModal')" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">
                <i class="ph-fill ph-x text-lg"></i>
              </button>
              <h2 class="text-base font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="ph-fill ph-trash"></i>
                Delete Gallery Post
              </h2>
              <p class="text-sm text-gray-700 mb-3">Are you sure you want to permanently delete this gallery post?</p>
              <div class="bg-red-50 border border-red-200 rounded-lg p-2 mb-3">
                <p class="text-xs text-red-800">
                  <i class="ph-fill ph-warning mr-1"></i>
                  This action cannot be undone. All images will be permanently deleted.
                </p>
              </div>
              <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-2">
                  <button type="button" onclick="closeModal('deleteModal')" class="px-3 py-1.5 text-xs border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                  <button type="submit" class="px-3 py-1.5 text-xs bg-red-600 text-white rounded-lg hover:bg-red-700 flex items-center gap-1">
                    <i class="ph-fill ph-trash"></i>
                    Delete Post
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Bulk Delete Modal -->
        <div id="bulkDeleteModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black/50 z-50 hidden">
            <div class="bg-white p-4 rounded-lg shadow-lg w-full max-w-md relative">
                <button onclick="closeModal('bulkDeleteModal')" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">
                    <i class="ph-fill ph-x text-lg"></i>
                </button>
                <h2 class="text-base font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="ph-fill ph-trash"></i>
                    Delete Selected Posts
                </h2>
                <p class="text-sm text-gray-700 mb-3">Are you sure you want to permanently delete <span id="bulkDeleteCount">0</span> selected gallery posts?</p>
                <div class="bg-red-50 border border-red-200 rounded-lg p-2 mb-3">
                    <p class="text-xs text-red-800">
                        <i class="ph-fill ph-warning mr-1"></i>
                        This action cannot be undone. All images will be permanently deleted.
                    </p>
                </div>
                <form id="bulkDeleteForm" method="POST" action="{{ route('gallery.bulk-destroy') }}">
                    @csrf
                    @method('DELETE')
                    <div id="bulkDeleteIds"></div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeModal('bulkDeleteModal')" class="px-3 py-1.5 text-xs border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-3 py-1.5 text-xs bg-red-600 text-white rounded-lg hover:bg-red-700 flex items-center gap-1">
                            <i class="ph-fill ph-trash"></i>
                            Delete Posts
                        </button>
                    </div>
                </form>
            </div>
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
          class="absolute left-2 top-1/2 -translate-y-1/2 z-10 text-white hover:text-orange-400 transition-all bg-black/50 hover:bg-black/70 rounded-full p-3 opacity-0 group-hover:opacity-100">
          <i class="ph ph-caret-left text-2xl"></i>
        </button>
        
        <!-- Next Button -->
        <button onclick="navigateFullSize(1)"
          class="absolute right-2 top-1/2 -translate-y-1/2 z-10 text-white hover:text-orange-400 transition-all bg-black/50 hover:bg-black/70 rounded-full p-3 opacity-0 group-hover:opacity-100">
          <i class="ph ph-caret-right text-2xl"></i>
        </button>
        
        <!-- Close Button - Top Right of Image -->
        <button onclick="closeFullSize()"
          class="absolute top-2 right-2 w-8 h-8 flex items-center justify-center text-white hover:text-orange-400 transition-colors bg-black/80 hover:bg-black rounded-full shadow-lg border border-white/20">
          <i class="ph ph-x text-base"></i>
        </button>
      </div>
    </div>
    
    <!-- Image Counter - Centered at Bottom -->
    <div class="flex justify-center items-center py-6 w-full">
      <div class="bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur-sm">
        <span id="imageCounter">1 / 1</span>
      </div>
    </div>
  </div>

  <!-- Remove Image Modal -->
  <div id="removeImageModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black/50 z-50 hidden">
      <div class="bg-white p-4 rounded-lg shadow-lg w-full max-w-md relative">
          <button onclick="closeRemoveImageModal()" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">
              <i class="ph-fill ph-x text-lg"></i>
          </button>
          <h2 class="text-base font-semibold text-gray-800 mb-3 flex items-center gap-2">
              <i class="ph-fill ph-trash"></i>
              Remove Image
          </h2>
          <p class="text-sm text-gray-700 mb-3">Are you sure you want to remove this image from the post?</p>
          
          <!-- Image Preview -->
          <div class="mb-4 p-2 border border-gray-200 rounded-lg">
              <img id="removeImagePreview" src="" alt="Image to remove" class="w-full h-32 object-cover rounded">
          </div>
          
          <div class="bg-red-50 border border-red-200 rounded-lg p-2 mb-3">
              <p class="text-xs text-red-800">
                  <i class="ph-fill ph-warning mr-1"></i>
                  This image will be permanently deleted from the post.
              </p>
          </div>
          
          <form id="removeImageForm" method="POST" action="">
              @csrf
              <input type="hidden" name="image_path" id="removeImagePath">
              <div class="flex justify-end gap-2">
                  <button type="button" onclick="closeRemoveImageModal()" 
                          class="px-3 py-1.5 text-xs border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                      Cancel
                  </button>
                  <button type="submit" 
                          class="px-3 py-1.5 text-xs bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-1">
                      <i class="ph-fill ph-trash"></i>
                      Remove Image
                  </button>
              </div>
          </form>
      </div>
  </div>

  <script>
    // ====================================================================
    // GLOBAL VARIABLES
    // ====================================================================
    const imagesInput = document.getElementById('images_input');
    const imagesPreviews = document.getElementById('imagesPreviews');
    const addImagesBtn = document.getElementById('addImagesBtn');
    const uploadForm = document.getElementById('uploadForm');
    const imagesError = document.getElementById('images-error');
    
    let selectedFiles = [];
    let currentFullSizeIndex = 0;
    let fullSizeImages = [];
    let currentPostId = null;
    let selectedPosts = new Set();

    // ====================================================================
    // IMAGE COMPRESSOR CLASS
    // ====================================================================
    class ImageCompressor {
        constructor(options = {}) {
            this.maxFileSize = options.maxFileSize || 15 * 1024 * 1024; // 15MB
            this.targetSize = options.targetSize || 200 * 1024; // 200KB
            this.maxWidth = options.maxWidth || 1200;
            this.maxHeight = options.maxHeight || 1200;
            this.initialQuality = options.initialQuality || 0.85;
            this.minQuality = options.minQuality || 0.1;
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

                if (file.type === 'image/svg+xml') {
                    return file;
                }

                const img = await this.loadImage(file);
                const dimensions = this.calculateDimensions(img.width, img.height);
                const compressedBlob = await this.compressToTarget(img, dimensions, file.type);
                
                const compressedFile = new File(
                    [compressedBlob],
                    file.name.replace(/\.[^/.]+$/, '.webp'),
                    { type: 'image/webp' }
                );

                return compressedFile;
            } catch (error) {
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

            return { width: Math.round(newWidth), height: Math.round(newHeight) };
        }

        async compressToTarget(img, dimensions, originalType) {
            const canvas = document.createElement('canvas');
            canvas.width = dimensions.width;
            canvas.height = dimensions.height;
            
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, dimensions.width, dimensions.height);

            let quality = this.initialQuality;
            let blob = await this.canvasToBlob(canvas, quality);

            if (blob.size <= this.targetSize) {
                return blob;
            }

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

        canvasToBlob(canvas, quality) {
            return new Promise((resolve) => {
                canvas.toBlob(
                    (blob) => resolve(blob),
                    'image/webp',
                    quality
                );
            });
        }

        formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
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

    // ====================================================================
    // GALLERY IMAGE COMPRESSION INITIALIZATION
    // ====================================================================
    function initGalleryImageCompression() {
        const compressor = new ImageCompressor({
            maxFileSize: 15 * 1024 * 1024,
            targetSize: 200 * 1024,
            maxWidth: 1200,
            maxHeight: 1200
        });

        const imagesInputOriginal = document.getElementById('images_input');
        const imagesPreviews = document.getElementById('imagesPreviews');
        const imagesError = document.getElementById('images-error');
        const addImagesBtn = document.getElementById('addImagesBtn');
        
        if (!imagesInputOriginal || !imagesPreviews || !addImagesBtn) return;

        // Clone input to remove old event listeners
        const newImagesInput = imagesInputOriginal.cloneNode(true);
        imagesInputOriginal.parentNode.replaceChild(newImagesInput, imagesInputOriginal);

        // Update button to use new input
        addImagesBtn.onclick = () => {
            newImagesInput.click();
        };

        // Add compression-enabled handler
        newImagesInput.addEventListener('change', async function(e) {
            const files = Array.from(e.target.files);
            
            if (files.length === 0) return;
            
            if (selectedFiles.length + files.length > 5) {
                alert('You can only upload up to 5 images at a time.');
                e.target.value = '';
                return;
            }

            // Remove existing status
            const existingStatus = document.getElementById('compression-status');
            if (existingStatus) existingStatus.remove();

            // Show compression status
            const statusDiv = document.createElement('div');
            statusDiv.id = 'compression-status';
            statusDiv.className = 'text-sm text-blue-600 mb-2 flex items-center gap-2';
            statusDiv.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin"></i>Compressing images...';
            
            addImagesBtn.parentElement.insertBefore(statusDiv, addImagesBtn);

            try {
                const { results, errors } = await compressor.compressFiles(files);

                if (errors.length > 0) {
                    statusDiv.className = 'text-sm text-red-600 mb-2 flex items-start gap-2';
                    statusDiv.innerHTML = '<i class="ph-fill ph-warning flex-shrink-0 mt-0.5"></i><span>' + errors.map(e => e.error).join('<br>') + '</span>';
                    e.target.value = '';
                    setTimeout(() => statusDiv.remove(), 5000);
                    return;
                }

                results.forEach(result => {
                    if (selectedFiles.length >= 5) return;
                    selectedFiles.push(result.compressed);

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'relative group';
                        previewDiv.innerHTML = `
                            <div class="relative aspect-square overflow-hidden rounded border border-gray-300 bg-gray-100">
                                <img src="${e.target.result}" class="w-full h-full object-cover cursor-zoom-in" onclick="openFullSizeFromPreview(this)">
                                <button type="button" class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition opacity-0 group-hover:opacity-100" onclick="removeImagePreview(this)">
                                    <i class="ph-fill ph-x text-xs"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-600 mt-1 truncate">${result.compressed.name}</p>
                        `;
                        imagesPreviews.appendChild(previewDiv);
                    };
                    reader.readAsDataURL(result.compressed);
                });

                statusDiv.className = 'text-sm text-green-600 mb-2 flex items-center gap-2';
                statusDiv.innerHTML = `<i class="ph-fill ph-check-circle"></i>✓ ${results.length} image(s) compressed successfully`;
                setTimeout(() => statusDiv.remove(), 3000);

                e.target.value = '';
                if (imagesError) {
                    imagesError.classList.add('hidden');
                }

            } catch (error) {
                statusDiv.className = 'text-sm text-red-600 mb-2 flex items-center gap-2';
                statusDiv.innerHTML = `<i class="ph-fill ph-warning"></i>❌ ${error.message}`;
                e.target.value = '';
                setTimeout(() => statusDiv.remove(), 5000);
            }
        });
    }

    // ====================================================================
    // DOM READY EVENT LISTENERS
    // ====================================================================
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize compression
        initGalleryImageCompression();

        // Select All checkbox
        const selectAllCheckbox = document.getElementById('selectAll');
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function(e) {
                const checkboxes = document.querySelectorAll('.post-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = e.target.checked;
                    if (e.target.checked) {
                        selectedPosts.add(checkbox.value);
                    } else {
                        selectedPosts.delete(checkbox.value);
                    }
                });
                updateBulkActions();
            });
        }

        // Individual post checkboxes
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('post-checkbox')) {
                if (e.target.checked) {
                    selectedPosts.add(e.target.value);
                } else {
                    selectedPosts.delete(e.target.value);
                    const selectAll = document.getElementById('selectAll');
                    if (selectAll) {
                        selectAll.checked = false;
                    }
                }
                updateBulkActions();
            }
        });

        // Form submission handlers
        const editForm = document.getElementById('editForm');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton && !submitButton.disabled) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-1"></i>Saving...';
                    submitButton.classList.remove('hover:bg-orange-600');
                    submitButton.classList.add('bg-orange-400', 'cursor-not-allowed');
                }
            });
        }

        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton && !submitButton.disabled) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-1"></i>Deleting...';
                    submitButton.classList.remove('hover:bg-red-700');
                    submitButton.classList.add('bg-red-500', 'cursor-not-allowed');
                }
            });
        }

        const bulkDeleteForm = document.getElementById('bulkDeleteForm');
        if (bulkDeleteForm) {
            bulkDeleteForm.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton && !submitButton.disabled) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-1"></i>Deleting...';
                    submitButton.classList.remove('hover:bg-red-700');
                    submitButton.classList.add('bg-red-500', 'cursor-not-allowed');
                }
            });
        }

        const removeImageForm = document.getElementById('removeImageForm');
        if (removeImageForm) {
            removeImageForm.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton && !submitButton.disabled) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-1"></i>Removing...';
                    submitButton.classList.remove('hover:bg-red-700');
                    submitButton.classList.add('bg-red-500', 'cursor-not-allowed');
                }
            });
        }

        const galleryItems = document.querySelectorAll('.gallery-post img');
        galleryItems.forEach((img) => {
            img.style.cursor = 'zoom-in';
        });
    });

    // ====================================================================
    // BULK ACTIONS
    // ====================================================================
    function updateBulkActions() {
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');
        const selectAllCheckbox = document.getElementById('selectAll');
        
        if (selectedPosts.size > 0) {
            bulkActions.classList.remove('hidden');
            selectedCount.textContent = `Delete ${selectedPosts.size} post${selectedPosts.size !== 1 ? 's' : ''}`;
        } else {
            bulkActions.classList.add('hidden');
        }

        if (selectAllCheckbox) {
            const totalCheckboxes = document.querySelectorAll('.post-checkbox').length;
            selectAllCheckbox.checked = selectedPosts.size === totalCheckboxes && totalCheckboxes > 0;
            selectAllCheckbox.indeterminate = selectedPosts.size > 0 && selectedPosts.size < totalCheckboxes;
        }
    }

    function openBulkDeleteModal() {
        const bulkDeleteCount = document.getElementById('bulkDeleteCount');
        const bulkDeleteIds = document.getElementById('bulkDeleteIds');
        
        bulkDeleteCount.textContent = selectedPosts.size;
        bulkDeleteIds.innerHTML = '';
        
        selectedPosts.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = id;
            bulkDeleteIds.appendChild(input);
        });
        
        document.getElementById('bulkDeleteModal').classList.remove('hidden');
        document.getElementById('bulkDeleteModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    // ====================================================================
    // MODAL FUNCTIONS
    // ====================================================================
    window.openCreateModal = function() {
        document.getElementById('createModal').classList.remove('hidden');
        document.getElementById('createModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    window.closeCreateModal = function() {
        document.getElementById('createModal').classList.add('hidden');
        document.getElementById('createModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
        
        uploadForm.reset();
        selectedFiles = [];
        imagesPreviews.innerHTML = '';
        imagesError.classList.add('hidden');
        
        // Remove compression status
        const statusDiv = document.getElementById('compression-status');
        if (statusDiv) statusDiv.remove();
    };

    window.removeImagePreview = function(button) {
        const previewDiv = button.closest('.relative.group');
        const index = Array.from(imagesPreviews.children).indexOf(previewDiv);
        selectedFiles.splice(index, 1);
        previewDiv.remove();
    };

    // ====================================================================
    // FORM SUBMISSION
    // ====================================================================
    uploadForm.addEventListener('submit', function(e) {
        if (selectedFiles.length === 0) {
            e.preventDefault();
            imagesError.classList.remove('hidden');
            addImagesBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return false;
        }

        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });
        
        // Update the file input with compressed files
        const actualInput = document.getElementById('images_input');
        actualInput.files = dataTransfer.files;

        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-1"></i>Creating...';
        submitButton.classList.remove('hover:bg-orange-600');
        submitButton.classList.add('bg-orange-400', 'cursor-not-allowed');

        return true;
    });

    // ====================================================================
    // FULL SIZE IMAGE MODAL
    // ====================================================================
    function openFullSizeFromPreview(imageElement) {
        const previews = Array.from(imagesPreviews.querySelectorAll('img'));
        currentFullSizeIndex = previews.indexOf(imageElement);
        fullSizeImages = previews.map(img => img.src);
        
        const fullSizeImage = document.getElementById('fullSizeImage');
        fullSizeImage.src = fullSizeImages[currentFullSizeIndex];
        updateImageCounter();
        
        const modal = document.getElementById('fullSizeModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function openFullSize(imageSrc, postId) {
        const modal = document.getElementById('fullSizeModal');
        const fullSizeImage = document.getElementById('fullSizeImage');
        
        const allPosts = document.querySelectorAll('.gallery-post');
        let targetPost = null;
        
        allPosts.forEach(post => {
            const images = Array.from(post.querySelectorAll('img[src*="storage"]'));
            if (images.some(img => img.src === imageSrc)) {
                targetPost = post;
            }
        });
        
        if (!targetPost) return;
        
        const postImages = targetPost.querySelectorAll('img[src*="storage"]');
        fullSizeImages = Array.from(postImages).map(img => img.src);
        
        currentFullSizeIndex = fullSizeImages.findIndex(src => src === imageSrc);
        currentPostId = postId;
        
        fullSizeImage.src = imageSrc;
        updateImageCounter();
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
        
        if (currentFullSizeIndex < 0) {
            currentFullSizeIndex = fullSizeImages.length - 1;
        } else if (currentFullSizeIndex >= fullSizeImages.length) {
            currentFullSizeIndex = 0;
        }
        
        const fullSizeImage = document.getElementById('fullSizeImage');
        fullSizeImage.src = fullSizeImages[currentFullSizeIndex];
        updateImageCounter();
    }

    function updateImageCounter() {
        const counter = document.getElementById('imageCounter');
        counter.textContent = `${currentFullSizeIndex + 1} / ${fullSizeImages.length}`;
    }

    // ====================================================================
    // REMOVE IMAGE MODAL
    // ====================================================================
    function openRemoveImageModal(postId, imagePath, imageElement) {
        document.getElementById('removeImageForm').action = `/admin/gallery/${postId}/remove-image`;
        document.getElementById('removeImagePath').value = imagePath;
        document.getElementById('removeImagePreview').src = imageElement.src;
        
        document.getElementById('removeImageModal').classList.remove('hidden');
        document.getElementById('removeImageModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeRemoveImageModal() {
        document.getElementById('removeImageModal').classList.add('hidden');
        document.getElementById('removeImageModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    // ====================================================================
    // OTHER MODALS
    // ====================================================================
    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
        
        if (modalId === 'bulkDeleteModal') {
            selectedPosts.clear();
            updateBulkActions();
            document.querySelectorAll('.post-checkbox').forEach(checkbox => {
                checkbox.checked = false;
            });
            document.getElementById('selectAll').checked = false;
        }
    };

    window.openEditModal = function(postId) {
        fetch(`/admin/gallery/${postId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editForm').action = `/admin/gallery/${postId}`;
                document.getElementById('edit_category').value = data.category;
                
                document.getElementById('editModal').classList.remove('hidden');
                document.getElementById('editModal').classList.add('flex');
                document.body.style.overflow = 'hidden';
            })
            .catch(error => {
                console.error('Error:', error);
            });
    };

    window.openDeleteModal = function(postId) {
        document.getElementById('deleteForm').action = `/admin/gallery/${postId}`;
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    // ====================================================================
    // KEYBOARD SHORTCUTS
    // ====================================================================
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

        if (event.key === 'Escape') {
            const openModals = ['createModal', 'editModal', 'deleteModal', 'removeImageModal', 'bulkDeleteModal'];
            openModals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (modal && !modal.classList.contains('hidden')) {
                    if (modalId === 'createModal') {
                        closeCreateModal();
                    } else if (modalId === 'fullSizeModal') {
                        closeFullSize();
                    } else {
                        closeModal(modalId);
                    }
                }
            });
        }
    });

    // ====================================================================
    // CLICK OUTSIDE TO CLOSE
    // ====================================================================
    const modals = ['fullSizeModal', 'createModal', 'editModal', 'deleteModal', 'removeImageModal', 'bulkDeleteModal'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.addEventListener('click', function(event) {
                if (event.target === this) {
                    if (modalId === 'fullSizeModal') {
                        closeFullSize();
                    } else if (modalId === 'createModal') {
                        closeCreateModal();
                    } else {
                        closeModal(modalId);
                    }
                }
            });
        }
    });

    document.getElementById('fullSizeModal')?.addEventListener('click', function(event) {
        const fullSizeImage = document.getElementById('fullSizeImage');
        const imageContainer = fullSizeImage?.parentElement;
        
        if (fullSizeImage && imageContainer && !imageContainer.contains(event.target)) {
            closeFullSize();
        }
    });

    // ====================================================================
    // CLEANUP
    // ====================================================================
    window.addEventListener('beforeunload', function() {
        selectedPosts.clear();
    });

    const categoryLinks = document.querySelectorAll('a[href*="category="]');
    categoryLinks.forEach(link => {
        link.addEventListener('click', function() {
            selectedPosts.clear();
            updateBulkActions();
        });
    });
</script>
</x-admin-layout>