<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(180deg, #ffffff 0%, #eef4ff 45%, #dfe9ff 100%);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            -webkit-user-select: none;
            user-select: none;
        }
        .auth-shell { max-width: 450px; margin: 0 auto; min-height: 100vh; padding: 26px 18px 26px; }
        .brand { text-align: center; padding-top: 8px; }
        .brand-name { margin: 0; font-weight: 900; font-size: 34px; letter-spacing: 0.2px; color: #0b57d0; }
        .brand-tagline { margin: 4px 0 0; font-size: 12px; color: #6b7280; }
        .welcome { text-align: center; margin: 18px 0 14px; }
        .welcome-title { margin: 0; font-weight: 900; font-size: 34px; color: #0b57d0; }
        .welcome-subtitle { margin: 6px 0 0; font-size: 13px; color: #6b7280; }

        .auth-card { width: 100%; background: rgba(255,255,255,0.9); border-radius: 18px; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08); overflow: hidden; border: 1px solid rgba(203,213,225,0.7); }

        .tab-row { display: flex; gap: 10px; padding: 14px; }
        .tab-btn { flex: 1; border: 1px solid #dbe7ff; background: #fff; border-radius: 12px; padding: 11px 12px; font-weight: 800; font-size: 14px; color: #374151; }
        .tab-btn.active { background: #0b57d0; border-color: #0b57d0; color: #fff; }

        .auth-body { padding: 0 14px 14px; }
        .form-card { display: none; }
        .form-card.active { display: block; }

        .form-label { font-size: 12px; font-weight: 800; color: #374151; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9aa0a6; font-size: 14px; }
        .form-control { border-radius: 12px; padding: 13px 12px 13px 38px; border: 1px solid #dbe7ff; font-size: 14px; background: rgba(255,255,255,0.95); }
        .form-control:focus { border-color: #0b57d0; box-shadow: 0 0 0 0.2rem rgba(11,87,208,0.14); }

        .primary-btn { width: 100%; background: #0b57d0; border: none; border-radius: 12px; color: #fff; font-weight: 900; padding: 12px; font-size: 16px; box-shadow: 0 10px 20px rgba(11,87,208,0.22); }
        .secondary-note { text-align: center; font-size: 12px; color: #777; margin-top: 12px; }
        .link-btn { background: none; border: none; padding: 0; font-weight: 900; color: #0b57d0; }

        .mini-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin: 10px 0 0; }
        .mini-row a { font-size: 12px; text-decoration: none; color: #0b57d0; font-weight: 800; }
        .form-check-label { font-size: 12px; color: #555; }

        .alert-box { display: none; margin: 0 14px 14px; border-radius: 12px; font-size: 13px; }
        .alert-box.show { display: block; }

        .divider { display: flex; align-items: center; gap: 12px; margin: 14px 0 12px; color: #94a3b8; font-size: 12px; font-weight: 800; }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: rgba(148,163,184,0.45); }

        .social-row { display: flex; justify-content: center; gap: 16px; padding: 6px 0 2px; }
        .social-btn {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            border: 1px solid rgba(203,213,225,0.8);
            background: rgba(255,255,255,0.95);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 10px 20px rgba(15,23,42,0.06);
        }
        .social-btn:active { transform: scale(0.98); }
        .social-fb { color: #1877f2; }
        .social-gg { color: #0f172a; }

        .blocked-pop {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(6px);
            z-index: 2000;
        }
        .blocked-pop.show { display: flex; }

        .blocked-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255,255,255,0.96);
            border: 1px solid rgba(203,213,225,0.9);
            border-radius: 18px;
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.22);
            overflow: hidden;
            transform: translateY(16px) scale(0.98);
            opacity: 0;
            animation: blockedIn 0.35s ease forwards;
        }
        @keyframes blockedIn {
            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        .blocked-top {
            padding: 18px 18px 14px;
            background: linear-gradient(135deg, rgba(220,38,38,0.10), rgba(251,191,36,0.12));
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .blocked-title {
            margin: 0;
            font-weight: 900;
            font-size: 18px;
            color: #111827;
        }
        .blocked-close {
            border: 1px solid rgba(203,213,225,0.9);
            background: rgba(255,255,255,0.9);
            color: #111827;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .blocked-body {
            padding: 14px 18px 18px;
        }
        .blocked-msg {
            margin: 0;
            font-size: 13px;
            color: #374151;
            line-height: 1.55;
            font-weight: 700;
        }
        .blocked-actions {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-top: 14px;
        }
        .blocked-btn {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 900;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .blocked-help { background: #0b57d0; color: #fff; }
        .blocked-tg { background: #0088cc; color: #fff; }
    </style>
</head>
<body>

<?php $companyName = 'Orvesta'; ?>

<div id="blockedPop" class="blocked-pop" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="blocked-card">
        <div class="blocked-top">
            <p class="blocked-title">অ্যাকাউন্ট ব্লক করা হয়েছে</p>
            <button id="blockedClose" type="button" class="blocked-close" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="blocked-body">
            <p class="blocked-msg">আপনার অ্যাকাউন্ট ব্লক করা হয়েছে। অনুগ্রহ করে সাপোর্টে যোগাযোগ করুন।</p>
            <div class="blocked-actions">
                <a class="blocked-btn blocked-help" href="help.php"><i class="fa-solid fa-headset"></i> Help Center</a>
                <a class="blocked-btn blocked-tg" href="https://t.me/YourBotUsername" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-telegram"></i> Telegram Support</a>
            </div>
        </div>
    </div>
</div>

<div class="auth-shell">
    <div class="brand">
        <p class="brand-name" id="companyName"><?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?></p>
        <p class="brand-tagline">আপনার বিশ্বস্ত ইনভেস্টমেন্ট পার্টনার</p>
    </div>

    <div class="welcome">
        <p class="welcome-title">স্বাগতম</p>
        <p class="welcome-subtitle">আপনার অ্যাকাউন্টে লগইন করুন</p>
    </div>

    <div class="auth-card">

        <div id="authAlert" class="alert alert-warning alert-box" role="alert"></div>

        <div class="tab-row">
            <button id="tabSignIn" type="button" class="tab-btn active">লগইন</button>
            <button id="tabSignUp" type="button" class="tab-btn">সাইন আপ</button>
        </div>

        <div class="auth-body">
            <form id="formSignIn" class="form-card active" method="post" action="#" novalidate>
                <div class="mb-3">
                    <label class="form-label">ইমেইল</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-at input-icon"></i>
                        <input name="signin_email" type="email" class="form-control" placeholder="example@email.com" autocomplete="username" required>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input name="signin_password" type="password" class="form-control" placeholder="পাসওয়ার্ড" autocomplete="current-password" required>
                    </div>
                </div>

                <div class="mini-row">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember</label>
                    </div>
                    <a href="#" id="forgotBtn">Forgot password?</a>
                </div>

                <button class="primary-btn mt-3" type="submit">Sign In</button>

                <div class="secondary-note">
                    নতুন account নেই?
                    <button type="button" id="toSignUp" class="link-btn">Sign Up</button>
                </div>
            </form>

            <form id="formSignUp" class="form-card" method="post" action="#" novalidate>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-id-card input-icon"></i>
                        <input name="signup_name" type="text" class="form-control" placeholder="আপনার নাম" autocomplete="name" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">ইমেইল</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-at input-icon"></i>
                        <input name="signup_email" type="email" class="form-control" placeholder="example@email.com" autocomplete="email" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input name="signup_password" type="password" class="form-control" placeholder="পাসওয়ার্ড" autocomplete="new-password" required>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-shield-halved input-icon"></i>
                        <input name="signup_password2" type="password" class="form-control" placeholder="কনফার্ম পাসওয়ার্ড" autocomplete="new-password" required>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Refer Code (Optional)</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user-group input-icon"></i>
                        <input name="signup_ref" type="text" class="form-control" placeholder="রেফার কোড" autocomplete="off">
                    </div>
                </div>

                <button class="primary-btn mt-3" type="submit">Create Account</button>

                <div class="secondary-note">
                    আগেই account আছে?
                    <button type="button" id="toSignIn" class="link-btn">Sign In</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import {
        getAuth,
        onAuthStateChanged,
        signInWithEmailAndPassword,
        createUserWithEmailAndPassword,
        updateProfile,
        sendPasswordResetEmail
    } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import {
        getFirestore,
        doc,
        getDoc,
        getDocs,
        setDoc,
        collection,
        query,
        where,
        runTransaction,
        increment,
        onSnapshot,
        serverTimestamp
    } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    const tabSignIn = document.getElementById('tabSignIn');
    const tabSignUp = document.getElementById('tabSignUp');
    const formSignIn = document.getElementById('formSignIn');
    const formSignUp = document.getElementById('formSignUp');
    const toSignUp = document.getElementById('toSignUp');
    const toSignIn = document.getElementById('toSignIn');
    const authAlert = document.getElementById('authAlert');
    const forgotBtn = document.getElementById('forgotBtn');
    const btnSignIn = formSignIn.querySelector('button[type="submit"]');
    const btnSignUp = formSignUp.querySelector('button[type="submit"]');

    function showAlert(message, type = 'warning') {
        authAlert.classList.remove('alert-warning', 'alert-danger', 'alert-success', 'alert-info');
        authAlert.classList.add(`alert-${type}`);
        authAlert.textContent = message;
        authAlert.classList.add('show');
    }

    function clearAlert() {
        authAlert.textContent = '';
        authAlert.classList.remove('show');
    }

    function normalizeFirebaseError(err) {
        const code = (err && err.code) ? err.code : '';
        if (code === 'auth/invalid-email') return 'ইমেইল সঠিক নয়।';
        if (code === 'auth/user-not-found') return 'এই ইমেইলে কোনো account নেই।';
        if (code === 'auth/wrong-password') return 'পাসওয়ার্ড ভুল।';
        if (code === 'auth/invalid-credential') return 'ইমেইল/পাসওয়ার্ড ভুল।';
        if (code === 'auth/email-already-in-use') return 'এই ইমেইল দিয়ে আগেই account আছে।';
        if (code === 'auth/weak-password') return 'Password কমপক্ষে 6 অক্ষরের হতে হবে।';
        if (code === 'auth/operation-not-allowed') return 'Firebase এ এই provider enable করা নেই।';
        if (code === 'auth/network-request-failed') return 'Network সমস্যা। আবার চেষ্টা করুন।';
        return (err && err.message) ? err.message : 'কিছু একটা সমস্যা হয়েছে।';
    }

    function setLoading(button, isLoading, label) {
        if (!button) return;
        if (isLoading) {
            button.disabled = true;
            button.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${label}`;
        } else {
            button.disabled = false;
            button.textContent = label;
        }
    }

    function switchTo(mode) {
        clearAlert();
        const isSignIn = mode === 'signin';

        tabSignIn.classList.toggle('active', isSignIn);
        tabSignUp.classList.toggle('active', !isSignIn);

        formSignIn.classList.toggle('active', isSignIn);
        formSignUp.classList.toggle('active', !isSignIn);

        if (isSignIn) {
            const input = formSignIn.querySelector('input[name="signin_email"]');
            if (input) input.focus();
        } else {
            const input = formSignUp.querySelector('input[name="signup_name"]');
            if (input) input.focus();
        }
    }

    tabSignIn.addEventListener('click', () => switchTo('signin'));
    tabSignUp.addEventListener('click', () => switchTo('signup'));
    toSignUp.addEventListener('click', () => switchTo('signup'));
    toSignIn.addEventListener('click', () => switchTo('signin'));

    const urlParams = new URLSearchParams(window.location.search);
    const blockedFlag = (urlParams.get('blocked') || '').trim();
    if (blockedFlag === '1') {
        const pop = document.getElementById('blockedPop');
        const closeBtn = document.getElementById('blockedClose');
        if (pop) {
            pop.classList.add('show');
            pop.setAttribute('aria-hidden', 'false');
        }
        function closePop() {
            if (!pop) return;
            pop.classList.remove('show');
            pop.setAttribute('aria-hidden', 'true');
        }
        if (closeBtn) closeBtn.addEventListener('click', closePop);
        if (pop) {
            pop.addEventListener('click', (e) => {
                if (e.target === pop) closePop();
            });
        }
    }
    const inviteCode = (urlParams.get('inviteCode') || '').trim();
    if (inviteCode) {
        const refInput = formSignUp.querySelector('input[name="signup_ref"]');
        if (refInput) refInput.value = inviteCode;
        switchTo('signup');
    }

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

    const settingsRef = doc(db, 'meta', 'referral_settings');
    let signupBonus = 0;
    let referrerCommission = 0;
    let referredUserCommission = 0;

    let isSubmitting = false;

    onAuthStateChanged(auth, (user) => {
        if (user && !isSubmitting) {
            window.location.href = 'index.php';
        }
    });

    onSnapshot(settingsRef, (snap) => {
        const data = snap.exists() ? (snap.data() || {}) : {};
        signupBonus = Number(data.signupBonus ?? 0);
        referrerCommission = Number(data.referrerCommission ?? data.refCommission ?? 0);
        referredUserCommission = Number(data.referredUserCommission ?? 0);
    });

    async function findReferrerUid(refCodeRaw) {
        const refCodeStr = String(refCodeRaw || '').trim();
        if (!refCodeStr) return null;

        const refDoc = await getDoc(doc(db, 'referral_codes', refCodeStr));
        if (!refDoc.exists()) return null;
        const data = refDoc.data() || {};
        return data.uid || null;
    }

    async function allocateSerialId() {
        const counterRef = doc(db, 'meta', 'counters');
        const result = await runTransaction(db, async (tx) => {
            const snap = await tx.get(counterRef);
            const current = snap.exists() ? (snap.data().userSerial || 123455) : 123455;
            const next = current + 1;
            tx.set(counterRef, { userSerial: next }, { merge: true });
            return next;
        });
        return result;
    }

    async function ensureUserDoc(user, fallbackName = '') {
        if (!user) return;
        const ref = doc(db, 'users', user.uid);
        const snap = await getDoc(ref);
        if (snap.exists()) return;

        const name = user.displayName || fallbackName || '';
        const email = user.email || '';
        const serialId = await allocateSerialId();
        await setDoc(ref, {
            uid: user.uid,
            serialId,
            referralCode: serialId,
            name,
            email,
            balance: 0,
            referredBy: null,
            createdAt: serverTimestamp()
        }, { merge: true });
    }

    forgotBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        clearAlert();
        const email = (formSignIn.querySelector('input[name="signin_email"]')?.value || '').trim();
        if (!email) {
            showAlert('Reset করার জন্য প্রথমে ইমেইল লিখুন।');
            return;
        }
        try {
            await sendPasswordResetEmail(auth, email);
            showAlert('Password reset email পাঠানো হয়েছে।', 'success');
        } catch (err) {
            showAlert(normalizeFirebaseError(err), 'danger');
        }
    });

    formSignIn.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearAlert();
        const email = formSignIn.querySelector('input[name="signin_email"]').value.trim();
        const password = formSignIn.querySelector('input[name="signin_password"]').value;

        if (!email || !password) {
            showAlert('সব ফিল্ড পূরণ করুন।');
            return;
        }

        isSubmitting = true;
        setLoading(btnSignIn, true, 'Sign In');
        try {
            const cred = await signInWithEmailAndPassword(auth, email, password);
            await ensureUserDoc(cred.user);
            window.location.href = 'index.php';
        } catch (err) {
            showAlert(normalizeFirebaseError(err), 'danger');
        } finally {
            setLoading(btnSignIn, false, 'Sign In');
            isSubmitting = false;
        }
    });

    formSignUp.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearAlert();
        const name = formSignUp.querySelector('input[name="signup_name"]').value.trim();
        const email = formSignUp.querySelector('input[name="signup_email"]').value.trim();
        const referredByCode = (formSignUp.querySelector('input[name="signup_ref"]')?.value || '').trim() || null;
        const p1 = formSignUp.querySelector('input[name="signup_password"]').value;
        const p2 = formSignUp.querySelector('input[name="signup_password2"]').value;

        if (!name || !email || !p1 || !p2) {
            showAlert('সব ফিল্ড পূরণ করুন।');
            return;
        }

        if (p1.length < 6) {
            showAlert('Password কমপক্ষে 6 অক্ষরের হতে হবে।');
            return;
        }

        if (p1 !== p2) {
            showAlert('Password মিলছে না।');
            return;
        }

        let referrerUid = null;
        if (referredByCode) {
            try {
                referrerUid = await findReferrerUid(referredByCode);
            } catch (e) {
                showAlert('Refer code যাচাই করা যাচ্ছে না। আবার চেষ্টা করুন।', 'danger');
                return;
            }

            if (!referrerUid) {
                showAlert('Refer code সঠিক নয়।', 'danger');
                return;
            }
        }

        isSubmitting = true;
        setLoading(btnSignUp, true, 'Create Account');
        try {
            const cred = await createUserWithEmailAndPassword(auth, email, p1);
            await updateProfile(cred.user, { displayName: name });
            const serialId = await allocateSerialId();

            // Split into two transactions to isolate which write causes 403 (users create vs referral_codes create)
            await runTransaction(db, async (tx) => {
                const userRef = doc(db, 'users', cred.user.uid);
                const pubRef = doc(db, 'public_users', cred.user.uid);
                const userSnap = await tx.get(userRef);
                if (userSnap.exists()) return;

                const applyReferral = Boolean(referrerUid);
                const bonus = applyReferral ? 0 : Number(signupBonus || 0);
                const referredCommission = applyReferral ? Number(referredUserCommission || 0) : 0;
                const openingBalance = (bonus > 0 ? bonus : 0) + (referredCommission > 0 ? referredCommission : 0);
                tx.set(userRef, {
                    uid: cred.user.uid,
                    serialId,
                    referralCode: serialId,
                    name,
                    email,
                    balance: openingBalance,
                    referredBy: referrerUid || null,
                    createdAt: serverTimestamp()
                }, { merge: true });
            });

            await runTransaction(db, async (tx) => {
                const myReferralCode = String(serialId);
                const myCodeRef = doc(db, 'referral_codes', myReferralCode);
                const myCodeSnap = await tx.get(myCodeRef);
                if (myCodeSnap.exists()) {
                    throw new Error('REF_CODE_CONFLICT');
                }
                tx.set(myCodeRef, {
                    uid: cred.user.uid,
                    code: myReferralCode,
                    createdAt: serverTimestamp()
                });
            });

            const commission = referrerUid ? Number(referrerCommission || 0) : 0;
            if (referrerUid && commission > 0) {
                await runTransaction(db, async (tx) => {
                    const evRef = doc(db, 'referral_events', cred.user.uid);
                    const refUserRef = doc(db, 'users', referrerUid);

                    // IMPORTANT: In a transaction, all reads must happen before all writes.
                    const evSnap = await tx.get(evRef);
                    if (evSnap.exists()) return;

                    tx.set(evRef, {
                        uid: cred.user.uid,
                        refUid: referrerUid,
                        createdAt: serverTimestamp()
                    });
                    tx.update(refUserRef, { balance: increment(commission) });
                });
            }

            window.location.href = 'index.php';
        } catch (err) {
            showAlert(normalizeFirebaseError(err), 'danger');
        } finally {
            setLoading(btnSignUp, false, 'Create Account');
            isSubmitting = false;
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
