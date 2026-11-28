<!-- Hide entire header on mobile across the app -->
<div class="d-none d-lg-block">
<!-- Top Header -->
<div class="top-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-4 mb-3 mb-md-0">
                <a href="{{ url('/') }}" class="brand-logo" style="gap: 0;">
                    <img src="{{ $site['logo_url'] }}" alt="Scrap Daddy Logo" style="height: 60px;">
                </a>
            </div>
            <div
                class="col-lg-4 ms-auto text-lg-end d-none d-custom-flex justify-content-lg-end justify-content-center align-items-center gap-3">
                <div class="header-actions" id="desktopAuthActions">
                    <a href="{{ url('/customer/login') }}" class="btn btn-header-outline"><i class="fa-regular fa-user me-1"></i>
                        Login</a>
                    <a href="{{ url('/customer/register') }}" class="btn btn-create-account"><i
                            class="fa-solid fa-user-plus me-1"></i> Register</a>
                </div>
                <div class="header-actions d-none" id="desktopUserActions">
                    <a href="{{ url('/customer/notifications') }}" class="hdr-bell" aria-label="Notifications"><i class="fa-regular fa-bell"></i><span class="hdr-bell-badge d-none" data-bell-badge>0</span></a>
                    <a href="{{ route('customer.home') }}" class="btn btn-header-outline"><i class="fa-solid fa-gauge-high me-1"></i>
                        Dashboard</a>
                    <button onclick="logoutCustomer()" class="btn btn-create-account bg-danger border-danger"><i
                            class="fa-solid fa-right-from-bracket me-1"></i> Logout</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Secondary Nav -->
<nav class="navbar navbar-expand-custom secondary-nav py-2">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- Mobile Logo (Left Side) -->
        <a href="{{ url('/') }}" class="brand-logo d-lg-none me-2" style="text-decoration: none;">
            <img src="{{ $site['logo_url'] }}" alt="Scrap Daddy Logo" style="height: 38px; object-fit: contain;">
        </a>


        <div id="userLocationMobile" class="px-3 py-1 d-none ms-auto"
             style="cursor: pointer; align-items: center; gap: 8px; font-weight: 600; color: var(--primary-blue); background: rgba(27,94,32,0.05); border-radius: 20px;">
            <i class="fa-solid fa-location-dot"></i>
            <span id="locationTextMobile"
                  style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Detecting
                location...</span>
        </div>

        <style>
            .navbar-toggler {
                display: none !important;
            }
        </style>
        <div class="collapse navbar-collapse justify-content-between align-items-center mt-3 mt-custom-0"
            id="secondaryNavContent">

            <!-- Left: Location Badge & Navigation Links -->
            <div class="d-flex flex-column flex-custom-row align-items-start align-items-custom-center gap-4">
                <div id="userLocation" class="px-3 py-1 d-none d-custom-inline-flex"
                    style="cursor: pointer; align-items: center; gap: 8px; font-weight: 600; color: var(--primary-blue); background: rgba(27,94,32,0.05); border-radius: 20px;">
                    <i class="fa-solid fa-location-dot"></i>
                    <span id="locationText"
                        style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Detecting
                        location...</span>
                </div>

                <div class="nav-links d-flex flex-column flex-custom-row align-items-start align-items-custom-center gap-3 gap-custom-0"
                    style="margin-left: 0; padding-left: 15px;">
                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ route('categories.explore') }}">All Categories</a>
                    <a href="{{ route('site.services') }}">Our Services</a>
                    <a href="{{ route('site.about') }}">About Us</a>
                    <a href="{{ route('site.faqs') }}">FAQs</a>
                    <a href="{{ route('blog.index') }}">Blog</a>
                    <a href="{{ route('site.contact') }}">Contact</a>
                </div>
            </div>

            <!-- Right: Contact Info -->
            <div
                class="nav-contact-info d-flex flex-column flex-custom-row gap-3 gap-custom-4 text-nowrap mt-4 mt-custom-0">
                @if($site['toll_free'] ?: $site['phone'])
                <span><i class="fa-solid fa-phone-volume"></i> {{ $site['toll_free'] ?: $site['phone'] }}</span>
                @endif
                @if($site['email'])
                <span><i class="fa-regular fa-envelope"></i> {{ $site['email'] }}</span>
                @endif
            </div>

            <!-- Mobile Auth Buttons -->
            <div class="d-custom-none mt-4 pb-2">
                <div class="d-flex flex-column gap-3" id="mobileAuthActions">
                    <a href="{{ url('/customer/login') }}" class="btn btn-header-outline w-100 text-center"><i
                            class="fa-regular fa-user me-1"></i> Login</a>
                    <a href="{{ url('/customer/register') }}" class="btn btn-create-account w-100 text-center"><i
                            class="fa-solid fa-user-plus me-1"></i> Register</a>
                </div>
                <div class="d-flex flex-column gap-3 d-none" id="mobileUserActions">
                    <a href="{{ url('/customer/notifications') }}" class="btn btn-header-outline w-100 text-center"><i class="fa-regular fa-bell me-1"></i> Notifications <span class="hdr-bell-badge hdr-bell-inline d-none" data-bell-badge>0</span></a>
                    <a href="{{ route('customer.home') }}" class="btn btn-header-outline w-100 text-center"><i
                            class="fa-solid fa-gauge-high me-1"></i> Dashboard</a>
                    <button onclick="logoutCustomer()"
                        class="btn btn-create-account w-100 text-center bg-danger border-danger"><i
                            class="fa-solid fa-right-from-bracket me-1"></i> Logout</button>
                </div>
            </div>

        </div>
    </div>
