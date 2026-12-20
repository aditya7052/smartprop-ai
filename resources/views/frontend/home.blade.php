<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SmartProp AI | Find Your Dream Home</title>
    <!-- Bootstrap 5.3 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-navy: #0f172a;
            --brand-amber: #f59e0b;
            --brand-amber-hover: #d97706;
        }
        body { background-color: #f8fafc; font-family: system-ui, -apple-system, sans-serif; }
        .navbar-brand-custom { background-color: var(--brand-navy); }
        .btn-amber { background-color: var(--brand-amber); color: #0f172a; font-weight: 600; border: none; }
        .btn-amber:hover { background-color: var(--brand-amber-hover); color: #fff; }
        .hero-section {
            background: linear-gradient(rgba(15, 23, 42, 0.78), rgba(15, 23, 42, 0.85)),
                        url('https://unsplash.com') center/cover no-repeat;
            min-height: 520px;
        }
        .property-card { transition: transform 0.25s ease, box-shadow 0.25s ease; border: none; border-radius: 14px; overflow: hidden; }
        .property-card:hover { transform: translateY(-6px); box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12) !important; }
        .property-img { height: 220px; object-fit: cover; }
        .feature-icon-box { width: 56px; height: 56px; background: rgba(245, 158, 11, 0.15); color: #d97706; border-radius: 12px; }
    </style>
</head>
<body>

    <!-- 1. RESPONSIVE NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-brand-custom sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-buildings-fill text-warning"></i>
                <span>SmartProp <span class="text-warning">AI</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="customerNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3 mt-3 mt-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#properties">Properties</a></li>
                    <li class="nav-item"><a class="nav-link" href="#ai-features">AI Assistant</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Book Visit</a></li>
                    <li class="nav-item mt-2 mt-lg-0">
                        <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-speedometer2 me-1"></i> Agent Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION + SEARCH FILTER BAR -->
    <header class="hero-section d-flex align-items-center text-white py-5">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row justify-content-center text-center mb-4">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3 fw-semibold">
                        <i class="bi bi-stars me-1"></i> AI-Powered Real Estate Discovery
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Find Verified Homes Faster With Smart Automation</h1>
                    <p class="lead text-light opacity-75 mb-0">
                        Browse curated apartments & builder floors or chat with our 24/7 Telegram AI Advisor for instant matches.
                    </p>
                </div>
            </div>

            <!-- Responsive Search Box -->
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="card border-0 shadow-lg p-3 p-md-4 rounded-4">
                        <form action="{{ route('home') }}#properties" method="GET" class="row g-3 align-items-end">
                            <div class="col-12 col-md-4">
                                <label class="form-label text-dark fw-semibold small mb-1">
                                    <i class="bi bi-geo-alt text-warning me-1"></i>Location / Sector
                                </label>
                                <input type="text" name="location" value="{{ request('location') }}"
                                       class="form-control form-control-lg fs-6" placeholder="e.g., Dwarka Sector 12">
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label text-dark fw-semibold small mb-1">
                                    <i class="bi bi-door-open text-warning me-1"></i>Configuration
                                </label>
                                <select name="bhk" class="form-select form-select-lg fs-6">
                                    <option value="">Any BHK</option>
                                    <option value="1" {{ request('bhk') == '1' ? 'selected' : '' }}>1 BHK</option>
                                    <option value="2" {{ request('bhk') == '2' ? 'selected' : '' }}>2 BHK</option>
                                    <option value="3" {{ request('bhk') == '3' ? 'selected' : '' }}>3 BHK</option>
                                    <option value="4" {{ request('bhk') == '4' ? 'selected' : '' }}>4+ BHK</option>
                                </select>
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label text-dark fw-semibold small mb-1">
                                    <i class="bi bi-currency-rupee text-warning me-1"></i>Max Budget
                                </label>
                                <select name="max_price" class="form-select form-select-lg fs-6">
                                    <option value="">No Limit</option>
                                    <option value="10000000" {{ request('max_price') == '10000000' ? 'selected' : '' }}>Up to ₹1 Cr</option>
                                    <option value="15000000" {{ request('max_price') == '15000000' ? 'selected' : '' }}>Up to ₹1.5 Cr</option>
                                    <option value="25000000" {{ request('max_price') == '25000000' ? 'selected' : '' }}>Up to ₹2.5 Cr</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-2 d-grid">
                                <button type="submit" class="btn btn-amber btn-lg fs-6 py-2">
                                    <i class="bi bi-search me-1"></i> Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- 3. FEATURED PROPERTIES GRID -->
<section id="properties" class="py-5" style="background-color: #f1f5f9;">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="text-uppercase fw-bold text-warning small">Verified Listings</span>
                <h2 class="fw-bold text-dark mb-1">Featured Properties</h2>
                <p class="text-muted mb-0">Handpicked homes synced directly from our live inventory.</p>
            </div>
            @if(request()->anyFilled(['location', 'bhk', 'max_price']))
                <a href="{{ route('home') }}#properties" class="btn btn-sm btn-dark rounded-pill px-3">
                    <i class="bi bi-x-circle me-1"></i> Clear Filters
                </a>
            @endif
        </div>

        @php
            $cardColors = ['#1e293b', '#0f172a', '#334155'];
        @endphp

        <div class="row g-4">
            @forelse($properties as $index => $property)
                @php
                    if ($property->price >= 10000000) {
                        $formattedPrice = '₹' . number_format($property->price / 10000000, 2) . ' Cr';
                    } elseif ($property->price >= 100000) {
                        $formattedPrice = '₹' . number_format($property->price / 100000, 2) . ' Lac';
                    } else {
                        $formattedPrice = '₹' . number_format($property->price);
                    }
                @endphp

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden property-card">
                        <!-- Visual Header Banner (Never Breaks Offline) -->
                        <div class="position-relative d-flex align-items-center justify-content-center text-white"
                             style="height: 210px; background: linear-gradient(135deg, {{ $cardColors[$index % 3] }}, #0284c7);">

                            <div class="text-center opacity-75">
                                <i class="bi bi-building display-3 d-block mb-1"></i>
                                <small class="text-uppercase tracking-wide">{{ $property->bhk }} BHK Residence</small>
                            </div>

                            <div class="position-absolute top-0 start-0 w-100 p-3 d-flex justify-content-between align-items-center">
                                <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">
                                    <i class="bi bi-patch-check-fill me-1"></i> Available
                                </span>
                                <span class="badge bg-dark bg-opacity-75 px-3 py-2 rounded-pill">
                                    {{ $property->bhk }} BHK
                                </span>
                            </div>

                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-white text-dark fs-6 fw-bold px-3 py-2 rounded-3 shadow">
                                    {{ $formattedPrice }}
                                </span>
                            </div>
                        </div>

                        <!-- Clean Card Body -->
                        <div class="card-body p-4 d-flex flex-column">
                            <small class="text-warning fw-semibold mb-1">
                                <i class="bi bi-geo-alt-fill me-1"></i>{{ $property->location }}
                            </small>

                            <h5 class="card-title fw-bold text-dark mb-2">{{ $property->title }}</h5>

                            <p class="card-text text-muted small mb-3 flex-grow-1">
                                {{ Str::limit($property->description ?? 'Modern residence with prime metro connectivity, covered parking, and 24/7 gated security.', 95) }}
                            </p>

                            <div class="d-flex justify-content-between bg-light rounded-3 p-2 px-3 mb-3 small text-secondary">
                                <span><i class="bi bi-door-closed text-dark me-1"></i> {{ $property->bhk }} Beds</span>
                                <span><i class="bi bi-shield-check text-dark me-1"></i> Gated</span>
                                <span><i class="bi bi-building-check text-dark me-1"></i> Ready</span>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="#contact" class="btn btn-amber flex-grow-1 rounded-3 py-2">
                                    <i class="bi bi-calendar2-week me-1"></i> Schedule Visit
                                </a>
                                <a href="#ai-features" class="btn btn-outline-dark rounded-3 py-2 px-3" title="Ask AI Bot">
                                    <i class="bi bi-robot"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 text-center py-5">
                        <div class="card-body">
                            <i class="bi bi-house-slash display-4 text-muted mb-3 d-block"></i>
                            <h5 class="fw-bold">No matching properties found</h5>
                            <p class="text-muted small mb-3">Try adjusting your budget or location filter.</p>
                            <a href="{{ route('home') }}#properties" class="btn btn-amber px-4 rounded-pill">Show All Properties</a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $properties->links('pagination::bootstrap-5') }}
        </div>
    </div>
</section>


    <!-- 4. AI ASSISTANT SHOWCASE -->
    <section id="ai-features" class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-6">
                    <span class="badge bg-warning bg-opacity-25 text-dark px-3 py-2 rounded-pill mb-2 fw-semibold">
                        <i class="bi bi-robot me-1"></i> 24/7 Smart Automation
                    </span>
                    <h2 class="fw-bold mb-3">Chat With Our Telegram AI Property Bot</h2>
                    <p class="text-muted mb-4">
                        Don't wait hours for an agent callback. Message our automated assistant with your budget and preferred sector to get instant recommendations and book site visits in seconds.
                    </p>

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="feature-icon-box d-flex align-items-center justify-content-center">
                            <i class="bi bi-lightning-charge-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Instant Inventory Matching</h6>
                            <p class="text-muted small mb-0">Queries live MySQL listings based on your exact BHK and price range.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="feature-icon-box d-flex align-items-center justify-content-center">
                            <i class="bi bi-calendar-check-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Automated Visit Scheduling</h6>
                            <p class="text-muted small mb-0">Pick a date in chat and receive instant confirmation.</p>
                        </div>
                    </div>

                    <a href="#contact" class="btn btn-amber px-4 py-2">
                        <i class="bi bi-telegram me-2"></i>Connect With AI Assistant
                    </a>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow rounded-4 bg-light p-4">
                        <div class="d-flex align-items-center gap-2 border-bottom pb-3 mb-3">
                            <span class="badge bg-success rounded-circle p-2"><i class="bi bi-robot"></i></span>
                            <div>
                                <h6 class="mb-0 fw-bold">SmartProp AI Bot</h6>
                                <small class="text-success">Online &bull; Replies Instantly</small>
                            </div>
                        </div>
                        <div class="bg-white p-3 rounded-3 shadow-sm mb-3 ms-auto" style="max-width: 80%;">
                            <small class="text-muted d-block mb-1">Buyer</small>
                            <p class="mb-0 small">Hi! Looking for a 2 BHK flat in Dwarka under 1.5 Cr.</p>
                        </div>
                        <div class="p-3 rounded-3 text-white" style="background-color: #0f172a; max-width: 85%;">
                            <small class="text-warning d-block mb-1">SmartProp AI</small>
                            <p class="mb-0 small">I found <strong>Modern 2 BHK Builder Floor</strong> in Dwarka Sector 6 for <strong>₹1.15 Cr</strong>. Would you like to book a site visit this Sunday?</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. LEAD CAPTURE & CONTACT SECTION -->
    <section id="contact" class="py-5">
        <div class="container">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-12 col-lg-5 text-white p-4 p-md-5 d-flex flex-column justify-content-between" style="background-color: #0f172a;">
                        <div>
                            <h3 class="fw-bold mb-3">Request Instant Callback</h3>
                            <p class="text-light opacity-75 small mb-4">
                                Drop your requirements and our automated system will send matching floor plans and schedule your visit.
                            </p>
                        </div>
                        <div class="small">
                            <p class="mb-2"><i class="bi bi-telephone-fill text-warning me-2"></i> +91 98765 43210</p>
                            <p class="mb-0"><i class="bi bi-geo-alt-fill text-warning me-2"></i> Dwarka, New Delhi</p>
                        </div>
                    </div>

                    <div class="col-12 col-lg-7 bg-white p-4 p-md-5">
                        <form action="{{ route('home.inquire') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Rahul Sharma" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small">Phone / WhatsApp Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="+91 98XXXXXXXX" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small">Preferred Location</label>
                                <input type="text" name="location" class="form-control" placeholder="e.g., Dwarka Sector 12">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small">Budget (INR)</label>
                                <input type="number" name="budget" class="form-control" placeholder="e.g., 15000000">
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-amber w-100 py-2">
                                    <i class="bi bi-send-fill me-2"></i>Get Matching Properties
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. FOOTER -->
    <footer class="text-white py-4" style="background-color: #0f172a;">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <p class="mb-0 text-light opacity-75">&copy; {{ date('Y') }} <strong>SmartProp AI</strong>. Built with Laravel &amp; Bootstrap 5.</p>
            <a href="{{ route('admin.properties.index') }}" class="text-warning text-decoration-none">Admin Dashboard</a>
        </div>
    </footer>


<!-- FLOATING WEB CHAT WIDGET -->
<div class="position-fixed bottom-0 end-0 p-3 p-md-4" style="z-index: 1050;">
    <!-- Chat Window (Hidden by default) -->
    <div id="aiChatWindow" class="card border-0 shadow-lg rounded-4 mb-3 d-none" style="width: 340px; max-width: 90vw;">
        <div class="card-header text-white d-flex justify-content-between align-items-center py-3 rounded-top-4" style="background-color: #0f172a;">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-robot text-warning fs-5"></i>
                <div>
                    <h6 class="mb-0 fw-bold small">SmartProp AI Advisor</h6>
                    <small class="text-success" style="font-size: 0.72rem;">&bull; Online Now</small>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white btn-sm" onclick="toggleAiChat()"></button>
        </div>

        <div id="aiChatMessages" class="card-body bg-light overflow-auto p-3" style="height: 300px;">
            <div class="bg-white p-2 px-3 rounded-3 shadow-sm mb-2 small" style="max-width: 85%;">
                Hi! Looking for a home in Dwarka or nearby? Tell me your BHK &amp; budget, and I'll find matches or book a visit!
            </div>
        </div>

        <div class="card-footer bg-white p-2 border-top">
            <form id="aiChatForm" class="d-flex gap-2">
                <input type="text" id="aiChatInput" class="form-control form-control-sm" placeholder="Ask about 2 BHK, prices..." required>
                <button type="submit" id="aiChatSendBtn" class="btn btn-amber btn-sm px-3">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Floating Toggle Button -->
    <div class="text-end">
        <button onclick="toggleAiChat()" class="btn btn-amber rounded-pill shadow-lg px-4 py-3 fw-bold">
            <i class="bi bi-chat-dots-fill me-2"></i>Chat With AI
        </button>
    </div>
</div>

<script>
    function toggleAiChat() {
        document.getElementById('aiChatWindow').classList.toggle('d-none');
    }

    document.getElementById('aiChatForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const input = document.getElementById('aiChatInput');
        const box   = document.getElementById('aiChatMessages');
        const btn   = document.getElementById('aiChatSendBtn');
        const text  = input.value.trim();
        if (!text) return;

        // Append user message
        box.innerHTML += `<div class="text-white p-2 px-3 rounded-3 mb-2 ms-auto small" style="background-color:#0f172a; max-width:85%;">${text}</div>`;
        input.value = '';
        btn.disabled = true;
        box.scrollTop = box.scrollHeight;

        try {
            const res = await fetch("{{ route('home.chat') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ message: text })
            });
            const data = await res.json();
            box.innerHTML += `<div class="bg-white p-2 px-3 rounded-3 shadow-sm mb-2 small" style="max-width:85%;">${data.reply.replace(/\n/g, '<br>')}</div>`;
        } catch (err) {
            box.innerHTML += `<div class="text-danger small mb-2">Error connecting to AI. Please try again.</div>`;
        } finally {
            btn.disabled = false;
            box.scrollTop = box.scrollHeight;
        }
    });
</script>

    <!-- Paste your working Bootstrap 5.3.3 JS Bundle CDN link here -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

</body>
</html>
