<?php
$company_name = "OM RUBBER AGENCY";
$fy = "2026 - 27";
$phone = "+91 9978478401";
$active_page = "balance-sheet";
$page_title = "Balance Sheet";
$report_company = "M/S JOY GURU RUBBER";
$report_as_at = "31-Mar-2027";

$liabilities = [
    ['label' => 'Capital',                            'level' => 0, 'amt1' => null,       'amt2' => null],
    ['label' => 'Drawings',                           'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Reserve And Surplus',                'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Loan',                               'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Secured Loan',                       'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Unsecured Loan',                     'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Other Long term Liabilities',        'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Long term provision',                'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Current Liabilities',                'level' => 0, 'amt1' => null,       'amt2' => 1346089.00],
    ['label' => 'Supplier',                           'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Taxes',                              'level' => 1, 'amt1' => 1346089.00, 'amt2' => null],
    ['label' => 'Taxes - GST',                        'level' => 2, 'amt1' => 1346089.00, 'amt2' => null],
    ['label' => 'Taxes - TDS',                        'level' => 2, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Taxes - TCS',                        'level' => 2, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Short term provisions',              'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Short term borrowings',              'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Other Current Liabilities',          'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Net Profit',                         'level' => 0, 'amt1' => null,       'amt2' => 26921780.00],
    ['label' => 'Current Profit',                     'level' => 1, 'amt1' => 26921780.00, 'amt2' => null],
    ['label' => 'Previous Profit',                    'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Transfer Balance',                   'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Difference in opening balance',      'level' => 0, 'amt1' => null,       'amt2' => 0.00, 'italic' => true],
];

$assets = [
    ['label' => 'Fixed Asset',                            'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Intangible Asset',                        'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Non-current Investment',                  'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Long term Loan and Advances (Asset)',     'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Other non-current assets',                'level' => 0, 'amt1' => null,       'amt2' => 0.00],
    ['label' => 'Current Assets',                          'level' => 0, 'amt1' => null,       'amt2' => 28267869.00],
    ['label' => 'Customers',                               'level' => 1, 'amt1' => 28267869.00, 'amt2' => null],
    ['label' => 'Stock in hand',                           'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Cash',                                    'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Bank',                                    'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Current Investment',                      'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Short term Loan and Advances (Asset)',    'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Misc Assets',                             'level' => 1, 'amt1' => 0.00,       'amt2' => null],
    ['label' => 'Other Current Assets',                    'level' => 1, 'amt1' => 0.00,       'amt2' => null],
];

$total_liabilities = 28267869.00;
$total_assets = 28267869.00;

function bs_amount($value) {
    if ($value === null) return '';
    return '&#8377;' . number_format($value, 2);
}

