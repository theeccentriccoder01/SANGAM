<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Profile</title>
    <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="{{ asset('css/profile/edit.css') }}" rel="stylesheet">
        <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body>
    @include('components.social.header')

    <div class="dashboard-container">
        <main class="main-layout">
            <!-- Left Sidebar -->
            <aside class="left-sidebar">
                @include('components.social.left-nav')
            </aside>

            <!-- Center Content (spans center+right columns) -->
            <section class="center-feed" style="grid-column: span 2;">
                <div class="post-card hover-lift" style="padding:0; overflow:hidden;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-bottom:1px solid var(--border-light); background:#fff;">
                        <h3 style="margin:0; font-family: var(--font-ui, 'Sansation', ui-sans-serif);">Edit Profile</h3>
                        <a href="{{ route('profile.show') }}" class="action-pill" style="text-decoration:none;">Back to Profile</a>
                    </div>



            {{-- Display validation errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <h6><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h6>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <!-- Profile Edit Form -->
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="compact-grid">
                            <div class="form-group">
                                <label for="name">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group" style="grid-column:1/-1;">
                                <label for="bio">Bio</label>
                                <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="3" maxlength="500" placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                                @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Maximum 500 characters</small>
                            </div>
                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth</label>
                                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}">
                                @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>Other</option>
                                    <option value="prefer_not_to_say" {{ old('gender', $user->gender) === 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group" style="grid-column:1/-1;">
                                <label for="profile_picture">Profile Picture</label>
                                <input type="file" class="form-control-file @error('profile_picture') is-invalid @enderror" id="profile_picture" name="profile_picture" accept="image/*">
                                @error('profile_picture')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Max size: 5MB. Formats: JPG, PNG, GIF, WEBP</small>
                                <div class="mt-2" id="new-avatar-preview" style="display:none;">
                                    <div style="width:64px;height:64px;border-radius:9999px;overflow:hidden;border:3px solid #E93434;">
                                        <img id="new-avatar-img" src="" alt="Selected preview" style="width:100%;height:100%;object-fit:cover;">
                                    </div>
                                    <small class="text-muted">Selected image preview (not saved yet).</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact & Location -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Contact & Location</h5>
                    </div>
                    <div class="card-body">
                        <div class="compact-grid">
                            <div class="form-group">
                                <label for="phone_number">Phone Number</label>
                                <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}">
                                @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $user->location) }}" placeholder="City, Country">
                                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="current_city">Current City</label>
                                <input type="text" class="form-control @error('current_city') is-invalid @enderror" id="current_city" name="current_city" value="{{ old('current_city', $user->current_city) }}">
                                @error('current_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media Links -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Social Media Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="compact-grid">
                            <div class="form-group" style="grid-column:1/-1;">
                                <label for="website">Website</label>
                                <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $user->website) }}" placeholder="https://yourwebsite.com">
                                @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="linkedin_url">LinkedIn</label>
                                <input type="url" class="form-control @error('linkedin_url') is-invalid @enderror" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $user->linkedin_url) }}" placeholder="https://linkedin.com/in/yourprofile">
                                @error('linkedin_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="github_url">GitHub</label>
                                <input type="url" class="form-control @error('github_url') is-invalid @enderror" id="github_url" name="github_url" value="{{ old('github_url', $user->github_url) }}" placeholder="https://github.com/yourusername">
                                @error('github_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="twitter_url">Twitter</label>
                                <input type="url" class="form-control @error('twitter_url') is-invalid @enderror" id="twitter_url" name="twitter_url" value="{{ old('twitter_url', $user->twitter_url) }}" placeholder="https://twitter.com/yourusername">
                                @error('twitter_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academics (role-aware) -->
                @php
                    $role = $user->user_type;
                    $departments = ['CSE','Mechanical','Civil','Electrical','Electronics','Management','Biotechnology','Pharmacy','Legal Studies','Hospitality','Agriculture','Mathematics','Physics','Chemistry','Environmental Sciences'];
                    $degrees = ['B.Tech','B.Sc','BBA','B.Com','BA','BCA','M.Tech','M.Sc','MBA','M.Com','MA','MCA','PhD','Diploma','Certificate'];
                    $fields = ['Computer Science','Information Technology','Mechanical Engineering','Electrical Engineering','Civil Engineering','Biotechnology','Microbiology','Data Science','AI & ML','Business Administration','Finance','Marketing','Human Resources','Physics','Chemistry','Mathematics','Law'];
                    $years = range(date('Y')+10, 1990); // descending
                    $studyYears = ['1','2','3','4','5'];
                    $cgpaScale = ['10','9','8','7','6'];
                @endphp
                <div class="card mb-4" id="academics-section">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Academics</h5>
                        <span class="badge bg-light text-dark" style="font-size:11px;font-weight:500;">Role based</span>
                    </div>
                    <div class="card-body">
                        <div class="compact-grid">
                            <div class="form-group">
                                <label for="degree">Degree</label>
                                <select id="degree" name="degree" class="form-control @error('degree') is-invalid @enderror">
                                    <option value="">Select Degree</option>
                                    @foreach($degrees as $d)
                                        <option value="{{ $d }}" {{ old('degree', $user->degree) === $d ? 'selected' : '' }}>{{ $d }}</option>
                                    @endforeach
                                </select>
                                @error('degree')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="field_of_study">Field of Study</label>
                                <select id="field_of_study" name="field_of_study" class="form-control @error('field_of_study') is-invalid @enderror">
                                    <option value="">Select Field</option>
                                    @foreach($fields as $f)
                                        <option value="{{ $f }}" {{ old('field_of_study', $user->field_of_study) === $f ? 'selected' : '' }}>{{ $f }}</option>
                                    @endforeach
                                </select>
                                @error('field_of_study')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="department">Department</label>
                                <select id="department" name="department" class="form-control @error('department') is-invalid @enderror">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dep)
                                        <option value="{{ $dep }}" {{ old('department', $user->department) === $dep ? 'selected' : '' }}>{{ $dep }}</option>
                                    @endforeach
                                </select>
                                @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="graduation_year">Graduation Year</label>
                                <select id="graduation_year" name="graduation_year" class="form-control @error('graduation_year') is-invalid @enderror">
                                    <option value="">Year</option>
                                    @foreach($years as $y)
                                        <option value="{{ $y }}" {{ old('graduation_year', $user->graduation_year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                                @error('graduation_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="year_of_study">Year of Study</label>
                                <select id="year_of_study" name="year_of_study" class="form-control">
                                    <option value="">Select</option>
                                    @foreach($studyYears as $sy)
                                        <option value="{{ $sy }}" {{ old('year_of_study', $user->year_of_study) == $sy ? 'selected' : '' }}>{{ $sy }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if($role === 'student')
                                <div class="form-group">
                                    <label for="current_course">Current Course</label>
                                    <select id="current_course" name="current_course" class="form-control">
                                        <option value="">Select Course</option>
                                        @foreach($degrees as $d)
                                            <option value="{{ $d }}" {{ old('current_course', $user->current_course) === $d ? 'selected' : '' }}>{{ $d }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="cgpa">CGPA</label>
                                    <input type="text" id="cgpa" name="cgpa" class="form-control" value="{{ old('cgpa', $user->cgpa) }}" placeholder="e.g. 8.2">
                                </div>
                                <div class="form-group">
                                    <label for="specialization">Specialization</label>
                                    <select id="specialization" name="specialization" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($fields as $f)
                                            <option value="{{ $f }}" {{ old('specialization', $user->specialization) === $f ? 'selected' : '' }}>{{ $f }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            @if($role === 'faculty')
                                <div class="form-group" style="grid-column:1/-1;">
                                    <label for="subjects_teaching">Subjects Teaching</label>
                                    <input type="text" id="subjects_teaching" name="subjects_teaching" class="form-control" value="{{ old('subjects_teaching', $user->subjects_teaching) }}" placeholder="Comma separated">
                                </div>
                                <div class="form-group">
                                    <label for="research_areas">Research Areas</label>
                                    <select id="research_areas" name="research_areas" class="form-control">
                                        <option value="">Select</option>
                                        @foreach(['AI','ML','Data Mining','Robotics','Cloud Computing','IoT','Cyber Security','Bioinformatics'] as $area)
                                            <option value="{{ $area }}" {{ old('research_areas', $user->research_areas) === $area ? 'selected' : '' }}>{{ $area }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="publications">Publications</label>
                                    <input type="text" id="publications" name="publications" class="form-control" value="{{ old('publications', $user->publications) }}" placeholder="Count or summary">
                                </div>
                                <div class="form-group">
                                    <label for="administrative_roles">Administrative Roles</label>
                                    <input type="text" id="administrative_roles" name="administrative_roles" class="form-control" value="{{ old('administrative_roles', $user->administrative_roles) }}" placeholder="e.g. HoD, Coordinator">
                                </div>
                            @endif
                            @if($role === 'alumni')
                                <div class="form-group">
                                    <label for="current_job_title">Current Job Title</label>
                                    <input type="text" id="current_job_title" name="current_job_title" class="form-control" value="{{ old('current_job_title', $user->current_job_title) }}" placeholder="e.g. Software Engineer">
                                </div>
                                <div class="form-group">
                                    <label for="current_company">Current Company</label>
                                    <input type="text" id="current_company" name="current_company" class="form-control" value="{{ old('current_company', $user->current_company) }}" placeholder="Company name">
                                </div>
                            @endif
                        </div>
                        <small class="text-muted">Only fields relevant to your role are shown.</small>
                    </div>
                </div>

                <!-- Privacy Settings -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Privacy Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="compact-grid">
                            <div class="form-group" style="grid-column:1/-1;">
                                <label for="profile_visibility">Profile Visibility</label>
                                <select class="form-control @error('profile_visibility') is-invalid @enderror" id="profile_visibility" name="profile_visibility" required>
                                    <option value="public" {{ old('profile_visibility', $user->profile_visibility) === 'public' ? 'selected' : '' }}>Public - Anyone can view your profile</option>
                                    <option value="friends" {{ old('profile_visibility', $user->profile_visibility) === 'friends' ? 'selected' : '' }}>Friends Only - Only your connections can view</option>
                                    <option value="private" {{ old('profile_visibility', $user->profile_visibility) === 'private' ? 'selected' : '' }}>Private - Only you can view your profile</option>
                                </select>
                                @error('profile_visibility')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label class="mb-1" for="email_notifications">Email Notifications</label>
                                <div class="form-check" style="padding-left:0;">
                                    <input type="checkbox" class="form-check-input" id="email_notifications" name="email_notifications" value="1" {{ old('email_notifications', $user->email_notifications) ? 'checked' : '' }} style="margin-right:6px;">
                                    <span style="font-size:12px;color:#555;">Receive updates via email</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="mb-1" for="push_notifications">Push Notifications</label>
                                <div class="form-check" style="padding-left:0;">
                                    <input type="checkbox" class="form-check-input" id="push_notifications" name="push_notifications" value="1" {{ old('push_notifications', $user->push_notifications) ? 'checked' : '' }} style="margin-right:6px;">
                                    <span style="font-size:12px;color:#555;">Receive in-app alerts</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card">
                    <div class="card-body text-center">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </div>
                </div>
            </form>

            <!-- Password Change Form -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Change Password</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="compact-grid">
                            <div class="form-group" style="grid-column:1/-1;">
                                <label for="current_password">Current Password</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Must contain uppercase, lowercase, number, and symbol</small>
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation">Confirm New Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning mt-2"><i class="fas fa-key"></i> Change Password</button>
                    </form>
                </div>
            </div>
                </div>
            </section>
        </main>
    </div>
    <script>lucide.createIcons();</script>
    <script src="{{ asset('js/profile/edit.js') }}"></script>
</html>
