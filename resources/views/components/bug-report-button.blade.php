<!-- Bug Report Floating Button -->
<div id="bug-report-container" class="fixed bottom-8 right-4 sm:right-8 z-40">
    <!-- Floating Button -->
    <button id="bug-report-btn"
        class="bg-red-500 hover:bg-red-600 text-white rounded-full w-12 h-12 flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 relative"
        title="Report a Bug">
        <i class="ph-fill ph-bug text-lg"></i>
        <div
            class="absolute p-1 overflow-hidden bg-white text-red-500 right-14 w-28 h-auto text-sm rounded-md shadow-md">
            Report a Bug?</div>
    </button>

    <!-- Bug Report Chatbox -->
    <div id="bug-report-chatbox"
        class="hidden fixed bottom-24 right-8 w-80 bg-white rounded-lg shadow-2xl border border-gray-200 z-40 max-h-96 flex flex-col">
        <div class="bg-orange-500 text-white p-4 rounded-t-lg shrink-0">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold">Report a Bug</h3>
                <button id="close-bug-chatbox" class="text-white hover:text-gray-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Login Required Notice (shown when user is not authenticated) -->
        @guest
        <div class="p-6 text-center">
            <div class="mb-4">
                <i class="ph-fill ph-lock text-4xl text-gray-400"></i>
            </div>
            <h4 class="text-lg font-semibold text-gray-800 mb-2">Login Required</h4>
            <p class="text-sm text-gray-600 mb-4">
                You need to be logged in to submit a bug report. This helps us follow up with you about the issue.
            </p>
            <div class="flex flex-col space-y-2">
                <a href="/login" 
                   class="bg-orange-500 text-white py-2 px-4 rounded-md hover:bg-orange-600 transition-colors text-center">
                    Login
                </a>
                <a href="/register" 
                   class="text-orange-500 hover:text-orange-600 text-sm underline">
                    Don't have an account? Sign up
                </a>
            </div>
        </div>
        @endguest

        <!-- Bug Report Form (shown when user is authenticated) -->
        @auth
        <form id="bug-report-form" class="flex-1 flex flex-col overflow-hidden" enctype="multipart/form-data">
            @csrf
            <div class="flex-1 overflow-y-auto p-4">
                <div class="mb-4">
                    <label for="bug-description" class="block text-sm font-medium text-gray-700 mb-2">
                        Describe the bug you encountered:
                    </label>
                    <textarea id="bug-description" name="description" rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                        placeholder="Please describe what happened while you were on the page, what you expected to happen, and any error messages you saw..."
                        required></textarea>
                </div>

                <div class="mb-4">
                    <label for="bug-screenshot" class="block text-sm font-medium text-gray-700 mb-2">
                        Screenshot (optional, will only be used for investigation purpose):
                    </label>
                    <div class="flex items-center space-x-2">
                        <button type="button" id="capture-screenshot"
                            class="flex items-center px-3 py-2 bg-blue-500 text-white text-sm rounded-md hover:bg-blue-600 transition-colors"
                            title="Captures only what you can currently see on screen">
                            <i class="ph-fill ph-camera mr-1"></i> Capture Current View
                        </button>
                        <input type="file" id="bug-screenshot" name="screenshot" accept="image/*" class="hidden">
                        <span id="screenshot-status" class="text-sm text-gray-500"></span>
                    </div>
                    <div id="screenshot-preview" class="mt-2 hidden">
                        <img id="preview-image" class="max-w-full h-32 object-cover rounded border"
                            alt="Screenshot preview">
                        <button type="button" id="remove-screenshot"
                            class="mt-2 text-red-600 hover:text-red-800 text-sm underline cursor-pointer"
                            title="Remove screenshot">
                            Remove screenshot
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-4 border-t flex space-x-2 bg-gray-50">
                <button type="submit"
                    class="flex-1 bg-orange-500 text-white py-2 px-4 rounded-md hover:bg-orange-600 transition-colors">
                    Submit Report
                </button>
                <button type="button" id="cancel-bug-report"
                    class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
            </div>
        </form>
        @endauth
    </div>
