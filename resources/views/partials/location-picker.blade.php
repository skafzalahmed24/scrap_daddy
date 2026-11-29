{{-- Choose a location: search with a dropdown, "use my current location", the chosen place with its PIN code and whether we pick up there,
     and an enquiry form for PIN codes we do not serve yet. Opens from the location pill in the header. Google through /places/*, OpenStreetMap as backup. --}}
<div class="modal fade" id="sdLocModal" tabindex="-1" aria-labelledby="sdLocTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 22px;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold" id="sdLocTitle">Select location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pt-3">
                <div class="position-relative">
                    <i class="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text" id="sdLocQ" class="form-control ps-5 pe-5" placeholder="Search area, street, landmark" autocomplete="off" style="border-radius: 16px; border: 2px solid #ffb74d; padding-top: 12px; padding-bottom: 12px;">
                    <button type="button" id="sdLocClear" class="btn p-0 border-0 position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="display:none;" aria-label="Clear"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div id="sdLocList" class="sd-loc-list" style="display:none;"></div>

                <button type="button" id="sdLocGps" class="sd-loc-gps">
                    <span class="sd-loc-gps-ic"><i class="fa-solid fa-location-crosshairs"></i></span>
                    <span>Use my current location</span>
                </button>
                <p id="sdLocHint" class="small text-muted mt-2 mb-0">Type at least 3 letters. You can choose any place in India, for example another city.</p>

                <div id="sdLocSel" class="sd-loc-sel" style="display:none;">
                    <div class="d-flex gap-3">
                        <span class="sd-loc-pin"><i class="fa-solid fa-location-dot"></i></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold" id="sdLocSelTitle"></div>
                            <div class="small text-muted" id="sdLocSelAddr"></div>
                        </div>
                    </div>
                    <div id="sdLocStatus" class="sd-loc-status mt-3"></div>
                    <button type="button" id="sdLocReqBtn" class="btn btn-outline-success fw-bold w-100 mt-2" style="display:none; border-radius: 12px;">Request service in this area</button>

                    <form id="sdLocReq" class="mt-3" style="display:none;" novalidate>
                        <div class="small text-muted mb-2">We do not pick up here yet. Leave your details and our team will contact you as soon as service starts.</div>
                        <input type="text" id="sdReqName" class="form-control mb-2" placeholder="Your name" maxlength="120" autocomplete="name">
                        <input type="tel" id="sdReqPhone" class="form-control mb-2" placeholder="Phone number" maxlength="15" inputmode="tel" autocomplete="tel">
                        <input type="text" id="sdReqArea" class="form-control mb-2" placeholder="Area / locality (optional)" maxlength="150">
                        <textarea id="sdReqMsg" class="form-control mb-2" rows="2" placeholder="Anything we should know? (optional)" maxlength="1000"></textarea>
                        <div id="sdReqErr" class="text-danger small mb-2" style="display:none;"></div>
                        <button type="submit" id="sdReqSend" class="btn btn-success fw-bold w-100" style="border-radius: 12px;">Send request</button>
                    </form>
                    <div id="sdReqDone" class="alert alert-success small mt-3 mb-0" style="display:none;"></div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button type="button" id="sdLocOk" class="btn btn-success fw-bold w-100 py-2" style="border-radius: 14px;" disabled>Confirm location</button>
            </div>
        </div>
    </div>
</div>

<style>
    .sd-loc-list { margin-top: 10px; border: 1px solid #e6eae6; border-radius: 16px; overflow: hidden; background: #fff; }
    .sd-loc-list button { display: flex; gap: 12px; align-items: flex-start; width: 100%; text-align: left; border: 0; background: #fff; padding: 12px 14px; border-bottom: 1px solid #eef1ee; }
    .sd-loc-list button:last-child { border-bottom: 0; }
    .sd-loc-list button:hover { background: #f7fbf7; }
    .sd-loc-list i { color: #ff9800; margin-top: 3px; }
    .sd-loc-list b { display: block; font-size: .92rem; color: #14201a; }
    .sd-loc-list small { color: #667085; }
    .sd-loc-note { padding: 14px; color: #667085; font-size: .9rem; }
    .sd-loc-gps { display: flex; align-items: center; gap: 14px; width: 100%; margin-top: 14px; padding: 12px; border: 1px solid #e6eae6; border-radius: 16px; background: #fff; font-weight: 600; color: #14201a; text-align: left; }
    .sd-loc-gps:hover { background: #fafcfa; }
    .sd-loc-gps-ic { width: 44px; height: 44px; border-radius: 12px; background: #fff1da; color: #ff9800; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; }
    .sd-loc-sel { margin-top: 16px; border: 1px solid #e6eae6; border-radius: 18px; background: #fafbfa; padding: 16px; }
    .sd-loc-pin { width: 40px; height: 40px; flex: 0 0 40px; border-radius: 50%; background: #eaf6ea; color: #3D8B4D; display: inline-flex; align-items: center; justify-content: center; }
    .sd-loc-status { border-radius: 10px; padding: 9px 12px; font-size: .86rem; font-weight: 600; }
    .sd-loc-status.ok { background: #e6f5ea; color: #2b7a3d; } .sd-loc-status.no { background: #fdecec; color: #d92d20; } .sd-loc-status.warn { background: #fff4dc; color: #b7791f; } .sd-loc-status.wait { background: #f2f4f2; color: #667085; }
</style>

<script>
    (function () {
        const $ = id => document.getElementById(id);
        const modalEl = $('sdLocModal'); if (!modalEl) return;
        const API = "{{ url('/api/customer') }}", PLACES = "{{ url('/places') }}";
        const KEY = 'sd_location_v2';
        const esc = t => String(t == null ? '' : t).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        let sel = null, timer = null, seq = 0, skip = false, serviceable = null;

        const open = () => { bootstrap.Modal.getOrCreateInstance(modalEl).show(); setTimeout(() => $('sdLocQ').focus(), 300); };
        // the location pills in the header (desktop + phone) and the location box on the phone dashboard open the picker
        ['userLocation', 'userLocationMobile'].forEach(id => { const el = $(id); if (el) { el.style.cursor = 'pointer'; el.addEventListener('click', open); } });
        const box = $('locationTextMobile2'); if (box && box.parentElement && box.parentElement.parentElement) { const w = box.parentElement.parentElement; w.style.cursor = 'pointer'; w.addEventListener('click', open); }

        function post(path, body, auth) {
            const h = { 'Accept': 'application/json', 'Content-Type': 'application/json' };
            const t = localStorage.getItem('auth_token'); if (auth && t) h['Authorization'] = 'Bearer ' + t;
            return fetch(API + path, { method: 'POST', headers: h, body: JSON.stringify(body || {}) }).then(r => r.json());
        }
        const status = (cls, text) => { const s = $('sdLocStatus'); s.className = 'sd-loc-status mt-3 ' + cls; s.textContent = text; };

        function show(place) {
            sel = place; serviceable = null;
            skip = true; $('sdLocQ').value = place.title; $('sdLocClear').style.display = 'block';
            $('sdLocList').style.display = 'none'; $('sdLocHint').style.display = 'none';
            $('sdLocSel').style.display = 'block'; $('sdLocSelTitle').textContent = place.title; $('sdLocSelAddr').textContent = place.address;
            $('sdLocReq').style.display = 'none'; $('sdReqDone').style.display = 'none'; $('sdLocReqBtn').style.display = 'none';
            $('sdLocOk').disabled = false;
            if (!/^[1-9][0-9]{5}$/.test(place.pin || '')) { status('warn', 'PIN code not found for this place. You can continue and enter it when you book.'); return; }
            status('wait', 'Checking pickup service in ' + place.pin + '...');
            post('/check-pincode', { pin_code: place.pin }).then(d => {
                if (!sel || sel.pin !== place.pin) return;
                serviceable = !!(d && d.data && d.data.serviceable);
                if (serviceable) status('ok', 'Pickup service is available in ' + place.pin);
                else { status('no', 'We do not pick up in ' + place.pin + ' yet'); $('sdLocReqBtn').style.display = 'block'; }
            }).catch(() => status('warn', 'Could not check pickup service right now.'));
        }

        // ---- dropdown while typing
        async function suggest(q) {
            try {
                const r = await fetch(PLACES + '/suggest?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } });
                const j = await r.json();
                if (j && j.status === 1 && j.data.length) return j.data.map(x => ({ title: x.display_name.split(',')[0].trim(), sub: x.display_name.split(',').slice(1).join(',').trim(), place_id: x.place_id }));
            } catch (e) {}
            try {   // backup: OpenStreetMap
                const r = await fetch('https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&limit=6&countrycodes=in&q=' + encodeURIComponent(q), { headers: { 'Accept-Language': 'en' } });
                const l = await r.json();
                return (l || []).map(x => ({ title: x.display_name.split(',')[0].trim(), sub: x.display_name.split(',').slice(1).join(',').trim(), full: { title: x.display_name.split(',')[0].trim(), address: x.display_name, pin: String((x.address || {}).postcode || '').replace(/\D/g, '').slice(0, 6) } }));
            } catch (e) { return null; }
        }
        $('sdLocQ').addEventListener('input', function () {
            if (skip) { skip = false; return; }
            clearTimeout(timer); sel = null; $('sdLocOk').disabled = true; $('sdLocSel').style.display = 'none';
            const q = this.value.trim(); $('sdLocClear').style.display = q ? 'block' : 'none';
            const list = $('sdLocList');
            if (q.length < 3) { list.style.display = 'none'; $('sdLocHint').style.display = 'block'; return; }
            $('sdLocHint').style.display = 'none';
            timer = setTimeout(async () => {
                const my = ++seq; list.style.display = 'block'; list.innerHTML = '<div class="sd-loc-note">Searching...</div>';
                const items = await suggest(q); if (my !== seq) return;
                if (!items) { list.innerHTML = '<div class="sd-loc-note">Could not search right now. Check your internet and try again.</div>'; return; }
                if (!items.length) { list.innerHTML = '<div class="sd-loc-note">No places found. Try the area name or a nearby landmark.</div>'; return; }
                list.innerHTML = items.map((p, i) => '<button type="button" data-i="' + i + '"><i class="fa-solid fa-location-dot"></i><span><b>' + esc(p.title) + '</b><small>' + esc(p.sub) + '</small></span></button>').join('');
                list._items = items;
            }, 400);
        });
        $('sdLocList').addEventListener('click', async function (e) {
            const b = e.target.closest('button[data-i]'); if (!b) return;
            const p = this._items[+b.dataset.i];
            if (p.full) return show(p.full);
            this.innerHTML = '<div class="sd-loc-note">Loading...</div>';
            try {
                const r = await fetch(PLACES + '/detail?place_id=' + encodeURIComponent(p.place_id), { headers: { 'Accept': 'application/json' } });
                const j = await r.json();
                if (j && j.status === 1) return show({ title: j.data.display_name.split(',')[0].trim(), address: j.data.display_name, pin: j.data.postcode || '', city: j.data.city || '' });
            } catch (x) {}
            this.innerHTML = '<div class="sd-loc-note">Could not load that place. Please pick another.</div>';
        });
        $('sdLocClear').addEventListener('click', () => { $('sdLocQ').value = ''; $('sdLocQ').dispatchEvent(new Event('input')); $('sdLocQ').focus(); });

        // ---- use my current location
        $('sdLocGps').addEventListener('click', function () {
            if (!('geolocation' in navigator)) { $('sdLocHint').textContent = 'Location is not supported by this browser.'; $('sdLocHint').style.display = 'block'; return; }
            $('sdLocHint').style.display = 'block'; $('sdLocHint').textContent = 'Finding your location...';
            navigator.geolocation.getCurrentPosition(function (pos) {
                fetch(PLACES + '/reverse?lat=' + pos.coords.latitude + '&lon=' + pos.coords.longitude, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json()).then(j => {
                        if (j && j.status === 1) { const a = j.data.display_name; show({ title: a.split(',')[0].trim(), address: a, pin: j.data.postcode || '' }); }
                        else $('sdLocHint').textContent = 'Could not read your address. Please search for it instead.';
                    }).catch(() => { $('sdLocHint').textContent = 'Could not read your address. Please search for it instead.'; });
            }, function (err) {
                $('sdLocHint').textContent = err.code === 1 ? 'Please allow location access in your browser settings, or search for your area.' : 'Your location is not available right now. Please search for your area.';
            }, { enableHighAccuracy: false, timeout: 8000, maximumAge: 300000 });
        });

        // ---- PIN not served: enquiry form
        $('sdLocReqBtn').addEventListener('click', function () {
            let u = null; try { u = JSON.parse(localStorage.getItem('user_data') || 'null'); } catch (e) {}
            if (u) { if (!$('sdReqName').value) $('sdReqName').value = u.full_name || ''; if (!$('sdReqPhone').value) $('sdReqPhone').value = u.phone_number || ''; }
            if (!$('sdReqArea').value && sel) $('sdReqArea').value = sel.title;
            this.style.display = 'none'; $('sdLocReq').style.display = 'block';
        });
        $('sdLocReq').addEventListener('submit', async function (e) {
            e.preventDefault();
            const err = $('sdReqErr'); err.style.display = 'none';
            const fail = m => { err.textContent = m; err.style.display = 'block'; };
            const name = $('sdReqName').value.trim(), phone = $('sdReqPhone').value.trim();
            if (name.length < 2) return fail('Please enter your name.');
            if (!/^[0-9+\-\s]{7,15}$/.test(phone)) return fail('Please enter a valid phone number.');
            const btn = $('sdReqSend'); btn.disabled = true; const label = btn.textContent; btn.textContent = 'Sending...';
            try {
                const d = await post('/service-request', { name, phone, pin_code: sel.pin, area: $('sdReqArea').value.trim(), message: $('sdReqMsg').value.trim() }, true);
                if (d && d.status === 1) { this.style.display = 'none'; $('sdReqDone').textContent = d.message || 'Thank you! We will contact you as soon as service starts.'; $('sdReqDone').style.display = 'block'; }
                else fail((d && d.message) || 'Could not send your request. Please try again.');
            } catch (x) { fail('Network problem. Please try again.'); }
            btn.disabled = false; btn.textContent = label;
        });

        // ---- confirm: remember it (this browser + the customer's profile) and refresh the header / dashboard
        $('sdLocOk').addEventListener('click', async function () {
            if (!sel) return;
            const name = sel.city || sel.title;
            try { localStorage.setItem(KEY, JSON.stringify({ name: name, pin: sel.pin || '', address: sel.address, at: Date.now(), manual: true })); } catch (e) {}
            ['locationText', 'locationTextMobile', 'locationTextMobile2'].forEach(id => { const el = $(id); if (el) el.innerText = name; });
            const token = localStorage.getItem('auth_token');
            if (token) {
                try { await post('/update-profile', { location: sel.address.slice(0, 250), pin_code: /^[1-9][0-9]{5}$/.test(sel.pin || '') ? sel.pin : undefined }, true); } catch (e) {}
            }
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            if (/\/customer\/home\/?$/.test(location.pathname)) location.reload();   // the dashboard re-checks service for the new PIN
        });
    })();
</script>
