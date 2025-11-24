// Add some interactivity
document.querySelectorAll('.request-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const card = this.closest('.mentor-card');
        const mentorName = card.querySelector('.mentor-name').textContent;
        const programTitle = card.querySelector('.program-title').textContent;

        this.textContent = 'Request Sent!';
        this.style.background = '#10b981';
        this.disabled = true;

        setTimeout(() => {
            alert(`Your mentorship request for "${programTitle}" with ${mentorName} has been submitted!`);
        }, 500);
    });
});

// Combined filter: applies selects + search
const selectFaculty = document.getElementById('faculty');
const selectType = document.getElementById('type');
const selectTopic = document.getElementById('topic');
const selectAvailability = document.getElementById('availability');

function filterCards() {
    const q = searchInput.value;
    const faculty = selectFaculty.value;
    const type = selectType.value;
    const topic = selectTopic.value;
    const availability = selectAvailability.value;

    document.querySelectorAll('.mentor-card').forEach(card => {
        const matchesSearch = matchesCard(card, q);
        const matchesFaculty = !faculty || (card.dataset.faculty === faculty);
        const matchesType = !type || (card.dataset.type === type);
        const matchesTopic = !topic || (card.dataset.topic === topic);
        const matchesAvailability = !availability || (card.dataset.availability === availability);

        const show = matchesSearch && matchesFaculty && matchesType && matchesTopic && matchesAvailability;
        card.style.display = show ? '' : 'none';
    });
}

// Wire selects to filtering
[selectFaculty, selectType, selectTopic, selectAvailability].forEach(sel => {
    sel.addEventListener('change', filterCards);
});

// Search functionality: filter mentor cards by program title, mentor name, or tags
const searchInput = document.getElementById('mentor-search');
function normalize(text) {
    return text.toLowerCase().trim();
}

function matchesCard(card, query) {
    if (!query) return true;
    const title = card.querySelector('.program-title')?.textContent || '';
    const name = card.querySelector('.mentor-name')?.textContent || '';
    const tags = Array.from(card.querySelectorAll('.tag')).map(t => t.textContent).join(' ');
    const hay = `${title} ${name} ${tags}`;
    return normalize(hay).includes(normalize(query));
}

searchInput.addEventListener('input', filterCards);

// 'Become a Mentor' modal behavior (open popup showing the full application form)
const becomeBtn = document.getElementById('become-mentor');
// create modal elements
const backdrop = document.createElement('div');
backdrop.className = 'modal-backdrop';
backdrop.innerHTML = `
            <div class="modal" role="dialog" aria-modal="true">
                <h3 class="text-lg font-semibold">Become a Mentor</h3>
                <p class="text-sm text-slate-500">Share your knowledge, guide careers, and make a meaningful impact on the SANGAM community.</p>

                <form id="modal-mentor-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Your Expertise</label>
                        <input type="text" id="modal-expertise-input" class="w-full border border-slate-300 rounded-md shadow-sm p-2.5 text-sm mt-2" placeholder="Type a skill and press Enter">
                        <div id="modal-expertise-tags" class="mt-3 flex flex-wrap gap-2"></div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Mentoring Preferences</label>
                        <div class="mt-2 grid-2">
                            <label class="checkbox-wrap"><input id="modal-career-advice" type="checkbox"><span>Career & Industry Advice</span></label>
                            <label class="checkbox-wrap"><input id="modal-skill-development" type="checkbox"><span>Specific Skill Development</span></label>
                            <label class="checkbox-wrap"><input id="modal-project-guidance" type="checkbox"><span>Project Guidance</span></label>
                            <label class="checkbox-wrap"><input id="modal-networking" type="checkbox"><span>Networking & Introductions</span></label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Availability</label>
                        <div class="mt-2 grid-2">
                            <select id="modal-mentees-count" class="border rounded-md p-2">
                                <option>1 Mentee</option>
                                <option selected>2-3 Mentees</option>
                                <option>4-5 Mentees</option>
                                <option>5+ Mentees</option>
                            </select>
                            <select id="modal-commitment" class="border rounded-md p-2">
                                <option>1-2 hours per month</option>
                                <option selected>3-4 hours per month</option>
                                <option>5+ hours per month</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Why do you want to be a mentor?</label>
                        <textarea id="modal-motivation" rows="4" class="w-full border border-slate-300 rounded-md p-2.5 text-sm mt-2" placeholder="A short statement for your profile"></textarea>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn-secondary" id="mentor-cancel">Cancel</button>
                        <button type="submit" class="btn-primary" id="mentor-submit">Submit Application</button>
                    </div>
                </form>
            </div>
        `;
