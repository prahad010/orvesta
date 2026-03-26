<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-color: #4e73df;
            --secondary-color: #6b7280;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --light-bg: #f8f9fc;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--light-bg);
            margin: 0;
            overflow-x: hidden;
        }

        .mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 999;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: 1000;
            box-shadow: 2px 0 12px rgba(0,0,0,0.12);
            transition: transform 0.25s ease;
        }

        .sidebar-header {
            padding: 18px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            color: #fff;
            font-weight: 900;
            font-size: 18px;
        }

        .sidebar-menu { padding: 14px 0; }

        .menu-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            border: none;
            color: rgba(255,255,255,0.88);
            padding: 12px 18px;
            font-weight: 800;
            text-align: left;
            transition: background 0.2s ease, padding-left 0.2s ease;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.12);
            padding-left: 22px;
            color: #fff;
        }

        .menu-item.active {
            background: rgba(255,255,255,0.2);
            color: #fff;
            border-left: 4px solid #fff;
        }

        .menu-item i { width: 20px; }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .top-header {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #fff;
            padding: 16px 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .menu-toggle {
            display: none;
            border: 1px solid #e5e7eb;
            background: #fff;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            color: #111827;
        }

        .admin-profile { position: relative; }
        .avatar-btn {
            border: 1px solid #e5e7eb;
            background: #fff;
            width: 44px;
            height: 44px;
            border-radius: 999px;
            padding: 0;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .avatar-img { width: 44px; height: 44px; object-fit: cover; display: block; }
        .profile-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            min-width: 240px;
            background: #fff;
            border: 1px solid #eef2ff;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.10);
            border-radius: 14px;
            padding: 12px;
            display: none;
            z-index: 1000;
        }
        .profile-menu.show { display: block; }
        .profile-email { font-weight: 900; font-size: 13px; color: #111827; word-break: break-all; }
        .profile-sub { font-weight: 800; font-size: 12px; color: #6b7280; margin-top: 2px; }
        .profile-sep { height: 1px; background: #eef2ff; margin: 10px 0; }
        .btn-profile-logout { width: 100%; border-radius: 12px; font-weight: 900; }

        .dashboard-container { padding: 18px; }

        .content-section { display: none; }
        .content-section.active { display: block; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.06);
            border-left: 4px solid transparent;
        }

        .stat-card.primary { border-left-color: var(--primary-color); }
        .stat-card.success { border-left-color: var(--success-color); }
        .stat-card.info { border-left-color: var(--info-color); }
        .stat-card.warning { border-left-color: var(--warning-color); }
        .stat-card.danger { border-left-color: var(--danger-color); }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .primary .stat-icon { background: rgba(78, 115, 223, 0.12); color: var(--primary-color); }
        .success .stat-icon { background: rgba(28, 200, 138, 0.12); color: var(--success-color); }
        .info .stat-icon { background: rgba(54, 185, 204, 0.12); color: var(--info-color); }
        .warning .stat-icon { background: rgba(246, 194, 62, 0.16); color: var(--warning-color); }
        .danger .stat-icon { background: rgba(231, 74, 59, 0.12); color: var(--danger-color); }

        .stat-value {
            font-weight: 900;
            font-size: 24px;
            color: #111827;
            margin-top: 10px;
        }

        .stat-label { color: var(--secondary-color); font-weight: 800; font-size: 12px; margin-top: 4px; }

        .card-box {
            background: #fff;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.06);
            margin-bottom: 16px;
        }

        .card-title {
            font-weight: 900;
            font-size: 16px;
            margin: 0 0 14px;
            color: #111827;
        }

        .list-item-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #eef2ff;
            margin-bottom: 10px;
        }

        .list-img { width: 56px; height: 56px; border-radius: 12px; object-fit: cover; }

        #promo-codes .form-control { height: 44px; border-radius: 12px; }
        #promo-codes .btn { height: 44px; border-radius: 12px; }
        #promo-codes .row.g-3 { align-items: end; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: inline-flex; align-items: center; justify-content: center; }
            .mobile-overlay.active { display: block; }
        }
    </style>
</head>
<body>

<div class="mobile-overlay" id="mobileOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header"><i class="fa-solid fa-screwdriver-wrench me-2"></i>Admin Panel</div>
    <div class="sidebar-menu">
        <button class="menu-item active" onclick="showSection(event, 'dashboard')"><i class="fa-solid fa-chart-pie"></i>Dashboard</button>
        <button class="menu-item" onclick="showSection(event, 'investment-plans')"><i class="fa-solid fa-chart-line"></i>Investment Plans</button>
        <button class="menu-item" onclick="showSection(event, 'investments')"><i class="fa-solid fa-briefcase"></i>Investments</button>
        <button class="menu-item" onclick="showSection(event, 'users')"><i class="fa-solid fa-users"></i>Users</button>
        <button class="menu-item" onclick="showSection(event, 'deposits')"><i class="fa-solid fa-money-bill-wave"></i>Deposits</button>
        <button class="menu-item" onclick="showSection(event, 'withdraws')"><i class="fa-solid fa-hand-holding-dollar"></i>Withdraws</button>
        <button class="menu-item" onclick="showSection(event, 'referral-settings')"><i class="fa-solid fa-share-nodes"></i>Referral Settings</button>
        <button class="menu-item" onclick="showSection(event, 'promo-codes')"><i class="fa-solid fa-ticket"></i>Promo Codes</button>
    </div>
</aside>

<main class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-2">
            <button class="menu-toggle" id="menuToggle" type="button"><i class="fa-solid fa-bars"></i></button>
            <div>
                <div style="font-weight:900;">Dashboard</div>
                <div class="text-muted" style="font-size:12px; font-weight:800;">Admin Overview</div>
            </div>
        </div>
        <div class="admin-profile" id="adminProfile" style="display:none;">
            <button class="avatar-btn" id="btnProfile" type="button" aria-label="Profile">
                <img id="adminAvatar" class="avatar-img" alt="Admin" src="" />
            </button>
            <div class="profile-menu" id="profileMenu">
                <div class="profile-email" id="adminEmail">—</div>
                <div class="profile-sub">Admin</div>
                <div class="profile-sep"></div>
                <button class="btn btn-outline-danger btn-profile-logout" id="btnLogout" type="button">Logout</button>
            </div>
        </div>
    </div>

    <div class="dashboard-container">

        <section id="dashboard" class="content-section active">
            <div class="stats-grid">
                <div class="stat-card primary">
                    <div class="stat-top">
                        <div>
                            <div class="stat-value" id="totalUsers">0</div>
                            <div class="stat-label">Total Users</div>
                        </div>
                        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    </div>
                </div>
                <div class="stat-card success">
                    <div class="stat-top">
                        <div>
                            <div class="stat-value" id="activeUsers">0</div>
                            <div class="stat-label">Active Users (30 days)</div>
                        </div>
                        <div class="stat-icon"><i class="fa-solid fa-user-check"></i></div>
                    </div>
                </div>
                <div class="stat-card info">
                    <div class="stat-top">
                        <div>
                            <div class="stat-value" id="activePlans">0</div>
                            <div class="stat-label">Total Active Plan</div>
                        </div>
                        <div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div>
                    </div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-top">
                        <div>
                            <div class="stat-value" id="todayDeposit">৳0</div>
                            <div class="stat-label">Today Deposit</div>
                        </div>
                        <div class="stat-icon"><i class="fa-solid fa-calendar-day"></i></div>
                    </div>
                </div>
                <div class="stat-card success">
                    <div class="stat-top">
                        <div>
                            <div class="stat-value" id="monthlyDeposit">৳0</div>
                            <div class="stat-label">Monthly Deposit</div>
                        </div>
                        <div class="stat-icon"><i class="fa-solid fa-calendar"></i></div>
                    </div>
                </div>
                <div class="stat-card danger">
                    <div class="stat-top">
                        <div>
                            <div class="stat-value" id="totalWithdraw">৳0</div>
                            <div class="stat-label">Total Withdraw</div>
                        </div>
                        <div class="stat-icon"><i class="fa-solid fa-money-bill-transfer"></i></div>
                    </div>
                </div>
            </div>

            <div class="card-box">
                <div class="card-title">Recent Deposits</div>
                <div id="recentActivities" class="text-muted" style="font-weight:800; font-size:13px;">Loading...</div>
            </div>
        </section>

        <section id="investment-plans" class="content-section">
            <div class="card-box">
                <div class="card-title">নতুন ইনভেস্টমেন্ট প্ল্যান যোগ করুন</div>
                <div class="row g-3">
                    <div class="col-md-6"><input type="text" id="pTitle" class="form-control" placeholder="Plan Title"></div>
                    <div class="col-md-6"><input type="number" id="pPrice" class="form-control" placeholder="Price (Tk)"></div>
                    <div class="col-md-6"><input type="number" id="pIncome" class="form-control" placeholder="Daily Income (Tk)"></div>
                    <div class="col-md-6"><input type="number" id="pDays" class="form-control" placeholder="Validity (Days)"></div>
                    <div class="col-12"><input type="text" id="pImg" class="form-control" placeholder="Image URL (optional)"></div>
                    <div class="col-12">
                        <button class="btn btn-primary w-100" id="addPlan" type="button"><i class="fa-solid fa-plus me-1"></i>Save Plan</button>
                    </div>
                </div>
            </div>

            <div class="card-box">
                <div class="card-title">সকল ইনভেস্টমেন্ট প্ল্যান</div>
                <div id="planList" class="text-muted" style="font-weight:800; font-size:13px;">Loading...</div>
            </div>
        </section>

        <section id="users" class="content-section">
            <div class="card-box">
                <div class="d-flex align-items-center justify-content-between gap-2" style="margin-bottom:12px;">
                    <div class="card-title" style="margin:0;">Users</div>
                    <div class="text-muted" style="font-weight:800; font-size:12px;">Top 100</div>
                </div>
                <input id="userSearch" class="form-control" placeholder="Search by User ID / UID / Name / Email" />
                <div class="table-responsive" style="margin-top:12px;">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th class="text-end">Balance</th>
                                <th class="text-end">Status</th>
                                <th class="text-end">Update</th>
                            </tr>
                        </thead>
                        <tbody id="userTableBody"></tbody>
                    </table>
                </div>
                <div id="userEmpty" class="text-muted" style="font-weight:800; font-size:13px; display:none;">No user found.</div>
            </div>
        </section>
        <section id="deposits" class="content-section">
            <div class="card-box">
                <div class="card-title">Deposits Approval</div>
                <div class="row g-2">
                    <div class="col-md-4">
                        <select id="depositStatus" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <input id="depositSearch" class="form-control" placeholder="Search by UID / TrxId" />
                    </div>
                </div>
                <div style="margin-top:12px;" id="depositList" class="text-muted" style="font-weight:800; font-size:13px;">Loading...</div>
            </div>
        </section>
        <section id="withdraws" class="content-section">
            <div class="card-box">
                <div class="card-title">Withdraw Approval</div>
                <div class="row g-2">
                    <div class="col-md-4">
                        <select id="withdrawStatus" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <input id="withdrawSearch" class="form-control" placeholder="Search by User ID / Wallet" />
                    </div>
                </div>
                <div class="table-responsive" style="margin-top:12px;">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>User ID</th>
                                <th>Method</th>
                                <th>Wallet</th>
                                <th class="text-end">Amount</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody id="withdrawTableBody"></tbody>
                    </table>
                </div>
                <div id="withdrawEmpty" class="text-muted" style="font-weight:800; font-size:13px; display:none;">No withdraw found.</div>
            </div>
        </section>

        <section id="referral-settings" class="content-section">
            <div class="card-box">
                <div class="card-title">Referral & Signup Bonus</div>
                <div id="refAlert" class="alert alert-warning" role="alert" style="display:none;border-radius:12px;font-size:13px;font-weight:900;"></div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" style="font-weight:900;">Signup Bonus (Tk)</label>
                        <input type="number" id="refSignupBonus" class="form-control" placeholder="Ex: 10">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-weight:900;">Referrer Commission (Tk)</label>
                        <input type="number" id="refReferrerCommission" class="form-control" placeholder="Ex: 5">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-weight:900;">Referred User Commission (Tk)</label>
                        <input type="number" id="refReferredUserCommission" class="form-control" placeholder="Ex: 3">
                    </div>
                </div>

                <div class="mt-3" style="font-weight:900;">Investment Team Commission (%)</div>
                <div class="row g-3 mt-0">
                    <div class="col-md-4">
                        <label class="form-label" style="font-weight:900;">Level 1 (Direct) %</label>
                        <input type="number" id="refInvestL1" class="form-control" placeholder="Ex: 5">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-weight:900;">Level 2 %</label>
                        <input type="number" id="refInvestL2" class="form-control" placeholder="Ex: 2">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-weight:900;">Level 3 %</label>
                        <input type="number" id="refInvestL3" class="form-control" placeholder="Ex: 1">
                    </div>
                </div>

                <div class="mt-3">
                    <button class="btn btn-primary w-100" id="refSave" type="button" style="font-weight:900;">Save</button>
                    <div class="text-muted mt-2" style="font-weight:800; font-size:12px;">Firestore: meta/referral_settings</div>
                </div>
            </div>

            <div class="card-box">
                <div class="card-title">Current</div>
                <div id="refCurrent" class="text-muted" style="font-weight:800; font-size:13px;">Loading...</div>
            </div>
        </section>

        <section id="promo-codes" class="content-section">
            <div class="card-box">
                <div class="card-title">Promo Code Admin</div>
                <div id="pcAlert" class="alert alert-warning" role="alert" style="display:none;border-radius:12px;font-size:13px;font-weight:900;"></div>

                <div class="row g-3">
                    <div class="col-12 col-md-3">
                        <input type="text" id="pcCode" class="form-control" placeholder="CODE (ex: BONUS50)" autocomplete="off" autocapitalize="characters">
                    </div>
                    <div class="col-12 col-md-3">
                        <input type="number" id="pcAmount" class="form-control" placeholder="Amount (Tk)">
                    </div>
                    <div class="col-12 col-md-3">
                        <input type="number" id="pcMaxUses" class="form-control" placeholder="Max Uses (optional)">
                    </div>
                    <div class="col-12 col-md-3">
                        <input type="number" id="pcExpiryDays" class="form-control" placeholder="Expiry Days (optional)">
                    </div>
                    <div class="col-12">
                        <button id="pcCreate" class="btn btn-primary w-100" type="button" style="font-weight:900;">Create</button>
                    </div>
                </div>

                <div class="text-muted mt-2" style="font-weight:800; font-size:12px;">Code ID হিসেবে save হবে (same code overwrite হবে না)।</div>
            </div>

            <div class="card-box">
                <div class="card-title">Promo Codes</div>
                <div id="pcList" class="text-muted" style="font-weight:800; font-size:13px;">Loading...</div>
            </div>
        </section>

        <section id="investments" class="content-section">
            <div class="card-box">
                <div class="card-title">Investments</div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <input id="investUid" class="form-control" placeholder="Filter by User ID / UID (optional)" />
                    </div>
                    <div class="col-md-6">
                        <button id="investReload" class="btn btn-outline-primary w-100" type="button">Reload</button>
                    </div>
                </div>
                <div style="margin-top:12px;" id="investList" class="text-muted" style="font-weight:800; font-size:13px;">Loading...</div>
            </div>
        </section>

    </div>
</main>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged, signOut } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import {
        getFirestore,
        addDoc,
        collection,
        query,
        onSnapshot,
        setDoc,
        deleteDoc,
        doc,
        getDoc,
        updateDoc,
        runTransaction,
        increment,
        serverTimestamp,
        orderBy,
        getDocs,
        where,
        documentId,
        limit,
        Timestamp
    } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyBJO5GTT6EuhMMbxY1xsqEIcoCV7cdgg2U",
        authDomain: "test-85293.firebaseapp.com",
        projectId: "test-85293",
        storageBucket: "test-85293.firebasestorage.app",
        messagingSenderId: "461420156014",
        appId: "1:461420156014:web:46208ea61ebe5ff46d827f",
        measurementId: "G-R1RTX0DMTG"
    };

    const app = initializeApp(firebaseConfig, 'admin');
    const auth = getAuth(app);
    const db = getFirestore(app);

    const mainRoot = document.querySelector('main.main-content');
    if (mainRoot) mainRoot.style.display = 'none';

    function showAdminGate(message, canSignOut = false) {
        const el = document.createElement('div');
        el.id = 'adminGate';
        el.style.position = 'fixed';
        el.style.inset = '0';
        el.style.background = '#f8f9fc';
        el.style.display = 'flex';
        el.style.alignItems = 'center';
        el.style.justifyContent = 'center';
        el.style.zIndex = '100000';
        el.innerHTML = `
            <div style="max-width:520px; padding:18px;">
                <div style="background:#fff; border:1px solid #eef2ff; box-shadow:0 10px 22px rgba(15,23,42,0.06); border-radius:16px; padding:18px;">
                    <div style="font-weight:900; font-size:18px; margin-bottom:8px;">Admin Panel</div>
                    <div style="font-weight:800; color:#6b7280; font-size:13px;">${message}</div>
                    ${canSignOut ? '<button id="btnAdminSignOut" class="btn btn-outline-danger mt-3" style="font-weight:900;border-radius:12px;">Sign out</button>' : ''}
                </div>
            </div>
        `;
        document.body.appendChild(el);
        if (canSignOut) {
            document.getElementById('btnAdminSignOut')?.addEventListener('click', async () => {
                try { await signOut(auth); } catch (e) {}
                window.location.href = 'admin_login.php';
            });
        }
    }

    function removeAdminGate() {
        document.getElementById('adminGate')?.remove();
    }

    const adminProfile = document.getElementById('adminProfile');
    const btnProfile = document.getElementById('btnProfile');
    const profileMenu = document.getElementById('profileMenu');
    const adminEmail = document.getElementById('adminEmail');
    const adminAvatar = document.getElementById('adminAvatar');
    const btnLogout = document.getElementById('btnLogout');

    function closeProfileMenu() {
        profileMenu?.classList.remove('show');
    }

    function toggleProfileMenu() {
        if (!profileMenu) return;
        profileMenu.classList.toggle('show');
    }

    function setAdminProfileUser(user) {
        if (!adminProfile) return;
        adminProfile.style.display = user ? '' : 'none';
        if (!user) return;

        if (adminEmail) adminEmail.textContent = String(user.email || '—');

        const fallbackSvg = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='88' height='88' viewBox='0 0 88 88'%3E%3Crect width='88' height='88' rx='44' fill='%23eef2ff'/%3E%3Cpath d='M44 46c8.3 0 15-6.7 15-15S52.3 16 44 16 29 22.7 29 31s6.7 15 15 15zm0 8c-13.3 0-24 7.2-24 16v2h48v-2c0-8.8-10.7-16-24-16z' fill='%23667eea'/%3E%3C/svg%3E";
        if (adminAvatar) adminAvatar.src = String(user.photoURL || fallbackSvg);
    }

    btnProfile?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        toggleProfileMenu();
    });

    document.addEventListener('click', (e) => {
        if (!profileMenu || !adminProfile) return;
        const t = e.target;
        if (t instanceof Node && adminProfile.contains(t)) return;
        closeProfileMenu();
    });

    btnLogout?.addEventListener('click', async () => {
        closeProfileMenu();
        try { await signOut(auth); } catch (e) {}
        window.location.href = 'admin_login.php';
    });

    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const mobileOverlay = document.getElementById('mobileOverlay');

    function openMobileMenu(open) {
        const isOpen = Boolean(open);
        sidebar.classList.toggle('active', isOpen);
        mobileOverlay.classList.toggle('active', isOpen);
    }

    menuToggle?.addEventListener('click', () => openMobileMenu(!sidebar.classList.contains('active')));
    mobileOverlay?.addEventListener('click', () => openMobileMenu(false));

    window.showSection = (e, sectionId) => {
        document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.menu-item').forEach(b => b.classList.remove('active'));

        document.getElementById(sectionId)?.classList.add('active');
        e?.currentTarget?.classList.add('active');

        openMobileMenu(false);
        loadSection(sectionId);
    };

    function fmtMoney(v) {
        const n = Number(v || 0);
        return '৳' + n.toLocaleString();
    }

    function fmtTimeAny(x) {
        try {
            if (!x) return '';
            if (typeof x === 'number') return new Date(x).toLocaleString();
            if (x?.seconds) return new Date(x.seconds * 1000).toLocaleString();
            if (typeof x?.toDate === 'function') return x.toDate().toLocaleString();
        } catch (e) {}
        return '';
    }

    async function loadDashboard() {
        // Total users
        const usersSnapshot = await getDocs(collection(db, 'users'));
        document.getElementById('totalUsers').textContent = String(usersSnapshot.size);

        // Active users (last 30 days by createdAt; if you later add lastLogin then we can switch)
        const thirtyDaysAgo = new Date();
        thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
        let activeUsers = 0;
        try {
            const qActive = query(collection(db, 'users'), where('createdAt', '>=', Timestamp.fromDate(thirtyDaysAgo)));
            const sActive = await getDocs(qActive);
            activeUsers = sActive.size;
        } catch (e) {
            activeUsers = usersSnapshot.size;
        }
        document.getElementById('activeUsers').textContent = String(activeUsers);

        // Active investments
        const invSnapshot = await getDocs(collection(db, 'investments'));
        const nowMs = Date.now();
        let activePlanCount = 0;
        invSnapshot.forEach((d) => {
            const x = d.data() || {};
            const status = String(x.status || '').toLowerCase();
            const endAtMs = Number(x.endAtMs || 0);
            if (status === 'active' && endAtMs > nowMs) activePlanCount += 1;
        });
        document.getElementById('activePlans').textContent = String(activePlanCount);

        // Today/month deposits
        const todayStart = new Date();
        todayStart.setHours(0, 0, 0, 0);
        const monthStart = new Date();
        monthStart.setDate(1);
        monthStart.setHours(0, 0, 0, 0);

        const todayDepositSnap = await getDocs(query(collection(db, 'deposits'), where('createdAt', '>=', Timestamp.fromDate(todayStart))));
        let todayTotal = 0;
        todayDepositSnap.forEach((d) => {
            const x = d.data() || {};
            const status = String(x.status || '').toLowerCase();
            if (!status || status === 'approved') todayTotal += Number(x.amount || 0);
        });
        document.getElementById('todayDeposit').textContent = fmtMoney(todayTotal);

        const monthDepositSnap = await getDocs(query(collection(db, 'deposits'), where('createdAt', '>=', Timestamp.fromDate(monthStart))));
        let monthTotal = 0;
        monthDepositSnap.forEach((d) => {
            const x = d.data() || {};
            const status = String(x.status || '').toLowerCase();
            if (!status || status === 'approved') monthTotal += Number(x.amount || 0);
        });
        document.getElementById('monthlyDeposit').textContent = fmtMoney(monthTotal);

        // Total withdraw
        const withdrawSnap = await getDocs(collection(db, 'withdraw_requests'));
        let withdrawTotal = 0;
        withdrawSnap.forEach((d) => {
            const x = d.data() || {};
            const status = String(x.status || '').toLowerCase();
            if (!status || status === 'approved') withdrawTotal += Number(x.amount || 0);
        });
        document.getElementById('totalWithdraw').textContent = fmtMoney(withdrawTotal);

        // Recent deposits
        const recentWrap = document.getElementById('recentActivities');
        const recentSnap = await getDocs(query(collection(db, 'deposits'), orderBy('createdAt', 'desc'), limit(6)));
        if (recentSnap.empty) {
            recentWrap.textContent = 'No recent deposit found.';
            return;
        }

        let html = '';
        recentSnap.forEach((d) => {
            const x = d.data() || {};
            const when = x.createdAt?.toDate?.()?.toLocaleString?.() || '';
            html += `
                <div class="list-item-custom">
                    <div>
                        <div style="font-weight:900;">Deposit • ${String(x.uid || '')}</div>
                        <div class="text-muted" style="font-weight:800; font-size:12px;">${when}</div>
                    </div>
                    <span class="badge bg-success">${fmtMoney(x.amount || 0)}</span>
                </div>
            `;
        });
        recentWrap.innerHTML = html;
    }

    function bindPlans() {
        const btn = document.getElementById('addPlan');
        btn?.addEventListener('click', async () => {
            const title = document.getElementById('pTitle').value.trim();
            const price = Number(document.getElementById('pPrice').value || 0);
            const income = Number(document.getElementById('pIncome').value || 0);
            const days = Number(document.getElementById('pDays').value || 0);
            const img = document.getElementById('pImg').value.trim();
            if (!title || !price || !income) {
                alert('Plan Title, Price, Daily Income প্রয়োজন।');
                return;
            }
            await addDoc(collection(db, 'investment_plans'), {
                title,
                price,
                daily_income: income,
                validity: days,
                image_url: img,
                createdAt: serverTimestamp()
            });
            ['pTitle', 'pPrice', 'pIncome', 'pDays', 'pImg'].forEach(id => (document.getElementById(id).value = ''));
            alert('Plan added.');
        });

        const planList = document.getElementById('planList');
        onSnapshot(query(collection(db, 'investment_plans'), orderBy('createdAt', 'desc')), (snap) => {
            if (snap.empty) {
                planList.textContent = 'No plan found.';
                return;
            }
            let html = '';
            snap.docs.forEach((d) => {
                const x = d.data() || {};
                html += `
                    <div class="list-item-custom">
                        <div class="d-flex align-items-center gap-3">
                            ${x.image_url ? `<img src="${x.image_url}" class="list-img">` : ''}
                            <div>
                                <div style="font-weight:900;">${String(x.title || '')}</div>
                                <div class="text-muted" style="font-weight:800; font-size:12px;">Price: ${fmtMoney(x.price)} • Daily: ${fmtMoney(x.daily_income)} • ${Number(x.validity || 0)} days</div>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-danger" type="button" onclick="deleteDocById('investment_plans','${d.id}')"><i class="fa-solid fa-trash"></i></button>
                    </div>
                `;
            });
            planList.innerHTML = html;
        });
    }

    // ---------- Promo Codes ----------
    let promoBound = false;
    let promoUnsub = null;

    function bindPromoCodes() {
        if (promoBound) return;
        promoBound = true;

        const alertEl = document.getElementById('pcAlert');
        const listEl = document.getElementById('pcList');
        const btnCreate = document.getElementById('pcCreate');

        const showAlert = (message, type = 'warning') => {
            if (!alertEl) return;
            alertEl.classList.remove('alert-warning', 'alert-danger', 'alert-success', 'alert-info');
            alertEl.classList.add(`alert-${type}`);
            alertEl.textContent = message;
            alertEl.style.display = message ? 'block' : 'none';
        };

        const fmtDate = (ts) => {
            try {
                if (!ts) return '-';
                const d = ts.toDate ? ts.toDate() : new Date(ts);
                return d.toLocaleString();
            } catch (_) {
                return '-';
            }
        };

        const renderListItem = (id, c) => {
            const amount = Number(c.amount ?? 0);
            const used = Number(c.usedCount ?? 0);
            const maxUses = (c.maxUses === undefined || c.maxUses === null) ? null : Number(c.maxUses);
            const active = c.active !== false;
            const exp = c.expiresAt ? fmtDate(c.expiresAt) : '-';
            const usesText = (maxUses === null || !Number.isFinite(maxUses)) ? `${used}` : `${used}/${maxUses}`;

            const pill = active
                ? '<span class="badge bg-success">ACTIVE</span>'
                : '<span class="badge bg-secondary">OFF</span>';

            return `
                <div class="list-item-custom">
                    <div style="min-width:0;">
                        <div style="font-weight:900;">${String(id)} ${pill}</div>
                        <div class="text-muted" style="font-weight:800; font-size:12px;">Tk ${amount} | Uses: ${usesText} | Exp: ${exp}</div>
                    </div>
                    <div>
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-action="toggle" data-id="${String(id)}">${active ? 'Disable' : 'Enable'}</button>
                    </div>
                </div>
            `;
        };

        btnCreate?.addEventListener('click', async () => {
            showAlert('');

            const code = String(document.getElementById('pcCode')?.value || '').trim().toUpperCase();
            const amount = Number(document.getElementById('pcAmount')?.value || 0);
            const maxUsesRaw = String(document.getElementById('pcMaxUses')?.value || '').trim();
            const expiryDaysRaw = String(document.getElementById('pcExpiryDays')?.value || '').trim();

            if (!code) {
                showAlert('Code দিন।', 'danger');
                return;
            }
            if (!amount || amount <= 0) {
                showAlert('Amount সঠিক দিন।', 'danger');
                return;
            }

            let maxUses = null;
            if (maxUsesRaw !== '') {
                const v = Number(maxUsesRaw);
                if (!Number.isFinite(v) || v <= 0) {
                    showAlert('Max Uses সঠিক দিন।', 'danger');
                    return;
                }
                maxUses = v;
            }

            let expiresAt = null;
            if (expiryDaysRaw !== '') {
                const days = Number(expiryDaysRaw);
                if (!Number.isFinite(days) || days <= 0) {
                    showAlert('Expiry Days সঠিক দিন।', 'danger');
                    return;
                }
                expiresAt = Timestamp.fromMillis(Date.now() + Math.floor(days * 86400000));
            }

            if (btnCreate) btnCreate.disabled = true;
            try {
                const ref = doc(db, 'promo_codes', code);
                const existing = await getDoc(ref);
                if (existing.exists()) {
                    showAlert('এই কোড আগে থেকেই আছে। নতুন কোড দিন।', 'danger');
                    return;
                }

                const payload = {
                    code,
                    amount,
                    active: true,
                    createdAt: serverTimestamp(),
                    usedCount: 0
                };
                if (maxUses !== null) payload.maxUses = maxUses;
                if (expiresAt) payload.expiresAt = expiresAt;

                await setDoc(ref, payload, { merge: false });
                showAlert('Promo code create হয়েছে।', 'success');
                const a = document.getElementById('pcCode');
                const b = document.getElementById('pcAmount');
                const c = document.getElementById('pcMaxUses');
                const d = document.getElementById('pcExpiryDays');
                if (a) a.value = '';
                if (b) b.value = '';
                if (c) c.value = '';
                if (d) d.value = '';
            } catch (e) {
                showAlert('Create হয়নি। আবার চেষ্টা করুন।', 'danger');
            } finally {
                if (btnCreate) btnCreate.disabled = false;
            }
        });

        document.getElementById('pcList')?.addEventListener('click', async (e) => {
            const btn = e.target.closest('button');
            if (!btn) return;
            const action = btn.getAttribute('data-action');
            const id = btn.getAttribute('data-id');
            if (!action || !id) return;

            if (action === 'toggle') {
                try {
                    const ref = doc(db, 'promo_codes', id);
                    const snap = await getDoc(ref);
                    if (!snap.exists()) {
                        showAlert('Code পাওয়া যায়নি।', 'danger');
                        return;
                    }
                    const c = snap.data() || {};
                    const active = c.active !== false;
                    await updateDoc(ref, { active: !active });
                } catch (err) {
                    showAlert('Update হয়নি।', 'danger');
                }
            }
        });

        if (typeof promoUnsub === 'function') { try { promoUnsub(); } catch(e) {} }
        promoUnsub = onSnapshot(query(collection(db, 'promo_codes'), orderBy('createdAt', 'desc')), (snap) => {
            if (!listEl) return;
            if (snap.empty) {
                listEl.innerHTML = '<div class="text-muted" style="font-weight:800; font-size:12px;">No promo codes</div>';
                return;
            }
            let html = '';
            snap.docs.forEach(d => {
                html += renderListItem(d.id, d.data() || {});
            });
            listEl.innerHTML = html;
        }, (err) => {
            if (listEl) listEl.textContent = String(err?.message || 'Load failed');
        });
    }
    window.deleteDocById = async (col, id) => {
        if (!confirm('নিশ্চিত ডিলিট করবেন?')) return;
        await deleteDoc(doc(db, col, id));
    };

    // ---------- Users ----------
    let usersCache = [];
    let usersUnsub = null;
    let usersBound = false;

    function getUserDisplayId(u) {
        if (!u) return '';
        const sid = u.serialId ?? u.referralCode ?? u.userId ?? u.id;
        return sid === undefined || sid === null ? '' : String(sid);
    }

    function renderUsers(filterText = '') {
        const body = document.getElementById('userTableBody');
        const empty = document.getElementById('userEmpty');
        if (!body || !empty) return;

        const q = String(filterText || '').trim().toLowerCase();
        const items = usersCache.filter((u) => {
            if (!q) return true;
            return (
                String(getUserDisplayId(u) || '').toLowerCase().includes(q) ||
                String(u.uid || '').toLowerCase().includes(q) ||
                String(u.name || '').toLowerCase().includes(q) ||
                String(u.email || '').toLowerCase().includes(q)
            );
        });

        if (!items.length) {
            body.innerHTML = '';
            empty.style.display = 'block';
            return;
        }
        empty.style.display = 'none';

        let html = '';
        items.forEach((u) => {
            const bal = Number(u.balance || 0);
            const displayId = getUserDisplayId(u);
            const isBlocked = u.blocked === true;
            html += `
                <tr>
                    <td style="font-weight:900; font-size:12px;">${String(displayId || '')}</td>
                    <td style="font-weight:900; font-size:12px;">${String(u.name || '')}</td>
                    <td style="font-weight:800; font-size:12px;" class="text-muted">${String(u.email || '')}</td>
                    <td class="text-end" style="font-weight:900;">${fmtMoney(bal)}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end align-items-center gap-2">
                            <span class="badge ${isBlocked ? 'bg-danger' : 'bg-success'}">${isBlocked ? 'Blocked' : 'Active'}</span>
                            <button class="btn btn-sm ${isBlocked ? 'btn-outline-success' : 'btn-outline-danger'}" type="button" onclick="toggleUserBlock('${u.uid}', ${isBlocked ? 'true' : 'false'})">${isBlocked ? 'Unblock' : 'Block'}</button>
                        </div>
                    </td>
                    <td class="text-end">
                        <div class="input-group input-group-sm" style="max-width:220px; margin-left:auto;">
                            <input type="number" class="form-control" id="bal_${u.uid}" value="${bal}" />
                            <button class="btn btn-outline-primary" type="button" onclick="updateUserBalance('${u.uid}')">Save</button>
                        </div>
                    </td>
                </tr>
            `;
        });
        body.innerHTML = html;
    }

    window.updateUserBalance = async (uid) => {
        const el = document.getElementById(`bal_${uid}`);
        if (!el) return;
        const val = Number(el.value || 0);
        if (!Number.isFinite(val) || val < 0) {
            alert('Invalid balance');
            return;
        }
        await updateDoc(doc(db, 'users', uid), { balance: val });
        alert('Balance updated');
    };

    window.toggleUserBlock = async (uid, isBlocked) => {
        if (!uid) return;
        const next = !Boolean(isBlocked);
        const ok = confirm(next ? 'Block this user?' : 'Unblock this user?');
        if (!ok) return;
        await updateDoc(doc(db, 'users', uid), { blocked: next });
        alert(next ? 'User blocked' : 'User unblocked');
    };

    function bindUsers() {
        if (usersBound) return;
        usersBound = true;
        const search = document.getElementById('userSearch');
        search?.addEventListener('input', () => renderUsers(search.value));
        if (typeof usersUnsub === 'function') { try { usersUnsub(); } catch(e) {} }
        usersUnsub = onSnapshot(query(collection(db, 'users'), orderBy('createdAt', 'desc'), limit(100)), (snap) => {
            usersCache = snap.docs.map(d => ({ uid: d.id, ...(d.data() || {}) }));
            renderUsers(search?.value || '');
        });
    }

    // ---------- Deposits ----------
    let depositUnsub = null;
    let depositCache = [];
    let depositsBound = false;
    const depositUserIdCache = new Map(); // uid -> serialId/referralCode

    async function fetchDepositUserIdsByUids(uids) {
        const unique = Array.from(new Set((uids || []).filter(Boolean)));
        const missing = unique.filter((uid) => !depositUserIdCache.has(uid));
        if (!missing.length) return;

        const chunks = [];
        for (let i = 0; i < missing.length; i += 10) chunks.push(missing.slice(i, i + 10));

        await Promise.all(chunks.map(async (chunk) => {
            const qy = query(collection(db, 'users'), where(documentId(), 'in', chunk));
            const snap = await getDocs(qy);
            snap.forEach((d) => {
                const data = d.data() || {};
                const sid = data.serialId ?? data.referralCode;
                if (sid !== undefined && sid !== null && sid !== '') {
                    depositUserIdCache.set(d.id, sid);
                }
            });
            chunk.forEach((uid) => {
                if (!depositUserIdCache.has(uid)) depositUserIdCache.set(uid, null);
            });
        }));
    }

    function getDepositDisplayUserId(uid) {
        if (!uid) return '';
        const sid = depositUserIdCache.get(uid);
        if (sid === undefined) return '...';
        if (sid === null) return '';
        return String(sid);
    }

    function renderDeposits() {
        const wrap = document.getElementById('depositList');
        const search = document.getElementById('depositSearch');
        const q = String(search?.value || '').trim().toLowerCase();
        const items = depositCache.filter((x) => {
            if (!q) return true;
            const uid = String(x.uid || '');
            const userId = getDepositDisplayUserId(uid);
            return (
                uid.toLowerCase().includes(q) ||
                String(userId || '').toLowerCase().includes(q) ||
                String(x.trxId || x.id || '').toLowerCase().includes(q)
            );
        });
        if (!wrap) return;
        if (!items.length) {
            wrap.textContent = 'No deposits found.';
            return;
        }
        let html = '';
        items.forEach((x) => {
            const status = String(x.status || '').toLowerCase();
            const canAct = status === 'pending';
            const uid = String(x.uid || '');
            const userId = getDepositDisplayUserId(uid);
            html += `
                <div class="list-item-custom">
                    <div>
                        <div style="font-weight:900;">${String(x.method || 'Deposit')} • ${String(x.trxId || x.id || '')}</div>
                        <div class="text-muted" style="font-weight:800; font-size:12px;">User ID: ${String(userId || '')} • ${fmtTimeAny(x.createdAt)}</div>
                        <div class="text-muted" style="font-weight:800; font-size:12px;">Status: ${status || '-'}</div>
                    </div>
                    <div class="text-end">
                        <div style="font-weight:900; margin-bottom:8px;">${fmtMoney(x.amount || 0)}</div>
                        ${canAct ? `
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-success" type="button" onclick="approveDeposit('${String(x.id)}')">Approve</button>
                                <button class="btn btn-danger" type="button" onclick="rejectDeposit('${String(x.id)}')">Reject</button>
                            </div>
                        ` : `<span class="badge bg-secondary">${status || 'done'}</span>`}
                    </div>
                </div>
            `;
        });
        wrap.innerHTML = html;
    }

    window.approveDeposit = async (depositId) => {
        if (!confirm('Approve this deposit?')) return;
        const depRef = doc(db, 'deposits', depositId);
        await runTransaction(db, async (tx) => {
            const depSnap = await tx.get(depRef);
            if (!depSnap.exists()) throw new Error('Deposit not found');
            const dep = depSnap.data() || {};
            const status = String(dep.status || '').toLowerCase();
            if (status !== 'pending') return;
            const uid = String(dep.uid || '');
            const amt = Number(dep.amount || 0);
            if (!uid || !(amt > 0)) {
                tx.set(depRef, { status: 'rejected', reviewedAt: serverTimestamp() }, { merge: true });
                return;
            }
            const userRef = doc(db, 'users', uid);
            tx.set(userRef, { balance: increment(amt) }, { merge: true });
            tx.set(depRef, { status: 'approved', reviewedAt: serverTimestamp() }, { merge: true });
        });
        alert('Deposit approved');
    };

    window.rejectDeposit = async (depositId) => {
        if (!confirm('Reject this deposit?')) return;
        const depRef = doc(db, 'deposits', depositId);
        await runTransaction(db, async (tx) => {
            const depSnap = await tx.get(depRef);
            if (!depSnap.exists()) throw new Error('Deposit not found');
            const dep = depSnap.data() || {};
            const status = String(dep.status || '').toLowerCase();
            if (status !== 'pending') return;
            tx.set(depRef, { status: 'rejected', reviewedAt: serverTimestamp() }, { merge: true });
        });
        alert('Deposit rejected');
    };

    function bindDeposits() {
        if (depositsBound) return;
        depositsBound = true;
        const statusSel = document.getElementById('depositStatus');
        const search = document.getElementById('depositSearch');
        statusSel?.addEventListener('change', () => subscribeDeposits());
        search?.addEventListener('input', () => renderDeposits());
        subscribeDeposits();
    }

    function subscribeDeposits() {
        const statusSel = document.getElementById('depositStatus');
        const st = String(statusSel?.value || 'pending');
        if (typeof depositUnsub === 'function') { try { depositUnsub(); } catch(e) {} }
        const qy = query(collection(db, 'deposits'), where('status', '==', st));
        depositUnsub = onSnapshot(qy, (snap) => {
            depositCache = snap.docs.map(d => ({ id: d.id, ...(d.data() || {}) }));
            fetchDepositUserIdsByUids(depositCache.map((x) => String(x.uid || '')).filter(Boolean))
                .catch(() => {})
                .finally(() => renderDeposits());
        }, (err) => {
            const wrap = document.getElementById('depositList');
            if (wrap) wrap.textContent = String(err?.message || 'Load failed');
        });
    }

    // ---------- Withdraws ----------
    let withdrawUnsub = null;
    let withdrawCache = [];
    let withdrawsBound = false;
    const withdrawUserIdCache = new Map(); // uid -> serialId/referralCode

    async function fetchUserIdsByUids(uids) {
        const unique = Array.from(new Set((uids || []).filter(Boolean)));
        const missing = unique.filter((uid) => !withdrawUserIdCache.has(uid));
        if (!missing.length) return;

        // Firestore 'in' supports max 10 values
        const chunks = [];
        for (let i = 0; i < missing.length; i += 10) chunks.push(missing.slice(i, i + 10));

        await Promise.all(chunks.map(async (chunk) => {
            const qy = query(collection(db, 'users'), where(documentId(), 'in', chunk));
            const snap = await getDocs(qy);
            snap.forEach((d) => {
                const data = d.data() || {};
                const sid = data.serialId ?? data.referralCode;
                if (sid !== undefined && sid !== null && sid !== '') {
                    withdrawUserIdCache.set(d.id, sid);
                }
            });
            // Mark remaining as not found to avoid refetch loops
            chunk.forEach((uid) => {
                if (!withdrawUserIdCache.has(uid)) withdrawUserIdCache.set(uid, null);
            });
        }));
    }

    function getDisplayUserId(uid) {
        if (!uid) return '';
        const sid = withdrawUserIdCache.get(uid);
        if (sid === undefined) return '...';
        if (sid === null) return '';
        return String(sid);
    }

    function renderWithdraws() {
        const body = document.getElementById('withdrawTableBody');
        const empty = document.getElementById('withdrawEmpty');
        const search = document.getElementById('withdrawSearch');
        const q = String(search?.value || '').trim().toLowerCase();
        const items = withdrawCache.filter((x) => {
            if (!q) return true;
            const uid = String(x.uid || '');
            const userId = getDisplayUserId(uid);
            return (
                String(x.uid || '').toLowerCase().includes(q) ||
                String(userId || '').toLowerCase().includes(q) ||
                String(x.wallet || '').toLowerCase().includes(q)
            );
        });

        if (!body || !empty) return;
        if (!items.length) {
            body.innerHTML = '';
            empty.style.display = 'block';
            return;
        }
        empty.style.display = 'none';

        const statusToBadge = (s) => {
            const x = String(s || '').toLowerCase();
            if (x === 'approved') return 'bg-success';
            if (x === 'rejected') return 'bg-danger';
            if (x === 'pending') return 'bg-warning text-dark';
            return 'bg-secondary';
        };

        let html = '';
        items.forEach((x) => {
            const status = String(x.status || '').toLowerCase();
            const canAct = status === 'pending';
            const uid = String(x.uid || '');
            const userId = getDisplayUserId(uid);
            html += `
                <tr>
                    <td style="font-weight:800; font-size:12px;" class="text-muted">${fmtTimeAny(x.createdAt)}</td>
                    <td style="font-weight:900; font-size:12px;">
                        <div>${String(userId || '')}</div>
                    </td>
                    <td style="font-weight:900; font-size:12px;">${String(x.method || '-')}</td>
                    <td style="font-weight:900; font-size:12px;">${String(x.wallet || '-')}</td>
                    <td class="text-end" style="font-weight:900;">${fmtMoney(x.amount || 0)}</td>
                    <td><span class="badge ${statusToBadge(status)}">${status || '-'}</span></td>
                    <td class="text-end">
                        ${canAct ? `
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-success" type="button" onclick="approveWithdraw('${String(x.id)}')">Approve</button>
                                <button class="btn btn-danger" type="button" onclick="rejectWithdraw('${String(x.id)}')">Reject</button>
                            </div>
                        ` : '<span class="text-muted" style="font-weight:800; font-size:12px;">-</span>'}
                    </td>
                </tr>
            `;
        });
        body.innerHTML = html;
    }

    window.approveWithdraw = async (reqId) => {
        if (!confirm('Approve this withdraw?')) return;
        const reqRef = doc(db, 'withdraw_requests', reqId);
        await runTransaction(db, async (tx) => {
            const snap = await tx.get(reqRef);
            if (!snap.exists()) throw new Error('Request not found');
            const x = snap.data() || {};
            const status = String(x.status || '').toLowerCase();
            if (status !== 'pending') return;
            tx.set(reqRef, { status: 'approved', reviewedAt: serverTimestamp() }, { merge: true });
        });
        alert('Withdraw approved');
    };

    window.rejectWithdraw = async (reqId) => {
        if (!confirm('Reject this withdraw? Amount will be refunded.')) return;
        const reqRef = doc(db, 'withdraw_requests', reqId);
        await runTransaction(db, async (tx) => {
            const snap = await tx.get(reqRef);
            if (!snap.exists()) throw new Error('Request not found');
            const x = snap.data() || {};
            const status = String(x.status || '').toLowerCase();
            if (status !== 'pending') return;
            const uid = String(x.uid || '');
            const amt = Number(x.amount || 0);
            if (uid && amt > 0) {
                const userRef = doc(db, 'users', uid);
                tx.set(userRef, { balance: increment(amt) }, { merge: true });
            }
            tx.set(reqRef, { status: 'rejected', reviewedAt: serverTimestamp() }, { merge: true });
        });
        alert('Withdraw rejected + refunded');
    };

    function bindWithdraws() {
        if (withdrawsBound) return;
        withdrawsBound = true;
        const statusSel = document.getElementById('withdrawStatus');
        const search = document.getElementById('withdrawSearch');
        statusSel?.addEventListener('change', () => subscribeWithdraws());
        search?.addEventListener('input', () => renderWithdraws());
        subscribeWithdraws();
    }

    function subscribeWithdraws() {
        const statusSel = document.getElementById('withdrawStatus');
        const st = String(statusSel?.value || 'pending');
        if (typeof withdrawUnsub === 'function') { try { withdrawUnsub(); } catch(e) {} }
        const qy = query(collection(db, 'withdraw_requests'), where('status', '==', st));
        withdrawUnsub = onSnapshot(qy, (snap) => {
            withdrawCache = snap.docs.map(d => ({ id: d.id, ...(d.data() || {}) }));
            const uids = withdrawCache.map(x => String(x.uid || '')).filter(Boolean);
            fetchUserIdsByUids(uids).then(() => renderWithdraws()).catch(() => renderWithdraws());
            renderWithdraws();
        }, (err) => {
            const body = document.getElementById('withdrawTableBody');
            const empty = document.getElementById('withdrawEmpty');
            if (body) body.innerHTML = '';
            if (empty) {
                empty.textContent = String(err?.message || 'Load failed');
                empty.style.display = 'block';
            }
        });
    }

    // ---------- Referral Settings ----------
    let referralBound = false;
    let referralUnsub = null;

    function bindReferralSettings() {
        if (referralBound) return;
        referralBound = true;

        const alertEl = document.getElementById('refAlert');
        const currentEl = document.getElementById('refCurrent');
        const btn = document.getElementById('refSave');
        const settingsRef = doc(db, 'meta', 'referral_settings');

        const showAlert = (msg, type = 'warning') => {
            if (!alertEl) return;
            alertEl.classList.remove('alert-warning', 'alert-danger', 'alert-success', 'alert-info');
            alertEl.classList.add(`alert-${type}`);
            alertEl.textContent = msg;
            alertEl.style.display = msg ? 'block' : 'none';
        };

        const renderCurrent = (data) => {
            if (!currentEl) return;
            const signupBonus = Number(data?.signupBonus ?? 0);
            const referrerCommission = Number(data?.referrerCommission ?? data?.refCommission ?? 0);
            const referredUserCommission = Number(data?.referredUserCommission ?? 0);
            const l1 = Number(data?.investL1Percent ?? data?.investLevel1Percent ?? 0);
            const l2 = Number(data?.investL2Percent ?? data?.investLevel2Percent ?? 0);
            const l3 = Number(data?.investL3Percent ?? data?.investLevel3Percent ?? 0);
            currentEl.textContent = `Signup Bonus (no refer): Tk ${signupBonus.toFixed(2)} | Referrer: Tk ${referrerCommission.toFixed(2)} | Referred: Tk ${referredUserCommission.toFixed(2)} | Invest L1: ${l1}% | L2: ${l2}% | L3: ${l3}%`;
        };

        if (typeof referralUnsub === 'function') { try { referralUnsub(); } catch(e) {} }
        referralUnsub = onSnapshot(settingsRef, (snap) => {
            const data = snap.exists() ? (snap.data() || {}) : {};
            const a = document.getElementById('refSignupBonus');
            const b = document.getElementById('refReferrerCommission');
            const c = document.getElementById('refReferredUserCommission');
            const d = document.getElementById('refInvestL1');
            const e = document.getElementById('refInvestL2');
            const f = document.getElementById('refInvestL3');
            if (a) a.value = (data.signupBonus ?? 0);
            if (b) b.value = (data.referrerCommission ?? data.refCommission ?? 0);
            if (c) c.value = (data.referredUserCommission ?? 0);
            if (d) d.value = (data.investL1Percent ?? data.investLevel1Percent ?? 0);
            if (e) e.value = (data.investL2Percent ?? data.investLevel2Percent ?? 0);
            if (f) f.value = (data.investL3Percent ?? data.investLevel3Percent ?? 0);
            renderCurrent(data);
        }, (err) => {
            showAlert(String(err?.message || 'Load failed'), 'danger');
        });

        btn?.addEventListener('click', async () => {
            showAlert('');
            const signupBonus = Number(document.getElementById('refSignupBonus')?.value || 0);
            const referrerCommission = Number(document.getElementById('refReferrerCommission')?.value || 0);
            const referredUserCommission = Number(document.getElementById('refReferredUserCommission')?.value || 0);
            const investL1Percent = Number(document.getElementById('refInvestL1')?.value || 0);
            const investL2Percent = Number(document.getElementById('refInvestL2')?.value || 0);
            const investL3Percent = Number(document.getElementById('refInvestL3')?.value || 0);

            if (signupBonus < 0 || referrerCommission < 0 || referredUserCommission < 0 || investL1Percent < 0 || investL2Percent < 0 || investL3Percent < 0) {
                showAlert('0 বা তার বেশি দিন।', 'danger');
                return;
            }

            if (btn) btn.disabled = true;
            try {
                await setDoc(settingsRef, {
                    signupBonus,
                    referrerCommission,
                    referredUserCommission,
                    investL1Percent,
                    investL2Percent,
                    investL3Percent,
                    updatedAt: serverTimestamp()
                }, { merge: true });
                showAlert('Saved', 'success');
            } catch (err) {
                showAlert(String(err?.message || 'Save হয়নি'), 'danger');
            } finally {
                if (btn) btn.disabled = false;
            }
        });
    }

    // ---------- Investments ----------
    let investUnsub = null;
    let investCache = [];
    let investmentsBound = false;
    const investUserIdCache = new Map(); // uid -> serialId/referralCode

    async function fetchInvestUserIdsByUids(uids) {
        const unique = Array.from(new Set((uids || []).filter(Boolean)));
        const missing = unique.filter((uid) => !investUserIdCache.has(uid));
        if (!missing.length) return;

        const chunks = [];
        for (let i = 0; i < missing.length; i += 10) chunks.push(missing.slice(i, i + 10));

        await Promise.all(chunks.map(async (chunk) => {
            const qy = query(collection(db, 'users'), where(documentId(), 'in', chunk));
            const snap = await getDocs(qy);
            snap.forEach((d) => {
                const data = d.data() || {};
                const sid = data.serialId ?? data.referralCode;
                if (sid !== undefined && sid !== null && sid !== '') {
                    investUserIdCache.set(d.id, sid);
                }
            });
            chunk.forEach((uid) => {
                if (!investUserIdCache.has(uid)) investUserIdCache.set(uid, null);
            });
        }));
    }

    function getInvestDisplayUserId(uid) {
        if (!uid) return '';
        const sid = investUserIdCache.get(uid);
        if (sid === undefined) return '...';
        if (sid === null) return '';
        return String(sid);
    }

    function renderInvestments() {
        const wrap = document.getElementById('investList');
        const empty = document.getElementById('investEmpty');
        if (!wrap) return;
        const uidFilter = String(document.getElementById('investUid')?.value || '').trim();
        const nowMs = Date.now();
        const items = investCache.filter((x) => {
            const status = String(x.status || '').toLowerCase();
            if (status !== 'active') return false;
            if (Number(x.endAtMs || 0) <= nowMs) return false;
            if (!uidFilter) return true;
            const uid = String(x.uid || '');
            const userId = getInvestDisplayUserId(uid);
            return uid.includes(uidFilter) || String(userId || '').includes(uidFilter);
        });

        if (!items.length) {
            wrap.textContent = 'No investment found.';
            return;
        }

        let html = '';
        items.forEach((x) => {
            const uid = String(x.uid || '');
            const userId = getInvestDisplayUserId(uid);
            html += `
                <div class="list-item-custom">
                    <div>
                        <div style="font-weight:900;">${String(x.title || 'Investment')}</div>
                        <div class="text-muted" style="font-weight:800; font-size:12px;">User ID: ${String(userId || '')}</div>
                        <div class="text-muted" style="font-weight:800; font-size:12px;">Start: ${fmtTimeAny(x.startAtMs)} • End: ${fmtTimeAny(x.endAtMs)}</div>
                    </div>
                    <div class="text-end">
                        <div style="font-weight:900;">৳ ${fmtMoney(x.price || 0)}</div>
                        <div class="text-muted" style="font-weight:800; font-size:12px;">Daily: ৳ ${fmtMoney(x.daily_income || 0)}</div>
                        <div style="margin-top:6px;"><span class="badge ${String(x.status || 'active') === 'active' ? 'bg-success' : 'bg-secondary'}">${String(x.status || 'active')}</span></div>
                    </div>
                </div>
            `;
        });
        wrap.innerHTML = html;
    }

    function bindInvestments() {
        if (investmentsBound) return;
        investmentsBound = true;
        const btn = document.getElementById('investReload');
        const inp = document.getElementById('investUid');
        btn?.addEventListener('click', () => subscribeInvestments());
        inp?.addEventListener('input', () => renderInvestments());
        subscribeInvestments();
    }

    function subscribeInvestments() {
        if (typeof investUnsub === 'function') { try { investUnsub(); } catch(e) {} }
        investUnsub = onSnapshot(query(collection(db, 'investments'), orderBy('createdAt', 'desc'), limit(200)), (snap) => {
            investCache = snap.docs.map(d => ({ id: d.id, ...(d.data() || {}) }));
            fetchInvestUserIdsByUids(investCache.map((x) => String(x.uid || '')).filter(Boolean))
                .catch(() => {})
                .finally(() => renderInvestments());
        }, (err) => {
            const wrap = document.getElementById('investList');
            if (wrap) wrap.textContent = String(err?.message || 'Load failed');
        });
    }

    async function loadSection(sectionId) {
        if (sectionId === 'dashboard') {
            await loadDashboard();
        }
        if (sectionId === 'users') {
            bindUsers();
        }
        if (sectionId === 'deposits') {
            bindDeposits();
        }
        if (sectionId === 'withdraws') {
            bindWithdraws();
        }
        if (sectionId === 'referral-settings') {
            bindReferralSettings();
        }
        if (sectionId === 'promo-codes') {
            bindPromoCodes();
        }
        if (sectionId === 'investments') {
            bindInvestments();
        }
    }

    async function bootAdmin() {
        // Initial bindings + load
        bindPlans();
        await loadDashboard();
    }

    // Admin auth gate
    showAdminGate('Checking access...');
    onAuthStateChanged(auth, async (user) => {
        if (!user) {
            window.location.href = 'admin_login.php';
            return;
        }

        try {
            const snap = await getDoc(doc(db, 'users', user.uid));
            const data = snap.exists() ? (snap.data() || {}) : {};
            const role = String(data.role || '');
            if (role !== 'admin') {
                if (mainRoot) mainRoot.style.display = 'none';
                setAdminProfileUser(null);
                removeAdminGate();
                showAdminGate('Access denied. You are not an admin.', true);
                return;
            }

            removeAdminGate();
            if (mainRoot) mainRoot.style.display = '';
            setAdminProfileUser(user);
            await bootAdmin();
        } catch (e) {
            if (mainRoot) mainRoot.style.display = 'none';
            setAdminProfileUser(null);
            removeAdminGate();
            showAdminGate('Failed to verify admin role. Please reload.', true);
        }
    });
</script>

</body>
</html>