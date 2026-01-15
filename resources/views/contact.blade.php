<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Panawagan Alang Kay…</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    html { scroll-behavior: smooth; }
    body {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #f1f5f9;
        position: relative;
        overflow-x: hidden;
    }

    /* Animated background (decorative) */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 20% 50%, rgba(59,130,246,0.06) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(139,92,246,0.05) 0%, transparent 50%),
                    radial-gradient(circle at 40% 20%, rgba(236,72,153,0.04) 0%, transparent 50%);
        pointer-events: none; /* don't block pointer events */
        z-index: 0;
    }

    /* NAVBAR */
    .navbar {
        backdrop-filter: blur(6px);
        background: rgba(255,255,255,0.95) !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.08);
        transition: all 0.25s ease;
        z-index: 1030;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.25rem;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .nav-link {
        position: relative;
        transition: all 0.2s ease;
        font-weight: 500;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 50%;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        transition: width .25s ease, transform .25s ease;
        transform: translateX(-50%);
    }

    .nav-link:hover::after,
    .nav-link.active::after {
        width: 60%;
    }

    .nav-link.active {
        color: #3b82f6 !important;
        font-weight: 700;
    }

    /* CONTACT CARD */
    .contact-card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.28);
        transform: translateY(20px);
        opacity: 0;
        transition: all 0.7s ease;
        background: linear-gradient(145deg, #0f172a, #111827);
        color: #f1f5f9;
        border: 1px solid rgba(255,255,255,0.03);
        position: relative;
        overflow: hidden;
    }

    .contact-card.visible {
        transform: translateY(0);
        opacity: 1;
    }

    .contact-card::before {
        /* decorative overlay should not capture pointer events */
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(59,130,246,0.03), rgba(139,92,246,0.03));
        pointer-events: none;
        z-index: 0;
    }

    .contact-header {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: white;
        padding: 1.6rem 1.5rem;
        text-transform: uppercase;
        letter-spacing: 1.4px;
        position: relative;
        overflow: visible;
        z-index: 1;
    }

    /* ensure pseudo-element does not block inputs */
    .contact-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        animation: pulse 4s ease-in-out infinite;
        pointer-events: none; /* <-- critical fix */
        z-index: 0;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.45; }
        50% { transform: scale(1.06); opacity: 0.75; }
    }

    .card-body { position: relative; z-index: 2; } /* ensure inputs are above decoration */

    .form-label { color: #cbd5e1; margin-bottom: .5rem; font-weight: 600; }
    .form-control {
        border-radius: 10px;
        transition: all .25s ease;
        background: #ffffff;
        color: #0f172a;
        border: 2px solid transparent;
        padding: .65rem .9rem;
        z-index: 3;
        position: relative;
    }
    .form-control:focus {
        box-shadow: 0 0 0 6px rgba(59,130,246,0.12);
        border-color: #3b82f6;
        background: white;
        outline: none;
    }

    .btn-primary {
        border-radius: 10px;
        padding: .6rem 1.8rem;
        background: linear-gradient(135deg,#3b82f6,#8b5cf6);
        border: none;
        font-weight: 700;
    }

    main { flex: 1; z-index: 1; }

    section {
        padding: 5rem 0;
        opacity: 0;
        transform: translateY(32px);
        transition: all .7s cubic-bezier(.2,.8,.2,1);
        position: relative;
    }
    section.visible { opacity: 1; transform: translateY(0); }
    section h1, section h2 { color: #f8fafc; font-weight: 800; }

    /* STORY CARDS */
    .story-card {
        border-radius: 14px;
        padding: 1.8rem;
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 10px 30px rgba(2,6,23,0.25);
        transition: transform .3s ease, box-shadow .3s ease;
        cursor: pointer;
    }
    .story-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(2,6,23,0.35); }

    /* SECTION BACKGROUNDS */
    #stories { background: rgba(255,255,255,0.03); }
    #about   { background: rgba(255,255,255,0.02); }
    #contact { background: rgba(255,255,255,0.03); }

    /* ALERT */
    .alert-success { background: linear-gradient(135deg,#10b981,#059669); color: white; border: none; }

    /* form error message styling */
    .invalid-feedback.d-block { display: block; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        #home h1 { font-size: 2rem; }
        section { padding: 3rem 0; }
    }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#home">Panawagan Alang Kay…</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#stories">Stories</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- MAIN -->
<main class="container">

    <!-- HOME -->
    <section id="home" class="text-center">
        <h1 class="display-4">Welcome to Panawagan Alang Kay…</h1>
        <p>Share your untold stories here....</p>
        <p>A platform for sharing your voice and stories.</p>
    </section>

    <!-- STORIES -->
    <section id="stories">
        <div class="text-center mb-5">
            <h2>Stories</h2>
        </div>

        <div class="row g-4" id="storiesContainer">
            <div class="col-md-6 col-lg-4">
                <div class="story-card">
                    <h5>The Unforgiven</h5>
                    <p>We endure things for the sake of friendship but little do they know, that endurance already mixed up with anger.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="story-card">
                    <h5>!Favorite Child</h5>
                    <p>Being the blacksheep of the family has never been easy. Take all the blame or receive a punishment.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="story-card">
                    <h5>Psychopath</h5>
                    <p>I am different. I am unique. I am a psychopath.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="text-center">
        <h2>About</h2>
        <p class="mx-auto" style="max-width:700px; color:#cbd5e1;">Panawagan Alang Kay… is a community voice platform designed to empower stories. We celebrate voices, big or small, and provide a safe space for everyone to share their experiences.</p>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card contact-card">
                <div class="contact-header text-center">
                    <h2 class="mb-0">Panawagan Alang Kay…</h2>
                    <small style="color: rgba(255,255,255,0.9);">Send us your story anytime</small>
                </div>

                <div class="card-body p-4">
                    <div id="formAlert" aria-live="polite"></div>

                    <form id="contactForm" method="POST" action="{{ url('/contact') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input name="name" id="contactName" class="form-control" value="{{ old('name') }}" required placeholder="Enter your name" autocomplete="name" />
                            <div class="invalid-feedback d-block" data-error-for="name" style="display:none"></div>
                            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email To:</label>
                            <input name="email" id="contactEmail" type="email" class="form-control" value="{{ old('email') }}" required placeholder="your.email@example.com" autocomplete="email" />
                            <div class="invalid-feedback d-block" data-error-for="email" style="display:none"></div>
                            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tell us your story here....</label>
                            <textarea name="message" id="contactMessage" class="form-control" rows="5" required placeholder="Share your story or message...">{{ old('message') }}</textarea>
                            <div class="invalid-feedback d-block" data-error-for="message" style="display:none"></div>
                            @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
                            <div class="mt-2">
                                <small class="text-muted" style="color:#94a3b8;">Character count: <span id="charCount">0</span></small>
                            </div>
                        </div>

                        <div class="text-end">
                            <button id="contactSubmit" class="btn btn-primary" type="submit">
                                <span id="submitLabel">Send Message</span>
                                <span id="submitSpinner" class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true" style="display:none;"></span>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer class="py-4">
    <div class="container text-center">
        <small style="color:#9ca3af;">© 2026 Panawagan Alang Kay… • A Community Voice Platform</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* -------------------------
   Helpers & element refs
   ------------------------- */
const sectionEls = Array.from(document.querySelectorAll('section'));
const contactCardEls = Array.from(document.querySelectorAll('.contact-card'));
const navLinks = Array.from(document.querySelectorAll('.navbar-nav .nav-link'));
const navbarCollapseEl = document.getElementById('mainNav');

const contactForm = document.getElementById('contactForm');
const submitBtn = document.getElementById('contactSubmit');
const submitLabel = document.getElementById('submitLabel');
const submitSpinner = document.getElementById('submitSpinner');
const formAlert = document.getElementById('formAlert');

/* -------------------------
   Intersection observer: reveal sections/cards
   ------------------------- */
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('visible');
    });
}, { threshold: 0.18 });

