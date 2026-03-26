<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Payment Gateway</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; padding-bottom: 30px; -webkit-user-select: none; user-select: none; }
        .pay-container { max-width: 450px; margin: 0 auto; background: #fff; min-height: 100vh; }

        /* হেডার অংশ - অর্ডার আইডি সরানো হয়েছে */
        .pay-header { background: #006a4e; color: white; padding: 40px 20px; text-align: center; border-radius: 0 0 25px 25px; }
        .pay-amount { font-size: 36px; font-weight: bold; }

        .content-body { padding: 20px; }
        .section-label { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; }

        /* পেমেন্ট চ্যানেল গ্রিড */
        .method-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 25px; }
        .method-card { border: 2px solid #eee; border-radius: 12px; padding: 12px; display: flex; align-items: center; gap: 10px; cursor: pointer; transition: 0.3s; position: relative; }
        .method-card img { width: 35px; border-radius: 5px; }
        .method-card.active { border-color: #006a4e; background: #f0fff9; }
        .method-card input { position: absolute; opacity: 0; }

        /* পেমেন্ট স্টেপস */
        .step-box { background: #fff; border: 1px solid #eee; border-radius: 15px; padding: 15px; margin-bottom: 20px; position: relative; }
        .step-num { width: 24px; height: 24px; background: #006a4e; color: #fff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; margin-right: 8px; }
        .step-text { font-size: 14px; font-weight: 600; color: #444; }

        /* ওয়ালেট নম্বর বক্স */
        .wallet-box { background: #f9f9f9; border-radius: 10px; padding: 15px; margin-top: 10px; display: flex; justify-content: space-between; align-items: center; }
        .wallet-info p { margin: 0; font-size: 12px; color: #888; }
        .wallet-info h5 { margin: 0; font-size: 18px; font-weight: bold; color: #333; }
        .btn-copy { background: #006a4e; color: white; border: none; border-radius: 5px; padding: 5px 15px; font-size: 14px; font-weight: bold; }

        /* ইনপুট ফিল্ড */
        .trx-input { width: 100%; border: 2px solid #eee; border-radius: 10px; padding: 15px; font-size: 16px; outline: none; transition: 0.3s; margin-top: 10px; }
        .trx-input:focus { border-color: #006a4e; }

        /* সাবমিট বাটন */
        .btn-submit { width: 100%; background: #d1d5db; color: #fff; border: none; border-radius: 10px; padding: 15px; font-size: 18px; font-weight: bold; cursor: not-allowed; transition: 0.3s; margin-top: 10px; }
        .btn-submit.active { background: #006a4e; cursor: pointer; }

        .footer-note { font-size: 12px; color: #888; text-align: center; margin-top: 20px; line-height: 1.6; }
    </style>
</head>
<body>

<div class="pay-container">
    <div class="pay-header">
        <?php $amount = isset($_GET['amount']) ? $_GET['amount'] : "0.00"; ?>
        <div class="pay-amount">৳ <?php echo number_format($amount, 2); ?></div>
    </div>

    <div class="content-body">
        <div class="section-label">
            <span>পেমেন্ট চ্যানেল</span>
            <span class="badge bg-light text-dark border">বাং | EN</span>
        </div>

        <!-- মেথড সিলেকশন -->
        <div class="method-grid">
            <div class="method-card active" onclick="switchMethod('bkash', '01884978032')">
                <input type="radio" name="pay_method" checked>
                <img src="bkash.png">
                <b>bKash</b>
            </div>
            <div class="method-card" onclick="switchMethod('nagad', '01700000000')">
                <input type="radio" name="pay_method">
                <img src="nagad.jpg">
                <b>Nagad</b>
            </div>
        </div>

        <!-- ধাপ ১ -->
        <div class="step-box">
            <span class="step-num">1</span> <span class="step-text">এই <span id="methodName">bKash</span> নাম্বার শুধুমাত্র ক্যাশআউট গ্রহণ করা হয়</span>
            <div class="wallet-box">
                <div class="wallet-info">
                    <p>Wallet No*</p>
                    <h5 id="walletNum">01884978032</h5>
                </div>
                <button class="btn-copy" onclick="copyNum()">কপি</button>
            </div>
        </div>

        <!-- ধাপ ২ -->
        <div class="step-box">
            <span class="step-num">2</span> <span class="step-text">ক্যাশআউটের TrxID নাম্বার লিখুন (প্রয়োজন)</span>
            <input type="text" id="trxIdInput" class="trx-input" placeholder="TrxID অবশ্যই প্রদান করতে হবে!">
        </div>

        <button id="submitBtn" class="btn-submit" onclick="submitPayment()" disabled>জমা দিন</button>

        <p class="footer-note">
            পৃষ্ঠায় প্রদর্শিত ওয়ালেট নম্বরটি শুধুমাত্র এই অর্ডারের জন্য বৈধ। বারবার পেমেন্টের জন্য এটি সংরক্ষণ করবেন না। বিকাশ বা নগদ আইকনে ক্লিক করুন অ্যাকাউন্টটি পেতে। অনুগ্রহ করে সঠিক অর্ডার অ্যামাউন্টটি নির্বাচিত অ্যাকাউন্টে পরিশোধ করুন।
        </p>
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { initializeFirestore, doc, setDoc, serverTimestamp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyBJO5GTT6EuhMMbxY1xsqEIcoCV7cdgg2U",
        authDomain: "test-85293.firebaseapp.com",
        projectId: "test-85293",
        storageBucket: "test-85293.firebasestorage.app",
        appId: "1:461420156014:web:46208ea61ebe5ff46d827f"
    };

    const app = initializeApp(firebaseConfig);
    const auth = getAuth(app);
    const db = initializeFirestore(app, {
        experimentalForceLongPolling: true,
        useFetchStreams: false
    });

    let currentUser = null;
    onAuthStateChanged(auth, (u) => {
        if (!u) {
            window.location.href = "auth.php";
            return;
        }
        currentUser = u;
    });

    // মেথড সুইচ করা
    window.switchMethod = function(name, num) {
        document.querySelectorAll('.method-card').forEach(c => c.classList.remove('active'));
        event.currentTarget.classList.add('active');
        document.getElementById('methodName').innerText = name.charAt(0).toUpperCase() + name.slice(1);
        document.getElementById('walletNum').innerText = num;
    }

    // নম্বর কপি করার সিস্টেম (নিখুঁত কপি লজিক)
    window.copyNum = function() {
        const num = document.getElementById('walletNum').innerText;
        
        // আধুনিক ব্রাউজার সাপোর্ট
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(num).then(() => {
                alert("নম্বর কপি হয়েছে: " + num);
            });
        } else {
            // পুরাতন ব্রাউজার বা সিকিউরিটি রেস্ট্রিকশন থাকলে
            const tempInput = document.createElement("input");
            tempInput.value = num;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);
            alert("নম্বর কপি হয়েছে: " + num);
        }
    }

    // ট্রানজেকশন আইডি চেক
    const trxInput = document.getElementById('trxIdInput');
    const submitBtn = document.getElementById('submitBtn');

    trxInput.oninput = function() {
        if(this.value.trim().length >= 8) {
            submitBtn.classList.add('active');
            submitBtn.disabled = false;
        } else {
            submitBtn.classList.remove('active');
            submitBtn.disabled = true;
        }
    }

    // পেমেন্ট সাবমিট করা
    window.submitPayment = async function() {
        const trxId = trxInput.value.trim();
        const amount = Number("<?php echo $amount; ?>");
        const method = document.querySelector('.method-card.active b').innerText;

        if(trxId) {
            try {
                if (!currentUser) {
                    alert("জমা দিতে হলে আগে লগইন করুন।");
                    window.location.href = "auth.php";
                    return;
                }
                if (!Number.isFinite(amount) || amount <= 0) {
                    alert("টাকার পরিমাণ সঠিক নয়। আবার চেষ্টা করুন।");
                    return;
                }
                await setDoc(doc(db, "deposits", trxId), {
                    uid: currentUser.uid,
                    amount: amount,
                    trxId: trxId,
                    method: method,
                    status: "pending",
                    createdAt: serverTimestamp()
                });
                alert("আপনার পেমেন্ট রিকোয়েস্ট জমা হয়েছে। অনুমোদনের জন্য অপেক্ষা করুন।");
                window.location.href = "index.php";
            } catch (e) { alert("Error: " + e.message); }
        }
    }
</script>

</body>
</html>