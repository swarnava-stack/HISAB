<?php
$company_name = "OM RUBBER AGENCY";
$phone = "+91 9978478401";
$active_page = "reports";
$page_title = "Sales Summary - Party Wise";

$cols = [
['gstin','Party GSTIN','t'],['invoices','Invoices','n'],['qty','Qty (Kg)','n'],
['taxable','Taxable Value','n'],['cgst','CGST','n'],['sgst','SGST','n'],['igst','IGST','n'],['round','Round Off','n'],
['total','Sales Amount','n'],['credit','Credit Notes','n'],['net','Net Sales','n'],['received','Received','n'],['balance','Balance Due','n'],
['last','Last Invoice','d'],['status','Status','s'],
];
$defaultHidden = ['gstin','cgst','sgst','igst','round'];

$gst = [
'Sur Enterprise'=>['19AAFPS4821K1ZP',true],
'Datta Rubbers'=>['18AAGFD3345P1ZB',false],
'Deb Industries'=>['19AABCD7712M1Z3',true],
'M/S Manna Rubber Enterprise'=>['19AAEFM5509R1Z8',true],
'M/S S D Traders'=>['19AAHFS2268L1ZD',true],
];
$data = [
['2026-12-02','Datta Rubbers',510300,186,0],
['2026-12-02','Sur Enterprise',493500,185,0],
['2026-12-01','Deb Industries',1312500,188,500000],
['2026-11-24','Datta Rubbers',954844,190,954844],
['2026-11-23','Datta Rubbers',504000,184,504000],
['2026-11-23','Sur Enterprise',1291500,187,1291500],
['2026-11-17','Datta Rubbers',1125600,186,1125600],
['2026-11-17','Sur Enterprise',1396500,190,1396500],
['2026-11-17','Datta Rubbers',1396500,190,1396500],
['2026-11-15','M/S Manna Rubber Enterprise',790125,185,400000],
['2026-11-11','M/S S D Traders',1155000,192,1155000],
['2026-11-11','Sur Enterprise',1161300,188,1161300],
['2026-11-05','Sur Enterprise',2908500,189,2000000],
['2026-11-03','Deb Industries',441000,184,441000],
['2026-10-08','Datta Rubbers',945000,187,945000],
['2026-09-01','Sur Enterprise',630000,186,630000],
];
$cnotes = [
['Sur Enterprise',18500],['M/S S D Traders',11000],['M/S Manna Rubber Enterprise',14500],['Datta Rubbers',1330000],
['Deb Industries',21000],['Datta Rubbers',72000],['Sur Enterprise',245000],['M/S Manna Rubber Enterprise',9000],
['Deb Industries',16500],['M/S S D Traders',120000],['Datta Rubbers',38000],['Sur Enterprise',25000],
];
$today = new DateTime('today'); $todayIso = $today->format('Y-m-d');
$agg = [];
foreach ($gst as $pn=>$g) $agg[$pn] = ['party'=>$pn,'gstin'=>$g[0],'invoices'=>0,'qty'=>0,'taxable'=>0,'cgst'=>0,'sgst'=>0,'igst'=>0,'round'=>0,'total'=>0,'credit'=>0,'received'=>0,'last'=>'','overdue'=>false];
foreach ($data as $r) {
list($dt,$party,$tot,$rate,$rec) = $r;
$intra = $gst[$party][1];
$tx = round($tot/1.05,2); $tax = round($tx*0.05,2);
$cg = $intra ? round($tax/2,2) : 0; $sg = $intra ? round($tax-$cg,2) : 0; $ig = $intra ? 0 : $tax;
$a = &$agg[$party];
$a['invoices']++; $a['qty'] += round($tx/$rate); $a['taxable'] += $tx; $a['cgst'] += $cg; $a['sgst'] += $sg; $a['igst'] += $ig;
$a['round'] += round($tot-$tx-$tax,2); $a['total'] += $tot; $a['received'] += $rec;
if ($dt > $a['last']) $a['last'] = $dt;
if (round($tot-$rec,2) > 0 && date('Y-m-d',strtotime($dt.' +30 days')) < $todayIso) $a['overdue'] = true;
unset($a);
}
foreach ($cnotes as $cn) $agg[$cn[0]]['credit'] += round($cn[1]*1.05,2);
$rows = [];
foreach ($agg as $a) {
$a['net'] = round($a['total']-$a['credit'],2);
$a['balance'] = round($a['total']-$a['received'],2);
$a['status'] = $a['balance']<=0 ? 'Clear' : ($a['overdue'] ? 'Overdue' : 'Due');
foreach (['taxable','cgst','sgst','igst','round','total','credit','received'] as $k) $a[$k] = round($a[$k],2);
$rows[] = $a;
}
usort($rows, function($x,$y){ return $y['total'] <=> $x['total']; });
$statuses = ['Clear','Due','Overdue'];
$moneyKeys = ['taxable','cgst','sgst','igst','round','total','credit','net','received','balance'];

