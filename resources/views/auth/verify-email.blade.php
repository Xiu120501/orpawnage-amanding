<x-layout>
  <div class="min-h-screen flex flex-col items-center justify-center text-center px-4">
    <h2 class="text-2xl font-bold mb-4">Verify Your Email Address</h2>

    @if (session('status') === 'verification-link-sent')
    <p class="text-green-600 mb-4">A new verification link has been sent to your email address.</p>
    @endif

    @if (session('status') === 'rate-limited')
    <p class="text-orange-600 mb-4">Please wait before requesting another verification email.</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" id="verificationForm">
      @csrf
      <button type="submit" id="resendBtn" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors">
        <span id="btnText">Resend Verification Email</span>
        <span id="btnLoader" class="hidden">
          <i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Sending...
        </span>
      </button>
    </form>

    <p id="cooldownMessage" class="text-sm text-gray-600 mt-3 hidden">
      Please wait <span id="cooldownTimer" class="font-semibold">60</span> seconds before resending
    </p>
  </div>

  <script>
    const COOLDOWN_DURATION = 60; // seconds
    const COOLDOWN_KEY = 'email_verification_cooldown';

    const form = document.getElementById('verificationForm');
    const btn = document.getElementById('resendBtn');
    const btnText = document.getElementById('btnText');
    const btnLoader = document.getElementById('btnLoader');
    const cooldownMessage = document.getElementById('cooldownMessage');
    const cooldownTimer = document.getElementById('cooldownTimer');

    let cooldownInterval = null;

    // Check for existing cooldown on page load
    function checkCooldown() {
      const cooldownEnd = localStorage.getItem(COOLDOWN_KEY);
      if (cooldownEnd) {
        const now = Date.now();
        const timeLeft = Math.ceil((parseInt(cooldownEnd) - now) / 1000);
        
        if (timeLeft > 0) {
          startCooldown(timeLeft);
        } else {
          localStorage.removeItem(COOLDOWN_KEY);
        }
      }
    }

    // Start cooldown timer
    function startCooldown(duration = COOLDOWN_DURATION) {
      btn.disabled = true;
      cooldownMessage.classList.remove('hidden');
      
      let timeLeft = duration;
      cooldownTimer.textContent = timeLeft;
      
      // Store cooldown end time
      const cooldownEnd = Date.now() + (timeLeft * 1000);
      localStorage.setItem(COOLDOWN_KEY, cooldownEnd);
      
      cooldownInterval = setInterval(() => {
        timeLeft--;
        cooldownTimer.textContent = timeLeft;
        
        if (timeLeft <= 0) {
          endCooldown();
        }
      }, 1000);
    }

    // End cooldown
    function endCooldown() {
      if (cooldownInterval) {
        clearInterval(cooldownInterval);
        cooldownInterval = null;
      }
      
      btn.disabled = false;
      cooldownMessage.classList.add('hidden');
      localStorage.removeItem(COOLDOWN_KEY);
    }

    // Handle form submission
    form.addEventListener('submit', function(e) {
      if (btn.disabled) {
        e.preventDefault();
        return;
      }

      // Show loader
      btnText.classList.add('hidden');
      btnLoader.classList.remove('hidden');
      btn.disabled = true;

      // Start cooldown after submission
      setTimeout(() => {
        startCooldown();
        
        // Reset button state after form processes
        setTimeout(() => {
          btnText.classList.remove('hidden');
          btnLoader.classList.add('hidden');
        }, 1000);
      }, 100);
    });

    // Check cooldown on page load
    checkCooldown();

    // Clean up interval on page unload
    window.addEventListener('beforeunload', () => {
      if (cooldownInterval) {
        clearInterval(cooldownInterval);
      }
    });
  </script>
</x-layout>