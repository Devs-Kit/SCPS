@extends('layouts.guest')

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #991b1b 0%, #dc2626 50%, #b91c1c 100%); padding: 1rem; position: relative; overflow: hidden;">
    <!-- Decorative Background Circles -->
    <div style="position: absolute; top: 0; right: 0; width: 24rem; height: 24rem; background: rgba(245, 158, 11, 0.1); border-radius: 50%; filter: blur(80px); transform: translate(50%, -50%);"></div>
    <div style="position: absolute; bottom: 0; left: 0; width: 24rem; height: 24rem; background: rgba(16, 185, 129, 0.1); border-radius: 50%; filter: blur(80px); transform: translate(-50%, 50%);"></div>

    <!-- Register Card -->
    <div style="width: 100%; max-width: 36rem; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-radius: 1rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); padding: 2rem; border: 1px solid rgba(255, 255, 255, 0.2); position: relative; z-index: 10; animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);">

        <!-- Header -->
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <div style="width: 4rem; height: 4rem; background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%); border-radius: 0.75rem; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
                <svg style="width: 2rem; height: 2rem; color: #f59e0b;" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                </svg>
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #991b1b; margin: 0;">Create Account</h2>
            <p style="font-size: 0.875rem; color: #6b7280; margin-top: 0.25rem;">Join the SCPS platform today</p>
        </div>

        <!-- Validation Errors -->
        @if($errors->any())
        <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #b91c1c; font-size: 0.875rem; padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 1rem;">
            <strong>Please check the following:</strong>
            <ul style="margin: 0.5rem 0 0 1rem; padding: 0;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf

            <!-- Row 1: Name & School ID -->
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Juan Dela Cruz" pattern="^[a-zA-Z\s]{3,50}$" title="Must be at least 3 characters long and contain only letters and spaces." style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937;" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                    <p style="font-size: 0.75rem; margin-top: 0.25rem; color: #6b7280;">Full name of Student</p>
                    @error('name') <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">School ID</label>
                    <input type="text" name="school_id" id="schoolIdInput" value="{{ old('school_id') }}" required placeholder="E24-00832" pattern="^[A-Z]\d{2}-\d{5}$" title="Format: 1 Letter, 2 digits, hyphen, 5 digits (e.g., E24-00832)" oninput="this.value = this.value.toUpperCase()" style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937;" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
    
    <!-- ✅ UPDATED ERROR DISPLAY -->
        @error('school_id') 
        <p style="color: #dc2626; font-size: 0.8rem; margin-top: 0.35rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem;">
            <svg style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ $message }}
        </p> 
    @enderror
    
    <p id="schoolIdFeedback" style="font-size: 0.75rem; margin-top: 0.25rem; color: #6b7280; transition: color 0.3s;">Check your School ID</p>
