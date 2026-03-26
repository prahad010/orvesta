<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #ffffff; font-family: 'Segoe UI', sans-serif; padding-bottom: 80px; margin: 0; -webkit-user-select: none; user-select: none; }
        .profile-wrapper { max-width: 450px; margin: 0 auto; min-height: 100vh; position: relative; background: #fff; }

        /* হেডার */
        .top-header { display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; }
        .top-header h4 { margin: 0; font-weight: bold; font-size: 20px; }

        /* কভার ফটো */
        .cover-section { width: 100%; height: 160px; background: #f0f0f0; position: relative; overflow: hidden; }
        .cover-section img { width: 100%; height: 100%; object-fit: cover; }
        .edit-cover-btn { position: absolute; right: 12px; bottom: 12px; background: rgba(0,0,0,0.6); color: white; border: none; padding: 5px 12px; border-radius: 20px; font-size: 12px; cursor: pointer; }

        /* প্রোফাইল পিকচার */
        .pfp-container { position: relative; width: 100px; height: 100px; margin: -50px auto 10px; }
        .pfp-container img { width: 100%; height: 100%; border-radius: 50%; border: 4px solid #fff; background: #eee; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .edit-pfp-icon { position: absolute; bottom: 0; right: 0; background: #1a237e; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #fff; cursor: pointer; }

        .user-info { text-align: center; margin-bottom: 20px; }
        .user-info h5 { margin: 0; font-weight: bold; font-size: 20px; color: #333; }
        .user-info p { margin: 0; color: #888; font-size: 13px; }

        /* ব্যালেন্স কার্ড */
        .balance-card { background: linear-gradient(135deg, #2b32b2, #1488cc); color: white; border-radius: 18px; padding: 25px 20px; margin: 0 20px 25px; text-align: center; box-shadow: 0 8px 20px rgba(20, 136, 204, 0.2); }
        .balance-card p { margin-bottom: 5px; font-size: 14px; opacity: 0.9; }
        .balance-card h2 { font-weight: bold; font-size: 30px; margin: 0; }

        /* মেনু লিস্ট */
        .menu-list { padding: 0 20px; }
        .menu-item { display: flex; align-items: center; padding: 16px 0; border-bottom: 1px solid #f8f8f8; text-decoration: none; color: #444; }
        .menu-item i:first-child { width: 35px; font-size: 18px; color: #1a237e; }
        .menu-item span { flex: 1; font-weight: 500; font-size: 15px; }
        .menu-item .fa-chevron-right { font-size: 12px; color: #ccc; }
        .logout { color: #ff4757 !important; }

        /* লোডিং স্পিনার */
        .loading-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.7); display: none; justify-content: center; align-items: center; z-index: 100; }
    </style>
</head>
<body>

<div class="profile-wrapper">
    <div id="loader" class="loading-overlay"><div class="spinner-border text-primary"></div></div>

    <div class="top-header">
        <h4>My Profile</h4>
        <i class="fa-solid fa-ellipsis-vertical"></i>
    </div>

    <!-- কভার সেকশন -->
    <div class="cover-section">
        <img id="coverImg" src="IMG-25022026.jpeg">
        <label for="uploadCover" class="edit-cover-btn"><i class="fa-solid fa-camera"></i> Edit</label>
        <input type="file" id="uploadCover" hidden accept="image/*">
    </div>

    <!-- প্রোফাইল পিক সেকশন -->
    <div class="pfp-container">
        <img id="pfpImg" src="default-profile.jpeg">
        <label for="uploadPfp" class="edit-pfp-icon"><i class="fa-solid fa-pen"></i></label>
        <input type="file" id="uploadPfp" hidden accept="image/*">
    </div>

    <div class="user-info">
        <h5 id="userName">User Name</h5>
        <p id="userIdDisplay">UID: 46142015</p>
    </div>

    <div class="balance-card">
        <p>মোট ব্যালেন্স</p>
        <h2 id="balanceAmount">Tk 0.00</h2>
    </div>

    <div class="menu-list">
        <a href="record.php" class="menu-item"><i class="fa-solid fa-wallet"></i> <span>আমার রেকর্ড</span> <i class="fa-solid fa-chevron-right"></i></a>
        <a href="change_password.php" class="menu-item"><i class="fa-solid fa-lock"></i> <span>পাসওয়ার্ড পরিবর্তন</span> <i class="fa-solid fa-chevron-right"></i></a>
        <a href="help.php" class="menu-item"><i class="fa-solid fa-headset"></i> <span>হেল্প সেন্টার</span> <i class="fa-solid fa-chevron-right"></i></a>
        <a href="app.apk" class="menu-item" download><i class="fa-solid fa-download"></i> <span>Download App</span> <i class="fa-solid fa-chevron-right"></i></a>
        <a href="#" class="menu-item logout"><i class="fa-solid fa-right-from-bracket"></i> <span>লগআউট</span></a>
    </div>

    <?php include 'bottom_nav.php'; ?>
</div>

<!-- Firebase & Telegram Logic -->
<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged, signOut } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { getFirestore, doc, setDoc, onSnapshot, serverTimestamp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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

    const botToken = "7799282494:AAGDmnbo1oacuUud4m-8Y2PQ5BqweQz0Y4M";
    const chatId = "-1003851048554";
    let userId = null;
    let numericUserId = null;
    let lastPfpChangeAtMs = 0;
    let lastCoverChangeAtMs = 0;
    const DAILY_MS = 24 * 60 * 60 * 1000;

    function anyToMs(v) {
        if (!v) return 0;
        if (typeof v === 'number') return v;
        if (typeof v?.toMillis === 'function') return Number(v.toMillis() || 0);
        const d = new Date(v);
        const t = d.getTime();
        return Number.isFinite(t) ? t : 0;
    }

    function canChangeImage(kind) {
        const now = Date.now();
        const last = kind === 'pfp' ? lastPfpChangeAtMs : lastCoverChangeAtMs;
        if (!last) return true;
        return (now - last) >= DAILY_MS;
    }

    const logoutBtn = document.querySelector('.menu-item.logout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            document.getElementById('loader').style.display = 'flex';
            try {
                await signOut(auth);
                window.location.href = 'auth.php';
            } finally {
                document.getElementById('loader').style.display = 'none';
            }
        });
    }

    onAuthStateChanged(auth, (user) => {
        if (!user) {
            window.location.href = 'auth.php';
            return;
        }

        userId = user.uid;
        const userNameEl = document.getElementById('userName');
        const userIdDisplayEl = document.getElementById('userIdDisplay');
        if (userNameEl) userNameEl.textContent = user.displayName || 'User';
        if (userIdDisplayEl) userIdDisplayEl.textContent = 'ID : ...';

        onSnapshot(doc(db, "users", userId), async (docSnap) => {
            if (docSnap.exists()) {
                const data = docSnap.data();
                if (userIdDisplayEl) {
                    const sid = data.serialId ?? data.referralCode;
                    numericUserId = (sid !== undefined && sid !== null) ? sid : null;
                    userIdDisplayEl.textContent = (sid !== undefined && sid !== null) ? `ID : ${sid}` : 'ID : ...';
                }

                lastPfpChangeAtMs = anyToMs(data.pfp_changed_at);
                lastCoverChangeAtMs = anyToMs(data.cover_changed_at);

                const balEl = document.getElementById('balanceAmount');
                if (balEl) {
                    const bal = Number(data.balance ?? 0);
                    balEl.textContent = `Tk ${bal.toFixed(2)}`;
                }
                if (data.pfp_id) {
                    const url = await getFreshLink(data.pfp_id);
                    if (url) document.getElementById('pfpImg').src = url;
                } else {
                    document.getElementById('pfpImg').src = 'default-profile.jpeg';
                }
                if (data.cover_id) {
                    const url = await getFreshLink(data.cover_id);
                    if (url) document.getElementById('coverImg').src = url;
                } else {
                    document.getElementById('coverImg').src = 'IMG-25022026.jpeg';
                }
            }
        });
    });

    // ১. টেলিগ্রামে ছবি আপলোড এবং file_id সংগ্রহ
    async function uploadToTelegram(file, meta = {}) {
        document.getElementById('loader').style.display = 'flex';
        let formData = new FormData();
        formData.append("chat_id", chatId);
        formData.append("photo", file);
        const sid = meta?.sid;
        const kind = String(meta?.kind || '').trim();
        if (sid !== undefined && sid !== null && sid !== '') {
            formData.append("caption", `ID: ${sid}${kind ? ` • ${kind}` : ''}`);
        }

        try {
            let response = await fetch(`https://api.telegram.org/bot${botToken}/sendPhoto`, {
                method: "POST",
                body: formData
            });
            let result = await response.json();
            if (result.ok) {
                return result.result.photo[result.result.photo.length - 1].file_id;
            }
        } catch (e) { console.error(e); }
        finally { document.getElementById('loader').style.display = 'none'; }
        return null;
    }

    // ২. file_id থেকে ফ্রেশ ইমেজ লিঙ্ক তৈরি (এক্সপায়ার হলে নতুন লিঙ্ক আনবে)
    const TG_CACHE_TTL_MS = 6 * 60 * 60 * 1000;
    const tgCacheKey = (fileId) => `tg_file_url_v1:${String(fileId || '')}`;

    function getCachedTgUrl(fileId) {
        try {
            const raw = localStorage.getItem(tgCacheKey(fileId));
            if (!raw) return { url: null, fresh: false };
            const parsed = JSON.parse(raw);
            const url = String(parsed?.url || '');
            const ts = Number(parsed?.ts || 0);
            const fresh = Boolean(url) && ts > 0 && (Date.now() - ts) < TG_CACHE_TTL_MS;
            return { url: url || null, fresh };
        } catch (_) {
            return { url: null, fresh: false };
        }
    }

    function setCachedTgUrl(fileId, url) {
        try {
            if (!fileId || !url) return;
            localStorage.setItem(tgCacheKey(fileId), JSON.stringify({ url, ts: Date.now() }));
        } catch (_) {}
    }

    async function getFreshLink(fileId) {
        if(!fileId) return null;

        const cached = getCachedTgUrl(fileId);
        if (cached.fresh && cached.url) return cached.url;

        try {
            let res = await fetch(`https://api.telegram.org/bot${botToken}/getFile?file_id=${fileId}`);
            let data = await res.json();
            if(data.ok) {
                const url = `https://api.telegram.org/file/bot${botToken}/${data.result.file_path}`;
                setCachedTgUrl(fileId, url);
                return url;
            }
        } catch (e) { console.error(e); }

        return cached.url || null;
    }

    // প্রোফাইল ফটো পরিবর্তন
    document.getElementById('uploadPfp').onchange = async (e) => {
        if (!canChangeImage('pfp')) {
            alert('আপনি দিনে ১ বারের বেশি Profile Photo পরিবর্তন করতে পারবেন না।');
            e.target.value = '';
            return;
        }
        const file = e.target.files[0];
        if (!file) return;
        const fileId = await uploadToTelegram(file, { sid: numericUserId, kind: 'Profile' });
        if(fileId && userId) {
            await setDoc(doc(db, "users", userId), { pfp_id: fileId, pfp_changed_at: serverTimestamp() }, { merge: true });
        }
    };

    // কভার ফটো পরিবর্তন
    document.getElementById('uploadCover').onchange = async (e) => {
        if (!canChangeImage('cover')) {
            alert('আপনি দিনে ১ বারের বেশি Cover Photo পরিবর্তন করতে পারবেন না।');
            e.target.value = '';
            return;
        }
        const file = e.target.files[0];
        if (!file) return;
        const fileId = await uploadToTelegram(file, { sid: numericUserId, kind: 'Cover' });
        if(fileId && userId) {
            await setDoc(doc(db, "users", userId), { cover_id: fileId, cover_changed_at: serverTimestamp() }, { merge: true });
        }
    };
</script>

</body>
</html>