document.body.appendChild(backdrop);

function openModal() { backdrop.style.display = 'flex'; const input = backdrop.querySelector('#modal-expertise-input'); if (input) input.focus(); }
function closeModal() { backdrop.style.display = 'none'; }

becomeBtn.addEventListener('click', (e) => { e.preventDefault(); openModal(); });

// modal interactions
backdrop.addEventListener('click', (e) => { if (e.target === backdrop) closeModal(); });
// Cancel button closes modal
backdrop.addEventListener('click', function (e) {
    if (e.target && e.target.id === 'mentor-cancel') {
        closeModal();
    }
});

// Expertise tags inside modal
const modalExpertiseInput = () => backdrop.querySelector('#modal-expertise-input');
const modalExpertiseTags = () => backdrop.querySelector('#modal-expertise-tags');
const modalForm = () => backdrop.querySelector('#modal-mentor-form');

// initialize tag handling when modal opens (set once)
let modalExpertiseSet = new Set();
function createModalTag(skill) {
    const tag = document.createElement('div');
    tag.className = 'tag bg-indigo-100 text-indigo-700 text-sm font-medium px-3 py-1 rounded-full flex items-center';
    const tagText = document.createElement('span'); tagText.textContent = skill;
    const removeBtn = document.createElement('button'); removeBtn.className = 'ml-2 text-indigo-500 hover:text-indigo-700 focus:outline-none'; removeBtn.innerHTML = '&times;';
    removeBtn.onclick = function () { modalExpertiseSet.delete(skill.toLowerCase()); const container = modalExpertiseTags(); if (container && tag.parentNode) container.removeChild(tag); };
    tag.appendChild(tagText); tag.appendChild(removeBtn); return tag;
}

// delegate key handling by listening for focus on modal expertise input when modal displayed
document.addEventListener('keydown', function modalKeyHandler(e) {
    const input = modalExpertiseInput();
    if (!input) return;
    if (document.activeElement === input && e.key === 'Enter') {
        e.preventDefault();
        const skill = input.value.trim();
        if (skill && !modalExpertiseSet.has(skill.toLowerCase())) {
            modalExpertiseSet.add(skill.toLowerCase());
            const tag = createModalTag(skill);
            const container = modalExpertiseTags(); if (container) container.appendChild(tag);
            input.value = '';
        }
    }
});

// form submission inside modal
document.addEventListener('submit', function (e) {
    if (e.target && e.target.id === 'modal-mentor-form') {
        e.preventDefault();
        const name = modalExpertiseInput(); // not required here; we'll just check tags and motivation maybe
        // simple validation: at least one expertise and motivation
        if (modalExpertiseSet.size === 0) { alert('Please add at least one expertise tag.'); return; }
        const motivation = backdrop.querySelector('#modal-motivation').value.trim();
        if (!motivation) { alert('Please add a short motivation statement.'); return; }

        const submitBtn = backdrop.querySelector('#mentor-submit');
        submitBtn.textContent = 'Sending...'; submitBtn.disabled = true;

        setTimeout(() => {
            becomeBtn.textContent = 'Request Submitted'; becomeBtn.disabled = true; becomeBtn.style.opacity = '0.85';
            closeModal(); alert('Thanks! We received your mentor application.');
        }, 900);
    }
});

// Mentor Console: New Program modal open/close and tags normalization
document.addEventListener('DOMContentLoaded', function () {
    const openBtn = document.getElementById('open-create-program');
    const modalBackdrop = document.getElementById('create-program-backdrop');
    const cancelBtn = document.getElementById('cancel-create-program');
    if (openBtn && modalBackdrop) openBtn.addEventListener('click', () => { modalBackdrop.style.display = 'flex'; });
    if (cancelBtn && modalBackdrop) cancelBtn.addEventListener('click', () => { modalBackdrop.style.display = 'none'; });
    if (modalBackdrop) {
        modalBackdrop.addEventListener('click', (e) => { if (e.target === modalBackdrop) modalBackdrop.style.display = 'none'; });
        const form = modalBackdrop.querySelector('form');
        if (form) {
            form.addEventListener('submit', function () {
                const tagInput = form.querySelector('input[name="tags[]"]');
                if (tagInput && tagInput.value && tagInput.value.includes(',')) {
                    const parts = tagInput.value.split(',').map(s => s.trim()).filter(Boolean);
                    tagInput.value = '';
                    parts.forEach(t => {
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden'; hidden.name = 'tags[]'; hidden.value = t; form.appendChild(hidden);
                    });
                }
            });
        }
    }
});
