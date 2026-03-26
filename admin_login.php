<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background:#f8f9fc; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:18px; }
        .cardx { width:100%; max-width:460px; border-radius:16px; border:1px solid #eef2ff; box-shadow:0 10px 22px rgba(15, 23, 42, 0.06); }
        .title { font-weight:900; font-size:18px; }
        .muted { color:#6b7280; font-weight:800; font-size:13px; }
        .form-control { height:46px; border-radius:12px; font-weight:800; }
        .btn { height:46px; border-radius:12px; font-weight:900; }
    </style>
</head>
<body>

<div class="card cardx">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <div class="title">Admin Login</div>
        </div>
        <div class="muted mb-3">শুধুমাত্র Admin অ্যাকাউন্ট দিয়ে লগইন করুন।</div>

        <div id="alert" class="alert d-none" role="alert"></div>

        <form id="loginForm">
            <div class="mb-3">
                <label class="form-label" style="font-weight:900;">Email</label>
                <input id="email" type="email" class="form-control" autocomplete="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:900;">Password</label>
                <input id="password" type="password" class="form-control" autocomplete="current-password" required>
            </div>
            <button id="btnLogin" type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="mt-3 muted">User login page: <a href="auth.php">Go to User Login</a></div>
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged, signInWithEmailAndPassword, signOut } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { getFirestore, doc, getDoc } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyBJO5GTT6EuhMMbxY1xsqEIcoCV7cdgg2U",
        authDomain: "test-85293.firebaseapp.com",
        projectId: "test-85293",
        storageBucket: "test-85293.firebasestorage.app",
        messagingSenderId: "461420156014",
        appId: "1:461420156014:web:46208ea61ebe5ff46d827f",
        measurementId: "G-R1RTX0DMTG"
    };

    const adminApp = initializeApp(firebaseConfig, 'admin');
    const auth = getAuth(adminApp);
    const db = getFirestore(adminApp);

    const alertEl = document.getElementById('alert');
    const form = document.getElementById('loginForm');
    const btnLogin = document.getElementById('btnLogin');

    function showAlert(msg, type = 'danger') {
        alertEl.className = `alert alert-${type}`;
        alertEl.textContent = msg;
        alertEl.classList.remove('d-none');
    }

    function clearAlert() {
        alertEl.classList.add('d-none');
        alertEl.textContent = '';
    }

    function setLoading(loading) {
        btnLogin.disabled = Boolean(loading);
        btnLogin.textContent = loading ? 'Please wait...' : 'Login';
    }

    async function ensureAdmin(user) {
        const snap = await getDoc(doc(db, 'users', user.uid));
        const data = snap.exists() ? (snap.data() || {}) : {};
        const role = String(data.role || '');
        if (role !== 'admin') {
            try { await signOut(auth); } catch (e) {}
            throw new Error('Access denied. You are not an admin.');
        }
    }

    onAuthStateChanged(auth, async (user) => {
        if (!user) return;
        try {
            await ensureAdmin(user);
            window.location.href = 'admin.php';
        } catch (e) {
            showAlert(String(e?.message || 'Access denied'), 'danger');
        }
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearAlert();
        setLoading(true);
        try {
            const email = String(document.getElementById('email').value || '').trim();
            const password = String(document.getElementById('password').value || '');
            const cred = await signInWithEmailAndPassword(auth, email, password);
            await ensureAdmin(cred.user);
            window.location.href = 'admin.php';
        } catch (err) {
            showAlert(String(err?.message || 'Login failed'), 'danger');
        } finally {
            setLoading(false);
        }
    });
</script>

</body>
</html>
