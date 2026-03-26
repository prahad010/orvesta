<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    .bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        margin-left: auto;
        margin-right: auto;
        width: 100%;
        max-width: 450px;
        background: #ffffff;
        display: flex;
        justify-content: space-around;
        padding: 8px 0;
        box-shadow: 0 -2px 15px rgba(0,0,0,0.08);
        z-index: 1030;
        border-top: 1px solid #f1f1f1;
    }
    .nav-item {
        text-align: center;
        text-decoration: none;
        color: #8e8e93;
        flex: 1;
        font-size: 11px;
        transition: 0.3s;
    }
    .nav-item i {
        font-size: 22px;
        display: block;
        margin-bottom: 2px;
    }
    .nav-item.active {
        color: #1a237e; /* একটি গাঢ় নীল রঙ যা আপনার ছবির সাথে মিলে */
    }
    .nav-item p { margin: 0; font-weight: 600; }
</style>

<div class="bottom-nav">
    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    
    <a href="index.php" class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-house-chimney"></i>
        <p>হোম</p>
    </a>
    <a href="income.php" class="nav-item <?php echo ($current_page == 'income.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <p>ইনকাম</p>
    </a>
    <a href="team.php" class="nav-item <?php echo ($current_page == 'team.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-users"></i>
        <p>টিম</p>
    </a>
    <a href="profile.php" class="nav-item <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-circle-user"></i>
        <p>প্রোফাইল</p>
    </a>
</div>