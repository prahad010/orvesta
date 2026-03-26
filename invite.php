<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Invite & Earn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #fff; font-family: 'Segoe UI', sans-serif; padding-bottom: 90px; margin: 0; -webkit-user-select: none; user-select: none; }
        .invite-container { max-width: 450px; margin: 0 auto; padding: 20px; min-height: 100vh; }

        .topbar { display: flex; align-items: center; justify-content: center; padding: 10px 0 18px; }
        .page-title { margin: 0; font-weight: 900; font-size: 18px; color: #111827; }

        .card-box { background: #fff; border-radius: 18px; border: 1px solid #eef2ff; box-shadow: 0 10px 20px rgba(15,23,42,0.04); padding: 16px; }
        .title { margin: 0 0 10px; font-size: 14px; font-weight: 900; color: #111827; }
        .muted { font-size: 12px; font-weight: 800; color: #6b7280; margin: 0; line-height: 1.6; }

        .code-box { border: 1px dashed #c7d2fe; background: #f8fbff; border-radius: 14px; padding: 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .code { font-size: 18px; font-weight: 900; letter-spacing: 2px; color: #0b57d0; margin: 0; }
        .link { font-size: 12px; font-weight: 800; color: #111827; word-break: break-all; margin: 0; }

        .btn-row { display: grid; grid-template-columns: 1fr; gap: 12px; margin-top: 12px; }
        .primary-btn { width: 100%; background: #0b57d0; border: none; border-radius: 12px; color: #fff; font-weight: 900; padding: 12px; font-size: 14px; box-shadow: 0 10px 20px rgba(11,87,208,0.22); }
        .secondary-btn { width: 100%; background: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 12px; color: #111827; font-weight: 900; padding: 12px; font-size: 14px; }

        .alert-box { display: none; border-radius: 12px; font-size: 13px; font-weight: 900; }
        .alert-box.show { display: block; }

        .loading-overlay { position: fixed; inset: 0; background: rgba(255,255,255,0.75); display: none; align-items: center; justify-content: center; z-index: 99999; }

        .benefit-list { margin: 10px 0 0; padding-left: 18px; font-size: 12px; font-weight: 800; color: #374151; line-height: 1.8; }
    </style>
</head>
<body>

<div class="invite-container">
    <div class="topbar">
        <h1 class="page-title">Invite & Earn</h1>
    </div>

    <div class="card-box">
        <div id="ivAlert" class="alert alert-warning alert-box" role="alert"></div>

        <p class="title">Invite করলে আপনার লাভ</p>
        <ul class="benefit-list">
            <li>আপনার Invite link দিয়ে নতুন user register করলে আপনি benefit পাবেন।</li>
            <li>Team income / referral bonus আপনার নিয়ম অনুযায়ী যোগ হবে।</li>
            <li>একজন যত বেশি invite করবেন, তত বেশি earning সুযোগ।</li>
        </ul>

        <div class="mt-3">
            <p class="title">আপনার Invite Code</p>
            <div class="code-box">
                <p id="inviteCode" class="code">---</p>
                <button id="btnCopyCode" class="btn btn-sm btn-outline-primary" type="button" style="font-weight:900;border-radius:10px;">Copy</button>
            </div>
        </div>

        <div class="mt-3">
            <p class="title">Invite Link</p>
            <div class="code-box" style="align-items:flex-start;">
                <p id="inviteLink" class="link">---</p>
                <button id="btnCopyLink" class="btn btn-sm btn-outline-primary" type="button" style="font-weight:900;border-radius:10px;">Copy</button>
            </div>

            <div class="btn-row">
                <button id="btnShare" class="primary-btn" type="button"><i class="fa-solid fa-share-nodes"></i> Share</button>
            </div>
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
    import { getFirestore, doc, onSnapshot } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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
    const ivAlert = document.getElementById('ivAlert');

    function showAlert(message, type = 'warning') {
        ivAlert.classList.remove('alert-warning', 'alert-danger', 'alert-success', 'alert-info');
        ivAlert.classList.add(`alert-${type}`);
        ivAlert.textContent = message;
        ivAlert.classList.add('show');
    }

    function clearAlert() {
        ivAlert.textContent = '';
        ivAlert.classList.remove('show');
    }

    function setLoading(isLoading) {
        loader.style.display = isLoading ? 'flex' : 'none';
    }

    async function copyText(text) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch (_) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            let ok = false;
            try { ok = document.execCommand('copy'); } catch (_) { ok = false; }
            document.body.removeChild(ta);
            return ok;
        }
    }

    function buildInviteLink(code) {
        const base = `https://orvesta.web.app`;
        return `${base}/auth.php?inviteCode=${encodeURIComponent(code)}`;
    }

    function setInviteUI(code) {
        const codeStr = String(code || '').trim();
        const codeEl = document.getElementById('inviteCode');
        const linkEl = document.getElementById('inviteLink');
        if (codeEl) codeEl.textContent = codeStr || '---';
        if (linkEl) linkEl.textContent = codeStr ? buildInviteLink(codeStr) : '---';
    }

    document.getElementById('btnCopyCode').addEventListener('click', async () => {
        clearAlert();
        const code = document.getElementById('inviteCode').textContent;
        if (!code || code === '---') {
            showAlert('Invite code পাওয়া যায়নি।', 'danger');
            return;
        }
        const ok = await copyText(code);
        showAlert(ok ? 'Code copied' : 'Copy হয়নি।', ok ? 'success' : 'danger');
    });

    document.getElementById('btnCopyLink').addEventListener('click', async () => {
        clearAlert();
        const link = document.getElementById('inviteLink').textContent;
        if (!link || link === '---') {
            showAlert('Invite link পাওয়া যায়নি।', 'danger');
            return;
        }
        const ok = await copyText(link);
        showAlert(ok ? 'Link copied' : 'Copy হয়নি।', ok ? 'success' : 'danger');
    });

    document.getElementById('btnShare').addEventListener('click', async () => {
        clearAlert();
        const link = document.getElementById('inviteLink').textContent;
        if (!link || link === '---') {
            showAlert('Invite link পাওয়া যায়নি।', 'danger');
            return;
        }
        try {
            if (navigator.share) {
                await navigator.share({ title: 'Invite', text: 'Join with my invite link', url: link });
            } else {
                const ok = await copyText(link);
                showAlert(ok ? 'Link copied' : 'Copy হয়নি।', ok ? 'success' : 'danger');
            }
        } catch (_) {
            showAlert('Share cancel হয়েছে।', 'warning');
        }
    });

    onAuthStateChanged(auth, (user) => {
        if (!user) {
            window.location.href = 'auth.php';
            return;
        }

        setLoading(true);
        try {
            onSnapshot(doc(db, 'users', user.uid), (snap) => {
                const data = snap.exists() ? (snap.data() || {}) : {};
                const code = data.serialId ?? data.referralCode;
                setInviteUI(code);
            });
        } finally {
            setLoading(false);
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
