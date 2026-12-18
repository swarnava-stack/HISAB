<?php
$company_name = "OM RUBBER AGENCY";
$phone = "+91 9978478401";
$active_page = "reports";
$page_title = "Least Selling Items Report";

/* ---------------- Columns: [key, label, modal group, type] (table order) ---------------- */
$cols = [
  ['soldq','Qty Sold','Sales','n'],
  ['amt','Sales Amount','Sales','n'],
  ['stock','Current Stock','Stock','n'],
  ['stockv','Stock Value','Stock','n'],
  ['last','Last Sale Date','Sales','d'],
  ['status','Status','Status','t'],
  /* optional extras (hidden by default) */
  ['code','Item Code','Item Details','t'],
  ['cat','Category','Item Details','t'],
  ['unit','Unit','Item Details','t'],
  ['inv','No. of Invoices','Sales','n'],
  ['avg','Avg Sale Rate','Sales','n'],
  ['days','Days Since Last Sale','Sales','n'],
];
$modalGroups = ['Item Details'=>'#7d7898','Sales'=>'#12945a','Stock'=>'#3b78e7','Status'=>'#d6453b'];
$defaultHidden = ['code','cat','unit','inv','avg','days'];

/* ---------------- Period (GET) ---------------- */
$today = '2026-10-28'; $fyStart = '2026-04-01';
$from = (isset($_GET['from']) && preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['from'])) ? $_GET['from'] : $fyStart;
$to   = (isset($_GET['to'])   && preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['to']))   ? $_GET['to']   : $today;
if ($from > $to) { $t = $from; $from = $to; $to = $t; }
$periodDays = max(1, (int)((new DateTime($from))->diff(new DateTime($to))->days) + 1);

/* ---------------- FAKE DATA (replace with DB query later) ----------------
   Item: name, code, category, unit, purchase rate.  Sold qty/amount must come from sales invoices between $from and $to. */
$items = [
 ['Natural Rubber Sheet 2mm','RB001','Sheets','Kg',210],['Natural Rubber Sheet 5mm','RB002','Sheets','Kg',260],
 ['Neoprene Sheet 3mm','RB003','Sheets','Kg',340],['EPDM Sheet 4mm','RB004','Sheets','Kg',320],
 ['Silicone Rubber Sheet 2mm','RB005','Sheets','Kg',780],['Nitrile Rubber Sheet 3mm','RB006','Sheets','Kg',410],
 ['Foam Rubber Sheet 10mm','RB007','Sheets','Sqm',190],['Rubber Floor Mat 3x5 ft','RB008','Mats','Pcs',520],
 ['Rubber Gasket 50mm','RB009','Gaskets','Pcs',35],['Rubber Gasket 100mm','RB010','Gaskets','Pcs',60],
 ['O-Ring 20mm (Box of 100)','RB011','Seals','Box',480],['O-Ring 35mm (Box of 100)','RB012','Seals','Box',640],
 ['Oil Seal 25x40','RB013','Seals','Pcs',55],['Oil Seal 40x62','RB014','Seals','Pcs',90],
 ['Rubber Hose 1 inch','RB015','Hoses','Mtr',110],['Rubber Hose 2 inch','RB016','Hoses','Mtr',185],
 ['V-Belt A-42','RB017','Belts','Pcs',130],['V-Belt B-60','RB018','Belts','Pcs',170],
 ['Conveyor Belt 2 Ply','RB019','Belts','Mtr',620],['Rubber Cord 6mm','RB020','Cords','Mtr',18],
 ['Rubber Bush Small','RB022','Bushes','Pcs',22],['Rubber Bush Large','RB023','Bushes','Pcs',48],
 ['Anti-Vibration Pad','RB026','Pads','Pcs',95],['Tyre Tube 16 inch','RB027','Tubes','Pcs',260],
 ['Rubber Solution 1 L','RB028','Adhesives','Ltr',140],['Rubber Cement 5 L','RB029','Adhesives','Can',590],
];
mt_srand(4421 + crc32($from.$to) % 1000);
$rows = [];
foreach ($items as $it) {
  $rate = $it[4];
  $monthly = mt_rand(0, 9) < 2 ? 0 : mt_rand(1, 60);           /* some items did not sell at all */
  $q = (int)round($monthly * $periodDays / 30 * mt_rand(40, 130) / 100);
  if (mt_rand(0, 9) < 1) $q = 0;
  $stock = mt_rand(0, 9) < 1 ? 0 : mt_rand(10, 300);
  $sale = round($rate * mt_rand(112, 135) / 100);
  $amt = $q * $sale; $inv = $q ? mt_rand(1, max(1, min(25, (int)ceil($q / 3)))) : 0;
  if ($q > 0) {
    $ls = new DateTime($to); $ls->modify('-'.mt_rand(0, min($periodDays - 1, 60)).' day'); $last = $ls->format('Y-m-d');
  } elseif (mt_rand(0, 9) < 2) { $last = ''; }
  else { $ls = new DateTime($from); $ls->modify('-'.mt_rand(5, 150).' day'); $last = $ls->format('Y-m-d'); }
  $days = $last ? (int)((new DateTime($today))->diff(new DateTime($last))->days) : 99999;
  $status = $q == 0 ? 'No Sale' : ($q <= 5 ? 'Very Slow' : 'Slow');
  $rows[] = ['name'=>$it[0],'code'=>$it[1],'cat'=>$it[2],'unit'=>$it[3],'soldq'=>$q,'amt'=>$amt,'stock'=>$stock,'stockv'=>$stock*$rate,
             'last'=>$last,'status'=>$status,'inv'=>$inv,'avg'=>$q?round($amt/$q):0,'days'=>$days];
}
/* least selling first: lowest qty sold, then lowest amount */
usort($rows, function($a,$b){ return [$a['soldq'],$a['amt'],$a['name']] <=> [$b['soldq'],$b['amt'],$b['name']]; });
$rows = array_slice($rows, 0, 20);   /* show the 20 least selling items; remove to list all */
foreach ($rows as $i => &$r) { $r['rank'] = $i + 1; } unset($r);
/* -------------------------------------------------------------------- */
$catNames = array_values(array_unique(array_column($rows,'cat'))); sort($catNames);
$fy = '2026-27';

