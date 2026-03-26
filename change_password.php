<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #fff; font-family: 'Segoe UI', sans-serif; padding-bottom: 90px; margin: 0; -webkit-user-select: none; user-select: none; }
        .wrap { max-width: 450px; margin: 0 auto; padding: 20px; min-height: 100vh; }
        .topbar { display: flex; align-items: center; justify-content: center; padding: 10px 0 18px; }
        .page-title { margin: 0; font-weight: 900; font-size: 18px; color: #111827; }

        .card-box { background: #fff; border-radius: 18px; border: 1px solid #eef2ff; box-shadow: 0 10px 20px rgba(15,23,42,0.04); padding: 16px; }
        .form-label { font-size: 12px; font-weight: 800; color: #374151; margin-bottom: 6px; }

        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9aa0a6; font-size: 14px; }
        .form-control { border-radius: 12px; padding: 13px 12px 13px 38px; border: 1px solid #dbe7ff; font-size: 14px; background: rgba(255,255,255,0.98); }
        .form-control:focus { border-color: #0b57d0; box-shadow: 0 0 0 0.2rem rgba(11,87,208,0.14); }

        .primary-btn { width: 100%; background: #0b57d0; border: none; border-radius: 12px; color: #fff; font-weight: 900; padding: 12px; font-size: 15px; box-shadow: 0 10px 20px rgba(11,87,208,0.22); }
        .primary-btn:disabled { opacity: 0.7; }

        .alert-box { display: none; border-radius: 12px; font-size: 13px; font-weight: 900; }
        .alert-box.show { display: block; }

        .loading-overlay { position: fixed; inset: 0; background: rgba(255,255,255,0.75); display: none; align-items: center; justify-content: center; z-index: 99999; }
    </style>
</head>
<body>

<div class="wrap">
    <div class="topbar">
        <h1 class="page-title">পাসওয়ার্ড পরিবর্তন</h1>
    </div>

    <div class="card-box">
        <div id="pwAlert" class="alert alert-warning alert-box" role="alert"></div>

        <div class="mb-2">
            <label class="form-label">বর্তমান পাসওয়ার্ড</label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock input-icon"></i>
                <input id="currentPassword" type="password" class="form-control" placeholder="Current password" autocomplete="current-password">
            </div>
        </div>

        <div class="mb-2">
            <label class="form-label">নতুন পাসওয়ার্ড</label>
            <div class="input-wrap">
                <i class="fa-solid fa-key input-icon"></i>
                <input id="newPassword" type="password" class="form-control" placeholder="New password" autocomplete="new-password">
            </div>
        </div>

        <div class="mb-2">
            <label class="form-label">নতুন পাসওয়ার্ড (Confirm)</label>
            <div class="input-wrap">
                <i class="fa-solid fa-key input-icon"></i>
                <input id="confirmPassword" type="password" class="form-control" placeholder="Confirm new password" autocomplete="new-password">
            </div>
        </div>

        <button id="btnChange" class="primary-btn" type="button">Update Password</button>

        <div class="mt-3" style="font-size: 12px; color: #6b7280; line-height: 1.6;">
            নিরাপত্তার জন্য বর্তমান পাসওয়ার্ড দিয়ে যাচাই করা হবে।
        </div>
    </div>

    <?php include 'bottom_nav.php'; ?>
</div>

<div id="loader" class="loading-overlay">
    <div class="spinner-border text-primary" role="status" aria-hidden="true"></div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged, EmailAuthProvider, reauthenticateWithCredential, updatePassword } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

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

    const loader = document.getElementById('loader');
    const alertEl = document.getElementById('pwAlert');
    const btn = document.getElementById('btnChange');

    function setLoading(isLoading) {
        loader.style.display = isLoading ? 'flex' : 'none';
        btn.disabled = isLoading;
    }

    function showAlert(message, type = 'warning') {
        alertEl.classList.remove('alert-warning', 'alert-danger', 'alert-success', 'alert-info');
        alertEl.classList.add(`alert-${type}`);
        alertEl.textContent = message;
        alertEl.classList.add('show');
    }

    function clearAlert() {
        alertEl.textContent = '';
        alertEl.classList.remove('show');
    }

    function normalizeAuthError(err) {
        const c = String(err?.code || '');
        if (c === 'auth/wrong-password') return 'বর্তমান পাসওয়ার্ড সঠিক নয়।';
        if (c === 'auth/weak-password') return 'নতুন পাসওয়ার্ড কমপক্ষে 6 অক্ষরের হতে হবে।';
        if (c === 'auth/requires-recent-login') return 'নিরাপত্তার জন্য আবার লগইন করে চেষ্টা করুন।';
        return 'কিছু সমস্যা হয়েছে। আবার চেষ্টা করুন।';
    }

    onAuthStateChanged(auth, (user) => {
        if (!user) {
            window.location.href = 'auth.php';
        }
    });

    btn.addEventListener('click', async () => {
        clearAlert();

        const user = auth.currentUser;
        if (!user) {
            window.location.href = 'auth.php';
            return;
        }

        const currentPassword = String(document.getElementById('currentPassword').value || '');
        const newPassword = String(document.getElementById('newPassword').value || '');
        const confirmPassword = String(document.getElementById('confirmPassword').value || '');

        if (!currentPassword || !newPassword || !confirmPassword) {
            showAlert('সব ফিল্ড পূরণ করুন।', 'danger');
            return;
        }

        if (newPassword.length < 6) {
            showAlert('নতুন পাসওয়ার্ড কমপক্ষে 6 অক্ষরের হতে হবে।', 'danger');
            return;
        }

        if (newPassword !== confirmPassword) {
            showAlert('Confirm পাসওয়ার্ড মিলছে না।', 'danger');
            return;
        }

        if (!user.email) {
            showAlert('এই অ্যাকাউন্টে email নেই। Password change করা যাবে না।', 'danger');
            return;
        }

        setLoading(true);
        try {
            const cred = EmailAuthProvider.credential(user.email, currentPassword);
            await reauthenticateWithCredential(user, cred);
            await updatePassword(user, newPassword);

            showAlert('Password updated', 'success');
            document.getElementById('currentPassword').value = '';
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
        } catch (err) {
            showAlert(normalizeAuthError(err), 'danger');
        } finally {
            setLoading(false);
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
