<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Deposit - Recharge</title>
    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body { 
            background-color: #fff; 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            padding-bottom: 90px; 
            margin: 0; 
            -webkit-user-select: none; 
            user-select: none;
        }
        .deposit-container { 
            max-width: 450px; 
            margin: 0 auto; 
            padding: 20px; 
        }

        /* ব্যালেন্স কার্ড - ব্লু গ্রেডিয়েন্ট */
        .balance-card {
            background: linear-gradient(135deg, #2b58e1, #4e73df);
            color: white;
            border-radius: 20px;
            padding: 30px 20px;
            margin-bottom: 25px;
            box-shadow: 0 10px 20px rgba(43, 88, 225, 0.2);
        }
        .balance-card p { margin-bottom: 8px; font-size: 15px; opacity: 0.9; }
        .balance-card h2 { font-weight: bold; font-size: 35px; margin: 0; }

        .section-title { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 15px; }

        /* টাকার ইনপুট বক্স */
        .amount-input-box {
            background: #f8f9fa;
            border: 2px solid #eee;
            border-radius: 15px;
            padding: 15px;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .amount-input-box span { font-size: 24px; font-weight: bold; margin-right: 10px; color: #333; }
        .amount-input-box input {
            border: none;
            background: transparent;
            font-size: 24px;
            font-weight: bold;
            width: 100%;
            outline: none;
            color: #333;
        }

        /* দ্রুত টাকা নির্বাচন করার গ্রিড */
        .amount-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }
        .amount-btn {
            background: #fff;
            border: 1px solid #ddd;
            padding: 12px 5px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            color: #555;
            cursor: pointer;
            transition: 0.2s;
        }
        .amount-btn:active { background: #2b58e1; color: #fff; border-color: #2b58e1; }

        /* পেমেন্ট বাটন */
        .btn-payment {
            background: #2b58e1;
            color: white;
            width: 100%;
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(43, 88, 225, 0.3);
            margin-bottom: 30px;
        }

        /* রিচার্জ নিয়মাবলী বক্স */
        .rules-box {
            background: #fff9e6;
            border: 1px solid #ffeeba;
            border-radius: 15px;
            padding: 20px;
            color: #856404;
        }
        .rules-title { font-weight: bold; color: #d39e00; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
        .rules-list { font-size: 13px; padding-left: 20px; margin: 0; line-height: 1.8; }
        .rules-list li { margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="deposit-container">
    <!-- উপরের ব্যালেন্স অংশ -->
    <div class="balance-card">
        <p>বর্তমান ব্যালেন্স</p>
        <h2 id="currentBalance">৳ 0.00</h2>
    </div>

    <p class="section-title">টাকার পরিমাণ নির্বাচন করুন</p>
    
    <!-- অ্যামাউন্ট ইনপুট ফিল্ড -->
    <div class="amount-input-box">
        <span>৳</span>
        <input type="number" id="depositAmount" placeholder="0.00">
    </div>

    <!-- এমাউন্ট বাটন সমূহ -->
    <div class="amount-grid">
        <div class="amount-btn" onclick="setAmount(600)">৬০০</div>
        <div class="amount-btn" onclick="setAmount(1500)">১৫০০</div>
        <div class="amount-btn" onclick="setAmount(3500)">৩৫০০</div>
        <div class="amount-btn" onclick="setAmount(7500)">৭৫০০</div>
        <div class="amount-btn" onclick="setAmount(10000)">১০০০০</div>
        <div class="amount-btn" onclick="setAmount(30000)">৩০০০০</div>
    </div>

    <!-- পেমেন্ট পেজে যাওয়ার বাটন -->
    <button class="btn-payment" onclick="goToPayment()">
        পেমেন্টে যান <i class="fa-solid fa-chevron-right"></i>
    </button>

    <!-- রিচার্জ নিয়মাবলী -->
    <div class="rules-box">
        <div class="rules-title"><i class="fa-solid fa-bullhorn"></i> রিচার্জ নিয়মাবলী:</div>
        <ul class="rules-list">
            <li>সর্বনিম্ন ডিপোজিট ৬০০ টাকা।</li>
            <li>সর্বোচ্চ ডিপোজিট ৩০,০০০ টাকা।</li>
            <li>ডিপোজিট করার পর ব্যালেন্স যুক্ত হতে ৫-৩০ মিনিট সময় লাগতে পারে।</li>
            <li>ইন্সট্যান্ট ব্যালেন্স এড হবে।</li>
        </ul>
    </div>
</div>

<!-- বটম নেভিগেশন ফাইলটি নিচে অ্যাড করা হলো -->
<?php include 'bottom_nav.php'; ?>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
    import { getFirestore, doc, onSnapshot } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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
    let userId = null;

    // Firebase Firestore থেকে ব্যালেন্স রিয়েল-টাইমে লোড করা
    onAuthStateChanged(auth, (u) => {
        if (!u) {
            window.location.href = 'auth.php';
            return;
        }
        userId = u.uid;
        onSnapshot(doc(db, "users", userId), (docSnap) => {
            if (docSnap.exists()) {
                const data = docSnap.data();
                document.getElementById('currentBalance').innerText = "৳ " + (data.balance || "0.00");
            }
        });
    });

    // বাটন ক্লিক করলে টাকা ইনপুট বক্সে সেট করার ফাংশন
    window.setAmount = function(val) {
        document.getElementById('depositAmount').value = val;
    }

    // পেমেন্ট পেজে (pay.php) টাকা পাঠানোর ফাংশন
    window.goToPayment = function() {
        const amount = document.getElementById('depositAmount').value;

        if (amount === "" || amount == 0) {
            alert("দয়া করে টাকার পরিমাণ লিখুন");
        } 
        else if (amount < 600) {
            alert("সর্বনিম্ন ডিপোজিট ৬০০ টাকা");
        } 
        else {
            // pay.php পেজে অ্যামাউন্টসহ রিডাইরেক্ট করবে
            window.location.href = "pay.php?amount=" + amount;
        }
    }
</script>

</body>
</html>