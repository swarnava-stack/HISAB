<?php
$company_name = "OM RUBBER AGENCY";
$phone = "+91 9978478401";
$active_page = "reports";
$page_title = "Item wise Profit Report";

/* ---------------- Columns: [key, label, modal group, type] (table order) ---------------- */
$cols = [
  ['soldq','Qty Sold','Sales','n'],
  ['amt','Sales Amount','Sales','n'],
  ['cogs','Cost of Goods Sold','Cost & Profit','n'],
  ['profit','Gross Profit','Cost & Profit','n'],
  ['margin','Margin %','Cost & Profit','n'],
  ['status','Status','Status','t'],
  /* optional extras (hidden by default) */
  ['code','Item Code','Item Details','t'],
  ['cat','Category','Item Details','t'],
  ['unit','Unit','Item Details','t'],
  ['inv','No. of Invoices','Sales','n'],
  ['avg','Avg Sale Rate','Sales','n'],
  ['acost','Avg Cost Rate','Cost & Profit','n'],
  ['ppu','Profit per Unit','Cost & Profit','n'],
  ['share','Profit Share %','Cost & Profit','n'],
];
$modalGroups = ['Item Details'=>'#7d7898','Sales'=>'#12945a','Cost & Profit'=>'#3b78e7','Status'=>'#d6453b'];
$defaultHidden = ['code','cat','unit','inv','avg','acost','ppu','share'];

/* ---------------- Period (GET) ---------------- */
$today = '2026-10-28'; $fyStart = '2026-04-01';
$from = (isset($_GET['from']) && preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['from'])) ? $_GET['from'] : $fyStart;
$to   = (isset($_GET['to'])   && preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['to']))   ? $_GET['to']   : $today;
if ($from > $to) { $t = $from; $from = $to; $to = $t; }
$periodDays = max(1, (int)((new DateTime($from))->diff(new DateTime($to))->days) + 1);

/* ---------------- FAKE DATA (replace with DB query later) ----------------
   Item: name, code, category, unit, purchase (cost) rate.
   Sold qty / sales amount come from sales invoices between $from and $to; cost = qty x purchase/average cost rate. */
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
mt_srand(6613 + crc32($from.$to) % 1000);
$rows = []; $totProfit = 0;
foreach ($items as $it) {
  $rate = $it[4];
  $monthly = mt_rand(3, 120);
  $q = (int)round($monthly * $periodDays / 30 * mt_rand(60, 140) / 100);
  if ($q <= 0) continue;                                   /* only items that actually sold */
  $sale = round($rate * mt_rand(94, 142) / 100, 2);        /* a few items sell below cost -> loss */
  $amt = round($q * $sale); $cogs = $q * $rate; $profit = $amt - $cogs; $totProfit += $profit;
  $inv = mt_rand(max(1, (int)ceil($q / 12)), max(1, min(120, (int)ceil($q / 2))));
  $margin = $amt ? round($profit / $amt * 100, 1) : 0;
  $rows[] = ['name'=>$it[0],'code'=>$it[1],'cat'=>$it[2],'unit'=>$it[3],'soldq'=>$q,'amt'=>$amt,'cogs'=>$cogs,'profit'=>$profit,
             'margin'=>$margin,'status'=>'','inv'=>$inv,'avg'=>round($sale,2),'acost'=>$rate,'ppu'=>round($profit/$q,2),'share'=>0];
}
/* most profitable first */
usort($rows, function($a,$b){ return [$b['profit'],$a['name']] <=> [$a['profit'],$b['name']]; });
foreach ($rows as &$r) {
  $m = $r['margin'];
  $r['status'] = $m < 0 ? 'Loss' : ($m < 10 ? 'Low Margin' : ($m < 25 ? 'Normal' : 'High Margin'));
  $r['share'] = $totProfit ? round($r['profit'] / $totProfit * 100, 1) : 0;
} unset($r);
/* -------------------------------------------------------------------- */
$catNames = array_values(array_unique(array_column($rows,'cat'))); sort($catNames);

function inr($v){ $neg=$v<0; $v=abs($v); $i=(string)(int)round($v); $l=substr($i,-3); $r=substr($i,0,-3);
  if($r!=='') $l=preg_replace('/\B(?=(\d{2})+(?!\d))/',',',$r).','.$l; return ($neg?'-':'').$l; }
