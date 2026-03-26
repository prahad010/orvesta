<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Income</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: sans-serif; -webkit-user-select: none; user-select: none; }
        .main-container { max-width: 450px; margin: 0 auto; background: #fff; min-height: 100vh; padding-bottom: 90px; }

        .header { padding: 18px 15px 5px; }
        .header h4 { margin: 0; font-weight: 900; border-left: 4px solid #1a237e; padding-left: 10px; }

        .summary-card { margin: 12px 15px; padding: 16px; border-radius: 16px; background: linear-gradient(135deg, #1a237e, #2b58e1); color: #fff; box-shadow: 0 8px 20px rgba(26, 35, 126, 0.15); }
        .summary-card .label { opacity: 0.9; font-weight: 700; font-size: 13px; }
        .summary-card .value { font-size: 26px; font-weight: 900; margin-top: 4px; }

        .list-title { padding: 10px 15px 0; font-weight: 900; color: #333; }

        .inv-card { background:#fff; border:1px solid #f0f0f0; margin: 12px 15px; border-radius: 16px; padding: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); }
        .inv-row { display:flex; justify-content: space-between; align-items: center; gap: 10px; }
        .inv-title { font-weight: 900; color:#222; font-size: 14px; margin: 0; }
        .inv-badge { font-size: 11px; font-weight: 900; padding: 6px 10px; border-radius: 999px; }
        .badge-active { background:#e8fff1; color:#157347; border:1px solid #b7f5cf; }
        .badge-expired { background:#fff3cd; color:#856404; border:1px solid #ffeeba; }

        .inv-meta { margin-top: 10px; display:grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .meta-box { background:#f7f8fa; border:1px solid #eef0f3; border-radius: 12px; padding: 10px; }
        .meta-label { color:#666; font-size: 11px; font-weight: 800; }
        .meta-value { color:#111; font-weight: 900; margin-top: 2px; }

        .loader { padding: 30px 15px; color:#666; text-align:center; }
    </style>
</head>
<body>

<div class="main-container">
    <div class="header">
        <h4>ইনকাম</h4>
    </div>

    <div class="summary-card">
        <div class="label">মোট দৈনিক আয় (Active Investments)</div>
        <div class="value" id="totalDailyIncome">Tk 0.00</div>
    </div>

    <div class="list-title">আপনার ইনভেস্টমেন্ট</div>
    <div id="invList">
        <div class="loader">Loading...</div>
    </div>
</div>

<?php include 'bottom_nav.php'; ?>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { getFirestore, collection, query, where, onSnapshot, doc, getDocs, runTransaction, increment } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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

    const elList = document.getElementById('invList');
    const elTotal = document.getElementById('totalDailyIncome');

    function fmtTk(n) {
        const v = Number(n || 0);
        return `Tk ${v.toFixed(2)}`;
    }

    function calcEarnableDays(plan, nowMs) {
        const startAtMs = Number(plan.startAtMs || 0);
        const endAtMs = Number(plan.endAtMs || 0);
        if (!(startAtMs > 0) || !(endAtMs > 0)) return 0;
        if (nowMs <= startAtMs) return 0;

        const untilMs = Math.min(nowMs, endAtMs);
        const dayMs = 24 * 60 * 60 * 1000;
        const earned = Math.floor((untilMs - startAtMs) / dayMs);
        return Math.max(0, earned);
    }

    async function creditDailyIncomeIfNeeded(uid) {
        const activeCol = collection(db, 'users', uid, 'active_plans');
        const snap = await getDocs(activeCol);
        if (snap.empty) return;

        const nowMs = Date.now();
        const userRef = doc(db, 'users', uid);

        await runTransaction(db, async (tx) => {
            let totalAdd = 0;
            const updates = [];

            snap.docs.forEach((d) => {
                const data = d.data() || {};
                const status = String(data.status || '');
                const endAtMs = Number(data.endAtMs || 0);
                const daily = Number(data.daily_income || 0);
                const creditedDays = Number(data.creditedDays || 0);

                if (status !== 'active') return;
                if (!(daily > 0)) return;

                const earnableDays = calcEarnableDays(data, nowMs);
                const dueDays = Math.max(0, earnableDays - creditedDays);

                if (dueDays > 0) {
                    totalAdd += dueDays * daily;
                    updates.push({ ref: doc(db, 'users', uid, 'active_plans', d.id), patch: { creditedDays: creditedDays + dueDays } });
                }

                if (endAtMs > 0 && endAtMs <= nowMs) {
                    updates.push({ ref: doc(db, 'users', uid, 'active_plans', d.id), patch: { status: 'expired' } });
                }
            });

            if (totalAdd > 0) {
                tx.set(userRef, { balance: increment(totalAdd) }, { merge: true });
            }

            updates.forEach((u) => {
                tx.set(u.ref, u.patch, { merge: true });
            });
        });
    }

    function daysLeft(endAtMs) {
        const now = Date.now();
        const diff = Number(endAtMs || 0) - now;
        if (!(diff > 0)) return 0;
        return Math.ceil(diff / (24 * 60 * 60 * 1000));
    }

    function render(items) {
        if (!items.length) {
            elList.innerHTML = '<div class="loader">কোনো ইনভেস্টমেন্ট নেই।</div>';
            elTotal.textContent = fmtTk(0);
            return;
        }

        const now = Date.now();
        let total = 0;
        let html = '';

        items.forEach((x) => {
            const active = (String(x.status || '') === 'active') && Number(x.endAtMs || 0) > now;
            const daily = Number(x.daily_income || 0);
            const price = Number(x.price || 0);
            const left = daysLeft(x.endAtMs);

            if (active && daily > 0) total += daily;

            html += `
                <div class="inv-card">
                    <div class="inv-row">
                        <p class="inv-title">${x.title || '-'}</p>
                        <span class="inv-badge ${active ? 'badge-active' : 'badge-expired'}">${active ? 'Active' : 'Expired'}</span>
                    </div>
                    <div class="inv-meta">
                        <div class="meta-box">
                            <div class="meta-label">Price</div>
                            <div class="meta-value">${fmtTk(price)}</div>
                        </div>
                        <div class="meta-box">
                            <div class="meta-label">Daily Income</div>
                            <div class="meta-value" style="color:#198754;">${fmtTk(daily)}</div>
                        </div>
                        <div class="meta-box">
                            <div class="meta-label">Validity</div>
                            <div class="meta-value">${Number(x.validity || 0)} দিন</div>
                        </div>
                        <div class="meta-box">
                            <div class="meta-label">Remaining</div>
                            <div class="meta-value">${active ? (left + ' দিন') : '0 দিন'}</div>
                        </div>
                    </div>
                </div>
            `;
        });

        elTotal.textContent = fmtTk(total);
        elList.innerHTML = html;
    }

    onAuthStateChanged(auth, (user) => {
        if (!user) {
            window.location.href = 'auth.php';
            return;
        }

        creditDailyIncomeIfNeeded(user.uid).catch(() => {});

        const qy = query(
            collection(db, 'investments'),
            where('uid', '==', user.uid)
        );

        onSnapshot(qy, (snap) => {
            const items = snap.docs.map(d => d.data() || {});
            items.sort((a, b) => {
                const aT = Number(a?.createdAt?.seconds ?? 0) || Number(a.startAtMs || 0) || 0;
                const bT = Number(b?.createdAt?.seconds ?? 0) || Number(b.startAtMs || 0) || 0;
                return bT - aT;
            });
            render(items);
        }, (err) => {
            console.error('income investments load failed', err);
            const msg = String(err?.message || 'Load failed.');
            elList.innerHTML = `<div class="loader">${msg}</div>`;
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