</div>

<!-- Success Modal -->
<div id="bugReportSuccessModal"
    class="fixed px-1 inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center">
    <div class="relative mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-green-100 rounded-full mb-4">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 text-center mb-2">Bug Report Submitted!</h3>
            <p class="text-sm text-gray-500 text-center mb-6">Thank you for helping us improve. Your bug report has been
                successfully submitted and our team will review it shortly.</p>

            <div class="flex justify-center">
                <button onclick="closeBugReportSuccessModal()"
                    class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition-colors">
                    Got it!
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bug Report JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const bugReportBtn = document.getElementById('bug-report-btn');
    const bugReportChatbox = document.getElementById('bug-report-chatbox');
    const closeBugChatbox = document.getElementById('close-bug-chatbox');
    const cancelBugReport = document.getElementById('cancel-bug-report');
    const bugReportForm = document.getElementById('bug-report-form');
    const captureScreenshot = document.getElementById('capture-screenshot');
    const screenshotPreview = document.getElementById('screenshot-preview');
    const previewImage = document.getElementById('preview-image');
    const screenshotStatus = document.getElementById('screenshot-status');
    const removeScreenshot = document.getElementById('remove-screenshot');

    // Toggle chatbox
    bugReportBtn.addEventListener('click', function() {
        bugReportChatbox.classList.toggle('hidden');
    });

    // Close chatbox
    closeBugChatbox.addEventListener('click', function() {
        bugReportChatbox.classList.add('hidden');
    });

    if (cancelBugReport) {
        cancelBugReport.addEventListener('click', function() {
            bugReportChatbox.classList.add('hidden');
        });
    }

    // Only initialize form-related functionality if user is authenticated
    if (bugReportForm) {
        // Remove screenshot
        removeScreenshot.addEventListener('click', function() {
            const fileInput = document.getElementById('bug-screenshot');
            fileInput.value = '';
            screenshotPreview.classList.add('hidden');
            screenshotStatus.textContent = '';
            if (previewImage.src && previewImage.src.startsWith('blob:')) {
                URL.revokeObjectURL(previewImage.src);
            }
        });

        // Function to replace oklch colors with safe fallbacks
        function replaceOklchColors(element) {
            if (element.hasAttribute('style')) {
                let style = element.getAttribute('style');
                if (style.includes('oklch')) {
                    style = style.replace(/oklch\([^)]+\)/g, function(match) {
                        const values = match.replace('oklch(', '').replace(')', '').split('/')[0].split(' ');
                        if (values.length >= 3) {
                            const l = parseFloat(values[0]);
                            if (l > 0.6) return '#f3f4f6';
                            if (l > 0.4) return '#9ca3af';
                            return '#4b5563';
                        }
                        return '#3b82f6';
                    });
                    element.setAttribute('style', style);
                }
            }
            
            const computedStyle = window.getComputedStyle(element);
            if (computedStyle.color.includes('oklch')) {
                element.style.color = '#3b82f6';
            }
            if (computedStyle.backgroundColor.includes('oklch')) {
                element.style.backgroundColor = '#f3f4f6';
            }
            if (computedStyle.borderColor.includes('oklch')) {
                element.style.borderColor = '#d1d5db';
            }
        }

        // Capture screenshot
        captureScreenshot.addEventListener('click', function() {
            bugReportChatbox.classList.add('hidden');
            
            setTimeout(() => {
                const viewportContainer = document.createElement('div');
                viewportContainer.style.position = 'fixed';
                viewportContainer.style.top = '0';
                viewportContainer.style.left = '0';
                viewportContainer.style.width = window.innerWidth + 'px';
                viewportContainer.style.height = window.innerHeight + 'px';
                viewportContainer.style.overflow = 'hidden';
                viewportContainer.style.zIndex = '-1';
                
                const bodyClone = document.body.cloneNode(true);
                const fixedElements = bodyClone.querySelectorAll('[style*="position: fixed"], [style*="position:fixed"]');
                fixedElements.forEach(el => el.remove());
                
                const allElements = bodyClone.querySelectorAll('*');
                allElements.forEach(element => {
                    replaceOklchColors(element);
                });
                
                bodyClone.style.position = 'absolute';
                bodyClone.style.top = (-window.scrollY) + 'px';
                bodyClone.style.left = (-window.scrollX) + 'px';
                bodyClone.style.width = document.body.scrollWidth + 'px';
                bodyClone.style.height = document.body.scrollHeight + 'px';
                
                viewportContainer.appendChild(bodyClone);
                document.body.appendChild(viewportContainer);
                
                html2canvas(viewportContainer, {
                    useCORS: true,
                    scale: 1,
                    backgroundColor: '#ffffff',
                    width: window.innerWidth,
                    height: window.innerHeight,
                    scrollX: 0,
                    scrollY: 0,
                    ignoreElements: (element) => {
                        return element.classList.contains('bug-report-container') || 
                               element.id === 'bug-report-container' ||
                               element.closest('#bug-report-container');
                    },
                    onclone: (clonedDoc) => {
                        const clonedElements = clonedDoc.querySelectorAll('*');
                        clonedElements.forEach(element => {
                            replaceOklchColors(element);
                        });
                    }
                }).then(canvas => {
                    document.body.removeChild(viewportContainer);
                    
                    canvas.toBlob(function(blob) {
                        const fileInput = document.getElementById('bug-screenshot');
                        const file = new File([blob], 'screenshot.png', { type: 'image/png' });
                        
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(file);
                        fileInput.files = dataTransfer.files;
                        
                        const url = URL.createObjectURL(blob);
                        previewImage.src = url;
                        screenshotPreview.classList.remove('hidden');
                        screenshotStatus.textContent = 'Screenshot captured!';
                        screenshotStatus.className = 'text-sm text-green-600';
                        
                        bugReportChatbox.classList.remove('hidden');
                    }, 'image/png');
                }).catch(error => {
                    if (document.body.contains(viewportContainer)) {
                        document.body.removeChild(viewportContainer);
                    }
                    
                    console.error('Screenshot failed:', error);
                    screenshotStatus.textContent = 'Screenshot failed. Please try again.';
                    screenshotStatus.className = 'text-sm text-red-600';
                    bugReportChatbox.classList.remove('hidden');
                    
                    const fileInput = document.getElementById('bug-screenshot');
                    fileInput.click();
                });
            }, 100);
        });

        // Handle file input change for manual screenshot upload
        document.getElementById('bug-screenshot').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    screenshotPreview.classList.remove('hidden');
                    screenshotStatus.textContent = 'Screenshot uploaded!';
                    screenshotStatus.className = 'text-sm text-green-600';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Handle form submission
        bugReportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('page_url', window.location.href);
            formData.append('user_agent', navigator.userAgent);
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;
            
            fetch('/bug-report', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                if (response.status === 429) {
                    return response.text().then(text => {
                        throw new Error('RATE_LIMIT');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('bugReportSuccessModal').classList.remove('hidden');
                    bugReportForm.reset();
                    screenshotPreview.classList.add('hidden');
                    screenshotStatus.textContent = '';
                    bugReportChatbox.classList.add('hidden');
                } else {
                    alert('Failed to submit bug report. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (error.message === 'RATE_LIMIT') {
                    alert('You have submitted too many bug reports recently. Please wait at least an hour before submitting another report.');
                } else {
                    alert('An error occurred. Please try again.');
                }
            })
            .finally(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    }
});

// Function to close success modal
function closeBugReportSuccessModal() {
    document.getElementById('bugReportSuccessModal').classList.add('hidden');
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.id === 'bugReportSuccessModal') {
        closeBugReportSuccessModal();
    }
});
</script>

<!-- Include html2canvas for screenshot functionality -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>