sectionEls.forEach(s => revealObserver.observe(s));
contactCardEls.forEach(c => revealObserver.observe(c));

/* -------------------------
   Active nav highlight on scroll
   ------------------------- */
function updateActiveNavOnScroll() {
    const offset = 150; // when to consider a section active
    const scrollPos = window.scrollY + offset;

    // find the section currently in view (last section where top <= scrollPos)
    let current = sectionEls[0];
    for (const s of sectionEls) {
        if (s.offsetTop <= scrollPos) current = s;
    }

    // update nav links
    navLinks.forEach(link => {
        const href = link.getAttribute('href') || '';
        if (href === `#${current.id}`) {
            link.classList.add('active');
            link.classList.add('fw-bold');
            link.setAttribute('aria-current', 'true');
        } else {
            link.classList.remove('active', 'fw-bold');
            link.removeAttribute('aria-current');
        }
    });
}

window.addEventListener('scroll', updateActiveNavOnScroll);
window.addEventListener('load', updateActiveNavOnScroll);
window.addEventListener('resize', updateActiveNavOnScroll);

/* -------------------------
   Smooth scroll + immediate active on click + close mobile menu
   ------------------------- */
navLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        const href = this.getAttribute('href') || '';
        if (href.startsWith('#')) {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            // set active immediately
            navLinks.forEach(l => l.classList.remove('active', 'fw-bold'));
            this.classList.add('active', 'fw-bold');
            this.setAttribute('aria-current', 'true');
        }

        // close mobile menu if open (Bootstrap 5)
        const bsCollapse = bootstrap.Collapse.getOrCreateInstance(navbarCollapseEl);
        if (bsCollapse && window.getComputedStyle(document.querySelector('.navbar-toggler')).display !== 'none') {
            bsCollapse.hide();
        }
    });
});

