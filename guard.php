<?php
?>
<div id="guardOverlay" style="position:fixed;inset:0;background:#fff;display:flex;align-items:center;justify-content:center;z-index:2000;">
    <div class="spinner-border text-primary" role="status" aria-hidden="true"></div>
</div>
<script type="module">
    import { initializeApp, getApps, getApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged, signOut } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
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

    const app = getApps().length ? getApp() : initializeApp(firebaseConfig);
    const auth = getAuth(app);
    const db = getFirestore(app);

    const overlay = document.getElementById('guardOverlay');
    function hideOverlay() {
        if (overlay) overlay.style.display = 'none';
    }

    onAuthStateChanged(auth, async (user) => {
        if (!user) {
            window.location.href = 'auth.php';
            return;
        }

        try {
            const snap = await getDoc(doc(db, 'users', user.uid));
            const data = snap.exists() ? (snap.data() || {}) : {};
            if (data.blocked === true) {
                try { await signOut(auth); } catch (e) {}
                window.location.href = 'auth.php?blocked=1';
                return;
            }
        } catch (e) {
        }

        hideOverlay();
    });
</script>