</div>
            </div>

            <!-- Row 2: Course & Section (Dropdowns) -->
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Course</label>
                    <select name="course" required style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937;" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                        <option value="">Select Course</option>
                        <option value="BSIT" {{ old('course') == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                        <option value="BASS" {{ old('course') == 'BASS' ? 'selected' : '' }}>BASS</option>
                        <option value="BAP" {{ old('course') == 'BAP' ? 'selected' : '' }}>BAP</option>
                        <option value="BAEL" {{ old('course') == 'BAEL' ? 'selected' : '' }}>BAEL</option>
                        <option value="BSMATH" {{ old('course') == 'BSMATH' ? 'selected' : '' }}>BSMATH</option>
                    </select>
                    @error('course') <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Section</label>
                    <select name="section" required style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937;" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                        <option value="">Select Section</option>
                        <option value="1A" {{ old('section') == '1A' ? 'selected' : '' }}>1A</option>
                        <option value="1B" {{ old('section') == '1B' ? 'selected' : '' }}>1B</option>
                        <option value="1C" {{ old('section') == '1C' ? 'selected' : '' }}>1C</option>
                        <option value="1D" {{ old('section') == '1D' ? 'selected' : '' }}>1D</option>
                        <option value="2A" {{ old('section') == '2A' ? 'selected' : '' }}>2A</option>
                        <option value="2B" {{ old('section') == '2B' ? 'selected' : '' }}>2B</option>
                        <option value="2C" {{ old('section') == '2C' ? 'selected' : '' }}>2C</option>
                        <option value="2D" {{ old('section') == '2D' ? 'selected' : '' }}>2D</option>
                        <option value="3A" {{ old('section') == '3A' ? 'selected' : '' }}>3A</option>
                        <option value="3B" {{ old('section') == '3B' ? 'selected' : '' }}>3B</option>
                        <option value="3C" {{ old('section') == '3C' ? 'selected' : '' }}>3C</option>
                        <option value="3D" {{ old('section') == '3D' ? 'selected' : '' }}>3D</option>
                        <option value="4A" {{ old('section') == '4A' ? 'selected' : '' }}>4A</option>
                        <option value="4B" {{ old('section') == '4B' ? 'selected' : '' }}>4B</option>
                        <option value="4C" {{ old('section') == '4C' ? 'selected' : '' }}>4C</option>
                        <option value="4D" {{ old('section') == '4D' ? 'selected' : '' }}>4D</option>
                    </select>
                    @error('section') <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Row 3: Email -->
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="juan@school.edu" style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937;" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                @error('email') <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
            </div>

            <!-- Row 4: Passwords -->
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Min. 8 characters" style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937;" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                    @error('password') <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Re-enter password" style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937;" onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                    <p id="passwordMatchFeedback" style="font-size: 0.75rem; margin-top: 0.25rem; color: #6b7280; transition: color 0.3s;">Passwords must match.</p>
                </div>
            </div>

            <!-- Data Privacy Agreement Checkbox -->
            <div style="display: flex; align-items: flex-start; gap: 0.75rem; margin-top: 0.5rem;">
                <input type="checkbox" id="privacy_agreement" required style="margin-top: 0.25rem; width: 1.25rem; height: 1.25rem; border: 2px solid #d1d5db; border-radius: 0.25rem; cursor: pointer; accent-color: #991b1b;">
                <label for="privacy_agreement" style="font-size: 0.875rem; color: #4b5563; line-height: 1.4; cursor: pointer;">
                    I have read and agree to the
                    <a href="#" id="openPrivacyModal" style="color: #991b1b; font-weight: 600; text-decoration: underline;">Data Privacy Policy</a>.
                    I consent to the collection and processing of my personal information.
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="submitBtn" disabled style="width: 100%; background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%); color: white; padding: 0.875rem 1.5rem; border: none; border-radius: 0.5rem; font-weight: 600; cursor: not-allowed; opacity: 0.5; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(153, 27, 27, 0.1); display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 0.25rem;" onmouseover="if(!this.disabled) { this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 15px -3px rgba(153, 27, 27, 0.2)'; }" onmouseout="if(!this.disabled) { this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(153, 27, 27, 0.1)'; }">
                <svg style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Create Account
            </button>
        </form>

        <!-- Footer -->
        <div style="text-align: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #f3f4f6;">
            <p style="font-size: 0.875rem; color: #4b5563;">
                Already have an account?
                <a href="{{ route('login') }}" style="color: #d97706; font-weight: 700; margin-left: 0.25rem; text-decoration: none; transition: color 0.3s ease;" onmouseover="this.style.color='#b45309'" onmouseout="this.style.color='#d97706'">Log In here</a>
            </p>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- DATA PRIVACY MODAL -->
    <!-- ======================================================================= -->
    <div id="privacyModal" style="display: none; position: fixed; inset: 0; z-index: 50; background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1rem;">
        <div style="background: white; border-radius: 1rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); max-width: 32rem; width: 100%; max-height: 90vh; overflow-y: auto; animation: fadeIn 0.3s ease-out;">
            <!-- Modal Header -->
            <div style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%); padding: 1.5rem; border-radius: 1rem 1rem 0 0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="color: white; font-size: 1.25rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
                    <svg style="width: 1.5rem; height: 1.5rem; color: #f59e0b;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Data Privacy Policy
                </h3>
                <button id="closeModalBtn" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 2rem; height: 2rem; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">&times;</button>
            </div>
            <!-- Modal Body -->
            <div style="padding: 1.5rem; color: #374151; font-size: 0.875rem; line-height: 1.6;">
                <p style="margin-bottom: 1rem;">In compliance with the <strong>Data Privacy Act of 2012 (RA 10173)</strong>, please read the following:</p>
                <ul style="margin-left: 1.5rem; margin-bottom: 1rem; list-style-type: disc;">
                    <li>Your personal information (Name, School ID, Email, Course, Section) will be used solely for school contribution and payment management.</li>
                    <li>Your data is secured using blockchain technology to prevent unauthorized access or tampering.</li>
                    <li>We will not share, sell, or distribute your personal data to any third party without your explicit consent.</li>
                    <li>You have the right to access, correct, or request the deletion of your data at any time by contacting the school administration.</li>
                </ul>
                <p style="margin-bottom: 1.5rem;">By clicking "Accept", you acknowledge that you have read, understood, and agreed to the terms of this policy.</p>
                <!-- Modal Actions -->
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <button id="backToLoginBtn" style="flex: 1; padding: 0.75rem; border: 2px solid #e5e7eb; background: white; color: #4b5563; font-weight: 600; border-radius: 0.5rem; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.borderColor='#991b1b'; this.style.color='#991b1b'" onmouseout="this.style.borderColor='#e5e7eb'; this.style.color='#4b5563'">Back to Login</button>
                    <button id="acceptPrivacyBtn" style="flex: 2; padding: 0.75rem; border: none; background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); color: #991b1b; font-weight: 700; border-radius: 0.5rem; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.3);" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 10px -1px rgba(245, 158, 11, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(245, 158, 11, 0.3)'">Accept & Continue</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 640px) {
        form>div[style*="grid-template-columns"] { grid-template-columns: 1fr !important; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Privacy Modal Logic ---
        const privacyCheckbox = document.getElementById('privacy_agreement');
        const submitBtn = document.getElementById('submitBtn');
        const modal = document.getElementById('privacyModal');
        const openModalBtn = document.getElementById('openPrivacyModal');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const acceptPrivacyBtn = document.getElementById('acceptPrivacyBtn');
        const backToLoginBtn = document.getElementById('backToLoginBtn');

        privacyCheckbox.addEventListener('change', function() {
            if (this.checked) {
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
            } else {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.5';
                submitBtn.style.cursor = 'not-allowed';
            }
        });

        openModalBtn.addEventListener('click', function(e) { e.preventDefault(); modal.style.display = 'flex'; });
        closeModalBtn.addEventListener('click', function() { modal.style.display = 'none'; });
        
        acceptPrivacyBtn.addEventListener('click', function() {
            privacyCheckbox.checked = true;
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
            modal.style.display = 'none';
        });

        backToLoginBtn.addEventListener('click', function() { window.location.href = "{{ route('login') }}"; });
        modal.addEventListener('click', function(e) { if (e.target === modal) modal.style.display = 'none'; });

        // --- Real-time School ID Validation ---
        const schoolIdInput = document.getElementById('schoolIdInput');
        const schoolIdFeedback = document.getElementById('schoolIdFeedback');
        const schoolIdRegex = /^[A-Z]\d{2}-\d{5}$/; 

        schoolIdInput.addEventListener('input', function() {
            const val = this.value;
            if (val.length === 0) {
                schoolIdFeedback.style.color = '#6b7280';
                schoolIdFeedback.textContent = 'Check your School ID';
            } else if (schoolIdRegex.test(val)) {
                schoolIdFeedback.style.color = '#10b981';
                schoolIdFeedback.textContent = '✓ Valid School ID format';
            } else {
                schoolIdFeedback.style.color = '#ef4444';
                schoolIdFeedback.textContent = '✗ Invalid format. Example: E24-00832';
            }
        });

        // --- ✅ NEW: Real-time Password Match Validation ---
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('password_confirmation');
        const passwordMatchFeedback = document.getElementById('passwordMatchFeedback');

        function checkPasswordMatch() {
            if (confirmPasswordInput.value.length === 0) {
                passwordMatchFeedback.style.color = '#6b7280';
                passwordMatchFeedback.textContent = 'Confirm your password';
            } else if (passwordInput.value === confirmPasswordInput.value) {
                passwordMatchFeedback.style.color = '#10b981';
                passwordMatchFeedback.textContent = '✓ Passwords match';
            } else {
                passwordMatchFeedback.style.color = '#ef4444';
                passwordMatchFeedback.textContent = '✗ Passwords do not match';
            }
        }

        passwordInput.addEventListener('input', checkPasswordMatch);
        confirmPasswordInput.addEventListener('input', checkPasswordMatch);
    });
</script>
@endsection