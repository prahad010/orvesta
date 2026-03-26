<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <!-- Zoom Disable করার জন্য নিচের লাইনটি গুরুত্বপূর্ণ -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Orvesta - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: sans-serif; -webkit-user-select: none; user-select: none; }
        .main-container { max-width: 450px; margin: 0 auto; background: #fff; min-height: 100vh; padding-bottom: 80px; }
        
        /* স্লাইডার: ১৬:৯ এবং দুই সাইডে ফাঁকা */
        .slider-section { padding: 15px; }
        .carousel-item { aspect-ratio: 16 / 9; overflow: hidden; border-radius: 12px; background: #eee; }
        .carousel-item img { width: 100%; height: 100%; object-fit: cover; }
        
        /* স্লাইডার ডট বা ইন্ডিকেটর */
        .carousel-indicators [data-bs-target] { width: 8px; height: 8px; border-radius: 50%; background-color: #000; }

        /* মেনু অপশন */
        .menu-grid { display: flex; justify-content: space-around; padding: 15px 10px; text-align: center; }
        .icon-box { width: 50px; height: 50px; background: linear-gradient(135deg, #4481eb, #04befe); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 5px; color: white; font-size: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .menu-item { text-decoration: none; color: #333; flex: 1; font-size: 11px; font-weight: bold; }

        /* ইনভেস্টমেন্ট কার্ড ডিজাইন */
        #plans-container { padding: 0 15px 10px; }
        .plan-card { background: #fff; border-radius: 18px; margin: 12px 0; overflow: hidden; box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08); border: 1px solid rgba(2, 6, 23, 0.06); }
        .plan-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 14px 12px; background: linear-gradient(135deg, rgba(68,129,235,0.10), rgba(4,190,254,0.10)); }
        .plan-header { display: flex; align-items: center; gap: 12px; margin: 0; min-width: 0; }
        .plan-img { width: 56px; height: 56px; border-radius: 14px; object-fit: cover; flex: 0 0 auto; background: #eef2ff; border: 1px solid rgba(2, 6, 23, 0.06); }
        .plan-title { font-size: 15px; font-weight: 900; color: #0f172a; margin: 0; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .plan-sub { margin-top: 2px; font-size: 12px; font-weight: 800; color: #64748b; }
        .plan-badge { flex: 0 0 auto; display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 900; background: #0ea5e9; color: #fff; box-shadow: 0 8px 18px rgba(14, 165, 233, 0.25); }
        .plan-body { padding: 12px 14px 14px; }
        .plan-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .plan-meta { background: #f8fafc; border: 1px solid rgba(2, 6, 23, 0.06); border-radius: 14px; padding: 10px; }
        .info-label { display: block; color: #64748b; font-size: 11px; font-weight: 900; margin-bottom: 2px; }
        .info-value { display: block; font-weight: 900; color: #0f172a; font-size: 13px; }
        .income-green { color: #16a34a !important; }
        .plan-actions { margin-top: 12px; }
        .btn-invest { width: 100%; background: linear-gradient(135deg, #1a237e, #3f51b5); color: #fff; border: none; padding: 11px 12px; border-radius: 14px; font-weight: 900; letter-spacing: 0.2px; box-shadow: 0 10px 22px rgba(26, 35, 126, 0.22); }
        .btn-invest:active { transform: translateY(1px); }
        .plan-card:hover { box-shadow: 0 14px 34px rgba(15, 23, 42, 0.12); }

        /* Buy Modal - Mobile Friendly */
        #buyModal .modal-dialog { width: calc(100vw - 24px); max-width: 420px; margin: 12px auto; }
        #buyModal .modal-dialog-centered { min-height: calc(100% - 24px); }
        #buyModal .modal-content { border-radius: 16px; }
        #buyModal .modal-body { max-height: calc(100vh - 220px); overflow-y: auto; }
        #buyModal .modal-header { border-bottom: 1px solid #eef2ff !important; }
        #buyModal .modal-footer { border-top: 1px solid #eef2ff !important; }
        .buy-summary { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .buy-cell { background: #f8fafc; border: 1px solid rgba(2, 6, 23, 0.06); border-radius: 14px; padding: 10px; }
        .buy-label { font-size: 11px; font-weight: 900; color: #64748b; margin-bottom: 2px; }
        .buy-value { font-size: 14px; font-weight: 900; color: #0f172a; }
        .buy-green { color: #16a34a; }
        .buy-hold-wrap { flex: 1; width: 100%; max-width: none; }
        .buy-hold-progress { height: 5px; width: 100%; background: #eef2ff; border-radius: 999px; overflow: hidden; margin: 0 0 8px; }
        .buy-hold-bar { height: 100%; width: 0%; background: linear-gradient(90deg, #1a237e, #3f51b5); border-radius: 999px; transition: width 0.05s linear; }
        .buy-hold-area { width: 100%; background: linear-gradient(135deg, #1a237e, #3f51b5); color: #fff; border-radius: 14px; padding: 10px 12px; font-weight: 900; text-align: center; user-select: none; -webkit-user-select: none; box-shadow: 0 10px 22px rgba(26, 35, 126, 0.22); }
        .buy-hold-area:active { transform: translateY(1px); }
        @media (max-width: 360px) {
            #buyModal .modal-dialog { width: calc(100vw - 16px); margin: 8px auto; }
        }

        /* Bootstrap modal open করলে body padding-right দেয়, এতে fixed elements jump করতে পারে */
        body.modal-open { padding-right: 0 !important; }

        /* Modal open হলে fixed bottom nav যেন modal/backdrop এর উপর না আসে */
        body.modal-open .bottom-nav { z-index: 1040; pointer-events: none; }
    </style>
</head>
<body>

<div class="main-container">
    <!-- স্লাইডার (৩ সেকেন্ড বিরতি) -->
    <div class="slider-section">
        <div id="mainSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-indicators" id="slider-dots"></div>
            <div class="carousel-inner" id="slider-content">
                <div class="carousel-item active"><div class="d-flex justify-content-center align-items-center h-100">Loading...</div></div>
            </div>
        </div>
    </div>
    
    <!-- ৫টি অপশন মেনু -->
    <div class="menu-grid">
        <a href="deposit.php" class="menu-item"><div class="icon-box"><i class="fa-solid fa-download"></i></div><p>ডিপোজিট</p></a>
        <a href="withdraw.php" class="menu-item"><div class="icon-box"><i class="fa-solid fa-right-left"></i></div><p>উইথড্র</p></a>
        <a href="help.php" class="menu-item"><div class="icon-box"><i class="fa-solid fa-headset"></i></div><p>সাপোর্ট</p></a>
        <a href="bonus.php" class="menu-item"><div class="icon-box"><i class="fa-solid fa-gift"></i></div><p>বোনাস</p></a>
        <a href="invite.php" class="menu-item"><div class="icon-box"><i class="fa-solid fa-user-plus"></i></div><p>Invite</p></a>
    </div>

    <!-- ইনভেস্টমেন্ট কার্ড এরিয়া -->
    <div id="plans-container">
        <!-- Firebase থেকে ডাটা এখানে আসবে -->
    </div>
</div>

<div class="modal fade" id="buyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header" style="border-bottom: 1px solid #f1f1f1;">
                <h5 class="modal-title" style="font-weight: 900;">Confirm Investment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div style="font-weight:800;" id="buyPlanTitle">-</div>
                <div class="buy-summary mt-3">
                    <div class="buy-cell">
                        <div class="buy-label">Price</div>
                        <div class="buy-value" id="buyPlanPrice">Tk 0.00</div>
                    </div>
                    <div class="buy-cell">
                        <div class="buy-label">Daily Income</div>
                        <div class="buy-value buy-green" id="buyPlanIncome">Tk 0.00</div>
                    </div>
                    <div class="buy-cell">
                        <div class="buy-label">Validity</div>
                        <div class="buy-value" id="buyPlanDays">0 দিন</div>
                    </div>
                </div>
                <div class="alert alert-danger mt-3" id="buyErr" style="display:none; margin-bottom:0;"></div>
                <div class="alert alert-success mt-3" id="buyOk" style="display:none; margin-bottom:0;"></div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #f1f1f1;">
                <div class="buy-hold-wrap">
                    <div class="buy-hold-progress"><div id="buyHoldBar" class="buy-hold-bar"></div></div>
                    <div id="buyHoldArea" class="buy-hold-area" role="button" tabindex="0" aria-label="Hold to confirm">
                        <span id="buyHoldHint">কনফার্ম করতে ট্যাপ করে ধরে রাখুন</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'bottom_nav.php'; ?>

<script type="module">
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
  import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
  import { getFirestore, collection, onSnapshot, query, orderBy, doc, runTransaction, serverTimestamp, increment } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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
  const db = getFirestore(app);
  const auth = getAuth(app);

  let currentUser = null;
  onAuthStateChanged(auth, (u) => {
    if (!u) {
      window.location.href = 'auth.php';
      return;
    }
    currentUser = u;
  });

  const sliderImages = [
    "IMG-25022026.jpeg",
    "IMG-25022026.jpeg",
    "IMG-25022026.jpeg",
    "IMG-25022026.jpeg"
  ];

  const sliderContent = document.getElementById('slider-content');
  const sliderDots = document.getElementById('slider-dots');
  let itemsHtml = "";
  let dotsHtml = "";

  sliderImages.forEach((url, index) => {
    itemsHtml += `<div class="carousel-item ${index === 0 ? 'active' : ''}"><img src="${url}"></div>`;
    dotsHtml += `<button type="button" data-bs-target="#mainSlider" data-bs-slide-to="${index}" class="${index === 0 ? 'active' : ''}"></button>`;
  });

  sliderContent.innerHTML = itemsHtml;
  sliderDots.innerHTML = dotsHtml;

  // ইনভেস্টমেন্ট প্ল্যান লোড করা
  const plansQuery = query(collection(db, "investment_plans"), orderBy("createdAt", "asc"));
  onSnapshot(plansQuery, (snapshot) => {
    const container = document.getElementById('plans-container');
    let html = "";
    snapshot.docs.forEach(doc => {
      const p = doc.data();
      html += `
        <div class="plan-card">
            <div class="plan-top">
                <div class="plan-header">
                    <img src="${p.image_url}" class="plan-img" onerror="this.style.display='none'">
                    <div style="min-width:0;">
                        <h2 class="plan-title">${p.title}</h2>
                        <div class="plan-sub">Popular Plan</div>
                    </div>
                </div>
                <div class="plan-badge"><i class="fa-solid fa-tag"></i><span>Tk ${p.price}</span></div>
            </div>
            <div class="plan-body">
                <div class="plan-grid">
                    <div class="plan-meta">
                        <span class="info-label">দৈনিক আয়</span>
                        <span class="info-value income-green">Tk ${p.daily_income}</span>
                    </div>
                    <div class="plan-meta">
                        <span class="info-label">মেয়াদ</span>
                        <span class="info-value">${p.validity} দিন</span>
                    </div>
                </div>
                <div class="plan-actions">
                    <button class="btn-invest" data-plan-id="${doc.id}"><i class="fa-solid fa-circle-play me-1"></i>বিনিয়োগ শুরু করুন</button>
                </div>
            </div>
        </div>
      `;
    });
    container.innerHTML = html;

    container.querySelectorAll('.btn-invest').forEach((btn) => {
      btn.addEventListener('click', () => {
        const planId = btn.getAttribute('data-plan-id');
        const planDoc = snapshot.docs.find(d => d.id === planId);
        if (!planDoc) return;

        const p = planDoc.data() || {};
        openBuyModal({
          planId,
          title: String(p.title || ''),
          price: Number(p.price || 0),
          daily_income: Number(p.daily_income || 0),
          validity: Number(p.validity || 0)
        });
      });
    });
  });

  let buyModal;
  let pendingPlan = null;
  const elTitle = document.getElementById('buyPlanTitle');
  const elPrice = document.getElementById('buyPlanPrice');
  const elIncome = document.getElementById('buyPlanIncome');
  const elDays = document.getElementById('buyPlanDays');
  const elErr = document.getElementById('buyErr');
  const elOk = document.getElementById('buyOk');
  const buyHoldArea = document.getElementById('buyHoldArea');
  const buyHoldBar = document.getElementById('buyHoldBar');
  const buyHoldHint = document.getElementById('buyHoldHint');
  let buyHolding = false;
  let buyHoldStartAt = null;
  let buyHoldRaf = null;
  let buyHoldDone = false;
  let buyInProgress = false;
  const BUY_HOLD_MS = 2500;

  function setBuyMsg(type, msg) {
    elErr.style.display = 'none';
    elOk.style.display = 'none';
    if (!msg) return;
    if (type === 'error') {
      elErr.textContent = msg;
      elErr.style.display = 'block';
    } else {
      elOk.textContent = msg;
      elOk.style.display = 'block';
    }
  }

  function openBuyModal(plan) {
    pendingPlan = plan;
    setBuyMsg('', '');
    buyInProgress = false;
    buyHoldDone = false;
    buyHolding = false;
    buyHoldStartAt = null;
    if (buyHoldRaf) {
      cancelAnimationFrame(buyHoldRaf);
      buyHoldRaf = null;
    }
    if (buyHoldBar) buyHoldBar.style.width = '0%';
    if (buyHoldHint) buyHoldHint.textContent = 'কনফার্ম করতে ট্যাপ করে ধরে রাখুন';

    elTitle.textContent = plan.title || '-';
    elPrice.textContent = `Tk ${Number(plan.price || 0).toFixed(2)}`;
    elIncome.textContent = `Tk ${Number(plan.daily_income || 0).toFixed(2)}`;
    elDays.textContent = `${Number(plan.validity || 0)} দিন`;

    if (!buyModal) buyModal = new bootstrap.Modal(document.getElementById('buyModal'));
    buyModal.show();
  }

  async function submitInvestment() {
    if (!pendingPlan) return;
    if (buyInProgress) return;
    buyInProgress = true;
    setBuyMsg('', '');

    if (!currentUser) {
      setBuyMsg('error', 'Buy করতে হলে আগে লগইন করুন।');
      buyInProgress = false;
      setTimeout(() => { window.location.href = 'auth.php'; }, 700);
      return;
    }

    const uid = currentUser.uid;
    const price = Number(pendingPlan.price || 0);
    if (!(price > 0)) {
      setBuyMsg('error', 'Invalid price.');
      buyInProgress = false;
      return;
    }

    if (buyHoldHint) buyHoldHint.textContent = 'প্রসেস হচ্ছে...';

    try {
      const userRef = doc(db, 'users', uid);
      const pubRef = doc(db, 'public_users', uid);
      const investId = `${Date.now()}_${uid}`;
      const investRef = doc(db, 'investments', investId);

      const activePlanRef = doc(db, 'users', uid, 'active_plans', String(pendingPlan.planId));

      await runTransaction(db, async (tx) => {
        const userSnap = await tx.get(userRef);
        const pubSnap = await tx.get(pubRef);
        const userData = userSnap.exists() ? (userSnap.data() || {}) : {};
        const bal = Number(userData.balance ?? 0);
        const pubData = pubSnap.exists() ? (pubSnap.data() || {}) : {};
        const currentTotalInvest = Number(pubData.totalInvest ?? 0);

        const nowMs = Date.now();
        const activeSnap = await tx.get(activePlanRef);
        if (activeSnap.exists()) {
          const endAtMs = Number(activeSnap.data().endAtMs ?? 0);
          const status = String(activeSnap.data().status ?? '');
          if (status === 'active' && endAtMs > nowMs) {
            throw new Error('ALREADY_ACTIVE');
          }
        }

        if (bal < price) {
          throw new Error('INSUFFICIENT');
        }

        const settingsRef = doc(db, 'meta', 'referral_settings');
        const settingsSnap = await tx.get(settingsRef);
        const settings = settingsSnap.exists() ? (settingsSnap.data() || {}) : {};
        const lvl1Pct = Number(settings.investL1Percent ?? settings.investLevel1Percent ?? 0);
        const lvl2Pct = Number(settings.investL2Percent ?? settings.investLevel2Percent ?? 0);
        const lvl3Pct = Number(settings.investL3Percent ?? settings.investLevel3Percent ?? 0);

        const getUplineUid = async (uidX) => {
          if (!uidX) return null;
          const snapX = await tx.get(doc(db, 'public_users', uidX));
          if (!snapX.exists()) return null;
          return String((snapX.data() || {}).referredBy || '') || null;
        };

        const l1 = String(userData.referredBy || '') || null;
        const l2 = l1 ? await getUplineUid(l1) : null;
        const l3 = l2 ? await getUplineUid(l2) : null;

        const paidUplines = new Set();

        const creditCommission = (toUid, level, pct) => {
          const percent = Number(pct || 0);
          if (!toUid || !(percent > 0)) return;
          if (toUid === uid) return;
          if (paidUplines.has(toUid)) return;
          const amount = Math.round(((price * percent) / 100) * 100) / 100;
          if (!(amount > 0)) return;
          paidUplines.add(toUid);
          const toRef = doc(db, 'users', toUid);
          tx.set(toRef, { balance: increment(amount) }, { merge: true });

          const logRef = doc(collection(db, 'commissions'));
          tx.set(logRef, {
            type: 'investment',
            level,
            percent,
            fromUid: uid,
            toUid,
            investId,
            amount,
            createdAt: serverTimestamp()
          });
        };

        const startMs = nowMs;
        const validityDays = Number(pendingPlan.validity || 0);
        const endMs = startMs + (validityDays > 0 ? validityDays : 0) * 24 * 60 * 60 * 1000;

        tx.set(userRef, { balance: bal - price }, { merge: true });
        if (!pubSnap.exists()) {
          tx.set(pubRef, {
            uid,
            serialId: Number(userData.serialId ?? 0) || 0,
            referralCode: Number(userData.referralCode ?? userData.serialId ?? 0) || 0,
            name: String(userData.name ?? ''),
            pfp_id: userData.pfp_id ?? null,
            cover_id: userData.cover_id ?? null,
            referredBy: userData.referredBy ?? null,
            totalInvest: price,
            createdAt: serverTimestamp(),
            updatedAt: serverTimestamp()
          });
        } else {
          tx.set(pubRef, { totalInvest: currentTotalInvest + price, updatedAt: serverTimestamp() }, { merge: true });
        }

        creditCommission(l1, 1, lvl1Pct);
        creditCommission(l2, 2, lvl2Pct);
        creditCommission(l3, 3, lvl3Pct);
        tx.set(investRef, {
          id: investId,
          uid,
          planId: pendingPlan.planId,
          title: pendingPlan.title,
          price,
          daily_income: Number(pendingPlan.daily_income || 0),
          validity: validityDays,
          status: 'active',
          startAtMs: startMs,
          endAtMs: endMs,
          createdAt: serverTimestamp()
        });

        tx.set(activePlanRef, {
          uid,
          planId: pendingPlan.planId,
          title: pendingPlan.title,
          price,
          daily_income: Number(pendingPlan.daily_income || 0),
          validity: validityDays,
          status: 'active',
          startAtMs: startMs,
          endAtMs: endMs,
          creditedDays: 0,
          updatedAt: serverTimestamp()
        }, { merge: true });
      });

      setBuyMsg('success', 'Investment success!');
      if (buyHoldHint) buyHoldHint.textContent = 'সম্পন্ন হয়েছে';
      window.setTimeout(() => {
        try { buyModal.hide(); } catch(e) {}
        window.location.href = 'income.php';
      }, 700);
    } catch (e) {
      const msg = (e && e.message === 'INSUFFICIENT')
        ? 'আপনার ব্যালেন্স পর্যাপ্ত নয়।'
        : (e && e.message === 'ALREADY_ACTIVE')
          ? 'এই প্ল্যানটি আপনার কাছে Active আছে। Expire না হওয়া পর্যন্ত আবার Buy করা যাবে না।'
          : 'Buy failed. আবার চেষ্টা করুন।';
      setBuyMsg('error', msg);
      buyInProgress = false;
      buyHoldDone = false;
      if (buyHoldBar) buyHoldBar.style.width = '0%';
      if (buyHoldHint) buyHoldHint.textContent = 'কনফার্ম করতে ট্যাপ করে ধরে রাখুন';
    }
  }

  function tickBuyHold(now) {
    if (!buyHolding || buyHoldDone || buyHoldStartAt === null) return;
    const elapsed = now - buyHoldStartAt;
    const pct = Math.min(100, (elapsed / BUY_HOLD_MS) * 100);
    if (buyHoldBar) buyHoldBar.style.width = `${pct}%`;
    if (elapsed >= BUY_HOLD_MS) {
      buyHoldDone = true;
      buyHolding = false;
      submitInvestment();
      return;
    }
    buyHoldRaf = requestAnimationFrame(tickBuyHold);
  }

  function startBuyHold(e) {
    if (buyHoldDone || buyInProgress) return;
    e.preventDefault();
    buyHolding = true;
    buyHoldStartAt = performance.now();
    if (buyHoldRaf) cancelAnimationFrame(buyHoldRaf);
    buyHoldRaf = requestAnimationFrame(tickBuyHold);
  }

  function endBuyHold(e) {
    if (!buyHolding || buyHoldDone) return;
    e.preventDefault();
    buyHolding = false;
    buyHoldStartAt = null;
    if (buyHoldRaf) {
      cancelAnimationFrame(buyHoldRaf);
      buyHoldRaf = null;
    }
    if (buyHoldBar) buyHoldBar.style.width = '0%';
  }

  buyHoldArea?.addEventListener('pointerdown', startBuyHold);
  buyHoldArea?.addEventListener('pointerup', endBuyHold);
  buyHoldArea?.addEventListener('pointercancel', endBuyHold);
  buyHoldArea?.addEventListener('pointerleave', endBuyHold);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>