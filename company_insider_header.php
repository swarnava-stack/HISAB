<?php
if(!isset($company_name)) $company_name = "OM RUBBER AGENCY";
if(!isset($phone)) $phone = "+91 9978478401";
if(!isset($page_title)) $page_title = "Dashboard";
if(!isset($fy)) $fy = "2026 - 27";
?>
<header class="topbar">
  <div class="topbar-left">
    <button class="mobile-toggle" id="mobileToggle"><i class="fa-solid fa-bars"></i></button>
    <div class="select-box company-select">
      <select onchange="location.href=this.value">
        <option value="dashboard.php?company=om">OM RUBBER AGENCY</option>
        <option value="dashboard.php?company=aa">A.A ENTERPRISE</option>
        <option value="dashboard.php?company=sri">SRI RAM RUBBER</option>
        <option value="dashboard.php?company=joy">M/S JOY GURU RUBBER</option>
      </select>
    </div>
    <span class="page-title"><?php echo htmlspecialchars($page_title); ?></span>
  </div>

  <div class="topbar-right">
    <button class="icon-btn" id="eyeToggle" title="Show / Hide Amounts"><i class="fa-solid fa-eye" id="eyeIcon"></i></button>
    <button class="icon-btn" onclick="location.href='search.php'"><i class="fa-solid fa-magnifying-glass"></i></button>
    <div class="select-box fy-select"><select onchange="location.href='dashboard.php?fy='+this.value"><option><?php echo htmlspecialchars($fy); ?></option></select></div>

    <div class="qbtn-group">
      <a class="qbtn" href="sales_create.php"><i class="fa-solid fa-plus"></i> Sale</a>
      <a class="qbtn" href="purchase.php"><i class="fa-solid fa-plus"></i> Purchase</a>
      <a class="qbtn" href="receipt.php"><i class="fa-solid fa-plus"></i> Receipt</a>
      <a class="qbtn" href="payment_entry.php"><i class="fa-solid fa-plus"></i> Payment</a>
      <a class="qbtn" href="journal.php"><i class="fa-solid fa-plus"></i> Journal</a>
      <a class="qbtn" href="ledger.php"><i class="fa-solid fa-plus"></i> Ledger</a>
      <a class="qbtn" href="goods.php"><i class="fa-solid fa-plus"></i> Item</a>
    </div>

    <div class="topbar-right-secondary">
      <div class="notif-wrap">
        <button class="icon-btn notif-btn" id="notifBtn"><i class="fa-solid fa-bell"></i><span class="notif-dot"></span></button>
        <div class="dropdown-panel" id="notifPanel" style="min-width:280px;">
          <div class="dropdown-header">Notifications <a href="notifications.php">View All</a></div>
          <a href="#" class="dd-item"><i class="fa-solid fa-file-pdf" style="color:#c00"></i> sale-transaction-1781172156.pdf<br><small style="color:#999">2 months ago</small></a>
          <a href="#" class="dd-item"><i class="fa-solid fa-file-pdf" style="color:#c00"></i> sale-transaction-1781171753.pdf<br><small style="color:#999">2 months ago</small></a>
        </div>
      </div>

      <div class="phone-wrap">
        <button class="phone-btn" id="phoneBtn"><i class="fa-solid fa-phone"></i> <span class="phone-text"><?php echo htmlspecialchars($phone); ?></span> <i class="fa-solid fa-caret-down"></i></button>
        <div class="dropdown-panel" id="phonePanel">
          <a href="https://api.whatsapp.com/send?phone=919978478401" target="_blank" class="dd-item"><i class="fa-brands fa-whatsapp" style="color:#39ae41"></i> WhatsApp</a>
          <a href="contact-us.php" class="dd-item"><i class="fa-solid fa-headset" style="color:#7e57c2"></i> Contact Us</a>
          <a href="support.php" class="dd-item"><i class="fa-solid fa-circle-question" style="color:#ff2147"></i> Submit Query</a>
        </div>
      </div>

      <div class="profile-wrap">
        <div class="avatar" id="profileBtn">OR</div>
        <div class="dropdown-panel profile-panel" id="profilePanel">
          <div class="p-head">
            <div class="avatar">OR</div>
            <div>
              <div class="p-name">Silpasri Das</div>
              <div class="p-email">dassilpasri@gmail.com</div>
              <div class="p-plan">Launch Plan</div>
            </div>
          </div>
          <div class="profile-detail">
            <div class="row"><span>Phone</span><span>9863316943</span></div>
            <div class="row"><span>Support Pin</span><span>123456</span></div>
            <div class="row"><span>Plan Validity</span><span>21-03-2027</span></div>
            <div class="row"><span>Role</span><span>Admin</span></div>
            <div class="row"><span style="color:var(--green)">WhatsApp Credits</span><span style="color:var(--green)">50 Credits</span></div>
          </div>
          <a href="edit-profile.php" class="dd-item"><i class="fa-solid fa-user-pen"></i> Edit Profile</a>
          <a href="change-password.php" class="dd-item"><i class="fa-solid fa-key"></i> Change Password</a>
          <a href="subscriptions.php" class="dd-item"><i class="fa-solid fa-crown"></i> Manage Subscription</a>
          <a href="logout-all-device.php" class="dd-item"><i class="fa-solid fa-right-from-bracket"></i> Logout Other Devices</a>
          <a href="logout.php" class="dd-item" style="border-top:1px solid var(--border);color:#c00"><i class="fa-solid fa-power-off"></i> Sign Out</a>
        </div>
      </div>
    </div>
  </div>
</header>