function inr($v){ $neg=$v<0; $v=abs($v); $i=(string)(int)round($v); $l=substr($i,-3); $r=substr($i,0,-3);
  if($r!=='') $l=preg_replace('/\B(?=(\d{2})+(?!\d))/',',',$r).','.$l; return ($neg?'-':'').$l; }
function dmy($d){ return $d ? date('d-m-Y', strtotime($d)) : 'Never'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Least Selling Items Report | HisabKitab</title>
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
.bnav{display:none;} 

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
.sv-bar form{display:contents;}
.sv-field{position:relative;}
.sv-field>i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--primary);font-size:13px;pointer-events:none;}
.sv-field select,.sv-field input{height:40px;border:1px solid var(--border);border-radius:10px;background:#fff;color:var(--text);font:600 12.5px 'Plus Jakarta Sans',sans-serif;padding:0 12px 0 34px;}
.sv-field select{min-width:170px;max-width:240px;} .sv-field input[type=search]{width:250px;} .sv-field input[type=date]{width:160px;}
.sv-field select:focus,.sv-field input:focus{outline:none;border-color:var(--primary-mid);box-shadow:0 0 0 3px rgba(109,91,208,.12);}
.sv-right{margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;}
.sv-btn{display:inline-flex;align-items:center;gap:7px;height:40px;padding:0 14px;border-radius:10px;border:1px solid var(--border);background:#fff;color:var(--text);font-size:12.5px;font-weight:700;}
.sv-btn:hover{border-color:var(--primary-mid);color:var(--primary);background:var(--primary-light);}
.sv-btn.main{background:var(--primary);border-color:var(--primary);color:#fff;} .sv-btn.main:hover{background:var(--primary-dark);}
.sv-btn b{background:rgba(255,255,255,.22);border-radius:8px;padding:0 7px;font-size:11px;}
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
.nm{font-weight:700;display:flex;align-items:center;gap:10px;} .nm small{display:block;font-size:10.5px;color:var(--muted);font-weight:600;}
.ic{width:30px;height:30px;border-radius:9px;background:var(--primary-light);color:var(--primary-dark);display:flex;align-items:center;justify-content:center;font-size:11.5px;font-weight:800;flex-shrink:0;}
.sv td.vl{font-weight:800;color:var(--primary-dark);} .sv td.sa{color:var(--red);font-weight:800;} .sv td.zero{color:#b9b4cf;} .sv td.g{color:var(--text);font-weight:700;}
.chip{display:inline-flex;align-items:center;gap:6px;border-radius:20px;padding:3px 11px;font-size:11px;font-weight:800;}
.chip::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor;}
.chip.NoSale{background:#fdeeed;color:var(--red);} .chip.VerySlow{background:#fff3e3;color:var(--amber);} .chip.Slow{background:#e8f0fe;color:var(--blue);}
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
  .sv-top{flex-wrap:nowrap;gap:8px;}
  .sv-title{flex:1;min-width:0;font-size:14.5px;}
  .sv-pin{width:32px;height:32px;font-size:16px;}
  .sv-stats{gap:8px;}
  .sv-stat{padding:10px;gap:8px;border-left-width:3px;}
  .sv-stat .si{width:30px;height:30px;border-radius:9px;font-size:12px;}
  .sv-stat span.l{font-size:10.5px;}
  .sv-stat b{font-size:14px;}
  .sv-bar{padding:10px;gap:8px;}
  .sv-field,.sv-field select,.sv-field input,.sv-field input[type=search],.sv-field input[type=date]{width:100%;min-width:0;max-width:none;}
  .sv-field.d{flex:1 1 calc(50% - 4px);}
  .sv-right{width:100%;margin-left:0;flex-wrap:nowrap;} .sv-btn{flex:1;justify-content:center;min-width:0;padding:0 8px;}
  .sv-wrap{max-height:none;min-height:0;}
  .sv th,.sv td{padding:0 10px;}
  .sv td.p,.sv thead th.p{min-width:150px;max-width:150px;}
  .sv td.p .ic{display:none;}
  .sv td.p .nm{white-space:normal;line-height:1.25;font-size:12px;}
  .sv td.p{height:52px;}
  .sv-foot{padding:10px;} .sv-pg{width:100%;justify-content:space-between;}
  .cm-grid{grid-template-columns:1fr 1fr;}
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
.sx .sv-stat:nth-child(4){background:linear-gradient(120deg,#f3edff,#ece3fd);}
.sx .sv-stat:nth-child(1){border-radius:12px 0 0 12px;}.sx .sv-stat:nth-child(4){border-radius:0 12px 12px 0;}
.sx .sv-stat:nth-child(1) .si{background:#ddd0f7;color:var(--x-purple);}.sx .sv-stat:nth-child(1) span.l{color:var(--x-navy);}
.sx .sv-stat:nth-child(2) .si{background:#bdeedb;color:#0b8f64;}.sx .sv-stat:nth-child(2) span.l{color:#0b8f64;}
.sx .sv-stat:nth-child(3) .si{background:#cfe0fd;color:#2b6be0;}.sx .sv-stat:nth-child(3) span.l{color:#2b6be0;}
.sx .sv-stat:nth-child(4) .si{background:#d9c9f7;color:#6a35c4;}.sx .sv-stat:nth-child(4) span.l{color:#6a35c4;}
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
 .sx .sv td.p .nm{white-space:normal;line-height:1.25;word-break:break-word;font-size:11px;}
 .sx .sv td.p .ic,.sx .sv td.p .nm small{display:none;}
 .sx .sv th,.sx .sv td{padding:0 8px;}
}
.cm{font-family:'Plus Jakarta Sans','Segoe UI',Roboto,Arial,sans-serif;border-radius:14px;}
.cm-h b{color:#1b1f4f;font-weight:800;font-size:14px;}.cm-h small{font-size:11px;}
.cm label{font-size:12px;border-color:#e8e4f5;border-radius:9px;color:#1b1f4f;}.cm label:hover{background:#f4effd;}
.cm input{accent-color:#6a35c4;}
.cm-f{background:#faf9fe;border-top:1px solid #eeebf8;}
.cm .sv-btn{height:32px;border-radius:9px;padding:0 13px;font-size:12px;font-weight:700;border:1px solid #e8e4f5;background:#fff;color:#1b1f4f;display:inline-flex;align-items:center;gap:7px;}
.cm .sv-btn:hover{border-color:#6a35c4;color:#6a35c4;background:#fff;}
.cm .sv-btn.main{border:none;color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);box-shadow:0 5px 12px rgba(91,47,179,.28);}
.cm .sv-btn.main:hover{color:#fff;filter:brightness(1.07);}
.sx .chip.Goods{background:#e3f7ee;color:#0b8f64;}.sx .chip.Service{background:#e5eefe;color:#2b6be0;}
.sx .gt{display:inline-block;background:#efe8fc;color:#6a35c4;border-radius:999px;padding:2px 9px;font-size:10px;font-weight:800;}
.sx .sv td.g{font-weight:700;color:#1b1f4f;}
.sx .sv td.vl{color:#1b1f4f;font-weight:800;}
@media(max-width:768px){
 .sx .sv-bar{gap:8px;padding:8px;}
 .sx .sv-bar>.sv-field:nth-of-type(3),.sx .sv-bar>.sv-field:nth-of-type(2){flex:1 1 calc(50% - 4px);width:auto;min-width:0;}
 .sx .sv-bar>.sv-field:nth-of-type(3) select,.sx .sv-bar>.sv-field:nth-of-type(2) select{width:100%;padding-left:28px;}
 .sx .sv-stat span.l{white-space:normal;line-height:1.2;}
 .sx .sv-stat b{font-size:13px;}
 .sx .sv-wrap{-webkit-overflow-scrolling:touch;}
 .sx .sv td,.sx .sv th{font-size:10.5px;}
 .sx .sv tfoot td{font-size:10.5px;}
 .sx .sv-foot{padding:8px 10px;}
}
/* stat tints: sales mint, COGS blue, profit mint, margin lilac */
.sx .sv-stat:nth-child(2){background:linear-gradient(120deg,#eaf2ff,#e2edff);}
.sx .sv-stat:nth-child(2) .si{background:#cfe0fd;color:#2b6be0;}.sx .sv-stat:nth-child(2) span.l{color:#2b6be0;}
.sx .sv-stat:nth-child(3){background:linear-gradient(120deg,#e7faf2,#dff5ec);}
.sx .sv-stat:nth-child(3) .si{background:#bdeedb;color:#0b8f64;}.sx .sv-stat:nth-child(3) span.l{color:#0b8f64;}
.sx .sv-stat:nth-child(1) .si{background:#bdeedb;color:#0b8f64;}.sx .sv-stat:nth-child(1) span.l{color:#0b8f64;}
/* date range form + Apply */
.sx .sv-field.d input{width:132px;padding:0 6px 0 28px;}
.sx .sv-field input[type=search]{width:215px;}
.sx .sv-field select{min-width:140px;}
.sx .sv-bar form .sv-btn.main{background:linear-gradient(135deg,#12c68c,#0a9f68);box-shadow:0 5px 12px rgba(14,166,107,.28);}
.sx .sv-bar form .sv-btn.main:hover{color:#fff;filter:brightness(1.07);}
.sx .sv td.g{color:#1b1f4f;font-weight:700;}
.sx .sv td.gr{color:#0b8f64;font-weight:800;}
.sx .sv td.sa{color:#e0242f;font-weight:800;}
.sx .chip.HighMargin{background:#e3f7ee;color:#0b8f64;}.sx .chip.Normal{background:#e5eefe;color:#2b6be0;}.sx .chip.LowMargin{background:#fff1de;color:#c76a14;}.sx .chip.Loss{background:#fde7e9;color:#e0242f;}
@media(max-width:768px){
 .sx .sv-field.d{flex:1 1 calc(50% - 4px);width:auto;}
 .sx .sv-field.d input,.sx .sv-field input[type=search]{width:100%;}
 .sx .sv-bar form .sv-btn.main{flex:1 1 100%;width:100%;}
 .sx .sv-bar>.sv-field:nth-of-type(2),.sx .sv-bar>.sv-field:nth-of-type(3){flex:1 1 calc(50% - 4px);width:auto;min-width:0;}
 .sx .sv-bar>.sv-field:nth-of-type(2) select,.sx .sv-bar>.sv-field:nth-of-type(3) select{width:100%;padding-left:28px;}
}
/* stat tints: items listed lilac, no sale red, qty sold mint, stock locked amber */
.sx .sv-stat:nth-child(1){background:linear-gradient(120deg,#f3edff,#ece3fd);}
.sx .sv-stat:nth-child(1) .si{background:#d9c9f7;color:#6a35c4;}.sx .sv-stat:nth-child(1) span.l{color:#6a35c4;}
.sx .sv-stat:nth-child(2){background:linear-gradient(120deg,#fdeeee,#fbe4e4);}
.sx .sv-stat:nth-child(2) .si{background:#f8c9c9;color:#e0242f;}.sx .sv-stat:nth-child(2) span.l{color:#e0242f;}
.sx .sv-stat:nth-child(3){background:linear-gradient(120deg,#e7faf2,#dff5ec);}
.sx .sv-stat:nth-child(3) .si{background:#bdeedb;color:#0b8f64;}.sx .sv-stat:nth-child(3) span.l{color:#0b8f64;}
.sx .sv-stat:nth-child(4){background:linear-gradient(120deg,#fff4e6,#ffebd3);}
.sx .sv-stat:nth-child(4) .si{background:#fbd9b0;color:#e8780f;}.sx .sv-stat:nth-child(4) span.l{color:#c76a14;}
.sx .chip.NoSale{background:#fde7e9;color:#e0242f;}.sx .chip.VerySlow{background:#fff1de;color:#c76a14;}.sx .chip.Slow{background:#e5eefe;color:#2b6be0;}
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
<style>
.si-rel{position:relative;}
.si-cols-btn{height:32px;border:none;border-radius:9px;padding:0 12px;font-size:12px;font-weight:700;color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);display:flex;align-items:center;gap:7px;box-shadow:0 5px 12px rgba(91,47,179,.28);cursor:pointer;font-family:inherit;}
.si-pop{position:absolute;top:38px;left:0;background:#fff;border:1px solid #e8e4f5;border-radius:11px;box-shadow:0 12px 28px rgba(60,40,130,.18);min-width:190px;z-index:1300;display:none;padding:4px 0;}
.si-pop.show{display:block;}
.si-colpanel{min-width:220px;max-height:300px;overflow-y:auto;}
.si-cv-title{font-size:10.5px;font-weight:800;color:#6a35c4;padding:6px 12px;border-bottom:1px solid #e8e4f5;text-transform:uppercase;letter-spacing:.3px;}
.si-cv-item{display:flex;align-items:center;gap:8px;padding:5px 12px;font-size:12px;font-weight:600;}
.si-cv-item:hover{background:#f8f6fe;}
.si-cv-item input{width:14px;height:14px;accent-color:#6a35c4;cursor:pointer;}
.si-cv-item label{cursor:pointer;flex:1;}
.sx .sv th.sn,.sx .sv td.sn{position:sticky;left:0;z-index:2;width:56px;min-width:56px;max-width:56px;text-align:center;background:#fff;color:#6e7399;font-weight:700;padding-left:4px;padding-right:4px;cursor:default;}
.sx .sv thead th.sn{z-index:5;background:#0d817c;color:#fff;font-size:11px;}
.sx .sv tfoot td.sn{z-index:5;background:#ebe7fa;}
.sx .sv td.p,.sx .sv thead th.p{left:56px !important;}
@media(max-width:768px){.si-rel{flex:0 0 auto;}.si-colpanel{left:0;right:auto;min-width:200px;}
.sx .sv th.sn,.sx .sv td.sn{width:46px;min-width:46px;max-width:46px;}.sx .sv thead th.sn{font-size:9px;line-height:1.1;white-space:normal;padding:0 2px;}.sx .sv td.p,.sx .sv thead th.p{left:46px !important;}}
</style>
<style>@media screen{.sx .sv-wrap{max-height:calc(100vh - 120px) !important;min-height:0 !important;overflow:auto !important;}}.sx .sv tfoot td.sn{background:#f1fbf8 !important;border-top:2px solid #bfe7de;}</style>
</head>
<body>
<div class="overlay-bg" id="overlayBg"></div>
<div class="app">

<?php include 'components/company_insider_sidebar.php'; ?>

<div class="main" id="mainWrap">

  <?php include 'components/company_insider_header.php'; ?>

  <div class="content sx">

    <div class="sv-top">
      <a class="sv-back" href="reports_module.php" aria-label="Back to reports"><i class="fa-solid fa-chevron-left"></i></a>
      <div class="sv-head-ic"><i class="fa-solid fa-arrow-down-wide-short"></i></div>
      <div class="sv-title">Least Selling Items Report<small><?php echo htmlspecialchars($company_name); ?> &nbsp;•&nbsp; <?php echo date('d-m-Y',strtotime($from)); ?> to <?php echo date('d-m-Y',strtotime($to)); ?></small></div>
      <button type="button" class="sv-pin" id="svPin" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-star"></i></button>
    </div>

      <div class="sv-bar">
        <form method="get" id="pForm">
          <div class="sv-field d"><i class="fa-regular fa-calendar"></i><input type="date" name="from" value="<?php echo $from; ?>" aria-label="From date"></div>
          <div class="sv-field d"><i class="fa-regular fa-calendar-check"></i><input type="date" name="to" value="<?php echo $to; ?>" aria-label="To date"></div>
          <button type="submit" class="sv-btn main"><i class="fa-solid fa-rotate"></i> Apply</button>
        </form>
        <div class="sv-field"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="svQ" placeholder="Search item, code or category" autocomplete="off" aria-label="Search"></div>
        <div class="sv-field"><i class="fa-solid fa-tags"></i>
          <select id="svCat" aria-label="Select category"><option value="">All categories</option>
            <?php foreach($catNames as $nm): ?><option><?php echo htmlspecialchars($nm); ?></option><?php endforeach; ?></select></div>
        <div class="sv-field"><i class="fa-solid fa-gauge-simple"></i>
          <select id="svStat" aria-label="Select status"><option value="">All status</option><option value="No Sale">No sale</option><option value="Very Slow">Very slow</option><option value="Slow">Slow</option></select></div>
        <div class="si-rel"><button type="button" class="si-cols-btn" id="svCols"><i class="fa-solid fa-table-columns"></i> Columns<b id="svColN" style="display:none">0</b></button>
          <div class="si-pop si-colpanel" id="colVisPanel"><div class="si-cv-title">Show / Hide Columns</div>
          <?php foreach($cols as $c): ?><div class="si-cv-item"><input type="checkbox" data-ck="<?php echo $c[0]; ?>" id="cvk_<?php echo $c[0]; ?>"><label for="cvk_<?php echo $c[0]; ?>"><?php echo $c[1]; ?></label></div><?php endforeach; ?>
        </div></div>
        <button type="button" class="sv-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
      </div>


    <div class="sv-stats">
      <div class="sv-stat" style="--c:#6d5bd0"><span class="si"><i class="fa-solid fa-arrow-down-wide-short"></i></span><div><span class="l">Items listed</span><b id="stL">0</b></div></div>
      <div class="sv-stat" style="--c:#d6453b"><span class="si"><i class="fa-solid fa-ban"></i></span><div><span class="l">No sale in period</span><b id="stN">0</b></div></div>
      <div class="sv-stat" style="--c:#12945a"><span class="si"><i class="fa-solid fa-cart-shopping"></i></span><div><span class="l">Total qty sold</span><b id="stQ">0</b></div></div>
      <div class="sv-stat" style="--c:#f58a3c"><span class="si"><i class="fa-solid fa-lock"></i></span><div><span class="l">Stock value locked</span><b id="stV">0</b></div></div>
    </div>

    <div class="sv-card">
      <div class="sv-wrap">
        <table class="sv" id="svTable">
          <thead><tr>
            <th class="p" data-sort="name">Name <i class="fa-solid fa-sort s"></i></th>
            <?php foreach($cols as $c): ?><th data-k="<?php echo $c[0]; ?>" class="<?php echo $c[3]==='n'?'r':''; ?>"><?php echo $c[1]; ?> <i class="fa-solid fa-sort s"></i></th><?php endforeach; ?>
          </tr></thead>
          <tbody id="svBody">
            <?php foreach($rows as $r): ?>
            <tr data-cat="<?php echo htmlspecialchars($r['cat']); ?>" data-status="<?php echo $r['status']; ?>" data-s="<?php echo htmlspecialchars(strtolower($r['name'].' '.$r['code'].' '.$r['cat'])); ?>">
              <td class="p" data-v="<?php echo htmlspecialchars($r['name']); ?>"><div class="nm"><div><?php echo htmlspecialchars($r['name']); ?><small><?php echo $r['code'].' • '.htmlspecialchars($r['cat']); ?></small></div></div></td>
              <?php foreach($cols as $c): $k=$c[0]; $v=$r[$k]; $cls=$c[3]==='n'?'r':'m'; $out=htmlspecialchars($v);
                if($k==='soldq'){ $cls='r'.($v==0?' sa':' vl'); $out=inr($v); }
                elseif($k==='amt'){ $cls='r'.($v==0?' zero':' g'); $out=inr($v); }
                elseif($k==='stock'){ $cls='r'.($v==0?' zero':' g'); $out=inr($v); }
                elseif($k==='stockv'){ $cls='r vl'; $out=inr($v); }
                elseif($k==='inv'){ $cls='r'.($v==0?' zero':' g'); $out=inr($v); }
                elseif($k==='avg'){ $cls='r'.($v==0?' zero':' g'); $out=$v?inr($v):'—'; }
                elseif($k==='days'){ $cls='r'.($v>=60?' sa':' g'); $out=$v==99999?'—':inr($v); }
                elseif($k==='last'){ $cls='m'; $out=dmy($v); }
                elseif($k==='status'){ $cls=''; $out='<span class="chip '.str_replace(' ','',$v).'">'.($v==='No Sale'?'No sale':($v==='Very Slow'?'Very slow':'Slow')).'</span>'; } ?>
              <td data-k="<?php echo $k; ?>" data-v="<?php echo htmlspecialchars($v); ?>" class="<?php echo $cls; ?>"><?php echo $out; ?></td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot><tr><td class="p">Total</td>
            <?php foreach($cols as $c): ?><td data-k="<?php echo $c[0]; ?>" class="<?php echo $c[3]==='n'?'r':''; ?>"></td><?php endforeach; ?></tr></tfoot>
        </table>
        <div class="sv-empty" id="svEmpty"><div class="ei"><i class="fa-solid fa-boxes-stacked"></i></div><b>There are no records to display</b><span>No item matches your filters.</span></div>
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
        <span class="sv-note">Items ranked by lowest quantity sold in the selected period (#1 = least selling). No sale = nothing sold, Very slow = 5 or fewer sold, Slow = the rest. Stock value locked = current stock × purchase rate. Click a heading to sort. Use Columns to show Code, Category, Unit, Invoices, Avg rate and Days since last sale.</span>
      </div>
    </div>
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
var NUMK=['soldq','amt','stock','stockv','inv','avg','days'];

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

/* ---------- Table logic ---------- */
(function(){
  var T=$('svTable'), body=$('svBody'), KEY='hk_leastsell_cols1';
  var ALLK=[].map.call(T.querySelectorAll('thead [data-k]'),function(t){return t.dataset.k;}), vis;
  try{ vis=JSON.parse(localStorage.getItem(KEY)); }catch(e){}
  if(!Array.isArray(vis)) vis=ALLK.filter(function(k){return DEFAULT_HIDDEN.indexOf(k)<0;});
  vis=vis.filter(function(k){return ALLK.indexOf(k)>-1;});
  function fmt(v){ return v.toLocaleString('en-IN',{maximumFractionDigits:0}); }

  /* ---- Pagination ---- */
  var per=25, page=1, PER_KEY='hk_leastsell_per';
  try{ var sp=localStorage.getItem(PER_KEY); if(sp) per=(sp==='all')?0:(parseInt(sp,10)||25); }catch(e){}
  $('svPer').value=per?String(per):'all';

  function paginate(){
    var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');});
    var total=rows.length, pages=per?Math.max(1,Math.ceil(total/per)):1;
    if(page>pages) page=pages;
    var s=per?(page-1)*per:0, e=per?Math.min(s+per,total):total;
    [].forEach.call(body.rows,function(r){ r.classList.remove('pg'); });
    rows.forEach(function(r,i){ r.classList.toggle('pg',i<s||i>=e); });
    $('svCount').textContent=total?('Showing '+(s+1)+'–'+e+' of '+total+' records'):('Showing 0 of '+body.rows.length+' records');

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
    $('svColN').textContent=vis.length+1;
    try{ localStorage.setItem(KEY,JSON.stringify(vis)); }catch(e){}
  }

  /* totals + stats for ALL filtered rows (not just current page) */
  var SUMK=['soldq','amt','stock','stockv','inv'];
  function recalc(){
    var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');}), S={}, none=0;
    SUMK.forEach(function(k){ S[k]=0; });
    rows.forEach(function(r){ SUMK.forEach(function(k){ S[k]+=parseFloat(r.querySelector('td[data-k="'+k+'"]').dataset.v)||0; }); if(r.dataset.status==='No Sale') none++; });
    SUMK.forEach(function(k){ T.querySelector('tfoot [data-k="'+k+'"]').textContent=fmt(S[k]); });
    $('stL').textContent=fmt(rows.length); $('stN').textContent=fmt(none); $('stQ').textContent=fmt(S.soldq); $('stV').textContent='₹ '+fmt(S.stockv);
    $('svEmpty').classList.toggle('show',rows.length===0);
    paginate();
  }

  function filter(){
    var q=$('svQ').value.trim().toLowerCase(), ca=$('svCat').value, st=$('svStat').value;
    [].forEach.call(body.rows,function(r){
      var hide=(q&&r.dataset.s.indexOf(q)<0)||(ca&&r.dataset.cat!==ca)||(st&&r.dataset.status!==st);
      r.classList.toggle('hide',!!hide); });
    page=1; recalc();
  }
  $('svQ').addEventListener('input',filter);
  ['svCat','svStat'].forEach(function(id){ $(id).addEventListener('change',filter); });

  /* sort */
  var sk=null, dir=1;
  T.querySelectorAll('thead th').forEach(function(th){
    th.addEventListener('click',function(){
      var k=th.dataset.k||'name'; dir=(sk===k)?-dir:1; sk=k;
      T.querySelectorAll('thead th').forEach(function(x){ x.classList.remove('asc','desc'); });
      th.classList.add(dir>0?'asc':'desc');
      var sel=k==='name'?'td.p':'td[data-k="'+k+'"]', rows=[].slice.call(body.rows);
      rows.sort(function(a,b){ var x=a.querySelector(sel).dataset.v, y=b.querySelector(sel).dataset.v;
        if(NUMK.indexOf(k)>-1) return ((parseFloat(x)||0)-(parseFloat(y)||0))*dir;
        if(x===''&&y!=='') return 1; if(y===''&&x!=='') return -1;
        return x.localeCompare(y,undefined,{numeric:true})*dir; });
      rows.forEach(function(r){ body.appendChild(r); });
      page=1; paginate(); });
  });

  /* columns modal */
  function closeM(){ $('cmBg').classList.remove('show'); }
  $('svCols').addEventListener('click',function(e){ e.stopPropagation(); var p=$('colVisPanel'); p.classList.toggle('show'); p.style.left='0'; p.style.right='auto'; if(p.classList.contains('show')){ var r=p.getBoundingClientRect(); if(r.right>window.innerWidth-8){ p.style.left='auto'; p.style.right='0'; } } });
  document.addEventListener('click',function(e){ var p=$('colVisPanel'); if(p&&!p.contains(e.target)) p.classList.remove('show'); });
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

  /* Pin (shared with Reports page) */
  var FAV='hk_rep_fav', ID='least-selling-items-report', pin=$('svPin');
  function lf(){ try{ var v=JSON.parse(localStorage.getItem(FAV)||'[]'); return Array.isArray(v)?v:[]; }catch(e){ return []; } }
  function paint(){ var on=lf().indexOf(ID)>-1; pin.classList.toggle('on',on); pin.firstElementChild.className=on?'fa-solid fa-star':'fa-regular fa-star'; }
  pin.addEventListener('click',function(){ var f=lf(), i=f.indexOf(ID); if(i>-1) f.splice(i,1); else f.unshift(ID);
    try{ localStorage.setItem(FAV,JSON.stringify(f)); }catch(e){} paint(); });

  paint(); applyCols(); recalc();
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
<script>
(function(){
  var T=document.querySelector('table.sv'); if(!T) return; var body=T.tBodies[0];
  function add(tr,tag,txt,cls){ var c=document.createElement(tag); c.className='sn'; c.textContent=txt; tr.insertBefore(c,tr.firstChild); }
  add(T.tHead.rows[0],'th','Serial No.');
  [].forEach.call(body.rows,function(r){ add(r,'td',''); });
  if(T.tFoot) [].forEach.call(T.tFoot.rows,function(r){ add(r,'td',''); });
  function num(){ var n=0; [].forEach.call(body.rows,function(r){ var c=r.cells[0]; if(!c||!c.classList.contains('sn')) return; if(r.classList.contains('hide')){ c.textContent=''; } else { c.textContent=++n; } }); }
  var q=false; function sched(){ if(q) return; q=true; setTimeout(function(){ q=false; num(); },0); }
  new MutationObserver(sched).observe(body,{childList:true});
  new MutationObserver(sched).observe(body,{attributes:true,attributeFilter:['class'],subtree:true});
  num();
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