# Generate Dummy Images for SAA Connect
$avatars = @(
    @{initials="SJ"; name="Sarah Johnson"; color="#DC143C"},
    @{initials="MC"; name="Michael Chen"; color="#B91C1C"},
    @{initials="AR"; name="Alex Rodriguez"; color="#EF4444"},
    @{initials="EW"; name="Emily Watson"; color="#DC2626"},
    @{initials="JP"; name="James Park"; color="#991B1B"},
    @{initials="LC"; name="Lisa Chen"; color="#7F1D1D"},
    @{initials="DT"; name="David Thompson"; color="#DC143C"},
    @{initials="MG"; name="Maria Garcia"; color="#B91C1C"},
    @{initials="RK"; name="Ryan Kumar"; color="#EF4444"},
    @{initials="NK"; name="Nina Patel"; color="#DC2626"},
    @{initials="JS"; name="John Smith"; color="#991B1B"},
    @{initials="AP"; name="Aisha Patel"; color="#7F1D1D"},
    @{initials="BL"; name="Brian Lee"; color="#DC143C"},
    @{initials="SC"; name="Sophie Clark"; color="#B91C1C"},
    @{initials="MH"; name="Mark Harrison"; color="#EF4444"},
    @{initials="TW"; name="Taylor Wilson"; color="#DC2626"},
    @{initials="KM"; name="Kevin Miller"; color="#991B1B"},
    @{initials="RM"; name="Rosa Martinez"; color="#7F1D1D"},
    @{initials="CJ"; name="Chris Johnson"; color="#DC143C"},
    @{initials="AL"; name="Amy Lin"; color="#B91C1C"}
)

# Generate Avatar SVGs
for ($i = 0; $i -lt $avatars.Count; $i++) {
    $avatar = $avatars[$i]
    $svgContent = @"
<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg">
  <circle cx="50" cy="50" r="50" fill="$($avatar.color)"/>
  <text x="50" y="60" font-family="Arial" font-size="36" fill="white" text-anchor="middle">$($avatar.initials)</text>
</svg>
"@
    Set-Content -Path "public/images/avatars/avatar-$($i+1).svg" -Value $svgContent
}

# Generate Post Images
$postTypes = @(
    @{type="campus"; color="#DC143C"; text="Campus Life"},
    @{type="study"; color="#B91C1C"; text="Study Group"},
    @{type="project"; color="#EF4444"; text="Project Demo"},
    @{type="graduation"; color="#DC2626"; text="Graduation"},
    @{type="internship"; color="#991B1B"; text="Internship"},
    @{type="workshop"; color="#7F1D1D"; text="Workshop"},
    @{type="event"; color="#DC143C"; text="College Event"},
    @{type="sports"; color="#B91C1C"; text="Sports Meet"},
    @{type="library"; color="#EF4444"; text="Library Study"},
    @{type="lab"; color="#DC2626"; text="Lab Work"},
    @{type="presentation"; color="#991B1B"; text="Presentation"},
    @{type="hackathon"; color="#7F1D1D"; text="Hackathon"},
    @{type="club"; color="#DC143C"; text="Club Meeting"},
    @{type="alumni"; color="#B91C1C"; text="Alumni Meet"},
    @{type="career"; color="#EF4444"; text="Career Fair"},
    @{type="tech"; color="#DC2626"; text="Tech Talk"},
    @{type="startup"; color="#991B1B"; text="Startup Pitch"},
    @{type="research"; color="#7F1D1D"; text="Research Work"},
    @{type="coding"; color="#DC143C"; text="Coding Session"},
    @{type="networking"; color="#B91C1C"; text="Networking Event"}
)

for ($i = 0; $i -lt $postTypes.Count; $i++) {
    $post = $postTypes[$i]
    $svgContent = @"
<svg width="600" height="400" xmlns="http://www.w3.org/2000/svg">
  <rect width="600" height="400" fill="$($post.color)"/>
  <rect x="50" y="50" width="500" height="300" fill="white" opacity="0.1"/>
  <text x="300" y="220" font-family="Arial" font-size="32" fill="white" text-anchor="middle" font-weight="bold">$($post.text)</text>
  <text x="300" y="260" font-family="Arial" font-size="16" fill="white" text-anchor="middle" opacity="0.8">SAA Connect • College Life</text>
</svg>
"@
    Set-Content -Path "public/images/posts/post-$($i+1).svg" -Value $svgContent
}

Write-Host "Generated $($avatars.Count) avatar images and $($postTypes.Count) post images successfully!"