function bs_row_classes($row) {
    $classes = 'row-level-' . $row['level'];
    if (!empty($row['italic'])) $classes .= ' row-italic';
    if (($row['amt1'] === null || $row['amt1'] == 0) && ($row['amt2'] === null || $row['amt2'] == 0)) $classes .= ' zero-row';
    return $classes;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Balance Sheet | HisabKitab</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root{--primary:#4f158c;--primary-dark:#3d1070;--primary-light:#f4f0fa;--orange:#d65907;--orange2:#f76600;--bg:#f5f8fa;--text:#181c32;--muted:#73757d;--border:#e4e6ef;--green:#018a17;--red:#cc0000;--white:#fff;--radius:8px;--fs:11px;}
*{box-sizing:border-box;margin:0;padding:0;}
html,body{height:100%;overflow-x:hidden;}
body{font-family:'Segoe UI',Roboto,Arial,sans-serif;font-size:var(--fs);background:var(--bg);color:var(--text);line-height:1.3;-webkit-font-smoothing:antialiased;}
a{text-decoration:none;color:inherit;}
button{font-family:inherit;cursor:pointer;}
ul{list-style:none;}

.app{display:flex;min-height:100vh;max-width:100vw;}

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
.icon-btn{width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:13px;flex-shrink:0;}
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

.content{padding:8px;max-width:100%;}

.report-toolbar{display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;gap:14px;margin-bottom:8px;}
.narration-item{display:flex;align-items:center;gap:6px;font-size:11px;font-weight:700;color:var(--text);white-space:nowrap;}
.switch{position:relative;display:inline-block;width:30px;height:16px;flex-shrink:0;}
.switch input{opacity:0;width:0;height:0;}
.switch .slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background-color:#d5d7e0;transition:.25s;border-radius:16px;}
.switch .slider:before{position:absolute;content:"";height:12px;width:12px;left:2px;bottom:2px;background-color:#fff;transition:.25s;border-radius:50%;box-shadow:0 1px 2px rgba(0,0,0,.25);}
.switch input:checked + .slider{background-color:var(--primary);}
.switch input:checked + .slider:before{transform:translateX(14px);}

.asof-box{height:29px;border:1px solid var(--border);border-radius:6px;padding:0 10px;background:#fff;font-size:11.5px;color:var(--text);display:flex;align-items:center;gap:6px;white-space:nowrap;position:relative;}
.asof-box input{border:none;outline:none;background:transparent;font-size:11.5px;color:var(--text);font-family:inherit;cursor:pointer;width:90px;}

.icon-row{display:flex;align-items:center;gap:6px;flex-shrink:0;}

.card{background:#fff;border-radius:var(--radius);box-shadow:0 0 12px rgba(0,0,0,.04);overflow:hidden;min-width:0;}
.bs-letterhead{text-align:center;padding:14px 12px 10px;border-bottom:1px solid var(--border);}
.bs-letterhead .bs-company{font-weight:700;font-size:14px;color:var(--text);}
.bs-letterhead .bs-asat{font-size:11.5px;color:var(--text);margin-top:2px;}

.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;}
.bs-table{width:100%;min-width:900px;border-collapse:collapse;table-layout:fixed;font-size:11px;line-height:1.3;}
.bs-table col.col-label{width:24%;}
.bs-table col.col-amt1{width:9%;}
.bs-table col.col-amt2{width:17%;}
.bs-table thead th{background:var(--primary);color:#fff;padding:6px 12px;font-weight:700;font-size:11.5px;letter-spacing:.2px;text-align:left;}
.bs-table thead .bs-head-2 th{background:var(--primary-dark);padding:5px 12px;font-size:10px;}
.bs-table thead .bs-head-2 th.amt-head{text-align:right;}
.bs-table thead th.assets-head{border-left:1px solid rgba(255,255,255,.25);}
.bs-table tbody td{padding:4px 12px;border-bottom:1px solid var(--border);vertical-align:middle;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.bs-table tbody td.amt-col{text-align:right;font-variant-numeric:tabular-nums;}
.bs-table tbody td.assets-label{border-left:1px solid var(--border);}
.bs-table tbody tr.row-level-0 td.label-col{color:var(--primary);font-weight:600;}
.bs-table tbody tr.row-level-1 td.label-col{color:var(--primary);font-weight:500;padding-left:24px;}
.bs-table tbody tr.row-level-2 td.label-col{color:var(--primary);font-style:italic;font-weight:500;padding-left:36px;}
.bs-table tbody tr.row-italic td{font-style:italic;}
.bs-table tbody tr:hover{background:var(--primary-light);}
.bs-table tbody tr.row-total td{font-weight:700;color:var(--primary);border-top:2px solid var(--border);border-bottom:none;}
.bs-table tbody tr.row-hidden{display:none;}

.bs-mobile{display:none;}
.bs-mobile-table{width:100%;border-collapse:collapse;font-size:11px;}
.bs-mobile-table thead th{background:var(--primary);color:#fff;padding:7px 10px;font-weight:700;font-size:11.5px;text-align:left;}
.bs-mobile-table thead th.amt-head{text-align:right;}
.bs-mobile-table tbody td{padding:5px 10px;border-bottom:1px solid var(--border);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.bs-mobile-table tbody td.amt-col{text-align:right;font-variant-numeric:tabular-nums;}
.bs-mobile-table tbody tr.row-level-0 td.label-col{color:var(--primary);font-weight:600;}
.bs-mobile-table tbody tr.row-level-1 td.label-col{color:var(--primary);font-weight:500;padding-left:20px;}
.bs-mobile-table tbody tr.row-level-2 td.label-col{color:var(--primary);font-style:italic;font-weight:500;padding-left:32px;}
.bs-mobile-table tbody tr.row-italic td{font-style:italic;}
.bs-mobile-table tbody tr.row-total td{font-weight:700;color:var(--primary);border-top:2px solid var(--border);border-bottom:none;}
.bs-mobile-table tbody tr.row-hidden{display:none;}
.bs-mobile-section{margin-top:10px;}
.bs-mobile-section:first-child{margin-top:0;}
@media(max-width:900px){.qbtn-group{width:100%;order:5;overflow-x:auto;flex-wrap:nowrap;padding-bottom:2px;}.qbtn{flex-shrink:0;}}
@media(max-width:900px){
  .report-toolbar{justify-content:flex-start;}
}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);width:230px;}
  .sidebar.mobile-open{transform:translateX(0);}
  .main{margin-left:0 !important;max-width:100vw;}
  .mobile-toggle{display:flex;}
  .topbar{padding:8px 10px;}
  .page-title{font-size:14px;}
  .content{padding:10px;}
  .select-box select{min-width:60px;}
  .topbar-left{gap:8px;}
  .topbar-right{width:100%;justify-content:space-between;}
  .topbar-right-secondary{margin-left:auto;}

  .report-toolbar{flex-direction:column;align-items:stretch;gap:10px;}
  .narration-item{justify-content:space-between;width:100%;}
  .asof-box{width:100%;justify-content:center;}
  .icon-row{width:100%;justify-content:flex-end;}

  .bs-letterhead .bs-company{font-size:13px;}
  .bs-letterhead .bs-asat{font-size:11px;}

  .table-wrap.desktop-only{display:none;}
  .bs-mobile{display:block;}
}
@media(max-width:480px){
  .company-select select{max-width:130px;font-size:11px;}
  .fy-select select{min-width:60px;font-size:11px;}
  .phone-text{display:none;}
  .phone-btn{padding:0 8px;}
  .dropdown-panel{right:-10px;min-width:200px;}
  .bs-mobile-table{font-size:10px;}
  .bs-mobile-table thead th, .bs-mobile-table tbody td{padding:4px 8px;}
}
</style>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
:root{--primary:#473c97;--primary-dark:#3a3080;--primary-light:#f1effb;--bg:#f7f7fc;--text:#1f1d3d;--muted:#6c6f8a;--border:#e9e8f4;--green:#0f9d58;--red:#d93025;--radius:16px;--fs:14px;--soft-shadow:0 2px 14px rgba(71,60,151,.06);}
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
[class$="-search-wrap"]{max-width:380px;min-width:220px;flex:1 1 280px;}
[class$="-search-wrap"] i{left:16px;font-size:14px;color:var(--primary);}
[class$="-search-wrap"] input{height:46px;border-radius:12px;padding:0 14px 0 42px;font-size:14px;font-family:inherit;border:1px solid var(--border);}
[class$="-search-wrap"] input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(71,60,151,.1);}
[class^="btn-"][class$="-add"],.btn-excel-import,.btn-col-visibility{height:46px;border-radius:12px;padding:0 20px;font-size:14px;font-weight:600;font-family:inherit;gap:8px;}
[class^="btn-"][class$="-add"]{margin-left:auto;}
[class^="btn-"][class$="-add"] ~ [class^="btn-"][class$="-add"]{margin-left:0;}
.btn-col-visibility{background:var(--primary);color:#fff;border:none;display:inline-flex;align-items:center;}
.btn-col-visibility:hover{background:var(--primary-dark);}
.btn-excel-import{background:#fff;color:var(--text);border:1px solid var(--border);}
.btn-excel-import:hover{background:var(--primary-light);color:var(--primary);}
.col-vis-panel{border-radius:14px;border:1px solid var(--border);box-shadow:0 12px 32px rgba(71,60,151,.15);font-size:13.5px;}
.card{border-radius:16px;border:1px solid var(--border);box-shadow:var(--soft-shadow);background:#fff;}
table[class$="-table"]{font-size:14px;line-height:1.4;}
table[class$="-table"] thead th{background:var(--primary);color:#fff;padding:16px 18px;font-size:14px;font-weight:600;letter-spacing:0;white-space:nowrap;}
table[class$="-table"] thead .search-row th{background:#faf9fe;padding:8px 18px;border-bottom:1px solid var(--border);}
table[class$="-table"] thead .search-row input{height:30px;font-size:13px;font-family:inherit;color:var(--text);}
table[class$="-table"] tbody td{padding:14px 18px;font-size:14px;font-weight:500;border-bottom:1px solid var(--border);color:var(--text);}
table[class$="-table"] tbody tr:nth-child(even){background:#fff;}
table[class$="-table"] tbody tr:hover{background:#f8f7fe;}
table[class$="-table"] tbody td.entries-col,table[class$="-table"] tbody td.bank-col{color:var(--primary);font-weight:600;}
table[class$="-table"] tbody tr:last-child td{border-bottom:none;}
.row-action{width:32px;height:32px;border-radius:9px;font-size:12px;margin-right:4px;background:#fff;}
.row-action:hover{background:var(--primary-light);}
.row-action.del:hover{background:#fde7e5;}
.hk-ico{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:11px;background:var(--primary-light);color:var(--primary);font-size:15px;margin-right:12px;vertical-align:middle;flex-shrink:0;}
.table-footer{padding:14px 18px;border-top:1px solid var(--border);background:#fff;}
.table-footer-left{font-size:13.5px;gap:8px;}
.table-footer-left select{height:34px;border-radius:9px;font-size:13px;padding:0 8px;font-family:inherit;}
.pagination button{min-width:34px;height:34px;border-radius:9px;font-size:13px;font-family:inherit;}
.pagination button.active{background:var(--primary);border-color:var(--primary);}
.modal-backdrop-custom{background:rgba(31,29,61,.5);}
.modal-box{border-radius:18px;box-shadow:0 24px 60px rgba(31,29,61,.25);}
.modal-head{padding:18px 22px;}
.modal-head h5{font-size:17px;font-weight:700;color:var(--primary);}
.modal-close{width:32px;height:32px;border-radius:9px;font-size:16px;}
.modal-body{padding:20px 22px;}
.modal-field{margin-bottom:14px;}
.modal-field label{font-size:13px;font-weight:600;margin-bottom:6px;}
.modal-field input,.modal-field select,.modal-field textarea{height:42px;border-radius:10px;font-size:14px;font-family:inherit;padding:0 12px;border:1px solid var(--border);}
.modal-field textarea{height:auto;padding:10px 12px;}
.modal-field input:focus,.modal-field select:focus,.modal-field textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(71,60,151,.1);outline:none;}
.modal-field small.hint{font-size:12px;}
.modal-foot{padding:16px 22px;gap:10px;background:#faf9fe;}
.btn-modal-save,.btn-modal-cancel,.btn-modal-danger{height:42px;border-radius:10px;padding:0 22px;font-size:14px;font-family:inherit;}
.btn-modal-cancel{background:#ecebf6;}
.modal-del-msg{font-size:14px;}
@media(max-width:1100px){.hk-kpis{grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(max-width:768px){
.main{margin-left:0 !important;}
.sidebar{width:260px;}
.topbar{padding:12px 14px;}
.page-title{font-size:18px;}
.content{padding:16px 14px 30px;}
.hk-hero h1{font-size:20px;}
[class^="btn-"][class$="-add"]{margin-left:0;}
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
[class^="btn-"][class$="-add"],.btn-excel-import,.btn-col-visibility{height:36px;border-radius:10px;padding:0 14px;font-size:13px;gap:6px;}
.col-vis-panel{font-size:12.5px;}
table[class$="-table"]{font-size:12.5px;line-height:1.35;}
table[class$="-table"] thead th{padding:9px 12px;font-size:12.5px;}
table[class$="-table"] thead .search-row th{padding:6px 12px;}
table[class$="-table"] thead .search-row input{height:26px;font-size:12px;}
table[class$="-table"] tbody td{padding:8px 12px;font-size:12.5px;}
.hk-ico{width:30px;height:30px;border-radius:9px;font-size:13px;margin-right:9px;}
.row-action{width:28px;height:28px;border-radius:8px;font-size:11px;margin-right:3px;}
.table-footer{padding:10px 14px;}
.table-footer-left{font-size:12.5px;}
.table-footer-left select{height:30px;font-size:12px;}
.pagination button{min-width:30px;height:30px;font-size:12px;}
.modal-head{padding:14px 18px;}
.modal-head h5{font-size:15px;}
.modal-body{padding:16px 18px;}
.modal-field{margin-bottom:10px;}
.modal-field label{font-size:12px;margin-bottom:4px;}
.modal-field input,.modal-field select{height:36px;font-size:13px;}
.modal-field small.hint{font-size:11px;}
.modal-foot{padding:12px 18px;}
.btn-modal-save,.btn-modal-cancel,.btn-modal-danger{height:36px;padding:0 18px;font-size:13px;}
.modal-del-msg{font-size:13px;}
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
</style>

<style>
.btn-excel-import,.btn-export{display:inline-flex;align-items:center;justify-content:center;gap:6px;height:36px;padding:0 14px;border-radius:10px;border:none;font-size:13px;font-weight:600;font-family:inherit;color:#fff;white-space:nowrap;cursor:pointer;transition:background .18s;}
.btn-excel-import{background:#0f9d58;}
.btn-excel-import:hover{background:#0b7f46;color:#fff;}
.btn-export{background:#f76600;}
.btn-export:hover{background:#d65907;color:#fff;}
.btn-excel-import i,.btn-export i{font-size:12px;}
.export-cards{gap:18px;padding:6px 0 0;}
.export-card{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;border-radius:14px;padding:28px 10px 24px;}
.export-card i{font-size:42px;line-height:1;margin:0;}
.export-card span{font-size:15px;font-weight:600;}
.filter-select select{height:36px;border-radius:10px;padding:0 12px;font-size:13px;font-family:inherit;min-width:112px;max-width:150px;}
.filter-select select:focus{outline:none;border-color:var(--primary);}
.tp-btn{height:36px;border-radius:10px;padding:0 12px;font-size:13px;font-family:inherit;}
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
[class$="-header-row"] .btn-gst-add{background:#0f9d58;color:#fff;}
[class$="-header-row"] .btn-gst-add:hover{background:#0b7f46;color:#fff;}
.btn-excel-import{background:#3b6fe0;}
.btn-excel-import:hover{background:#2f59b8;color:#fff;}
.ctrl-help{display:none;margin-top:6px;}
@media(max-width:768px){
#supportBtn,.topbar .support-btn,.topbar .phone-wrap{display:none !important;}
.ctrl-help{display:block;}
}
</style>

<style>
.report-toolbar{background:#fff;border:1px solid var(--border);border-radius:14px;box-shadow:var(--soft-shadow);padding:10px 14px;margin-bottom:12px;}
.icon-row{gap:8px;}
.icon-row .icon-btn{width:36px;height:36px;border-radius:10px;font-size:14px;}
.narration-item{font-size:12.5px;gap:8px;}
.daterange-box{height:36px;border-radius:10px;padding:0 12px;font-size:13px;}
.daterange-box i{font-size:12px;}
.daterange-panel{border-radius:12px;border:1px solid var(--border);box-shadow:0 12px 32px rgba(71,60,151,.15);}
.drp-preset{font-size:12px;padding:6px 12px;border-radius:10px;}
.drp-actions button{height:32px;border-radius:9px;font-size:12.5px;}
</style>

<style>
.asof-box{height:36px;border-radius:10px;font-size:13px;}
.asof-box input{font-size:13px;}
.bs-letterhead{padding:16px 18px 12px;}
.bs-letterhead .bs-company{font-size:15px;}
.bs-letterhead .bs-asat{font-size:12.5px;color:var(--muted);}
.bs-mobile-table{font-size:12.5px;}
.bs-mobile-table thead th{padding:9px 12px;font-size:12.5px;}
.bs-mobile-table tbody td{padding:8px 12px;font-size:12.5px;}

/* Sales-Invoice look */
/* ================= Sales-Invoice look (reference: sales_invoice.php) ================= */
.si{font-family:'Plus Jakarta Sans','Poppins','Segoe UI',Roboto,Arial,sans-serif;font-size:12px;color:#1b1f4f;
  --si-navy:#1b1f4f;--si-muted:#6e7399;--si-purple:#6a35c4;--si-soft:#efe8fc;--si-green:#0ea66b;--si-blue:#2b6be0;--si-red:#e0242f;--si-border:#e8e4f5;--si-shadow:0 3px 12px rgba(86,60,160,.07);}
.main{background:radial-gradient(900px 300px at 38% -80px,rgba(110,224,194,.4),transparent 70%),radial-gradient(600px 220px at 82% -60px,rgba(170,150,245,.16),transparent 70%),linear-gradient(180deg,#f2eefb 0%,#f7f5fc 45%,#f6f4fc 100%);min-height:100vh;}
.content.si{padding:10px 14px 18px;max-width:none;margin:0;}
.si-head{display:flex;align-items:center;gap:10px;margin-bottom:8px;}
.si-head-ic{width:38px;height:38px;border-radius:50%;background:linear-gradient(145deg,#c4f2e3,#e9fbf4);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(14,166,107,.15);}
.si-head-ic i{font-size:16px;color:#13a870;}
.si-head h1{font-size:16px;font-weight:800;color:var(--si-navy);line-height:1.15;}
.si-head p{font-size:10px;font-weight:600;color:var(--si-muted);text-transform:uppercase;margin-top:2px;letter-spacing:.2px;}
.si-bar{display:flex;flex-wrap:wrap;align-items:center;gap:8px;background:rgba(255,255,255,.85);border:1px solid var(--si-border);border-radius:12px;padding:7px 8px;margin-bottom:8px;box-shadow:var(--si-shadow);}
.si-search{position:relative;flex:0 1 240px;min-width:150px;}
.si-search i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--si-navy);font-size:11px;}
.si-search input{width:100%;height:32px;border:1px solid var(--si-border);border-radius:9px;padding:0 10px 0 30px;font-size:12px;font-family:inherit;font-weight:500;background:#fff;color:var(--si-navy);}
.si-search input::placeholder{color:#8f93b3;}
.si-search input:focus{outline:none;border-color:var(--si-purple);box-shadow:0 0 0 3px rgba(106,53,196,.12);}
.si-sel{position:relative;display:block;}
.si-sel select{appearance:none;-webkit-appearance:none;height:32px;border:1px solid var(--si-border);border-radius:9px;padding:0 28px 0 11px;font-size:12px;font-weight:700;font-family:inherit;color:var(--si-navy);background:#fff;min-width:110px;max-width:160px;}
.si-sel select:focus{outline:none;border-color:var(--si-purple);}
.si-sel i{position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:9px;color:var(--si-navy);pointer-events:none;}
.si-cols-btn{height:32px;border:none;border-radius:9px;padding:0 12px;font-size:12px;font-weight:700;color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);display:flex;align-items:center;gap:7px;box-shadow:0 5px 12px rgba(91,47,179,.28);position:relative;}
.si-cols-btn:hover{filter:brightness(1.07);background:linear-gradient(135deg,#7a49d6,#5427a8);color:#fff;border:none;}
.si-cols-btn .cnt{background:#fff;color:var(--si-purple);font-size:10px;font-weight:800;min-width:18px;height:18px;border-radius:9px;display:none;align-items:center;justify-content:center;padding:0 5px;}
.si-cols-btn.has .cnt{display:flex;}
.si-spacer{flex:1;}
.si-btn{height:32px;border:none;border-radius:9px;padding:0 13px;font-size:12px;font-weight:700;font-family:inherit;display:flex;align-items:center;gap:7px;white-space:nowrap;transition:.18s;}
.si-btn i{font-size:12px;}
.si-btn.imp{background:linear-gradient(135deg,#7442cf,#4e2399);color:#fff;box-shadow:0 5px 12px rgba(91,47,179,.28);}
.si-btn.exp{background:#fff;color:var(--si-navy);border:1px solid var(--si-border);}
.si-btn.imp:hover{filter:brightness(1.07);}
.si-btn.exp:hover{border-color:var(--si-purple);color:var(--si-purple);}
.si-btn.si-ic{padding:0;width:32px;justify-content:center;}
.si-back{width:32px;height:32px;border-radius:9px;border:1px solid var(--si-border);background:#fff;color:#6b6890;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;text-decoration:none;transition:.15s;}
.si-back:hover{border-color:#6a35c4;color:#6a35c4;background:#f4effd;}
.si-head{padding-top:4px;margin-bottom:10px;}
.si-head p.si-sub{text-transform:none;font-size:11px;font-weight:500;letter-spacing:0;}

.si .report-toolbar{background:rgba(255,255,255,.85);border:1px solid var(--si-border);border-radius:12px;padding:7px 8px;margin-bottom:8px;box-shadow:var(--si-shadow);gap:10px;justify-content:flex-start;}
.si .narration-item{font-size:12px;font-weight:700;color:var(--si-navy);gap:7px;}
.si .switch .slider{background:#d9d4ec;}
.si .switch input:checked+.slider{background:var(--si-purple);}
.si .asof-box{height:32px;border-radius:9px;border:1px solid var(--si-border);font-size:12px;font-weight:600;color:var(--si-navy);margin-left:auto;}
.si .asof-box input{font-size:12px;font-weight:600;color:var(--si-navy);}
.si .icon-row{gap:8px;}
.si .icon-row .icon-btn{width:32px;height:32px;border-radius:9px;font-size:13px;background:#fff;border:1px solid var(--si-border);}
.si .icon-row .icon-btn:hover{border-color:var(--si-purple);background:#fff;}
.si .card{background:rgba(255,255,255,.92);border:1px solid var(--si-border);border-radius:12px;box-shadow:var(--si-shadow);overflow:hidden;}
.si .bs-letterhead{padding:12px 14px 10px;border-bottom:1px solid #eeebf8;background:#fff;}
.si .bs-letterhead .bs-company{font-size:14px;font-weight:800;color:var(--si-navy);}
.si .bs-letterhead .bs-asat{font-size:11px;font-weight:600;color:var(--si-muted);text-transform:uppercase;letter-spacing:.2px;}
.si .bs-table{font-size:11px;}
.si .bs-table thead th{background:linear-gradient(180deg,#0d817c,#0a706c);color:#fff;font-size:11px;font-weight:700;padding:7px 10px;letter-spacing:.2px;}
.si .bs-table thead .bs-head-2 th{background:#0a706c;font-size:10px;font-weight:600;padding:5px 10px;}
.si .bs-table thead th.assets-head{border-left:1px solid rgba(255,255,255,.28);}
.si .bs-table tbody td{padding:6px 10px;border-bottom:1px solid #eeebf8;color:var(--si-navy);font-weight:500;}
.si .bs-table tbody td.assets-label{border-left:1px solid #eeebf8;}
.si .bs-table tbody tr.row-level-0 td.label-col,.si .bs-table tbody tr.row-level-1 td.label-col,.si .bs-table tbody tr.row-level-2 td.label-col{color:var(--si-navy);}
.si .bs-table tbody tr.row-level-0 td.label-col{font-weight:800;}
.si .bs-table tbody tr.row-level-1 td.label-col{font-weight:600;}
.si .bs-table tbody tr:hover{background:#f8f6fe;}
.si .bs-table tbody tr.row-total td{background:#f1fbf8;color:#0a706c;font-weight:800;border-top:2px solid #bfe7de;}
.si .bs-mobile-table thead th{background:linear-gradient(180deg,#0d817c,#0a706c);font-size:11px;padding:8px 10px;}
.si .bs-mobile-table tbody td{font-size:11px;padding:6px 10px;border-bottom:1px solid #eeebf8;color:var(--si-navy);font-weight:500;}
.si .bs-mobile-table tbody tr.row-level-0 td.label-col{color:var(--si-navy);font-weight:800;}
.si .bs-mobile-table tbody tr.row-level-1 td.label-col{color:var(--si-navy);font-weight:600;}
.si .bs-mobile-table tbody tr.row-level-2 td.label-col{color:var(--si-navy);}
.si .bs-mobile-table tbody tr.row-total td{background:#f1fbf8;color:#0a706c;font-weight:800;border-top:2px solid #bfe7de;}
@media(max-width:768px){.content.si{padding:8px 10px 90px;}.si .asof-box{margin-left:0;width:100%}.si .icon-row{width:100%;justify-content:flex-end}.si .report-toolbar{align-items:stretch}.si-head p.si-sub{font-size:10.5px;line-height:1.3}.si-head>div:last-child{min-width:0}.si-head-ic{width:34px;height:34px}}
.si-totals-wrap{margin-bottom:8px;}
.si-totals{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));align-items:stretch;}
.si-tot{display:flex;align-items:center;gap:9px;padding:8px 12px;position:relative;min-width:0;}
.si-tot::after{content:"";position:absolute;right:0;top:15%;bottom:15%;width:1px;background:#cfc9e6;}
.si-tot.last::after{display:none;}
.si-tot .ic{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;}
.si-tot small{display:block;font-size:11px;font-weight:700;white-space:nowrap;}
.si-tot b{display:block;font-size:13.5px;font-weight:800;color:var(--si-navy);margin-top:1px;white-space:nowrap;}
.si-tot.t1,.si-tot.t2{background:linear-gradient(120deg,#e7faf2,#dff5ec);}
.si-tot.t3{background:linear-gradient(120deg,#eaf2ff,#e2edff);}
.si-tot.t6{background:linear-gradient(120deg,#fdeeee,#fbe4e4);}
.si-tot.t1{border-radius:12px 0 0 12px;} .si-tot.t6{border-radius:0 12px 12px 0;}
.si-tot.t1 .ic{background:#ddd0f7;color:var(--si-purple);} .si-tot.t1 small{color:var(--si-navy);}
.si-tot.t2 .ic{background:#bdeedb;color:#0b8f64;} .si-tot.t2 small{color:#0b8f64;}
.si-tot.t3 .ic{background:#cfe0fd;color:var(--si-blue);} .si-tot.t3 small{color:var(--si-blue);}
.si-tot.t6 .ic{background:#f8c9c9;color:var(--si-red);} .si-tot.t6 small{color:var(--si-red);}
.si-card{background:#fff;border-radius:12px;border:1px solid var(--si-border);box-shadow:var(--si-shadow);overflow:hidden;padding:0;}
.si-card.fs{position:fixed;inset:0;z-index:1250;border-radius:0;display:flex;flex-direction:column;}
.si-totals3{grid-template-columns:repeat(3,minmax(0,1fr));}
.si-tot.t2{border-radius:0;}
.si .bs-table col.col-label{width:22%;}.si .bs-table col.col-amt1{width:12%;}.si .bs-table col.col-amt2{width:16%;}
@media(max-width:768px){.si-totals3{grid-template-columns:1fr}.si-tot{border-radius:12px!important;margin-bottom:6px}.si-tot::after{display:none}}

.si .hk-hero{gap:10px;margin:0 0 10px;padding-top:4px;}
.si .hk-back{width:32px;height:32px;border-radius:9px;border:1px solid var(--si-border);color:#6b6890;font-size:12px;}
.si .hk-back:hover{border-color:#6a35c4;color:#6a35c4;background:#f4effd;}
.si .hk-hero h1{font-size:16px;font-weight:800;color:var(--si-navy);}
.si .hk-hero p{font-size:10px;font-weight:600;color:var(--si-muted);margin-top:2px;}
.si .hk-hero>div{min-width:0;}
.si .hk-star{margin-left:2px;font-size:15px;color:#b9b6d6;}
.si .hk-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0;margin-bottom:8px;}
.si .hk-kpi{border:none;border-radius:0;padding:8px 12px;gap:9px;position:relative;box-shadow:none;min-width:0;}
.si .hk-kpi::after{content:"";position:absolute;right:0;top:15%;bottom:15%;width:1px;background:#cfc9e6;}
.si .hk-kpi.k4::after{display:none;}
.si .hk-kpi .ic{width:32px;height:32px;border-radius:50%;font-size:13px;}
.si .hk-kpi small{font-size:11px;font-weight:700;white-space:nowrap;}
.si .hk-kpi b{font-size:13.5px;font-weight:800;color:var(--si-navy);margin-top:1px;}
.si .hk-kpi.k1,.si .hk-kpi.k2{background:linear-gradient(120deg,#e7faf2,#dff5ec);}
.si .hk-kpi.k3{background:linear-gradient(120deg,#eaf2ff,#e2edff);}
.si .hk-kpi.k4{background:linear-gradient(120deg,#fdeeee,#fbe4e4);}
.si .hk-kpi.k1{border-radius:12px 0 0 12px}.si .hk-kpi.k4{border-radius:0 12px 12px 0}
.si .hk-kpi.k1 .ic{background:#ddd0f7;color:var(--si-purple)}.si .hk-kpi.k1 small{color:var(--si-navy)}
.si .hk-kpi.k2 .ic{background:#bdeedb;color:#0b8f64}.si .hk-kpi.k2 small{color:#0b8f64}
.si .hk-kpi.k3 .ic{background:#cfe0fd;color:var(--si-blue)}.si .hk-kpi.k3 small{color:var(--si-blue)}
.si .hk-kpi.k4 .ic{background:#f8c9c9;color:var(--si-red)}.si .hk-kpi.k4 small{color:var(--si-red)}
.si .hk-ico{width:22px;height:22px;border-radius:7px;font-size:10px;margin-right:8px;background:#efe8fc;color:var(--si-purple);}
@media(max-width:1100px){.si .hk-kpis{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.si .hk-kpi{border-radius:12px!important}.si .hk-kpi::after{display:none}}
@media(max-width:768px){.si .hk-hero p{font-size:10px;line-height:1.3}.si .hk-hero h1{font-size:15px}.si .hk-kpi{padding:7px 10px}}
.si .hk-star{width:26px;height:26px;display:flex;align-items:center;justify-content:center;flex-shrink:0;cursor:pointer;}

.si .bs-table td.label-col .hk-ico,.si .bs-mobile-table td.label-col .hk-ico{width:18px;height:18px;min-width:18px;border-radius:6px;font-size:9px;margin:0 6px 0 0;vertical-align:middle;position:relative;top:-1px;}
.si .bs-table tbody tr.row-level-0 td.label-col,.si .bs-table tbody tr.row-level-0 td.assets-label{padding-left:10px;}
.si .bs-table tbody tr.row-level-1 td.label-col{padding-left:34px;}
.si .bs-table tbody tr.row-level-2 td.label-col{padding-left:58px;}
.si .bs-mobile-table tbody tr.row-level-0 td.label-col{padding-left:10px;}
.si .bs-mobile-table tbody tr.row-level-1 td.label-col{padding-left:34px;}
.si .bs-mobile-table tbody tr.row-level-2 td.label-col{padding-left:58px;}
.si .bs-table tbody td.label-col{line-height:18px;}
.si .bs-table tbody td.assets-label.row-level-0{padding-left:14px}.si .bs-table tbody td.assets-label.row-level-1{padding-left:34px}.si .bs-table tbody td.assets-label.row-level-2{padding-left:54px}
</style>

<style>
/* Sales-Invoice style data filter bar for Balance Sheet */
.bs-filter-hidden{display:none !important;}
.side-hidden{display:none !important;}
.col-hidden{display:none !important;}

.si-rel{position:relative;}
.si-tp-btn{height:32px;border:1px solid var(--si-border);border-radius:9px;background:#fff;padding:0 10px;font-size:12px;font-weight:700;font-family:inherit;color:var(--si-navy);display:flex;align-items:center;gap:7px;white-space:nowrap;cursor:pointer;}
.si-tp-btn .fa-calendar{color:var(--si-purple);}
.si-tp-btn .fa-chevron-down{font-size:9px;}
.si-tp-btn:hover{border-color:var(--si-purple);color:var(--si-purple);}
.si-pop{position:absolute;top:38px;left:0;background:#fff;border:1px solid var(--si-border);border-radius:11px;box-shadow:0 12px 28px rgba(60,40,130,.18);min-width:190px;z-index:1300;display:none;padding:4px 0;}
.si-pop.show{display:block;}
.si-pop > a{display:block;padding:6px 14px;font-size:12px;font-weight:600;color:var(--si-navy);cursor:pointer;}
.si-pop > a:hover{background:var(--si-soft);color:var(--si-purple);}
.si-custom{padding:8px 12px;border-top:1px solid var(--si-border);display:none;}
.si-custom.show{display:block;}
.si-fg{position:relative;border:1px solid var(--si-border);border-radius:8px;padding:7px 9px 4px;background:#fff;margin-bottom:8px;}
.si-fg label{position:absolute;top:-7px;left:9px;background:#fff;padding:0 4px;font-size:10px;font-weight:700;color:var(--si-purple);}
.si-fg input{width:100%;height:18px;border:none;outline:none;font-size:12px;font-family:inherit;color:var(--si-navy);background:transparent;}
.si-apply{background:var(--si-purple);color:#fff;border:none;border-radius:8px;height:30px;font-size:12px;font-weight:700;width:100%;cursor:pointer;}
.si-apply:hover{filter:brightness(1.07);}
.si-colpanel{min-width:220px;max-height:300px;overflow-y:auto;}
.si-cv-title{font-size:10.5px;font-weight:800;color:var(--si-purple);padding:6px 12px;border-bottom:1px solid var(--si-border);text-transform:uppercase;letter-spacing:.3px;}
.si-cv-item{display:flex;align-items:center;gap:8px;padding:5px 12px;font-size:12px;font-weight:600;color:var(--si-navy);}
.si-cv-item:hover{background:var(--si-soft);}
.si-cv-item input{width:14px;height:14px;accent-color:var(--si-purple);cursor:pointer;}
.si-cv-item label{cursor:pointer;flex:1;}

.si-btn.add{background:linear-gradient(135deg,#12c68c,#0a9f68);color:#fff;box-shadow:0 5px 12px rgba(14,166,107,.28);}
.si-btn.add:hover{filter:brightness(1.07);}
.si-btn.imp{background:linear-gradient(135deg,#7442cf,#4e2399);color:#fff;box-shadow:0 5px 12px rgba(91,47,179,.28);}
.si-btn.imp:hover{filter:brightness(1.07);}
.si-btn.exp{background:#fff;color:var(--si-navy);border:1px solid var(--si-border);}
.si-btn.exp:hover{border-color:var(--si-purple);color:var(--si-purple);}

.modal-backdrop-custom{position:fixed;inset:0;background:rgba(31,29,61,.5);z-index:1500;display:none;align-items:center;justify-content:center;padding:20px;}
.modal-backdrop-custom.show{display:flex;}
.modal-box{background:#fff;border-radius:18px;box-shadow:0 24px 60px rgba(31,29,61,.25);width:100%;max-width:400px;overflow:hidden;}
.modal-box.modal-md{max-width:480px;}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--si-border);flex-shrink:0;}
.modal-head h5{font-size:15px;font-weight:700;color:var(--si-purple);margin:0;}
.modal-head h5.danger{color:var(--si-red);}
.modal-close{background:transparent;border:none;color:var(--si-muted);font-size:15px;cursor:pointer;width:32px;height:32px;border-radius:9px;display:inline-flex;align-items:center;justify-content:center;}
.modal-close:hover{background:var(--si-soft);color:var(--si-navy);}
.modal-body{padding:16px 18px;}
.modal-foot{display:flex;align-items:center;justify-content:flex-end;gap:10px;padding:12px 18px;border-top:1px solid var(--si-border);background:#faf9fe;flex-shrink:0;}
.btn-modal-save,.btn-modal-cancel,.btn-modal-danger{height:36px;border-radius:10px;padding:0 18px;font-size:13px;font-family:inherit;font-weight:700;cursor:pointer;border:none;}
.btn-modal-save{background:var(--si-purple);color:#fff;}
.btn-modal-save:hover{filter:brightness(1.07);}
.btn-modal-cancel{background:#ecebf6;color:var(--si-navy);}
.btn-modal-cancel:hover{background:#dedbec;}
.btn-modal-danger{background:var(--si-red);color:#fff;}
.btn-modal-danger:hover{filter:brightness(1.07);}

.export-cards{display:flex;gap:14px;justify-content:center;padding:4px 0 0;}
.export-card{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;border:1.5px solid var(--si-border);border-radius:12px;padding:20px 10px 18px;text-align:center;cursor:pointer;transition:.15s;background:#fff;}
.export-card:hover{border-color:var(--si-purple);background:var(--si-soft);}
.export-card i{font-size:34px;line-height:1;margin:0;}
.export-card.pdf i{color:#c8102e;}
.export-card.excel i{color:#1c8a4a;}
.export-card span{font-size:13px;font-weight:700;color:var(--si-navy);}
.filepond-wrap{padding:2px 0;}
.si-file-input{width:100%;height:42px;border:1px dashed var(--si-border);border-radius:10px;padding:10px 12px;font-size:13px;font-family:inherit;color:var(--si-navy);background:#fff;}
.si-file-input:focus{outline:none;border-color:var(--si-purple);box-shadow:0 0 0 3px rgba(106,53,196,.12);}

@media(max-width:768px){
  .si-bar{padding:7px;}
  .si-search{flex:1 1 100%;}
  .si-spacer{display:none;}
  .si-pop{left:auto;right:0;}
}
@media(max-width:560px){
  .si-btn{flex:1;justify-content:center;padding:0 10px;}
}
@media print{
  .modal-backdrop-custom,.si-pop{display:none !important;}
}
</style>
<style>
/* sales-invoice header look */
.topbar,.ctrl-drawer,.ctrl-overlay,.bnav,.qa-sheet{--primary:#473c97;--primary-dark:#3a3080;--primary-light:#f1effb;--bg:#f7f7fc;--text:#1f1d3d;--muted:#6c6f8a;--border:#e9e8f4;}
.topbar{padding:8px 18px;}
.topbar .icon-btn{width:36px;height:36px;border-radius:10px;border:1px solid #e9e8f4;font-size:14px;color:#473c97;background:#fff;}
.topbar .icon-btn:hover{background:#f1effb;border-color:#e9e8f4;color:#473c97;}
.topbar .ctrl-btn{background:#f1effb;border-color:transparent;}
.notif-dot{background:#f76600;top:8px;right:9px;width:7px;height:7px;border:1.5px solid #fff;}
.topbar .phone-btn{height:36px;padding:0 12px;border-radius:10px;background:#f1effb;color:#473c97;font-size:13px;font-weight:500;}
.topbar .avatar{width:38px;height:38px;border-radius:10px;font-size:14px;font-weight:700;background:linear-gradient(135deg,#5a4fc0,#3a3080);border:2px solid #f9a24f;color:#fff;}
.dropdown-panel{border-radius:14px;border:1px solid #e9e8f4;box-shadow:0 12px 32px rgba(71,60,151,.15);top:44px;}
.dropdown-panel a,.dropdown-panel .dd-item{font-size:12.5px;padding:9px 14px;}
@media(max-width:768px){
  .topbar{padding:8px 10px;gap:6px;}
  .topbar .icon-btn{width:38px;height:38px;}
  .topbar .phone-btn{height:38px;padding:0 10px;gap:5px;}
  .topbar .phone-text{display:none;}
  .topbar .avatar{width:40px;height:40px;}
}
@media(max-width:480px){.topbar{padding:8px;}.topbar .icon-btn{width:34px;height:34px;}.topbar .phone-btn{height:34px;padding:0 8px;}.topbar .avatar{width:36px;height:36px;}}
</style>
</head>
<body>
<div class="overlay-bg" id="overlayBg"></div>
<div class="app">

<?php include 'components/company_insider_sidebar.php'; ?>

<div class="main" id="mainWrap">

  <?php include 'components/company_insider_header.php'; ?>

  <div class="content si">

    <div class="si-bar" id="bsFilterBar">
      <div class="si-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="bsGlobalSearch" placeholder="Search Invoice..." autocomplete="off">
      </div>

      <div class="si-sel">
        <select id="bsFilterStatus">
          <option value="">All Status</option>
          <option value="nonzero">Non-Zero</option>
          <option value="zero">Zero Balance</option>
        </select>
        <i class="fa-solid fa-chevron-down"></i>
      </div>

      <div class="si-sel">
        <select id="bsFilterSide">
          <option value="">All Parties</option>
          <option value="liabilities">Liabilities</option>
          <option value="assets">Assets</option>
        </select>
        <i class="fa-solid fa-chevron-down"></i>
      </div>

      <div class="si-rel">
        <button type="button" class="si-tp-btn" id="tpBtn"><i class="fa-regular fa-calendar"></i> <span id="tpLabel">This FY</span> <i class="fa-solid fa-chevron-down"></i></button>
        <div class="si-pop" id="tpPanel">
          <a href="#" class="tp-option" data-range="this_fy">This FY</a>
          <a href="#" class="tp-option" data-range="till_date">Till Date</a>
          <a href="#" class="tp-option" data-range="this_month">This Month</a>
          <a href="#" class="tp-option" data-range="last_month">Last Month</a>
          <a href="#" class="tp-option" data-range="last_30_days">Last 30 Days</a>
          <a href="#" class="tp-option" data-range="today">Today</a>
          <a href="#" class="tp-option" data-range="yesterday">Yesterday</a>
          <a href="#" class="tp-option" data-range="custom">Custom Range</a>
          <div class="si-custom" id="tpCustomRange">
            <div class="si-fg">
              <label>From</label>
              <input type="text" id="tpFrom" placeholder="dd/mm/yyyy">
            </div>
            <div class="si-fg">
              <label>To</label>
              <input type="text" id="tpTo" placeholder="dd/mm/yyyy">
            </div>
            <button type="button" class="si-apply" id="tpApplyBtn">Apply</button>
          </div>
        </div>
      </div>

      <div class="si-rel">
        <button type="button" class="si-cols-btn" id="colVisBtn"><i class="fa-solid fa-table-columns"></i> Columns</button>
        <div class="si-pop si-colpanel" id="colVisPanel">
          <div class="si-cv-title">Show / Hide Columns</div>
          <div class="si-cv-item"><input type="checkbox" id="cv-liabLabel" data-colkey="liab_label" checked><label for="cv-liabLabel">Liabilities Label</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-liabAmt1" data-colkey="liab_amt1" checked><label for="cv-liabAmt1">Liabilities Amount 1</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-liabAmt2" data-colkey="liab_amt2" checked><label for="cv-liabAmt2">Liabilities Amount 2</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-assetsLabel" data-colkey="assets_label" checked><label for="cv-assetsLabel">Assets Label</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-assetsAmt1" data-colkey="assets_amt1" checked><label for="cv-assetsAmt1">Assets Amount 1</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-assetsAmt2" data-colkey="assets_amt2" checked><label for="cv-assetsAmt2">Assets Amount 2</label></div>
        </div>
      </div>

      <div class="si-spacer"></div>


      <button type="button" class="si-btn imp" id="openExcelImportModal">Excel Import <i class="fa-solid fa-file-excel"></i></button>
      <button type="button" class="si-btn exp" id="openExportModal">Export <i class="fa-solid fa-download"></i></button>
    </div>

    <div class="report-toolbar">
      <div class="narration-item">
        Hide Zero Balance:
        <label class="switch">
          <input type="checkbox" id="hideZeroToggle">
          <span class="slider"></span>
        </label>
      </div>

      <div class="narration-item">
        Show Details:
        <label class="switch">
          <input type="checkbox" id="showDetailsToggle" checked>
          <span class="slider"></span>
        </label>
      </div>

      <div class="asof-box">
        <input type="date" id="asOfDate" value="2027-03-31">
      </div>

      <div class="icon-row">
        <button type="button" class="icon-btn" id="pdfBtn" title="Export PDF" style="color:var(--orange2);"><i class="fa-solid fa-file-pdf"></i></button>
        <button type="button" class="icon-btn" id="excelBtn" title="Export Excel" style="color:var(--green);"><i class="fa-solid fa-file-excel"></i></button>
      </div>
    </div>

    <div class="card">
      <div class="bs-letterhead">
        <div class="bs-company"><?php echo htmlspecialchars($report_company); ?></div>
        <div class="bs-asat">as at <?php echo htmlspecialchars($report_as_at); ?></div>
      </div>

      <div class="table-wrap desktop-only">
        <table class="bs-table" id="bsTable">
          <colgroup>
            <col class="col-label">
            <col class="col-amt1">
            <col class="col-amt2">
            <col class="col-label">
            <col class="col-amt1">
            <col class="col-amt2">
          </colgroup>
          <thead>
            <tr>
              <th colspan="3">Liabilities</th>
              <th colspan="3" class="assets-head">Assets</th>
            </tr>
            <tr class="bs-head-2">
              <th></th>
              <th></th>
              <th class="amt-head">Amount (in &#8377;)</th>
              <th class="assets-head"></th>
              <th></th>
              <th class="amt-head">Amount (in &#8377;)</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $maxRows = max(count($liabilities), count($assets));
            for ($i = 0; $i < $maxRows; $i++):
                $l = isset($liabilities[$i]) ? $liabilities[$i] : null;
                $a = isset($assets[$i]) ? $assets[$i] : null;
                $lClasses = $l ? bs_row_classes($l) : 'row-blank';
                $aClasses = $a ? bs_row_classes($a) : 'row-blank';
            ?>
            <tr class="<?php echo $lClasses; ?>">
              <td class="label-col bs-col-liab-label" data-bs-col="liab_label"><?php echo $l ? htmlspecialchars($l['label']) : ''; ?></td>
              <td class="amt-col bs-col-liab-amt1" data-bs-col="liab_amt1"><?php echo $l ? bs_amount($l['amt1']) : ''; ?></td>
              <td class="amt-col bs-col-liab-amt2" data-bs-col="liab_amt2"><?php echo $l ? bs_amount($l['amt2']) : ''; ?></td>
              <td class="label-col assets-label bs-col-assets-label <?php echo $aClasses; ?>" data-bs-col="assets_label"><?php echo $a ? htmlspecialchars($a['label']) : ''; ?></td>
              <td class="amt-col bs-col-assets-amt1" data-bs-col="assets_amt1"><?php echo $a ? bs_amount($a['amt1']) : ''; ?></td>
              <td class="amt-col bs-col-assets-amt2" data-bs-col="assets_amt2"><?php echo $a ? bs_amount($a['amt2']) : ''; ?></td>
            </tr>
            <?php endfor; ?>
            <tr class="row-total">
              <td class="label-col bs-col-liab-label" data-bs-col="liab_label">Total</td>
              <td class="amt-col bs-col-liab-amt1" data-bs-col="liab_amt1"></td>
              <td class="amt-col bs-col-liab-amt2" data-bs-col="liab_amt2"><?php echo bs_amount($total_liabilities); ?></td>
              <td class="label-col assets-label bs-col-assets-label" data-bs-col="assets_label">Total</td>
              <td class="amt-col bs-col-assets-amt1" data-bs-col="assets_amt1"></td>
              <td class="amt-col bs-col-assets-amt2" data-bs-col="assets_amt2"><?php echo bs_amount($total_assets); ?></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="bs-mobile">
        <div class="bs-mobile-section liabilities-section">
          <table class="bs-mobile-table">
            <thead>
              <tr>
                <th>Liabilities</th>
                <th class="amt-head">Amount (in &#8377;)</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($liabilities as $l): ?>
              <tr class="<?php echo bs_row_classes($l); ?>" data-side="liabilities">
                <td class="label-col bs-col-liab-label" data-bs-col="liab_label"><?php echo htmlspecialchars($l['label']); ?></td>
                <td class="amt-col bs-col-liab-amt" data-bs-col="liab_amt1"><?php echo bs_amount($l['amt1'] !== null ? $l['amt1'] : $l['amt2']); ?></td>
              </tr>
              <?php endforeach; ?>
              <tr class="row-total" data-side="liabilities">
                <td class="label-col bs-col-liab-label" data-bs-col="liab_label">Total</td>
                <td class="amt-col bs-col-liab-amt" data-bs-col="liab_amt1"><?php echo bs_amount($total_liabilities); ?></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="bs-mobile-section assets-section">
          <table class="bs-mobile-table">
            <thead>
              <tr>
                <th>Assets</th>
                <th class="amt-head">Amount (in &#8377;)</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($assets as $a): ?>
              <tr class="<?php echo bs_row_classes($a); ?>" data-side="assets">
                <td class="label-col bs-col-assets-label" data-bs-col="assets_label"><?php echo htmlspecialchars($a['label']); ?></td>
                <td class="amt-col bs-col-assets-amt" data-bs-col="assets_amt1"><?php echo bs_amount($a['amt1'] !== null ? $a['amt1'] : $a['amt2']); ?></td>
              </tr>
              <?php endforeach; ?>
              <tr class="row-total" data-side="assets">
                <td class="label-col bs-col-assets-label" data-bs-col="assets_label">Total</td>
                <td class="amt-col bs-col-assets-amt" data-bs-col="assets_amt1"><?php echo bs_amount($total_assets); ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
</div>

<div class="modal-backdrop-custom" id="exportModal">
  <div class="modal-box modal-md">
    <div class="modal-head">
      <h5>Export Balance Sheet</h5>
      <button type="button" class="modal-close" data-close="exportModal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="export-cards">
        <div class="export-card pdf" id="exportPdfCard">
          <i class="fa-solid fa-file-pdf"></i>
          <span>PDF Format</span>
        </div>
        <div class="export-card excel" id="exportExcelCard">
          <i class="fa-solid fa-file-excel"></i>
          <span>Excel Format</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal-backdrop-custom" id="excelImportModal">
  <div class="modal-box">
    <div class="modal-head">
      <h5>Import Balance Sheet</h5>
      <button type="button" class="modal-close" data-close="excelImportModal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="filepond-wrap">
        <input type="file" class="si-file-input" id="excelImportFile" name="excel_file" accept=".xlsx,.xls,.csv">
      </div>
    </div>
    <div class="modal-foot">
      <button type="button" class="btn-modal-save" id="excelImportSave">Import</button>
      <button type="button" class="btn-modal-cancel" data-close="excelImportModal">Cancel</button>
    </div>
  </div>
</div>

<script>
var sidebar = document.getElementById('sidebar');
var mainWrap = document.getElementById('mainWrap');
var overlay = document.getElementById('overlayBg');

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

function toggleDropdown(btnId, panelId){
  var btn = document.getElementById(btnId);
  var panel = document.getElementById(panelId);
  if (!btn || !panel) return;
  btn.addEventListener('click', function(e){
    e.stopPropagation();
    document.querySelectorAll('.dropdown-panel.show').forEach(function(p){ if(p !== panel) p.classList.remove('show'); });
    panel.classList.toggle('show');
  });
}
toggleDropdown('notifBtn','notifPanel');
toggleDropdown('phoneBtn','phonePanel');
toggleDropdown('profileBtn','profilePanel');
document.addEventListener('click', function(){
  document.querySelectorAll('.dropdown-panel.show').forEach(function(p){ p.classList.remove('show'); });
});

document.getElementById('showDetailsToggle').addEventListener('change', function(){
  if (typeof window.applyBsFilters === 'function') window.applyBsFilters();
});

document.getElementById('hideZeroToggle').addEventListener('change', function(){
  if (typeof window.applyBsFilters === 'function') window.applyBsFilters();
});

document.getElementById('pdfBtn').addEventListener('click', function(){
  window.print();
});
</script>

<script>
(function(){
  function $(id){ return document.getElementById(id); }

  function closeFloatingPanels(){
    document.querySelectorAll('.si-pop.show').forEach(function(p){ p.classList.remove('show'); });
  }

  function togglePanel(btnId, panelId){
    var btn=$(btnId), panel=$(panelId);
    if(!btn || !panel) return;
    btn.addEventListener('click', function(e){
      e.stopPropagation();
      var wasOpen=panel.classList.contains('show');
      closeFloatingPanels();
      panel.classList.toggle('show', !wasOpen);
    });
    panel.addEventListener('click', function(e){ e.stopPropagation(); });
  }
  togglePanel('tpBtn','tpPanel');
  togglePanel('colVisBtn','colVisPanel');

  document.addEventListener('click', closeFloatingPanels);
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape'){ closeFloatingPanels(); closeAllModals(); }
  });
  window.addEventListener('scroll', closeFloatingPanels, true);
  window.addEventListener('resize', closeFloatingPanels);

  function dataRows(){
    return Array.prototype.slice.call(document.querySelectorAll('#bsTable tbody tr:not(.row-total), .bs-mobile-table tbody tr:not(.row-total)'));
  }

  window.applyBsFilters = function(){
    var searchEl=$('bsGlobalSearch'), statusEl=$('bsFilterStatus'), sideEl=$('bsFilterSide');
    var q=searchEl ? searchEl.value.toLowerCase() : '';
    var status=statusEl ? statusEl.value : '';
    var side=sideEl ? sideEl.value : '';
    var hideZero=$('hideZeroToggle') ? $('hideZeroToggle').checked : false;
    var showDetails=$('showDetailsToggle') ? $('showDetailsToggle').checked : true;

    dataRows().forEach(function(row){
      var isZero=row.classList.contains('zero-row');
      var matchQ=!q || row.textContent.toLowerCase().indexOf(q) !== -1;
      var matchStatus=!status || (status === 'zero' ? isZero : !isZero);
      var hide=!matchQ || !matchStatus || (hideZero && isZero);
      row.classList.toggle('bs-filter-hidden', hide);
      if(row.classList.contains('row-level-1') || row.classList.contains('row-level-2')){
        row.classList.toggle('row-hidden', !showDetails);
      }
    });

    document.querySelectorAll('.bs-mobile-section.liabilities-section').forEach(function(el){
      el.classList.toggle('side-hidden', side === 'assets');
    });
    document.querySelectorAll('.bs-mobile-section.assets-section').forEach(function(el){
      el.classList.toggle('side-hidden', side === 'liabilities');
    });
    document.querySelectorAll('[data-bs-col^="assets_"]').forEach(function(el){
      el.classList.toggle('side-hidden', side === 'liabilities');
    });
    document.querySelectorAll('[data-bs-col^="liab_"]').forEach(function(el){
      el.classList.toggle('side-hidden', side === 'assets');
    });
  };

  function applyBsColumns(){
    var map={
      liab_label:['liab_label'],
      liab_amt1:['liab_amt1','liab_amt'],
      liab_amt2:['liab_amt2'],
      assets_label:['assets_label'],
      assets_amt1:['assets_amt1','assets_amt'],
      assets_amt2:['assets_amt2']
    };
    document.querySelectorAll('#colVisPanel input[data-colkey]').forEach(function(chk){
      var keys=map[chk.getAttribute('data-colkey')] || [];
      keys.forEach(function(key){
        document.querySelectorAll('[data-bs-col="'+key+'"]').forEach(function(cell){
          cell.classList.toggle('col-hidden', !chk.checked);
        });
      });
    });
  }

  document.querySelectorAll('#colVisPanel input[data-colkey]').forEach(function(chk){
    chk.addEventListener('click', function(e){ e.stopPropagation(); });
    chk.addEventListener('change', applyBsColumns);
  });
  document.querySelectorAll('#colVisPanel label').forEach(function(l){
    l.addEventListener('click', function(e){ e.stopPropagation(); });
  });

  ['bsGlobalSearch','bsFilterStatus','bsFilterSide'].forEach(function(id){
    var el=$(id);
    if(!el) return;
    el.addEventListener(el.tagName === 'INPUT' ? 'keyup' : 'change', window.applyBsFilters);
  });

  function pad(n){ return n < 10 ? '0' + n : '' + n; }
  function isoDate(d){ return d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate()); }
  function prettyDate(iso){
    if(!/^\d{4}-\d{2}-\d{2}$/.test(iso)) return iso;
    var p=iso.split('-');
    var months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    return p[2] + '-' + months[parseInt(p[1],10)-1] + '-' + p[0];
  }
  function setAsOf(iso, label){
    var input=$('asOfDate');
    if(input) input.value=iso;
    var lbl=$('tpLabel');
    if(lbl) lbl.textContent=label;
    var asat=document.querySelector('.bs-asat');
    if(asat) asat.textContent='as at ' + prettyDate(iso);
  }
  function lastDayOfMonth(year, month){ return new Date(year, month+1, 0); }

  document.querySelectorAll('.tp-option').forEach(function(opt){
    opt.addEventListener('click', function(e){
      e.preventDefault();
      var val=opt.getAttribute('data-range');
      var now=new Date(), target=null;
      if(val === 'custom'){
        var custom=$('tpCustomRange');
        if(custom) custom.classList.add('show');
        return;
      }
      if(val === 'this_fy') target=new Date(now.getMonth() >= 3 ? now.getFullYear()+1 : now.getFullYear(), 2, 31);
      else if(val === 'till_date') target=now;
      else if(val === 'this_month') target=lastDayOfMonth(now.getFullYear(), now.getMonth());
      else if(val === 'last_month') target=lastDayOfMonth(now.getFullYear(), now.getMonth()-1);
      else if(val === 'last_30_days'){ target=new Date(now); target.setDate(target.getDate()-30); }
      else if(val === 'today') target=now;
      else if(val === 'yesterday'){ target=new Date(now); target.setDate(target.getDate()-1); }
      if(target) setAsOf(isoDate(target), opt.textContent.trim());
      var custom=$('tpCustomRange'); if(custom) custom.classList.remove('show');
      var panel=$('tpPanel'); if(panel) panel.classList.remove('show');
    });
  });

  var applyBtn=$('tpApplyBtn');
  if(applyBtn) applyBtn.addEventListener('click', function(){
    var from=$('tpFrom') ? $('tpFrom').value.trim() : '';
    var to=$('tpTo') ? $('tpTo').value.trim() : '';
    var iso=to;
    if(/^\d{2}\/\d{2}\/\d{4}$/.test(to)){
      var p=to.split('/');
      iso=p[2] + '-' + p[1] + '-' + p[0];
    }
    if(iso) setAsOf(iso, (from && to) ? (from + ' - ' + to) : to);
    var custom=$('tpCustomRange'); if(custom) custom.classList.remove('show');
    var panel=$('tpPanel'); if(panel) panel.classList.remove('show');
  });

  var asOfInput=$('asOfDate');
  if(asOfInput) asOfInput.addEventListener('change', function(){
    if(this.value) setAsOf(this.value, 'Custom');
  });

  function openModal(id){ var m=$(id); if(m) m.classList.add('show'); }
  function closeModal(id){ var m=$(id); if(m) m.classList.remove('show'); }
  function closeAllModals(){ closeModal('exportModal'); closeModal('excelImportModal'); }

  document.querySelectorAll('[data-close]').forEach(function(btn){
    btn.addEventListener('click', function(){ closeModal(btn.getAttribute('data-close')); });
  });
  document.querySelectorAll('.modal-backdrop-custom').forEach(function(m){
    m.addEventListener('click', function(e){ if(e.target === m) closeModal(m.id); });
  });

  var addBtn=$('openAddSales');
  if(addBtn) addBtn.addEventListener('click', function(){ location.href='sales_create.php'; });
  var importBtn=$('openExcelImportModal');
  if(importBtn) importBtn.addEventListener('click', function(){ openModal('excelImportModal'); });
  var importSave=$('excelImportSave');
  if(importSave) importSave.addEventListener('click', function(){ closeModal('excelImportModal'); });
  var exportBtn=$('openExportModal');
  if(exportBtn) exportBtn.addEventListener('click', function(){ openModal('exportModal'); });

  function exportBsExcel(){
    var lines=[];
    document.querySelectorAll('#bsTable tbody tr').forEach(function(row){
      if(row.classList.contains('bs-filter-hidden') || row.style.display === 'none') return;
      var cells=[];
      row.querySelectorAll('td').forEach(function(td){
        if(td.classList.contains('col-hidden') || td.classList.contains('side-hidden')) return;
        cells.push('"' + td.textContent.trim().replace(/"/g, '""') + '"');
      });
      if(cells.length) lines.push(cells.join(','));
    });
    var blob=new Blob(['\ufeff' + lines.join('\r\n')], {type:'text/csv;charset=utf-8;'});
    var url=URL.createObjectURL(blob);
    var a=document.createElement('a');
    a.href=url;
    a.download='balance_sheet.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  }

  var pdfCard=$('exportPdfCard');
  if(pdfCard) pdfCard.addEventListener('click', function(){ closeModal('exportModal'); window.print(); });
  var excelCard=$('exportExcelCard');
  if(excelCard) excelCard.addEventListener('click', function(){ closeModal('exportModal'); exportBsExcel(); });

  applyBsColumns();
  window.applyBsFilters();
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
  function ready(fn){ if(document.readyState!=='loading') fn(); else document.addEventListener('DOMContentLoaded',fn); }
  ready(function(){
    try{
      var content = document.querySelector('.content');
      var table = document.querySelector('.card table');
      if(!content || !table) return;
      var file = (location.pathname.split('/').pop()||'').replace('.php','');
      var icons = {
        banks:'fa-building-columns', chart_of_accounts_coa:'fa-sitemap', customer_master:'fa-user-tie',
        dispatch_address:'fa-truck-ramp-box', godown_management:'fa-warehouse', goods:'fa-cube',
        gst_rates:'fa-percent', item_groups:'fa-layer-group', services:'fa-handshake-angle',
        shipping_address:'fa-location-dot', supplier_master:'fa-truck-field', transporter_master:'fa-truck-fast',
        units_of_measurement:'fa-ruler-combined',
        sales_invoice:'fa-file-invoice', sales_return_credit_note:'fa-file-circle-minus',
        balance_sheet:'fa-scale-balanced', trial_balance:'fa-list-check', cash_flow_statement:'fa-money-bill-transfer',
        profit_loss_statement:'fa-chart-line', day_book_report:'fa-book', ledger_report:'fa-file-invoice-dollar'
      };
      var icon = icons[file] || 'fa-cube';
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
        ['k3','fa-circle-check','Active'],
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
        var toggles = tbody ? tbody.querySelectorAll('td input[type="checkbox"]') : [];
        var stRows = tbody ? tbody.querySelectorAll('tr[data-status]') : [];
        var active = stRows.length ? Array.prototype.filter.call(stRows, function(r){ return r.getAttribute('data-status') === 'Active'; }).length : toggles.length ? Array.prototype.filter.call(toggles, function(t){ return t.checked; }).length : rows.length;
        var ths = table.tHead && table.tHead.rows[0] ? Array.prototype.slice.call(table.tHead.rows[0].cells) : [];
        vals[0].textContent = rows.length;
        vals[1].textContent = shown.length;
        vals[2].textContent = active;
        vals[3].textContent = ths.filter(isVisible).length;
      }
      content.insertBefore(kpiWrap, content.firstChild);
      content.insertBefore(hero, content.firstChild); var fb=document.getElementById('bsFilterBar'); if(fb) content.insertBefore(fb, kpiWrap);
      update();
      if(tbody && window.MutationObserver){
        new MutationObserver(update).observe(tbody, {childList:true, subtree:true, attributes:true, attributeFilter:['style','class','checked','data-status']});
      }
      if(table.tHead && window.MutationObserver){
        new MutationObserver(update).observe(table.tHead, {subtree:true, attributes:true, attributeFilter:['class']});
      }
      document.addEventListener('change', function(e){ if(e.target && e.target.type==='checkbox') update(); });
      if(tbody){
        Array.prototype.forEach.call(tbody.rows, function(r){
          var td = r.querySelector('td[data-colkey="name"], td[data-colkey="party_name"], td.bank-col') ||
                   Array.prototype.filter.call(r.cells, function(c){ return !c.classList.contains('entries-col'); })[0];
          if(!td || td.classList.contains('empty-msg') || td.querySelector('.hk-ico')) return;
          var chip = document.createElement('span');
          chip.className = 'hk-ico';
          chip.innerHTML = '<i class="fa-solid ' + icon + '"></i>';
          td.insertBefore(chip, td.firstChild);
        });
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

<!-- BULK EXPORT: paste everything below just before </body> in the page. Paste once per page. -->
<style>
.bk-bar{display:none;align-items:center;gap:10px;flex-wrap:wrap;padding:10px 14px;margin:0 0 8px;border:1px solid #ddd3f7;border-left:4px solid #6a35c4;border-radius:12px;background:linear-gradient(90deg,#f1ebff,#f8f5ff 60%,#eefaf6);font-family:inherit;box-shadow:0 2px 10px rgba(106,53,196,.08);}
.bk-bar.show{display:flex;}
.bk-bar .bk-n{min-width:30px;height:30px;padding:0 9px;border-radius:15px;background:linear-gradient(135deg,#7a3fe0,#4a2a99);color:#fff;font-weight:800;font-size:13px;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(106,53,196,.35);}
.bk-bar .bk-l{font-weight:800;font-size:13px;color:#1b1f4f;}
.bk-bar .bk-sp{flex:1;}
.bk-bar button{display:inline-flex;align-items:center;gap:7px;height:34px;padding:0 15px;border-radius:17px;border:1px solid #e6e2f4;background:#fff;color:#1b1f4f;font:inherit;font-size:12.5px;font-weight:800;cursor:pointer;box-shadow:0 2px 6px rgba(27,31,79,.08);transition:transform .15s,box-shadow .15s;}
.bk-bar button:hover{transform:translateY(-1px);box-shadow:0 6px 14px rgba(27,31,79,.15);}
.bk-bar .xl i{color:#1d8f4e}.bk-bar .cv i{color:#2f6fe0}.bk-bar .pd i{color:#d9382f}
.bk-bar .cl{border-color:transparent;background:transparent;box-shadow:none;color:#d9382f;}
.bk-bar .cl:hover{background:#fff0ef;box-shadow:none;}
th.bk-ck,td.bk-ck{width:38px !important;min-width:38px !important;max-width:38px !important;box-sizing:border-box;text-align:center !important;padding:0 !important;}
.bk-ck input{width:15px;height:15px;accent-color:#6a35c4;cursor:pointer;vertical-align:middle;margin:0;}
thead th.bk-ck input{accent-color:#fff;}
tr.bk-sel>td{background:#efe9fb !important;}
@media(max-width:768px){.bk-bar{padding:8px;gap:6px}.bk-bar button{flex:1 1 auto;justify-content:center;padding:0 10px}.bk-bar .bk-sp{display:none}}
@media print{.bk-bar,.bk-ck{display:none !important;}}
</style>
<script>
(function(){
  var sel={}, bar, tbl, busy=false;
  function pick(){ var t=document.querySelector('table.sv'); if(t) return t; var b=null,m=0; document.querySelectorAll('table').forEach(function(x){ var n=x.rows.length; if(n>m){ m=n; b=x; } }); return b; }
  function tx(c){ return (c.textContent||'').replace(/\s+/g,' ').trim(); }
  function shown(tr){ return tr.getClientRects().length>0; }
  function selectable(tr){ return tr.cells.length>1 && !tr.querySelector('td[colspan]') && !tr.classList.contains('gtr'); }
  function cells(tr){ return Array.prototype.filter.call(tr.cells,function(c){ return !c.classList.contains('bk-ck'); }); }
  function key(tr){ return cells(tr).map(tx).join('|'); }
  function make(){
    bar=document.createElement('div'); bar.className='bk-bar';
    bar.innerHTML='<span class="bk-n">0</span><span class="bk-l">selected</span><span class="bk-sp"></span><button type="button" class="xl"><i class="fa-solid fa-file-excel"></i> Excel</button><button type="button" class="cv"><i class="fa-solid fa-file-csv"></i> CSV</button><button type="button" class="pd"><i class="fa-solid fa-file-pdf"></i> PDF</button><button type="button" class="cl"><i class="fa-solid fa-xmark"></i> Clear</button>';
    var host=tbl.closest('.sv-wrap')||tbl.parentNode; host.parentNode.insertBefore(bar,host);
    bar.querySelector('.xl').onclick=function(){ out('xls'); }; bar.querySelector('.cv').onclick=function(){ out('csv'); }; bar.querySelector('.pd').onclick=function(){ out('pdf'); };
    bar.querySelector('.cl').onclick=function(){ sel={}; apply(); };
  }
  function count(){ return Object.keys(sel).length; }
  function apply(){
    if(busy||!tbl) return; busy=true;
    Array.prototype.forEach.call(tbl.tHead?tbl.tHead.rows:[],function(tr,i){
      if(tr.querySelector('.bk-ck')) return; var th=document.createElement('th'); th.className='bk-ck';
      if(i===tbl.tHead.rows.length-1||tbl.tHead.rows.length===1){ th.innerHTML='<input type="checkbox" title="Select all">'; th.firstChild.onclick=function(e){ e.stopPropagation(); }; th.firstChild.onchange=function(){ var on=this.checked; Array.prototype.forEach.call(tbl.tBodies[0].rows,function(r){ if(!selectable(r)||!shown(r)) return; var k=key(r); if(on) sel[k]=cells(r).map(tx); else delete sel[k]; }); apply(); }; }
      tr.insertBefore(th,tr.firstChild); });
    var cg=tbl.querySelector('colgroup'); if(cg&&!cg.querySelector('.bk-col')){ var cc=document.createElement('col'); cc.className='bk-col'; cc.style.width='38px'; cg.insertBefore(cc,cg.firstChild); }
    var rows=[]; Array.prototype.forEach.call(tbl.tBodies,function(b){ Array.prototype.forEach.call(b.rows,function(r){ rows.push(r); }); });
    var vis=0,on=0;
    rows.forEach(function(r){
      var has=r.querySelector('.bk-ck'), ok=selectable(r), k=ok?key(r):'';
      if(!has){ var td=document.createElement('td'); td.className='bk-ck'; if(ok){ td.innerHTML='<input type="checkbox">'; td.firstChild.onclick=function(e){ e.stopPropagation(); }; td.firstChild.onchange=function(){ if(this.checked) sel[key(r)]=cells(r).map(tx); else delete sel[key(r)]; apply(); }; } r.insertBefore(td,r.firstChild); }
      if(ok){ var c=!!sel[k]; if(shown(r)){ vis++; if(c) on++; } var cb=r.querySelector('.bk-ck input'); if(cb) cb.checked=c; r.classList.toggle('bk-sel',c); }
    });
    if(tbl.tFoot) Array.prototype.forEach.call(tbl.tFoot.rows,function(r){ if(!r.querySelector('.bk-ck')){ var td=document.createElement('td'); td.className='bk-ck'; r.insertBefore(td,r.firstChild); } });
    var ha=tbl.tHead&&tbl.tHead.querySelector('.bk-ck input'); if(ha){ ha.checked=vis>0&&on===vis; ha.indeterminate=on>0&&on<vis; }
    var n=count(); bar.classList.toggle('show',n>0); var nb=bar.querySelector('.bk-n'); if(nb.textContent!==String(n)) nb.textContent=n;
    busy=false;
  }
  function num(v){ var m=/^(?:₹\s*)?(-?[\d,]+(?:\.\d+)?)\s*(?:%|Dr|Cr)?$/.exec(v); return m?m[1].replace(/,/g,''):v; }
  function out(kind){
    var H=[]; Array.prototype.forEach.call(tbl.tHead?tbl.tHead.rows:[],function(tr){ H.push(cells(tr).map(function(c){ return tx(c).replace(/[▲▼]/g,'').trim(); })); });
    var D=Object.keys(sel).map(function(k){ return sel[k]; }); if(!D.length) return;
    var name=(document.title.split('|')[0]||'report').trim().toLowerCase().replace(/&amp;|&/g,'and').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
    function dl(txt,type,ext){ var a=document.createElement('a'); a.href=URL.createObjectURL(new Blob([txt],{type:type})); a.download=name+'-selected.'+ext; document.body.appendChild(a); a.click(); a.remove(); setTimeout(function(){ URL.revokeObjectURL(a.href); },1500); }
    function esc(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
    if(kind==='csv'){ var q=function(v){ v=num(v); return /[",\n]/.test(v)?'"'+v.replace(/"/g,'""')+'"':v; }; dl('\ufeff'+H.concat(D).map(function(r){ return r.map(q).join(','); }).join('\r\n'),'text/csv;charset=utf-8','csv'); return; }
    var th=H.map(function(r){ return '<tr>'+r.map(function(c){ return '<th>'+esc(c)+'</th>'; }).join('')+'</tr>'; }).join('');
    var tb=D.map(function(r){ return '<tr>'+r.map(function(c){ var v=num(c); return '<td'+(v!==c||/^-?[\d.]+$/.test(c)?' style="text-align:right"':'')+'>'+esc(v)+'</td>'; }).join('')+'</tr>'; }).join('');
    if(kind==='xls'){ dl('<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="utf-8"></head><body><table border="1">'+th+tb+'</table></body></html>','application/vnd.ms-excel','xls'); return; }
    var f=document.createElement('iframe'); f.style.cssText='position:fixed;right:0;bottom:0;width:0;height:0;border:0'; document.body.appendChild(f);
    var d=f.contentWindow.document; d.open(); d.write('<html><head><meta charset="utf-8"><title>'+esc(document.title.split('|')[0])+'</title><style>body{font:11px Arial,sans-serif;margin:18px;color:#1b1f4f}h2{margin:0 0 10px;font-size:15px}table{border-collapse:collapse;width:100%}th{background:#0d817c;color:#fff;text-align:left}th,td{border:1px solid #cfd6e4;padding:5px 7px}tr:nth-child(even) td{background:#f6f8fb}</style></head><body><h2>'+esc(document.title.split('|')[0])+'</h2><table>'+th+tb+'</table></body></html>'); d.close();
    setTimeout(function(){ f.contentWindow.focus(); f.contentWindow.print(); setTimeout(function(){ f.remove(); },1500); },300);
  }
  function init(){ tbl=pick(); if(!tbl) return; make(); apply();
    var raf=0; new MutationObserver(function(ms){ if(busy||ms.every(function(m){ return bar.contains(m.target); })) return; cancelAnimationFrame(raf); raf=requestAnimationFrame(function(){ var t=pick(); if(t!==tbl){ tbl=t; bar.remove(); make(); } apply(); }); }).observe(document.body,{childList:true,subtree:true}); }
  ['input','change','click'].forEach(function(ev){ document.addEventListener(ev,function(e){ if(bar&&bar.contains(e.target)) return; setTimeout(function(){ if(tbl) apply(); },60); }); });
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',function(){ setTimeout(init,0); }); else setTimeout(init,0);
})();
</script>
</body>
</html>