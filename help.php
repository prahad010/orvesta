<?php include 'guard.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Help Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; margin: 0; padding-bottom: 90px; -webkit-user-select: none; user-select: none; }
        .help-container { max-width: 450px; margin: 0 auto; background: #fff; min-height: 100vh; }

        /* হেডার */
        .help-header { background: linear-gradient(135deg, #1a237e, #3f51b5); color: white; padding: 40px 20px; text-align: center; border-radius: 0 0 30px 30px; }
        .help-header i { font-size: 50px; margin-bottom: 15px; opacity: 0.9; }
        .help-header h3 { font-weight: bold; margin: 0; }
        .help-header p { font-size: 14px; opacity: 0.8; margin-top: 5px; }

        .content-body { padding: 25px 20px; }
        .section-title { font-size: 18px; font-weight: bold; color: #333; margin-bottom: 20px; }

        /* সাপোর্ট কার্ড */
        .support-card {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1px solid #eee;
            border-radius: 15px;
            padding: 18px;
            margin-bottom: 15px;
            text-decoration: none;
            color: #333;
            transition: 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        .support-card:active { transform: scale(0.97); background: #f0f4ff; }
        
        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-right: 15px;
            color: white;
        }
        .tg-bg { background: #0088cc; }
        .wa-bg { background: #25d366; }
        .ch-bg { background: #f39c12; }

        .card-info h5 { margin: 0; font-size: 16px; font-weight: bold; }
        .card-info p { margin: 0; font-size: 13px; color: #777; }

        /* FAQ সেকশন */
        .faq-item { background: #f9f9f9; border-radius: 10px; padding: 15px; margin-bottom: 10px; }
        .faq-item h6 { font-weight: bold; font-size: 14px; margin-bottom: 5px; color: #1a237e; }
        .faq-item p { font-size: 13px; color: #555; margin: 0; line-height: 1.5; }

        .official-note { text-align: center; font-size: 12px; color: #bbb; margin-top: 30px; }
    </style>
</head>
<body>

<div class="help-container">
    <!-- হেডার -->
    <div class="help-header">
        <i class="fa-solid fa-headset"></i>
        <h3>হেল্প সেন্টার</h3>
        <p>আমরা আপনাকে সাহায্য করতে প্রস্তুত</p>
    </div>

    <div class="content-body">
        <p class="section-title">সরাসরি যোগাযোগ করুন</p>

        <!-- টেলিগ্রাম সাপোর্ট (আপনার বটের লিঙ্ক দিন) -->
        <a href="https://t.me/YourBotUsername" class="support-card">
            <div class="icon-circle tg-bg">
                <i class="fa-brands fa-telegram"></i>
            </div>
            <div class="card-info">
                <h5>টেলিগ্রাম কাস্টমার কেয়ার</h5>
                <p>যেকোনো সমস্যার জন্য ইনবক্স করুন</p>
            </div>
        </a>

        <!-- অফিসিয়াল চ্যানেল (আপনার চ্যানেলের লিঙ্ক দিন) -->
        <a href="https://t.me/+A_K0rWPmrJM3YzFl" class="support-card">
            <div class="icon-circle ch-bg">
                <i class="fa-solid fa-bullhorn"></i>
            </div>
            <div class="card-info">
                <h5>অফিসিয়াল চ্যানেল</h5>
                <p>নতুন আপডেট ও পেমেন্ট প্রুফ দেখতে</p>
            </div>
        </a>

        <!-- হোয়াটসঅ্যাপ সাপোর্ট (যদি থাকে) -->
        <a href="https://wa.me/8801884978032" class="support-card">
            <div class="icon-circle wa-bg">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div class="card-info">
                <h5>হোয়াটসঅ্যাপ সাপোর্ট</h5>
                <p>সকাল ১০টা থেকে রাত ১০টা পর্যন্ত</p>
            </div>
        </a>

        <p class="section-title mt-4">সাধারণ জিজ্ঞাসা (FAQ)</p>

        <div class="faq-item">
            <h6>১. ডিপোজিট হতে কত সময় লাগে?</h6>
            <p>সাধারণত ৫ থেকে ৩০ মিনিটের মধ্যে আপনার ব্যালেন্স যুক্ত হয়ে যায়।</p>
        </div>

        <div class="faq-item">
            <h6>২. উইথড্র করার নিয়ম কী?</h6>
            <p>উইথড্র অপশনে গিয়ে আপনার বিকাশ/নগদ নম্বর দিয়ে রিকোয়েস্ট দিন। ২৪ ঘণ্টার মধ্যে পেমেন্ট পেয়ে যাবেন।</p>
        </div>

        <div class="official-note">
            Orvesta © 2024 | All Rights Reserved
        </div>
    </div>

    <!-- বটম নেভিগেশন -->
    <?php include 'bottom_nav.php'; ?>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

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

    onAuthStateChanged(auth, (u) => {
        if (!u) {
            window.location.href = 'auth.php';
        }
    });
</script>

</body>
</html>