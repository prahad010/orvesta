<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Bonus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #fff; font-family: 'Segoe UI', sans-serif; padding-bottom: 90px; margin: 0; -webkit-user-select: none; user-select: none; }
        .bonus-container { max-width: 450px; margin: 0 auto; padding: 20px; min-height: 100vh; }
        .topbar { display: flex; align-items: center; justify-content: center; padding: 10px 0 18px; }
        .page-title { margin: 0; font-weight: 900; font-size: 18px; color: #111827; }

        .card-box { background: #fff; border-radius: 18px; border: 1px solid #eef2ff; box-shadow: 0 10px 20px rgba(15,23,42,0.04); padding: 16px; }
        .form-label { font-size: 12px; font-weight: 800; color: #374151; margin-bottom: 6px; }

        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9aa0a6; font-size: 14px; }
        .form-control { border-radius: 12px; padding: 13px 12px 13px 38px; border: 1px solid #dbe7ff; font-size: 14px; background: rgba(255,255,255,0.98); }
        .form-control:focus { border-color: #0b57d0; box-shadow: 0 0 0 0.2rem rgba(11,87,208,0.14); }

        .btn-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 14px; }
        .secondary-btn { width: 100%; background: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 12px; color: #111827; font-weight: 900; padding: 12px; font-size: 15px; }
        .primary-btn { width: 100%; background: #0b57d0; border: none; border-radius: 12px; color: #fff; font-weight: 900; padding: 12px; font-size: 15px; box-shadow: 0 10px 20px rgba(11,87,208,0.22); }
        .primary-btn:disabled { opacity: 0.7; }

        .alert-box { display: none; border-radius: 12px; font-size: 13px; }
        .alert-box.show { display: block; }

        .loading-overlay { position: fixed; inset: 0; background: rgba(255,255,255,0.75); display: none; align-items: center; justify-content: center; z-index: 99999; }

        /* Bottom nav should not overlap modals/backdrop */
        .bottom-nav { z-index: 1040 !important; }

        /* Mobile-friendly modal sizing */
        #successModal .modal-dialog {
            width: calc(100% - 24px);
            max-width: 380px;
            margin: 12px auto;
        }
        #successModal .modal-content { border-radius: 16px; }
        #successModal .modal-header { padding: 12px 14px; }
        #successModal .modal-body { padding: 14px; }
        #successModal .modal-footer { padding: 12px 14px; }
    </style>
</head>
<body>

<div class="bonus-container">
    <div class="topbar">
        <h1 class="page-title">Bonus</h1>
    </div>

    <div class="card-box">
        <div id="bnAlert" class="alert alert-warning alert-box" role="alert"></div>

        <div class="mb-2">
            <label class="form-label">Gift Code / Promo Code</label>
            <div class="input-wrap">
                <i class="fa-solid fa-gift input-icon"></i>
                <input id="promoCode" type="text" class="form-control" placeholder="Enter code" autocomplete="off" autocapitalize="characters">
            </div>
        </div>

        <div class="btn-row">
            <button id="btnClear" class="secondary-btn" type="button">Clear</button>
            <button id="btnCollect" class="primary-btn" type="button">সংগ্রহ করুন</button>
        </div>

        <div class="mt-3" style="font-size: 12px; color: #6b7280; line-height: 1.6;">
            Promo code ব্যবহার করলে বোনাস ব্যালেন্সে যোগ হবে।
        </div>
    </div>

    <?php include 'bottom_nav.php'; ?>
</div>

<div id="loader" class="loading-overlay">
    <div class="spinner-border text-primary" role="status" aria-hidden="true"></div>
</div>

<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header" style="border-bottom: 1px solid #eef2ff;">
                <h5 class="modal-title" style="font-weight: 900;">Success</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="text-align:center;">
                <div style="font-size:44px;color:#16a34a;margin-bottom:8px;"><i class="fa-solid fa-circle-check"></i></div>
                <div style="font-weight: 900; font-size: 14px; color: #111827;">Bonus সফলভাবে যোগ হয়েছে</div>
                <div style="margin-top:6px; font-weight: 900; font-size: 22px; color: #0b57d0;">
                    Tk <span id="successAmount">0</span>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #eef2ff;">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="font-weight:900;border-radius:12px;">OK</button>
            </div>
        </div>
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { getFirestore, doc, runTransaction, serverTimestamp, increment } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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
    const bnAlert = document.getElementById('bnAlert');

    function showAlert(message, type = 'warning') {
        bnAlert.classList.remove('alert-warning', 'alert-danger', 'alert-success', 'alert-info');
        bnAlert.classList.add(`alert-${type}`);
        bnAlert.textContent = message;
        bnAlert.classList.add('show');
    }

    function clearAlert() {
        bnAlert.textContent = '';
        bnAlert.classList.remove('show');
    }

    function setLoading(isLoading) {
        loader.style.display = isLoading ? 'flex' : 'none';
        document.getElementById('btnCollect').disabled = isLoading;
        document.getElementById('btnClear').disabled = isLoading;
    }

    let currentUser = null;
    let successModal = null;

    function ensureModal() {
        if (successModal) return successModal;
        const el = document.getElementById('successModal');
        if (!el || !window.bootstrap?.Modal) return null;
        successModal = new window.bootstrap.Modal(el);
        return successModal;
    }

    async function redeemCode(codeRaw) {
        if (!currentUser) throw new Error('NO_USER');
        const code = String(codeRaw || '').trim().toUpperCase();
        if (!code) throw new Error('EMPTY_CODE');

        const uid = currentUser.uid;
        const codeRef = doc(db, 'promo_codes', code);
        const redemptionRef = doc(db, 'promo_redemptions', `${uid}_${code}`);
        const userRef = doc(db, 'users', uid);

        let redeemedAmount = 0;

        await runTransaction(db, async (tx) => {
            const codeSnap = await tx.get(codeRef);
            if (!codeSnap.exists()) throw new Error('INVALID_CODE');

            const c = codeSnap.data() || {};
            if (c.active === false) throw new Error('INACTIVE');

            const amount = Number(c.amount ?? 0);
            if (!amount || amount <= 0) throw new Error('INVALID_AMOUNT');
            redeemedAmount = amount;

            if (c.expiresAt && c.expiresAt.toMillis) {
                if (Date.now() > c.expiresAt.toMillis()) throw new Error('EXPIRED');
            }

            const maxUses = (c.maxUses === undefined || c.maxUses === null) ? null : Number(c.maxUses);
            const usedCount = Number(c.usedCount ?? 0);
            if (maxUses !== null && Number.isFinite(maxUses) && usedCount >= maxUses) throw new Error('USED_UP');

            const redSnap = await tx.get(redemptionRef);
            if (redSnap.exists()) throw new Error('ALREADY_REDEEMED');

            tx.set(redemptionRef, { uid, code, amount, redeemedAt: serverTimestamp() }, { merge: true });
            tx.set(userRef, { balance: increment(amount) }, { merge: true });
            tx.set(codeRef, { usedCount: increment(1) }, { merge: true });
        });

        return { amount: redeemedAmount };
    }

    document.getElementById('btnClear').addEventListener('click', () => {
        clearAlert();
        document.getElementById('promoCode').value = '';
        document.getElementById('promoCode').focus();
    });

    document.getElementById('btnCollect').addEventListener('click', async () => {
        clearAlert();
        const code = document.getElementById('promoCode').value;
        setLoading(true);
        try {
            const res = await redeemCode(code);
            const amt = Number(res?.amount ?? 0);
            const amtEl = document.getElementById('successAmount');
            if (amtEl) amtEl.textContent = amt.toFixed(2);
            const m = ensureModal();
            if (m) {
                m.show();
            } else {
                showAlert(`Bonus সফলভাবে যোগ হয়েছে। Tk ${amt.toFixed(2)}`, 'success');
            }
            document.getElementById('promoCode').value = '';
        } catch (e) {
            const msg = String(e?.message || '');
            if (msg === 'EMPTY_CODE') showAlert('Promo code দিন।', 'danger');
            else if (msg === 'INVALID_CODE') showAlert('Promo code সঠিক নয়।', 'danger');
            else if (msg === 'ALREADY_REDEEMED') showAlert('এই কোড আগেই ব্যবহার করা হয়েছে।', 'danger');
            else if (msg === 'EXPIRED') showAlert('এই কোডের মেয়াদ শেষ।', 'danger');
            else if (msg === 'USED_UP') showAlert('এই কোড আর ব্যবহার করা যাবে না।', 'danger');
            else if (msg === 'INACTIVE') showAlert('এই কোড এখন বন্ধ আছে।', 'danger');
            else showAlert('কিছু সমস্যা হয়েছে। আবার চেষ্টা করুন।', 'danger');
        } finally {
            setLoading(false);
        }
    });

    onAuthStateChanged(auth, (user) => {
        if (!user) {
            window.location.href = 'auth.php';
            return;
        }
        currentUser = user;
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