function inr2($v){ $neg=$v<0; $v=abs($v); $p=explode('.',number_format($v,2,'.',''));
  return ($neg?'-':'').inr((int)$p[0]).'.'.$p[1]; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Item wise Profit Report | HisabKitab</title>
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
.ic{width:30px;height:30px;border-radius:9px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;}
.sv td.vl{font-weight:800;color:var(--primary-dark);} .sv td.sa{color:var(--red);font-weight:800;} .sv td.zero{color:#b9b4cf;} .sv td.g{color:var(--text);font-weight:700;} .sv td.gr{color:var(--green);font-weight:800;}
.chip{display:inline-flex;align-items:center;gap:6px;border-radius:20px;padding:3px 11px;font-size:11px;font-weight:800;}
.chip::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor;}
.chip.HighMargin{background:#e6f6ee;color:var(--green);} .chip.Normal{background:#e8f0fe;color:var(--blue);} .chip.LowMargin{background:#fff3e3;color:var(--amber);} .chip.Loss{background:#fdeeed;color:var(--red);}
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
      <a class="sv-back" href="reports_module.php" aria-label="Back to reports"><i class="fa-solid fa-chevron-left"></i></a>
      <div class="sv-head-ic"><i class="fa-solid fa-chart-line"></i></div>
      <div class="sv-title">Item wise Profit Report<small><?php echo htmlspecialchars($company_name); ?> &nbsp;•&nbsp; <?php echo date('d-m-Y',strtotime($from)); ?> to <?php echo date('d-m-Y',strtotime($to)); ?></small></div>
      <button type="button" class="sv-pin" id="svPin" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-star"></i></button>
    </div>

    <div class="sv-stats">
      <div class="sv-stat" style="--c:#12945a"><span class="si"><i class="fa-solid fa-indian-rupee-sign"></i></span><div><span class="l">Total sales</span><b id="stA">0</b></div></div>
      <div class="sv-stat" style="--c:#3b78e7"><span class="si"><i class="fa-solid fa-boxes-packing"></i></span><div><span class="l">Cost of goods sold</span><b id="stC">0</b></div></div>
      <div class="sv-stat" style="--c:#f58a3c"><span class="si"><i class="fa-solid fa-chart-line"></i></span><div><span class="l">Gross profit</span><b id="stP">0</b></div></div>
      <div class="sv-stat" style="--c:#6d5bd0"><span class="si"><i class="fa-solid fa-percent"></i></span><div><span class="l">Overall margin</span><b id="stM">0%</b></div></div>
    </div>

    <div class="sv-card">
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
        <div class="sv-field"><i class="fa-solid fa-scale-balanced"></i>
          <select id="svStat" aria-label="Select status"><option value="">All status</option><option value="High Margin">High margin</option><option value="Normal">Normal</option><option value="Low Margin">Low margin</option><option value="Loss">Loss</option></select></div>
        <div class="sv-right">
          <button type="button" class="sv-btn main" id="svCols"><i class="fa-solid fa-table-columns"></i> Columns <b id="svColN">0</b></button>
          <button type="button" class="sv-btn" id="svExcel"><i class="fa-solid fa-file-excel"></i> Excel</button>
          <button type="button" class="sv-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
        </div>
      </div>

      <div class="sv-wrap">
        <table class="sv" id="svTable">
          <thead><tr>
            <th class="p" data-sort="name">Name <i class="fa-solid fa-sort s"></i></th>
            <?php foreach($cols as $c): ?><th data-k="<?php echo $c[0]; ?>" class="<?php echo $c[3]==='n'?'r':''; ?>"><?php echo $c[1]; ?> <i class="fa-solid fa-sort s"></i></th><?php endforeach; ?>
          </tr></thead>
          <tbody id="svBody">
            <?php foreach($rows as $r): ?>
            <tr data-cat="<?php echo htmlspecialchars($r['cat']); ?>" data-status="<?php echo $r['status']; ?>" data-s="<?php echo htmlspecialchars(strtolower($r['name'].' '.$r['code'].' '.$r['cat'])); ?>">
              <td class="p" data-v="<?php echo htmlspecialchars($r['name']); ?>"><div class="nm"><span class="ic"><i class="fa-solid fa-cube"></i></span><div><?php echo htmlspecialchars($r['name']); ?><small><?php echo $r['code'].' • '.htmlspecialchars($r['cat']); ?></small></div></div></td>
              <?php foreach($cols as $c): $k=$c[0]; $v=$r[$k]; $cls=$c[3]==='n'?'r':'m'; $out=htmlspecialchars($v);
                if($k==='soldq'){ $cls='r g'; $out=inr($v); }
                elseif($k==='amt'){ $cls='r g'; $out=inr($v); }
                elseif($k==='cogs'){ $cls='r g'; $out=inr($v); }
                elseif($k==='profit'){ $cls='r'.($v>=0?' gr':' sa'); $out=inr($v); }
                elseif($k==='margin'){ $cls='r'.($v<0?' sa':' vl'); $out=number_format($v,1).'%'; }
                elseif($k==='inv'){ $cls='r g'; $out=inr($v); }
                elseif($k==='avg'||$k==='acost'){ $cls='r g'; $out=inr2($v); }
                elseif($k==='ppu'){ $cls='r'.($v>=0?' g':' sa'); $out=inr2($v); }
                elseif($k==='share'){ $cls='r'.($v<0?' sa':' g'); $out=number_format($v,1).'%'; }
                elseif($k==='status'){ $cls=''; $out='<span class="chip '.str_replace(' ','',$v).'">'.$v.'</span>'; } ?>
              <td data-k="<?php echo $k; ?>" data-v="<?php echo htmlspecialchars($v); ?>" class="<?php echo $cls; ?>"><?php echo $out; ?></td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot><tr><td class="p">Total</td>
            <?php foreach($cols as $c): ?><td data-k="<?php echo $c[0]; ?>" class="<?php echo $c[3]==='n'?'r':''; ?>"></td><?php endforeach; ?></tr></tfoot>
        </table>
        <div class="sv-empty" id="svEmpty"><div class="ei"><i class="fa-solid fa-chart-line"></i></div><b>There are no records to display</b><span>No item matches your filters.</span></div>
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
        <span class="sv-note">Gross profit = Sales amount − Cost of goods sold (qty sold × cost rate). Margin % = Gross profit ÷ Sales amount. Status: Loss below 0%, Low margin below 10%, Normal below 25%, High margin 25% and above. Most profitable item is listed first. Click a heading to sort. Use Columns to show Code, Category, Unit, Invoices, Avg sale / cost rate, Profit per unit and Profit share.</span>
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
var NUMK=['soldq','amt','cogs','profit','margin','inv','avg','acost','ppu','share'];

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
  var T=$('svTable'), body=$('svBody'), KEY='hk_itemprofit_cols1';
  var ALLK=[].map.call(T.querySelectorAll('thead [data-k]'),function(t){return t.dataset.k;}), vis;
  try{ vis=JSON.parse(localStorage.getItem(KEY)); }catch(e){}
  if(!Array.isArray(vis)) vis=ALLK.filter(function(k){return DEFAULT_HIDDEN.indexOf(k)<0;});
  vis=vis.filter(function(k){return ALLK.indexOf(k)>-1;});
  function fmt(v){ return v.toLocaleString('en-IN',{maximumFractionDigits:0}); }
  function fmt1(v){ return v.toLocaleString('en-IN',{minimumFractionDigits:1,maximumFractionDigits:1}); }

  /* ---- Pagination ---- */
  var per=25, page=1, PER_KEY='hk_itemprofit_per';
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
  var SUMK=['soldq','amt','cogs','profit','inv','share'];
  function recalc(){
    var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');}), S={};
    SUMK.forEach(function(k){ S[k]=0; });
    rows.forEach(function(r){ SUMK.forEach(function(k){ S[k]+=parseFloat(r.querySelector('td[data-k="'+k+'"]').dataset.v)||0; }); });
    var mg=S.amt?S.profit/S.amt*100:0;
    SUMK.forEach(function(k){ T.querySelector('tfoot [data-k="'+k+'"]').textContent=(k==='share')?fmt1(S[k])+'%':fmt(S[k]); });
    T.querySelector('tfoot [data-k="margin"]').textContent=fmt1(mg)+'%';
    $('stA').textContent='₹ '+fmt(S.amt); $('stC').textContent='₹ '+fmt(S.cogs); $('stP').textContent='₹ '+fmt(S.profit); $('stM').textContent=fmt1(mg)+'%';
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

  /* Excel (CSV): visible columns, all filtered rows (not only current page) */
  $('svExcel').addEventListener('click',function(){
    var heads=['Name'], keys=[];
    T.querySelectorAll('thead [data-k]').forEach(function(th){ if(vis.indexOf(th.dataset.k)>-1){ keys.push(th.dataset.k); heads.push(th.textContent.trim()); } });
    var out=[heads];
    [].forEach.call(body.rows,function(r){ if(r.classList.contains('hide')) return;
      var row=[r.querySelector('td.p').dataset.v]; keys.forEach(function(k){ row.push(r.querySelector('td[data-k="'+k+'"]').dataset.v); }); out.push(row); });
    var csv=out.map(function(r){ return r.map(function(c){ return '"'+String(c).replace(/"/g,'""')+'"'; }).join(','); }).join('\r\n');
    var a=document.createElement('a'); a.href=URL.createObjectURL(new Blob(['\ufeff'+csv],{type:'text/csv'})); a.download='item-wise-profit-report.csv'; a.click(); });

  /* Pin (shared with Reports page) */
  var FAV='hk_rep_fav', ID='item-wise-profit-report', pin=$('svPin');
  function lf(){ try{ var v=JSON.parse(localStorage.getItem(FAV)||'[]'); return Array.isArray(v)?v:[]; }catch(e){ return []; } }
  function paint(){ var on=lf().indexOf(ID)>-1; pin.classList.toggle('on',on); pin.firstElementChild.className=on?'fa-solid fa-star':'fa-regular fa-star'; }
  pin.addEventListener('click',function(){ var f=lf(), i=f.indexOf(ID); if(i>-1) f.splice(i,1); else f.unshift(ID);
    try{ localStorage.setItem(FAV,JSON.stringify(f)); }catch(e){} paint(); });

  paint(); applyCols(); recalc();
})();
</script>
</body>
</html>