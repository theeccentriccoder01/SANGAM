<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta
    name="viewport"
    content="width=device-width,initial-scale=1,viewport-fit=cover"
  />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>SANGAM Onboarding</title>

  <!-- Tailwind via CDN (exactly as in the original HTML) -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Inter font -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  />

  <!-- Your custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/onboarding.css') }}" />
  <!-- Optional local Tailwind build (fallback if CDN blocked) -->
  @vite('resources/css/app.css')
  <script>
    window.__onboardingUser = @json($onboardingUser);
  </script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">
  <!-- Onboarding Card -->
  <div
    id="onboarding-container"
    class="bg-white rounded-2xl shadow-lg w-full max-w-2xl mx-auto p-8 md:p-10 space-y-6"
    data-default-user-type="student"
    aria-live="polite"
  >
    <!-- Header -->
    <header class="flex justify-between items-center">
      <h1 class="text-xl font-bold text-slate-800">SANGAM</h1>
      <button
        id="skip-btn"
        class="text-sm font-medium text-slate-500 hover:text-slate-800 transition-colors"
        type="button"
      >
        Skip
      </button>
    </header>

    <!-- Step Indicators -->
    <div id="step-indicators" class="flex justify-center items-center space-x-2 mb-4">
      <span class="step-indicator active w-6 h-2 bg-indigo-600 rounded-full transition-all duration-300"></span>
      <span class="step-indicator w-2 h-2 bg-slate-200 rounded-full transition-all duration-300"></span>
      <span class="step-indicator w-2 h-2 bg-slate-200 rounded-full transition-all duration-300"></span>
      <span class="step-indicator w-2 h-2 bg-slate-200 rounded-full transition-all duration-300"></span>
    </div>
    <!-- Main Content Area -->
    <main>
      <div class="relative h-[550px] overflow-hidden">
        <!-- Step 1: Welcome -->
        <section
          id="step-1"
          class="step-panel step-visible text-center flex flex-col justify-center h-full"
          aria-labelledby="welcome-title"
        >
          <div>
            <div class="relative w-48 h-48 mx-auto mb-6 flex items-center justify-center">
              <div class="absolute inset-0 bg-indigo-50 rounded-full"></div>
              <div class="absolute w-32 h-32 bg-indigo-100 rounded-full"></div>
              <svg
                class="relative w-20 h-20 text-indigo-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a3.001 3.001 0 015.658 0M12 6V3m0 3a2 2 0 100 4 2 2 0 000-4zm0 0a2 2 0 110 4 2 2 0 010-4z">
                </path>
              </svg>
            </div>
            <h2 id="welcome-title" class="text-2xl font-bold text-slate-900 mb-2">
              Welcome to SANGAM!
            </h2>
            <p class="text-slate-500 text-sm max-w-sm mx-auto">
              Your university's private social network. Let's get you set up and connected with campus life.
            </p>
          </div>
        </section>

        <!-- Step 2: Set Password -->
        <section id="step-2" class="step-panel step-hidden flex flex-col justify-center h-full" aria-labelledby="password-title">
          <div>
            <h2 id="password-title" class="text-2xl font-bold text-slate-900 mb-2 text-center">Secure Your Account</h2>
            <p class="text-slate-500 text-sm mb-6 text-center">Please set a new password for your account.</p>

            <div class="space-y-4">
              <div>
                <label for="new-password" class="block text-sm font-medium text-slate-700 mb-1">New Password</label>
                <input
                  type="password" id="new-password" name="new-password"
                  autocomplete="new-password"
                  class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                  placeholder="Enter a strong password"
                  aria-describedby="pw-help pw-error"
                />
                <p id="pw-help" class="text-xs text-slate-500 mt-1">
                  Minimum 8 characters with a letter and a number.
                </p>
                <p id="pw-error" class="text-xs text-rose-600 mt-1 hidden"></p>
              </div>

              <div>
                <label for="confirm-password" class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
                <input
                  type="password" id="confirm-password" name="confirm-password"
                  autocomplete="new-password"
                  class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                  placeholder="Confirm your new password"
                  aria-describedby="pw-match-error"
                />
                <p id="pw-match-error" class="text-xs text-rose-600 mt-1 hidden"></p>
                <div class="mt-2 flex items-center gap-2 select-none">
                  <input type="checkbox" id="toggle-password-visibility" class="h-4 w-4 text-indigo-600 border-slate-300 rounded">
                  <label for="toggle-password-visibility" class="text-sm text-slate-700">Show password</label>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Step 3: Create Profile -->
        <section id="step-3" class="step-panel step-hidden text-center flex flex-col h-full" aria-labelledby="profile-title">
          <div class="h-full overflow-y-auto pr-2">
            <h2 id="profile-title" class="text-2xl font-bold text-slate-900 mb-2">Complete Your Profile</h2>
            <p class="text-slate-500 text-sm mb-6">This information will appear on your profile.</p>

            <div class="space-y-4 text-left">
              <div class="flex items-center space-x-4">
                <label for="profilePicInput" class="cursor-pointer">
                  <img
                    id="profilePicPreview"
                    src="https://placehold.co/96x96/e0e7ff/4f46e5?text=Upload"
                    class="w-24 h-24 rounded-full object-cover bg-slate-200"
                    alt="Profile picture preview"
                  />
                </label>
                <input type="file" id="profilePicInput" accept="image/*" />
                <div>
                  <label for="profilePicInput" class="font-semibold text-indigo-600 cursor-pointer hover:underline">Upload Photo</label>
                  <p class="text-xs text-slate-500 mt-1">PNG, JPG, GIF up to 10MB.</p>
                </div>
              </div>

              <!-- Name Info -->
              <div class="space-y-3 p-4 bg-slate-100 rounded-lg border border-slate-200">
                <div>
                  <label for="first-name" class="block text-sm font-medium text-slate-700 mb-1">First Name</label>
                  <input
                    type="text" id="first-name" name="first-name"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="e.g., Rohan"
                  />
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label for="middle-name" class="block text-sm font-medium text-slate-700 mb-1">Middle Name</label>
                  <input
                    type="text" id="middle-name" name="middle-name"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="Optional"
                  />
                </div>
                <div>
                  <label for="last-name" class="block text-sm font-medium text-slate-700 mb-1">Last Name</label>
                  <input
                    type="text" id="last-name" name="last-name"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="e.g., Sharma"
                  />
                </div>
              </div>

              <div>
                <label for="user-email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                <input
                  type="email" id="user-email" name="user-email"
                  class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                  placeholder="e.g., yourname@sanguniv.edu"
                />
              </div>

              <!-- Student fields -->
              <div id="student-fields" class="hidden space-y-4 p-4 bg-slate-100 rounded-lg border border-slate-200">
                <div>
                  <p class="text-xs font-medium text-slate-500">Roll Number</p>
                  <p id="student-rollno" class="font-semibold text-slate-800">Loading...</p>
                </div>
                <div class="border-t border-slate-200"></div>
                <div class="grid grid-cols-2 gap-4">
                  <div class="col-span-2">
                    <label for="student-course" class="block text-sm font-medium text-slate-700 mb-1">Course</label>
                    <input
                      type="text" id="student-course" name="student-course"
                      class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                      placeholder="e.g., B.Tech in Computer Science"
                    />
                  </div>
                </div>
                <div>
                  <p class="text-xs font-medium text-slate-500">Course & Year (from records)</p>
                  <p id="student-course-year" class="font-semibold text-slate-800">Loading...</p>
                </div>
              </div>

              <!-- Faculty fields -->
              <div id="faculty-fields" class="hidden space-y-4">
                <div>
                  <label for="department" class="block text-sm font-medium text-slate-700 mb-1">Department</label>
                  <input type="text" id="department" name="department"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="e.g., Faculty of Science"
                  />
                </div>
                <div>
                  <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                  <input type="text" id="title" name="title"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="e.g., Professor of Physics"
                  />
                </div>
              </div>

              <!-- Alumni fields -->
              <div id="alumni-fields" class="hidden space-y-4">
                <div>
                  <label for="alumniGradYear" class="block text-sm font-medium text-slate-700 mb-1">Graduation Year</label>
                  <input type="text" id="alumniGradYear" name="alumniGradYear"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="e.g., 2015"
                  />
                </div>
                <div>
                  <label for="occupation" class="block text-sm font-medium text-slate-700 mb-1">Occupation / Company</label>
                  <input type="text" id="occupation" name="occupation"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="e.g., Software Engineer at Google"
                  />
                </div>
              </div>

              <!-- Mentorship (faculty & alumni only) -->
              <section id="mentorship-section" class="space-y-4 hidden">
                <h3 class="text-lg font-semibold text-slate-900">Mentorship</h3>

                <div class="p-4 bg-slate-100 rounded-lg border border-slate-200 space-y-4">
                  <div class="flex items-center gap-6">
                    <span class="text-sm font-medium text-slate-700">Enroll as mentor?</span>
                    <label class="inline-flex items-center gap-2 text-sm">
                      <input type="radio" name="mentor-enroll" id="enroll-mentor-no" class="accent-indigo-600" value="no">
                      No
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm">
                      <input type="radio" name="mentor-enroll" id="enroll-mentor-yes" class="accent-indigo-600" value="yes">
                      Yes
                    </label>
                  </div>

                  <!-- Shown when "Yes" -->
                  <div id="mentorship-form" class="mt-2 hidden">
                    <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                      <label for="mentor-expertise" class="block text-sm font-medium text-slate-700 mb-1">
                        Areas of expertise <span class="text-rose-500">*</span>
                      </label>
                      <input id="mentor-expertise" type="text"
                             class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                             placeholder="e.g., AI/ML, Web Dev, Career Guidance">
                      <p id="err-expertise" class="text-xs text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div>
                      <label for="mentor-years" class="block text-sm font-medium text-slate-700 mb-1">
                        Years of experience <span class="text-rose-500">*</span>
                      </label>
                      <input id="mentor-years" type="number" min="0"
                             class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                             placeholder="e.g., 4">
                      <p id="err-years" class="text-xs text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div>
                      <label for="mentor-mode" class="block text-sm font-medium text-slate-700 mb-1">
                        Preferred mode <span class="text-rose-500">*</span>
                      </label>
                      <select id="mentor-mode"
                              class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm">
                        <option value="">Select</option>
                        <option>Online</option>
                        <option>On-campus</option>
                        <option>Both</option>
                      </select>
                      <p id="err-mode" class="text-xs text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div class="col-span-2">
                      <label for="mentor-availability" class="block text-sm font-medium text-slate-700 mb-1">
                        Availability <span class="text-rose-500">*</span>
                      </label>
                      <input id="mentor-availability" type="text"
                             class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                             placeholder="e.g., 2 hrs/week, Sat mornings">
                      <p id="err-availability" class="text-xs text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div class="col-span-2">
                      <label for="mentor-linkedin" class="block text-sm font-medium text-slate-700 mb-1">
                        LinkedIn / Portfolio (optional)
                      </label>
                      <input id="mentor-linkedin" type="url"
                             class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                             placeholder="https://www.linkedin.com/in/yourprofile">
                      <p id="err-linkedin" class="text-xs text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div class="col-span-2">
                      <label for="mentor-bio" class="block text-sm font-medium text-slate-700 mb-1">
                        Short mentoring bio (optional)
                      </label>
                      <textarea id="mentor-bio" rows="2"
                                class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                                placeholder="Tell students how you can help…"></textarea>
                    </div>

                    <div class="col-span-2">
                      <label class="inline-flex items-start gap-2 text-sm">
                        <input id="mentor-coc" type="checkbox" class="mt-1 accent-indigo-600">
                        <span>I agree to the mentorship code of conduct <span class="text-rose-500">*</span></span>
                      </label>
                      <p id="err-coc" class="text-xs text-rose-600 mt-1 hidden"></p>
                    </div>
                    </div>
                  </div>
                </div>
              </section>

              <!-- Common fields -->
              <div>
                <label for="dob" class="block text-sm font-medium text-slate-700 mb-1">Date of Birth</label>
                <input type="date" id="dob" name="dob"
                  class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                />
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="location" class="block text-sm font-medium text-slate-700 mb-1">Location</label>
                  <input type="text" id="location" name="location"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="e.g., Solan, HP"
                  />
                </div>
                <div>
                  <label for="phone-number" class="block text-sm font-medium text-slate-700 mb-1">Phone Number</label>
                  <input type="text" id="phone-number" name="phone-number"
                    class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                    placeholder="e.g., +91 98765 43210"
                  />
                </div>
              </div>
              <div>
                <label for="bio" class="block text-sm font-medium text-slate-700 mb-1">Your Bio (Optional)</label>
                <textarea id="bio" name="bio" rows="2"
                  class="w-full border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm"
                  placeholder="e.g., your interests, hobbies, clubs, etc."
                ></textarea>
              </div>
            </div>
          </div>
        </section>

        <!-- Step 4: Join Community -->
        <section id="step-4" class="step-panel step-hidden flex flex-col justify-center h-full" aria-labelledby="community-title">
          <div>
            <h2 id="community-title" class="text-2xl font-bold text-slate-900 mb-2 text-center">Join Your Community</h2>
            <p id="community-subtitle" class="text-slate-500 text-sm mb-6 text-center">
              Connect with coursemates, join societies, and find campus groups.
            </p>
            <div id="community-list" class="space-y-3"></div>
          </div>
        </section>


      </div>
    </main>

    <!-- Footer Navigation -->
    <footer class="flex items-center pt-4">
      <button
        id="back-btn"
        class="text-sm font-semibold text-slate-600 py-3 px-6 rounded-lg hover:bg-slate-100 transition-colors invisible"
        type="button"
      >
        Back
      </button>
      <button
        id="continue-btn"
        class="ml-auto text-sm font-semibold text-white bg-indigo-600 py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors shadow-sm"
        type="button"
      >
        Continue
      </button>
    </footer>
  </div>

  <!-- Your JS -->
  <script src="{{ asset('js/onboarding.js') }}" defer></script>
</body>
</html>