/* -------------------------
Character counter for textarea
   ------------------------- */
const messageTextarea = document.getElementById('contactMessage');
const charCount = document.getElementById('charCount');
if (messageTextarea && charCount) {
    charCount.textContent = messageTextarea.value.length;
    messageTextarea.addEventListener('input', function () {
        charCount.textContent = this.value.length;
    });
}

/* -------------------------
Simple client-side validation feedback helpers
   ------------------------- */
function clearErrors() {
    // hide global alert
    formAlert.innerHTML = '';
    // remove per-field errors
    contactForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    contactForm.querySelectorAll('[data-error-for]').forEach(el => {
        el.style.display = 'none';
        el.textContent = '';
    });
}

function showErrors(errors) {
    // errors expected in the shape: { fieldName: ["error 1", "error 2"] }
    clearErrors();
    if (!errors || typeof errors !== 'object') return;

    Object.keys(errors).forEach(field => {
        const messages = errors[field];
        const input = contactForm.querySelector(`[name="${field}"]`);
        const container = contactForm.querySelector(`[data-error-for="${field}"]`);
        if (input) input.classList.add('is-invalid');
        if (container) {
            container.style.display = 'block';
            container.textContent = Array.isArray(messages) ? messages.join(' ') : String(messages);
        }
    });

    // show a small top-level message
    formAlert.innerHTML = `<div class="alert alert-danger" role="alert">Please fill up all the required fields.</div>`;
}

/* -------------------------
Success / failure UI
   ------------------------- */
function showSuccess(message) {
    clearErrors();
    formAlert.innerHTML = `<div class="alert alert-success" role="alert">${message}</div>`;
}

function showFailure(message) {
    formAlert.innerHTML = `<div class="alert alert-danger" role="alert">${message}</div>`;
}

/* -------------------------
AJAX form submission (prevents full page reload)
   ------------------------- */
if (contactForm) {
    contactForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        clearErrors();

        // basic client-side required checks before sending
        const name = contactForm.querySelector('[name="name"]').value.trim();
        const email = contactForm.querySelector('[name="email"]').value.trim();
        const message = contactForm.querySelector('[name="message"]').value.trim();

        const clientErrors = {};
        if (!name) clientErrors.name = ['Name is required.'];
        if (!email) clientErrors.email = ['Email is required.'];
        if (!message) clientErrors.message = ['Message is required.'];

        if (Object.keys(clientErrors).length) {
            showErrors(clientErrors);
            return;
        }

        // disable UI
        submitBtn.disabled = true;
        submitSpinner.style.display = 'inline-block';

        // prepare form data
        const formData = new FormData(contactForm);

        // CSRF token (from hidden input)
        const csrfTokenInput = contactForm.querySelector('input[name="_token"]');
        const csrfToken = csrfTokenInput ? csrfTokenInput.value : null;

        try {
            const resp = await fetch(contactForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken || '',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            // If validation error (Laravel returns 422 JSON)
            if (resp.status === 422) {
                const data = await resp.json().catch(() => null);
                if (data && data.errors) {
                    showErrors(data.errors);
                } else {
                    showFailure('Validation failed. Please check your input.');
                }
                return;
            }

            // successful JSON response expected
            const contentType = resp.headers.get('Content-Type') || '';
            if (resp.ok && contentType.includes('application/json')) {
                const data = await resp.json().catch(() => ({}));
                const messageText = data.message || data.status || 'Message sent successfully.';
                showSuccess(messageText);
                contactForm.reset();
                charCount.textContent = '0';
            } else if (resp.ok) {
                // server returned something non-JSON (HTML redirect), treat as success
                showSuccess('Message sent successfully.');
                contactForm.reset();
                charCount.textContent = '0';
            } else {
                // other HTTP error
                let text = await resp.text().catch(() => null);
                showFailure('Failed to send message. ' + (text ? '' : 'Please try again later.'));
            }
        } catch (err) {
            console.error(err);
            showFailure('Network error. Please check your connection and try again.');
        } finally {
            submitBtn.disabled = false;
            submitSpinner.style.display = 'none';
        }
    });
}

/* -------------------------
Simple client-side validation interactions
   ------------------------- */
['contactName','contactEmail','contactMessage'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('blur', () => {
        if (el.value && el.value.trim() !== '') {
            el.classList.add('is-valid');
            el.classList.remove('is-invalid');
        } else {
            el.classList.add('is-invalid');
            el.classList.remove('is-valid');
        }
    });
    el.addEventListener('focus', () => {
        el.classList.remove('is-invalid','is-valid');
    });
});
</script>
</body>
</html>
