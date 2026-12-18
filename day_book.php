<?php
$company_name = "OM RUBBER AGENCY";
$phone = "+91 9978478401";
$active_page = "reports";
if (!isset($fy)) { $fy = '2026 - 27'; }
$page_title = "Day Book";

/* ---------------- Columns: [key, label, type] ----------------
   type: t = text, n = amount, d = date */
$cols = [
  ['date','Date','d'],
  ['party','Particulars','t'],
  ['vtype','Voucher Type','t'],
  ['vno','Voucher Number','t'],
  ['debit','Debit','n'],
  ['credit','Credit','n'],
  ['narration','Narration','t'],
  ['created','Created By','t'],
];
$defaultHidden = [];

/* ---------------- FAKE DATA (replace with DB query later) ----------------
/* ---------------- FAKE DATA (replace with DB query later) ----------------
   Mirrors the reference day book exactly: date, party, voucher type/number,
   debit, credit, narration, created by. */
$rows = [
  ['date'=>'2026-12-02','party'=>'Sur Enterprise',              'vtype'=>'Sale','vno'=>'MJGRS/26-27/59','debit'=>493500.00,  'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-12-02','party'=>'Datta Rubbers',               'vtype'=>'Sale','vno'=>'MJGRS/26-27/60','debit'=>510300.00,  'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-12-01','party'=>'Deb Industries',              'vtype'=>'Sale','vno'=>'MJGRS/26-27/58','debit'=>1312500.00, 'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-24','party'=>'Datta Rubbers',               'vtype'=>'Sale','vno'=>'MJGRS/26-27/57','debit'=>954844.00,  'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-23','party'=>'Sur Enterprise',              'vtype'=>'Sale','vno'=>'MJGRS/26-27/55','debit'=>1291500.00, 'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-23','party'=>'Datta Rubbers',               'vtype'=>'Sale','vno'=>'MJGRS/26-27/56','debit'=>504000.00,  'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-18','party'=>'Datta Rubbers',               'vtype'=>'Sale Return','vno'=>'SR-3',   'debit'=>-1396500.00,'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-17','party'=>'Datta Rubbers',               'vtype'=>'Sale','vno'=>'MJGRS/26-27/52','debit'=>1396500.00, 'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-17','party'=>'Sur Enterprise',              'vtype'=>'Sale','vno'=>'MJGRS/26-27/53','debit'=>1396500.00, 'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-17','party'=>'Datta Rubbers',               'vtype'=>'Sale','vno'=>'MJGRS/26-27/54','debit'=>1125600.00, 'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-15','party'=>'M/S Manna Rubber Enterprise', 'vtype'=>'Sale','vno'=>'MJGRS/26-27/51','debit'=>790125.00,  'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-11','party'=>'Sur Enterprise',              'vtype'=>'Sale','vno'=>'MJGRS/26-27/49','debit'=>1161300.00, 'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-11','party'=>'M/S S D Traders',             'vtype'=>'Sale','vno'=>'MJGRS/26-27/50','debit'=>1155000.00, 'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
  ['date'=>'2026-11-05','party'=>'Sur Enterprise',              'vtype'=>'Sale','vno'=>'MJGRS/26-27/47','debit'=>2908500.00, 'credit'=>0,'narration'=>'','created'=>'Silpasri Das'],
];
/* newest voucher first; rows sharing a date keep the ledger order */
usort($rows, function($a,$b){ return strcmp($b['date'],$a['date']); });

$totalDebit = array_sum(array_column($rows,'debit'));
$totalCredit = array_sum(array_column($rows,'credit'));

function inr($v){ $neg=$v<0; $v=abs($v); $i=(string)(int)round($v); $l=substr($i,-3); $r=substr($i,0,-3);
  if($r!=='') $l=preg_replace('/\B(?=(\d{2})+(?!\d))/',',',$r).','.$l; return ($neg?'-':'').$l; }
function amt($v){ if((float)$v==0.0) return '&#8377;0.00';
  return ((float)$v<0?'-':'').'&#8377;'.number_format(abs((float)$v),2,'.',','); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Day Book | HisabKitab</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root{--primary:#6d5bd0;--primary-dark:#3f3490;--primary-mid:#8a79e0;--primary-light:#f2effc;--gold:#f0b35a;--orange2:#f58a3c;--bg:#f8f7fc;--text:#2b2744;--muted:#7d7898;--border:#ece9f6;--green:#12945a;--red:#d6453b;--blue:#3b78e7;--amber:#c47a0a;--radius:14px;--shadow:0 1px 2px rgba(60,50,120,.04),0 4px 14px rgba(60,50,120,.05);--shadow-lg:0 12px 36px rgba(60,50,120,.16);--fs:13px;}
*{box-sizing:border-box;margin:0;padding:0;}
html,body{max-width:100%;}
body{font-family:'Plus Jakarta Sans','Segoe UI',Roboto,Arial,sans-serif;font-size:var(--fs);background:var(--bg);color:var(--text);line-height:1.45;-webkit-font-smoothing:antialiased;}
a{text-decoration:none;color:inherit;} button{font-family:inherit;cursor:pointer;} ul{list-style:none;}
:focus-visible{outline:2px solid var(--primary-mid);outline-offset:2px;}
.app{display:flex;min-height:100vh;overflow-x:clip;}

/* ---- Shared sidebar / topbar ---- */
.sidebar{width:260px;background:#fff;border-right:1px solid var(--border);flex-shrink:0;position:fixed;inset:0 auto 0 0;overflow-y:auto;z-index:1000;transition:transform .28s ease,width .28s ease;}
.sidebar.collapsed{width:72px;}
.sidebar.collapsed .menu-text,.sidebar.collapsed .menu-arrow,.sidebar.collapsed .section-label,.sidebar.collapsed .sidebar-brand-text{display:none;}
.sidebar-header{display:flex;align-items:center;justify-content:space-between;padding:16px 14px;border-bottom:1px solid var(--border);}
.sidebar-brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:15px;color:var(--primary-dark);}
.sidebar-brand i{background:linear-gradient(135deg,var(--gold),var(--orange2));color:#fff;width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;}
.sidebar-collapse-btn{background:var(--primary-light);border:none;color:var(--primary);width:28px;height:28px;border-radius:8px;font-size:11px;}
.sidebar-menu{padding:10px 10px 30px;} .menu-item{margin-bottom:2px;}
.menu-link{display:flex;align-items:flex-start;gap:11px;padding:9px 12px;border-radius:10px;font-size:12.5px;font-weight:600;color:#575273;}
.menu-link i.menu-icon{width:18px;text-align:center;font-size:14px;margin-top:1px;color:#948fb0;}
.menu-link:hover,.menu-link.active{background:var(--primary-light);color:var(--primary-dark);}
.menu-link.active{box-shadow:inset 3px 0 0 var(--primary);font-weight:700;}
.menu-text{flex:1;min-width:0;} .menu-arrow{font-size:10px;transition:transform .2s;margin-top:4px;opacity:.6;}
.menu-item.open>.menu-link .menu-arrow{transform:rotate(90deg);}
.submenu{max-height:0;overflow:hidden;transition:max-height .3s ease;padding-left:8px;border-left:1px solid var(--border);margin-left:22px;}
.menu-item.open>.submenu{max-height:3000px;}
.submenu .menu-link{font-size:12px;padding:7px 10px;font-weight:500;}
.section-label{font-size:10px;letter-spacing:.8px;color:#a8a3c0;text-transform:uppercase;padding:16px 12px 6px;font-weight:700;}
.badge-new{background:var(--orange2);color:#fff;font-size:9px;font-weight:700;padding:1px 6px;border-radius:8px;margin-left:4px;}
.main{margin-left:260px;flex:1;min-width:0;max-width:100%;transition:margin-left .28s ease;} .main.collapsed{margin-left:72px;}
.topbar{background:#fff;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:10px 24px;position:sticky;top:0;z-index:900;gap:10px;flex-wrap:wrap;}
.topbar-left,.topbar-right,.topbar-right-secondary{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.page-title{font-size:18px;font-weight:800;}
.mobile-toggle{display:none;background:var(--primary-light);border:none;color:var(--primary);width:34px;height:34px;border-radius:10px;}
.icon-btn{width:36px;height:36px;border-radius:10px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;color:var(--muted);}
.icon-btn:hover{border-color:var(--primary-mid);color:var(--primary);background:var(--primary-light);}
.phone-btn{background:var(--primary-light);color:var(--primary);border:none;border-radius:10px;height:36px;padding:0 12px;display:flex;align-items:center;gap:6px;font-size:12px;font-weight:700;}
.notif-wrap,.profile-wrap,.phone-wrap{position:relative;}
.avatar{width:36px;height:36px;border-radius:12px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;border:2px solid var(--gold);cursor:pointer;}
.dropdown-panel{position:absolute;top:44px;right:0;background:#fff;border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow-lg);min-width:230px;display:none;z-index:1200;overflow:hidden;}
.dropdown-panel.show{display:block;}
.dropdown-panel a{display:flex;align-items:center;gap:8px;padding:10px 14px;font-size:12.5px;}
.dropdown-panel a:hover{background:var(--primary-light);color:var(--primary);}
.overlay-bg{position:fixed;inset:0;background:rgba(40,30,80,.35);z-index:990;display:none;} .overlay-bg.show{display:block;}

/* ---- Header (same as dashboard) ---- */
.topbar-left{display:flex;align-items:center;gap:12px;min-width:0;flex-wrap:wrap;}
.topbar-right{justify-content:flex-end;}
.topbar-break{display:none;}
.page-title{white-space:nowrap;letter-spacing:-.2px;}
.icon-btn{font-size:14px;flex-shrink:0;transition:.15s;}
.select-box select,.chart-select select{height:34px;border:1px solid var(--border);border-radius:10px;padding:0 10px;font-size:12px;font-family:inherit;background:#fff;color:var(--text);font-weight:600;}
.qbtn-group{display:flex;gap:6px;flex-wrap:wrap;}
.qbtn{background:var(--primary-light);color:var(--primary);border:none;border-radius:10px;padding:0 12px;height:36px;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;white-space:nowrap;transition:.15s;}
.qbtn:hover{background:var(--primary);color:#fff;}
.notif-btn{position:relative;}
.notif-dot{position:absolute;top:7px;right:8px;width:8px;height:8px;background:var(--orange2);border-radius:50%;border:2px solid #fff;}
.phone-btn{white-space:nowrap;}
.avatar{font-size:14px;flex-shrink:0;}
.dropdown-panel a,.dropdown-panel .dd-item{display:flex;align-items:center;gap:8px;padding:10px 14px;font-size:12.5px;}
.dropdown-header{padding:12px 14px;font-weight:700;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
.dropdown-header a{font-weight:600;font-size:11px;color:var(--primary);padding:0;}
.profile-panel{min-width:270px;}
.profile-panel .p-head{padding:14px;display:flex;gap:10px;align-items:center;border-bottom:1px solid var(--border);}
.profile-panel .p-name{font-weight:700;} .profile-panel .p-email{font-size:11px;color:var(--muted);} .profile-panel .p-plan{font-size:11px;color:var(--primary);font-weight:700;}
.profile-detail{padding:8px 14px;border-bottom:1px solid var(--border);}
.profile-detail .row{display:flex;justify-content:space-between;font-size:11px;padding:3px 0;color:var(--muted);}
.profile-detail .row span:last-child{color:var(--text);font-weight:700;}
.bnav{display:none;} .topbar-actions{display:none;} .rbar-toggle,.rbar-head{display:none;}

/* Desktop: Row 1 = title + company + bell/phone/profile */
@media(min-width:769px){
  .topbar{display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-start;gap:10px 12px;padding:12px 24px;}
  .topbar-left,.topbar-right,.topbar-right-secondary{display:contents;}
  .topbar-left>*,.topbar-right>*,.topbar-right-secondary>*{order:20;}
  .topbar [data-slot="title"]{order:1;}
  .topbar [data-slot="company"]{order:2;}
  .topbar [data-slot="bell"]{order:3;margin-left:auto;}
  .topbar [data-slot="phone"]{order:4;}
  .topbar [data-slot="profile"]{order:5;}
  .topbar .topbar-break,.topbar [data-slot="fy"],.topbar [data-slot="qbar"]{display:none !important;}
  /* approved header: empty left side, then eye, search, bell, Support, phone, avatar, controls */
  .topbar [data-slot="title"],.topbar [data-slot="company"]{display:none !important;}
  .topbar .page-title,.topbar .company-select,.topbar .fy-select,.topbar .qbtn-group{display:none !important;}
  .topbar .topbar-left{display:none !important;}
  .topbar #collapseBtn,.topbar .mobile-toggle{display:none !important;}
  .topbar [data-slot="eye"]{order:3;display:flex !important;margin-left:auto;}
  .topbar [data-slot="tbsearch"]{order:4;display:flex !important;}
  .topbar [data-slot="bell"]{order:5;margin-left:0;}
  .topbar [data-slot="support"]{order:6;display:inline-flex !important;}
  .topbar [data-slot="phone"]{order:7;}
  .topbar [data-slot="profile"]{order:8;}
  .topbar [data-slot="ctrl"]{order:9;display:flex !important;}
}

/* ---- Page ---- */
.content{padding:16px 24px 48px;max-width:1600px;margin:0 auto;min-width:0;width:100%;}
.sv-top{display:flex;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap;}
.sv-back{width:36px;height:36px;border-radius:10px;border:1px solid var(--border);background:#fff;color:var(--muted);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.sv-back:hover{background:var(--primary-light);color:var(--primary);}
.sv-title{font-size:19px;font-weight:800;color:var(--primary-dark);letter-spacing:-.2px;line-height:1.2;min-width:0;}
.sv-title small{display:block;font-size:11.5px;font-weight:600;color:var(--muted);letter-spacing:0;}
.sv-pin{border:none;background:none;font-size:18px;color:#b9b4cf;width:36px;height:36px;border-radius:10px;flex-shrink:0;}
.sv-pin:hover{background:var(--primary-light);color:var(--primary);} .sv-pin.on{color:var(--gold);}
.sv-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:14px;}
.sv-stat{background:#fff;border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:13px 16px;display:flex;align-items:center;gap:12px;border-left:4px solid var(--c);min-width:0;}
.sv-stat>div{min-width:0;}
.sv-stat .si{width:38px;height:38px;border-radius:11px;display:flex;align-items:center;justify-content:center;background:color-mix(in srgb,var(--c) 13%,#fff);color:var(--c);font-size:15px;flex-shrink:0;}
.sv-stat span.l{font-size:11.5px;color:var(--muted);font-weight:600;display:block;}
.sv-stat b{font-size:18px;font-weight:800;font-variant-numeric:tabular-nums;display:block;white-space:nowrap;}
.sv-card{background:#fff;border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;min-width:0;max-width:100%;}
.sv-bar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;padding:12px 16px;border-bottom:1px solid var(--border);}
.sv-field{position:relative;}
.sv-field>i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--primary);font-size:13px;pointer-events:none;}
.sv-field select,.sv-field input{height:40px;border:1px solid var(--border);border-radius:10px;background:#fff;color:var(--text);font:600 12.5px 'Plus Jakarta Sans',sans-serif;padding:0 12px 0 34px;}
.sv-field select{min-width:200px;} .sv-field input{width:260px;}
.sv-field select:focus,.sv-field input:focus{outline:none;border-color:var(--primary-mid);box-shadow:0 0 0 3px rgba(109,91,208,.12);}
.sv-right{margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;}
.sv-btn{display:inline-flex;align-items:center;gap:7px;height:40px;padding:0 14px;border-radius:10px;border:1px solid var(--border);background:#fff;color:var(--text);font-size:12.5px;font-weight:700;}
.sv-btn:hover{border-color:var(--primary-mid);color:var(--primary);background:var(--primary-light);}
.sv-btn.main{background:var(--primary);border-color:var(--primary);color:#fff;} .sv-btn.main:hover{background:var(--primary-dark);}
.sv-btn b{background:rgba(255,255,255,.22);border-radius:8px;padding:0 7px;font-size:11px;}
/*.sv-wrap{overflow:auto;max-height:calc(100vh - 330px);min-height:320px;scrollbar-width:thin;scrollbar-color:#cfc8ea transparent;}*/



.sv-wrap{overflow:auto;max-height:calc(100vh - 150px);max-height:calc(100dvh - 150px);min-height:220px;scrollbar-width:thin;scrollbar-color:#cfc8ea transparent;}


table.sv{border-collapse:separate;border-spacing:0;width:100%;}
.sv th,.sv td{padding:0 16px;height:48px;font-size:12.5px;white-space:nowrap;border-bottom:1px solid var(--border);}
.sv thead th{position:sticky;top:0;z-index:3;height:44px;background:var(--primary-dark);color:#fff;font-weight:700;font-size:12px;text-align:left;cursor:pointer;user-select:none;border-left:none;}
.sv thead th:hover{background:#4a3fa3;} .sv thead th.r{text-align:right;}
.sv thead th i.s{font-size:9px;margin-left:6px;opacity:.45;} .sv thead th.asc i.s,.sv thead th.desc i.s{opacity:1;color:var(--gold);}
.sv td{font-variant-numeric:tabular-nums;font-weight:600;} .sv td.r{text-align:right;} .sv td.m{color:var(--muted);}
.sv td.p,.sv thead th.p{position:sticky;left:0;z-index:2;min-width:260px;box-shadow:none;}
.sv td.p{background:#fff;} .sv thead th.p{z-index:5;}
.sv tbody tr:nth-child(even) td{background:#fcfbff;} .sv tbody tr:hover td{background:var(--primary-light) !important;}
.sv tbody tr.hide,.sv tbody tr.pg{display:none;}
.sv tr.exp td.sn{box-shadow:inset 4px 0 0 var(--red);} .sv tr.soon td.sn{box-shadow:inset 4px 0 0 var(--orange2);}
.nm{font-weight:700;display:flex;align-items:center;gap:10px;} .nm small{display:block;font-size:10.5px;color:var(--muted);font-weight:600;}
.ic{width:30px;height:30px;border-radius:9px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;}
.bt{display:inline-block;background:var(--primary-light);color:var(--primary-dark);border-radius:7px;padding:2px 9px;font-size:11.5px;font-weight:700;letter-spacing:.2px;}
.sv td.sa{color:var(--green);font-weight:800;}
.sv td.dt.exp{color:var(--red);font-weight:800;} .sv td.dt.soon{color:var(--amber);font-weight:800;}
.chip{display:inline-flex;align-items:center;gap:6px;border-radius:20px;padding:3px 11px;font-size:11px;font-weight:800;}
.chip::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor;}
.chip.Expired{background:#fdeeed;color:var(--red);} .chip.Soon{background:#fff3e3;color:var(--amber);} .chip.Fresh{background:#e9f7f0;color:var(--green);}
.dl.neg{color:var(--red);} .dl.soon{color:var(--amber);}
.sv tfoot td{position:sticky;bottom:0;z-index:3;background:#ebe7fa;font-weight:800;color:var(--primary-dark);border-top:2px solid #cfc6f0;height:46px;}
.sv tfoot td.p{z-index:5;background:#ebe7fa;}
.sv-empty{display:none;flex-direction:column;align-items:center;gap:8px;padding:70px 20px;text-align:center;} .sv-empty.show{display:flex;}
.sv-empty .ei{width:58px;height:58px;border-radius:18px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:22px;}
.sv-empty b{font-size:14.5px;font-weight:800;} .sv-empty span{font-size:12.5px;color:var(--muted);}

/* ---- Footer + pagination ---- */
.sv-foot{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:10px 16px;font-size:11.5px;color:var(--muted);font-weight:600;border-top:1px solid var(--border);}
.sv-pg{display:flex;align-items:center;gap:14px;flex-wrap:wrap;}
.sv-pg label{display:flex;align-items:center;gap:8px;font-weight:700;color:var(--text);}
.sv-pg select{height:32px;border:1px solid var(--border);border-radius:8px;padding:0 8px;font:700 12px 'Plus Jakarta Sans',sans-serif;background:#fff;color:var(--text);}
.pg-btns{display:flex;gap:4px;flex-wrap:wrap;}
.pg-btns button{min-width:32px;height:32px;padding:0 9px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--text);font-size:12px;font-weight:700;}
.pg-btns button:hover:not(:disabled){background:var(--primary-light);color:var(--primary);border-color:var(--primary-mid);}
.pg-btns button.on{background:var(--primary);border-color:var(--primary);color:#fff;}
.pg-btns button:disabled{opacity:.4;cursor:default;}
.sv-note{flex-basis:100%;font-size:11px;}

/* ---- Columns dropdown (anchored under the Columns button) ---- */
.sv-colwrap{position:relative;display:inline-flex;}
.sv-colpanel{display:none;position:absolute;top:calc(100% + 8px);left:0;width:262px;max-height:352px;
  background:#fff;border:1px solid #eae4f7;border-radius:11px;box-shadow:0 16px 40px rgba(54,36,110,.18);
  z-index:1200;overflow:hidden;flex-direction:column;}
.sv-colpanel.show{display:flex;}
.cm-h{padding:13px 16px 11px;border-bottom:1px solid #efeaf9;}
.cm-h b{display:block;font-size:11px;font-weight:800;letter-spacing:.7px;text-transform:uppercase;color:var(--primary);}
.cm-b{overflow-y:auto;overflow-x:hidden;padding:6px 4px 8px;scrollbar-width:thin;scrollbar-color:#b9b2c9 transparent;}
.cm-b::-webkit-scrollbar{width:9px;}
.cm-b::-webkit-scrollbar-track{background:transparent;}
.cm-b::-webkit-scrollbar-thumb{background:#b9b2c9;border-radius:99px;border:3px solid #fff;}
.cm-b::-webkit-scrollbar-thumb:hover{background:#9d94b3;}
.cm-b label{display:flex;align-items:center;gap:11px;font-size:13px;font-weight:600;padding:8px 12px;border-radius:8px;cursor:pointer;color:#2b2550;line-height:1.25;}
.cm-b label:hover{background:#f5f2fd;}
.cm-b input{accent-color:#5b2bb0;width:15px;height:15px;margin:0;flex:0 0 auto;border-radius:3px;}
.cm-caret{position:absolute;top:-6px;left:64px;right:auto;width:11px;height:11px;background:#fff;border-left:1px solid #eae4f7;border-top:1px solid #eae4f7;transform:rotate(45deg);border-radius:2px 0 0 0;}
@media(max-width:768px){.sv-colpanel{width:250px;right:auto;left:0;max-height:300px;}}

@media(max-width:1000px){.sv-stats{grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);width:268px;box-shadow:var(--shadow-lg);} .sidebar.mobile-open{transform:translateX(0);}
  .main,.main.collapsed{margin-left:0;} .mobile-toggle{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:9px;}
  .content{padding:12px;}

  .sv-top{flex-wrap:nowrap;gap:8px;}
  .sv-title{flex:1;min-width:0;font-size:14.5px;}
  .sv-pin{width:32px;height:32px;font-size:16px;}

  .sv-stats{gap:8px;}
  .sv-stat{padding:10px;gap:8px;border-left-width:3px;}
  .sv-stat .si{width:30px;height:30px;border-radius:9px;font-size:12px;}
  .sv-stat span.l{font-size:10.5px;}
  .sv-stat b{font-size:14px;}

  .sv-bar{padding:10px;gap:8px;}
  .sv-field,.sv-field select,.sv-field input{width:100%;min-width:0;}
  .sv-right{width:100%;margin-left:0;flex-wrap:nowrap;} .sv-btn{flex:1;justify-content:center;min-width:0;padding:0 8px;}

  /* phone: keep the table as its own scroll panel so the green header row can pin */
  .sv-wrap{max-height:calc(100dvh - 90px);max-height:calc(100vh - 90px);min-height:0;}
  .sv th,.sv td{padding:0 10px;}
  .sv td.p,.sv thead th.p{min-width:150px;max-width:150px;left:52px;}
  .sv td.p .ic{display:none;}
  .sv td.p .nm{white-space:normal;line-height:1.25;font-size:12px;}
  .sv td.p{height:52px;}
  .sv-foot{padding:10px;} .sv-pg{width:100%;justify-content:space-between;}
  .cm-grid{display:block;}

  .topbar{flex-wrap:nowrap;gap:8px;padding:8px 12px;}
  .topbar-left{display:none;}
  .topbar-right{position:fixed;top:0;right:0;bottom:0;width:min(330px,88vw);background:#fff;flex-direction:row;flex-wrap:wrap;align-content:flex-start;align-items:center;justify-content:flex-start;gap:12px;padding:14px 16px calc(24px + env(safe-area-inset-bottom,0px));overflow-y:auto;transform:translateX(106%);transition:transform .28s ease;z-index:1100;box-shadow:-12px 0 40px rgba(60,50,120,.2);}
  .topbar-actions{display:flex;align-items:center;gap:6px;flex-shrink:0;margin-left:auto;}
  .topbar .topbar-search,.topbar #topbarSearch{display:flex !important;}
  body.rbar-open .topbar-right{transform:none;}
  body.rbar-open .topbar{z-index:1100;}
  .topbar-right>*{order:5;flex:0 0 auto;margin:0;}
  .rbar-head{display:flex;align-items:center;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--border);font-weight:800;font-size:15px;gap:12px;}
  .rbar-head>span{margin-right:auto;}
  .rbar-head .profile-wrap{flex:0 0 auto;order:0;}
  .rbar-head .profile-wrap .avatar{display:flex !important;width:34px;height:34px;font-size:13px;border-radius:11px;}
  .topbar-right>.rbar-head{order:0;flex:1 0 100%;}
  .topbar-right>.company-select{order:1;flex:1 0 100%;}
  .topbar-right>.fy-select,.topbar-right>.select-box{order:2;flex:1 0 100%;}
  .topbar-right>.qbtn-group{order:3;flex:1 0 100%;padding:14px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);display:grid;grid-template-columns:1fr 1fr;overflow:visible;flex-wrap:wrap;}
  .topbar-right>.qbtn-group::before{content:"Quick add";grid-column:1/-1;font-size:11.5px;font-weight:700;color:var(--muted);}
  .topbar-right>.qbtn-group .qbtn{height:40px;justify-content:center;flex-shrink:1;}
  .topbar-right>.topbar-right-secondary{order:6;gap:10px;margin-left:0;}
  .topbar-right .company-select,.topbar-right .company-select select,.topbar-right .select-box select{width:100%;max-width:100%;}
  .topbar-right select{height:42px;font-size:13px;}
  .topbar-right .dropdown-panel{position:fixed;left:14px;right:14px;top:72px;width:auto;max-height:70vh;overflow-y:auto;z-index:1300;}
  .topbar-right .rbar-head .profile-wrap .dropdown-panel{top:64px;}
}
@media(max-width:480px){.phone-text{display:none;}.dropdown-panel{right:-10px;min-width:210px;}}
@media(max-width:380px){.sv-stat .si{display:none;} .sv-stat b{font-size:13px;}}
@media print{
  .sidebar,.topbar,.sv-bar,.sv-back,.sv-pin,.sv-stats{display:none!important;}
  .main{margin:0;} .sv-wrap{max-height:none;overflow:visible;}
  .sv tbody tr.pg{display:table-row;} .sv-foot .sv-pg{display:none;}
}
/* ===== Controls drawer ===== */
.hkc-overlay{position:fixed;inset:0;background:rgba(24,28,50,.55);opacity:0;pointer-events:none;transition:opacity .25s;z-index:1400;}
.hkc-overlay.show{opacity:1;pointer-events:auto;}
.hkc-drawer{box-sizing:border-box;position:fixed;top:0;right:0;bottom:0;width:min(340px,88vw);background:#fff;z-index:1500;transform:translateX(100%);visibility:hidden;transition:transform .28s ease,visibility 0s .28s;box-shadow:-12px 0 32px rgba(71,60,151,.18);overflow-y:auto;padding:0 16px 24px;}
.hkc-drawer.show{transform:translateX(0);visibility:visible;transition:transform .28s ease,visibility 0s;}
.hkc-head{display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid #e9e8f4;}
.hkc-title{font-size:17px;font-weight:700;color:#1f1d3d;flex:1;}
.hkc-close{width:40px;height:40px;border-radius:12px;}
.hkc-body{padding-top:16px;}
.hkc-field{margin-bottom:12px;}
.hkc-select{width:100%;height:46px;border:1px solid #e9e8f4;border-radius:12px;padding:0 14px;font:600 14px 'Plus Jakarta Sans',sans-serif;color:#1f1d3d;background:#fff;}
.hkc-label{font-size:12.5px;font-weight:600;color:#6c6f8a;margin:18px 0 8px;padding-top:14px;border-top:1px solid #e9e8f4;}
.hkc-quick{display:grid;grid-template-columns:1fr 1fr;gap:8px;}
.hkc-quick a,.hkc-quick button{display:flex;align-items:center;justify-content:center;gap:6px;width:100%;height:46px;border-radius:12px;background:#f1effb;color:#473c97;font:600 13.5px 'Plus Jakarta Sans',sans-serif;border:none;cursor:pointer;text-decoration:none;}
.hkc-quick a:hover,.hkc-quick button:hover{background:#473c97;color:#fff;}
.hkc-quick i{font-size:11px;}

/* ===== Topbar: approved header look ===== */
.topbar,.ctrl-drawer,.ctrl-overlay,.bnav,.qa-sheet{--primary:#473c97;--primary-dark:#3a3080;--primary-light:#f1effb;--bg:#f7f7fc;--text:#1f1d3d;--muted:#6c6f8a;--border:#e9e8f4;}
.topbar{background:#fff;border-bottom:1px solid #e9e8f4;padding:8px 18px;}
.topbar .icon-btn{width:36px;height:36px;border-radius:10px;border:1px solid #e9e8f4;font-size:14px;color:#473c97;background:#fff;}
.topbar .icon-btn:hover{background:#f1effb;border-color:#e9e8f4;color:#473c97;}
.topbar .ctrl-btn{background:#f1effb;border-color:transparent;}
.topbar .notif-dot{background:#f76600;top:8px;right:9px;width:7px;height:7px;border:1.5px solid #fff;}
.topbar .phone-btn{height:36px;padding:0 12px;border-radius:10px;background:#f1effb;color:#473c97;font-size:13px;font-weight:500;border:none;display:inline-flex;align-items:center;gap:6px;}
.topbar .phone-btn:hover{background:#e9e5fa;color:#3a3080;}
.topbar .phone-btn::after{content:"\f078";font-family:"Font Awesome 6 Free";font-weight:900;font-size:8px;margin-left:2px;opacity:.7;}
.topbar .avatar{width:38px;height:38px;border-radius:10px;font-size:14px;font-weight:700;background:linear-gradient(135deg,#5a4fc0,#3a3080);border:2px solid #f9a24f;color:#fff;}
.topbar .support-btn{height:36px;padding:0 14px;border-radius:10px;background:#3b6fe0;color:#fff;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:7px;border:none;white-space:nowrap;}
.topbar .support-btn:hover{background:#2f59b8;color:#fff;}
/* Controls (sliders) button is visible in the compact mobile header too */
@media(max-width:768px){
  .topbar .rbar-toggle{display:flex;width:38px;height:38px;}
  .topbar .support-btn{height:38px;padding:0 11px;}
  .topbar .support-btn .support-text{display:none;}
}
@media(max-width:480px){
  .topbar .support-btn{height:34px;padding:0 9px;}
}
.dropdown-panel{border-radius:14px;border:1px solid #e9e8f4;box-shadow:0 12px 32px rgba(71,60,151,.15);top:44px;}
@media(max-width:768px){
  .topbar{padding:8px 10px;gap:8px;}
  .topbar .icon-btn{width:38px;height:38px;}
  .topbar .phone-btn{height:38px;padding:0 10px;}
  .topbar .phone-text{display:none;}
  .topbar .avatar{width:40px;height:40px;}
}
@media(max-width:480px){.topbar{padding:8px;}.topbar .icon-btn,.topbar .rbar-toggle{width:34px;height:34px;}.topbar .phone-btn{height:34px;padding:0 8px;}.topbar .avatar{width:36px;height:36px;}}

/* the approved header shows only the icon cluster; hide the old title/company/FY/quick-add row */
.topbar .page-title,.topbar .company-select,.topbar .fy-select,.topbar .qbtn-group{display:none !important;}

/* ===== Sales-Invoice look ===== */
#mainWrap.main{background:radial-gradient(900px 300px at 38% -80px,rgba(110,224,194,.4),transparent 70%),radial-gradient(600px 220px at 82% -60px,rgba(170,150,245,.16),transparent 70%),linear-gradient(180deg,#f2eefb 0%,#f7f5fc 45%,#f6f4fc 100%);min-height:100vh;}
.content.sx{font-family:'Plus Jakarta Sans','Segoe UI',Roboto,Arial,sans-serif;color:#1b1f4f;padding:10px 14px 18px;max-width:none;margin:0;
 --x-navy:#1b1f4f;--x-muted:#6e7399;--x-purple:#6a35c4;--x-border:#e8e4f5;--x-shadow:0 3px 12px rgba(86,60,160,.07);}
.sx .sv-top{gap:10px;margin-bottom:10px;padding-top:4px;flex-wrap:nowrap;}
.sx .sv-back{width:32px;height:32px;border-radius:9px;border:1px solid var(--x-border);color:#6b6890;font-size:12px;}
.sx .sv-back:hover{border-color:#6a35c4;color:#6a35c4;background:#f4effd;}
.sx .sv-head-ic{width:38px;height:38px;border-radius:50%;background:linear-gradient(145deg,#c4f2e3,#e9fbf4);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(14,166,107,.15);}
.sx .sv-head-ic i{font-size:16px;color:#13a870;}
.sx .sv-title{font-size:16px;font-weight:800;color:var(--x-navy);line-height:1.15;letter-spacing:0;}
.sx .sv-title small{font-size:10px;font-weight:600;color:var(--x-muted);text-transform:uppercase;margin-top:2px;letter-spacing:.2px;}
.sx .sv-pin{width:28px;height:28px;font-size:15px;}
.sx .sv-stats{gap:0;margin-bottom:8px;}
.sx .sv-stat{border:none;border-radius:0;box-shadow:none;padding:8px 12px;gap:9px;position:relative;}
.sx .sv-stat::after{content:"";position:absolute;right:0;top:15%;bottom:15%;width:1px;background:#cfc9e6;}
.sx .sv-stat:last-child::after{display:none;}
.sx .sv-stat .si{width:32px;height:32px;border-radius:50%;font-size:13px;}
.sx .sv-stat span.l{font-size:11px;font-weight:700;white-space:nowrap;}
.sx .sv-stat b{font-size:13.5px;font-weight:800;color:var(--x-navy);margin-top:1px;}
.sx .sv-stat:nth-child(1),.sx .sv-stat:nth-child(2){background:linear-gradient(120deg,#e7faf2,#dff5ec);}
.sx .sv-stat:nth-child(3){background:linear-gradient(120deg,#fff4e6,#ffebd3);}
.sx .sv-stat:nth-child(4){background:linear-gradient(120deg,#fdeeee,#fbe4e4);}
.sx .sv-stat:nth-child(1){border-radius:12px 0 0 12px;}.sx .sv-stat:nth-child(4){border-radius:0 12px 12px 0;}
.sx .sv-stat:nth-child(1) .si{background:#ddd0f7;color:var(--x-purple);}.sx .sv-stat:nth-child(1) span.l{color:var(--x-navy);}
.sx .sv-stat:nth-child(2) .si{background:#bdeedb;color:#0b8f64;}.sx .sv-stat:nth-child(2) span.l{color:#0b8f64;}
.sx .sv-stat:nth-child(3) .si{background:#fbd9b0;color:#e8780f;}.sx .sv-stat:nth-child(3) span.l{color:#c76a14;}
.sx .sv-stat:nth-child(4) .si{background:#f8c9c9;color:#e0242f;}.sx .sv-stat:nth-child(4) span.l{color:#e0242f;}
.sx .sv-card{background:none;border:none;box-shadow:none;overflow:visible;}
.sx .sv-bar{background:rgba(255,255,255,.85);border:1px solid var(--x-border);border-radius:12px;padding:7px 8px;gap:8px;margin-bottom:8px;box-shadow:var(--x-shadow);}
.sx .sv-field>i{left:11px;color:var(--x-navy);font-size:11px;}
.sx .sv-field select,.sx .sv-field input{height:32px;border-radius:9px;border:1px solid var(--x-border);font-size:12px;font-weight:600;color:var(--x-navy);padding:0 10px 0 30px;}
.sx .sv-field select{min-width:160px;}.sx .sv-field input{width:240px;}
.sx .sv-field select:focus,.sx .sv-field input:focus{border-color:var(--x-purple);box-shadow:0 0 0 3px rgba(106,53,196,.12);}
.sx .sv-right{gap:8px;}
.sx .sv-btn{height:32px;border-radius:9px;padding:0 13px;font-size:12px;font-weight:700;color:var(--x-navy);border:1px solid var(--x-border);background:#fff;}
.sx .sv-btn:hover{border-color:var(--x-purple);color:var(--x-purple);background:#fff;}
.sx .sv-btn.main{border:none;color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);box-shadow:0 5px 12px rgba(91,47,179,.28);}
.sx .sv-btn.main:hover{filter:brightness(1.07);color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);}
.sx .sv-btn b{background:#fff;color:var(--x-purple);font-size:10px;font-weight:800;min-width:18px;height:18px;border-radius:9px;display:inline-flex;align-items:center;justify-content:center;padding:0 5px;}
.sx .sv-wrap{background:#fff;border:1px solid var(--x-border);border-bottom:none;border-radius:12px 12px 0 0;box-shadow:var(--x-shadow);}
.sx .sv th,.sx .sv td{padding:0 10px;height:40px;font-size:11px;border-bottom:1px solid #eeebf8;}
.sx .sv thead th{height:36px;background:linear-gradient(180deg,#0d817c,#0a706c);color:#fff;font-size:11px;font-weight:700;border-left:none;border-right:none;}
/* keep the green header row pinned while the table body scrolls */
.sx .sv thead tr:first-child th{position:sticky;top:0;z-index:6;}
.sx .sv thead tr:first-child th.sn{z-index:10;}
.sx .sv td{border-right:none;}
.sx .sv thead th:hover{background:linear-gradient(180deg,#0f8c86,#0a7773);}
.sx .sv thead th i.s{color:#fff;}.sx .sv thead th.asc i.s,.sx .sv thead th.desc i.s{color:#fff;}
.sx .sv td{font-weight:600;color:var(--x-navy);}
.sx .sv td.m{color:var(--x-muted);}
.sx .sv tbody tr:nth-child(even) td{background:#fff;}
.sx .sv tbody tr:hover td{background:#f8f6fe!important;}
.sx .sv td.p,.sx .sv thead th.p{min-width:240px;box-shadow:none;}
.sx .sv td.sn,.sv td.sn{
  position:sticky;left:0;z-index:2;width:86px;min-width:86px;max-width:86px;
  padding:0 6px;text-align:center;color:#8f8bb0;font-weight:700;
  font-variant-numeric:tabular-nums;background:#fff;box-shadow:none;
}
/* header cell must sit above every body cell (incl. sticky td.sn) */
.sx .sv thead th.sn,.sv thead th.sn{
  position:sticky;left:0;top:0;z-index:10;width:86px;min-width:86px;max-width:86px;
  padding:0 6px;text-align:center;font-weight:700;box-shadow:none;
  background:linear-gradient(180deg,#0d817c,#0a706c);color:#fff;
}
.sx .sv tbody tr:hover td.sn{background:#f8f6fe;}
.sx .sv tfoot td.sn{background:#f1fbf8;}
.sv td.p,.sv thead th.p{left:86px;}
.sv td.sn,.sv thead th.sn{box-shadow:none;}
.sx .sv thead th.p{box-shadow:none;}
.sx .sv tr.exp td.sn{box-shadow:inset 3px 0 0 #e0242f;}.sx .sv tr.soon td.sn{box-shadow:inset 3px 0 0 #f58a3c;}
.sx .nm{gap:8px;}.sx .nm small{font-size:10px;color:var(--x-muted);}
.sx .ic{width:24px;height:24px;border-radius:7px;font-size:10px;background:#efe8fc;color:var(--x-purple);}
.sx .bt{background:#efe8fc;color:var(--x-purple);border-radius:999px;padding:2px 9px;font-size:10px;font-weight:800;}
.sx .chip{padding:3px 9px;font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:.3px;gap:5px;}
.sx .chip::before{width:5px;height:5px;}
.sx .chip.Expired{background:#fde7e9;color:#e0242f;}.sx .chip.Fresh{background:#e3f7ee;color:#0b8f64;}
.sx .sv td.vl{color:var(--x-navy);font-weight:800;}
.sx .sv tfoot td{background:#f1fbf8;color:#0a706c;font-weight:800;border-top:2px solid #bfe7de;height:40px;}
.sx .sv tfoot td.p{background:#f1fbf8;}
.sx .sv-foot{background:#fff;border:1px solid var(--x-border);border-top:1px solid #eeebf8;border-radius:0 0 12px 12px;box-shadow:var(--x-shadow);padding:8px 12px;font-size:11px;font-weight:600;color:var(--x-muted);}
.sx .sv-pg label{font-weight:700;color:var(--x-navy);}
.sx .sv-pg select{height:28px;border-radius:8px;font-size:11.5px;border:1px solid var(--x-border);color:var(--x-navy);}
.sx .pg-btns button{min-width:28px;height:28px;border-radius:8px;font-size:11.5px;border:1px solid var(--x-border);color:var(--x-navy);}
.sx .pg-btns button:hover:not(:disabled){background:#f4effd;color:var(--x-purple);border-color:#d9ccf5;}
.sx .pg-btns button.on{background:linear-gradient(135deg,#7a49d6,#5427a8);border-color:transparent;color:#fff;}
@media(max-width:1000px){.sx .sv-stats{gap:8px}.sx .sv-stat{border-radius:12px!important}.sx .sv-stat::after{display:none}}
@media(max-width:768px){
 .content.sx{padding:8px 10px 90px;}
 .sx .sv-title{font-size:15px;}.sx .sv-head-ic{width:34px;height:34px;}
 .sx .sv-stat{padding:8px 10px;}
 .sx .sv-field select,.sx .sv-field input{width:100%;min-width:0;}
}
.sx .sv-right{flex-wrap:nowrap;}
.sx .sv-btn{white-space:nowrap;}
.sx .sv-btn.main{margin-left:0;flex:0 0 auto;max-width:none;}
@media(max-width:768px){.sx .sv-btn.main{flex:1 1 0;}}

.sx .sv-right{flex-wrap:nowrap;}
.sx .sv-btn{white-space:nowrap;}
.sx .sv-btn.main{margin-left:0;flex:0 0 auto;max-width:none;}
@media(max-width:768px){.sx .sv-btn.main{flex:1 1 0;}}
.sx .chip.Soon{background:#fff1de;color:#c76a14;}
.sx .sv td.sa{color:#0b8f64;font-weight:800;}
.sx .sv td.dt.exp{color:#e0242f;font-weight:800;}.sx .sv td.dt.soon{color:#e8780f;font-weight:800;}
.sx .dl.neg{color:#e0242f;}.sx .dl.soon{color:#e8780f;}
.sx .sv-note b{font-weight:800;}
@media(max-width:768px){
 .sx .sv td.p,.sx .sv thead th.p{min-width:124px;max-width:124px;width:124px;}
.sx .sv td.sn,.sx .sv thead th.sn,.sv td.sn,.sv thead th.sn{width:52px;min-width:52px;max-width:52px;font-size:10px;}
 .sx .sv td.p,.sx .sv thead th.p{left:52px;}
 .sx .sv td.p .nm{white-space:normal;line-height:1.25;word-break:break-word;font-size:11px;}
 .sx .sv td.p .ic,.sx .sv td.p .nm small{display:none;}
 .sx .sv th,.sx .sv td{padding:0 8px;}
}
.cm-b{font-family:'Plus Jakarta Sans','Segoe UI',Roboto,Arial,sans-serif;}
.cm-b label{font-size:13px;color:#2b2550;}
.cm-b input{accent-color:#5b2bb0;}
/* phone: the sticky 52px serial column can't fit "Serial Number" */
@media(max-width:768px){
  .sv thead th.sn{font-size:0!important;overflow:hidden;padding:0 4px;}
  .sv thead th.sn::after{content:"S.No";font-size:9px;font-weight:700;letter-spacing:0;white-space:nowrap;}
}
/* per-column search row — deliberately plain so it blends into the header */
.sx .sv thead tr.sr th{background:#fff;height:34px;padding:0 10px;border-bottom:1px solid #e8e4f5;cursor:default;position:sticky;top:36px;z-index:4;}
.sx .sv thead tr.sr .cs{width:100%;min-width:60px;height:24px;border:none;border-bottom:1px solid #e3ddf3;border-radius:0;background:transparent;padding:0 2px;font:500 11px 'Plus Jakarta Sans',sans-serif;color:#1b1f4f;box-shadow:none;outline:none;}
.sx .sv thead tr.sr .cs::placeholder{color:#b6b1cc;font-weight:500;}
.sx .sv thead tr.sr .cs:focus{border-bottom-color:#6a35c4;}
.sx .sv thead tr.sr th.sn{background:#fff;left:0;top:36px;z-index:9;}
.sx .sv thead tr.sr th.r .cs{text-align:right;}
@media(max-width:768px){
  .sx .sv thead tr.sr th{padding:0 6px;height:30px;}
  .sx .sv thead tr.sr .cs{font-size:10px;}
}
</style>
</head>
<body>
<div class="overlay-bg" id="overlayBg"></div>
<div class="app">

<?php include 'components/company_insider_sidebar.php'; ?>

<div class="main" id="mainWrap">

  <?php include 'components/company_insider_header.php'; ?>

  <div class="content sx">

    <div class="sv-top">
      <a class="sv-back" href="reports.php" aria-label="Back to reports"><i class="fa-solid fa-chevron-left"></i></a>
      <div class="sv-head-ic"><i class="fa-solid fa-book-open"></i></div>
      <div class="sv-title">Day Book<small><?php echo htmlspecialchars($company_name); ?> &nbsp;•&nbsp; As on <?php echo date('d M Y'); ?></small></div>
      <button type="button" class="sv-pin" id="svPin" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-star"></i></button>
    </div>

      <div class="sv-bar">
        <div class="sv-field"><i class="fa-solid fa-calendar-days"></i>
          <select id="svRange" aria-label="Period">
            <option value="all">All Dates</option>
            <option value="today">Today</option>
            <option value="week">Last 7 Days</option>
            <option value="month">This Month</option>
            <option value="quarter">Last 3 Months</option>
            <option value="year">This Year</option>
          </select></div>
        <div class="sv-field"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="svQ" placeholder="Search party, voucher no. or narration" autocomplete="off" aria-label="Search"></div>
        <div class="sv-field"><i class="fa-solid fa-file-invoice"></i>
          <select id="svType" aria-label="Voucher type"><option value="">All vouchers</option>
            <?php foreach(array_values(array_unique(array_column($rows,'vtype'))) as $vt): ?><option><?php echo htmlspecialchars($vt); ?></option><?php endforeach; ?></select></div>
        <div class="sv-right">
          <div class="sv-colwrap">
          <button type="button" class="sv-btn main" id="svCols" aria-expanded="false" aria-controls="cmPanel"><i class="fa-solid fa-table-columns"></i> Columns <b id="svColN">0</b></button>
          <div class="sv-colpanel" id="cmPanel">
            <div class="cm-h"><b id="cmT">Show / Hide Columns</b></div>
            <div class="cm-b">
              <?php foreach($cols as $c): ?><label><input type="checkbox" data-ck="<?php echo $c[0]; ?>"> <span><?php echo $c[1]; ?></span></label><?php endforeach; ?>
            </div>
            <span class="cm-caret" aria-hidden="true"></span>
          </div>
          </div>
          <button type="button" class="sv-btn" id="svExcel"><i class="fa-solid fa-file-excel"></i> Excel</button>
          <button type="button" class="sv-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
        </div>
      </div>

    <div class="sv-stats">
      <div class="sv-stat" style="--c:#3b78e7"><span class="si"><i class="fa-solid fa-receipt"></i></span><div><span class="l">Vouchers shown</span><b id="stN">0</b></div></div>
      <div class="sv-stat" style="--c:#6d5bd0"><span class="si"><i class="fa-solid fa-arrow-down-long"></i></span><div><span class="l">Total Debit</span><b id="stD">&#8377;0.00</b></div></div>
      <div class="sv-stat" style="--c:#12945a"><span class="si"><i class="fa-solid fa-arrow-up-long"></i></span><div><span class="l">Total Credit</span><b id="stC">&#8377;0.00</b></div></div>
      <div class="sv-stat" style="--c:#12945a"><span class="si"><i class="fa-solid fa-scale-balanced"></i></span><div><span class="l">Total</span><b id="stB">&#8377;0.00</b></div></div>
    </div>

    <div class="sv-card">

      <div class="sv-wrap">
        <table class="sv" id="svTable">
          <thead><tr>
            <th class="sn">Serial Number</th>
            <?php foreach($cols as $c): ?><th data-k="<?php echo $c[0]; ?>" class="<?php echo $c[2]==='n'?'r':''; ?>"><?php echo $c[1]; ?> <i class="fa-solid fa-sort s"></i></th><?php endforeach; ?>
          </tr>
          </thead>
          <tbody id="svBody">
            <?php foreach($rows as $r): $sc=((float)$r['debit'])<0?'exp':(((float)$r['credit'])>0?'soon':''); ?>
            <tr class="<?php echo $sc; ?>" data-date="<?php echo $r['date']; ?>" data-vtype="<?php echo htmlspecialchars($r['vtype']); ?>" data-s="<?php echo htmlspecialchars(strtolower($r['date'].' '.$r['party'].' '.$r['vtype'].' '.$r['vno'].' '.$r['narration'].' '.$r['created'])); ?>">
              <td class="sn"></td>
              <?php foreach($cols as $c): $k=$c[0]; $v=$r[$k]; $cls=$c[2]==='n'?'r':'m'; $out=htmlspecialchars($v);
                if($k==='date'){ $cls=''; $out=date('d-m-Y',strtotime($v)); }
                elseif($k==='party'){ $cls=''; $out='<span class="pt">'.htmlspecialchars($v).'</span>'; }
                elseif($k==='vtype'){ $cls=''; $out='<span class="vt '.($v==='Sale Return'?'ret':(strtolower($v)==='purchase'?'pur':'')).'">'.htmlspecialchars($v).'</span>'; }
                elseif($k==='vno'){ $cls=''; $out='<span class="vn">'.htmlspecialchars($v).'</span>'; }
                elseif($k==='debit'){ $cls='r amt'.(((float)$v)<0?' neg':''); $out=amt($v); }
                elseif($k==='credit'){ $cls='r amt'.(((float)$v)>0?' pos':''); $out=amt($v); }
                elseif($k==='narration'){ $cls='narr'; $out=htmlspecialchars($v); }
                elseif($k==='created'){ $cls='cb'; $out=htmlspecialchars($v); } ?>
              <td data-k="<?php echo $k; ?>" data-v="<?php echo htmlspecialchars($v); ?>" class="<?php echo $cls; ?>"><?php echo $out; ?></td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot><tr><td class="sn"></td>
            <?php foreach($cols as $c): $k=$c[0]; ?>
            <td data-k="<?php echo $k; ?>" class="<?php echo $c[2]==='n'?'r':''; ?>"><?php
              if($k==='party') echo 'Total';
              elseif($k==='debit') echo amt($totalDebit);
              elseif($k==='credit') echo amt($totalCredit);
            ?></td>
            <?php endforeach; ?></tr></tfoot>
        </table>
        <div class="sv-empty" id="svEmpty"><div class="ei"><i class="fa-solid fa-book-open"></i></div><b>There are no records to display</b><span>No voucher matches your search or filters.</span></div>
      </div>

      <div class="sv-foot">
        <span id="svCount"></span>
        <div class="sv-pg">
          <label>Rows per page
            <select id="svPer" aria-label="Rows per page">
              <option value="25">25</option>
              <option value="50">50</option>
              <option value="100">100</option>
              <option value="all">All</option>
            </select>
          </label>
          <div class="pg-btns" id="svPager"></div>
        </div>
        <span class="sv-note">Newest voucher first. <b>Sale Return</b> amounts appear in red. Click a heading to sort.</span>
      </div>
    </div>
  </div>
</div>
</div>

      </div>
    </div>
  </div>
</div>
</div>

<script>
function $(id){return document.getElementById(id);}
var DEFAULT_HIDDEN=<?php echo json_encode($defaultHidden); ?>;

/* Sidebar / dropdowns */
document.querySelectorAll('.toggle-sub').forEach(function(link){
  link.addEventListener('click',function(e){ e.stopPropagation();
    var item=link.closest('.menu-item'), open=item.classList.contains('open');
    item.parentElement.querySelectorAll(':scope > .menu-item.open').forEach(function(s){ if(s!==item) s.classList.remove('open'); });
    item.classList.toggle('open',!open); });
});
var sidebar=$('sidebar'), mainWrap=$('mainWrap'), overlay=$('overlayBg');
if($('collapseBtn')) $('collapseBtn').addEventListener('click',function(){ sidebar.classList.toggle('collapsed'); mainWrap.classList.toggle('collapsed'); });
if($('mobileToggle')) $('mobileToggle').addEventListener('click',function(){ sidebar.classList.add('mobile-open'); overlay.classList.add('show'); });
overlay.addEventListener('click',function(){ if(sidebar) sidebar.classList.remove('mobile-open'); overlay.classList.remove('show'); });
function dd(b,p){ var btn=$(b), panel=$(p); if(!btn||!panel) return;
  btn.addEventListener('click',function(e){ e.stopPropagation();
    document.querySelectorAll('.dropdown-panel.show').forEach(function(x){ if(x!==panel) x.classList.remove('show'); });
    panel.classList.toggle('show'); }); }
dd('notifBtn','notifPanel'); dd('phoneBtn','phonePanel'); dd('profileBtn','profilePanel');
document.addEventListener('click',function(){ document.querySelectorAll('.dropdown-panel.show').forEach(function(p){ p.classList.remove('show'); }); });

/* ---------- Header layout (same as dashboard) ---------- */
(function(){
  var topbar=document.querySelector('.topbar'); if(!topbar) return;
  var left=topbar.querySelector('.topbar-left'), right=topbar.querySelector('.topbar-right');
  var CONT='.topbar,.topbar-left,.topbar-right,.topbar-right-secondary';
  function tag(el,name){
    if(!el) return;
    while(el.parentElement && !el.parentElement.matches(CONT)) el=el.parentElement;
    if(el.parentElement) el.setAttribute('data-slot',name);
  }
  function wrap(el,sel){ return el ? (el.closest(sel)||el) : null; }
  if(left){
    tag(left.querySelector('.page-title'),'title');
    var cs=left.querySelector('.company-select')||(left.querySelector('select')?left.querySelector('select').parentElement:null);
    if(cs&&cs!==left) tag(cs,'company');
  }
  tag(wrap($('notifBtn'),'.notif-wrap'),'bell');
  tag(wrap($('phoneBtn'),'.phone-wrap'),'phone');
  tag(wrap($('profileBtn')||topbar.querySelector('.avatar'),'.profile-wrap'),'profile');
  if(right){
    tag($('eyeToggle'),'eye');
    tag(right.querySelector('.fy-select,.select-box'),'fy');
    tag(right.querySelector('.qbtn-group'),'qbar');
  }
  var br=document.createElement('div'); br.className='topbar-break'; topbar.appendChild(br);

  /* search, support and controls buttons for the approved header */
  if(right){
    /* the header may already ship a search icon — reuse it, otherwise add exactly one next to the eye */
    var ts=right.querySelector('[class*="fa-magnifying"],[class*="fa-search"]');
    if(ts) ts=ts.closest('.icon-btn,.topbar-search')||ts;
    if(!ts){
      ts=document.createElement('button');
      ts.type='button'; ts.className='icon-btn topbar-search'; ts.id='topbarSearch';
      ts.setAttribute('aria-label','Search'); ts.title='Search';
      ts.innerHTML='<i class="fa-solid fa-magnifying-glass"></i>';
      var eyeEl=$('eyeToggle');
      if(eyeEl&&eyeEl.parentElement) eyeEl.parentElement.insertBefore(ts,eyeEl.nextSibling);
      else right.appendChild(ts);
    }
    ts.addEventListener('click',function(){
      var q=document.getElementById('svQ');
      if(q){ q.focus(); if(q.scrollIntoView) q.scrollIntoView({block:'center',behavior:'smooth'}); }
    });
    tag(ts,'tbsearch');
  }

  if(right){
    var sp=document.createElement('a');
    sp.id='supportBtn'; sp.className='support-btn'; sp.href='support_ticket.php';
    sp.title='Support'; sp.setAttribute('aria-label','Support');
    sp.innerHTML='<i class="fa-solid fa-headset"></i><span class="support-text">Support</span>';
    right.appendChild(sp); tag(sp,'support');

    var cb=document.createElement('button');
    cb.type='button'; cb.className='icon-btn ctrl-btn'; cb.id='ctrlBtn';
    cb.setAttribute('aria-label','Open controls'); cb.setAttribute('aria-haspopup','dialog'); cb.title='Controls';
    cb.innerHTML='<i class="fa-solid fa-sliders"></i>';
    var ov2=document.createElement('div'); ov2.className='hkc-overlay'; ov2.id='hkcOverlay';
    var dr2=document.createElement('aside'); dr2.className='hkc-drawer'; dr2.id='hkcDrawer';
    dr2.setAttribute('aria-hidden','true');
    dr2.innerHTML=
      '<div class="hkc-head"><span class="hkc-title">Controls</span>'+
      '<button type="button" class="icon-btn hkc-close" id="hkcClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>'+
      '<div class="hkc-body"><div class="hkc-field" id="hkcCo"></div>'+
      '<div class="hkc-label">Shortcuts</div><div class="hkc-quick" id="hkcQuick"></div></div>';
    document.body.appendChild(ov2); document.body.appendChild(dr2);

    var co=document.querySelector('.company-select select');
    if(co){
      var c2=document.createElement('select');
      c2.className='hkc-select';
      [].forEach.call(co.options,function(o){ var op=document.createElement('option'); op.textContent=o.text; op.selected=o.selected; c2.appendChild(op); });
      document.getElementById('hkcCo').appendChild(c2);
    }
    var quick=document.getElementById('hkcQuick');
    [['sales_invoice.php','fa-file-invoice-dollar','Sales'],
     ['purchase_invoice.php','fa-cart-shopping','Purchase'],
     ['add_gst_journal_entry.php','fa-book','GST Journal'],
     ['reports.php','fa-chart-column','Reports'],
     ['support_ticket.php','fa-headset','Support']].forEach(function(q){
      var a=document.createElement('a'); a.href=q[0];
      a.innerHTML='<i class="fa-solid '+q[1]+'"></i> '+q[2];
      quick.appendChild(a);
    });
    var pr=document.createElement('button'); pr.type='button';
    pr.innerHTML='<i class="fa-solid fa-print"></i> Print';
    pr.addEventListener('click',function(){ closeC(); window.print(); });
    quick.appendChild(pr);

    function openC(){ ov2.classList.add('show'); dr2.classList.add('show'); dr2.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; }
    function closeC(){ ov2.classList.remove('show'); dr2.classList.remove('show'); dr2.setAttribute('aria-hidden','true'); document.body.style.overflow=''; }
    cb.addEventListener('click',openC);
    document.getElementById('hkcClose').addEventListener('click',closeC);
    ov2.addEventListener('click',closeC);
    document.addEventListener('keydown',function(e){ if(e.key==='Escape') closeC(); });
    right.appendChild(cb); tag(cb,'ctrl');
  }
})();

/* Mobile right drawer */
(function(){
  var topbar=document.querySelector('.topbar'), right=document.querySelector('.topbar-right'), left=document.querySelector('.topbar-left');
  if(!topbar||!right) return;
  

  var head=document.createElement('div'); head.className='rbar-head'; head.innerHTML='<span>Controls</span><button type="button" class="icon-btn" id="rbarClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>';
  right.insertBefore(head,right.firstChild);
  function openR(){ document.body.classList.add('rbar-open'); overlay.classList.add('show'); }
  function closeR(){ document.body.classList.remove('rbar-open'); if(!(sidebar&&sidebar.classList.contains('mobile-open'))) overlay.classList.remove('show'); }
  
  $('rbarClose').addEventListener('click',closeR);
  overlay.addEventListener('click',closeR);
  var cs=left?(left.querySelector('.company-select')||(left.querySelector('select')?left.querySelector('select').parentElement:null)):null;
  var mark=cs?document.createComment('company'):null;
  if(cs&&cs!==left){ cs.parentNode.insertBefore(mark,cs); }
  var mq=window.matchMedia('(max-width:768px)');
  function place(){
    if(!cs||cs===left) return;
    if(mq.matches){ right.insertBefore(cs,head.nextSibling); }
    else { mark.parentNode.insertBefore(cs,mark.nextSibling); closeR(); }
  }
  place(); mq.addEventListener('change',place);
})();



/* Mobile: eye / search / bell / call stay beside the title */
(function(){
  var topbar=document.querySelector('.topbar'), right=document.querySelector('.topbar-right'); if(!topbar||!right) return;
  var secs=right.querySelector('.topbar-right-secondary');
  function top(el){ while(el&&el.parentNode&&el.parentNode!==right&&el.parentNode!==secs) el=el.parentNode; return el&&el.parentNode?el:null; }
  var ic=right.querySelector('[class*="fa-search"],[class*="fa-magnifying"]');
  var list=[ $('eyeToggle')?top($('eyeToggle')):null,
             ic?top(ic):null,
             $('notifBtn')?($('notifBtn').closest('.notif-wrap')||top($('notifBtn'))):null,
             $('supportBtn')?top($('supportBtn')):null,
             $('phoneBtn')?($('phoneBtn').closest('.phone-wrap')||top($('phoneBtn'))):null,
             $('profileBtn')?($('profileBtn').closest('.profile-wrap')||top($('profileBtn'))):null,
             $('ctrlBtn')?top($('ctrlBtn')):null ].filter(Boolean);
  var box=document.createElement('div'); box.className='topbar-actions';
  var tg=$('rbarToggle'); topbar.insertBefore(box,tg||null);
  var marks=list.map(function(el){ var m=document.createComment('a'); el.parentNode.insertBefore(m,el); return m; });
  var mq=window.matchMedia('(max-width:768px)');
  function place(){
    list.forEach(function(el,i){
      if(mq.matches) box.appendChild(el);
      else marks[i].parentNode.insertBefore(el,marks[i].nextSibling);
    });
  }
  place(); mq.addEventListener('change',place);
})();

/* ---------- Table logic ---------- */
(function(){
  var T=$('svTable'), body=$('svBody'), KEY='hk_daybook_cols1';
  var ALLK=[].map.call(T.querySelectorAll('thead tr:first-child [data-k]'),function(t){return t.dataset.k;}), vis;
  try{ vis=JSON.parse(localStorage.getItem(KEY)); }catch(e){}
  if(!Array.isArray(vis)) vis=ALLK.slice();
  vis=vis.filter(function(k){return ALLK.indexOf(k)>-1;});
  function money(v){ return '\u20B9'+Math.abs(v).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2}); }

  /* ---- Pagination ---- */
  var per=25, page=1, PER_KEY='hk_daybook_per';
  try{ var sp=localStorage.getItem(PER_KEY); if(sp) per=(sp==='all')?0:(parseInt(sp,10)||25); }catch(e){}
  $('svPer').value=per?String(per):'all';

  function paginate(){
    var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');});
    var total=rows.length, pages=per?Math.max(1,Math.ceil(total/per)):1;
    if(page>pages) page=pages;
    var s=per?(page-1)*per:0, e=per?Math.min(s+per,total):total;
    [].forEach.call(body.rows,function(r){ r.classList.remove('pg'); });
    rows.forEach(function(r,i){
      r.classList.toggle('pg',i<s||i>=e);
      var sn=r.querySelector('td.sn');
      if(sn) sn.textContent = (i>=s && i<e) ? (i+1) : '';
    });
    $('svCount').textContent=total?('Showing '+(s+1)+'\u2013'+e+' of '+total+' vouchers'):('Showing 0 of '+body.rows.length+' vouchers');

    var P=$('svPager'); P.innerHTML='';
    if(pages<=1) return;
    function btn(label,p,dis,on){ var b=document.createElement('button'); b.type='button'; b.innerHTML=label; b.disabled=!!dis;
      if(on) b.className='on'; b.addEventListener('click',function(){ page=p; paginate(); T.parentNode.scrollTop=0; }); P.appendChild(b); }
    btn('<i class="fa-solid fa-chevron-left"></i>',page-1,page===1);
    var a=Math.max(1,page-2), z=Math.min(pages,a+4); a=Math.max(1,z-4);
    if(a>1){ btn('1',1); if(a>2) btn('\u2026',a-1); }
    for(var i=a;i<=z;i++) btn(String(i),i,false,i===page);
    if(z<pages){ if(z<pages-1) btn('\u2026',z+1); btn(String(pages),pages); }
    btn('<i class="fa-solid fa-chevron-right"></i>',page+1,page===pages);
  }
  $('svPer').addEventListener('change',function(){
    per=this.value==='all'?0:parseInt(this.value,10); page=1;
    try{ localStorage.setItem(PER_KEY,this.value); }catch(e){} paginate(); });

  function applyCols(){
    T.querySelectorAll('[data-k]').forEach(function(el){ el.style.display=vis.indexOf(el.dataset.k)>-1?'':'none'; });
    document.querySelectorAll('[data-ck]').forEach(function(c){ c.checked=vis.indexOf(c.dataset.ck)>-1; });
    $('svColN').textContent=vis.length+1;
    try{ localStorage.setItem(KEY,JSON.stringify(vis)); }catch(e){}
  }

  /* stats + footer totals for ALL filtered rows (not just current page) */
  function recalc(){
    var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');}), d=0, c=0;
    rows.forEach(function(r){
      d+=parseFloat(r.querySelector('td[data-k="debit"]').dataset.v)||0;
      c+=parseFloat(r.querySelector('td[data-k="credit"]').dataset.v)||0; });
    $('stN').textContent=rows.length;
    $('stD').textContent=money(d);
    $('stC').textContent=money(c);
    var net=d-c;
    $('stB').textContent=(net<0?'-':'')+money(net);
    var fd=T.querySelector('tfoot td[data-k="debit"]'), fc=T.querySelector('tfoot td[data-k="credit"]');
    if(fd) fd.innerHTML=document.querySelector('td[data-k="debit"]')?'':fd.innerHTML;
    if(fd) fd.innerHTML=(d<0?'-':'')+money(d);
    if(fc) fc.innerHTML=money(c);
    $('svEmpty').classList.toggle('show',rows.length===0);
    paginate();
  }

  /* period range */
  function inRange(dstr,range){
    if(range==='all') return true;
    var d=new Date(dstr+'T00:00:00'), now=new Date(); now.setHours(23,59,59,999);
    if(range==='today'){ var t=new Date(); t.setHours(0,0,0,0); return d>=t; }
    if(range==='week'){ var w=new Date(now); w.setDate(w.getDate()-6); w.setHours(0,0,0,0); return d>=w&&d<=now; }
    if(range==='month'){ return d.getMonth()===now.getMonth()&&d.getFullYear()===now.getFullYear(); }
    if(range==='quarter'){ var q=new Date(now); q.setMonth(q.getMonth()-3); q.setHours(0,0,0,0); return d>=q&&d<=now; }
    if(range==='year'){ return d.getFullYear()===now.getFullYear(); }
    return true;
  }

  function filter(){
    var q=$('svQ').value.trim().toLowerCase(), ty=$('svType').value, rg=$('svRange').value;
    var cols=[].map.call(document.querySelectorAll('.cs'),function(inp){
      return {k:inp.dataset.fk, v:inp.value.trim().toLowerCase()}; }).filter(function(c){return c.v;});
    function cellVal(r,k){
      if(k==='date') return r.dataset.date;
      var td=r.querySelector('td[data-k="'+k+'"]');
      return td?String(td.dataset.v||'').toLowerCase():'';
    }
    [].forEach.call(body.rows,function(r){
      var hide=(q&&r.dataset.s.indexOf(q)<0)||(ty&&r.dataset.vtype!==ty)||!inRange(r.dataset.date,rg);
      for(var i=0;!hide&&i<cols.length;i++){ if(cellVal(r,cols[i].k).indexOf(cols[i].v)<0) hide=true; }
      r.classList.toggle('hide',!!hide); });
    page=1; recalc();
  }
  $('svQ').addEventListener('input',filter); $('svType').addEventListener('change',filter); $('svRange').addEventListener('change',filter);
  document.querySelectorAll('.cs').forEach(function(inp){ inp.addEventListener('input',filter); });
  /* keep a column's search box in sync with the Columns toggle */
  document.querySelectorAll('.cs').forEach(function(inp){ inp.addEventListener('click',function(e){ e.stopPropagation(); }); });

  /* sort */
  var sk=null, dir=1;
  T.querySelectorAll('thead th').forEach(function(th){
    th.addEventListener('click',function(){
      if(!th.dataset.k || th.closest('tr.sr')) return;
      var k=th.dataset.k; dir=(sk===k)?-dir:1; sk=k;
      T.querySelectorAll('thead th').forEach(function(x){ x.classList.remove('asc','desc'); });
      th.classList.add(dir>0?'asc':'desc');
      var rows=[].slice.call(body.rows);
      rows.sort(function(a,b){
        var x=a.querySelector('td[data-k="'+k+'"]').dataset.v, y=b.querySelector('td[data-k="'+k+'"]').dataset.v;
        if(k==='debit'||k==='credit') return (parseFloat(x)-parseFloat(y))*dir;
        if(k==='date') return (new Date(x)-new Date(y))*dir;
        return x.localeCompare(y,undefined,{numeric:true})*dir; });
      rows.forEach(function(r){ body.appendChild(r); });
      page=1; paginate(); });
  });

  /* columns dropdown */
  var colPanel=$('cmPanel'), colBtn=$('svCols'), colWrap=colBtn.parentNode;
  function closeM(){ colPanel.classList.remove('show'); colBtn.setAttribute('aria-expanded','false'); }
  colBtn.addEventListener('click',function(e){ e.stopPropagation();
    var open=colPanel.classList.toggle('show');
    colBtn.setAttribute('aria-expanded',open?'true':'false'); });
  colPanel.addEventListener('click',function(e){ e.stopPropagation(); });
  document.addEventListener('click',function(e){ if(!colWrap.contains(e.target)) closeM(); });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape') closeM(); });
  function setVis(fn){ vis=ALLK.filter(fn); applyCols(); }
  document.querySelectorAll('[data-ck]').forEach(function(c){ c.addEventListener('change',function(){
    setVis(function(k){ return k===c.dataset.ck?c.checked:vis.indexOf(k)>-1; }); }); });

  /* Excel (CSV): visible columns, all filtered rows (not only current page) */
  $('svExcel').addEventListener('click',function(){
    var heads=['#'], keys=[];
    T.querySelectorAll('thead tr:first-child [data-k]').forEach(function(th){ if(vis.indexOf(th.dataset.k)>-1){ keys.push(th.dataset.k); heads.push(th.textContent.trim()); } });
    var out=[heads], n=0;
    [].forEach.call(body.rows,function(r){ if(r.classList.contains('hide')) return;
      var row=[String(++n)]; keys.forEach(function(k){ row.push(r.querySelector('td[data-k="'+k+'"]').dataset.v); }); out.push(row); });
    var csv=out.map(function(r){ return r.map(function(c){ return '"'+String(c).replace(/"/g,'""')+'"'; }).join(','); }).join('\r\n');
    var a=document.createElement('a'); a.href=URL.createObjectURL(new Blob(['\ufeff'+csv],{type:'text/csv'})); a.download='daybook-report.csv'; a.click(); });

  /* Pin (shared with Reports page) */
  var FAV='hk_rep_fav', ID='daybook-report', pin=$('svPin');
  function lf(){ try{ var v=JSON.parse(localStorage.getItem(FAV)||'[]'); return Array.isArray(v)?v:[]; }catch(e){ return []; } }
  function paint(){ var on=lf().indexOf(ID)>-1; pin.classList.toggle('on',on); pin.firstElementChild.className=on?'fa-solid fa-star':'fa-regular fa-star'; }
  pin.addEventListener('click',function(){ var f=lf(), i=f.indexOf(ID); if(i>-1) f.splice(i,1); else f.unshift(ID);
    try{ localStorage.setItem(FAV,JSON.stringify(f)); }catch(e){} paint(); });

  paint(); applyCols(); filter();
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