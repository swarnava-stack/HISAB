<?php
$company_name = "OM RUBBER AGENCY";
$fy = "2026 - 27";
$phone = "+91 9978478401";
$active_page = "gst-journal-entry";
$page_title = "GST Journal Entry";

$ledgerPool = ['Input CGST','Input SGST','Input IGST','Output CGST','Output SGST','Output IGST','GST Payable','GST Receivable','Purchase Account','Sales Account','Freight Inward','Professional Fees'];
$partyPool = ['Shree Traders','Mahalaxmi Enterprises','Bansal Industries','Kolkata Rubber Works','Eastern Suppliers','Apex Distributors','National Agencies','United Components'];
$types = ['Purchase','Sales','Purchase Return','Sales Return','GST Adjustment','Input Tax Credit'];
$narrations = ['GST adjustment for monthly return','Input tax credit adjustment','Output tax liability adjustment','Reverse charge adjustment','Tax correction entry','Monthly GST reconciliation'];
$journals = [];
for ($i = 1; $i <= 38; $i++) {
    $ts = strtotime('2026-09-01 +' . (($i * 5) % 62) . ' days');
    $taxable = round(4500 + (($i * 1379) % 42500), 2);
    $rate = [5, 12, 18, 28][$i % 4];
    $tax = round($taxable * $rate / 100, 2);
    $cgst = $i % 3 === 0 ? 0 : round($tax / 2, 2);
    $sgst = $i % 3 === 0 ? 0 : round($tax - $cgst, 2);
    $igst = $i % 3 === 0 ? $tax : 0;
    $debit = $i % 2 === 0 ? round($taxable + $tax, 2) : $tax;
    $credit = $i % 2 === 0 ? $tax : round($taxable + $tax, 2);
    $journals[] = [
        'id' => $i,
        'voucher_number' => 'GJ-2026-' . str_pad((string)$i, 4, '0', STR_PAD_LEFT),
        'voucher_date' => date('d/m/Y', $ts),
        'voucher_iso' => date('Y-m-d', $ts),
        'entry_type' => $types[$i % count($types)],
        'ledger_name' => $ledgerPool[($i * 3) % count($ledgerPool)],
        'party_name' => $partyPool[($i * 2) % count($partyPool)],
        'gstin' => '19AABCU' . str_pad((string)(1000 + $i), 4, '0', STR_PAD_LEFT) . 'F1Z' . ($i % 9 + 1),
        'tax_rate' => $rate,
        'taxable_amount' => $taxable,
        'cgst' => $cgst,
        'sgst' => $sgst,
        'igst' => $igst,
        'debit' => $debit,
        'credit' => $credit,
        'narration' => $narrations[$i % count($narrations)]
    ];
}
usort($journals, function ($a, $b) {
    $c = strcmp($b['voucher_iso'], $a['voucher_iso']);
    return $c !== 0 ? $c : $b['id'] - $a['id'];
});
$columns = [
    'bulk' => ['Bulk Action',1,0,0,0,0,'c'],
    'voucher_number' => ['Voucher Number',1,1,0,1,0,''],
    'voucher_date' => ['Voucher Date',1,1,0,1,0,''],
    'entry_type' => ['Entry Type',1,0,0,1,0,''],
    'ledger_name' => ['GST Ledger',1,0,0,1,0,''],
    'party_name' => ['Party Name',1,0,0,1,0,''],
    'gstin' => ['GSTIN',1,0,0,1,0,''],
    'tax_rate' => ['Tax Rate',1,0,0,1,1,'num'],
    'taxable_amount' => ['Taxable Amount',1,1,1,1,1,'num'],
    'cgst' => ['CGST',1,0,1,1,1,'num'],
    'sgst' => ['SGST',1,0,1,1,1,'num'],
    'igst' => ['IGST',1,0,1,1,1,'num'],
    'debit' => ['Debit',1,1,1,1,1,'num'],
    'credit' => ['Credit',1,1,1,1,1,'num'],
    'narration' => ['Narration',1,0,0,1,0,''],
    'action' => ['Action',1,0,0,0,0,'c']
];
function vc($columns, $key) { return $columns[$key][1] ? '' : 'col-hidden'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GST Journal Entry | HisabKitab</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root{--primary:#4f158c;--primary-dark:#3d1070;--primary-light:#f4f0fa;--orange:#d65907;--orange2:#f76600;--bg:#f5f8fa;--text:#181c32;--muted:#73757d;--border:#e4e6ef;--green:#018a17;--red:#cc0000;--white:#fff;--radius:8px;--fs:10px;}
*{box-sizing:border-box;margin:0;padding:0;}
html,body{height:100%;}
body{font-family:'Segoe UI',Roboto,Arial,sans-serif;font-size:var(--fs);background:var(--bg);color:var(--text);line-height:1.3;-webkit-font-smoothing:antialiased;}
a{text-decoration:none;color:inherit;}
button{font-family:inherit;cursor:pointer;}
ul{list-style:none;}

.app{display:flex;min-height:100vh;}

.sidebar{width:250px;background:var(--primary);color:#fff;flex-shrink:0;position:fixed;top:0;left:0;bottom:0;overflow-y:auto;z-index:1000;transition:transform .25s ease, width .25s ease;scrollbar-width:thin;}
.sidebar::-webkit-scrollbar{width:5px;}
.sidebar::-webkit-scrollbar-thumb{background:rgba(255,255,255,.25);border-radius:5px;}
.sidebar.collapsed{width:64px;}
.sidebar.collapsed .menu-text,
.sidebar.collapsed .menu-arrow,
.sidebar.collapsed .section-label,
.sidebar.collapsed .sidebar-brand-text{display:none;}
.sidebar-header{display:flex;align-items:center;justify-content:space-between;padding:14px 12px;border-bottom:1px solid rgba(255,255,255,.12);}
.sidebar-brand{display:flex;align-items:center;gap:8px;font-weight:700;font-size:14px;white-space:nowrap;}
.sidebar-brand i{background:#fff;color:var(--primary);width:26px;height:26px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:13px;}
.sidebar-collapse-btn{background:rgba(255,255,255,.12);border:none;color:#fff;width:24px;height:24px;border-radius:5px;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;}
.sidebar-menu{padding:6px 6px 20px;}
.menu-item{position:relative;min-width:0;}
.menu-link{display:flex;align-items:flex-start;gap:9px;padding:8px 8px;border-radius:6px;font-size:12px;font-weight:500;color:rgba(255,255,255,.92);white-space:normal;word-break:break-word;min-width:0;}
.menu-link i.menu-icon{width:16px;text-align:center;font-size:13px;flex-shrink:0;margin-top:1px;}
.menu-link:hover, .menu-link.active{background:rgba(255,255,255,.14);color:#fff;}
.menu-link.active{background:rgba(255,255,255,.18);font-weight:700;}
.menu-text{flex:1;min-width:0;line-height:1.3;}
.menu-arrow{font-size:10px;transition:transform .2s ease;flex-shrink:0;margin-top:3px;}
.menu-item.open > .menu-link .menu-arrow{transform:rotate(90deg);}
.submenu{max-height:0;overflow:hidden;transition:max-height .3s ease;padding-left:10px;border-left:1px dashed rgba(255,255,255,.15);margin-left:16px;}
.menu-item.open > .submenu{max-height:3000px;}
.submenu .menu-link{font-size:11.5px;padding:6px 8px;gap:7px;}
.submenu .menu-link i:not(.menu-arrow){font-size:6px;margin-top:5px;}
.submenu .submenu .menu-link{font-size:11px;}
.section-label{font-size:10px;letter-spacing:.5px;color:rgba(255,255,255,.55);text-transform:uppercase;padding:12px 10px 4px;font-weight:700;}
.badge-new{background:var(--orange2);color:#fff;font-size:8.5px;font-weight:700;padding:1px 5px;border-radius:8px;margin-left:4px;}

.main{margin-left:250px;flex:1;min-width:0;transition:margin-left .25s ease;}
.main.collapsed{margin-left:64px;}

.topbar{background:#fff;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:8px 16px;position:sticky;top:0;z-index:900;gap:10px;flex-wrap:wrap;}
.topbar-left{display:flex;align-items:center;gap:12px;min-width:0;flex-wrap:wrap;}
.mobile-toggle{display:none;background:none;border:none;font-size:18px;color:var(--primary);flex-shrink:0;}
.page-title{font-size:16px;font-weight:700;color:var(--text);white-space:nowrap;}
.topbar-right{display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:flex-end;}
.topbar-right-secondary{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.icon-btn{width:32px;height:32px;border-radius:6px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:13px;flex-shrink:0;}
.icon-btn:hover{border-color:var(--primary);color:var(--primary);}
.select-box select{height:32px;border:1px solid var(--border);border-radius:6px;padding:0 8px;font-size:12px;background:#fff;color:var(--text);min-width:80px;max-width:100%;}
.qbtn-group{display:flex;gap:6px;flex-wrap:wrap;}
.qbtn{background:var(--primary);color:#fff;border:none;border-radius:6px;padding:0 10px;height:32px;font-size:12px;font-weight:600;display:flex;align-items:center;gap:5px;white-space:nowrap;}
.qbtn:hover{background:var(--primary-dark);}
.qbtn i{font-size:10px;}
.notif-wrap, .profile-wrap, .phone-wrap{position:relative;}
.notif-btn{position:relative;}
.notif-dot{position:absolute;top:4px;right:5px;width:7px;height:7px;background:var(--orange2);border-radius:50%;border:1.5px solid #fff;}
.phone-btn{background:var(--primary);color:#fff;border:none;border-radius:6px;height:32px;padding:0 10px;display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600;white-space:nowrap;}
.avatar{width:32px;height:32px;border-radius:8px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;cursor:pointer;border:2px solid var(--orange2);flex-shrink:0;}
.dropdown-panel{position:absolute;top:38px;right:0;background:#fff;border:1px solid var(--border);border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.12);min-width:220px;display:none;z-index:1200;overflow:hidden;}
.dropdown-panel.show{display:block;}
.dropdown-panel a, .dropdown-panel .dd-item{display:flex;align-items:center;gap:8px;padding:9px 14px;font-size:12px;color:var(--text);}
.dropdown-panel a:hover{background:var(--primary-light);color:var(--primary);}
.dropdown-header{padding:10px 14px;font-weight:700;font-size:12.5px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
.dropdown-header a{font-weight:500;font-size:11px;color:var(--primary);padding:0;}
.profile-panel{min-width:260px;}
.profile-panel .p-head{padding:14px;display:flex;gap:10px;align-items:center;border-bottom:1px solid var(--border);}
.profile-panel .p-head .avatar{border-radius:10px;}
.profile-panel .p-name{font-weight:700;font-size:13px;}
.profile-panel .p-email{font-size:11px;color:var(--muted);}
.profile-panel .p-plan{font-size:11px;color:var(--primary);font-weight:600;}
.profile-detail{padding:8px 14px;border-bottom:1px solid var(--border);}
.profile-detail .row{display:flex;justify-content:space-between;font-size:11px;padding:3px 0;color:var(--muted);}
.profile-detail .row span:last-child{color:var(--text);font-weight:600;}
.overlay-bg{position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:990;display:none;}
.overlay-bg.show{display:block;}

.content{padding:12px 14px 30px;}

.ap-header-row{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-bottom:8px;}
.ap-left,.ap-right{display:flex;align-items:center;gap:5px;}
.ap-right{margin-left:auto;}
.ap-date{height:36px;border:1px solid var(--border);border-radius:10px;padding:0 10px;font-size:13px;font-family:inherit;background:#fff;color:var(--text);min-width:140px;}
.ap-date:focus{outline:none;border-color:var(--primary);}
.ap-go{height:36px;width:42px;border-radius:10px;border:none;background:#0f9d58;color:#fff;font-size:14px;display:inline-flex;align-items:center;justify-content:center;}
.ap-go:hover{background:#0b7f46;}
.ap-search-wrap{position:relative;flex:1 1 240px;max-width:340px;min-width:200px;}
.ap-search-wrap i{position:absolute;top:50%;transform:translateY(-50%);color:var(--primary);}
.ap-search-wrap input{width:100%;border:1px solid var(--border);background:#fff;color:var(--text);}
.ap-search-wrap input:focus{outline:none;border-color:var(--primary);}
.ap-icon-btn{height:36px;border-radius:10px;border:none;color:#fff;font-size:13px;font-weight:600;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:0 14px;white-space:nowrap;}
.ap-icon-btn.orange{background:#f76600;}
.ap-icon-btn.orange:hover{background:#d65907;}
.ap-icon-btn.purple{background:var(--primary);}
.ap-icon-btn.purple:hover{background:var(--primary-dark);}
.ap-icon-btn.blue{background:#3b6fe0;width:40px;padding:0;}
.ap-icon-btn.blue:hover{background:#2f59b8;}
.ap-icon-btn.spin i{animation:apSpin .6s linear;}
@keyframes apSpin{to{transform:rotate(360deg);}}

.col-vis-wrap{position:relative;}
.col-vis-panel{position:absolute;top:42px;right:0;background:#fff;border:1px solid var(--border);border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.14);min-width:220px;max-height:340px;overflow-y:auto;display:none;z-index:1200;padding:6px 0;}
.col-vis-panel.show{display:block;}
.col-vis-panel .cv-title{font-size:10.5px;font-weight:700;color:var(--primary);padding:6px 12px;border-bottom:1px solid var(--border);text-transform:uppercase;letter-spacing:.3px;}
.col-vis-item{display:flex;align-items:center;gap:8px;padding:6px 12px;font-size:11px;color:var(--text);}
.col-vis-item:hover{background:var(--primary-light);}
.col-vis-item input{width:14px;height:14px;accent-color:var(--primary);cursor:pointer;}
.col-vis-item label{cursor:pointer;flex:1;}

.card{background:#fff;border-radius:var(--radius);box-shadow:0 0 12px rgba(0,0,0,.04);overflow:hidden;min-width:0;}
.ap-card-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:14px 18px 10px;flex-wrap:wrap;}
.ap-card-head h2{font-size:16px;font-weight:700;color:var(--text);}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;}
.ap-table{width:100%;border-collapse:collapse;font-size:10.5px;line-height:1.25;}
.ap-table thead th{background:var(--primary);color:#fff;text-align:left;padding:5px 8px;font-weight:700;font-size:10px;letter-spacing:.2px;white-space:nowrap;}
.ap-table thead th.sortable{cursor:pointer;user-select:none;}
.ap-table thead th.sortable i{margin-left:4px;font-size:9px;opacity:.75;}
.ap-table thead tr.totals-row th{background:#fff;padding:6px 8px;border-bottom:1px solid var(--border);}
.total-pill{display:inline-block;background:var(--primary);color:#fff;font-weight:700;font-size:9.5px;padding:4px 10px;border-radius:14px;white-space:nowrap;}
.ap-table tbody td{padding:4px 8px;color:var(--text);font-weight:500;border-bottom:1px solid var(--border);vertical-align:middle;font-size:10.5px;white-space:nowrap;}
.ap-table tbody tr:nth-child(even){background:#f5f2f9;}
.ap-table tbody tr:hover{background:var(--primary-light);}
.col-hidden{display:none !important;}
.ap-empty{display:none;padding:26px 14px;text-align:center;font-size:13px;font-weight:600;color:var(--muted);border-bottom:1px solid var(--border);}
.ap-empty.show{display:block;}

.table-footer{display:flex;align-items:center;justify-content:space-between;padding:6px 10px;border-top:1px solid var(--border);flex-wrap:wrap;gap:6px;}
.table-footer-left{display:flex;align-items:center;gap:6px;font-size:10px;color:var(--text);}
.table-footer-left select{height:22px;border:1px solid var(--border);border-radius:5px;padding:0 5px;font-size:10px;background:#fff;color:var(--text);}
.pagination{display:flex;align-items:center;gap:3px;flex-wrap:wrap;}
.pagination button{min-width:22px;height:22px;border:1px solid var(--border);background:#fff;border-radius:5px;font-size:10px;color:var(--text);}
.pagination button.active{background:var(--primary);border-color:var(--primary);color:#fff;font-weight:700;}
.pagination button:disabled{color:#c4c6cf;cursor:not-allowed;}
.pagination .pagination-ellipsis{padding:0 4px;font-size:10px;color:var(--muted);}

@media(max-width:900px){.qbtn-group{width:100%;order:5;overflow-x:auto;flex-wrap:nowrap;padding-bottom:2px;}.qbtn{flex-shrink:0;}}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);width:230px;}
  .sidebar.mobile-open{transform:translateX(0);}
  .main{margin-left:0 !important;}
  .mobile-toggle{display:flex;}
  .topbar{padding:8px 10px;}
  .page-title{font-size:14px;}
  .content{padding:10px;}
  .select-box select{min-width:60px;}
  .topbar-left{gap:8px;}
  .topbar-right{width:100%;justify-content:space-between;}
  .topbar-right-secondary{margin-left:auto;}
  .ap-left,.ap-right{display:flex;align-items:center;gap:5px;flex-wrap:wrap;}
}
@media(max-width:480px){
  .company-select select{max-width:130px;font-size:11px;}
  .fy-select select{min-width:60px;font-size:11px;}
  .phone-text{display:none;}
  .phone-btn{padding:0 8px;}
  .dropdown-panel{right:-10px;min-width:200px;}
  .ap-table{font-size:10px;}
  .ap-table thead th, .ap-table tbody td{padding:3px 6px;}
}
</style>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

:root{
  --primary:#473c97; --primary-dark:#3a3080; --primary-light:#f1effb;
  --bg:#f7f7fc; --text:#1f1d3d; --muted:#6c6f8a; --border:#e9e8f4;
  --green:#0f9d58; --red:#d93025; --radius:16px; --fs:14px;
  --soft-shadow:0 2px 14px rgba(71,60,151,.06);
}
body{font-family:'Poppins','Segoe UI',Roboto,Arial,sans-serif;font-size:14px;background:var(--bg);color:var(--text);line-height:1.45;}

.sidebar{width:270px;background:#fff;color:var(--text);border-right:1px solid var(--border);}
.sidebar.collapsed{width:72px;}
.sidebar::-webkit-scrollbar-thumb{background:#d9d6ee;}
.sidebar-header{padding:20px 18px;border-bottom:1px solid var(--border);}
.sidebar-brand{font-size:20px;font-weight:700;color:var(--primary);gap:12px;}
.sidebar-brand i{width:40px;height:40px;border-radius:12px;font-size:18px;background:linear-gradient(135deg,#f76600,#ffa24d);color:#fff;}
.sidebar-collapse-btn{width:34px;height:34px;border-radius:10px;background:var(--primary-light);color:var(--primary);font-size:12px;}
.sidebar-menu{padding:12px 14px 24px;}
.menu-link{padding:12px 14px;border-radius:12px;font-size:14px;font-weight:500;color:#3d3b5e;gap:14px;align-items:center;}
.menu-link i.menu-icon{width:20px;font-size:16px;color:#8a87ad;margin-top:0;}
.menu-link:hover{background:var(--primary-light);color:var(--primary);}
.menu-link.active{background:var(--primary-light);color:var(--primary);font-weight:600;}
.menu-link:hover i.menu-icon,.menu-link.active i.menu-icon{color:var(--primary);}
.menu-arrow{font-size:11px;color:#9a98b8;margin-top:0;}
.submenu{border-left:1px dashed #d9d6ee;}
.submenu .menu-link{font-size:13px;padding:9px 12px;}
.section-label{color:#9a98b8;}
.badge-new{background:#fde7d5;color:#d65907;font-size:11px;padding:2px 9px;border-radius:10px;}

.main{margin-left:270px;}
.main.collapsed{margin-left:72px;}
.topbar{background:#fff;border-bottom:1px solid var(--border);padding:16px 24px;}
.page-title{font-size:22px;font-weight:700;color:var(--text);}
.select-box select,.company-select select,.fy-select select{height:42px;border:1px solid var(--border);border-radius:12px;padding:0 14px;font-size:14px;font-family:inherit;color:var(--text);background:#fff;}
.icon-btn{width:42px;height:42px;border-radius:12px;border:1px solid var(--border);font-size:16px;color:var(--primary);}
.icon-btn:hover{background:var(--primary-light);}
.notif-dot{background:#f76600;top:8px;right:9px;}
.phone-btn{height:42px;padding:0 16px;border-radius:12px;background:var(--primary-light);color:var(--primary);font-size:14px;font-weight:500;}
.avatar{width:44px;height:44px;border-radius:12px;font-size:16px;background:linear-gradient(135deg,#5a4fc0,#3a3080);border:2px solid #f9a24f;}
.qbtn{height:42px;border-radius:12px;font-size:13px;}
.dropdown-panel{border-radius:14px;border:1px solid var(--border);box-shadow:0 12px 32px rgba(71,60,151,.15);top:50px;}
.dropdown-panel a,.dropdown-panel .dd-item{font-size:13.5px;padding:11px 16px;}
.dropdown-header{font-size:14px;padding:12px 16px;}

.content{padding:24px 28px 40px;}

.hk-hero{display:flex;align-items:center;gap:14px;margin-bottom:18px;}
.hk-back{width:44px;height:44px;border-radius:12px;border:1px solid var(--border);background:#fff;color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;}
.hk-back:hover{background:var(--primary-light);}
.hk-hero h1{font-size:26px;font-weight:700;color:var(--primary);line-height:1.15;}
.hk-hero p{font-size:13.5px;color:var(--muted);margin-top:2px;text-transform:uppercase;letter-spacing:.2px;}
.hk-star{margin-left:6px;color:#b9b6d6;font-size:20px;background:none;border:none;}
.hk-star:hover,.hk-star.on{color:#f5a623;}

.hk-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-bottom:20px;}
.hk-kpi{background:#fff;border-radius:16px;padding:18px 20px;display:flex;align-items:center;gap:16px;border:1px solid var(--border);border-left-width:4px;box-shadow:var(--soft-shadow);}
.hk-kpi .ic{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.hk-kpi small{display:block;font-size:13.5px;color:var(--muted);}
.hk-kpi b{display:block;font-size:26px;font-weight:600;color:var(--text);line-height:1.2;}
.hk-kpi.k1{border-left-color:#f59e0b}.hk-kpi.k1 .ic{background:#fff1dc;color:#f59e0b}
.hk-kpi.k2{border-left-color:#d93025}.hk-kpi.k2 .ic{background:#fde7e5;color:#d93025}
.hk-kpi.k3{border-left-color:#3b6fe0}.hk-kpi.k3 .ic{background:#e4ecfd;color:#3b6fe0}
.hk-kpi.k4{border-left-color:#6a4fd8}.hk-kpi.k4 .ic{background:#ece8fb;color:#6a4fd8}

[class$="-header-row"]{background:#fff;border:1px solid var(--border);border-radius:16px;box-shadow:var(--soft-shadow);padding:16px 18px;margin-bottom:18px;gap:12px;justify-content:flex-start;align-items:center;}
[class$="-search-wrap"] i{left:16px;font-size:14px;color:var(--primary);}
[class$="-search-wrap"] input{height:46px;border-radius:12px;padding:0 14px 0 42px;font-size:14px;font-family:inherit;border:1px solid var(--border);}
[class$="-search-wrap"] input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(71,60,151,.1);}
.col-vis-panel{border-radius:14px;border:1px solid var(--border);box-shadow:0 12px 32px rgba(71,60,151,.15);font-size:13.5px;}

.card{border-radius:16px;border:1px solid var(--border);box-shadow:var(--soft-shadow);background:#fff;}
table[class$="-table"]{font-size:14px;line-height:1.4;}
table[class$="-table"] thead th{background:var(--primary);color:#fff;padding:16px 18px;font-size:14px;font-weight:600;letter-spacing:0;white-space:nowrap;}
table[class$="-table"] tbody td{padding:14px 18px;font-size:14px;font-weight:500;border-bottom:1px solid var(--border);color:var(--text);}
table[class$="-table"] tbody tr:nth-child(even){background:#fff;}
table[class$="-table"] tbody tr:hover{background:#f8f7fe;}
table[class$="-table"] tbody tr:last-child td{border-bottom:none;}

.table-footer{padding:14px 18px;border-top:1px solid var(--border);background:#fff;}
.table-footer-left{font-size:13.5px;gap:8px;}
.table-footer-left select{height:34px;border-radius:9px;font-size:13px;padding:0 8px;font-family:inherit;}
.pagination button{min-width:34px;height:34px;border-radius:9px;font-size:13px;font-family:inherit;}
.pagination button.active{background:var(--primary);border-color:var(--primary);}

@media(max-width:1100px){.hk-kpis{grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(max-width:768px){
  .main{margin-left:0 !important;}
  .sidebar{width:260px;}
  .topbar{padding:12px 14px;}
  .page-title{font-size:18px;}
  .content{padding:16px 14px 30px;}
  .hk-hero h1{font-size:20px;}
  [class$="-search-wrap"]{max-width:none;flex-basis:100%;}
}
@media(max-width:520px){.hk-kpis{grid-template-columns:1fr;}}
@media print{.sidebar,.topbar,.hk-hero,.hk-kpis,[class$="-header-row"],.table-footer{display:none !important;}.main{margin-left:0 !important;}}
</style>
<style>
:root{--btn-blue:#3b6fe0;--btn-blue-dark:#2f59b8;}
.topbar{flex-wrap:nowrap;gap:10px;justify-content:space-between;}
.topbar .page-title,.topbar .company-select,.topbar .fy-select,.topbar .qbtn-group{display:none;}
.topbar .topbar-left{flex:1 1 auto;gap:8px;flex-wrap:nowrap;min-width:0;}
.topbar .topbar-right{flex:0 0 auto;width:auto;flex-wrap:nowrap;gap:8px;}
.topbar .topbar-right-secondary{flex-wrap:nowrap;margin-left:0;gap:8px;}
.topbar .ctrl-btn{display:flex;background:var(--primary-light);color:var(--primary);border-color:transparent;}
@media(min-width:769px){.topbar .mobile-toggle{display:none !important;}}

.ctrl-overlay{display:block;position:fixed;inset:0;background:rgba(24,28,50,.55);opacity:0;pointer-events:none;transition:opacity .25s;z-index:1400;}
.ctrl-overlay.show{opacity:1;pointer-events:auto;}
.ctrl-drawer{display:flex;flex-direction:column;position:fixed;top:0;right:0;bottom:0;width:min(340px,88vw);background:#fff;z-index:1500;transform:translateX(100%);visibility:hidden;transition:transform .28s ease,visibility 0s .28s;box-shadow:-12px 0 32px rgba(71,60,151,.18);overflow-y:auto;padding:0 18px 24px;}
.ctrl-drawer.show{transform:translateX(0);visibility:visible;transition:transform .28s ease,visibility 0s;}
.ctrl-head{display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid var(--border);}
.ctrl-title{font-size:17px;font-weight:700;color:var(--text);flex:1;}
.ctrl-close{width:40px;height:40px;border-radius:12px;}
.ctrl-body{padding-top:16px;}
.ctrl-field{margin-bottom:12px;}
.ctrl-select{width:100%;height:46px;border:1px solid var(--border);border-radius:12px;padding:0 14px;font-size:14px;font-family:inherit;color:var(--text);background:#fff;}
.ctrl-label{font-size:12.5px;font-weight:600;color:var(--muted);margin:18px 0 8px;padding-top:14px;border-top:1px solid var(--border);}
.ctrl-quick{display:grid;grid-template-columns:1fr 1fr;gap:8px;}
.ctrl-quick a{display:flex;align-items:center;justify-content:center;gap:6px;height:46px;border-radius:12px;background:var(--primary-light);color:var(--primary);font-size:13.5px;font-weight:600;}
.ctrl-quick a i{font-size:11px;}
.ctrl-quick a{-webkit-tap-highlight-color:transparent;cursor:pointer;transition:background .18s,color .18s,transform .18s,box-shadow .18s;}
.ctrl-quick a:hover,.ctrl-quick a:focus,.ctrl-quick a:focus-visible,.ctrl-quick a:active,.ctrl-quick a.is-hover{background:var(--primary) !important;color:#fff !important;transform:translateY(-1px);box-shadow:0 6px 14px rgba(71,60,151,.25);}
.ctrl-quick a:hover i,.ctrl-quick a:focus i,.ctrl-quick a:focus-visible i,.ctrl-quick a:active i,.ctrl-quick a.is-hover i{color:#fff !important;}

@media(min-width:769px){
  .topbar{padding:8px 18px;}
  .topbar .icon-btn{width:36px;height:36px;border-radius:10px;font-size:14px;}
  .topbar .phone-btn{height:36px;padding:0 12px;border-radius:10px;font-size:13px;}
  .topbar .avatar{width:38px;height:38px;border-radius:10px;font-size:14px;}
  .dropdown-panel{top:44px;}
  .dropdown-panel a,.dropdown-panel .dd-item{font-size:12.5px;padding:9px 14px;}
}
@media(max-width:768px){
  .topbar .ctrl-btn{display:flex;}
  .topbar{padding:8px 10px;gap:6px;}
  .topbar .topbar-left,.topbar .topbar-right,.topbar .topbar-right-secondary{gap:6px;}
  .topbar .icon-btn{width:38px;height:38px;border-radius:10px;font-size:14px;}
  .topbar .phone-btn{height:38px;border-radius:10px;padding:0 10px;gap:5px;}
  .topbar .phone-text{display:none;}
  .topbar .avatar{width:40px;height:40px;border-radius:10px;font-size:14px;}
}
@media(max-width:480px){
  .topbar{padding:8px 8px;}
  .topbar .icon-btn{width:34px;height:34px;}
  .topbar .phone-btn{height:34px;padding:0 8px;}
  .topbar .avatar{width:36px;height:36px;}
}
.support-btn{display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 12px;border-radius:10px;background:var(--btn-blue);color:#fff;font-size:13px;font-weight:600;white-space:nowrap;flex-shrink:0;border:none;cursor:pointer;transition:background .18s;}
.support-btn:hover{background:var(--btn-blue-dark);color:#fff;}
.support-btn:focus-visible{outline:2px solid var(--btn-blue-dark);outline-offset:2px;}
.support-btn i{font-size:13px;}
@media(max-width:768px){
  .support-btn{height:38px;padding:0 11px;border-radius:10px;}
  .support-btn .support-text{display:none;}
}
@media(max-width:480px){
  .support-btn{height:34px;padding:0 9px;}
}
</style>
<style>
:root{--fs:13px;}
body{font-size:13px;line-height:1.4;}
.card{border-radius:14px;}
.content{padding:16px 20px 28px;}
.hk-hero{margin-bottom:12px;gap:10px;}
.hk-hero h1{font-size:22px;}
.hk-hero p{font-size:12px;}
.hk-kpis{gap:12px;margin-bottom:14px;}
.hk-kpi{padding:12px 14px;gap:12px;border-radius:14px;}
.hk-kpi .ic{width:40px;height:40px;border-radius:11px;font-size:16px;}
.hk-kpi small{font-size:12px;}
.hk-kpi b{font-size:20px;}
[class$="-header-row"]{padding:10px 14px;margin-bottom:12px;gap:10px;border-radius:14px;}
[class$="-search-wrap"]{max-width:340px;min-width:200px;}
[class$="-search-wrap"] i{left:13px;font-size:12px;}
[class$="-search-wrap"] input{height:36px;border-radius:10px;padding:0 12px 0 34px;font-size:13px;}
.col-vis-panel{font-size:12.5px;}
table[class$="-table"]{font-size:12.5px;line-height:1.35;}
table[class$="-table"] thead th{padding:9px 12px;font-size:12.5px;}
table[class$="-table"] tbody td{padding:8px 12px;font-size:12.5px;}
.table-footer{padding:10px 14px;}
.table-footer-left{font-size:12.5px;}
.table-footer-left select{height:30px;font-size:12px;}
.pagination button{min-width:30px;height:30px;font-size:12px;}
.ap-card-head h2{font-size:15px;}
@media(min-width:769px){
  .sidebar{width:236px;}
  .sidebar.collapsed{width:64px;}
  .main{margin-left:236px;}
  .main.collapsed{margin-left:64px;}
  .sidebar-header{padding:14px 14px;}
  .sidebar-brand{font-size:17px;gap:10px;}
  .sidebar-brand i{width:34px;height:34px;border-radius:10px;font-size:15px;}
  .sidebar-collapse-btn{width:28px;height:28px;border-radius:8px;font-size:11px;}
  .sidebar-menu{padding:8px 10px 18px;}
  .menu-link{padding:8px 10px;font-size:13px;gap:10px;border-radius:10px;}
  .menu-link i.menu-icon{width:18px;font-size:14px;}
  .submenu .menu-link{font-size:12px;padding:6px 10px;}
}
</style>
<style>
.qa-sheet,.bnav{--primary:#473c97;--primary-dark:#3a3080;--primary-light:#f1effb;--bg:#f7f7fc;--text:#1f1d3d;--muted:#6c6f8a;--border:#e9e8f4;font-family:'Poppins','Segoe UI',Roboto,Arial,sans-serif;}
.qa-overlay{position:fixed;inset:0;background:rgba(24,28,50,.55);opacity:0;pointer-events:none;transition:opacity .25s;z-index:1400;}
.qa-overlay.show{opacity:1;pointer-events:auto;}
.bnav{display:none;}
.qa-sheet,.qa-overlay{display:none;}
@media(max-width:768px){
  .sidebar{width:268px;box-shadow:0 12px 36px rgba(60,50,120,.16);}
  .overlay-bg{background:rgba(40,30,80,.35);backdrop-filter:blur(2px);}
  .content{padding:12px 12px 110px;}
  .ap-left,.ap-right{width:100%;}
  .ap-right{margin-left:0;}
  .ap-date{flex:1 1 120px;min-width:0;}
  .ap-search-wrap{flex-basis:100%;max-width:none;}
  .bnav{display:grid;grid-template-columns:repeat(5,1fr);position:fixed;left:10px;right:10px;bottom:calc(10px + env(safe-area-inset-bottom,0px));background:rgba(255,255,255,.96);backdrop-filter:blur(14px);border:1px solid var(--border);border-radius:22px;padding:8px 6px;z-index:950;box-shadow:0 12px 32px rgba(71,60,151,.22);}
  .bnav a,.bnav button{display:flex;flex-direction:column;align-items:center;gap:3px;color:var(--muted);font-size:10px;font-weight:600;background:none;border:none;padding:4px 0;font-family:inherit;-webkit-tap-highlight-color:transparent;}
  .bnav i{font-size:17px;}
  .bnav .on{color:var(--primary);}
  .bnav .fab{margin-top:-28px;}
  .bnav .fab span.circle{width:54px;height:54px;border-radius:50%;background:linear-gradient(135deg,#6a5bd8,#3a3080);color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;box-shadow:0 10px 22px rgba(71,60,151,.45);border:4px solid #f7f7fc;transition:transform .2s;}
  .bnav .fab:active span.circle{transform:scale(.92);}
  .qa-overlay{display:block;backdrop-filter:blur(3px);z-index:1600;}
  .qa-sheet{display:block;position:fixed;left:0;right:0;bottom:0;z-index:1700;background:#fff;border-radius:28px 28px 0 0;padding:10px 18px calc(22px + env(safe-area-inset-bottom,0px));transform:translateY(105%);visibility:hidden;transition:transform .32s cubic-bezier(.22,.9,.3,1),visibility 0s .32s;box-shadow:0 -18px 48px rgba(31,29,61,.25);max-height:88vh;overflow-y:auto;}
  .qa-sheet.show{transform:translateY(0);visibility:visible;transition:transform .32s cubic-bezier(.22,.9,.3,1),visibility 0s;}
  .qa-grab{width:44px;height:5px;border-radius:5px;background:#dcd9ee;margin:0 auto 14px;}
  .qa-head{display:flex;align-items:center;gap:12px;margin-bottom:16px;}
  .qa-head .qa-ht{flex:1;min-width:0;}
  .qa-head b{display:block;font-size:18px;font-weight:700;color:var(--text);line-height:1.2;}
  .qa-head span{display:block;font-size:12px;color:var(--muted);margin-top:2px;}
  .qa-close{width:38px;height:38px;border-radius:12px;border:none;background:var(--primary-light);color:var(--primary);font-size:15px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
  .qa-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;}
  .qa-item{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:16px 6px 14px;border-radius:20px;background:linear-gradient(160deg,#fff 0%,color-mix(in srgb,var(--c1) 9%,#fff) 100%);border:1px solid color-mix(in srgb,var(--c1) 16%,#fff);font-size:12px;font-weight:600;color:var(--text);text-align:center;line-height:1.25;box-shadow:0 4px 14px rgba(71,60,151,.06);transition:transform .15s,box-shadow .15s;-webkit-tap-highlight-color:transparent;opacity:0;transform:translateY(14px);}
  .qa-sheet.show .qa-item{opacity:1;transform:none;transition:opacity .35s ease,transform .35s cubic-bezier(.22,.9,.3,1);transition-delay:calc(var(--i) * 40ms + 90ms);}
  .qa-item:active{transform:scale(.96);}
  .qa-ic{width:48px;height:48px;border-radius:16px;background:linear-gradient(135deg,var(--c1),var(--c2));color:#fff;font-size:19px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 16px color-mix(in srgb,var(--c1) 38%,transparent);position:relative;}
  .qa-ic::after{content:"";position:absolute;inset:0;border-radius:16px;background:linear-gradient(160deg,rgba(255,255,255,.35),transparent 55%);}
  .qa-item:last-child:nth-child(3n+1){grid-column:1/-1;flex-direction:row;gap:14px;padding:14px;font-size:13px;}
}
@media print{.bnav,.qa-sheet,.qa-overlay{display:none !important;}}
</style>
<style>
.ctrl-help{display:none;margin-top:6px;}
@media(max-width:768px){
  #supportBtn,.topbar .support-btn,.topbar .phone-wrap{display:none !important;}
  .ctrl-help{display:block;}
}
</style>
<style>
.ap-table thead th.num,.ap-table tbody td.num{text-align:right;}
.ap-table thead th.c,.ap-table tbody td.c{text-align:center;}
.ap-table thead tr.filter-row th{background:#fff;padding:4px 8px;border-bottom:1px solid var(--border);font-weight:400;}
.col-filter{width:100%;min-width:90px;height:30px;border:none;outline:none;background:transparent;font-size:12.5px;font-family:inherit;color:var(--text);}
.col-filter::placeholder{color:var(--text);opacity:.8;}
.col-filter:focus{box-shadow:inset 0 -2px 0 var(--primary);}
.ap-table input[type="checkbox"]{width:15px;height:15px;accent-color:var(--primary);cursor:pointer;vertical-align:middle;}
.act-wrap{display:inline-flex;gap:6px;}
.act-btn{width:28px;height:28px;border-radius:8px;border:none;display:inline-flex;align-items:center;justify-content:center;font-size:12px;cursor:pointer;}
.act-btn.edit{background:#e4ecfd;color:#3b6fe0;}
.act-btn.del{background:#fde7e5;color:#d93025;}
.act-btn:hover{filter:brightness(.94);}
.bulk-bar{display:none;align-items:center;gap:10px;flex-wrap:wrap;padding:8px 18px;background:var(--primary-light);border-top:1px solid var(--border);border-bottom:1px solid var(--border);font-weight:600;color:var(--primary);}
.bulk-bar.show{display:flex;}
.bulk-bar button{height:32px;border-radius:9px;border:none;padding:0 12px;font-size:12.5px;font-weight:600;font-family:inherit;display:inline-flex;align-items:center;gap:6px;}
.bulk-bar .b-del{background:#d93025;color:#fff;}
.bulk-bar .b-clear{background:#fff;color:var(--primary);border:1px solid var(--border);}
.exp-overlay{position:fixed;inset:0;background:rgba(24,28,50,.55);backdrop-filter:blur(2px);display:none;align-items:center;justify-content:center;z-index:2000;padding:16px;}
.exp-overlay.show{display:flex;}
.exp-modal{background:#fff;border-radius:18px;width:min(400px,100%);padding:20px;box-shadow:0 24px 60px rgba(31,29,61,.3);}
.exp-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;}
.exp-head b{font-size:17px;font-weight:700;color:var(--text);}
.exp-close{width:34px;height:34px;border-radius:10px;border:none;background:var(--primary-light);color:var(--primary);font-size:14px;}
.exp-sub{font-size:12.5px;color:var(--muted);margin-bottom:16px;}
.exp-opts{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.exp-opt{display:flex;flex-direction:column;align-items:center;gap:8px;padding:18px 10px;border-radius:14px;border:1px solid var(--border);background:#fff;font-size:13.5px;font-weight:600;color:var(--text);font-family:inherit;transition:transform .15s,box-shadow .15s,border-color .15s;}
.exp-opt i{font-size:30px;}
.exp-opt.pdf i{color:#d93025;}
.exp-opt.xl i{color:#0f9d58;}
.exp-opt:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(71,60,151,.15);border-color:var(--primary);}
@media(max-width:768px){.ap-right .ap-icon-btn.purple span,.ap-right .ap-icon-btn.orange span{display:inline;}}

/* ===== Sales-Invoice / Batch-Lot look ===== */
#mainWrap.main{background:radial-gradient(900px 300px at 38% -80px,rgba(110,224,194,.4),transparent 70%),radial-gradient(600px 220px at 82% -60px,rgba(170,150,245,.16),transparent 70%),linear-gradient(180deg,#f2eefb 0%,#f7f5fc 45%,#f6f4fc 100%);}
.content.sx{font-family:'Plus Jakarta Sans','Segoe UI',Roboto,Arial,sans-serif;color:#1b1f4f;padding:10px 14px 18px;--x-navy:#1b1f4f;--x-muted:#6e7399;--x-purple:#6a35c4;--x-border:#e8e4f5;--x-shadow:0 3px 12px rgba(86,60,160,.07);}
.sx .x-top{display:flex;align-items:center;gap:10px;margin-bottom:10px;padding-top:4px;}
.sx .x-back{width:32px;height:32px;border-radius:9px;border:1px solid var(--x-border);background:#fff;color:#6b6890;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;text-decoration:none;}
.sx .x-back:hover{border-color:#6a35c4;color:#6a35c4;background:#f4effd;}
.sx .x-ic{width:38px;height:38px;border-radius:50%;background:linear-gradient(145deg,#c4f2e3,#e9fbf4);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(14,166,107,.15);}
.sx .x-ic i{font-size:16px;color:#13a870;}
.sx .x-title{font-size:16px;font-weight:800;line-height:1.15;min-width:0;}
.sx .x-title small{display:block;font-size:10px;font-weight:600;color:var(--x-muted);text-transform:uppercase;margin-top:2px;letter-spacing:.2px;}
.sx .ap-header-row{background:rgba(255,255,255,.85);border:1px solid var(--x-border);border-radius:12px;padding:7px 8px;gap:8px;margin-bottom:8px;box-shadow:var(--x-shadow);}
.sx .ap-left,.sx .ap-right{gap:8px;}
.sx .ap-search-wrap{max-width:300px;flex:0 1 260px;}
.sx .ap-search-wrap i{left:11px;color:var(--x-navy);font-size:11px;}
.sx .ap-search-wrap input{height:32px;border-radius:9px;border:1px solid var(--x-border);font-size:12px;font-weight:600;color:var(--x-navy);padding:0 10px 0 30px;}
.sx .ap-search-wrap input:focus,.sx .ap-date:focus{border-color:var(--x-purple);box-shadow:0 0 0 3px rgba(106,53,196,.12);}
.sx .ap-date{height:32px;border-radius:9px;border:1px solid var(--x-border);font-size:12px;font-weight:600;color:var(--x-navy);min-width:130px;}
.sx .ap-go{height:32px;width:34px;border-radius:9px;background:linear-gradient(135deg,#7a49d6,#5427a8);box-shadow:0 5px 12px rgba(91,47,179,.28);font-size:12px;}
.sx .ap-go:hover{background:linear-gradient(135deg,#7a49d6,#5427a8);filter:brightness(1.07);}
.sx .ap-icon-btn{height:32px;border-radius:9px;font-size:12px;font-weight:700;padding:0 13px;background:#fff;color:var(--x-navy);border:1px solid var(--x-border);}
.sx .ap-icon-btn:hover{background:#fff;border-color:var(--x-purple);color:var(--x-purple);}
.sx .ap-icon-btn.blue{width:32px;padding:0;color:var(--x-navy);}
.sx .ap-icon-btn.orange{border:none;color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);box-shadow:0 5px 12px rgba(91,47,179,.28);}
.sx .ap-icon-btn.orange:hover{color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);filter:brightness(1.07);}
.sx .card{background:#fff;border:1px solid var(--x-border);border-radius:12px;box-shadow:var(--x-shadow);overflow:hidden;}
.sx .ap-card-head{padding:10px 14px;border-bottom:1px solid #eeebf8;}
.sx .ap-card-head h2{font-size:13px;font-weight:800;color:var(--x-navy);}
.sx .bulk-bar{background:#f4effd;border-color:#eeebf8;padding:7px 14px;font-size:12px;font-weight:700;color:var(--x-navy);}
.sx .bulk-bar button{height:28px;border-radius:8px;font-size:11.5px;font-weight:700;}
.sx .bulk-bar .b-clear{color:var(--x-purple);}
.sx .ap-table{font-size:11px;}
.sx .ap-table thead th{background:linear-gradient(180deg,#0d817c,#0a706c);font-size:11px;font-weight:700;padding:7px 10px;}
.sx .ap-table thead tr.totals-row th{background:#f1fbf8;border-bottom:1px solid #d6efe6;padding:6px 10px;}
.sx .total-pill{background:#e3f7ee;color:#0a706c;font-size:9.5px;font-weight:800;padding:3px 9px;}
.sx .ap-table thead tr.filter-row th{background:#fff;padding:3px 8px;border-bottom:1px solid #eeebf8;}
.sx .col-filter{height:28px;font-size:11px;font-weight:600;color:var(--x-navy);}
.sx .col-filter:focus{box-shadow:inset 0 -2px 0 var(--x-purple);}
.sx .ap-table tbody td{padding:6px 10px;font-size:11px;font-weight:600;color:var(--x-navy);border-bottom:1px solid #eeebf8;}
.sx .ap-table tbody tr:nth-child(even){background:#fff;}
.sx .ap-table tbody tr:hover{background:#f8f6fe;}
.sx .ap-table input[type="checkbox"]{accent-color:#6a35c4;}
.sx .act-btn{width:26px;height:26px;border-radius:8px;font-size:11px;}
.sx .ap-empty{font-size:12px;color:var(--x-muted);}
.sx .table-footer{background:#fff;border-top:1px solid #eeebf8;padding:8px 12px;font-size:11px;font-weight:600;color:var(--x-muted);}
.sx .table-footer-left select{height:28px;border-radius:8px;font-size:11.5px;border:1px solid var(--x-border);color:var(--x-navy);}
.sx .pagination button{min-width:28px;height:28px;border-radius:8px;font-size:11.5px;border:1px solid var(--x-border);color:var(--x-navy);background:#fff;}
.sx .pagination button:hover:not(:disabled){background:#f4effd;color:var(--x-purple);border-color:#d9ccf5;}
.sx .pagination button.active{background:linear-gradient(135deg,#7a49d6,#5427a8);border-color:transparent;color:#fff;}
.sx .col-vis-panel{border-radius:11px;border:1px solid var(--x-border);box-shadow:0 12px 28px rgba(60,40,130,.18);}
@media(max-width:768px){
 .content.sx{padding:8px 10px 90px;}
 .sx .x-title{font-size:15px;}.sx .x-ic{width:34px;height:34px;}
 .sx .ap-left,.sx .ap-right{width:100%;}.sx .ap-search-wrap{max-width:none;flex-basis:100%;}
 .sx .ap-right{flex-wrap:wrap;}.sx .ap-date{flex:1 1 110px;min-width:0;}
}
.sx .hk-hero{gap:10px;margin:0 0 10px;padding-top:4px;}
.sx .hk-back{width:32px;height:32px;border-radius:9px;border:1px solid #e8e4f5;color:#6b6890;font-size:12px;}
.sx .hk-back:hover{border-color:#6a35c4;color:#6a35c4;background:#f4effd;}
.sx .hk-hero h1{font-size:16px;font-weight:800;color:#1b1f4f;}
.sx .hk-hero p{font-size:10px;font-weight:600;color:#6e7399;margin-top:2px;}
.sx .hk-hero>div{min-width:0;}
.sx .hk-star{margin-left:2px;font-size:15px;color:#b9b6d6;}
.sx .hk-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0;margin-bottom:8px;}
.sx .hk-kpi{border:none;border-radius:0;padding:8px 12px;gap:9px;position:relative;box-shadow:none;min-width:0;}
.sx .hk-kpi::after{content:"";position:absolute;right:0;top:15%;bottom:15%;width:1px;background:#cfc9e6;}
.sx .hk-kpi.k4::after{display:none;}
.sx .hk-kpi .ic{width:32px;height:32px;border-radius:50%;font-size:13px;}
.sx .hk-kpi small{font-size:11px;font-weight:700;white-space:nowrap;}
.sx .hk-kpi b{font-size:13.5px;font-weight:800;color:#1b1f4f;margin-top:1px;}
.sx .hk-kpi.k1,.sx .hk-kpi.k2{background:linear-gradient(120deg,#e7faf2,#dff5ec);}
.sx .hk-kpi.k3{background:linear-gradient(120deg,#eaf2ff,#e2edff);}
.sx .hk-kpi.k4{background:linear-gradient(120deg,#fdeeee,#fbe4e4);}
.sx .hk-kpi.k1{border-radius:12px 0 0 12px}.sx .hk-kpi.k4{border-radius:0 12px 12px 0}
.sx .hk-kpi.k1 .ic{background:#ddd0f7;color:#6a35c4}.sx .hk-kpi.k1 small{color:#1b1f4f}
.sx .hk-kpi.k2 .ic{background:#bdeedb;color:#0b8f64}.sx .hk-kpi.k2 small{color:#0b8f64}
.sx .hk-kpi.k3 .ic{background:#cfe0fd;color:#2b6be0}.sx .hk-kpi.k3 small{color:#2b6be0}
.sx .hk-kpi.k4 .ic{background:#f8c9c9;color:#e0242f}.sx .hk-kpi.k4 small{color:#e0242f}
.sx .hk-ico{width:22px;height:22px;border-radius:7px;font-size:10px;margin-right:8px;background:#efe8fc;color:#6a35c4;}
@media(max-width:1100px){.sx .hk-kpis{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.sx .hk-kpi{border-radius:12px!important}.sx .hk-kpi::after{display:none}}
@media(max-width:768px){.sx .hk-hero p{font-size:10px;line-height:1.3}.sx .hk-hero h1{font-size:15px}.sx .hk-kpi{padding:7px 10px}}
.sx .hk-star{width:26px;height:26px;display:flex;align-items:center;justify-content:center;flex-shrink:0;cursor:pointer;}

.sx .ap-go,.sx .ap-go:hover{background:linear-gradient(135deg,#12c68c,#0a9f68);box-shadow:0 5px 12px rgba(14,166,107,.28);color:#fff;}
.sx .ap-go:hover{filter:brightness(1.07);}
.sx .ap-search-wrap i{color:#0a9f68;}
.sx .hk-ic{width:38px;height:38px;border-radius:50%;background:linear-gradient(145deg,#c4f2e3,#e9fbf4);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(14,166,107,.15);}
.sx .hk-ic i{font-size:16px;color:#13a870;}
@media(max-width:768px){.sx .hk-ic{width:34px;height:34px;}}
</style>
</head>
<body>
<div class="overlay-bg" id="overlayBg"></div>
<div class="app">

<?php include 'components/company_insider_sidebar.php'; ?>

<div class="main" id="mainWrap">

  <?php include 'components/company_insider_header.php'; ?>

  <div class="content sx">

    <div class="ap-header-row">
      <div class="ap-left">
        <div class="ap-search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="globalSearch" placeholder="Search" autocomplete="off">
        </div>
      </div>
      <div class="ap-right">
        <input type="date" class="ap-date" id="startDate" value="2026-04-01" aria-label="Start Date" title="Start Date">
        <input type="date" class="ap-date" id="endDate" value="2027-03-31" aria-label="End Date" title="End Date">
        <button type="button" class="ap-go" id="dateSearchBtn" aria-label="Search by date"><i class="fa-solid fa-magnifying-glass"></i></button>
        <button type="button" class="ap-icon-btn blue" id="refreshBtn" aria-label="Refresh"><i class="fa-solid fa-rotate-right"></i></button>
        <button type="button" class="ap-icon-btn purple" id="exportBtn" aria-label="Export"><i class="fa-solid fa-file-export"></i> <span>Export</span></button>
        <div class="col-vis-wrap">
          <button type="button" class="ap-icon-btn orange" id="colVisBtn" aria-label="Columns"><i class="fa-solid fa-sliders"></i> <span>Columns</span></button>
          <div class="col-vis-panel" id="colVisPanel">
            <div class="cv-title">Show / Hide Columns</div>
            <?php foreach ($columns as $key => $col): if ($key === 'bulk' || $key === 'action') continue; ?>
            <div class="col-vis-item">
              <input type="checkbox" id="cv-<?php echo $key; ?>" data-colkey="<?php echo $key; ?>" <?php echo $col[1] ? 'checked' : ''; ?>>
              <label for="cv-<?php echo $key; ?>"><?php echo htmlspecialchars($key === 'c_rate' ? 'Consumed Rate' : ($key === 'c_qty' ? 'Consumed Qty' : ($key === 'p_rate' ? 'Produced Rate' : ($key === 'p_qty' ? 'Produced Qty' : $col[0])))); ?></label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="ap-card-head">
        <h2>Manage GST Journal Entries</h2>
      </div>

      <div class="bulk-bar" id="bulkBar">
        <span><span id="bulkCount">0</span> selected</span>
        <button type="button" class="b-del" id="bulkDelete"><i class="fa-solid fa-trash"></i> Delete Selected</button>
        <button type="button" class="b-clear" id="bulkClear">Clear</button>
      </div>

      <div class="table-wrap">
        <table class="ap-table" id="journalTable">
          <thead>
            <tr class="totals-row">
              <?php foreach ($columns as $key => $col): ?>
              <th data-colkey="<?php echo $key; ?>" class="<?php echo vc($columns, $key); ?>"><?php if ($col[3]): ?><span class="total-pill" id="total-<?php echo $key; ?>">&#8377;0.00</span><?php endif; ?></th>
              <?php endforeach; ?>
            </tr>
            <tr>
              <?php foreach ($columns as $key => $col): ?>
              <th data-colkey="<?php echo $key; ?>" data-numeric="<?php echo $col[5]; ?>" class="<?php echo trim(vc($columns, $key) . ' ' . $col[6] . ($col[2] ? ' sortable' : '')); ?>"><?php echo htmlspecialchars($col[0]); ?><?php if ($col[2]): ?><i class="fa-solid fa-sort"></i><?php endif; ?></th>
              <?php endforeach; ?>
            </tr>
            <tr class="filter-row">
              <?php foreach ($columns as $key => $col): ?>
              <th data-colkey="<?php echo $key; ?>" class="<?php echo trim(vc($columns, $key) . ' ' . ($key === 'bulk' ? 'c' : '')); ?>">
                <?php if ($key === 'bulk'): ?><input type="checkbox" id="selectAll" aria-label="Select all"><?php elseif ($col[4]): ?><input type="text" class="col-filter" data-filter="<?php echo $key; ?>" placeholder="Search" autocomplete="off"><?php endif; ?>
              </th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($journals as $j): ?>
            <tr data-id="<?php echo $j['id']; ?>" data-date="<?php echo $j['voucher_iso']; ?>" data-taxable="<?php echo $j['taxable_amount']; ?>" data-cgst="<?php echo $j['cgst']; ?>" data-sgst="<?php echo $j['sgst']; ?>" data-igst="<?php echo $j['igst']; ?>" data-debit="<?php echo $j['debit']; ?>" data-credit="<?php echo $j['credit']; ?>">
              <td data-colkey="bulk" class="c <?php echo vc($columns, 'bulk'); ?>"><input type="checkbox" class="row-chk" aria-label="Select row"></td>
              <?php foreach (['voucher_number','voucher_date','entry_type','ledger_name','party_name','gstin','tax_rate','taxable_amount','cgst','sgst','igst','debit','credit','narration'] as $key): ?>
              <td data-colkey="<?php echo $key; ?>" data-sort="<?php echo htmlspecialchars((string)($key === 'voucher_date' ? $j['voucher_iso'] : $j[$key])); ?>" class="<?php echo in_array($key, ['tax_rate','taxable_amount','cgst','sgst','igst','debit','credit'], true) ? 'num ' : ''; ?><?php echo vc($columns, $key); ?>"><?php echo in_array($key, ['tax_rate','taxable_amount','cgst','sgst','igst','debit','credit'], true) ? number_format((float)$j[$key], 2) . ($key === 'tax_rate' ? '%' : '') : htmlspecialchars((string)$j[$key]); ?></td>
              <?php endforeach; ?>
              <td data-colkey="action" class="c <?php echo vc($columns, 'action'); ?>"><span class="act-wrap"><a class="act-btn edit" href="add_gst_journal_entry.php?id=<?php echo $j['id']; ?>" title="Edit"><i class="fa-solid fa-pen"></i></a><button type="button" class="act-btn del" title="Delete"><i class="fa-solid fa-trash"></i></button></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="ap-empty" id="emptyState">No data found</div>

      <div class="table-footer">
        <div class="table-footer-left">
          <span>Show</span>
          <select id="pageSizeSelect">
            <option value="25" selected>25</option>
            <option value="50">50</option>
            <option value="100">100</option>
            <option value="150">150</option>
          </select>
          <span id="entriesInfo">Showing 0 of 0 entries</span>
        </div>
        <div class="pagination" id="paginationControls"></div>
      </div>
    </div>

  </div>
</div>
</div>

<div class="exp-overlay" id="expOverlay">
  <div class="exp-modal" role="dialog" aria-modal="true" aria-label="Export">
    <div class="exp-head">
      <b>Export GST Journal Entry</b>
      <button type="button" class="exp-close" id="expClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="exp-sub" id="expSub">Choose a format to download</div>
    <div class="exp-opts">
      <button type="button" class="exp-opt pdf" id="expPdf"><i class="fa-solid fa-file-pdf"></i>Export to PDF</button>
      <button type="button" class="exp-opt xl" id="expXl"><i class="fa-solid fa-file-excel"></i>Export to Excel</button>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
var sidebar = document.getElementById('sidebar');
var mainWrap = document.getElementById('mainWrap');
var overlay = document.getElementById('overlayBg');
var COMPANY = <?php echo json_encode($company_name); ?>;
var FYEAR = <?php echo json_encode($fy); ?>;
var DEFAULT_START = '2026-04-01';
var DEFAULT_END = '2027-03-31';

document.querySelectorAll('.toggle-sub').forEach(function(link){
  link.addEventListener('click', function(e){
    e.stopPropagation();
    var item = link.closest('.menu-item');
    var parentList = item.parentElement;
    var siblings = parentList.querySelectorAll(':scope > .menu-item.open');
    var isOpen = item.classList.contains('open');
    siblings.forEach(function(sib){ if(sib !== item) sib.classList.remove('open'); });
    item.classList.toggle('open', !isOpen);
  });
});

var collapseBtn = document.getElementById('collapseBtn');
if (collapseBtn) {
  collapseBtn.addEventListener('click', function(){
    sidebar.classList.toggle('collapsed');
    mainWrap.classList.toggle('collapsed');
  });
}

var mobileToggle = document.getElementById('mobileToggle');
if (mobileToggle) {
  mobileToggle.addEventListener('click', function(){
    sidebar.classList.add('mobile-open');
    overlay.classList.add('show');
  });
}
if (overlay) {
  overlay.addEventListener('click', function(){
    sidebar.classList.remove('mobile-open');
    overlay.classList.remove('show');
  });
}

function closeAllFloatingPanels(){
  document.querySelectorAll('.dropdown-panel.show').forEach(function(p){ p.classList.remove('show'); });
}

function toggleDropdown(btnId, panelId){
  var btn = document.getElementById(btnId);
  var panel = document.getElementById(panelId);
  if (!btn || !panel) return;
  btn.addEventListener('click', function(e){
    e.stopPropagation();
    var wasOpen = panel.classList.contains('show');
    closeAllFloatingPanels();
    document.querySelectorAll('.col-vis-panel.show').forEach(function(p){ if (p !== panel) p.classList.remove('show'); });
    panel.classList.toggle('show', !wasOpen);
  });
  panel.addEventListener('click', function(e){
    e.stopPropagation();
  });
}
toggleDropdown('notifBtn','notifPanel');
toggleDropdown('phoneBtn','phonePanel');
toggleDropdown('profileBtn','profilePanel');
toggleDropdown('colVisBtn','colVisPanel');
document.addEventListener('click', function(){
  closeAllFloatingPanels();
  document.querySelectorAll('.col-vis-panel.show').forEach(function(p){ p.classList.remove('show'); });
});
document.addEventListener('keydown', function(e){
  if (e.key === 'Escape') {
    closeAllFloatingPanels();
    document.querySelectorAll('.col-vis-panel.show').forEach(function(p){ p.classList.remove('show'); });
    closeExport();
  }
});
window.addEventListener('resize', closeAllFloatingPanels);

var COL_STORAGE_KEY = 'gstJournalColumnVisibility';

function applyColumnVisibility(){
  document.querySelectorAll('#colVisPanel input[type="checkbox"]').forEach(function(chk){
    var key = chk.getAttribute('data-colkey');
    var visible = chk.checked;
    document.querySelectorAll('#journalTable [data-colkey="' + key + '"]').forEach(function(cell){
      cell.classList.toggle('col-hidden', !visible);
    });
  });
}

function saveColumnVisibility(){
  var state = {};
  document.querySelectorAll('#colVisPanel input[type="checkbox"]').forEach(function(chk){
    state[chk.getAttribute('data-colkey')] = chk.checked;
  });
  try { localStorage.setItem(COL_STORAGE_KEY, JSON.stringify(state)); } catch(e) {}
}

function loadColumnVisibility(){
  var raw;
  try { raw = localStorage.getItem(COL_STORAGE_KEY); } catch(e) { raw = null; }
  if (!raw) return;
  try {
    var state = JSON.parse(raw);
    document.querySelectorAll('#colVisPanel input[type="checkbox"]').forEach(function(chk){
      var key = chk.getAttribute('data-colkey');
      if (Object.prototype.hasOwnProperty.call(state, key)) chk.checked = state[key];
    });
  } catch(e) {}
}

loadColumnVisibility();
applyColumnVisibility();

document.querySelectorAll('#colVisPanel input[type="checkbox"]').forEach(function(chk){
  chk.addEventListener('click', function(e){ e.stopPropagation(); });
  chk.addEventListener('change', function(e){
    e.stopPropagation();
    applyColumnVisibility();
    saveColumnVisibility();
  });
});
document.querySelectorAll('#colVisPanel .col-vis-item label').forEach(function(lbl){
  lbl.addEventListener('click', function(e){ e.stopPropagation(); });
});

var currentPage = 1;
var pageSize = parseInt(document.getElementById('pageSizeSelect').value, 10) || 150;
var appliedStart = DEFAULT_START;
var appliedEnd = DEFAULT_END;

var searchInput = document.getElementById('globalSearch');
var startInput = document.getElementById('startDate');
var endInput = document.getElementById('endDate');
var selectAll = document.getElementById('selectAll');
var bulkBar = document.getElementById('bulkBar');

function formatInr(n){
  return '\u20B9' + n.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

function getAllRows(){
  return Array.prototype.slice.call(document.querySelectorAll('#journalTable tbody tr'));
}

function cellText(row, key){
  var c = row.querySelector('[data-colkey="' + key + '"]');
  return c ? c.textContent.trim().toLowerCase() : '';
}

function getFilteredRows(){
  var g = searchInput.value.trim().toLowerCase();
  var f = {};
  document.querySelectorAll('.col-filter').forEach(function(i){
    var v = i.value.trim().toLowerCase();
    if (v) f[i.getAttribute('data-filter')] = v;
  });
  return getAllRows().filter(function(row){
    var d = row.getAttribute('data-date');
    if (appliedStart && d < appliedStart) return false;
    if (appliedEnd && d > appliedEnd) return false;
    if (g && row.textContent.toLowerCase().indexOf(g) === -1) return false;
    for (var k in f) {
      if (Object.prototype.hasOwnProperty.call(f, k) && cellText(row, k).indexOf(f[k]) === -1) return false;
    }
    return true;
  });
}

function updateTotals(rows){
  ['taxable','cgst','sgst','igst','debit','credit'].forEach(function(key){
    var total = 0;
    rows.forEach(function(row){ total += parseFloat(row.getAttribute('data-' + key)) || 0; });
    var el = document.getElementById('total-' + (key === 'taxable' ? 'taxable_amount' : key));
    if (el) el.textContent = formatInr(total);
  });
}

function getPageNumbersToShow(current, total){
  var pages = [];
  if (total <= 7) {
    for (var i = 1; i <= total; i++) pages.push(i);
    return pages;
  }
  pages.push(1);
  if (current > 3) pages.push('...');
  var start = Math.max(2, current - 1);
  var end = Math.min(total - 1, current + 1);
  for (var j = start; j <= end; j++) pages.push(j);
  if (current < total - 2) pages.push('...');
  pages.push(total);
  return pages;
}

function renderPaginationButtons(totalPages){
  var wrap = document.getElementById('paginationControls');
  wrap.innerHTML = '';

  var prevBtn = document.createElement('button');
  prevBtn.type = 'button';
  prevBtn.innerHTML = '&lsaquo;';
  prevBtn.disabled = currentPage <= 1;
  prevBtn.addEventListener('click', function(){
    if (currentPage > 1) { currentPage--; renderTable(); }
  });
  wrap.appendChild(prevBtn);

  getPageNumbersToShow(currentPage, totalPages).forEach(function(p){
    if (p === '...') {
      var span = document.createElement('span');
      span.className = 'pagination-ellipsis';
      span.textContent = '...';
      wrap.appendChild(span);
      return;
    }
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = p;
    if (p === currentPage) btn.classList.add('active');
    btn.addEventListener('click', function(){
      currentPage = p;
      renderTable();
    });
    wrap.appendChild(btn);
  });

  var nextBtn = document.createElement('button');
  nextBtn.type = 'button';
  nextBtn.innerHTML = '&rsaquo;';
  nextBtn.disabled = currentPage >= totalPages;
  nextBtn.addEventListener('click', function(){
    if (currentPage < totalPages) { currentPage++; renderTable(); }
  });
  wrap.appendChild(nextBtn);
}

function getSelectedRows(){
  return getAllRows().filter(function(r){
    var c = r.querySelector('.row-chk');
    return c && c.checked;
  });
}

function refreshSelectionUi(){
  var selected = getSelectedRows();
  document.getElementById('bulkCount').textContent = selected.length;
  bulkBar.classList.toggle('show', selected.length > 0);
  var visible = getAllRows().filter(function(r){ return r.style.display !== 'none'; });
  var allChecked = visible.length > 0 && visible.every(function(r){ return r.querySelector('.row-chk').checked; });
  selectAll.checked = allChecked;
  if (window.hkKpiUpdate) window.hkKpiUpdate();
}

function renderTable(){
  var allRows = getAllRows();
  var filtered = getFilteredRows();
  var total = filtered.length;
  var totalPages = Math.max(1, Math.ceil(total / pageSize));
  if (currentPage > totalPages) currentPage = totalPages;
  if (currentPage < 1) currentPage = 1;
  var start = (currentPage - 1) * pageSize;
  var end = Math.min(start + pageSize, total);

  allRows.forEach(function(r){ r.style.display = 'none'; });
  filtered.slice(start, end).forEach(function(r){ r.style.display = ''; });

  document.getElementById('emptyState').classList.toggle('show', total === 0);
  document.getElementById('entriesInfo').textContent = total === 0 ? 'Showing 0 to 0 of 0 entries' : ('Showing ' + (start + 1) + ' to ' + end + ' of ' + total + ' entries');

  updateTotals(filtered);
  renderPaginationButtons(totalPages);
  refreshSelectionUi();
}

document.getElementById('dateSearchBtn').addEventListener('click', function(){
  var s = startInput.value;
  var e = endInput.value;
  if (s && e && s > e) {
    var tmp = s; s = e; e = tmp;
    startInput.value = s;
    endInput.value = e;
  }
  appliedStart = s;
  appliedEnd = e;
  currentPage = 1;
  renderTable();
});

searchInput.addEventListener('input', function(){
  currentPage = 1;
  renderTable();
});

document.querySelectorAll('.col-filter').forEach(function(inp){
  inp.addEventListener('input', function(){
    currentPage = 1;
    renderTable();
  });
});

document.getElementById('pageSizeSelect').addEventListener('change', function(){
  pageSize = parseInt(this.value, 10) || 150;
  currentPage = 1;
  renderTable();
});

selectAll.addEventListener('change', function(){
  var on = selectAll.checked;
  getAllRows().forEach(function(r){
    if (r.style.display !== 'none') r.querySelector('.row-chk').checked = on;
  });
  refreshSelectionUi();
});

document.querySelector('#journalTable tbody').addEventListener('change', function(e){
  if (e.target.classList.contains('row-chk')) refreshSelectionUi();
});

document.querySelector('#journalTable tbody').addEventListener('click', function(e){
  var btn = e.target.closest('.act-btn.del');
  if (!btn) return;
  if (!confirm('Delete this GST journal entry?')) return;
  var row = btn.closest('tr');
  row.parentNode.removeChild(row);
  renderTable();
});

document.getElementById('bulkDelete').addEventListener('click', function(){
  var rows = getSelectedRows();
  if (!rows.length) return;
  if (!confirm('Delete ' + rows.length + ' selected entries?')) return;
  rows.forEach(function(r){ r.parentNode.removeChild(r); });
  renderTable();
});

document.getElementById('bulkClear').addEventListener('click', function(){
  getAllRows().forEach(function(r){ r.querySelector('.row-chk').checked = false; });
  refreshSelectionUi();
});

document.getElementById('refreshBtn').addEventListener('click', function(){
  var btn = this;
  btn.classList.remove('spin');
  void btn.offsetWidth;
  btn.classList.add('spin');
  startInput.value = DEFAULT_START;
  endInput.value = DEFAULT_END;
  appliedStart = DEFAULT_START;
  appliedEnd = DEFAULT_END;
  searchInput.value = '';
  document.querySelectorAll('.col-filter').forEach(function(i){ i.value = ''; });
  document.querySelectorAll('#journalTable thead th.sortable').forEach(function(h){
    h.removeAttribute('data-dir');
    var icon = h.querySelector('i');
    if (icon) icon.className = 'fa-solid fa-sort';
  });
  var tbody = document.querySelector('#journalTable tbody');
  getAllRows().sort(function(a, b){
    return parseInt(a.getAttribute('data-id'), 10) - parseInt(b.getAttribute('data-id'), 10);
  }).sort(function(a, b){
    var ad = a.getAttribute('data-date'), bd = b.getAttribute('data-date');
    return ad < bd ? 1 : (ad > bd ? -1 : 0);
  }).forEach(function(r){ tbody.appendChild(r); });
  getAllRows().forEach(function(r){ r.querySelector('.row-chk').checked = false; });
  currentPage = 1;
  renderTable();
});

document.querySelectorAll('#journalTable thead th.sortable').forEach(function(th){
  th.addEventListener('click', function(){
    var key = th.getAttribute('data-colkey');
    var numeric = th.getAttribute('data-numeric') === '1';
    var dir = th.getAttribute('data-dir') === 'asc' ? 'desc' : 'asc';
    document.querySelectorAll('#journalTable thead th.sortable').forEach(function(h){
      h.removeAttribute('data-dir');
      var icon = h.querySelector('i');
      if (icon) icon.className = 'fa-solid fa-sort';
    });
    th.setAttribute('data-dir', dir);
    var thIcon = th.querySelector('i');
    if (thIcon) thIcon.className = dir === 'asc' ? 'fa-solid fa-sort-up' : 'fa-solid fa-sort-down';
    var tbody = document.querySelector('#journalTable tbody');
    var rows = getAllRows();
    function val(row){
      var cell = row.querySelector('[data-colkey="' + key + '"]');
      if (!cell) return '';
      var s = cell.getAttribute('data-sort');
      return s !== null ? s : cell.textContent.trim();
    }
    rows.sort(function(a, b){
      var av = val(a), bv = val(b);
      if (numeric) {
        var an = parseFloat(av) || 0;
        var bn = parseFloat(bv) || 0;
        return dir === 'asc' ? an - bn : bn - an;
      }
      return dir === 'asc' ? av.localeCompare(bv, undefined, {numeric: true}) : bv.localeCompare(av, undefined, {numeric: true});
    });
    rows.forEach(function(r){ tbody.appendChild(r); });
    currentPage = 1;
    renderTable();
  });
});

var EXPORT_LABELS = {voucher_number:'Voucher Number',voucher_date:'Voucher Date',entry_type:'Entry Type',ledger_name:'GST Ledger',party_name:'Party Name',gstin:'GSTIN',tax_rate:'Tax Rate',taxable_amount:'Taxable Amount',cgst:'CGST',sgst:'SGST',igst:'IGST',debit:'Debit',credit:'Credit',narration:'Narration'};
var EXPORT_ORDER = ['voucher_number','voucher_date','entry_type','ledger_name','party_name','gstin','tax_rate','taxable_amount','cgst','sgst','igst','debit','credit','narration'];

function getExportData(){
  var selected = getSelectedRows();
  var rows = selected.length ? selected : getFilteredRows();
  var keys = EXPORT_ORDER.filter(function(k){
    var chk = document.getElementById('cv-' + k);
    return chk ? chk.checked : true;
  });
  var head = keys.map(function(k){ return EXPORT_LABELS[k]; });
  var body = rows.map(function(r){
    return keys.map(function(k){
      var c = r.querySelector('[data-colkey="' + k + '"]');
      return c ? c.textContent.trim() : '';
    });
  });
  var totals = {};
  ['taxable','cgst','sgst','igst','debit','credit'].forEach(function(k){ totals[k] = 0; rows.forEach(function(r){ totals[k] += parseFloat(r.getAttribute('data-' + k)) || 0; }); });
  var fmt = function(n){ return n.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}); };
  var foot = keys.map(function(k, i){
    if (k === 'taxable_amount') return fmt(totals.taxable);
    if (totals[k] !== undefined) return fmt(totals[k]);
    return i === 0 ? 'Total' : '';
  });
  return {head: head, body: body, foot: foot, selected: selected.length, count: rows.length};
}

function stamp(){
  var d = new Date();
  var pad = function(n){ return (n < 10 ? '0' : '') + n; };
  return d.getFullYear() + pad(d.getMonth() + 1) + pad(d.getDate()) + '_' + pad(d.getHours()) + pad(d.getMinutes());
}

function escHtml(s){
  return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function exportExcel(){
  var d = getExportData();
  var html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8"></head><body><table border="1">';
  html += '<tr><td colspan="' + d.head.length + '"><b>' + escHtml(COMPANY) + ' - GST Journal Entry (FY ' + escHtml(FYEAR) + ')</b></td></tr>';
  html += '<tr>' + d.head.map(function(h){ return '<th style="background:#473c97;color:#ffffff">' + escHtml(h) + '</th>'; }).join('') + '</tr>';
  d.body.forEach(function(r){
    html += '<tr>' + r.map(function(c){ return '<td>' + escHtml(c) + '</td>'; }).join('') + '</tr>';
  });
  html += '<tr>' + d.foot.map(function(c){ return '<td><b>' + escHtml(c) + '</b></td>'; }).join('') + '</tr>';
  html += '</table></body></html>';
  var blob = new Blob(['\ufeff' + html], {type: 'application/vnd.ms-excel;charset=utf-8;'});
  var url = URL.createObjectURL(blob);
  var a = document.createElement('a');
  a.href = url;
  a.download = 'GST_Journal_Entry_' + stamp() + '.xls';
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  setTimeout(function(){ URL.revokeObjectURL(url); }, 1000);
  closeExport();
}

function exportPdf(){
  if (!window.jspdf || !window.jspdf.jsPDF) {
    alert('PDF library could not be loaded. Please check your internet connection.');
    return;
  }
  var d = getExportData();
  var doc = new window.jspdf.jsPDF({orientation: 'landscape', unit: 'pt', format: 'a4'});
  doc.setFontSize(14);
  doc.text(COMPANY + ' - GST Journal Entry', 30, 32);
  doc.setFontSize(9);
  doc.text('FY ' + FYEAR + '   |   Period: ' + (appliedStart || 'All') + ' to ' + (appliedEnd || 'All'), 30, 46);
  var foot = d.foot.map(function(c, i){ return (c && i > 0) ? 'Rs. ' + c : c; });
  doc.autoTable({
    head: [d.head],
    body: d.body,
    foot: [foot],
    startY: 56,
    theme: 'grid',
    styles: {fontSize: 7.5, cellPadding: 3, overflow: 'linebreak'},
    headStyles: {fillColor: [71, 60, 151], textColor: 255},
    footStyles: {fillColor: [241, 239, 251], textColor: [31, 29, 61], fontStyle: 'bold'},
    margin: {left: 30, right: 30}
  });
  doc.save('GST_Journal_Entry_' + stamp() + '.pdf');
  closeExport();
}

var expOverlay = document.getElementById('expOverlay');
function openExport(){
  var sel = getSelectedRows().length;
  document.getElementById('expSub').textContent = sel ? ('Exporting ' + sel + ' selected entries') : 'Exporting all filtered entries';
  expOverlay.classList.add('show');
}
function closeExport(){
  expOverlay.classList.remove('show');
}
document.getElementById('exportBtn').addEventListener('click', openExport);
document.getElementById('expClose').addEventListener('click', closeExport);
expOverlay.addEventListener('click', function(e){ if (e.target === expOverlay) closeExport(); });
document.getElementById('expPdf').addEventListener('click', exportPdf);
document.getElementById('expXl').addEventListener('click', exportExcel);

renderTable();
</script>
<script>
(function(){
  function ready(fn){ if(document.readyState!=='loading') fn(); else document.addEventListener('DOMContentLoaded',fn); }
  ready(function(){
    try{
      var content = document.querySelector('.content');
      var table = document.querySelector('.card table');
      if(!content || !table) return;

      var titleEl = document.querySelector('.page-title');
      var title = titleEl ? titleEl.textContent.trim() : document.title.split('|')[0].trim();
      var coSel = document.querySelector('.company-select select');
      var fySel = document.querySelector('.fy-select select');
      var co = coSel && coSel.selectedOptions[0] ? coSel.selectedOptions[0].text.trim() : '';
      var fy = fySel && fySel.selectedOptions[0] ? fySel.selectedOptions[0].text.trim() : '';
      var sub = [co, fy ? 'FY ' + fy.replace(/^FY\s*/i,'') : ''].filter(Boolean).join(' \u2022 ');

      var hero = document.createElement('div');
      hero.className = 'hk-hero';
      hero.innerHTML =
        '<button type="button" class="hk-back" title="Back" aria-label="Back"><i class="fa-solid fa-chevron-left"></i></button>' +
        '<span class="hk-ic"><i class="fa-solid fa-file-invoice-dollar"></i></span>' +
        '<div><h1></h1><p></p></div>' +
        '<button type="button" class="hk-star" title="Favourite" aria-label="Favourite"><i class="fa-regular fa-star"></i></button>';
      hero.querySelector('h1').textContent = title;
      var p = hero.querySelector('p'); if(sub) p.textContent = sub; else p.style.display='none';
      hero.querySelector('.hk-back').addEventListener('click', function(){ history.back(); });
      var star = hero.querySelector('.hk-star');
      star.addEventListener('click', function(){
        var on = star.classList.toggle('on');
        star.firstChild.className = on ? 'fa-solid fa-star' : 'fa-regular fa-star';
      });

      var tbody = table.tBodies[0];
      var kpiWrap = document.createElement('div');
      kpiWrap.className = 'hk-kpis';
      var defs = [
        ['k1','fa-list','Total records'],
        ['k2','fa-filter','Showing now'],
        ['k3','fa-square-check','Selected'],
        ['k4','fa-table-columns','Visible columns']
      ];
      defs.forEach(function(d){
        var c = document.createElement('div'); c.className = 'hk-kpi ' + d[0];
        c.innerHTML = '<div class="ic"><i class="fa-solid ' + d[1] + '"></i></div><div><small>' + d[2] + '</small><b>0</b></div>';
        kpiWrap.appendChild(c);
      });
      var vals = kpiWrap.querySelectorAll('b');

      function isVisible(el){ return el.style.display !== 'none' && !el.classList.contains('col-hidden'); }
      function update(){
        var rows = tbody ? Array.prototype.slice.call(tbody.rows) : [];
        var shown = rows.filter(function(r){ return r.style.display !== 'none'; });
        var sel = rows.filter(function(r){ var c = r.querySelector('.row-chk'); return c && c.checked; }).length;
        var ths = table.tHead && table.tHead.rows[0] ? Array.prototype.slice.call(table.tHead.rows[0].cells) : [];
        vals[0].textContent = rows.length;
        vals[1].textContent = shown.length;
        vals[2].textContent = sel;
        vals[3].textContent = ths.filter(isVisible).length;
      }
      window.hkKpiUpdate = update;

      content.insertBefore(kpiWrap, content.firstChild);
      content.insertBefore(hero, content.firstChild);
      update();
      if(tbody && window.MutationObserver){
        new MutationObserver(update).observe(tbody, {childList:true, subtree:true, attributes:true, attributeFilter:['style','class']});
      }
      if(table.tHead && window.MutationObserver){
        new MutationObserver(update).observe(table.tHead, {subtree:true, attributes:true, attributeFilter:['class']});
      }
    }catch(e){ if(window.console) console.warn('hk-ui skipped:', e); }
  });
})();
</script>
<script>
(function(){
  function init(){
    var left=document.querySelector('.topbar-left'), sec=document.querySelector('.topbar-right-secondary'),
        eye=document.getElementById('eyeToggle');
    if(!left||!sec||document.getElementById('ctrlDrawer')) return;

    var search=document.querySelector('.topbar-right > .icon-btn:not(#eyeToggle)');
    if(search) sec.insertBefore(search, sec.firstChild);
    if(eye) sec.insertBefore(eye, sec.firstChild);

    var coSel=document.querySelector('.company-select select'), fySel=document.querySelector('.fy-select select'),
        quick=document.querySelectorAll('.qbtn-group .qbtn');

    var btn=document.createElement('button');
    btn.className='icon-btn ctrl-btn'; btn.id='ctrlBtn'; btn.type='button'; btn.setAttribute('aria-label','Open controls');
    btn.innerHTML='<i class="fa-solid fa-sliders"></i>';
    sec.appendChild(btn);

    var ov=document.createElement('div'); ov.className='ctrl-overlay'; ov.id='ctrlOverlay';
    var dr=document.createElement('aside'); dr.className='ctrl-drawer'; dr.id='ctrlDrawer'; dr.setAttribute('aria-hidden','true');
    dr.innerHTML=
      '<div class="ctrl-head"><span class="ctrl-title">Controls</span>'+
      '<button type="button" class="icon-btn ctrl-close" id="ctrlClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>'+
      '<div class="ctrl-body"><div class="ctrl-field" id="ctrlCo"></div><div class="ctrl-field" id="ctrlFy"></div>'+
      '<div class="ctrl-label">Quick add</div><div class="ctrl-quick" id="ctrlQuick"></div></div>';
    document.body.appendChild(ov); document.body.appendChild(dr);

    if(coSel){ var c=coSel.cloneNode(true); c.className='ctrl-select'; c.selectedIndex=coSel.selectedIndex; document.getElementById('ctrlCo').appendChild(c); }
    if(fySel){ var f=fySel.cloneNode(true); f.className='ctrl-select'; f.selectedIndex=fySel.selectedIndex; document.getElementById('ctrlFy').appendChild(f); }
    quick.forEach(function(a){ var q=a.cloneNode(true); q.className=''; document.getElementById('ctrlQuick').appendChild(q);
      var on=function(){ q.classList.add('is-hover'); }, off=function(){ q.classList.remove('is-hover'); };
      q.addEventListener('mouseenter',on); q.addEventListener('mouseleave',off);
      q.addEventListener('pointerenter',on); q.addEventListener('pointerleave',off);
      q.addEventListener('touchstart',on,{passive:true}); q.addEventListener('touchend',function(){ setTimeout(off,250); }); q.addEventListener('touchcancel',off);
    });

    function openD(e){ e.stopPropagation(); document.querySelectorAll('.dropdown-panel.show').forEach(function(p){p.classList.remove('show');}); dr.classList.add('show'); ov.classList.add('show'); dr.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; }
    function closeD(){ dr.classList.remove('show'); ov.classList.remove('show'); dr.setAttribute('aria-hidden','true'); document.body.style.overflow=''; }
    btn.addEventListener('click',openD);
    document.getElementById('ctrlClose').addEventListener('click',closeD);
    ov.addEventListener('click',closeD);
    document.addEventListener('keydown',function(e){ if(e.key==='Escape') closeD(); });
  }
  if(document.readyState!=='loading') init(); else document.addEventListener('DOMContentLoaded',init);
})();
</script>
<script>
(function(){
  function addSupport(){
    if(document.getElementById('supportBtn')) return;
    var link=document.createElement('a');
    link.id='supportBtn';
    link.className='support-btn';
    link.href='support_ticket.php';
    link.title='Support';
    link.setAttribute('aria-label','Support');
    link.innerHTML='<i class="fa-solid fa-headset"></i><span class="support-text">Support</span>';

    var phoneWrap=document.querySelector('.topbar .phone-wrap');
    var sec=document.querySelector('.topbar .topbar-right-secondary');
    var right=document.querySelector('.topbar .topbar-right');
    var bar=document.querySelector('.topbar');

    if(phoneWrap && phoneWrap.parentNode){
      phoneWrap.parentNode.insertBefore(link, phoneWrap);
    } else if(sec){
      sec.insertBefore(link, sec.firstChild);
    } else if(right){
      right.insertBefore(link, right.firstChild);
    } else if(bar){
      bar.appendChild(link);
    }
  }
  if(document.readyState!=='loading') addSupport(); else document.addEventListener('DOMContentLoaded',addSupport);
})();
</script>
<nav class="bnav" aria-label="Quick navigation">
  <a href="dashboard.php"><i class="fa-solid fa-house"></i>Home</a>
  <a href="sales_invoice.php"><i class="fa-solid fa-receipt"></i>Sales</a>
  <button type="button" class="fab" id="bnFab" aria-label="Quick add"><span class="circle"><i class="fa-solid fa-plus"></i></span></button>
  <a href="reports.php"><i class="fa-solid fa-chart-column"></i>Reports</a>
  <button type="button" id="bnMenu"><i class="fa-solid fa-bars"></i>Menu</button>
</nav>

<script>
(function(){
  function init(){
    var fab=document.getElementById('bnFab');
    if(!fab||document.getElementById('qaSheet')) return;
    var src=document.querySelectorAll('.qbtn-group .qbtn');
    var iconMap=[['purchase return','fa-cart-arrow-down'],['sales return','fa-rotate-left'],['sale','fa-file-invoice-dollar'],['purchase','fa-cart-shopping'],['payment in','fa-hand-holding-dollar'],['receipt','fa-hand-holding-dollar'],['payment out','fa-money-bill-transfer'],['payment','fa-money-bill-transfer'],['expense','fa-wallet'],['estimate','fa-file-lines'],['quotation','fa-file-signature'],['credit','fa-rotate-left'],['debit','fa-rotate-right'],['journal','fa-book'],['contra','fa-right-left'],['order','fa-clipboard-list'],['challan','fa-truck-ramp-box'],['delivery','fa-truck'],['party','fa-user-plus'],['customer','fa-user-plus'],['supplier','fa-user-tie'],['item','fa-box'],['product','fa-box'],['bank','fa-building-columns'],['voucher','fa-ticket'],['invoice','fa-file-invoice']];
    var fallbackIcons=['fa-file-invoice-dollar','fa-cart-shopping','fa-hand-holding-dollar','fa-money-bill-transfer','fa-wallet','fa-file-lines','fa-rotate-left'];
    var palette=[['#6a5bd8','#4a3cb8'],['#f58a3c','#e06a14'],['#12945a','#0b7a48'],['#3b78e7','#2858c2'],['#e0457b','#c02760'],['#0e9aa7','#087884'],['#8e5bd0','#6f3cb4']];
    function iconFor(text,i){
      var t=text.toLowerCase();
      for(var k=0;k<iconMap.length;k++){ if(t.indexOf(iconMap[k][0])>-1) return iconMap[k][1]; }
      return fallbackIcons[i%fallbackIcons.length];
    }

    var ov=document.createElement('div'); ov.className='qa-overlay'; ov.id='qaOverlay';
    var sh=document.createElement('section'); sh.className='qa-sheet'; sh.id='qaSheet'; sh.setAttribute('aria-hidden','true');
    sh.innerHTML='<div class="qa-grab"></div><div class="qa-head"><div class="qa-ht"><b>Quick Add</b><span>Create something new in one tap</span></div><button type="button" class="qa-close" id="qaClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div><div class="qa-grid" id="qaGrid"></div>';
    document.body.appendChild(ov); document.body.appendChild(sh);

    var grid=document.getElementById('qaGrid'), count=0;
    Array.prototype.forEach.call(src,function(s,i){
      var text=s.textContent.replace(/\s+/g,' ').replace(/^\+\s*/,'').trim();
      if(!text) return;
      var a=document.createElement('a');
      a.className='qa-item';
      a.href=s.getAttribute('href')||'#';
      var p=palette[i%palette.length];
      a.style.setProperty('--c1',p[0]); a.style.setProperty('--c2',p[1]); a.style.setProperty('--i',i);
      var ic=document.createElement('span'); ic.className='qa-ic';
      var ii=document.createElement('i'); ii.className='fa-solid '+iconFor(text,i); ic.appendChild(ii);
      var lb=document.createElement('span'); lb.textContent=text;
      a.appendChild(ic); a.appendChild(lb);
      if(!s.getAttribute('href')){ a.addEventListener('click',function(e){ e.preventDefault(); closeS(); s.click(); }); }
      grid.appendChild(a); count++;
    });

    function openS(){ sh.classList.add('show'); ov.classList.add('show'); sh.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; }
    function closeS(){ sh.classList.remove('show'); ov.classList.remove('show'); sh.setAttribute('aria-hidden','true'); document.body.style.overflow=''; }
    fab.addEventListener('click',function(e){
      e.stopPropagation();
      if(!count){ location.href='add-sale.php'; return; }
      openS();
    });
    document.getElementById('qaClose').addEventListener('click',closeS);
    ov.addEventListener('click',closeS);
    document.addEventListener('keydown',function(e){ if(e.key==='Escape') closeS(); });
    window.addEventListener('resize',function(){ if(window.innerWidth>768) closeS(); });
  }
  if(document.readyState!=='loading') init(); else document.addEventListener('DOMContentLoaded',init);
})();
(function(){
  var b=document.getElementById('bnMenu');
  if(!b) return;
  b.addEventListener('click',function(){
    var sb=document.getElementById('sidebar'), ov=document.getElementById('overlayBg');
    if(sb) sb.classList.add('mobile-open');
    if(ov) ov.classList.add('show');
  });
})();
</script>
<script>
(function(){
  function build(){
    var body = document.querySelector('#ctrlDrawer .ctrl-body');
    if(!body) return false;
    if(document.getElementById('ctrlHelp')) return true;
    var wrap = document.createElement('div'); wrap.className = 'ctrl-help'; wrap.id = 'ctrlHelp';
    var label = document.createElement('div'); label.className = 'ctrl-label'; label.textContent = 'Help & contact';
    var grid = document.createElement('div'); grid.className = 'ctrl-quick';
    function tile(href, iconHtml, text, ext){
      var a = document.createElement('a'); a.href = href;
      if(ext){ a.target = '_blank'; a.rel = 'noopener'; }
      a.innerHTML = iconHtml + ' ';
      a.appendChild(document.createTextNode(text));
      var on = function(){ a.classList.add('is-hover'); }, off = function(){ a.classList.remove('is-hover'); };
      a.addEventListener('mouseenter', on); a.addEventListener('mouseleave', off);
      a.addEventListener('pointerenter', on); a.addEventListener('pointerleave', off);
      a.addEventListener('touchstart', on, {passive:true}); a.addEventListener('touchend', function(){ setTimeout(off, 250); }); a.addEventListener('touchcancel', off);
      grid.appendChild(a);
    }
    tile('support_ticket.php', '<i class="fa-solid fa-headset"></i>', 'Support', false);
    var ph = document.querySelector('.topbar .phone-text');
    var digits = ph ? ph.textContent.replace(/[^+\d]/g, '') : '';
    if(digits){ tile('tel:' + digits, '<i class="fa-solid fa-phone"></i>', 'Call', false); }
    Array.prototype.forEach.call(document.querySelectorAll('#phonePanel a.dd-item'), function(a){
      var ic = a.querySelector('i');
      tile(a.getAttribute('href'), ic ? ic.outerHTML : '', a.textContent.replace(/\s+/g, ' ').trim(), a.getAttribute('target') === '_blank');
    });
    wrap.appendChild(label); wrap.appendChild(grid); body.appendChild(wrap);
    return true;
  }
  if(!build()){
    if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', build); }
    else { window.addEventListener('load', build); }
  }
})();
</script>
</body>
</html>