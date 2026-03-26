<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: sans-serif; -webkit-user-select: none; user-select: none; }
        .main-container { max-width: 450px; margin: 0 auto; background: #fff; min-height: 100vh; padding-bottom: 90px; }

        .header { padding: 18px 15px 8px; }
        .header h4 { margin: 0; font-weight: 900; border-left: 4px solid #1a237e; padding-left: 10px; }

        .segmented { margin: 10px 15px 12px; background: #f3f5f7; border-radius: 14px; padding: 6px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 6px; }
        .seg-btn { border: none; border-radius: 12px; padding: 10px 8px; font-weight: 900; font-size: 13px; background: transparent; color: #555; }
        .seg-btn.active { background: #1a237e; color: #fff; box-shadow: 0 6px 18px rgba(26,35,126,0.15); }

        .list { padding: 0 15px 15px; }
        .item { background:#fff; border:1px solid #f0f0f0; border-radius: 16px; padding: 12px; margin-bottom: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); }
        .row1 { display:flex; justify-content: space-between; align-items: center; gap: 10px; }
        .title { margin:0; font-weight: 900; font-size: 14px; color:#222; }
        .sub { margin: 3px 0 0; font-size: 12px; color:#666; }
        .amount { font-weight: 900; }
        .badgex { font-size: 11px; font-weight: 900; padding: 6px 10px; border-radius: 999px; border: 1px solid #e9ecef; background:#f8f9fa; color:#333; text-transform: capitalize; }
        .b-pending { background:#fff3cd; border-color:#ffeeba; color:#856404; }
        .b-approved, .b-active { background:#e8fff1; border-color:#b7f5cf; color:#157347; }
        .b-rejected, .b-expired { background:#fde2e2; border-color:#f5b7b7; color:#842029; }

        .loader { padding: 30px 15px; color:#666; text-align:center; }
    </style>
</head>
<body>

<div class="main-container">
    <div class="header">
        <h4>রেকর্ড</h4>
    </div>

    <div class="segmented">
        <button class="seg-btn active" id="tabDeposit">Deposit</button>
        <button class="seg-btn" id="tabWithdraw">Withdraw</button>
        <button class="seg-btn" id="tabInvest">Invest</button>
    </div>

    <div class="list" id="listRoot">
        <div class="loader">Loading...</div>
    </div>
</div>

<?php include 'bottom_nav.php'; ?>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { getFirestore, collection, query, where, onSnapshot } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyBJO5GTT6EuhMMbxY1xsqEIcoCV7cdgg2U",
        authDomain: "test-85293.firebaseapp.com",
        projectId: "test-85293",
        storageBucket: "test-85293.firebasestorage.app",
        messagingSenderId: "461420156014",
        appId: "1:461420156014:web:46208ea61ebe5ff46d827f",
        measurementId: "G-R1RTX0DMTG"
    };

    const app = initializeApp(firebaseConfig);
    const auth = getAuth(app);
    const db = getFirestore(app);

    const listRoot = document.getElementById('listRoot');
    const tabDeposit = document.getElementById('tabDeposit');
    const tabWithdraw = document.getElementById('tabWithdraw');
    const tabInvest = document.getElementById('tabInvest');

    let unsub = null;
    let currentUser = null;
    let activeTab = 'deposit';

    function fmtTk(n) {
        const v = Number(n || 0);
        return `Tk ${v.toFixed(2)}`;
    }

    function fmtTimeAny(x) {
        try {
            if (!x) return '';
            if (typeof x === 'number') return new Date(x).toLocaleString();
            if (x.seconds) return new Date(x.seconds * 1000).toLocaleString();
        } catch (e) {}
        return '';
    }

    function setActiveTab(t) {
        activeTab = t;
        [tabDeposit, tabWithdraw, tabInvest].forEach(b => b.classList.remove('active'));
        if (t === 'deposit') tabDeposit.classList.add('active');
        if (t === 'withdraw') tabWithdraw.classList.add('active');
        if (t === 'invest') tabInvest.classList.add('active');

        subscribe();
    }

    function badgeClass(status) {
        const s = String(status || '').toLowerCase();
        if (s === 'pending') return 'badgex b-pending';
        if (s === 'approved' || s === 'active') return 'badgex b-approved';
        if (s === 'rejected' || s === 'expired') return 'badgex b-rejected';
        return 'badgex';
    }

    function renderEmpty(msg) {
        listRoot.innerHTML = `<div class="loader">${msg}</div>`;
    }

    function renderItems(items, type) {
        if (!items.length) {
            renderEmpty('No record found.');
            return;
        }

        const now = Date.now();
        const sorted = items.slice().sort((a, b) => {
            const aT = Number(a?.createdAt?.seconds ?? 0) || Number(a?.createdAtMs ?? 0) || Number(a?.startAtMs ?? 0) || 0;
            const bT = Number(b?.createdAt?.seconds ?? 0) || Number(b?.createdAtMs ?? 0) || Number(b?.startAtMs ?? 0) || 0;
            return bT - aT;
        });

        let html = '';
        sorted.forEach((x) => {
            if (type === 'deposit') {
                html += `
                    <div class="item">
                        <div class="row1">
                            <div>
                                <p class="title">Deposit</p>
                                <p class="sub">${String(x.method || '')} • ${String(x.trxId || x.id || '')}</p>
                            </div>
                            <div class="text-end">
                                <div class="amount">${fmtTk(x.amount)}</div>
                                <div class="${badgeClass(x.status)}">${String(x.status || '') || '-'}</div>
                            </div>
                        </div>
                        <p class="sub" style="margin-top:8px;">${fmtTimeAny(x.createdAt || x.createdAtMs)}</p>
                    </div>
                `;
            } else if (type === 'withdraw') {
                html += `
                    <div class="item">
                        <div class="row1">
                            <div>
                                <p class="title">Withdraw</p>
                                <p class="sub">${String(x.method || '')} • ${String(x.wallet || '')}</p>
                            </div>
                            <div class="text-end">
                                <div class="amount">${fmtTk(x.amount)}</div>
                                <div class="${badgeClass(x.status)}">${String(x.status || '') || '-'}</div>
                            </div>
                        </div>
                        <p class="sub" style="margin-top:8px;">${fmtTimeAny(x.createdAt || x.createdAtMs)}</p>
                    </div>
                `;
            } else {
                const endAtMs = Number(x.endAtMs || 0);
                const active = (String(x.status || '') === 'active') && endAtMs > now;
                html += `
                    <div class="item">
                        <div class="row1">
                            <div>
                                <p class="title">${String(x.title || 'Investment')}</p>
                                <p class="sub">Validity: ${Number(x.validity || 0)} দিন</p>
                            </div>
                            <div class="text-end">
                                <div class="amount">${fmtTk(x.price)}</div>
                                <div class="${badgeClass(active ? 'active' : 'expired')}">${active ? 'active' : 'expired'}</div>
                            </div>
                        </div>
                        <p class="sub" style="margin-top:8px;">Daily: <b style="color:#198754;">${fmtTk(x.daily_income)}</b></p>
                        <p class="sub">Start: ${fmtTimeAny(x.startAtMs)}${endAtMs ? ` • Expire: ${fmtTimeAny(endAtMs)}` : ''}</p>
                    </div>
                `;
            }
        });

        listRoot.innerHTML = html;
    }

    function subscribe() {
        if (!currentUser) return;
        if (typeof unsub === 'function') { try { unsub(); } catch(e) {} }
        unsub = null;

        renderEmpty('Loading...');

        let qy;
        if (activeTab === 'deposit') {
            qy = query(collection(db, 'deposits'), where('uid', '==', currentUser.uid));
        } else if (activeTab === 'withdraw') {
            qy = query(collection(db, 'withdraw_requests'), where('uid', '==', currentUser.uid));
        } else {
            qy = query(collection(db, 'investments'), where('uid', '==', currentUser.uid));
        }

        unsub = onSnapshot(qy, (snap) => {
            const items = snap.docs.map(d => {
                const data = d.data() || {};
                return { id: d.id, ...data };
            });
            renderItems(items, activeTab);
        }, (err) => {
            console.error('record load failed', err);
            const msg = String(err?.message || 'Load failed.');
            renderEmpty(msg);
        });
    }

    tabDeposit.addEventListener('click', () => setActiveTab('deposit'));
    tabWithdraw.addEventListener('click', () => setActiveTab('withdraw'));
    tabInvest.addEventListener('click', () => setActiveTab('invest'));

    onAuthStateChanged(auth, (u) => {
        if (!u) {
            window.location.href = 'auth.php';
            return;
        }
        currentUser = u;
        subscribe();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
