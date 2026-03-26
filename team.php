<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>My Team</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #fff; font-family: 'Segoe UI', sans-serif; padding-bottom: 90px; margin: 0; -webkit-user-select: none; user-select: none; }
        .wrap { max-width: 450px; margin: 0 auto; padding: 18px; min-height: 100vh; }
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 6px 0 14px; }
        .page-title { margin: 0; font-weight: 900; font-size: 18px; color: #111827; }
        .section-title { font-weight: 900; font-size: 16px; margin: 0 0 12px; color: #111827; display:flex; align-items:center; gap:10px; }
        .section-title:before { content: ''; width: 4px; height: 18px; border-radius: 999px; background: #0b57d0; display:inline-block; }
        .level-card { background: #fff; border-radius: 18px; border: 1px solid #eef2ff; box-shadow: 0 12px 22px rgba(15,23,42,0.06); overflow: hidden; margin-bottom: 14px; }
        .level-head { padding: 14px 16px; display:flex; align-items:center; justify-content:space-between; gap:12px; border-bottom: 1px solid #eef2ff; background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%); }
        .level-name { font-weight: 900; font-size: 16px; color: #111827; }
        .level-rate { font-weight: 900; font-size: 16px; color: #0b57d0; }
        .level-body { display:grid; grid-template-columns: 1fr 1fr 1fr; }
        .metric { padding: 14px 10px; text-align:center; }
        .metric + .metric { border-left: 1px solid #eef2ff; }
        .metric .val { font-weight: 900; font-size: 18px; color:#111827; line-height: 1.1; }
        .metric .lbl { margin-top: 4px; font-size: 12px; font-weight: 800; color:#6b7280; }
        .loading-overlay { position: fixed; inset: 0; background: rgba(255,255,255,0.75); display: none; align-items: center; justify-content: center; z-index: 99999; }
        .loading-overlay { position: fixed; inset: 0; background: rgba(255,255,255,0.75); display: none; align-items: center; justify-content: center; z-index: 99999; }
    </style>
</head>
<body>

<div class="wrap">
    <div class="topbar">
        <h1 class="page-title">My Team</h1>
        <button id="btnReload" class="btn btn-sm btn-outline-primary" type="button" style="font-weight:900;border-radius:10px;">Reload</button>
    </div>

    <div id="tmAlert" class="alert alert-warning" role="alert" style="display:none;border-radius:12px;font-size:13px;font-weight:900;"></div>

    <div class="section-title">টিম কমিশন</div>

    <div class="level-card">
        <div class="level-head">
            <div class="level-name">লেভেল ১</div>
            <div class="level-rate">কমিশন <span id="rateL1">0</span>%</div>
        </div>
        <div class="level-body">
            <div class="metric"><div class="val" id="cntL1">0</div><div class="lbl">সদস্য</div></div>
            <div class="metric"><div class="val" id="invL1">Tk 0.00</div><div class="lbl">ইনভেস্ট</div></div>
            <div class="metric"><div class="val" id="rebL1">Tk 0.00</div><div class="lbl">রিবেট</div></div>
        </div>
    </div>

    <div class="level-card">
        <div class="level-head">
            <div class="level-name">লেভেল ২</div>
            <div class="level-rate">কমিশন <span id="rateL2">0</span>%</div>
        </div>
        <div class="level-body">
            <div class="metric"><div class="val" id="cntL2">0</div><div class="lbl">সদস্য</div></div>
            <div class="metric"><div class="val" id="invL2">Tk 0.00</div><div class="lbl">ইনভেস্ট</div></div>
            <div class="metric"><div class="val" id="rebL2">Tk 0.00</div><div class="lbl">রিবেট</div></div>
        </div>
    </div>

    <div class="level-card">
        <div class="level-head">
            <div class="level-name">লেভেল ৩</div>
            <div class="level-rate">কমিশন <span id="rateL3">0</span>%</div>
        </div>
        <div class="level-body">
            <div class="metric"><div class="val" id="cntL3">0</div><div class="lbl">সদস্য</div></div>
            <div class="metric"><div class="val" id="invL3">Tk 0.00</div><div class="lbl">ইনভেস্ট</div></div>
            <div class="metric"><div class="val" id="rebL3">Tk 0.00</div><div class="lbl">রিবেট</div></div>
        </div>
    </div>

    <?php include 'bottom_nav.php'; ?>
</div>

<div id="loader" class="loading-overlay">
    <div class="spinner-border text-primary" role="status" aria-hidden="true"></div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { getFirestore, collection, query, where, getDocs, doc, getDoc, setDoc, serverTimestamp, documentId } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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

    const loader = document.getElementById('loader');
    const alertEl = document.getElementById('tmAlert');

    function setLoading(isLoading) {
        loader.style.display = isLoading ? 'flex' : 'none';
        document.getElementById('btnReload').disabled = isLoading;
    }

    function showAlert(message, type = 'warning') {
        alertEl.classList.remove('alert-warning', 'alert-danger', 'alert-success', 'alert-info');
        alertEl.classList.add(`alert-${type}`);
        alertEl.textContent = message;
        alertEl.style.display = message ? 'block' : 'none';
    }

    async function fetchByReferredBy(uids) {
        const arr = Array.from(new Set((uids || []).filter(Boolean)));
        if (!arr.length) return [];

        const chunks = [];
        for (let i = 0; i < arr.length; i += 10) chunks.push(arr.slice(i, i + 10));

        const results = [];
        for (const chunk of chunks) {
            const snap = await getDocs(query(collection(db, 'public_users'), where('referredBy', 'in', chunk)));
            snap.forEach((d) => results.push({ id: d.id, ...(d.data() || {}) }));
        }
        return results;
    }

    function fmtMoneyCompact(v) {
        const n = Number(v || 0);
        const abs = Math.abs(n);
        if (!Number.isFinite(n)) return 'Tk 0';

        const fmt = (x) => {
            const s = (Math.round(x * 100) / 100).toString();
            // trim trailing .0 or .00
            return s.replace(/\.00$/, '').replace(/\.0$/, '');
        };

        if (abs >= 1_000_000_000) return 'Tk ' + fmt(n / 1_000_000_000) + 'B';
        if (abs >= 1_000_000) return 'Tk ' + fmt(n / 1_000_000) + 'M';
        if (abs >= 1_000) return 'Tk ' + fmt(n / 1_000) + 'K';
        return 'Tk ' + fmt(n);
    }

    async function sumInvestmentsForUids(uids) {
        const arr = Array.from(new Set((uids || []).filter(Boolean)));
        if (!arr.length) return 0;

        const chunks = [];
        for (let i = 0; i < arr.length; i += 10) chunks.push(arr.slice(i, i + 10));

        let total = 0;
        for (const chunk of chunks) {
            const snap = await getDocs(query(collection(db, 'public_users'), where(documentId(), 'in', chunk)));
            snap.forEach((d) => {
                const data = d.data() || {};
                total += Number(data.totalInvest ?? 0);
            });
        }
        return total;
    }

    async function sumRebateForLevel(toUid, level) {
        if (!toUid) return 0;
        let total = 0;
        const snap = await getDocs(query(
            collection(db, 'commissions'),
            where('type', '==', 'investment'),
            where('toUid', '==', toUid),
            where('level', '==', level)
        ));
        snap.forEach((d) => {
            const data = d.data() || {};
            total += Number(data.amount ?? 0);
        });
        return total;
    }

    async function loadCommissionRates() {
        const ref = doc(db, 'meta', 'referral_settings');
        const snap = await getDoc(ref);
        const data = snap.exists() ? (snap.data() || {}) : {};
        const l1 = Number(data.investL1Percent ?? data.investLevel1Percent ?? 0);
        const l2 = Number(data.investL2Percent ?? data.investLevel2Percent ?? 0);
        const l3 = Number(data.investL3Percent ?? data.investLevel3Percent ?? 0);
        const a = document.getElementById('rateL1');
        const b = document.getElementById('rateL2');
        const c = document.getElementById('rateL3');
        if (a) a.textContent = String(l1);
        if (b) b.textContent = String(l2);
        if (c) c.textContent = String(l3);
    }

    async function loadTeam(uid) {
        showAlert('');
        setLoading(true);
        try {
            await loadCommissionRates();

            const l1Snap = await getDocs(query(collection(db, 'public_users'), where('referredBy', '==', uid)));
            const cacheL1 = l1Snap.docs.map((d) => ({ id: d.id, ...(d.data() || {}) }));

            const l1Uids = cacheL1.map((x) => String(x.uid || x.id || '')).filter(Boolean);
            const cacheL2 = await fetchByReferredBy(l1Uids);

            const l2Uids = cacheL2.map((x) => String(x.uid || x.id || '')).filter(Boolean);
            const cacheL3 = await fetchByReferredBy(l2Uids);

            document.getElementById('cntL1').textContent = String(cacheL1.length);
            document.getElementById('cntL2').textContent = String(cacheL2.length);
            document.getElementById('cntL3').textContent = String(cacheL3.length);

            const [inv1, inv2, inv3] = await Promise.all([
                sumInvestmentsForUids(l1Uids),
                sumInvestmentsForUids(l2Uids),
                sumInvestmentsForUids(cacheL3.map((x) => String(x.uid || x.id || '')).filter(Boolean))
            ]);

            document.getElementById('invL1').textContent = fmtMoneyCompact(inv1);
            document.getElementById('invL2').textContent = fmtMoneyCompact(inv2);
            document.getElementById('invL3').textContent = fmtMoneyCompact(inv3);

            const [reb1, reb2, reb3] = await Promise.all([
                sumRebateForLevel(uid, 1),
                sumRebateForLevel(uid, 2),
                sumRebateForLevel(uid, 3)
            ]);

            document.getElementById('rebL1').textContent = fmtMoneyCompact(reb1);
            document.getElementById('rebL2').textContent = fmtMoneyCompact(reb2);
            document.getElementById('rebL3').textContent = fmtMoneyCompact(reb3);

        } catch (e) {
            showAlert('Load failed. আবার চেষ্টা করুন।', 'danger');
            const ids = ['cntL1','cntL2','cntL3','invL1','invL2','invL3','rebL1','rebL2','rebL3'];
            ids.forEach((id) => {
                const el = document.getElementById(id);
                if (el) el.textContent = (id.startsWith('cnt') ? '0' : 'Tk 0.00');
            });
        } finally {
            setLoading(false);
        }
    }

    document.getElementById('btnReload').addEventListener('click', async () => {
        const user = auth.currentUser;
        if (!user) return;
        await loadTeam(user.uid);
    });

    onAuthStateChanged(auth, async (user) => {
        if (!user) {
            window.location.href = 'auth.php';
            return;
        }

        // Ensure the current user has a public_users doc (needed for Team queries).
        try {
            const pubRef = doc(db, 'public_users', user.uid);
            const pubSnap = await getDoc(pubRef);
            if (!pubSnap.exists()) {
                const meRef = doc(db, 'users', user.uid);
                const meSnap = await getDoc(meRef);
                const me = meSnap.exists() ? (meSnap.data() || {}) : {};
                await setDoc(pubRef, {
                    uid: user.uid,
                    serialId: Number(me.serialId ?? 0) || 0,
                    referralCode: Number(me.referralCode ?? me.serialId ?? 0) || 0,
                    name: String(me.name ?? user.displayName ?? ''),
                    pfp_id: me.pfp_id ?? null,
                    cover_id: me.cover_id ?? null,
                    referredBy: me.referredBy ?? null,
                    totalInvest: 0,
                    createdAt: serverTimestamp(),
                    updatedAt: serverTimestamp()
                }, { merge: true });
            }
        } catch (e) {
            // If this fails, team loading may fail; surface the generic load message.
        }
        await loadTeam(user.uid);
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
