document.addEventListener('DOMContentLoaded', () => {
  // --- STATE ---
  let currentStep = 1;
  const totalSteps = 5;

  // Get userType from URL (?type=student|faculty|alumni) or data attribute fallback
  const urlParams = new URLSearchParams(window.location.search);
  const qsType = urlParams.get('type');
  const container = document.getElementById('onboarding-container');
  let userType = (qsType || container.dataset.defaultUserType || 'student').toLowerCase();

  // --- MOCK BACKEND DATA ---
  const mockBackendData = {
    student: {
      name: 'Rohan Sharma',
      email: 'rohan.sharma.cs25@sanguniv.edu',
      rollNo: 'PGD2025101',
      course: 'B.Tech in Computer Science',
      year: '3rd Year'
    },
    faculty: {
      name: 'Anjali Verma',
      email: 'anjali.verma@sanguniv.edu'
    },
    alumni: {
      name: 'Priya Singh',
      email: 'priya.singh.alumni@sanguniv.edu'
    }
  };

  // --- DOM ELEMENTS ---
  const backBtn = document.getElementById('back-btn');
  const continueBtn = document.getElementById('continue-btn');
  const skipBtn = document.getElementById('skip-btn');
  const profilePicInput = document.getElementById('profilePicInput');
  const profilePicPreview = document.getElementById('profilePicPreview');

  const stepPanels = Array.from({ length: totalSteps }, (_, i) => document.getElementById(`step-${i + 1}`));
  const stepIndicators = document.querySelectorAll('.step-indicator');

  // Password elements + errors
  const newPw = document.getElementById('new-password');
  const confirmPw = document.getElementById('confirm-password');
  const pwError = document.getElementById('pw-error');
  const pwMatchError = document.getElementById('pw-match-error');
  const pwToggle = document.getElementById('toggle-password-visibility');

  // Dynamic containers for community copy
  const communityList = document.getElementById('community-list');
  const communityTitle = document.getElementById('community-title');
  const communitySubtitle = document.getElementById('community-subtitle');
  const postTitle = document.getElementById('post-title');
  const postSubtitle = document.getElementById('post-subtitle');
  const postTextarea = document.getElementById('first-post');

  // --- COMMUNITY SUGGESTIONS ---
  const communitySuggestions = {
    student: `
      <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50">
        <div class="flex items-center space-x-3">
          <img src="https://placehold.co/40x40/fca5a5/b91c1c?text=CS" class="w-10 h-10 rounded-full" alt="Group Avatar">
          <div>
            <p class="font-semibold text-slate-800 text-sm">Computer Science '28</p>
            <p class="text-slate-500 text-xs">Course Group</p>
          </div>
        </div>
        <button class="follow-btn text-sm font-semibold text-indigo-600 bg-indigo-100 py-1.5 px-4 rounded-full hover:bg-indigo-200 transition-colors" type="button">Join</button>
      </div>
      <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50">
        <div class="flex items-center space-x-3">
          <img src="https://placehold.co/40x40/a5f3fc/0891b2?text=H" class="w-10 h-10 rounded-full" alt="Society Avatar">
          <div>
            <p class="font-semibold text-slate-800 text-sm">University Hiking Club</p>
            <p class="text-slate-500 text-xs">Student Society</p>
          </div>
        </div>
        <button class="follow-btn text-sm font-semibold text-indigo-600 bg-indigo-100 py-1.5 px-4 rounded-full hover:bg-indigo-200 transition-colors" type="button">Join</button>
      </div>
    `,
    faculty: `
      <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50">
        <div class="flex items-center space-x-3">
          <img src="https://placehold.co/40x40/d8b4fe/7e22ce?text=ER" class="w-10 h-10 rounded-full" alt="User Avatar">
          <div>
            <p class="font-semibold text-slate-800 text-sm">Dr. Evelyn Reed</p>
            <p class="text-slate-500 text-xs">Faculty of Science</p>
          </div>
        </div>
        <button class="follow-btn text-sm font-semibold text-indigo-600 bg-indigo-100 py-1.5 px-4 rounded-full hover:bg-indigo-200 transition-colors" type="button">Follow</button>
      </div>
      <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50">
        <div class="flex items-center space-x-3">
          <img src="https://placehold.co/40x40/fde047/ca8a04?text=RG" class="w-10 h-10 rounded-full" alt="Group Avatar">
          <div>
            <p class="font-semibold text-slate-800 text-sm">AI Research Group</p>
            <p class="text-slate-500 text-xs">Research Community</p>
          </div>
        </div>
        <button class="follow-btn text-sm font-semibold text-indigo-600 bg-indigo-100 py-1.5 px-4 rounded-full hover:bg-indigo-200 transition-colors" type="button">Join</button>
      </div>
    `,
    alumni: `
      <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50">
        <div class="flex items-center space-x-3">
          <img src="https://placehold.co/40x40/a78bfa/5b21b6?text=AN" class="w-10 h-10 rounded-full" alt="Group Avatar">
          <div>
            <p class="font-semibold text-slate-800 text-sm">Alumni Network</p>
            <p class="text-slate-500 text-xs">Official Group</p>
          </div>
        </div>
        <button class="follow-btn text-sm font-semibold text-indigo-600 bg-indigo-100 py-1.5 px-4 rounded-full hover:bg-indigo-200 transition-colors" type="button">Join</button>
      </div>
      <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50">
        <div class="flex items-center space-x-3">
          <img src="https://placehold.co/40x40/93c5fd/1e40af?text=MP" class="w-10 h-10 rounded-full" alt="Group Avatar">
          <div>
            <p class="font-semibold text-slate-800 text-sm">Mentorship Program</p>
            <p class="text-slate-500 text-xs">Connect & Grow</p>
          </div>
        </div>
        <button class="follow-btn text-sm font-semibold text-indigo-600 bg-indigo-100 py-1.5 px-4 rounded-full hover:bg-indigo-200 transition-colors" type="button">Join</button>
      </div>
    `
  };

  // --- Mentorship elements ---
  const mentorshipSection = document.getElementById('mentorship-section');
  const mentorshipForm = document.getElementById('mentorship-form');
  const enrollYes = document.getElementById('enroll-mentor-yes');
  const enrollNo  = document.getElementById('enroll-mentor-no');

  const fExpertise    = document.getElementById('mentor-expertise');
  const fYears        = document.getElementById('mentor-years');
  const fMode         = document.getElementById('mentor-mode');
  const fAvailability = document.getElementById('mentor-availability');
  const fLinkedIn     = document.getElementById('mentor-linkedin');
  const fBio          = document.getElementById('mentor-bio');
  const fCoC          = document.getElementById('mentor-coc');

  const errExpertise    = document.getElementById('err-expertise');
  const errYears        = document.getElementById('err-years');
  const errMode         = document.getElementById('err-mode');
  const errAvailability = document.getElementById('err-availability');
  const errLinkedIn     = document.getElementById('err-linkedin');
  const errCoC          = document.getElementById('err-coc');

  // --- PROFILE FIELD REFS (Step 3) ---
  const fLastName   = document.getElementById('last-name');
  const fEmail      = document.getElementById('user-email');
  const fDept       = document.getElementById('department');
  const fTitle      = document.getElementById('title');
  const fGradYear   = document.getElementById('alumniGradYear');
  const fOccupation = document.getElementById('occupation');

  // --- FUNCTIONS ---
  function populateBackendData() {
    const data = mockBackendData[userType];
    if (!data) return;

    const nameParts = (data.name || '').trim().split(/\s+/);
    const firstName = nameParts[0] || '';
    const lastName = nameParts.length > 1 ? nameParts[nameParts.length - 1] : '';

    document.getElementById('user-first-name').textContent = firstName;
    document.getElementById('user-email').value = data.email || '';
    document.getElementById('last-name').value = lastName;

    if (userType === 'student') {
      document.getElementById('student-rollno').textContent = data.rollNo || '-';
      document.getElementById('student-course-year').textContent = `${data.course || '-'}, ${data.year || '-'}`;
    }
  }

  function clearMentorshipErrors() {
    [fExpertise, fYears, fMode, fAvailability, fLinkedIn].forEach(el => el?.classList.remove('input-error'));
    [errExpertise, errYears, errMode, errAvailability, errLinkedIn, errCoC]
      .forEach(e => e?.classList.add('hidden'));
  }

  function showFieldError(inputEl, message, idHint) {
    if (!inputEl) return;
    inputEl.classList.add('input-error');
    // Try to find an existing error node next to the input
    let errEl = inputEl.nextElementSibling && inputEl.nextElementSibling.classList?.contains('field-error')
      ? inputEl.nextElementSibling
      : null;
    if (!errEl) {
      errEl = document.createElement('p');
      errEl.className = 'field-error text-xs text-rose-600 mt-1';
      if (idHint) errEl.id = idHint;
      inputEl.insertAdjacentElement('afterend', errEl);
    }
    errEl.textContent = message;
    errEl.classList.remove('hidden');
  }

  function clearFieldError(inputEl) {
    if (!inputEl) return;
    inputEl.classList.remove('input-error');
    const next = inputEl.nextElementSibling;
    if (next && next.classList?.contains('field-error')) {
      next.classList.add('hidden');
      next.textContent = '';
    }
  }

  function toggleMentorshipForm() {
    if (!mentorshipForm) return;
    const on = enrollYes?.checked;
    mentorshipForm.classList.toggle('hidden', !on);
    if (!on) clearMentorshipErrors();
  }

  function clearMentorChoiceError() {
    if (!mentorshipSection) return;
    const title = mentorshipSection.querySelector('h3');
    const next = title?.nextElementSibling;
    if (next && next.classList?.contains('field-error')) {
      next.classList.add('hidden');
    }
  }

  function showFieldsForUserType() {
    ['student', 'faculty', 'alumni'].forEach(type => {
      const el = document.getElementById(`${type}-fields`);
      if (el) el.classList.toggle('hidden', type !== userType);
    });

    // mentorship section visibility
    const showMentorship = (userType === 'faculty' || userType === 'alumni');
    if (mentorshipSection) {
      mentorshipSection.classList.toggle('hidden', !showMentorship);
      if (!showMentorship) {
        enrollNo && (enrollNo.checked = true);
        mentorshipForm && mentorshipForm.classList.add('hidden');
        clearMentorshipErrors();
      }
    }
  }

  function setCommunityAndPostCopy() {
    communityList.innerHTML = communitySuggestions[userType] || '';
    attachFollowBtnListeners();

    if (userType === 'student') {
      communityTitle.textContent = 'Join Your Community';
      communitySubtitle.textContent = 'Connect with coursemates, join societies, and find campus groups.';
      postTitle.textContent = 'Make Your First Introduction';
      postSubtitle.textContent = "You're all set! Introduce yourself to the community.";
      postTextarea.placeholder = "Hi everyone! I'm studying... Looking forward to connecting with you all!";
    } else if (userType === 'faculty') {
      communityTitle.textContent = 'Connect with Colleagues';
      communitySubtitle.textContent = 'Follow other faculty and join research groups.';
      postTitle.textContent = 'Share Your Work';
      postSubtitle.textContent = 'Introduce yourself or share your current research interests.';
      postTextarea.placeholder = "Hello all. I'm a professor in the... department. Looking forward to collaborating.";
    } else { // alumni
      communityTitle.textContent = 'Expand Your Network';
      communitySubtitle.textContent = 'Reconnect with old friends and join professional groups.';
      postTitle.textContent = 'Reconnect with SANGAM';
      postSubtitle.textContent = 'Share an update or a favorite memory from your time here.';
      postTextarea.placeholder = 'Great to be back in the network! I graduated in... and now work at...';
    }
  }

  function updateUI() {
    // Panels
    stepPanels.forEach((panel, idx) => {
      const isActive = (idx + 1) === currentStep;
      panel.classList.toggle('step-visible', isActive);
      panel.classList.toggle('step-hidden', !isActive);
    });

    // Indicators
    stepIndicators.forEach((indicator, idx) => {
      indicator.classList.toggle('active', idx < currentStep);
      indicator.classList.toggle('w-6', idx + 1 === currentStep);
      indicator.classList.toggle('bg-indigo-600', idx < currentStep);
      indicator.classList.toggle('w-2', idx + 1 !== currentStep);
      indicator.classList.toggle('bg-slate-200', idx >= currentStep);
    });

    // Buttons
    backBtn.classList.toggle('invisible', currentStep === 1);
    continueBtn.textContent = currentStep === totalSteps ? 'Get Started' : 'Continue';
  }

  function validatePassword() {
    const pw = newPw.value?.trim() || '';
    const match = confirmPw.value?.trim() || '';

    const strong = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/.test(pw);

    newPw.classList.remove('input-error');
    confirmPw.classList.remove('input-error');
    pwError.classList.add('hidden');
    pwMatchError.classList.add('hidden');

    let ok = true;

    if (!strong) {
      pwError.textContent = 'Password must be at least 8 characters and include a letter and a number.';
      pwError.classList.remove('hidden');
      newPw.classList.add('input-error');
      ok = false;
    }

    if (pw && match && pw !== match) {
      pwMatchError.textContent = 'Passwords do not match.';
      pwMatchError.classList.remove('hidden');
      confirmPw.classList.add('input-error');
      ok = false;
    }

    return ok;
  }

  function validateMentorship() {
    if (!(userType === 'faculty' || userType === 'alumni')) return true; // students skip
    if (!enrollYes?.checked) return true; // not enrolling

    clearMentorshipErrors();

    let ok = true;

    if (!fExpertise?.value.trim()) {
      fExpertise.classList.add('input-error');
      errExpertise.textContent = 'Please add at least one area of expertise.';
      errExpertise.classList.remove('hidden');
      ok = false;
    }

    if (!fYears?.value || Number(fYears.value) < 0) {
      fYears.classList.add('input-error');
      errYears.textContent = 'Enter valid years of experience.';
      errYears.classList.remove('hidden');
      ok = false;
    }

    if (!fMode?.value) {
      fMode.classList.add('input-error');
      errMode.textContent = 'Select a preferred mode.';
      errMode.classList.remove('hidden');
      ok = false;
    }

    if (!fAvailability?.value.trim()) {
      fAvailability.classList.add('input-error');
      errAvailability.textContent = 'Describe your availability.';
      errAvailability.classList.remove('hidden');
      ok = false;
    }

    if (fLinkedIn?.value && !/^https?:\/\/\S+/i.test(fLinkedIn.value.trim())) {
      fLinkedIn.classList.add('input-error');
      errLinkedIn.textContent = 'Provide a valid URL (or leave blank).';
      errLinkedIn.classList.remove('hidden');
      ok = false;
    }

    if (!fCoC?.checked) {
      errCoC.textContent = 'Please agree to the code of conduct.';
      errCoC.classList.remove('hidden');
      ok = false;
    }

    return ok;
  }

  function validateProfile() {
    // Required across user types
    let ok = true;

    // Last name required
    const last = fLastName?.value.trim();
    clearFieldError(fLastName);
    if (!last) {
      showFieldError(fLastName, 'Last name is required.');
      ok = false;
    }

    // Email required and valid
    const email = fEmail?.value.trim();
    clearFieldError(fEmail);
    const emailRe = /^\S+@\S+\.\S+$/;
    if (!email) {
      showFieldError(fEmail, 'Email is required.');
      ok = false;
    } else if (!emailRe.test(email)) {
      showFieldError(fEmail, 'Enter a valid email address.');
      ok = false;
    }

    // Faculty specific
    if (userType === 'faculty') {
      clearFieldError(fDept); clearFieldError(fTitle);
      if (!fDept?.value.trim()) { showFieldError(fDept, 'Department is required.'); ok = false; }
      if (!fTitle?.value.trim()) { showFieldError(fTitle, 'Title is required.'); ok = false; }
    }

    // Alumni specific
    if (userType === 'alumni') {
      clearFieldError(fGradYear); clearFieldError(fOccupation);
      const yr = (fGradYear?.value || '').trim();
      const yearNum = Number(yr);
      const curYear = new Date().getFullYear();
      if (!/^[0-9]{4}$/.test(yr) || yearNum < 1950 || yearNum > curYear + 1) {
        showFieldError(fGradYear, 'Enter a valid 4-digit year.');
        ok = false;
      }
      if (!fOccupation?.value.trim()) {
        showFieldError(fOccupation, 'Occupation / Company is required.');
        ok = false;
      }
    }

    // Mentorship selection must be explicit if section visible
    if (mentorshipSection && !mentorshipSection.classList.contains('hidden')) {
      const selected = (enrollYes?.checked || enrollNo?.checked);
      if (!selected) {
        // Highlight radios by showing an error under the section title
        let title = mentorshipSection.querySelector('h3');
        if (title && !title.nextElementSibling?.classList?.contains('field-error')) {
          const p = document.createElement('p');
          p.className = 'field-error text-xs text-rose-600 mt-1';
          p.textContent = 'Please choose whether to enroll as a mentor.';
          title.insertAdjacentElement('afterend', p);
        } else if (title && title.nextElementSibling) {
          title.nextElementSibling.classList.remove('hidden');
          title.nextElementSibling.textContent = 'Please choose whether to enroll as a mentor.';
        }
        ok = false;
      } else if (mentorshipSection.querySelector('h3')?.nextElementSibling?.classList?.contains('field-error')) {
        mentorshipSection.querySelector('h3').nextElementSibling.classList.add('hidden');
      }
    }

    return ok;
  }

  function handleFinish() {
    const userData = {};

    // Password set status
    const pwOk = validatePassword();
    userData.passwordSet = pwOk && !!newPw.value?.trim() && newPw.value === confirmPw.value;

    // Common data
    const firstName = (document.getElementById('user-first-name').textContent || '').trim();
    const middleName = (document.getElementById('middle-name').value || '').trim();
    const lastName = (document.getElementById('last-name').value || '').trim();

    userData.fullName = `${firstName} ${middleName} ${lastName}`.replace(/\s+/g, ' ').trim();
    userData.email = (document.getElementById('user-email').value || '').trim();
    userData.dob = document.getElementById('dob').value || '';
    userData.bio = (document.getElementById('bio').value || '').trim();

    if (userType === 'student') {
      userData.rollNo = mockBackendData.student.rollNo;
    } else if (userType === 'faculty') {
      userData.department = (document.getElementById('department').value || '').trim();
      userData.title = (document.getElementById('title').value || '').trim();
    } else {
      userData.gradYear = (document.getElementById('alumniGradYear').value || '').trim();
      userData.occupation = (document.getElementById('occupation').value || '').trim();
    }

    // Mentorship payload (faculty/alumni only)
    if (userType === 'faculty' || userType === 'alumni') {
      const enrolled = !!enrollYes?.checked;
      userData.mentorship = {
        enrolled,
        ...(enrolled ? {
          expertise: fExpertise?.value.trim() || '',
          years: Number(fYears?.value || 0),
          mode: fMode?.value || '',
          availability: fAvailability?.value.trim() || '',
          linkedin: fLinkedIn?.value.trim() || '',
          bio: fBio?.value.trim() || '',
          codeOfConduct: !!fCoC?.checked
        } : {})
      };
    }

    userData.firstPost = (document.getElementById('first-post').value || '').trim();

    // In a real app, send `userData` to your backend here.
    console.log('User Type:', userType);
    console.log('User Data:', userData);

    // Final screen
    container.innerHTML = `
      <div class="text-center p-8 transition-opacity duration-500">
        <svg class="w-16 h-16 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h2 class="text-2xl font-bold text-slate-900">Welcome to SANGAM!</h2>
        <p class="text-slate-500 mt-2">Your profile is complete. Start exploring events, groups, and connections.</p>
      </div>
    `;
  }

  function attachFollowBtnListeners() {
    document.querySelectorAll('.follow-btn').forEach(btn => {
      if (btn.dataset.listenerAttached) return;
      btn.dataset.listenerAttached = 'true';
      btn.addEventListener('click', () => {
        const isFollowing = btn.textContent === 'Following' || btn.textContent === 'Joined';
        const original = btn.dataset.originalText || (btn.textContent === 'Follow' ? 'Follow' : 'Join');
        btn.dataset.originalText = original;

        if (isFollowing) {
          btn.textContent = original;
          btn.classList.remove('bg-slate-200', 'text-slate-700');
          btn.classList.add('bg-indigo-100', 'text-indigo-600');
        } else {
          btn.textContent = original === 'Follow' ? 'Following' : 'Joined';
          btn.classList.add('bg-slate-200', 'text-slate-700');
          btn.classList.remove('bg-indigo-100', 'text-indigo-600');
        }
      });
    });
  }

  // --- EVENT LISTENERS ---
  continueBtn.addEventListener('click', () => {
    // Step 2: password validation
    if (currentStep === 2) {
      if (!validatePassword()) return;
    }

    // Step 3: mentorship validation
    if (currentStep === 3) {
      if (!validateProfile()) return; // base profile + user-type specifics
      if (!validateMentorship()) return;
    }

    if (currentStep < totalSteps) {
      currentStep++;
      updateUI();
    } else {
      handleFinish();
    }
  });

  backBtn.addEventListener('click', () => {
    if (currentStep > 1) {
      currentStep--;
      updateUI();
    }
  });

  // Prevent skipping password setup
  skipBtn.addEventListener('click', () => {
    // If before password step, jump to password step
    if (currentStep < 2) {
      currentStep = 2;
      updateUI();
      return;
    }
    // If on password step, require a valid password before allowing skip
    if (currentStep === 2) {
      if (!validatePassword()) return; // show errors and stay on step 2
      // Password is valid; advance to next step instead of finishing immediately
      currentStep = 3;
      updateUI();
      return;
    }
    // Past password step; allow finishing
    handleFinish();
  });

  if (profilePicInput) {
    profilePicInput.addEventListener('change', (e) => {
      const file = e.target.files && e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => { profilePicPreview.src = ev.target.result; };
      reader.readAsDataURL(file);
    });
  }

  // Live validation feedback
  newPw?.addEventListener('input', validatePassword);
  confirmPw?.addEventListener('input', validatePassword);

  // Show/Hide password
  pwToggle?.addEventListener('change', () => {
    const show = pwToggle.checked;
    if (newPw) newPw.type = show ? 'text' : 'password';
    if (confirmPw) confirmPw.type = show ? 'text' : 'password';
  });

  // Mentorship toggles + clear errors
  enrollYes?.addEventListener('change', () => { toggleMentorshipForm(); clearMentorChoiceError(); });
  enrollNo?.addEventListener('change', () => { toggleMentorshipForm(); clearMentorChoiceError(); });
  [fExpertise, fYears, fMode, fAvailability, fLinkedIn].forEach(el => {
    el?.addEventListener('input', () => el.classList.remove('input-error'));
  });
  fCoC?.addEventListener('change', () => errCoC.classList.add('hidden'));

  // --- INIT ---
  populateBackendData();
  showFieldsForUserType();
  toggleMentorshipForm(); // set initial state if pre-checked
  setCommunityAndPostCopy();
  updateUI();
  attachFollowBtnListeners();
});
