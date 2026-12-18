<?php
$company_name = "OM RUBBER AGENCY";
$phone = "+91 9978478401";
$active_page = "reports";
$page_title = "Batch/Lot Wise Stock";

/* ---------------- Columns: [key, label, modal group, type] (table order) ---------------- */
$cols = [
  ['unit','Unit','Item Details','t'], ['batch','Batch/Lot no.','Batch Details','t'],
  ['sq','Stock Qty','Quantity','n'], ['rq','Reserved Qty','Quantity','n'], ['saq','Saleable Qty','Quantity','n'],
  ['mfg','Mfg. Date','Batch Details','d'], ['exp','Exp. Date','Batch Details','d'],
  ['mrp','MRP','Pricing','n'], ['omrp','Old MRP','Pricing','n'], ['rate','Rate','Pricing','n'], ['value','Value','Pricing','n'],
  /* optional extras (hidden by default) */
  ['code','Item Code','Item Details','t'], ['cat','Category','Item Details','t'],
  ['days','Days to Expiry','Batch Details','n'], ['status','Expiry Status','Batch Details','s'],
];
$modalGroups = ['Item Details'=>'#7d7898','Batch Details'=>'#3b78e7','Quantity'=>'#12945a','Pricing'=>'#f58a3c'];
$defaultHidden = ['code','cat','days','status'];

/* ---------------- FAKE DATA (replace with DB query later) ----------------
   Proti row: name, code, cat, unit, batch, sq (stock), rq (reserved), mfg (Y-m-d), exp (Y-m-d) */
$catalog = [
 ['Natural Rubber Sheet 2mm','RB001','Sheets','Kg',730],['Neoprene Sheet 3mm','RB003','Sheets','Kg',900],
 ['EPDM Sheet 4mm','RB004','Sheets','Kg',1000],['Silicone Rubber Sheet 2mm','RB005','Sheets','Kg',1095],
 ['Nitrile Rubber Sheet 3mm','RB006','Sheets','Kg',730],['Foam Rubber Sheet 10mm','RB007','Sheets','Sqm',540],
 ['Rubber Gasket 100mm','RB010','Gaskets','Pcs',900],['O-Ring 20mm (Box of 100)','RB011','Seals','Box',1095],
 ['O-Ring 35mm (Box of 100)','RB012','Seals','Box',1095],['Oil Seal 25x40','RB013','Seals','Pcs',1000],
 ['Rubber Hose 1 inch','RB015','Hoses','Mtr',730],['V-Belt A-42','RB017','Belts','Pcs',900],
 ['V-Belt B-60','RB018','Belts','Pcs',900],['Rubber Bush Small','RB022','Bushes','Pcs',1000],
 ['Anti-Vibration Pad','RB026','Pads','Pcs',1095],['Tyre Tube 16 inch','RB027','Tubes','Pcs',600],
 ['Rubber Solution 1 L','RB028','Adhesives','Ltr',365],['Rubber Cement 5 L','RB029','Adhesives','Can',365],
 ['Masking Rubber Tape','RB030','Adhesives','Roll',450],
];
$base = ['RB001'=>185,'RB003'=>265,'RB004'=>290,'RB005'=>620,'RB006'=>340,'RB007'=>410,'RB010'=>64,'RB011'=>450,'RB012'=>560,'RB013'=>72,'RB015'=>145,'RB017'=>185,'RB018'=>245,'RB022'=>18,'RB026'=>95,'RB027'=>380,'RB028'=>165,'RB029'=>720,'RB030'=>54];
mt_srand(2627);
$today = new DateTime('today'); $rows = []; $bn = 100;
foreach ($catalog as $c) {
  for ($j=0, $n=mt_rand(1,3); $j<$n; $j++) {
    $age = mt_rand(20, (int)($c[4]*0.95));
    $mfg = (clone $today)->modify("-$age days");
    $exp = (clone $mfg)->modify('+'.$c[4].' days');
    $sq  = mt_rand(0,9)<1 ? 0 : mt_rand(8,320);
    $rate = round($base[$c[1]]*mt_rand(95,110)/100,2); $mrp = round($rate*mt_rand(125,140)/100); $omrp = mt_rand(0,9)<4 ? 0 : round($mrp*0.92);
    $rows[] = ['name'=>$c[0],'code'=>$c[1],'cat'=>$c[2],'unit'=>$c[3],'batch'=>'LT-'.$mfg->format('ym').'-'.($bn+=mt_rand(3,41)),
               'sq'=>$sq,'rq'=>(int)($sq*mt_rand(0,40)/100),'mfg'=>$mfg->format('Y-m-d'),'exp'=>$exp->format('Y-m-d'),'rate'=>$rate,'mrp'=>$mrp,'omrp'=>$omrp];
  }
}
/* -------------------------------------------------------------------- */
$names = array_values(array_unique(array_column($rows,'name')));
foreach ($rows as &$r) {
  $r['saq'] = $r['sq'] - $r['rq']; $r['value'] = $r['sq'] * $r['rate'];
  $r['days'] = (int)$today->diff(new DateTime($r['exp']))->format('%r%a');
  $r['status'] = $r['days']<0 ? 'Expired' : ($r['days']<=60 ? 'Expiring soon' : 'Fresh');
}
unset($r);

function inr($v){ $neg=$v<0; $v=abs($v); $i=(string)(int)round($v); $l=substr($i,-3); $r=substr($i,0,-3);
  if($r!=='') $l=preg_replace('/\B(?=(\d{2})+(?!\d))/',',',$r).','.$l; return ($neg?'-':'').$l; }
