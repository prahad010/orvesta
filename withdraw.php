<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Withdraw</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #fff; font-family: 'Segoe UI', sans-serif; padding-bottom: 90px; margin: 0; -webkit-user-select: none; user-select: none; }
        .withdraw-container { max-width: 450px; margin: 0 auto; padding: 20px; min-height: 100vh; }

        .topbar { display: flex; align-items: center; justify-content: center; padding: 10px 0 18px; }
        .page-title { margin: 0; font-weight: 900; font-size: 18px; color: #111827; }

        .balance-card { background: linear-gradient(135deg, #0b57d0, #2b7bff); color: #fff; border-radius: 18px; padding: 22px 18px; box-shadow: 0 10px 20px rgba(11,87,208,0.22); }
        .balance-card p { margin: 0; opacity: 0.9; font-weight: 700; font-size: 13px; }
        .balance-card h2 { margin: 6px 0 0; font-weight: 900; font-size: 30px; }

        .card-box { margin-top: 16px; background: #fff; border-radius: 18px; border: 1px solid #eef2ff; box-shadow: 0 10px 20px rgba(15,23,42,0.04); padding: 16px; }
        .form-label { font-size: 12px; font-weight: 800; color: #374151; margin-bottom: 6px; }

        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9aa0a6; font-size: 14px; }
        .form-control { border-radius: 12px; padding: 13px 12px 13px 38px; border: 1px solid #dbe7ff; font-size: 14px; background: rgba(255,255,255,0.98); }
        .form-control:focus { border-color: #0b57d0; box-shadow: 0 0 0 0.2rem rgba(11,87,208,0.14); }

        .primary-btn { width: 100%; background: #0b57d0; border: none; border-radius: 12px; color: #fff; font-weight: 900; padding: 12px; font-size: 16px; box-shadow: 0 10px 20px rgba(11,87,208,0.22); }
        .primary-btn:disabled { opacity: 0.75; }

        .alert-box { display: none; border-radius: 12px; font-size: 13px; }
        .alert-box.show { display: block; }

        .loading-overlay { position: fixed; inset: 0; background: rgba(255,255,255,0.75); display: none; align-items: center; justify-content: center; z-index: 99999; }

        .confirm-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.12); display: none; align-items: center; justify-content: center; z-index: 99998; padding: 18px; }
        .confirm-overlay.show { display: flex; }
        .confirm-modal { width: 100%; max-width: 450px; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 18px 45px rgba(15,23,42,0.18); }
        .confirm-header { display: flex; align-items: center; justify-content: space-between; padding: 14px 14px; border-bottom: 1px solid #eef2ff; }
        .confirm-title { margin: 0; font-weight: 900; font-size: 18px; color: #111827; }
        .confirm-close { width: 36px; height: 36px; border-radius: 10px; border: 1px solid #eef2ff; background: #fff; display: flex; align-items: center; justify-content: center; color: #ef4444; }
        .confirm-body { padding: 14px; }
        .confirm-grid { display: grid; grid-template-columns: 1fr 1fr; border: 1px solid #eef2ff; border-radius: 12px; overflow: hidden; }
        .confirm-cell { padding: 12px; }
        .confirm-cell + .confirm-cell { border-left: 1px solid #eef2ff; }
        .confirm-label { font-size: 12px; font-weight: 900; color: #6b7280; margin: 0 0 6px; }
        .confirm-value { font-size: 16px; font-weight: 900; color: #111827; margin: 0; }
        .confirm-summary { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 14px; }
        .summary-box { border: 1px solid #eef2ff; border-radius: 12px; padding: 12px; background: #f8fbff; }
        .summary-title { margin: 0; font-size: 12px; font-weight: 900; color: #6b7280; }
        .summary-amount { margin: 6px 0 0; font-size: 18px; font-weight: 900; color: #111827; }
        .confirm-footer { padding: 14px; border-top: 1px solid #eef2ff; background: #fff; }
        .hold-area { user-select: none; -webkit-user-select: none; }
        .hold-progress { height: 5px; width: 100%; background: #eef2ff; border-radius: 999px; overflow: hidden; margin: 0 0 10px; }
        .hold-bar { height: 100%; width: 0%; background: linear-gradient(90deg, #0b57d0, #2b7bff); border-radius: 999px; transition: width 0.05s linear; }
        .hint { text-align: center; font-size: 12px; color: #6b7280; font-weight: 900; }

        .confirm-state { display: none; align-items: center; justify-content: center; padding: 18px 14px; flex-direction: column; gap: 12px; }
        .confirm-state.show { display: flex; }
        .loading-dots { display: inline-flex; gap: 6px; }
        .loading-dots span { width: 8px; height: 8px; background: #0b57d0; border-radius: 50%; animation: bounce 0.8s infinite ease-in-out; }
        .loading-dots span:nth-child(2) { animation-delay: 0.12s; }
        .loading-dots span:nth-child(3) { animation-delay: 0.24s; }
        @keyframes bounce { 0%, 80%, 100% { transform: translateY(0); opacity: 0.6; } 40% { transform: translateY(-6px); opacity: 1; } }
    </style>
</head>
<body>

<div class="withdraw-container">
    <div class="topbar">
        <h1 class="page-title">Withdraw</h1>
    </div>

    <div class="balance-card">
        <p>বর্তমান ব্যালেন্স</p>
        <h2 id="currentBalance">Tk 0.00</h2>
    </div>

    <div class="card-box">
        <div id="wdAlert" class="alert alert-warning alert-box" role="alert"></div>

        <div class="mb-3">
            <label class="form-label">Withdraw Amount</label>
            <div class="input-wrap">
                <i class="fa-solid fa-bangladeshi-taka-sign input-icon"></i>
                <input id="wdAmount" type="number" class="form-control" placeholder="Amount" min="0" step="1" inputmode="numeric">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Method</label>
            <div class="input-wrap">
                <i class="fa-solid fa-wallet input-icon"></i>
                <select id="wdMethod" class="form-control" style="padding-left: 38px;">
                    <option value="bkash">bKash</option>
                    <option value="nagad">Nagad</option>
                    <option value="rocket">Rocket</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Wallet Number</label>
            <div class="input-wrap">
                <i class="fa-solid fa-phone input-icon"></i>
                <input id="wdWallet" type="tel" class="form-control" placeholder="01XXXXXXXXX" inputmode="numeric" autocomplete="tel" maxlength="11">
            </div>
            <div id="wdWalletError" style="display:none; margin-top:8px; font-size:12px; font-weight:900; color:#dc2626;"></div>
        </div>

        <button id="wdSubmit" class="primary-btn" type="button">Submit Withdraw</button>

        <div class="mt-3" style="font-size: 12px; color: #6b7280; line-height: 1.6;">
            Withdraw request পাঠানোর পর যাচাই করে approve করা হবে।
        </div>
    </div>

    <?php include 'bottom_nav.php'; ?>
</div>

<div id="loader" class="loading-overlay">
    <div class="spinner-border text-primary" role="status" aria-hidden="true"></div>
</div>

<div id="confirmOverlay" class="confirm-overlay" aria-hidden="true">
    <div class="confirm-modal" role="dialog" aria-modal="true">
        <div class="confirm-header">
            <p class="confirm-title">উইথড্র নিশ্চিত করুন</p>
            <button id="confirmClose" type="button" class="confirm-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div id="confirmBody" class="confirm-body">
            <div class="confirm-grid">
                <div class="confirm-cell">
                    <p class="confirm-label">Method</p>
                    <p id="cMethod" class="confirm-value">-</p>
                </div>
                <div class="confirm-cell">
                    <p class="confirm-label">Number</p>
                    <p id="cNumber" class="confirm-value">-</p>
                </div>
            </div>

            <div class="confirm-summary">
                <div class="summary-box">
                    <p class="summary-title">সর্বমোট</p>
                    <p id="cAmount" class="summary-amount">৳0</p>
                </div>
                <div class="summary-box">
                    <p class="summary-title">নতুন ব্যালেন্স</p>
                    <p id="cNewBalance" class="summary-amount">৳0</p>
                </div>
            </div>
        </div>
        <div class="confirm-footer">
            <div id="holdArea" class="hold-area">
                <div class="hold-progress"><div id="holdBar" class="hold-bar"></div></div>
                <div id="holdHint" class="hint">উইথড্র করতে টাপ করে ধরে রাখুন</div>
            </div>
            <div id="confirmLoading" class="confirm-state" aria-hidden="true">
                <div class="loading-dots" aria-label="Loading">
                    <span></span><span></span><span></span>
                </div>
            </div>
            <div id="confirmNotice" class="confirm-state" aria-hidden="true">
                <div class="alert alert-success mb-0" role="alert" style="border-radius: 12px; font-size: 13px; font-weight: 900;">
                    Withdraw request সফলভাবে পাঠানো হয়েছে
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { getFirestore, doc, getDoc, runTransaction, serverTimestamp, collection, query, where, limit, getDocs } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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

    const wdWalletEl = document.getElementById('wdWallet');
    const wdWalletErrorEl = document.getElementById('wdWalletError');
    const wdSubmitBtn = document.getElementById('wdSubmit');

    function normalizeDigitsOnly(v) {
        return String(v || '').replace(/\D+/g, '');
    }

    function validateBdWalletNumber(raw) {
        const wallet = normalizeDigitsOnly(raw);
        if (!wallet) return { ok: false, wallet, msg: 'Wallet number দিন।' };
        if (wallet.length > 11) return { ok: false, wallet: wallet.slice(0, 11), msg: 'সর্বোচ্চ ১১ ডিজিট হবে।' };
        if (wallet.length !== 11) return { ok: false, wallet, msg: '১১ ডিজিট নাম্বার দিন।' };
        if (!/^01[3-9]\d{8}$/.test(wallet)) return { ok: false, wallet, msg: 'নাম্বার 013/014/015/016/017/018/019 দিয়ে শুরু হতে হবে।' };
        return { ok: true, wallet, msg: '' };
    }

    function setWalletError(msg) {
        if (!wdWalletErrorEl) return;
        if (msg) {
            wdWalletErrorEl.textContent = msg;
            wdWalletErrorEl.style.display = 'block';
        } else {
            wdWalletErrorEl.textContent = '';
            wdWalletErrorEl.style.display = 'none';
        }
    }

    function refreshWalletValidity() {
        if (!wdWalletEl || !wdSubmitBtn) return true;
        const res = validateBdWalletNumber(wdWalletEl.value);
        if (wdWalletEl.value !== res.wallet) wdWalletEl.value = res.wallet;
        setWalletError(res.ok ? '' : res.msg);
        wdSubmitBtn.disabled = !res.ok;
        return res.ok;
    }

    if (wdWalletEl) {
        wdWalletEl.addEventListener('input', refreshWalletValidity);
        wdWalletEl.addEventListener('blur', refreshWalletValidity);
    }
    refreshWalletValidity();

    const wdAlert = document.getElementById('wdAlert');
    const loader = document.getElementById('loader');

    function showAlert(message, type = 'warning') {
        wdAlert.classList.remove('alert-warning', 'alert-danger', 'alert-success', 'alert-info');
        wdAlert.classList.add(`alert-${type}`);
        wdAlert.textContent = message;
        wdAlert.classList.add('show');
    }

    function clearAlert() {
        wdAlert.textContent = '';
        wdAlert.classList.remove('show');
    }

    function setLoading(isLoading) {
        loader.style.display = isLoading ? 'flex' : 'none';
    }

    let currentUser = null;
    let currentBalance = 0;
    let pendingWithdraw = null;
    let hasPendingWithdraw = false;

    async function refreshPendingWithdrawState(uid) {
        if (!uid) return false;
        try {
            const qy = query(collection(db, 'withdraw_requests'), where('uid', '==', uid), where('status', '==', 'pending'), limit(1));
            const snap = await getDocs(qy);
            hasPendingWithdraw = !snap.empty;
        } catch (e) {
            hasPendingWithdraw = false;
        }

        if (wdSubmitBtn) wdSubmitBtn.disabled = hasPendingWithdraw;
        if (hasPendingWithdraw) {
            showAlert('আপনার একটি Withdraw Request Pending আছে। Approve/Reject না হওয়া পর্যন্ত নতুন Withdraw Request করা যাবে না।', 'warning');
        }
        return hasPendingWithdraw;
    }

    const confirmOverlay = document.getElementById('confirmOverlay');
    const confirmClose = document.getElementById('confirmClose');
    const confirmBody = document.getElementById('confirmBody');
    const holdArea = document.getElementById('holdArea');
    const holdBar = document.getElementById('holdBar');
    const holdHint = document.getElementById('holdHint');
    const confirmLoading = document.getElementById('confirmLoading');
    const confirmNotice = document.getElementById('confirmNotice');

    let holdStartAt = null;
    let holdRaf = null;
    let holdDone = false;
    let isHolding = false;
    const HOLD_MS = 4000;
    const NOTICE_CLOSE_MS = 1800;

    function resetConfirmUI() {
        holdStartAt = null;
        holdDone = false;
        isHolding = false;
        if (holdRaf) {
            cancelAnimationFrame(holdRaf);
            holdRaf = null;
        }
        holdBar.style.width = '0%';
        holdHint.textContent = 'উইথড্র করতে টাপ করে ধরে রাখুন';
        confirmBody.style.display = '';
        holdArea.style.display = '';
        confirmLoading.classList.remove('show');
        confirmLoading.setAttribute('aria-hidden', 'true');
        confirmLoading.style.display = 'none';
        if (confirmNotice) {
            confirmNotice.classList.remove('show');
            confirmNotice.setAttribute('aria-hidden', 'true');
            confirmNotice.style.display = 'none';
        }
    }

    function openConfirmModal({ methodLabel, wallet, amount }) {
        resetConfirmUI();
        pendingWithdraw = { methodLabel, wallet, amount };
        document.getElementById('cMethod').textContent = methodLabel;
        document.getElementById('cNumber').textContent = wallet;
        document.getElementById('cAmount').textContent = `৳${amount}`;
        const nb = Math.max(0, currentBalance - amount);
        document.getElementById('cNewBalance').textContent = `৳${nb.toFixed(2)}`;

        confirmOverlay.classList.add('show');
        confirmOverlay.setAttribute('aria-hidden', 'false');
    }

    function closeConfirmModal() {
        confirmOverlay.classList.remove('show');
        confirmOverlay.setAttribute('aria-hidden', 'true');
        resetConfirmUI();
        pendingWithdraw = null;
    }

    confirmClose.addEventListener('click', closeConfirmModal);
    confirmOverlay.addEventListener('click', (e) => {
        if (e.target === confirmOverlay) closeConfirmModal();
    });

    async function submitWithdrawRequest() {
        if (!currentUser || !pendingWithdraw) throw new Error('Missing withdraw data');

        const uid = currentUser.uid;
        const amount = Number(pendingWithdraw.amount);
        const method = document.getElementById('wdMethod').value;
        const wallet = String(pendingWithdraw.wallet || '').trim();

        const reqId = `${Date.now()}_${uid}`;
        const userRef = doc(db, 'users', uid);
        const reqRef = doc(db, 'withdraw_requests', reqId);

        const newBalance = await runTransaction(db, async (tx) => {
            const userSnap = await tx.get(userRef);
            const bal = Number((userSnap.exists() ? userSnap.data().balance : 0) ?? 0);
            if (amount > bal) {
                throw new Error('INSUFFICIENT_BALANCE');
            }
            const updated = bal - amount;
            tx.set(userRef, { balance: updated }, { merge: true });
            tx.set(reqRef, {
                uid,
                amount,
                method,
                wallet,
                status: 'pending',
                createdAt: serverTimestamp()
            });
            return updated;
        });

        currentBalance = Number(newBalance ?? 0);
        document.getElementById('currentBalance').textContent = `Tk ${currentBalance.toFixed(2)}`;
        return { reqId };
    }

    function tickHold(now) {
        if (!isHolding || holdDone || holdStartAt === null) return;
        const elapsed = now - holdStartAt;
        const pct = Math.min(100, (elapsed / HOLD_MS) * 100);
        holdBar.style.width = `${pct}%`;

        if (elapsed >= HOLD_MS) {
            holdDone = true;
            isHolding = false;
            holdHint.textContent = 'প্রসেস হচ্ছে...';

            confirmBody.style.display = 'none';
            holdArea.style.display = 'none';
            confirmLoading.classList.add('show');
            confirmLoading.setAttribute('aria-hidden', 'false');
            confirmLoading.style.display = 'flex';

            const opStart = Date.now();
            submitWithdrawRequest().then(({ reqId }) => {
                const elapsed = Date.now() - opStart;
                const waitLoading = Math.max(1200 - elapsed, 0);

                window.setTimeout(() => {
                    confirmLoading.classList.remove('show');
                    confirmLoading.setAttribute('aria-hidden', 'true');
                    confirmLoading.style.display = 'none';
                    if (confirmNotice) {
                        confirmNotice.classList.add('show');
                        confirmNotice.setAttribute('aria-hidden', 'false');
                        confirmNotice.style.display = 'flex';
                    } else {
                        showAlert('Withdraw request সফলভাবে পাঠানো হয়েছে', 'success');
                        window.setTimeout(() => clearAlert(), NOTICE_CLOSE_MS);
                    }

                    window.setTimeout(() => {
                        closeConfirmModal();
                        document.getElementById('wdAmount').value = '';
                        document.getElementById('wdWallet').value = '';
                    }, NOTICE_CLOSE_MS);
                }, waitLoading);
            }).catch((e) => {
                confirmLoading.classList.remove('show');
                confirmLoading.setAttribute('aria-hidden', 'true');

                if (String(e?.message || '') === 'INSUFFICIENT_BALANCE') {
                    showAlert('আপনার ব্যালেন্স পর্যাপ্ত নয়।', 'danger');
                } else {
                    showAlert('Request submit হয়নি। আবার চেষ্টা করুন।', 'danger');
                }

                closeConfirmModal();
            });
            return;
        }

        holdRaf = requestAnimationFrame(tickHold);
    }

    function startHold(e) {
        if (holdDone) return;
        e.preventDefault();
        isHolding = true;
        holdStartAt = performance.now();
        if (holdRaf) cancelAnimationFrame(holdRaf);
        holdRaf = requestAnimationFrame(tickHold);
    }

    function endHold(e) {
        if (!isHolding || holdDone) return;
        e.preventDefault();
        isHolding = false;
        holdStartAt = null;
        if (holdRaf) {
            cancelAnimationFrame(holdRaf);
            holdRaf = null;
        }
        holdBar.style.width = '0%';
    }

    holdArea.addEventListener('pointerdown', startHold);
    holdArea.addEventListener('pointerup', endHold);
    holdArea.addEventListener('pointercancel', endHold);
    holdArea.addEventListener('pointerleave', endHold);

    onAuthStateChanged(auth, async (user) => {
        if (!user) {
            window.location.href = 'auth.php';
            return;
        }

        currentUser = user;
        setLoading(true);
        try {
            const snap = await getDoc(doc(db, 'users', user.uid));
            const data = snap.exists() ? snap.data() : {};
            currentBalance = Number(data.balance ?? 0);
            document.getElementById('currentBalance').textContent = `Tk ${currentBalance.toFixed(2)}`;
            await refreshPendingWithdrawState(user.uid);
        } finally {
            setLoading(false);
        }
    });

    document.getElementById('wdSubmit').addEventListener('click', async () => {
        clearAlert();
        if (!currentUser) return;

        if (hasPendingWithdraw) {
            showAlert('আপনার একটি Withdraw Request Pending আছে। Approve/Reject না হওয়া পর্যন্ত নতুন Withdraw Request করা যাবে না।', 'warning');
            return;
        }

        const amount = Number(document.getElementById('wdAmount').value || 0);
        const method = document.getElementById('wdMethod').value;
        const methodLabel = document.getElementById('wdMethod').selectedOptions[0]?.textContent || method;
        const walletRaw = (document.getElementById('wdWallet').value || '').trim();
        const walletCheck = validateBdWalletNumber(walletRaw);
        if (wdWalletEl && wdWalletEl.value !== walletCheck.wallet) wdWalletEl.value = walletCheck.wallet;
        setWalletError(walletCheck.ok ? '' : walletCheck.msg);
        if (!walletCheck.ok) {
            showAlert(walletCheck.msg, 'danger');
            return;
        }
        const wallet = walletCheck.wallet;

        if (!amount || amount <= 0) {
            showAlert('সঠিক amount লিখুন।');
            return;
        }

        if (amount > currentBalance) {
            showAlert('আপনার ব্যালেন্স পর্যাপ্ত নয়।', 'danger');
            return;
        }

        openConfirmModal({ methodLabel, wallet, amount });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