</nav>

<!-- Auth State Script -->
<style>
    .hdr-bell { position: relative; width: 42px; height: 42px; border-radius: 50%; border: 1.5px solid #cfe5d2; background: #fff; color: #2b7a3d; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-size: 1.05rem; }
    .hdr-bell:hover { background: #eef7ef; color: #2b7a3d; }
    .hdr-bell-badge { position: absolute; top: -4px; right: -4px; min-width: 19px; height: 19px; padding: 0 5px; border-radius: 999px; background: #e5484d; color: #fff; font-size: .68rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; border: 2px solid #fff; }
    .hdr-bell-inline { position: static; display: inline-flex; margin-left: 6px; border: 0; }
</style>
<script>
    // red badge on the bell: how many notifications are unread (refreshes every minute)
    (function () {
        function paint(n) { document.querySelectorAll('[data-bell-badge]').forEach(function (b) { b.textContent = n > 99 ? '99+' : n; b.classList.toggle('d-none', !(n > 0)); }); }
        window.sdSetBadge = paint;
        function load() {
            var t = localStorage.getItem('auth_token'); if (!t) return;
            fetch("{{ url('/api/customer/notifications/unread-count') }}", { method: 'POST', headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + t } })
                .then(function (r) { return r.json(); }).then(function (d) {
                    if (!d || d.status !== 1) return;
                    var n = d.data.unread_count || 0, prev = parseInt(sessionStorage.getItem('sd_unread') || '-1', 10);
                    paint(n);
                    // a new notification arrived since the last check: play the notification sound (browsers may block it until the page was clicked once)
                    if (prev >= 0 && n > prev) { try { new Audio("{{ asset('sounds/notification.mp3') }}").play().catch(function () {}); } catch (e) {} }
                    sessionStorage.setItem('sd_unread', n);
                }).catch(function () {});
        }
        document.addEventListener('DOMContentLoaded', load);
        setInterval(load, 60000);
    })();
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const token = localStorage.getItem('auth_token');
        const desktopAuth = document.getElementById('desktopAuthActions');
        const desktopUser = document.getElementById('desktopUserActions');
        const mobileAuth = document.getElementById('mobileAuthActions');
        const mobileUser = document.getElementById('mobileUserActions');

        if (token) {
            // User is logged in
            if (desktopAuth) {
                desktopAuth.classList.add('d-none');
                desktopAuth.classList.remove('d-flex');
            }
            if (desktopUser) {
                desktopUser.classList.remove('d-none');
                // if it needs flex, add it here, but it doesn't have d-flex initially
            }
            if (mobileAuth) {
                mobileAuth.classList.add('d-none');
                mobileAuth.classList.remove('d-flex');
            }
            if (mobileUser) {
                mobileUser.classList.remove('d-none');
                mobileUser.classList.add('d-flex');
            }
        }
    });

    function logoutCustomer() {
        confirmLogout(doLogoutCustomer);
    }

    async function doLogoutCustomer() {
        const token = localStorage.getItem('auth_token');
        if (token) {
            try {
                await fetch("{{ url('/api/customer/logout') }}", {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });
            } catch (e) {
                console.error('Logout error:', e);
            }
        }
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user_data');
        window.location.href = "{{ url('/customer/logout-web') }}";
    }
</script>
@include('partials.logout-confirm')