function inr2($v){ list($i,$d)=explode('.',number_format(abs($v),2,'.','')); $l=substr($i,-3); $r=substr($i,0,-3);
  if($r!=='') $l=preg_replace('/\B(?=(\d{2})+(?!\d))/',',',$r).','.$l; return ($v<0?'-':'').$l.'.'.$d; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Batch/Lot Wise Stock | HisabKitab</title>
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
  .topbar .topbar-break,.topbar [data-slot="eye"],.topbar [data-slot="search"],.topbar [data-slot="fy"],.topbar [data-slot="qbar"]{display:none !important;}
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


.sv-wrap{overflow:auto;max-height:calc(100vh - 140px);min-height:320px;scrollbar-width:thin;scrollbar-color:#cfc8ea transparent;}

table.sv{border-collapse:separate;border-spacing:0;width:100%;}
.sv th,.sv td{padding:0 16px;height:48px;font-size:12.5px;white-space:nowrap;border-bottom:1px solid var(--border);}
.sv thead th{position:sticky;top:0;z-index:3;height:44px;background:var(--primary-dark);color:#fff;font-weight:700;font-size:12px;text-align:left;cursor:pointer;user-select:none;border-left:1px solid rgba(255,255,255,.12);}
.sv thead th:hover{background:#4a3fa3;} .sv thead th.r{text-align:right;}
.sv thead th i.s{font-size:9px;margin-left:6px;opacity:.45;} .sv thead th.asc i.s,.sv thead th.desc i.s{opacity:1;color:var(--gold);}
.sv td{font-variant-numeric:tabular-nums;font-weight:600;} .sv td.r{text-align:right;} .sv td.m{color:var(--muted);}
.sv td.p,.sv thead th.p{position:sticky;left:0;z-index:2;min-width:260px;box-shadow:2px 0 0 var(--border);}
.sv td.p{background:#fff;} .sv thead th.p{z-index:5;}
.sv tbody tr:nth-child(even) td{background:#fcfbff;} .sv tbody tr:hover td{background:var(--primary-light) !important;}
.sv tbody tr.hide,.sv tbody tr.pg{display:none;}
.sv tr.exp td.p{box-shadow:inset 4px 0 0 var(--red),2px 0 0 var(--border);} .sv tr.soon td.p{box-shadow:inset 4px 0 0 var(--orange2),2px 0 0 var(--border);}
.nm{font-weight:700;display:flex;align-items:center;gap:10px;} .nm small{display:block;font-size:10.5px;color:var(--muted);font-weight:600;}
.ic{width:30px;height:30px;border-radius:9px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;}
.bt{display:inline-block;background:var(--primary-light);color:var(--primary-dark);border-radius:7px;padding:2px 9px;font-size:11.5px;font-weight:700;letter-spacing:.2px;}
.sv td.vl{font-weight:800;color:var(--primary-dark);} .sv td.zero{color:#b9b4cf;} .sv td.sa{color:var(--green);font-weight:800;} .sv td.rs{color:var(--amber);}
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

/* ---- Columns modal ---- */
.cm-bg{position:fixed;inset:0;background:rgba(40,30,80,.4);backdrop-filter:blur(2px);z-index:1500;display:none;align-items:center;justify-content:center;padding:16px;} .cm-bg.show{display:flex;}
.cm{background:#fff;border-radius:18px;box-shadow:var(--shadow-lg);width:min(620px,100%);max-height:88vh;display:flex;flex-direction:column;}
.cm-h{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border);}
.cm-h b{font-size:15.5px;font-weight:800;color:var(--primary-dark);} .cm-h small{display:block;font-size:11.5px;color:var(--muted);font-weight:600;}
.cm-b{padding:8px 20px 14px;overflow:auto;}
.cm-g{padding:12px 0;border-bottom:1px solid var(--border);} .cm-g:last-child{border-bottom:none;}
.cm-gh{display:flex;align-items:center;gap:9px;font-weight:800;font-size:12.5px;margin-bottom:8px;color:var(--gc);}
.cm-gh i{width:9px;height:9px;border-radius:50%;background:var(--gc);}
.cm-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
.cm label{display:flex;align-items:center;gap:8px;font-size:12.5px;font-weight:600;padding:8px 10px;border:1px solid var(--border);border-radius:10px;cursor:pointer;} .cm label:hover{background:var(--primary-light);}
.cm input{accent-color:var(--primary);width:15px;height:15px;}
.cm-gh label{border:none;padding:0;font-weight:700;font-size:11.5px;margin-left:auto;color:var(--muted);}
.cm-f{display:flex;gap:8px;justify-content:space-between;flex-wrap:wrap;padding:14px 20px;border-top:1px solid var(--border);background:#faf9fe;border-radius:0 0 18px 18px;}

@media(max-width:1000px){.sv-stats{grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);width:268px;box-shadow:var(--shadow-lg);} .sidebar.mobile-open{transform:translateX(0);}
  .main,.main.collapsed{margin-left:0;} .mobile-toggle{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:9px;}
  .content{padding:12px;}

  /* Title row: back + title + star stay on one line */
  .sv-top{flex-wrap:nowrap;gap:8px;}
  .sv-title{flex:1;min-width:0;font-size:14.5px;}
  .sv-pin{width:32px;height:32px;font-size:16px;}

  /* Stat cards: compact so 2-per-row fits */
  .sv-stats{gap:8px;}
  .sv-stat{padding:10px;gap:8px;border-left-width:3px;}
  .sv-stat .si{width:30px;height:30px;border-radius:9px;font-size:12px;}
  .sv-stat span.l{font-size:10.5px;}
  .sv-stat b{font-size:14px;}

  /* Filter bar */
  .sv-bar{padding:10px;gap:8px;}
  .sv-field,.sv-field select,.sv-field input{width:100%;min-width:0;}
  .sv-right{width:100%;margin-left:0;flex-wrap:nowrap;} .sv-btn{flex:1;justify-content:center;min-width:0;padding:0 8px;}

  /* Table: narrower sticky first column */
  .sv-wrap{max-height:none;min-height:0;}
  .sv th,.sv td{padding:0 10px;}
  .sv td.p,.sv thead th.p{min-width:150px;max-width:150px;}
  .sv td.p .ic{display:none;}
  .sv td.p .nm{white-space:normal;line-height:1.25;font-size:12px;}
  .sv td.p{height:52px;}
  .sv-foot{padding:10px;} .sv-pg{width:100%;justify-content:space-between;}
  .cm-grid{grid-template-columns:1fr 1fr;}

  /* Header: mobile right drawer (same as dashboard) */
  .topbar{flex-wrap:nowrap;gap:8px;padding:10px 12px;}
  .topbar-left{flex:1;min-width:0;flex-wrap:nowrap;justify-content:flex-start;}
  .page-title{font-size:15px;text-align:left;margin-right:auto;}
  .rbar-toggle{display:flex;margin-left:0;width:32px;height:32px;font-size:12px;border-radius:9px;background:var(--primary-light);color:var(--primary);border-color:transparent;}
  .topbar-actions{display:flex;align-items:center;gap:6px;flex-shrink:0;}
  .topbar-actions .icon-btn{width:32px;height:32px;font-size:12px;border-radius:9px;}
  .topbar-actions .phone-btn{height:32px;padding:0 9px;border-radius:9px;}
  .topbar-actions .phone-text,.topbar-actions .avatar{display:none;}
  .topbar-right{position:fixed;top:0;right:0;bottom:0;width:min(330px,88vw);background:#fff;flex-direction:row;flex-wrap:wrap;align-content:flex-start;align-items:center;justify-content:flex-start;gap:12px;padding:14px 16px calc(24px + env(safe-area-inset-bottom,0px));overflow-y:auto;transform:translateX(106%);transition:transform .28s ease;z-index:1100;box-shadow:-12px 0 40px rgba(60,50,120,.2);}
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
.sx .sv-stat:nth-child(3){background:linear-gradient(120deg,#eaf2ff,#e2edff);}
.sx .sv-stat:nth-child(4){background:linear-gradient(120deg,#fdeeee,#fbe4e4);}
.sx .sv-stat:nth-child(1){border-radius:12px 0 0 12px;}.sx .sv-stat:nth-child(4){border-radius:0 12px 12px 0;}
.sx .sv-stat:nth-child(1) .si{background:#ddd0f7;color:var(--x-purple);}.sx .sv-stat:nth-child(1) span.l{color:var(--x-navy);}
.sx .sv-stat:nth-child(2) .si{background:#bdeedb;color:#0b8f64;}.sx .sv-stat:nth-child(2) span.l{color:#0b8f64;}
.sx .sv-stat:nth-child(3) .si{background:#cfe0fd;color:#2b6be0;}.sx .sv-stat:nth-child(3) span.l{color:#2b6be0;}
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
.sx .sv thead th{height:36px;background:linear-gradient(180deg,#0d817c,#0a706c);color:#fff;font-size:11px;font-weight:700;border-left:none;}
.sx .sv thead th:hover{background:linear-gradient(180deg,#0f8c86,#0a7773);}
.sx .sv thead th i.s{color:#fff;}.sx .sv thead th.asc i.s,.sx .sv thead th.desc i.s{color:#fff;}
.sx .sv td{font-weight:600;color:var(--x-navy);}
.sx .sv td.m{color:var(--x-muted);}
.sx .sv tbody tr:nth-child(even) td{background:#fff;}
.sx .sv tbody tr:hover td{background:#f8f6fe!important;}
.sx .sv td.p,.sx .sv thead th.p{min-width:240px;box-shadow:2px 0 0 #eeebf8;}
.sx .sv thead th.p{box-shadow:none;}
.sx .sv tr.exp td.p{box-shadow:inset 3px 0 0 #e0242f,2px 0 0 #eeebf8;}.sx .sv tr.soon td.p{box-shadow:inset 3px 0 0 #f58a3c,2px 0 0 #eeebf8;}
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

/* ===== Sales-Invoice / Balance-Sheet data filter bar ===== */
.sx .si-bar{display:flex;flex-wrap:wrap;align-items:center;gap:8px;background:rgba(255,255,255,.85);border:1px solid var(--x-border);border-radius:12px;padding:7px 8px;margin-bottom:8px;box-shadow:var(--x-shadow);}
.sx .si-search{position:relative;flex:0 1 190px;min-width:150px;}
.sx .si-search>i{position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:11px;color:var(--x-navy);pointer-events:none;}
.sx .si-search input{width:100%;height:32px;border:1px solid var(--x-border);border-radius:9px;background:#fff;padding:0 10px 0 30px;font:500 12px 'Plus Jakarta Sans',sans-serif;color:var(--x-navy);}
.sx .si-search input:focus{outline:none;border-color:var(--x-purple);box-shadow:0 0 0 3px rgba(106,53,196,.12);}
.sx .si-sel{position:relative;flex:0 1 140px;min-width:110px;max-width:140px;}
.sx .si-sel select{width:100%;height:32px;border:1px solid var(--x-border);border-radius:9px;background:#fff;padding:0 26px 0 10px;font:700 12px 'Plus Jakarta Sans',sans-serif;color:var(--x-navy);appearance:none;-webkit-appearance:none;cursor:pointer;}
.sx .si-sel>i{position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:9px;color:var(--x-muted);pointer-events:none;}
.sx .si-sel select:focus{outline:none;border-color:var(--x-purple);box-shadow:0 0 0 3px rgba(106,53,196,.12);}
.sx .si-rel{position:relative;}
.sx .si-tp-btn,.sx .si-cols-btn{height:32px;border-radius:9px;font:700 12px 'Plus Jakarta Sans',sans-serif;display:inline-flex;align-items:center;gap:7px;white-space:nowrap;cursor:pointer;}
.sx .si-tp-btn{border:1px solid var(--x-border);background:#fff;color:var(--x-navy);padding:0 10px;}
.sx .si-tp-btn .fa-calendar{color:var(--x-purple);}
.sx .si-tp-btn .fa-chevron-down{font-size:9px;}
.sx .si-tp-btn:hover{border-color:var(--x-purple);color:var(--x-purple);}
.sx .si-cols-btn{border:none;padding:0 12px;color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);box-shadow:0 5px 12px rgba(91,47,179,.28);}
.sx .si-cols-btn:hover{filter:brightness(1.07);}
.sx .si-break{flex:0 0 100%;height:0;}
.sx .si-spacer{flex:1 1 auto;}
.sx .si-btn{height:32px;border-radius:9px;padding:0 13px;font:700 12px 'Plus Jakarta Sans',sans-serif;display:inline-flex;align-items:center;gap:7px;white-space:nowrap;cursor:pointer;}
.sx .si-btn.imp{border:none;color:#fff;background:linear-gradient(135deg,#7442cf,#4e2399);box-shadow:0 5px 12px rgba(91,47,179,.28);}
.sx .si-btn.imp:hover{filter:brightness(1.07);}
.sx .si-btn.exp{border:1px solid var(--x-border);background:#fff;color:var(--x-navy);}
.sx .si-btn.exp:hover{border-color:var(--x-purple);color:var(--x-purple);}
.sx .si-pop{position:absolute;top:38px;left:0;background:#fff;border:1px solid var(--x-border);border-radius:11px;box-shadow:0 12px 28px rgba(60,40,130,.18);min-width:190px;z-index:1300;display:none;padding:4px 0;}
.sx .si-pop.show{display:block;}
.sx .si-pop>a{display:block;padding:6px 14px;font:600 12px 'Plus Jakarta Sans',sans-serif;color:var(--x-navy);cursor:pointer;text-decoration:none;}
.sx .si-pop>a:hover{background:#efe8fc;color:var(--x-purple);}
.sx .si-custom{padding:8px 12px;border-top:1px solid var(--x-border);display:none;}
.sx .si-custom.show{display:block;}
.sx .si-fg{position:relative;border:1px solid var(--x-border);border-radius:8px;padding:7px 9px 4px;background:#fff;margin-bottom:8px;}
.sx .si-fg label{position:absolute;top:-7px;left:9px;background:#fff;padding:0 4px;font:700 10px 'Plus Jakarta Sans',sans-serif;color:var(--x-purple);}
.sx .si-fg input{width:100%;height:18px;border:none;outline:none;font:500 12px 'Plus Jakarta Sans',sans-serif;color:var(--x-navy);background:transparent;}
.sx .si-apply{border:none;background:var(--x-purple);color:#fff;border-radius:8px;height:30px;font:700 12px 'Plus Jakarta Sans',sans-serif;width:100%;cursor:pointer;}
.sx .si-apply:hover{filter:brightness(1.07);}
.sx .batch-filter-hidden{display:none!important;}

.modal-backdrop-custom{position:fixed;inset:0;background:rgba(31,29,61,.5);z-index:1500;display:none;align-items:center;justify-content:center;padding:20px;}
.modal-backdrop-custom.show{display:flex;}
.si-modal{background:#fff;border-radius:18px;box-shadow:0 24px 60px rgba(31,29,61,.25);width:100%;max-width:400px;overflow:hidden;}
.si-modal.modal-md{max-width:480px;}
.si-modal .modal-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid #e8e4f5;}
.si-modal .modal-head h5{font:700 15px 'Plus Jakarta Sans',sans-serif;color:#6a35c4;margin:0;}
.si-modal .modal-close{width:32px;height:32px;border-radius:9px;border:none;background:transparent;color:#6e7399;font-size:15px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;}
.si-modal .modal-close:hover{background:#efe8fc;color:#1b1f4f;}
.si-modal .modal-body{padding:16px 18px;}
.si-modal .modal-foot{display:flex;align-items:center;justify-content:flex-end;gap:10px;padding:12px 18px;border-top:1px solid #e8e4f5;background:#faf9fe;}
.btn-modal-save,.btn-modal-cancel{height:36px;border-radius:10px;padding:0 18px;font:700 13px 'Plus Jakarta Sans',sans-serif;cursor:pointer;border:none;}
.btn-modal-save{background:#6a35c4;color:#fff;}
.btn-modal-save:hover{filter:brightness(1.07);}
.btn-modal-cancel{background:#ecebf6;color:#1b1f4f;}
.btn-modal-cancel:hover{background:#dedbec;}
.si-export-cards{display:flex;gap:14px;justify-content:center;padding:4px 0 0;}
.si-export-card{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;border:1.5px solid #e8e4f5;border-radius:12px;padding:20px 10px 18px;text-align:center;cursor:pointer;transition:.15s;background:#fff;}
.si-export-card:hover{border-color:#6a35c4;background:#f4effd;}
.si-export-card i{font-size:34px;line-height:1;margin:0;}
.si-export-card.pdf i{color:#c8102e;}
.si-export-card.excel i{color:#1c8a4a;}
.si-export-card span{font:700 13px 'Plus Jakarta Sans',sans-serif;color:#1b1f4f;}
.si-file-input{width:100%;height:42px;border:1px dashed #e8e4f5;border-radius:10px;padding:10px 12px;font:500 13px 'Plus Jakarta Sans',sans-serif;color:#1b1f4f;background:#fff;}
.si-file-input:focus{outline:none;border-color:#6a35c4;box-shadow:0 0 0 3px rgba(106,53,196,.12);}

@media(max-width:768px){
  .sx .si-search{flex:1 1 100%;}
  .sx .si-sel{flex:1 1 45%;max-width:none;}
  .sx .si-spacer{display:none;}
  .sx .si-btn{flex:1;justify-content:center;padding:0 10px;}
  .sx .si-pop{left:auto;right:0;}
}
@media print{
  .modal-backdrop-custom,.sx .si-pop,.sx .si-bar{display:none!important;}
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
      <div class="sv-head-ic"><i class="fa-solid fa-layer-group"></i></div>
      <div class="sv-title">Batch/Lot Wise Stock<small><?php echo htmlspecialchars($company_name); ?> &nbsp;•&nbsp; As on <?php echo $today->format('d M Y'); ?></small></div>
      <button type="button" class="sv-pin" id="svPin" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-star"></i></button>
    </div>

    <div class="sv-stats">
      <div class="sv-stat" style="--c:#3b78e7"><span class="si"><i class="fa-solid fa-layer-group"></i></span><div><span class="l">Batches</span><b id="stB">0</b></div></div>
      <div class="sv-stat" style="--c:#6d5bd0"><span class="si"><i class="fa-solid fa-boxes-stacked"></i></span><div><span class="l">Total stock qty</span><b id="stS">0</b></div></div>
      <div class="sv-stat" style="--c:#12945a"><span class="si"><i class="fa-solid fa-indian-rupee-sign"></i></span><div><span class="l">Stock value</span><b id="stA">0</b></div></div>
      <div class="sv-stat" style="--c:#d6453b"><span class="si"><i class="fa-solid fa-hourglass-end"></i></span><div><span class="l">Expired / expiring soon</span><b id="stX">0</b></div></div>
    </div>

    <div class="sv-card">
      <div class="si-bar" id="batchFilterBar">
        <div class="si-search">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" id="svQ" placeholder="Search Item / Batch..." autocomplete="off" aria-label="Search item or batch">
        </div>

        <div class="si-sel">
          <select id="svItem" aria-label="Select item">
            <option value="">All Items</option>
            <?php foreach($names as $nm): ?><option value="<?php echo htmlspecialchars($nm); ?>"><?php echo htmlspecialchars($nm); ?></option><?php endforeach; ?>
          </select>
          <i class="fa-solid fa-chevron-down"></i>
        </div>

        <div class="si-sel">
          <select id="svStat" aria-label="Expiry status">
            <option value="">All Status</option>
            <option value="Expired">Expired</option>
            <option value="Expiring soon">Expiring soon</option>
            <option value="Fresh">Fresh</option>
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
              <div class="si-fg"><label>From</label><input type="text" id="tpFrom" placeholder="dd/mm/yyyy"></div>
              <div class="si-fg"><label>To</label><input type="text" id="tpTo" placeholder="dd/mm/yyyy"></div>
              <button type="button" class="si-apply" id="tpApplyBtn">Apply</button>
            </div>
          </div>
        </div>

        <div class="si-break"></div>
        <div class="si-spacer"></div>

        <button type="button" class="si-cols-btn" id="svCols"><i class="fa-solid fa-table-columns"></i> Columns</button>
        <button type="button" class="si-btn imp" id="openExcelImportModal">Excel Import <i class="fa-solid fa-file-excel"></i></button>
        <button type="button" class="si-btn exp" id="openExportModal">Export <i class="fa-solid fa-download"></i></button>
      </div>

      <div class="sv-wrap">
        <table class="sv" id="svTable">
          <thead><tr>
            <th class="p" data-sort="name">Name <i class="fa-solid fa-sort s"></i></th>
            <?php foreach($cols as $c): ?><th data-k="<?php echo $c[0]; ?>" class="<?php echo $c[3]==='n'?'r':''; ?>"><?php echo $c[1]; ?> <i class="fa-solid fa-sort s"></i></th><?php endforeach; ?>
          </tr></thead>
          <tbody id="svBody">
            <?php foreach($rows as $r): $sc=$r['status']==='Expired'?'exp':($r['status']==='Fresh'?'':'soon'); ?>
            <tr class="<?php echo $sc; ?>" data-name="<?php echo htmlspecialchars($r['name']); ?>" data-status="<?php echo $r['status']; ?>" data-s="<?php echo htmlspecialchars(strtolower($r['name'].' '.$r['batch'].' '.$r['code'].' '.$r['cat'])); ?>">
              <td class="p" data-v="<?php echo htmlspecialchars($r['name']); ?>"><div class="nm"><span class="ic"><i class="fa-solid fa-cube"></i></span><div><?php echo htmlspecialchars($r['name']); ?><small><?php echo $r['code'].' • '.htmlspecialchars($r['cat']); ?></small></div></div></td>
              <?php foreach($cols as $c): $k=$c[0]; $v=$r[$k]; $cls=$c[3]==='n'?'r':'m'; $out=htmlspecialchars($v);
                if($k==='batch'){ $cls=''; $out='<span class="bt">'.$out.'</span>'; }
                elseif($k==='sq'||$k==='rq'||$k==='saq'){ $cls='r'.($v==0?' zero':($k==='saq'?' sa':($k==='rq'?' rs':''))); $out=inr($v); }
                elseif($k==='mfg'||$k==='exp'){ $cls=''; $out=date('d/m/Y',strtotime($v)); }
                elseif($k==='days'){ $cls='r dl'.($v<0?' neg':($v<=60?' soon':'')); $out=$v<0?abs($v).' days ago':$v.' days'; }
                elseif($k==='status'){ $cls=''; $out='<span class="chip '.($v==='Expiring soon'?'Soon':$v).'">'.$v.'</span>'; }
                elseif($k==='mrp'||$k==='omrp'||$k==='rate'||$k==='value'){ $cls='r'.($v==0?' zero':($k==='value'?' vl':'')); $out=($k==='omrp'&&$v==0)?'–':inr2($v); }
                elseif($k==='unit'){ $cls=''; } ?>
              <td data-k="<?php echo $k; ?>" data-v="<?php echo htmlspecialchars($v); ?>" class="<?php echo $cls; ?>"><?php echo $out; ?></td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot><tr><td class="p">Total</td>
            <?php foreach($cols as $c): ?><td data-k="<?php echo $c[0]; ?>" class="<?php echo $c[3]==='n'?'r':''; ?>"></td><?php endforeach; ?></tr></tfoot>
        </table>
        <div class="sv-empty" id="svEmpty"><div class="ei"><i class="fa-solid fa-boxes-stacked"></i></div><b>There are no records to display</b><span>No batch matches your search or filters.</span></div>
      </div>

      <div class="sv-foot">
        <span id="svCount"></span>
        <div class="sv-pg">
          <label>Items per page
            <select id="svPer" aria-label="Items per page">
              <option value="25">25</option>
              <option value="50">50</option>
              <option value="100">100</option>
              <option value="all">All</option>
            </select>
          </label>
          <div class="pg-btns" id="svPager"></div>
        </div>
        <span class="sv-note">Saleable Qty = Stock Qty − Reserved Qty. Value = Stock Qty × Rate. <b style="color:var(--orange2)">Orange</b> = expires in 60 days, <b style="color:var(--red)">red</b> = expired. Click a heading to sort.</span>
      </div>
    </div>
  </div>
</div>
</div>

<div class="modal-backdrop-custom" id="exportModal">
  <div class="si-modal modal-md">
    <div class="modal-head">
      <h5>Export Batch/Lot Wise Stock</h5>
      <button type="button" class="modal-close" data-close="exportModal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="si-export-cards">
        <div class="si-export-card pdf" id="exportPdfCard">
          <i class="fa-solid fa-file-pdf"></i>
          <span>PDF Format</span>
        </div>
        <div class="si-export-card excel" id="exportExcelCard">
          <i class="fa-solid fa-file-excel"></i>
          <span>Excel Format</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal-backdrop-custom" id="excelImportModal">
  <div class="si-modal">
    <div class="modal-head">
      <h5>Import Batch/Lot Stock</h5>
      <button type="button" class="modal-close" data-close="excelImportModal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <input type="file" class="si-file-input" id="excelImportFile" name="excel_file" accept=".xlsx,.xls,.csv">
    </div>
    <div class="modal-foot">
      <button type="button" class="btn-modal-save" id="excelImportSave">Import</button>
      <button type="button" class="btn-modal-cancel" data-close="excelImportModal">Cancel</button>
    </div>
  </div>
</div>

<!-- Columns modal -->
<div class="cm-bg" id="cmBg" role="dialog" aria-modal="true" aria-labelledby="cmT">
  <div class="cm">
    <div class="cm-h"><div><b id="cmT">Choose columns</b><small>Tick the columns you want to see. Changes apply instantly and are remembered.</small></div>
      <button type="button" class="icon-btn" id="cmX" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
    <div class="cm-b">
      <?php foreach($modalGroups as $g=>$col): ?>
      <div class="cm-g" style="--gc:<?php echo $col; ?>">
        <div class="cm-gh"><i></i><?php echo $g; ?><label><input type="checkbox" data-gm="<?php echo md5($g); ?>"> All</label></div>
        <div class="cm-grid">
          <?php foreach($cols as $c) if($c[2]===$g): ?><label><input type="checkbox" data-ck="<?php echo $c[0]; ?>" data-cg="<?php echo md5($g); ?>"> <?php echo $c[1]; ?></label><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="cm-f">
      <div style="display:flex;gap:8px"><button type="button" class="sv-btn" id="cmAll">Select all</button><button type="button" class="sv-btn" id="cmReset">Reset</button></div>
      <button type="button" class="sv-btn main" id="cmDone">Done</button>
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
    tag(right.querySelector('[class*="fa-search"],[class*="fa-magnifying"]'),'search');
    tag(right.querySelector('.fy-select,.select-box'),'fy');
    tag(right.querySelector('.qbtn-group'),'qbar');
  }
  var br=document.createElement('div'); br.className='topbar-break'; topbar.appendChild(br);
})();

/* Mobile right drawer */
(function(){
  var topbar=document.querySelector('.topbar'), right=document.querySelector('.topbar-right'), left=document.querySelector('.topbar-left');
  if(!topbar||!right) return;
  var tg=document.createElement('button'); tg.type='button'; tg.className='icon-btn rbar-toggle'; tg.id='rbarToggle'; tg.setAttribute('aria-label','Open controls'); tg.innerHTML='<i class="fa-solid fa-sliders"></i>';
  topbar.appendChild(tg);
  var head=document.createElement('div'); head.className='rbar-head'; head.innerHTML='<span>Controls</span><button type="button" class="icon-btn" id="rbarClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>';
  right.insertBefore(head,right.firstChild);
  function openR(){ document.body.classList.add('rbar-open'); overlay.classList.add('show'); }
  function closeR(){ document.body.classList.remove('rbar-open'); if(!(sidebar&&sidebar.classList.contains('mobile-open'))) overlay.classList.remove('show'); }
  tg.addEventListener('click',function(e){e.stopPropagation();openR();});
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

/* Mobile: profile avatar moves into the drawer header */
(function(){
  var right=document.querySelector('.topbar-right'); if(!right) return;
  var head=right.querySelector('.rbar-head'); if(!head) return;
  var pb=$('profileBtn');
  var pw=(pb&&pb.closest('.profile-wrap'))||document.querySelector('.topbar .profile-wrap');
  if(!pw){ var av=document.querySelector('.topbar .avatar'); pw=av?(av.closest('.profile-wrap')||av):null; }
  if(!pw||!pw.parentNode) return;
  var mark=document.createComment('profile'); pw.parentNode.insertBefore(mark,pw);
  var avEl=pw.classList.contains('avatar')?pw:pw.querySelector('.avatar');
  var avOrig=avEl?avEl.innerHTML:'';
  var mq=window.matchMedia('(max-width:768px)');
  function place(){
    if(mq.matches){ head.insertBefore(pw,head.firstChild); if(avEl) avEl.innerHTML='<i class="fa-solid fa-user"></i>'; }
    else { mark.parentNode.insertBefore(pw,mark.nextSibling); if(avEl) avEl.innerHTML=avOrig; }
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
             $('phoneBtn')?($('phoneBtn').closest('.phone-wrap')||top($('phoneBtn'))):null ].filter(Boolean);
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
  var T=$('svTable'), body=$('svBody'), KEY='hk_batch_cols2';
  var ALLK=[].map.call(T.querySelectorAll('thead [data-k]'),function(t){return t.dataset.k;}), vis;
  try{ vis=JSON.parse(localStorage.getItem(KEY)); }catch(e){}
  if(!Array.isArray(vis)) vis=ALLK.filter(function(k){return DEFAULT_HIDDEN.indexOf(k)<0;});
  vis=vis.filter(function(k){return ALLK.indexOf(k)>-1;});
  function fmt(v){ return v.toLocaleString('en-IN',{maximumFractionDigits:0}); }
  function fmt2(v){ return v.toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2}); }

  /* ---- Pagination ---- */
  var per=25, page=1, PER_KEY='hk_batch_per';
  try{ var sp=localStorage.getItem(PER_KEY); if(sp) per=(sp==='all')?0:(parseInt(sp,10)||25); }catch(e){}
  $('svPer').value=per?String(per):'all';

  function paginate(){
    var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');});
    var total=rows.length, pages=per?Math.max(1,Math.ceil(total/per)):1;
    if(page>pages) page=pages;
    var s=per?(page-1)*per:0, e=per?Math.min(s+per,total):total;
    [].forEach.call(body.rows,function(r){ r.classList.remove('pg'); });
    rows.forEach(function(r,i){ r.classList.toggle('pg',i<s||i>=e); });
    $('svCount').textContent=total?('Showing '+(s+1)+'–'+e+' of '+total+' batches'):('Showing 0 of '+body.rows.length+' batches');

    var P=$('svPager'); P.innerHTML='';
    if(pages<=1) return;
    function btn(label,p,dis,on){ var b=document.createElement('button'); b.type='button'; b.innerHTML=label; b.disabled=!!dis;
      if(on) b.className='on'; b.addEventListener('click',function(){ page=p; paginate(); T.parentNode.scrollTop=0; }); P.appendChild(b); }
    btn('<i class="fa-solid fa-chevron-left"></i>',page-1,page===1);
    var a=Math.max(1,page-2), z=Math.min(pages,a+4); a=Math.max(1,z-4);
    if(a>1){ btn('1',1); if(a>2) btn('…',a-1); }
    for(var i=a;i<=z;i++) btn(String(i),i,false,i===page);
    if(z<pages){ if(z<pages-1) btn('…',z+1); btn(String(pages),pages); }
    btn('<i class="fa-solid fa-chevron-right"></i>',page+1,page===pages);
  }
  $('svPer').addEventListener('change',function(){
    per=this.value==='all'?0:parseInt(this.value,10); page=1;
    try{ localStorage.setItem(PER_KEY,this.value); }catch(e){} paginate(); });

  function applyCols(){
    T.querySelectorAll('[data-k]').forEach(function(el){ el.style.display=vis.indexOf(el.dataset.k)>-1?'':'none'; });
    document.querySelectorAll('[data-ck]').forEach(function(c){ c.checked=vis.indexOf(c.dataset.ck)>-1; });
    document.querySelectorAll('[data-gm]').forEach(function(m){
      var all=document.querySelectorAll('[data-cg="'+m.dataset.gm+'"]'), on=[].filter.call(all,function(c){return c.checked;}).length;
      m.checked=on===all.length; m.indeterminate=on>0&&on<all.length; });
    try{ localStorage.setItem(KEY,JSON.stringify(vis)); }catch(e){}
  }

  /* totals + stats for ALL filtered rows (not just current page) */
  function recalc(){
    var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');}), S={sq:0,rq:0,saq:0,value:0}, x=0;
    rows.forEach(function(r){ ['sq','rq','saq','value'].forEach(function(k){ S[k]+=parseFloat(r.querySelector('td[data-k="'+k+'"]').dataset.v); }); if(r.dataset.status!=='Fresh') x++; });
    ['sq','rq','saq','value'].forEach(function(k){ T.querySelector('tfoot [data-k="'+k+'"]').textContent=k==='value'?fmt2(S[k]):fmt(S[k]); });
    $('stB').textContent=rows.length; $('stS').textContent=fmt(S.sq); $('stA').textContent='₹'+fmt2(S.value); $('stX').textContent=x;
    $('svEmpty').classList.toggle('show',rows.length===0);
    paginate();
  }

  function filter(){
    var q=$('svQ').value.trim().toLowerCase(), it=$('svItem').value, st=$('svStat').value;
    var dr=window.batchDateRange||null;
    [].forEach.call(body.rows,function(r){
      var expTd=r.querySelector('td[data-k="exp"]'), exp=expTd?expTd.dataset.v:'';
      var inRange=!dr||((!dr.from||exp>=dr.from)&&(!dr.to||exp<=dr.to));
      var hide=(q&&r.dataset.s.indexOf(q)<0)||(it&&r.dataset.name!==it)||(st&&r.dataset.status!==st)||!inRange;
      r.classList.toggle('hide',!!hide); });
    page=1; recalc();
  }
  window.batchApplyFilters=filter;
  $('svQ').addEventListener('input',filter); $('svItem').addEventListener('change',filter); $('svStat').addEventListener('change',filter);

  /* sort */
  var sk=null, dir=1;
  T.querySelectorAll('thead th').forEach(function(th){
    th.addEventListener('click',function(){
      var k=th.dataset.k||'name'; dir=(sk===k)?-dir:1; sk=k;
      T.querySelectorAll('thead th').forEach(function(x){ x.classList.remove('asc','desc'); });
      th.classList.add(dir>0?'asc':'desc');
      var sel=k==='name'?'td.p':'td[data-k="'+k+'"]', rows=[].slice.call(body.rows);
      rows.sort(function(a,b){ var x=a.querySelector(sel).dataset.v, y=b.querySelector(sel).dataset.v;
        if(/^(sq|rq|saq|days|mrp|omrp|rate|value)$/.test(k)) return (parseFloat(x)-parseFloat(y))*dir;
        return x.localeCompare(y,undefined,{numeric:true})*dir; });
      rows.forEach(function(r){ body.appendChild(r); });
      page=1; paginate(); });
  });

  /* columns modal */
  function closeM(){ $('cmBg').classList.remove('show'); }
  $('svCols').addEventListener('click',function(){ $('cmBg').classList.add('show'); });
  $('cmX').addEventListener('click',closeM); $('cmDone').addEventListener('click',closeM);
  $('cmBg').addEventListener('click',function(e){ if(e.target===this) closeM(); });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape') closeM(); });
  function setVis(fn){ vis=ALLK.filter(fn); applyCols(); }
  document.querySelectorAll('[data-ck]').forEach(function(c){ c.addEventListener('change',function(){
    setVis(function(k){ return k===c.dataset.ck?c.checked:vis.indexOf(k)>-1; }); }); });
  document.querySelectorAll('[data-gm]').forEach(function(m){ m.addEventListener('change',function(){
    var mem=[].map.call(document.querySelectorAll('[data-cg="'+m.dataset.gm+'"]'),function(c){return c.dataset.ck;});
    setVis(function(k){ return mem.indexOf(k)>-1?m.checked:vis.indexOf(k)>-1; }); }); });
  $('cmAll').addEventListener('click',function(){ setVis(function(){return true;}); });
  $('cmReset').addEventListener('click',function(){ setVis(function(k){return DEFAULT_HIDDEN.indexOf(k)<0;}); });

  /* Excel export is handled by the Export modal in the invoice-style filter bar. */

  /* Pin (shared with Reports page) */
  var FAV='hk_rep_fav', ID='item-batch-lot-wise-stock', pin=$('svPin');
  function lf(){ try{ var v=JSON.parse(localStorage.getItem(FAV)||'[]'); return Array.isArray(v)?v:[]; }catch(e){ return []; } }
  function paint(){ var on=lf().indexOf(ID)>-1; pin.classList.toggle('on',on); pin.firstElementChild.className=on?'fa-solid fa-star':'fa-regular fa-star'; }
  pin.addEventListener('click',function(){ var f=lf(), i=f.indexOf(ID); if(i>-1) f.splice(i,1); else f.unshift(ID);
    try{ localStorage.setItem(FAV,JSON.stringify(f)); }catch(e){} paint(); });

  paint(); applyCols(); recalc();
})();
</script>

<script>
(function(){
  var COMPANY = <?php echo json_encode($company_name); ?>;
  function $(id){ return document.getElementById(id); }

  function closeFloatingPanels(){
    document.querySelectorAll('.sx .si-pop.show').forEach(function(p){ p.classList.remove('show'); });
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

  document.addEventListener('click', closeFloatingPanels);
  window.addEventListener('resize', closeFloatingPanels);
  window.addEventListener('scroll', closeFloatingPanels, true);

  function pad(n){ return n<10 ? '0'+n : ''+n; }
  function isoDate(d){ return d.getFullYear()+'-'+pad(d.getMonth()+1)+'-'+pad(d.getDate()); }
  function prettyDate(iso){
    if(!/^\d{4}-\d{2}-\d{2}$/.test(iso)) return iso;
    var p=iso.split('-');
    var months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    return p[2]+' '+months[parseInt(p[1],10)-1]+' '+p[0];
  }
  function setAsOf(iso, label){
    var lbl=$('tpLabel');
    if(lbl) lbl.textContent=label || 'Custom';
    var sub=document.querySelector('.sx .sv-title small');
    if(sub) sub.textContent=COMPANY+'  •  As on '+prettyDate(iso||isoDate(new Date()));
  }
  function applyRange(from, to, label){
    window.batchDateRange=(from||to) ? {from:from||'', to:to||''} : null;
    if(typeof window.batchApplyFilters==='function') window.batchApplyFilters();
    setAsOf(to||from||isoDate(new Date()), label);
  }
  function lastDayOfMonth(year, month){ return new Date(year, month+1, 0); }

  document.querySelectorAll('.tp-option').forEach(function(opt){
    opt.addEventListener('click', function(e){
      e.preventDefault();
      var val=opt.getAttribute('data-range'), now=new Date(), from='', to='';
      if(val==='custom'){
        var custom=$('tpCustomRange');
        if(custom) custom.classList.add('show');
        return;
      }
      if(val==='this_fy'){
        var fyEnd=new Date(now.getMonth()>=3 ? now.getFullYear()+1 : now.getFullYear(), 2, 31);
        window.batchDateRange=null;
        if(typeof window.batchApplyFilters==='function') window.batchApplyFilters();
        setAsOf(isoDate(fyEnd), opt.textContent.trim());
      } else if(val==='till_date'){
        to=isoDate(now); applyRange('', to, opt.textContent.trim());
      } else if(val==='this_month'){
        from=isoDate(new Date(now.getFullYear(), now.getMonth(), 1));
        to=isoDate(lastDayOfMonth(now.getFullYear(), now.getMonth()));
        applyRange(from, to, opt.textContent.trim());
      } else if(val==='last_month'){
        from=isoDate(new Date(now.getFullYear(), now.getMonth()-1, 1));
        to=isoDate(lastDayOfMonth(now.getFullYear(), now.getMonth()-1));
        applyRange(from, to, opt.textContent.trim());
      } else if(val==='last_30_days'){
        var d=new Date(now); d.setDate(d.getDate()-30);
        from=isoDate(d); to=isoDate(now); applyRange(from, to, opt.textContent.trim());
      } else if(val==='today'){
        from=to=isoDate(now); applyRange(from, to, opt.textContent.trim());
      } else if(val==='yesterday'){
        var y=new Date(now); y.setDate(y.getDate()-1);
        from=to=isoDate(y); applyRange(from, to, opt.textContent.trim());
      }
      var custom=$('tpCustomRange'); if(custom) custom.classList.remove('show');
      closeFloatingPanels();
    });
  });

  function normDate(s){
    if(/^\d{2}\/\d{2}\/\d{4}$/.test(s)){
      var p=s.split('/');
      return p[2]+'-'+p[1]+'-'+p[0];
    }
    return s;
  }
  var applyBtn=$('tpApplyBtn');
  if(applyBtn) applyBtn.addEventListener('click', function(){
    var rawFrom=$('tpFrom') ? $('tpFrom').value.trim() : '';
    var rawTo=$('tpTo') ? $('tpTo').value.trim() : '';
    var from=normDate(rawFrom), to=normDate(rawTo);
    applyRange(from, to, (rawFrom && rawTo) ? (rawFrom+' - '+rawTo) : (rawTo||rawFrom||'Custom'));
    var custom=$('tpCustomRange'); if(custom) custom.classList.remove('show');
    closeFloatingPanels();
  });

  function openModal(id){ var m=$(id); if(m) m.classList.add('show'); }
  function closeModal(id){ var m=$(id); if(m) m.classList.remove('show'); }
  function closeAllModals(){ closeModal('exportModal'); closeModal('excelImportModal'); }

  document.querySelectorAll('[data-close]').forEach(function(btn){
    btn.addEventListener('click', function(){ closeModal(btn.getAttribute('data-close')); });
  });
  document.querySelectorAll('.modal-backdrop-custom').forEach(function(m){
    m.addEventListener('click', function(e){ if(e.target===m) closeModal(m.id); });
  });
  document.addEventListener('keydown', function(e){
    if(e.key==='Escape'){ closeFloatingPanels(); closeAllModals(); }
  });

  var importBtn=$('openExcelImportModal');
  if(importBtn) importBtn.addEventListener('click', function(){ openModal('excelImportModal'); });
  var importSave=$('excelImportSave');
  if(importSave) importSave.addEventListener('click', function(){ closeModal('excelImportModal'); });

  function exportBatchExcel(){
    var visibleKeys=[];
    document.querySelectorAll('#svTable thead th[data-k]').forEach(function(th){
      if(th.style.display!=='none') visibleKeys.push(th.dataset.k);
    });
    function cell(v){ return '"'+String(v==null?'':v).replace(/"/g,'""')+'"'; }
    var lines=[['Name'].concat(visibleKeys.map(function(k){
      var th=document.querySelector('#svTable thead th[data-k="'+k+'"]');
      return th ? th.textContent.trim().replace(/\s+/g,' ') : k;
    })).map(cell).join(',')];
    document.querySelectorAll('#svBody tr').forEach(function(row){
      if(row.classList.contains('hide')) return;
      var nameTd=row.querySelector('td.p');
      var values=[nameTd?nameTd.dataset.v:''];
      visibleKeys.forEach(function(k){
        var td=row.querySelector('td[data-k="'+k+'"]');
        values.push(td ? td.dataset.v : '');
      });
      lines.push(values.map(cell).join(','));
    });
    var blob=new Blob(['\ufeff'+lines.join('\r\n')], {type:'text/csv;charset=utf-8;'});
    var url=URL.createObjectURL(blob);
    var a=document.createElement('a'); a.href=url; a.download='batch-lot-wise-stock.csv';
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
    URL.revokeObjectURL(url);
  }

  var exportBtn=$('openExportModal');
  if(exportBtn) exportBtn.addEventListener('click', function(){ openModal('exportModal'); });
  var pdfCard=$('exportPdfCard');
  if(pdfCard) pdfCard.addEventListener('click', function(){ closeModal('exportModal'); window.print(); });
  var excelCard=$('exportExcelCard');
  if(excelCard) excelCard.addEventListener('click', function(){ closeModal('exportModal'); exportBatchExcel(); });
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