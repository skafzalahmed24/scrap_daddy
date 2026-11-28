@extends('layouts.app')

@section('title', 'Notifications - Scrap Daddy')

@push('styles')
    @include('partials.customer.styles')
    <style>
        .nt-wrap { max-width: 760px; margin: 0 auto; }
        .nt-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
        .nt-head h3 { margin: 0; font-weight: 800; }
        .nt-readall { border: 1px solid #cfe5d2; background: #fff; color: #2b7a3d; font-weight: 700; border-radius: 999px; padding: 8px 18px; font-size: .88rem; }
        .nt-readall:disabled { opacity: .5; }
        .nt-item { display: flex; gap: 14px; align-items: flex-start; background: #fff; border: 1px solid #e8efe8; border-radius: 18px; padding: 14px 16px; margin-bottom: 10px; cursor: pointer; text-decoration: none; color: inherit; position: relative; transition: background .15s; }
        .nt-item:hover { background: #f8fcf8; color: inherit; }
        .nt-item.unread { background: #f1f9f2; border-color: #cfe5d2; }
        .nt-item.unread::after { content: ''; position: absolute; top: 16px; right: 16px; width: 10px; height: 10px; border-radius: 50%; background: #e5484d; }
        .nt-ic { flex: 0 0 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.05rem; background: #eef7ef; color: #2b7a3d; }
        .nt-ic.c-red { background: #fdecec; color: #d92d20; } .nt-ic.c-blue { background: #e8f1ff; color: #2b6cb0; } .nt-ic.c-gold { background: #fff4dc; color: #b7791f; }
        .nt-item h6 { margin: 0 0 3px; font-weight: 700; color: #1d2939; padding-right: 22px; }
        .nt-item p { margin: 0; color: #667085; font-size: .88rem; line-height: 1.4; }
        .nt-item small { color: #98a2b3; font-size: .75rem; display: block; margin-top: 5px; }
        .nt-empty { text-align: center; padding: 56px 16px; color: #98a2b3; }
        .nt-empty i { font-size: 2.6rem; color: #cfe5d2; margin-bottom: 12px; display: block; }
    </style>
@endpush

@section('content')
<div class="container py-4">
    <div class="nt-wrap">
        <div class="nt-head">
            <h3>Notifications</h3>
            <button type="button" class="nt-readall" id="ntReadAll" disabled><i class="fa-solid fa-check-double me-1"></i> Mark all as read</button>
        </div>
        <div id="ntList"><div class="nt-empty"><i class="fa-regular fa-bell"></i>Loading...</div></div>
        <div class="text-center mt-3"><button type="button" class="nt-readall" id="ntMore" style="display:none;">Load more</button></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const API = "{{ url('/api/customer') }}";
        const ORDER_URL = "{{ url('/customer/order') }}";
        const token = localStorage.getItem('auth_token');
        const list = document.getElementById('ntList'), readAll = document.getElementById('ntReadAll');
        const esc = t => String(t == null ? '' : t).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const call = (path, body) => fetch(API + path, { method: 'POST', headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token }, body: JSON.stringify(body || {}) }).then(r => r.json());
        if (!token) { window.location.href = "{{ url('/customer/login') }}"; return; }

        // icon + colour per kind of notification
        function look(type) {
            if (type.indexOf('payment') === 0) return ['fa-indian-rupee-sign', 'c-gold'];
            return ({ order_booked: ['fa-clipboard-check', ''], order_accepted: ['fa-circle-check', ''], order_assigned: ['fa-truck', 'c-blue'],
                      order_completed: ['fa-flag-checkered', ''], order_cancelled: ['fa-ban', 'c-red'], order_rejected: ['fa-ban', 'c-red'] })[type] || ['fa-bell', ''];
        }
        function render(items, unread) {
            if (window.sdSetBadge) window.sdSetBadge(unread);
            readAll.disabled = !(unread > 0);
            if (!items.length) { list.innerHTML = '<div class="nt-empty"><i class="fa-regular fa-bell"></i>No notifications yet.<br>We will tell you here when your pickup is confirmed, assigned or paid.</div>'; return; }
            list.innerHTML = items.map(n => {
                const [ic, col] = look(n.type || '');
                return `<a class="nt-item ${n.is_read ? '' : 'unread'}" href="${n.order_id ? ORDER_URL + '/' + n.order_id : '#'}" data-id="${n.id}">
                    <span class="nt-ic ${col}"><i class="fa-solid ${ic}"></i></span>
                    <div><h6>${esc(n.title)}</h6><p>${esc(n.body)}</p><small>${esc(n.time_ago || '')}</small></div></a>`;
            }).join('');
        }
        let items = [], total = 0;
        const PAGE = 20;
        const more = document.getElementById('ntMore');
        function load(append) {
            call('/notifications', { min: append ? items.length : 0, max: PAGE }).then(d => {
                if (d && d.status === 1) {
                    items = append ? items.concat(d.data.notifications || []) : (d.data.notifications || []);
                    total = d.data.count || items.length;
                    render(items, d.data.unread_count || 0);
                    more.style.display = items.length < total ? 'inline-block' : 'none';
                }
                else list.innerHTML = '<div class="nt-empty"><i class="fa-regular fa-bell"></i>Could not load notifications. Please try again.</div>';
            }).catch(() => { list.innerHTML = '<div class="nt-empty"><i class="fa-regular fa-bell"></i>Could not load notifications. Please try again.</div>'; });
        }
        // tapping one: mark it read, then open that order
        list.addEventListener('click', function (e) {
            const a = e.target.closest('.nt-item'); if (!a) return;
            const href = a.getAttribute('href');
            e.preventDefault();
            call('/notifications/read', { id: +a.dataset.id }).finally(() => { if (href && href !== '#') window.location.href = href; else load(false); });
        });
        readAll.addEventListener('click', function () { call('/notifications/read-all').then(() => load(false)); });
        more.addEventListener('click', function () { load(true); });
        load(false);
    })();
</script>
@endpush