function inr2($v){ list($i,$d)=explode('.',number_format(abs($v),2,'.','')); $l=substr($i,-3); $r=substr($i,0,-3);
if($r!=='') $l=preg_replace('/\B(?=(\d{2})+(?!\d))/',',',$r).','.$l; return ($v<0?'-':'').$l.'.'.$d; }
function inr0($v){ $i=(string)(int)round($v); $l=substr($i,-3); $r=substr($i,0,-3);
if($r!=='') $l=preg_replace('/\B(?=(\d{2})+(?!\d))/',',',$r).','.$l; return $l; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sales Summary - Party Wise | HisabKitab</title>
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
.sv-wrap{max-height:none;min-height:0;}
.sv th,.sv td{padding:0 10px;}
.sv td.p,.sv thead th.p{min-width:150px;max-width:150px;}
.sv td.p .ic{display:none;}
.sv td.p .nm{white-space:normal;line-height:1.25;font-size:12px;}
.sv td.p{height:52px;}
.sv-foot{padding:10px;} .sv-pg{width:100%;justify-content:space-between;}
}
@media(max-width:480px){.phone-text{display:none;}.dropdown-panel{right:-10px;min-width:210px;}}
@media(max-width:380px){.sv-stat .si{display:none;} .sv-stat b{font-size:13px;}}
@media print{
.sidebar,.topbar,.sv-bar,.sv-back,.sv-pin,.sv-stats{display:none!important;}
.main{margin:0;} .sv-wrap{max-height:none;overflow:visible;}
.sv tbody tr.pg{display:table-row;} .sv-foot .sv-pg{display:none;}
}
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
}
.sx .sv-stat:nth-child(3){background:linear-gradient(120deg,#fff4e6,#ffebd3);}
.sx .sv-stat:nth-child(3) .si{background:#fbd9b0;color:#e8780f;}.sx .sv-stat:nth-child(3) span.l{color:#c76a14;}
.sx .sv-bar{background:rgba(255,255,255,.85);border:1px solid var(--x-border);border-radius:12px;padding:7px 8px;gap:8px;margin-bottom:8px;box-shadow:var(--x-shadow);}
.sx .sv-field>i{left:11px;color:var(--x-navy);font-size:11px;}
.sx .sv-field select,.sx .sv-field input{height:32px;border-radius:9px;border:1px solid var(--x-border);font-size:12px;font-weight:600;color:var(--x-navy);padding:0 10px 0 30px;}
.sx .sv-field select{min-width:160px;}.sx .sv-field input{width:240px;}
.sx .sv-field select:focus,.sx .sv-field input:focus{border-color:var(--x-purple);box-shadow:0 0 0 3px rgba(106,53,196,.12);}
.sx .sv-btn{height:32px;border-radius:9px;padding:0 13px;font-size:12px;font-weight:700;color:var(--x-navy);border:1px solid var(--x-border);background:#fff;white-space:nowrap;}
.sx .sv-btn:hover{border-color:var(--x-purple);color:var(--x-purple);background:#fff;}
@media(max-width:768px){.sx .sv-field select,.sx .sv-field input{width:100%;min-width:0;}}
.sx .sv-note b{font-weight:800;}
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
<style>
@media screen{.sx .sv-wrap{max-height:calc(100vh - 120px) !important;min-height:0 !important;overflow:auto !important;}}
.sx .sv tfoot td.sn{background:#f1fbf8 !important;border-top:2px solid #bfe7de;}
.sx .sv thead tr.fr th{position:sticky;top:36px;z-index:3;height:38px;padding:5px 6px;background:#fff;color:var(--x-navy);cursor:default;border-bottom:1px solid #eeebf8;font-weight:500;}
.sx .sv thead tr.fr th:hover{background:#fff;}
.sx .sv thead tr.fr th.p{z-index:5;}
.sx .sv thead tr.fr th.sn{background:#fff;z-index:5;}
.sx .cf{width:100%;height:26px;border:1px solid var(--x-border);border-radius:7px;padding:0 8px;font:500 11px 'Plus Jakarta Sans',sans-serif;color:var(--x-navy);background:#fff;}
.sx .cf:focus{outline:none;border-color:var(--x-purple);box-shadow:0 0 0 2px rgba(106,53,196,.12);}
.sx .cf::placeholder{color:#8b8fab;}
.sx .sv td a.lk{color:var(--x-purple);font-weight:600;}
.sx .sv td a.lk:hover{text-decoration:underline;}
.sx .sv td.p,.sx .sv thead th.p{min-width:104px;}
@media(max-width:768px){.sx .sv td.p,.sx .sv thead th.p{min-width:92px;max-width:92px;width:92px;}}
@media print{.sx .sv thead tr.fr{display:none;}}
.sx .chip.Clear{background:#e3f7ee;color:#0b8f64;}
.sx .chip.Due{background:#fff1de;color:#c76a14;}
.sx .chip.Overdue{background:#fde7e9;color:#e0242f;}
.sx .sv td.p,.sx .sv thead th.p{min-width:210px;}
@media(max-width:768px){.sx .sv td.p,.sx .sv thead th.p{min-width:130px;max-width:130px;width:130px;}.sx .sv td.p{white-space:normal;line-height:1.25;}}
@media(max-width:768px){.sx .sv-stats{display:none;}}
.sx .sv th.bk,.sx .sv td.bk{position:sticky;left:0;z-index:2;width:40px;min-width:40px;max-width:40px;text-align:center;background:#fff;padding:0;cursor:default;}
.sx .sv thead th.bk{z-index:5;background:linear-gradient(180deg,#0d817c,#0a706c);}
.sx .sv tfoot td.bk{z-index:5;background:#f1fbf8 !important;border-top:2px solid #bfe7de;}
.sx .sv .bk input{width:15px;height:15px;accent-color:#6a35c4;cursor:pointer;vertical-align:middle;}
.sx .sv th.sn,.sx .sv td.sn{left:40px !important;}
.sx .sv td.p,.sx .sv thead th.p{left:96px !important;}
.sx .sv tbody tr.sel td{background:#f1ebff !important;}
.sx .bk-bar{display:none;align-items:center;gap:8px;flex-wrap:wrap;background:#efe8fc;border:1px solid #d9ccf5;border-radius:12px;padding:6px 12px;margin-bottom:8px;font-size:12px;font-weight:700;color:var(--x-purple);}
.sx .bk-bar.show{display:flex;}
.sx .bk-bar .bk-sp{flex:1;}
.sx .bk-bar button{height:28px;border:1px solid #d9ccf5;background:#fff;color:var(--x-purple);border-radius:8px;padding:0 11px;font:700 11.5px 'Plus Jakarta Sans',sans-serif;cursor:pointer;display:inline-flex;align-items:center;gap:6px;}
.sx .bk-bar button:hover{background:var(--x-purple);color:#fff;}
.si-pop>a{display:flex;align-items:center;gap:8px;padding:7px 14px;font:600 12px 'Plus Jakarta Sans',sans-serif;color:#1b1f4f;text-decoration:none;}
.si-pop>a:hover{background:#f4effd;color:#6a35c4;}
@media(max-width:768px){
.sx .sv th.bk,.sx .sv td.bk{width:34px;min-width:34px;max-width:34px;}
.sx .sv th.sn,.sx .sv td.sn{left:34px !important;}
.sx .sv td.p,.sx .sv thead th.p{left:80px !important;}
#expPanel{left:auto;right:0;}
}
@media print{.sx .bk,.bk-bar,#expPanel{display:none!important;}.print-sel .sv tbody tr.nop{display:none!important;}}
.sx .ex-btn{height:32px;border:none;border-radius:9px;padding:0 14px;font:700 12px 'Plus Jakarta Sans',sans-serif;color:#fff;background:linear-gradient(135deg,#17b3a8,#0a706c);box-shadow:0 6px 14px rgba(10,112,108,.28),inset 0 1px 0 rgba(255,255,255,.28);display:inline-flex;align-items:center;gap:7px;cursor:pointer;white-space:nowrap;transition:transform .15s,box-shadow .15s,filter .15s;}
.sx .ex-btn:hover{transform:translateY(-1px);filter:brightness(1.07);box-shadow:0 10px 20px rgba(10,112,108,.34),inset 0 1px 0 rgba(255,255,255,.28);}
.sx .ex-btn:active{transform:none;box-shadow:0 3px 8px rgba(10,112,108,.28);}
.sx .sv-btn{box-shadow:0 2px 6px rgba(86,60,160,.08);}
#expPanel{min-width:214px;padding:6px;border-radius:14px;border:1px solid #e8e4f5;box-shadow:0 18px 40px rgba(60,40,130,.22);}
#expPanel a{gap:11px;padding:7px 8px;border-radius:10px;}
#expPanel a span:last-child{font-weight:700;font-size:12.5px;line-height:1.2;}
#expPanel small{display:block;font-size:10.5px;color:#6e7399;font-weight:600;margin-top:1px;}
.xi{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;}
.xi.x1{background:#e3f7ee;color:#1c8a4a;}.xi.x2{background:#e5eefe;color:#2b6be0;}.xi.x3{background:#fde7e9;color:#c8102e;}
.sx .bk-bar{background:linear-gradient(135deg,#f6f1ff,#eaf8f4);border:1px solid #ddd2f7;border-left:4px solid #6a35c4;border-radius:14px;padding:8px 14px;gap:10px;box-shadow:0 8px 20px rgba(86,60,160,.12);}
.sx .bk-cnt{display:inline-flex;align-items:center;gap:9px;font-size:12.5px;font-weight:800;color:#1b1f4f;}
.sx .bk-cnt b{background:linear-gradient(135deg,#7a49d6,#5427a8);color:#fff;border-radius:999px;min-width:26px;height:24px;padding:0 8px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;box-shadow:0 4px 10px rgba(91,47,179,.3);}
.sx .bk-bar button{height:30px;border:1px solid #e3dcf5;background:#fff;color:#1b1f4f;border-radius:999px;padding:0 14px;font:700 11.5px 'Plus Jakarta Sans',sans-serif;box-shadow:0 2px 6px rgba(86,60,160,.08);transition:transform .15s,box-shadow .15s,border-color .15s;}
.sx .bk-bar button:hover{background:#fff;color:#1b1f4f;border-color:#bfa9ef;transform:translateY(-1px);box-shadow:0 8px 16px rgba(86,60,160,.18);}
.sx .bk-bar button[data-fmt="xls"] i{color:#1c8a4a;}.sx .bk-bar button[data-fmt="csv"] i{color:#2b6be0;}.sx .bk-bar button[data-fmt="pdf"] i{color:#c8102e;}
.sx .bk-bar #bkClr{border-color:transparent;background:transparent;box-shadow:none;color:#e0242f;}
.sx .bk-bar #bkClr:hover{background:#fde7e9;border-color:transparent;box-shadow:none;transform:none;color:#e0242f;}
.sx .sv thead tr.fr th.bk{background:#fff;}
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
<div class="sv-head-ic"><i class="fa-solid fa-users"></i></div>
<div class="sv-title">Sales Summary – Party Wise<small><?php echo htmlspecialchars($company_name); ?> &nbsp;•&nbsp; As on <?php echo $today->format('d M Y'); ?></small></div>
<button type="button" class="sv-pin" id="svPin" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-star"></i></button>
</div>

<div class="sv-bar">
<div class="sv-field"><i class="fa-solid fa-circle-check"></i>
<select id="svStat" aria-label="Status"><option value="">All status</option>
<?php foreach($statuses as $s): ?><option><?php echo $s; ?></option><?php endforeach; ?></select></div>
<div class="sv-field"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="svQ" placeholder="Search party or GSTIN" autocomplete="off" aria-label="Search"></div>
<div class="si-rel"><button type="button" class="si-cols-btn" id="svCols"><i class="fa-solid fa-table-columns"></i> Columns</button>
<div class="si-pop si-colpanel" id="colVisPanel"><div class="si-cv-title">Show / Hide Columns</div>
<?php foreach($cols as $c): ?><div class="si-cv-item"><input type="checkbox" data-ck="<?php echo $c[0]; ?>" id="cvk_<?php echo $c[0]; ?>"><label for="cvk_<?php echo $c[0]; ?>"><?php echo $c[1]; ?></label></div><?php endforeach; ?>
</div></div>
<div class="si-rel"><button type="button" class="ex-btn" id="svExp"><i class="fa-solid fa-download"></i> <span id="svExpL">Export</span></button>
<div class="si-pop" id="expPanel"><a href="#" data-fmt="xls"><span class="xi x1"><i class="fa-solid fa-file-excel"></i></span><span>Excel<small>Spreadsheet (.xls)</small></span></a><a href="#" data-fmt="csv"><span class="xi x2"><i class="fa-solid fa-file-csv"></i></span><span>CSV<small>Plain data file</small></span></a><a href="#" data-fmt="pdf"><span class="xi x3"><i class="fa-solid fa-file-pdf"></i></span><span>PDF<small>Print or save as PDF</small></span></a></div></div>
<button type="button" class="sv-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
</div>

<div class="bk-bar" id="bkBar"><span class="bk-cnt"><b id="bkN">0</b> selected</span><span class="bk-sp"></span>
<button type="button" data-fmt="xls"><i class="fa-solid fa-file-excel"></i> Excel</button><button type="button" data-fmt="csv"><i class="fa-solid fa-file-csv"></i> CSV</button><button type="button" data-fmt="pdf"><i class="fa-solid fa-file-pdf"></i> PDF</button><button type="button" id="bkClr"><i class="fa-solid fa-xmark"></i> Clear</button></div>

<div class="sv-stats">
<div class="sv-stat" style="--c:#3b78e7"><span class="si"><i class="fa-solid fa-users"></i></span><div><span class="l">Parties</span><b id="stN">0</b></div></div>
<div class="sv-stat" style="--c:#12945a"><span class="si"><i class="fa-solid fa-indian-rupee-sign"></i></span><div><span class="l">Net sales</span><b id="stA">0</b></div></div>
<div class="sv-stat" style="--c:#f58a3c"><span class="si"><i class="fa-solid fa-hand-holding-dollar"></i></span><div><span class="l">Received</span><b id="stR">0</b></div></div>
<div class="sv-stat" style="--c:#d6453b"><span class="si"><i class="fa-solid fa-hourglass-half"></i></span><div><span class="l">Balance due</span><b id="stB">0</b></div></div>
</div>

<div class="sv-card">
<div class="sv-wrap">
<table class="sv" id="svTable">
<thead>
<tr>
<th class="p" data-sort="party">Party Name <i class="fa-solid fa-sort s"></i></th>
<?php foreach($cols as $c): ?><th data-k="<?php echo $c[0]; ?>"><?php echo $c[1]; ?> <i class="fa-solid fa-sort s"></i></th><?php endforeach; ?>
</tr>
</thead>
<tbody id="svBody">
<?php foreach($rows as $r): ?>
<tr data-status="<?php echo $r['status']; ?>" data-s="<?php echo htmlspecialchars(strtolower($r['party'].' '.$r['gstin'].' '.$r['status'])); ?>">
<td class="p" data-v="<?php echo htmlspecialchars($r['party']); ?>"><a href="#" class="lk" onclick="return false;"><?php echo htmlspecialchars($r['party']); ?></a></td>
<?php foreach($cols as $c): $k=$c[0]; $v=$r[$k]; $out=htmlspecialchars((string)$v);
if(in_array($k,$moneyKeys)){ $out='₹'.inr2($v); }
elseif($k==='invoices'||$k==='qty'){ $out=inr0($v); }
elseif($k==='last'){ $out=date('d-m-Y',strtotime($v)); }
elseif($k==='status'){ $out='<span class="chip '.$v.'">'.$v.'</span>'; } ?>
<td data-k="<?php echo $k; ?>" data-v="<?php echo htmlspecialchars((string)$v); ?>"><?php echo $out; ?></td>
<?php endforeach; ?>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot><tr><td class="p">Total</td>
<?php foreach($cols as $c): ?><td data-k="<?php echo $c[0]; ?>"></td><?php endforeach; ?></tr></tfoot>
</table>
<div class="sv-empty" id="svEmpty"><div class="ei"><i class="fa-solid fa-users"></i></div><b>There are no records to display</b><span>No party matches your search or filters.</span></div>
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
<span class="sv-note">One row per party. Net sales = sales amount − credit notes. Balance due = sales amount − received, based on invoices. <b style="color:#e0242f">Overdue</b> means an invoice is still unpaid 30 days after its date. Click a heading to sort.</span>
</div>
</div>

</div>
</div>
</div>

<script>
function $(id){return document.getElementById(id);}
var DEFAULT_HIDDEN=<?php echo json_encode($defaultHidden); ?>;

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
var T=$('svTable'), body=$('svBody'), KEY='hk_spw_cols1';
var ALLK=[].map.call(T.querySelectorAll('thead tr:first-child [data-k]'),function(t){return t.dataset.k;}), vis;
try{ vis=JSON.parse(localStorage.getItem(KEY)); }catch(e){}
if(!Array.isArray(vis)) vis=ALLK.filter(function(k){return DEFAULT_HIDDEN.indexOf(k)<0;});
vis=vis.filter(function(k){return ALLK.indexOf(k)>-1;});
function fmt2(v){ return '₹'+v.toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2}); }

var per=25, page=1, PER_KEY='hk_spw_per';
try{ var sp=localStorage.getItem(PER_KEY); if(sp) per=(sp==='all')?0:(parseInt(sp,10)||25); }catch(e){}
$('svPer').value=per?String(per):'all';

function paginate(){
var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');});
var total=rows.length, pages=per?Math.max(1,Math.ceil(total/per)):1;
if(page>pages) page=pages;
var s=per?(page-1)*per:0, e=per?Math.min(s+per,total):total;
[].forEach.call(body.rows,function(r){ r.classList.remove('pg'); });
rows.forEach(function(r,i){ r.classList.toggle('pg',i<s||i>=e); });
$('svCount').textContent=total?('Showing '+(s+1)+'–'+e+' of '+total+' parties'):('Showing 0 of '+body.rows.length+' parties');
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
try{ localStorage.setItem(KEY,JSON.stringify(vis)); }catch(e){}
}

function recalc(){
var rows=[].filter.call(body.rows,function(r){return !r.classList.contains('hide');}), S={invoices:0,qty:0,taxable:0,cgst:0,sgst:0,igst:0,round:0,total:0,credit:0,net:0,received:0,balance:0};
rows.forEach(function(r){ for(var k in S) S[k]+=parseFloat(r.querySelector('td[data-k="'+k+'"]').dataset.v); });
for(var k in S) T.querySelector('tfoot [data-k="'+k+'"]').textContent=(k==='qty'||k==='invoices')?S[k].toLocaleString('en-IN',{maximumFractionDigits:0}):fmt2(S[k]);
$('stN').textContent=rows.length; $('stA').textContent=fmt2(S.net); $('stR').textContent=fmt2(S.received); $('stB').textContent=fmt2(S.balance);
$('svEmpty').classList.toggle('show',rows.length===0);
paginate();
}
function filter(){
var q=$('svQ').value.trim().toLowerCase(), vt=$('svStat').value;
[].forEach.call(body.rows,function(r){
var hide=(q&&r.dataset.s.indexOf(q)<0)||(vt&&r.dataset.status!==vt);
r.classList.toggle('hide',!!hide); });
page=1; recalc();
}
$('svQ').addEventListener('input',filter); $('svStat').addEventListener('change',filter);

var sk=null, dir=1, HR='thead tr:first-child th';
T.querySelectorAll(HR).forEach(function(th){
th.addEventListener('click',function(){
var k=th.dataset.k||'party'; dir=(sk===k)?-dir:1; sk=k;
T.querySelectorAll(HR).forEach(function(x){ x.classList.remove('asc','desc'); });
th.classList.add(dir>0?'asc':'desc');
var sel=k==='party'?'td.p':'td[data-k="'+k+'"]', rows=[].slice.call(body.rows);
rows.sort(function(a,b){ var x=a.querySelector(sel).dataset.v, y=b.querySelector(sel).dataset.v;
if(/^(invoices|qty|taxable|cgst|sgst|igst|round|total|credit|net|received|balance)$/.test(k)) return (parseFloat(x)-parseFloat(y))*dir;
return x.localeCompare(y,undefined,{numeric:true})*dir; });
rows.forEach(function(r){ body.appendChild(r); });
page=1; paginate(); });
});

$('svCols').addEventListener('click',function(e){ e.stopPropagation(); var p=$('colVisPanel'); p.classList.toggle('show'); p.style.left='0'; p.style.right='auto'; if(p.classList.contains('show')){ var r=p.getBoundingClientRect(); if(r.right>window.innerWidth-8){ p.style.left='auto'; p.style.right='0'; } } });
document.addEventListener('click',function(e){ var p=$('colVisPanel'); if(p&&!p.contains(e.target)) p.classList.remove('show'); });
function setVis(fn){ vis=ALLK.filter(fn); applyCols(); }
document.querySelectorAll('[data-ck]').forEach(function(c){ c.addEventListener('change',function(){
setVis(function(k){ return k===c.dataset.ck?c.checked:vis.indexOf(k)>-1; }); }); });

var FAV='hk_rep_fav', ID='sales-summary-party-wise', pin=$('svPin');
function lf(){ try{ var v=JSON.parse(localStorage.getItem(FAV)||'[]'); return Array.isArray(v)?v:[]; }catch(e){ return []; } }
function paint(){ var on=lf().indexOf(ID)>-1; pin.classList.toggle('on',on); pin.firstElementChild.className=on?'fa-solid fa-star':'fa-regular fa-star'; }
pin.addEventListener('click',function(){ var f=lf(), i=f.indexOf(ID); if(i>-1) f.splice(i,1); else f.unshift(ID);
try{ localStorage.setItem(FAV,JSON.stringify(f)); }catch(e){} paint(); });
paint(); applyCols(); filter();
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
function add(tr,tag,txt){ var c=document.createElement(tag); c.className='sn'; c.textContent=txt; tr.insertBefore(c,tr.firstChild); }
[].forEach.call(T.tHead.rows,function(r,i){ add(r,'th',i===0?'Serial No.':''); });
[].forEach.call(body.rows,function(r){ add(r,'td',''); });
if(T.tFoot) [].forEach.call(T.tFoot.rows,function(r){ add(r,'td',''); });
function num(){ var n=0; [].forEach.call(body.rows,function(r){ var c=r.querySelector('td.sn'); if(!c) return; if(r.classList.contains('hide')){ c.textContent=''; } else { c.textContent=++n; } }); }
var q=false; function sched(){ if(q) return; q=true; setTimeout(function(){ q=false; num(); },0); }
new MutationObserver(sched).observe(body,{childList:true});
new MutationObserver(sched).observe(body,{attributes:true,attributeFilter:['class'],subtree:true});
num();
})();
</script>
<script>
(function(){
var T=$('svTable'), body=T.tBodies[0], bar=$('bkBar'), tm;
function add(tr,tag,html){ var c=document.createElement(tag); c.className='bk'; c.innerHTML=html; tr.insertBefore(c,tr.firstChild); }
[].forEach.call(T.tHead.rows,function(r,i){ add(r,'th',i===0?'<input type="checkbox" id="bkAll" aria-label="Select all">':''); });
[].forEach.call(body.rows,function(r){ add(r,'td','<input type="checkbox" class="bkc" aria-label="Select row">'); });
if(T.tFoot) [].forEach.call(T.tFoot.rows,function(r){ add(r,'td',''); });
var all=$('bkAll');
function vis(){ return [].filter.call(body.rows,function(r){return !r.classList.contains('hide');}); }
function chk(r){ return r.querySelector('.bkc').checked; }
function upd(){
var v=vis(), sel=v.filter(chk), n=sel.length;
[].forEach.call(body.rows,function(r){ var want=chk(r)&&!r.classList.contains('hide'); if(r.classList.contains('sel')!==want) r.classList.toggle('sel',want); });
all.checked=v.length>0&&n===v.length; all.indeterminate=n>0&&n<v.length;
$('bkN').textContent=n; bar.classList.toggle('show',n>0); $('svExpL').textContent=n?'Export ('+n+')':'Export';
}
body.addEventListener('change',function(e){ if(e.target.classList.contains('bkc')) upd(); });
all.addEventListener('change',function(){ vis().forEach(function(r){ r.querySelector('.bkc').checked=all.checked; }); upd(); });
$('bkClr').addEventListener('click',function(){ [].forEach.call(body.rows,function(r){ r.querySelector('.bkc').checked=false; }); upd(); });
new MutationObserver(function(){ clearTimeout(tm); tm=setTimeout(upd,0); }).observe(body,{attributes:true,attributeFilter:['class'],subtree:true});

function rowsSel(){ var v=vis(), s=v.filter(chk); return s.length?s:v; }
function matrix(rs){
var ths=[].filter.call(T.tHead.rows[0].cells,function(c){ return !c.classList.contains('bk')&&c.style.display!=='none'; });
var idx=ths.map(function(h){ return h.cellIndex; });
var head=ths.map(function(h){ return h.classList.contains('sn')?'S.No':h.textContent.replace(/\s+/g,' ').trim(); });
return [head].concat(rs.map(function(r){ return idx.map(function(i){ return r.cells[i].textContent.replace(/\s+/g,' ').trim(); }); }));
}
function esc(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
function dl(name,type,txt){ var a=document.createElement('a'); a.href=URL.createObjectURL(new Blob(['\ufeff'+txt],{type:type})); a.download=name; document.body.appendChild(a); a.click(); document.body.removeChild(a); setTimeout(function(){ URL.revokeObjectURL(a.href); },1000); }
function doExp(f){
var rs=rowsSel(); if(!rs.length) return;
if(f==='pdf'){ [].forEach.call(body.rows,function(r){ r.classList.toggle('nop',rs.indexOf(r)<0); }); document.body.classList.add('print-sel'); setTimeout(function(){ window.print(); },100); return; }
var m=matrix(rs);
if(f==='csv') dl('sales-summary-party-wise.csv','text/csv;charset=utf-8;',m.map(function(r){ return r.map(function(c){ return '"'+c.replace(/"/g,'""')+'"'; }).join(','); }).join('\r\n'));
else dl('sales-summary-party-wise.xls','application/vnd.ms-excel;charset=utf-8;','<table border="1">'+m.map(function(r,i){ var t=i?'td':'th'; return '<tr>'+r.map(function(c){ return '<'+t+'>'+esc(c)+'</'+t+'>'; }).join('')+'</tr>'; }).join('')+'</table>');
}
window.addEventListener('afterprint',function(){ document.body.classList.remove('print-sel'); [].forEach.call(body.rows,function(r){ r.classList.remove('nop'); }); });
[].forEach.call(document.querySelectorAll('#expPanel a, #bkBar [data-fmt]'),function(el){ el.addEventListener('click',function(e){ e.preventDefault(); $('expPanel').classList.remove('show'); doExp(el.dataset.fmt); }); });
$('svExp').addEventListener('click',function(e){ e.stopPropagation(); var p=$('expPanel'), w=p.classList.contains('show'); $('colVisPanel').classList.remove('show'); p.classList.toggle('show',!w); });
$('svCols').addEventListener('click',function(){ $('expPanel').classList.remove('show'); });
document.addEventListener('click',function(e){ var p=$('expPanel'); if(!p.contains(e.target)) p.classList.remove('show'); });
upd();
})();
</script>
</body>
</html>
