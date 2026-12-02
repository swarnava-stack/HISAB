<?php
$company_name = "OM RUBBER AGENCY";
$phone = "+91 9978478401";
$active_page = "activity-log";
$page_title = "Activity log";

/* Financial years (Apr 1 – Mar 31) */
$cur_start = (int)date('n') >= 4 ? (int)date('Y') : (int)date('Y') - 1;
$fy_options = [];
for ($y = $cur_start; $y >= $cur_start - 4; $y--) $fy_options[] = sprintf('%d-%02d', $y, ($y + 1) % 100);
$cur_fy = $fy_options[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Activity log | HisabKitab</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#ffffff">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root{
  --primary:#6d5bd0; --primary-dark:#3f3490; --primary-mid:#8a79e0; --primary-light:#f2effc;
  --gold:#f0b35a; --orange2:#f58a3c;
  --bg:#f8f7fc; --surface:#fff; --text:#2b2744; --muted:#7d7898; --border:#ece9f6;
  --green:#12945a; --green-bg:#e9f7f0; --red:#d6453b; --red-bg:#fdeeed; --blue:#3b78e7;
  --radius:14px; --shadow:0 1px 2px rgba(60,50,120,.04),0 4px 14px rgba(60,50,120,.05);
  --shadow-lg:0 12px 36px rgba(60,50,120,.16); --fs:13px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html,body{min-height:100%;}
body{font-family:'Plus Jakarta Sans','Segoe UI',Roboto,Arial,sans-serif;font-size:var(--fs);background:var(--bg);color:var(--text);line-height:1.45;-webkit-font-smoothing:antialiased;}
a{text-decoration:none;color:inherit;} button{font-family:inherit;cursor:pointer;} ul{list-style:none;}
:focus-visible{outline:2px solid var(--primary-mid);outline-offset:2px;}
.app{display:flex;min-height:100vh;}

/* ---------- Sidebar (light) ---------- */
.sidebar{width:260px;background:#fff;color:var(--text);border-right:1px solid var(--border);flex-shrink:0;position:fixed;inset:0 auto 0 0;overflow-y:auto;z-index:1000;transition:transform .28s ease,width .28s ease;scrollbar-width:thin;scrollbar-color:#ddd8ee transparent;}
.sidebar::-webkit-scrollbar{width:5px;} .sidebar::-webkit-scrollbar-thumb{background:#ddd8ee;border-radius:5px;}
.sidebar.collapsed{width:72px;}
.sidebar.collapsed .menu-text,.sidebar.collapsed .menu-arrow,.sidebar.collapsed .section-label,.sidebar.collapsed .sidebar-brand-text{display:none;}
.sidebar-header{display:flex;align-items:center;justify-content:space-between;padding:16px 14px;border-bottom:1px solid var(--border);}
.sidebar-brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:15px;white-space:nowrap;color:var(--primary-dark);}
.sidebar-brand i{background:linear-gradient(135deg,var(--gold),var(--orange2));color:#fff;width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;}
.sidebar-collapse-btn{background:var(--primary-light);border:none;color:var(--primary);width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;}
.sidebar-collapse-btn:hover{background:#e6e1f8;}
.sidebar-menu{padding:10px 10px 30px;}
.menu-item{position:relative;min-width:0;margin-bottom:2px;}
.menu-link{display:flex;align-items:flex-start;gap:11px;padding:9px 12px;border-radius:10px;font-size:12.5px;font-weight:600;color:#575273;white-space:normal;word-break:break-word;min-width:0;transition:background .15s,color .15s;}
.menu-link i.menu-icon{width:18px;text-align:center;font-size:14px;flex-shrink:0;margin-top:1px;color:#948fb0;}
.menu-link:hover{background:var(--primary-light);color:var(--primary-dark);}
.menu-link:hover i.menu-icon{color:var(--primary);}
.menu-link.active{background:var(--primary-light);color:var(--primary-dark);font-weight:700;box-shadow:inset 3px 0 0 var(--primary);}
.menu-link.active i.menu-icon{color:var(--primary);}
.menu-text{flex:1;min-width:0;line-height:1.3;}
.menu-arrow{font-size:10px;transition:transform .2s;flex-shrink:0;margin-top:4px;opacity:.6;}
.menu-item.open>.menu-link .menu-arrow{transform:rotate(90deg);}
.submenu{max-height:0;overflow:hidden;transition:max-height .3s ease;padding-left:8px;border-left:1px solid var(--border);margin-left:22px;}
.menu-item.open>.submenu{max-height:3000px;}
.submenu .menu-link{font-size:12px;padding:7px 10px;gap:8px;font-weight:500;}
.submenu .menu-link i:not(.menu-arrow){font-size:5px;margin-top:7px;}
.section-label{font-size:10px;letter-spacing:.8px;color:#a8a3c0;text-transform:uppercase;padding:16px 12px 6px;font-weight:700;}
.badge-new{background:var(--orange2);color:#fff;font-size:9px;font-weight:700;padding:1px 6px;border-radius:8px;margin-left:4px;}

/* ---------- Main + Topbar ---------- */
.main{margin-left:260px;flex:1;min-width:0;transition:margin-left .28s ease;}
.main.collapsed{margin-left:72px;}
.topbar{background:#fff;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:10px 24px;position:sticky;top:0;z-index:900;gap:10px;flex-wrap:wrap;}
.topbar-left{display:flex;align-items:center;gap:12px;min-width:0;flex-wrap:wrap;}
.mobile-toggle{display:none;background:var(--primary-light);border:none;font-size:16px;color:var(--primary);flex-shrink:0;width:36px;height:36px;border-radius:10px;align-items:center;justify-content:center;}
.page-title{font-size:18px;font-weight:800;white-space:nowrap;letter-spacing:-.2px;}
.topbar-right,.topbar-right-secondary{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.topbar-right{justify-content:flex-end;}
.topbar-break{display:none;}
.icon-btn{width:36px;height:36px;border-radius:10px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:14px;flex-shrink:0;transition:.15s;}
.icon-btn:hover{border-color:var(--primary-mid);color:var(--primary);background:var(--primary-light);}
.select-box select,.chart-select select{height:34px;border:1px solid var(--border);border-radius:10px;padding:0 10px;font-size:12px;font-family:inherit;background:#fff;color:var(--text);font-weight:600;}
.qbtn-group{display:flex;gap:6px;flex-wrap:wrap;}
.qbtn{background:var(--primary-light);color:var(--primary);border:none;border-radius:10px;padding:0 12px;height:36px;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;white-space:nowrap;transition:.15s;}
.qbtn:hover{background:var(--primary);color:#fff;}
.notif-wrap,.profile-wrap,.phone-wrap{position:relative;}
.notif-btn{position:relative;}
.notif-dot{position:absolute;top:7px;right:8px;width:8px;height:8px;background:var(--orange2);border-radius:50%;border:2px solid #fff;}
.phone-btn{background:var(--primary-light);color:var(--primary);border:none;border-radius:10px;height:36px;padding:0 12px;display:flex;align-items:center;gap:6px;font-size:12px;font-weight:700;white-space:nowrap;}
.avatar{width:36px;height:36px;border-radius:12px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:14px;cursor:pointer;border:2px solid var(--gold);flex-shrink:0;}
.dropdown-panel{position:absolute;top:44px;right:0;background:#fff;border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow-lg);min-width:230px;display:none;z-index:1200;overflow:hidden;}
.dropdown-panel.show{display:block;}
.dropdown-panel a,.dropdown-panel .dd-item{display:flex;align-items:center;gap:8px;padding:10px 14px;font-size:12.5px;}
.dropdown-panel a:hover{background:var(--primary-light);color:var(--primary);}
.dropdown-header{padding:12px 14px;font-weight:700;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
.dropdown-header a{font-weight:600;font-size:11px;color:var(--primary);padding:0;}
.profile-panel{min-width:270px;}
.profile-panel .p-head{padding:14px;display:flex;gap:10px;align-items:center;border-bottom:1px solid var(--border);}
.profile-panel .p-name{font-weight:700;} .profile-panel .p-email{font-size:11px;color:var(--muted);} .profile-panel .p-plan{font-size:11px;color:var(--primary);font-weight:700;}
.profile-detail{padding:8px 14px;border-bottom:1px solid var(--border);}
.profile-detail .row{display:flex;justify-content:space-between;font-size:11px;padding:3px 0;color:var(--muted);}
.profile-detail .row span:last-child{color:var(--text);font-weight:700;}

/* ---------- Quick action bar (content area) ---------- */
.qa-bar{background:#fff;border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:14px 16px 16px;margin-bottom:14px;}
.qa-top{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px;}
.qa-title{font-size:14px;font-weight:800;letter-spacing:-.1px;}
.qa-sub{font-size:11px;color:var(--muted);font-weight:500;margin-left:8px;}
.qa-tools{display:flex;align-items:center;gap:8px;}
.qa-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:10px;}
.qa-tile{position:relative;display:flex;align-items:center;gap:10px;min-width:0;padding:10px 12px;border-radius:12px;border:1px solid var(--border);background:#fff;transition:transform .15s,box-shadow .15s,border-color .15s;}
.qa-tile .qi{width:36px;height:36px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;background:color-mix(in srgb,var(--kc) 13%,#fff);color:var(--kc);}
.qa-tile .ql{font-size:12.5px;font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.qa-tile .qp{margin-left:auto;font-size:10px;color:var(--muted);opacity:.7;transition:.15s;}
.qa-tile:hover{transform:translateY(-2px);border-color:var(--kc);box-shadow:0 8px 18px color-mix(in srgb,var(--kc) 18%,transparent);}
.qa-tile:hover .qp{color:var(--kc);opacity:1;}
@media(max-width:1180px){.qa-grid{grid-template-columns:repeat(4,1fr);}}
@media(max-width:768px){.qa-sub{display:none;}.qa-grid{display:flex;overflow-x:auto;scrollbar-width:none;gap:8px;padding-bottom:2px;}.qa-grid::-webkit-scrollbar{display:none;}.qa-tile{flex:0 0 auto;min-width:128px;}}

/* ---------- Content ---------- */
.content{padding:16px 24px 48px;max-width:1500px;margin:0 auto;}
.grid{display:grid;gap:14px;}
.grid-3{grid-template-columns:repeat(3,1fr);}
.grid-2{grid-template-columns:1fr 1fr;}
.grid-main{grid-template-columns:1.5fr 1fr;}
.mb{margin-bottom:14px;}
.card{background:var(--surface);border-radius:var(--radius);box-shadow:var(--shadow);padding:16px;min-width:0;border:1px solid var(--border);}
.card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;flex-wrap:wrap;gap:8px;}
.card-title{font-size:14px;font-weight:800;letter-spacing:-.1px;}
.card-sub{font-size:11px;color:var(--muted);font-weight:500;}
.text-green{color:var(--green);} .text-red{color:var(--red);}

/* Compact welcome strip + FY select */
.welcome{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;background:var(--primary-light);border:1px solid #e4def8;border-radius:12px;padding:8px 14px;margin-bottom:14px;}
.welcome-l{display:flex;align-items:center;gap:10px;flex-wrap:wrap;min-width:0;}
.welcome-l .hi{font-size:12px;color:var(--muted);font-weight:600;}
.welcome-l b{font-size:14px;font-weight:800;color:var(--primary-dark);}
.welcome-l .ph{font-size:11.5px;color:var(--muted);font-weight:600;display:flex;align-items:center;gap:5px;}
.fy-pick{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--primary-dark);}
.fy-pick select,.pf-ctl select,.pf-ctl input{height:32px;border:1px solid #ddd7f3;border-radius:9px;padding:0 10px;font-size:12px;font-family:inherit;font-weight:600;background:#fff;color:var(--text);}

/* Unified summary */
.sum-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px;}
.pf{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.pf-ctl{display:none;} .pf-ctl.on{display:flex;align-items:center;gap:6px;}
.pf-ctl span{color:var(--muted);font-size:12px;}
.sum-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;}
.sum{width:100%;min-width:640px;border-collapse:collapse;font-size:12.5px;}
.sum th{font-size:11.5px;font-weight:700;color:var(--muted);text-align:right;padding:6px 12px;white-space:nowrap;}
.sum th:first-child,.sum td:first-child{text-align:left;}
.sum td{padding:11px 12px;text-align:right;font-weight:700;font-variant-numeric:tabular-nums;white-space:nowrap;border-top:1px solid var(--border);}
.sum td:first-child{color:var(--muted);font-weight:700;}
.sum tr.row-fy td{background:#faf9fe;}
.sum tr.row-pd td:first-child{color:var(--primary-dark);}
.sum td.net{color:var(--primary-dark);}
.sum td.neg{color:var(--red);}
.sum .vd td{padding:8px 12px;}
.vd a{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:700;color:var(--primary);}
.vd a:hover{text-decoration:underline;}
.sum-box.loading .row-pd td:not(:first-child){opacity:.35;transition:opacity .15s;}
.sum-note{font-size:11.5px;color:var(--muted);margin-top:8px;}
.sum-note.err{color:var(--red);}

/* Balances strip */
.bal{display:grid;grid-template-columns:repeat(4,1fr);gap:0;padding:0;overflow:hidden;}
.bal a{display:flex;align-items:center;gap:11px;padding:13px 16px;border-right:1px solid var(--border);transition:background .15s;min-width:0;}
.bal a:last-child{border-right:none;}
.bal a:hover{background:#faf9fe;}
.bal .bi{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;background:color-mix(in srgb,var(--kc) 12%,#fff);color:var(--kc);}
.bal .bl{font-size:11.5px;font-weight:600;color:var(--muted);}
.bal .bv{font-size:15px;font-weight:800;letter-spacing:-.3px;white-space:nowrap;}

/* Table */
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:12px;border:1px solid var(--border);}
table.perf{width:100%;border-collapse:separate;border-spacing:0;font-size:12px;white-space:nowrap;}
.perf thead th{background:var(--primary-light);color:var(--primary-dark);text-align:left;padding:10px 14px;font-weight:700;font-size:11.5px;position:sticky;top:0;}
.perf thead th:not(:first-child),.perf tbody td:not(:first-child){text-align:right;}
.perf tbody td{padding:10px 14px;font-weight:600;border-top:1px solid var(--border);font-variant-numeric:tabular-nums;}
.perf tbody td:first-child{color:var(--muted);font-weight:700;position:sticky;left:0;background:#fff;z-index:1;}
.perf thead th:first-child{position:sticky;left:0;z-index:2;}
.perf tbody tr:hover td{background:#faf9fe;}
.perf tbody tr:last-child td{background:#fff9ef;color:var(--primary-dark);font-weight:800;border-top:2px solid var(--gold);}

/* Quick reports */
.qr-row{display:flex;gap:8px;flex-wrap:wrap;align-items:center;}
.qr-btn{display:inline-flex;align-items:center;gap:8px;background:var(--bg);border-radius:10px;padding:8px 12px;font-size:12px;font-weight:700;border:1px solid transparent;transition:.15s;}
.qr-btn i{color:var(--primary);font-size:12px;}
.qr-btn:hover{border-color:#d9d2f4;background:var(--primary-light);}
.qr-add{border:1.5px dashed #d4cdee;background:#fff;color:var(--primary);border-radius:10px;padding:8px 12px;font-size:12px;font-weight:700;}
.qr-add:hover{background:var(--primary-light);}

/* Activity log */
.act-list{max-height:400px;overflow-y:auto;padding-right:4px;}
.act{display:flex;gap:12px;position:relative;padding-bottom:18px;}
.act:last-child{padding-bottom:4px;}
.act:not(:last-child)::before{content:"";position:absolute;left:14px;top:30px;bottom:-2px;width:1px;background:#d3cfe6;}
.act .ai{width:28px;height:28px;border-radius:8px;background:#fff;border:1px solid #dcd8ec;color:#4a45c4;display:flex;align-items:center;justify-content:center;font-size:10.5px;font-weight:700;flex-shrink:0;position:relative;z-index:1;}
.act .an{font-size:13px;font-weight:600;color:var(--text);line-height:1.3;}
.act .ad{font-size:12.5px;color:var(--muted);margin-top:5px;}
.act .am{font-size:12.5px;color:var(--muted);margin-top:5px;overflow-wrap:anywhere;}
.act .am b{color:var(--text);font-weight:800;}
.act-empty{font-size:12px;color:var(--muted);padding:18px 0;text-align:center;}
.link-sm{font-size:11.5px;font-weight:700;color:var(--primary);}
.link-sm:hover{text-decoration:underline;}

.chart-box{height:220px;position:relative;}

/* Items */
.item-row{display:flex;align-items:center;gap:12px;padding:10px 0;border-top:1px solid var(--border);}
.item-row:first-of-type{border-top:none;}
.item-rank{width:26px;height:26px;border-radius:8px;background:var(--primary-light);color:var(--primary);font-weight:800;font-size:11.5px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.item-info{flex:1;min-width:0;}
.item-name{font-weight:700;font-size:12.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.bar{height:5px;background:var(--bg);border-radius:5px;margin-top:6px;overflow:hidden;}
.bar span{display:block;height:100%;border-radius:5px;background:linear-gradient(90deg,var(--primary-mid),var(--gold));}
.item-qty{font-weight:800;font-size:12.5px;font-variant-numeric:tabular-nums;}

.overlay-bg{position:fixed;inset:0;background:rgba(40,30,80,.35);backdrop-filter:blur(2px);z-index:990;display:none;}
.overlay-bg.show{display:block;}

/* ---------- State map ---------- */
.sec-label{font-size:12px;font-weight:700;color:var(--text);display:flex;align-items:center;gap:10px;margin:4px 0 10px;}
.sec-label::before{content:"";width:3px;height:15px;background:var(--primary);border-radius:2px;}
.sec-label span{color:var(--muted);font-weight:600;font-size:11px;}
.map-card{padding:0;overflow:hidden;}
.map-head{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:14px 20px;border-bottom:1px solid var(--border);flex-wrap:wrap;}
.map-head b{font-size:14px;font-weight:800;} .map-head .mh-r{display:flex;align-items:center;gap:12px;flex-wrap:wrap;} .map-head .cnt{font-size:12px;color:var(--muted);font-weight:600;}
.map-body{display:grid;grid-template-columns:1fr 300px;}
.map-stage{position:relative;padding:16px;display:flex;justify-content:center;background:#fff;}
.map-stage svg{width:100%;max-width:640px;height:auto;max-height:640px;display:block;}
.st{stroke:#fff;stroke-width:.7;cursor:pointer;transition:filter .12s;}
.st:hover,.st.sel{stroke:var(--primary);stroke-width:1.6;filter:brightness(.96);}
.st-lbl{font-size:8px;font-weight:700;fill:#6b6685;text-anchor:middle;dominant-baseline:middle;pointer-events:none;}
.st-lbl.on{fill:#fff;}
.tile-map .st{stroke-width:1.5;}
.tile-map .st-lbl{font-size:12px;}
.map-tip{position:absolute;display:none;background:#2b2744;color:#fff;border-radius:10px;padding:9px 13px;pointer-events:none;font-weight:800;font-size:13px;z-index:5;white-space:nowrap;box-shadow:0 8px 24px rgba(40,30,80,.25);}
.map-tip small{display:block;color:#b9f3d3;font-size:12px;font-weight:600;margin-top:3px;}
.map-side{border-left:1px solid var(--border);padding:20px;}
.ms-t{font-size:11.5px;font-weight:800;margin-bottom:12px;}
.legend-bar{height:10px;border-radius:8px;background:linear-gradient(90deg,#e8e2f8,#7c5cd6);}
.legend-lbl{display:flex;justify-content:space-between;font-size:10.5px;color:var(--muted);margin:6px 0 22px;}
.ts-row{display:flex;align-items:center;gap:12px;margin-bottom:12px;}
.ts-top{display:flex;justify-content:space-between;gap:8px;font-weight:700;font-size:13px;}
.ts-top em{font-style:normal;color:var(--primary);font-weight:800;font-size:12px;}
.ts-empty{font-size:12px;color:var(--muted);}

/* ---------- Promo cards (WhatsApp + Suggestions, same size) ---------- */
.promo-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.promo{position:relative;border-radius:var(--radius);padding:22px 24px;color:#fff;min-height:190px;display:flex;flex-direction:column;justify-content:space-between;gap:18px;overflow:hidden;box-shadow:var(--shadow);}
.promo.wa{background:linear-gradient(135deg,#2f8a55 0%,#4fae66 55%,#66cf75 100%);}
.promo.sg{background:linear-gradient(135deg,#e8742a 0%,#f08a3c 55%,#f6b863 100%);}
.promo h3{font-size:17px;font-weight:800;margin-bottom:6px;letter-spacing:-.2px;}
.promo p{font-size:12.5px;max-width:76%;opacity:.94;line-height:1.5;}
.promo .pi{position:absolute;top:18px;right:22px;font-size:40px;opacity:.95;}
.promo .pbtn{align-self:flex-start;background:#fff;border-radius:10px;padding:10px 16px;font-size:12.5px;font-weight:800;box-shadow:0 4px 12px rgba(0,0,0,.12);}
.promo.wa .pbtn{color:#2f8a55;} .promo.sg .pbtn{color:#d9661c;}
.setup-card{display:flex;align-items:center;gap:14px;padding:16px;transition:.15s;}
.setup-card:hover{border-color:#d9d2f4;background:#faf9fe;}
.setup-card .si{width:46px;height:46px;border-radius:12px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.setup-card .st1{font-size:14px;font-weight:800;} .setup-card .st2{font-size:12px;color:var(--muted);}

/* ---------- Mobile bottom nav ---------- */
.bnav{display:none;}

@media(max-width:1180px){.grid-main{grid-template-columns:1fr;}.bal{grid-template-columns:1fr 1fr;}.bal a:nth-child(2){border-right:none;}.bal a:nth-child(-n+2){border-bottom:1px solid var(--border);}}
@media(max-width:1000px){.grid-3{grid-template-columns:1fr 1fr;}}
@media(max-width:900px){.grid-2{grid-template-columns:1fr;}.promo-grid{grid-template-columns:1fr;}.map-body{grid-template-columns:1fr;}.map-side{border-left:none;border-top:1px solid var(--border);padding:18px;}.qbtn-group{width:100%;order:5;overflow-x:auto;flex-wrap:nowrap;}.qbtn{flex-shrink:0;}}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);width:268px;box-shadow:var(--shadow-lg);}
  .sidebar.mobile-open{transform:translateX(0);}
  .main,.main.collapsed{margin-left:0;}
  .mobile-toggle{display:flex;width:32px;height:32px;border-radius:9px;}
  .content{padding:12px 12px 100px;}
  .grid{gap:12px;} .mb{margin-bottom:12px;}
  .card{padding:14px;}
  .grid-3{grid-template-columns:1fr;}
  .welcome{padding:8px 12px;}
  .promo{padding:18px;min-height:170px;} .promo p{max-width:80%;}
  .bnav{display:grid;grid-template-columns:repeat(5,1fr);position:fixed;left:10px;right:10px;bottom:calc(10px + env(safe-area-inset-bottom,0px));background:rgba(255,255,255,.96);backdrop-filter:blur(14px);border:1px solid var(--border);border-radius:20px;padding:8px 6px;z-index:950;box-shadow:0 10px 30px rgba(60,50,120,.2);}
  .bnav a,.bnav button{display:flex;flex-direction:column;align-items:center;gap:3px;color:var(--muted);font-size:10px;font-weight:700;background:none;border:none;padding:4px 0;}
  .bnav i{font-size:16px;}
  .bnav .on{color:var(--primary);}
  .bnav .fab{margin-top:-26px;}
  .bnav .fab span.circle{width:50px;height:50px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:19px;box-shadow:0 8px 20px rgba(109,91,208,.4);border:4px solid var(--bg);}

  .map-head{padding:12px 14px;} .st-lbl{font-size:9px;}
}
@media(max-width:480px){.phone-text{display:none;}.bal{grid-template-columns:1fr;}.bal a{border-right:none;border-bottom:1px solid var(--border);}.bal a:last-child{border-bottom:none;}.dropdown-panel{right:-10px;min-width:210px;}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;}}

/* ================= Activity log page ================= */
.pg-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px;}
.pg-l{display:flex;align-items:center;gap:12px;min-width:0;}
.back-btn{width:36px;height:36px;border-radius:10px;border:1px solid var(--border);background:#fff;color:var(--muted);display:flex;align-items:center;justify-content:center;font-size:13px;transition:.15s;}
.back-btn:hover{border-color:var(--primary-mid);color:var(--primary);background:var(--primary-light);}
.pg-title{font-size:18px;font-weight:800;letter-spacing:-.2px;line-height:1.2;}
.pg-sub{font-size:11.5px;color:var(--muted);font-weight:500;}
.fy-box{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--primary-dark);}
.fy-box select{height:36px;border:1px solid #ddd7f3;border-radius:10px;padding:0 12px;font-size:12.5px;font-family:inherit;font-weight:700;background:#fff;color:var(--text);}

.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:14px;}
.stat{display:flex;align-items:center;gap:12px;padding:12px 14px;}
.stat .si{width:36px;height:36px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;background:color-mix(in srgb,var(--kc) 13%,#fff);color:var(--kc);}
.stat .sl{font-size:11.5px;font-weight:600;color:var(--muted);}
.stat .sv{font-size:17px;font-weight:800;letter-spacing:-.3px;}

.act-card{padding:0;overflow:hidden;}
.act-card.fs{position:fixed;inset:0;z-index:1250;border-radius:0;display:flex;flex-direction:column;}
.act-card.fs .tbl-wrap{flex:1;max-height:none;}
.tb{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:12px 16px;border-bottom:1px solid var(--border);}
.tb-l{display:flex;align-items:center;gap:8px;flex-wrap:wrap;min-width:0;}
.search-in{position:relative;}
.search-in i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#a8a3c0;font-size:12px;}
.search-in input{height:36px;width:260px;max-width:100%;border:1px solid var(--border);border-radius:10px;padding:0 12px 0 32px;font-size:12.5px;font-family:inherit;background:#fff;color:var(--text);}
.search-in input:focus{outline:none;border-color:var(--primary-mid);box-shadow:0 0 0 3px var(--primary-light);}
.tb-r{display:flex;align-items:center;gap:8px;}
.tgroup{display:flex;border:1px solid var(--border);border-radius:10px;overflow:hidden;background:#fff;}
.tgroup button{width:38px;height:34px;border:none;background:#fff;color:var(--muted);font-size:13px;border-right:1px solid var(--border);transition:.15s;}
.tgroup button:last-child{border-right:none;}
.tgroup button:hover{background:var(--primary-light);color:var(--primary);}
.filter-btn{height:36px;padding:0 14px;border-radius:10px;border:1px solid var(--border);background:#fff;color:var(--text);font-size:12.5px;font-weight:700;display:flex;align-items:center;gap:8px;position:relative;transition:.15s;}
.filter-btn:hover{border-color:var(--primary-mid);color:var(--primary);background:var(--primary-light);}
.filter-btn .cnt{background:var(--primary);color:#fff;font-size:10px;font-weight:800;min-width:18px;height:18px;border-radius:9px;display:none;align-items:center;justify-content:center;padding:0 5px;}
.filter-btn.has .cnt{display:flex;}
.chips{display:flex;gap:8px;flex-wrap:wrap;padding:10px 16px 0;}
.chip{display:inline-flex;align-items:center;gap:6px;height:30px;padding:0 12px;border-radius:999px;border:1px solid var(--border);background:#fff;font-size:12px;font-weight:700;color:var(--muted);cursor:pointer;transition:.15s;}
.chip:hover{border-color:#d9d2f4;color:var(--primary-dark);}
.chip.on{background:var(--primary-light);border-color:#d9d2f4;color:var(--primary-dark);}
.chip .x{font-size:10px;opacity:.6;padding:2px;}
.chip .x:hover{opacity:1;color:var(--red);}

.tbl-wrap{overflow:auto;max-height:640px;-webkit-overflow-scrolling:touch;margin-top:12px;border-top:1px solid var(--border);}
table.at{width:100%;border-collapse:separate;border-spacing:0;font-size:12.5px;min-width:860px;}
.at thead th{position:sticky;top:0;z-index:2;background:var(--primary-light);color:var(--primary-dark);text-align:left;padding:11px 16px;font-size:11.5px;font-weight:800;white-space:nowrap;border-bottom:1px solid #e4def8;}
.at thead th.sortable{cursor:pointer;user-select:none;}
.at thead th.sortable:hover{background:#e9e4fa;}
.at thead th .si2{margin-left:6px;font-size:10px;opacity:.5;}
.at thead th.sorted .si2{opacity:1;color:var(--primary);}
.at tbody td{padding:13px 16px;border-bottom:1px solid var(--border);vertical-align:top;}
.at tbody tr:hover td{background:#faf9fe;}
.a-main{font-weight:600;line-height:1.45;}
.a-main b{font-weight:800;}
.a-toggle{display:inline-block;margin-top:6px;font-size:12px;font-weight:700;color:var(--primary);background:none;border:none;padding:0;}
.a-toggle:hover{text-decoration:underline;}
.a-det{margin-top:8px;background:#faf9fe;border:1px solid var(--border);border-radius:10px;padding:9px 12px;font-weight:700;display:none;}
.a-det.show{display:block;}
.mod{font-weight:600;color:var(--text);}
.op{display:inline-flex;align-items:center;gap:6px;height:24px;padding:0 10px;border-radius:999px;font-size:11.5px;font-weight:700;background:var(--primary-light);color:var(--primary-dark);}
.op::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor;}
.op.create{background:var(--green-bg);color:var(--green);}
.op.update{background:#eaf1fe;color:var(--blue);}
.op.delete{background:var(--red-bg);color:var(--red);}
.op.other{background:#f1f0f6;color:var(--muted);}
.usr{display:flex;align-items:center;gap:10px;}
.usr .av{width:28px;height:28px;border-radius:8px;background:#fff;border:1px solid #dcd8ec;color:#4a45c4;display:flex;align-items:center;justify-content:center;font-size:10.5px;font-weight:800;flex-shrink:0;}
.usr .nm{font-weight:700;}
.own{font-size:11px;font-weight:700;color:var(--green);background:var(--green-bg);border-radius:999px;padding:2px 9px;margin-left:8px;}
.dt{white-space:nowrap;color:var(--muted);font-weight:600;}
.empty{padding:46px 16px;text-align:center;color:var(--muted);}
.empty i{font-size:28px;color:#cfc9e6;margin-bottom:10px;display:block;}
.skel td div{height:12px;border-radius:6px;background:linear-gradient(90deg,#f1eef9,#faf9fe,#f1eef9);background-size:200% 100%;animation:sk 1.2s infinite;}
@keyframes sk{to{background-position:-200% 0}}

.pager{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:12px 16px;border-top:1px solid var(--border);font-size:12px;color:var(--muted);font-weight:600;}
.pager .pg-r{display:flex;align-items:center;gap:8px;}
.pager select{height:32px;border:1px solid var(--border);border-radius:9px;padding:0 8px;font-size:12px;font-family:inherit;font-weight:600;background:#fff;color:var(--text);}
.pager button{height:32px;min-width:32px;border:1px solid var(--border);border-radius:9px;background:#fff;color:var(--text);font-size:12px;font-weight:700;padding:0 10px;}
.pager button:hover:not(:disabled){border-color:var(--primary-mid);color:var(--primary);background:var(--primary-light);}
.pager button:disabled{opacity:.4;cursor:default;}

/* filter drawer */
.fd-ov{position:fixed;inset:0;background:rgba(40,30,80,.35);backdrop-filter:blur(2px);z-index:1290;display:none;}
.fd-ov.show{display:block;}
.fd{position:fixed;top:0;right:0;bottom:0;width:min(640px,100vw);background:#fff;z-index:1300;transform:translateX(104%);transition:transform .28s ease;display:flex;flex-direction:column;box-shadow:-12px 0 40px rgba(60,50,120,.2);}
.fd.show{transform:none;}
.fd-h{display:flex;align-items:center;gap:12px;padding:14px 18px;border-bottom:1px solid var(--border);font-size:15px;font-weight:800;}
.fd-b{flex:1;overflow-y:auto;padding:18px;}
.fd-f{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 18px calc(12px + env(safe-area-inset-bottom,0px));border-top:1px solid var(--border);}
.fd-f .r{display:flex;gap:8px;}
.grp{border:1px solid var(--border);border-radius:14px;padding:14px;margin-bottom:10px;background:#fff;}
.frow{display:grid;grid-template-columns:1fr 1fr 1.2fr 30px;gap:10px;align-items:end;margin-bottom:10px;}
.frow label{display:block;font-size:11.5px;font-weight:700;color:var(--muted);margin-bottom:6px;}
.frow select,.frow input{width:100%;height:38px;border:1px solid var(--border);border-radius:10px;padding:0 10px;font-size:12.5px;font-family:inherit;background:#fff;color:var(--text);}
.frow select:focus,.frow input:focus{outline:none;border-color:var(--primary-mid);box-shadow:0 0 0 3px var(--primary-light);}
.frow .rm{height:38px;border:none;background:none;color:#b8b3d0;font-size:13px;}
.frow .rm:hover{color:var(--red);}
.btn{height:38px;padding:0 16px;border-radius:10px;border:1px solid var(--border);background:#fff;color:var(--primary-dark);font-size:12.5px;font-weight:700;transition:.15s;}
.btn:hover{border-color:var(--primary-mid);background:var(--primary-light);}
.btn.pri{background:var(--primary);border-color:var(--primary);color:#fff;}
.btn.pri:hover{background:var(--primary-dark);}
.btn.ghost{border-color:#d4cdee;color:var(--primary);}
.btn.sm{height:34px;padding:0 14px;}

@media(max-width:900px){.stats{grid-template-columns:1fr 1fr;}}
@media(max-width:768px){
  .pg-title{font-size:16px;} .search-in input{width:100%;} .search-in{flex:1;min-width:150px;}
  .tb{padding:10px 12px;} .chips{padding:10px 12px 0;}
  .frow{grid-template-columns:1fr 1fr;} .frow .val{grid-column:1/-1;} .frow .rm{display:none;}
  .stats{gap:10px;}
}
@media(max-width:480px){.stats{grid-template-columns:1fr;}}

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
.si .chips{padding:8px 10px 0;gap:6px;}
.si .chip{height:26px;font-size:11px;font-weight:700;border-radius:999px;color:var(--si-muted);border-color:var(--si-border);}
.si .chip.on{background:var(--si-soft);border-color:#d9ccf5;color:var(--si-purple);}
.si .tbl-wrap{margin-top:0;border-top:none;max-height:640px;}
.si .chips:not(:empty)+.tbl-wrap{margin-top:8px;}
.si table.at{font-size:11px;border-collapse:collapse;}
.si .at thead th{background:linear-gradient(180deg,#0d817c,#0a706c);color:#fff;padding:8px 8px;font-size:11px;font-weight:700;line-height:1.25;border-bottom:none;vertical-align:middle;}
.si .at thead th.sortable:hover{background:linear-gradient(180deg,#0f8c86,#0a7773);}
.si .at thead th .si2{font-size:9px;opacity:.85;color:#fff;margin-left:6px;}
.si .at thead th.sorted .si2{opacity:1;color:#fff;}
.si .at tbody td{padding:6px 8px;font-size:11px;font-weight:600;color:var(--si-navy);border-bottom:1px solid #eeebf8;vertical-align:middle;background:#fff;}
.si .at tbody tr:last-child td{border-bottom:none;}
.si .at tbody tr:hover td{background:#f8f6fe;}
.si .a-main{font-weight:600;line-height:1.35;} .si .a-main b{font-weight:800;}
.si .a-toggle{font-size:11px;font-weight:700;color:var(--si-purple);margin-top:3px;}
.si .a-det{background:#f8f6fe;border-color:var(--si-border);border-radius:8px;padding:6px 10px;font-size:11px;}
.si .mod{font-weight:600;color:var(--si-navy);}
.si .op{height:auto;padding:3px 8px;border-radius:10px;font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:.3px;gap:5px;background:var(--si-soft);color:var(--si-purple);}
.si .op::before{width:5px;height:5px;}
.si .op.create{background:#ddf7e8;color:#0a9a52;} .si .op.update{background:#e3edff;color:var(--si-blue);} .si .op.delete{background:#fde4e4;color:var(--si-red);} .si .op.other{background:#f1f0f6;color:var(--si-muted);}
.si .usr{gap:7px;}
.si .usr .av{width:20px;height:20px;border-radius:6px;background:var(--si-soft);border:none;color:var(--si-purple);font-size:9.5px;}
.si .usr .nm{font-weight:700;font-size:11px;}
.si .own{font-size:9.5px;font-weight:800;color:#0a9a52;background:#ddf7e8;padding:2px 8px;margin-left:6px;}
.si .dt{font-size:11px;font-weight:600;color:var(--si-muted);}
.si .empty{padding:36px 16px;}
.si .pager{background:rgba(255,255,255,.9);border-top:1px solid var(--si-border);padding:7px 12px;font-size:12px;font-weight:700;color:var(--si-navy);}
.si .pager select{height:28px;border-radius:8px;border-color:var(--si-border);font-size:11.5px;font-weight:700;color:var(--si-navy);}
.si .pager button{min-width:28px;height:28px;border-radius:8px;border-color:var(--si-border);font-size:11.5px;font-weight:700;color:var(--si-navy);padding:0;}
.si .pager button:hover:not(:disabled){border-color:var(--si-purple);color:var(--si-purple);background:#fff;}
@media(max-width:900px){.si-totals{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;}.si-tot,.si-tot.t1,.si-tot.t6{border-radius:12px;}.si-tot::after{display:none;}}
@media(max-width:768px){.content.si{padding:10px 10px 100px;}.si-bar{padding:7px;}.si-search{flex:1 1 100%;}.si-spacer{display:none;}.si-btn{flex:1;justify-content:center;}.si-btn.si-ic{flex:0 0 32px;}}
@media(max-width:480px){.si-totals{grid-template-columns:1fr 1fr;}.si-tot small{font-size:10.5px;}}
.si-head{padding-top:4px;margin-bottom:10px;}
.si-back{width:32px;height:32px;border-radius:9px;border:1px solid var(--si-border);background:#fff;color:#6b6890;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;text-decoration:none;transition:.15s;}
.si-back:hover{border-color:#6a35c4;color:#6a35c4;background:#f4effd;}
.si-head p.si-sub{text-transform:none;font-size:11px;font-weight:500;letter-spacing:0;}
@media(max-width:560px){.si-head{flex-wrap:nowrap;align-items:center}.si-head>div:last-child{min-width:0}.si-head p.si-sub{font-size:10.5px;line-height:1.3}.si-head-ic{width:34px;height:34px}}
.si-card.fs>.si-bar,.act-card.fs>.si-bar{margin:0;border-radius:0;border-width:0 0 1px;flex-shrink:0;}
.si-rel{position:relative;}
.si-pop{position:absolute;top:38px;left:0;background:#fff;border:1px solid var(--si-border);border-radius:11px;box-shadow:0 12px 28px rgba(60,40,130,.18);min-width:190px;z-index:1300;display:none;padding:4px 0;}
.si-pop.show{display:block;}
.si-colpanel{min-width:220px;max-height:300px;overflow-y:auto;}
.si-cv-title{font-size:10.5px;font-weight:800;color:var(--si-purple);padding:6px 12px;border-bottom:1px solid var(--si-border);text-transform:uppercase;letter-spacing:.3px;}
.si-cv-item{display:flex;align-items:center;gap:8px;padding:5px 12px;font-size:12px;font-weight:600;}
.si-cv-item:hover{background:#f8f6fe;}
.si-cv-item input{width:14px;height:14px;accent-color:var(--si-purple);cursor:pointer;}
.si-cv-item label{cursor:pointer;flex:1;}
.si .at .c-sn{width:90px;white-space:nowrap;text-align:center;}
.si .at tbody td.c-sn{text-align:center;color:var(--si-muted);font-weight:700;}
@media(max-width:768px){.si-rel{flex:1 1 calc(50% - 4px);}.si-rel .si-cols-btn{width:100%;justify-content:center;}.si-bar>.si-cols-btn{flex:1 1 calc(50% - 4px);justify-content:center;}.si-colpanel{left:0;right:auto;min-width:200px;}}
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
.content{padding:16px 20px 28px;}
.modal-head{padding:14px 18px;}
.modal-head h5{font-size:15px;}
.modal-body{padding:16px 18px;}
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
.export-cards{gap:14px;padding:4px 0 0;}
.export-card{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;border-radius:12px;padding:20px 10px 18px;}
.export-card i{font-size:34px;line-height:1;margin:0;}
.export-card span{font-size:13px;font-weight:600;}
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

    <div class="si-head">
      <a class="si-back" href="dashboard.php" aria-label="Back to dashboard"><i class="fa-solid fa-chevron-left"></i></a>
      <div class="si-head-ic"><i class="fa-solid fa-clock-rotate-left"></i></div>
      <div>
        <h1>Activity log</h1>
        <p class="si-sub">Everything that changed in your account – who did what and when</p>
      </div>
    </div>

    <div class="si-bar">
      <div class="si-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="q" placeholder="Search activity, user, module…" aria-label="Search activity"></div>
      <label class="si-sel"><select id="fySel" aria-label="Financial year">
          <?php foreach($fy_options as $o): ?><option value="<?php echo $o; ?>"><?php echo str_replace('-','–',$o); ?></option><?php endforeach; ?>
          <option value="all">All time</option>
        </select><i class="fa-solid fa-chevron-down"></i></label>
      <button type="button" class="si-cols-btn filter-btn" id="btnFilter"><i class="fa-solid fa-filter"></i> More filter<span class="cnt" id="fCnt">0</span></button>
      <div class="si-rel">
        <button type="button" class="si-cols-btn" id="colVisBtn"><i class="fa-solid fa-table-columns"></i> Columns</button>
        <div class="si-pop si-colpanel" id="colVisPanel">
          <div class="si-cv-title">Show / Hide Columns</div>
          <div class="si-cv-item"><input type="checkbox" id="cv-0" data-col="0" checked><label for="cv-0">Serial Number</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-1" data-col="1" checked><label for="cv-1">Activity</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-2" data-col="2" checked><label for="cv-2">Module</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-3" data-col="3" checked><label for="cv-3">Operation</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-4" data-col="4" checked><label for="cv-4">User</label></div>
          <div class="si-cv-item"><input type="checkbox" id="cv-5" data-col="5" checked><label for="cv-5">Date &amp; time</label></div>
        </div>
      </div>
      <div class="si-spacer"></div>
      <button type="button" class="si-btn exp" id="btnRefresh" title="Refresh">Refresh <i class="fa-solid fa-rotate"></i></button>
      <button type="button" class="si-btn imp" id="btnExport" title="Export CSV">Export <i class="fa-solid fa-download"></i></button>
      <button type="button" class="si-btn exp si-ic" id="btnFs" title="Full screen"><i class="fa-solid fa-expand" id="fsIcon"></i></button>
    </div>

    <div class="si-totals-wrap">
      <div class="si-totals si-totals4" id="statsRow">
        <div class="si-tot t1"><div class="ic"><i class="fa-solid fa-clock-rotate-left"></i></div><div><small>Total Activities</small><b id="stTotal">–</b></div></div>
        <div class="si-tot t2"><div class="ic"><i class="fa-solid fa-plus"></i></div><div><small>Created</small><b id="stCreate">–</b></div></div>
        <div class="si-tot t3"><div class="ic"><i class="fa-solid fa-pen"></i></div><div><small>Updated</small><b id="stUpdate">–</b></div></div>
        <div class="si-tot t6 last"><div class="ic"><i class="fa-solid fa-trash"></i></div><div><small>Deleted</small><b id="stDelete">–</b></div></div>
      </div>
    </div>

    <div class="si-card act-card" id="actCard">
      <div class="chips" id="chips"></div>
      <div class="tbl-wrap">
        <table class="at" id="atTbl">
          <thead><tr>
            <th class="c-sn">Serial Number</th><th>Activity</th><th>Module</th><th>Operation</th>
            <th class="sortable" data-k="u">User<i class="fa-solid fa-sort si2"></i></th>
            <th class="sortable sorted" data-k="ts">Date &amp; time<i class="fa-solid fa-arrow-down-wide-short si2"></i></th>
          </tr></thead>
          <tbody id="rows"></tbody>
        </table>
      </div>
      <div class="pager">
        <span id="pgInfo">–</span>
        <div class="pg-r">
          <span>Rows</span>
          <select id="pgSize"><option>10</option><option selected>25</option><option>50</option><option>100</option></select>
          <button type="button" id="pgPrev" aria-label="Previous page"><i class="fa-solid fa-chevron-left"></i></button>
          <span id="pgNow">1 / 1</span>
          <button type="button" id="pgNext" aria-label="Next page"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>
    </div>

  </div>
</div>
</div>

<!-- Filter drawer -->
<div class="fd-ov" id="fdOv"></div>
<aside class="fd" id="fd" aria-label="Filters">
  <div class="fd-h"><button type="button" class="icon-btn" id="fdClose" aria-label="Close"><i class="fa-solid fa-chevron-right"></i></button>Filters</div>
  <div class="fd-b" id="fdBody"></div>
  <div class="fd-f">
    <button type="button" class="btn" id="fdClear">Clear all</button>
    <div class="r"><button type="button" class="btn ghost" id="fdSave">Save custom list</button><button type="button" class="btn pri" id="fdApply">Apply filter</button></div>
  </div>
</aside>

<!-- Mobile bottom navigation -->
  <a href="dashboard.php"><i class="fa-solid fa-house"></i>Home</a>
  <a href="sale-report.php"><i class="fa-solid fa-receipt"></i>Sales</a>
  <button type="button" class="fab" id="bnFab" aria-label="Quick add"><span class="circle"><i class="fa-solid fa-plus"></i></span></button>
  <a href="gst-report.php"><i class="fa-solid fa-chart-column"></i>Reports</a>
  <button type="button" id="bnMenu"><i class="fa-solid fa-bars"></i>Menu</button>
</nav>



<script>
function $(id){return document.getElementById(id);}
function mk(tag,cls,txt){var e=document.createElement(tag); if(cls) e.className=cls; if(txt!=null) e.textContent=txt; return e;}
document.querySelectorAll('.toggle-sub').forEach(function(link){
  link.addEventListener('click', function(e){
    e.stopPropagation();
    var item = link.closest('.menu-item');
    var siblings = item.parentElement.querySelectorAll(':scope > .menu-item.open');
    var isOpen = item.classList.contains('open');
    siblings.forEach(function(s){ if(s!==item) s.classList.remove('open'); });
    item.classList.toggle('open', !isOpen);
  });
});

var sidebar = $('sidebar'), mainWrap = $('mainWrap'), overlay = $('overlayBg');
function openMenu(){ if(!sidebar) return; sidebar.classList.add('mobile-open'); overlay.classList.add('show'); }
function closeMenu(){ if(sidebar) sidebar.classList.remove('mobile-open'); overlay.classList.remove('show'); }
if($('collapseBtn')) $('collapseBtn').addEventListener('click', function(){ sidebar.classList.toggle('collapsed'); mainWrap.classList.toggle('collapsed'); });
if($('mobileToggle')) $('mobileToggle').addEventListener('click', openMenu);
$('bnMenu').addEventListener('click', openMenu);
overlay.addEventListener('click', closeMenu);

function toggleDropdown(btnId, panelId){
  var btn = $(btnId), panel = $(panelId);
  if(!btn || !panel) return;
  btn.addEventListener('click', function(e){
    e.stopPropagation();
    document.querySelectorAll('.dropdown-panel.show').forEach(function(p){ if(p!==panel) p.classList.remove('show'); });
    panel.classList.toggle('show');
  });
}
toggleDropdown('notifBtn','notifPanel');
toggleDropdown('phoneBtn','phonePanel');
toggleDropdown('profileBtn','profilePanel');
document.addEventListener('click', function(){
  document.querySelectorAll('.dropdown-panel.show').forEach(function(p){ p.classList.remove('show'); });
});

/* Hide / show amounts (works for dynamically updated cells too) */
var hidden = false;
function setAmt(el, text){
  el.dataset.orig = text;
  el.textContent = hidden ? '₹ ••••••' : text;
}
if($('eyeToggle')) $('eyeToggle').addEventListener('click', function(){
  hidden = !hidden;
  if($('eyeIcon')) $('eyeIcon').className = hidden ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
  document.querySelectorAll('.amt').forEach(function(el){
    if(hidden){ el.dataset.orig = el.dataset.orig || el.textContent; el.textContent = '₹ ••••••'; }
    else if(el.dataset.orig){ el.textContent = el.dataset.orig; }
  });
});

/* ---------- Quick action bar wiring (re-uses the header buttons, so links always match) ---------- */
(function(){
  var bar=$('qaBar'); if(!bar) return;
  var src=[].slice.call(document.querySelectorAll('.topbar .qbtn'));
  function norm(t){return String(t).replace(/^[\s+]+/,'').trim().toLowerCase();}
  bar.querySelectorAll('.qa-tile').forEach(function(a){
    var m=src.filter(function(b){return norm(b.textContent)===a.dataset.label;})[0];
    if(!m) return;
    var h=m.getAttribute('href');
    if(h && h!=='#') a.href=h;
    else a.addEventListener('click',function(e){ e.preventDefault(); m.click(); });
  });
  var eye=$('eyeToggle');
  if(eye){ $('qaEye').addEventListener('click',function(){ eye.click(); $('qaEyeIcon').className=hidden?'fa-solid fa-eye-slash':'fa-solid fa-eye'; }); }
  else $('qaEye').style.display='none';
  var sl=document.querySelector('.topbar [data-slot="search"]');
  if(sl){ var sb=sl.matches('button,a')?sl:(sl.querySelector('button,a,[onclick]')||sl); $('qaSearch').addEventListener('click',function(e){ e.stopPropagation(); sb.click(); }); }
  else $('qaSearch').style.display='none';
})();

/* ================= Activity log page ================= */
(function(){
  var COMPANY=<?php echo json_encode($company_name); ?>;
  var CUR_FY='<?php echo $cur_fy; ?>';
  var ALL=[], view=[], page=1, size=25, sortK='ts', sortDir=-1, query='', applied=[], draft=[], activeList='';
  var MON={january:0,february:1,march:2,april:3,may:4,june:5,july:6,august:7,september:8,october:9,november:10,december:11};

  function parseTs(t){
    var m=/([A-Za-z]+)\s+(\d+)(?:st|nd|rd|th)?\s+(\d{4}),?\s+(\d+):(\d+)\s*(am|pm)/i.exec(String(t||''));
    if(m){ var mo=MON[m[1].toLowerCase()]; if(mo!==undefined){ var h=+m[4]%12; if(m[6].toLowerCase()==='pm') h+=12; return new Date(+m[3],mo,+m[2],h,+m[5]); } }
    var d=new Date(t); return isNaN(d)?null:d;
  }
  function opOf(s){
    if(/delet|remov|cancel/i.test(s)) return 'Delete';
    if(/updat|edit|chang|modif/i.test(s)) return 'Update';
    if(/creat|add|submit|sign\s*up|generat/i.test(s)) return 'Create';
    if(/log(ged)?\s*in|login/i.test(s)) return 'Login';
    return 'Other';
  }
  function modOf(s){
    if(/custom field/i.test(s)) return 'Custom Fields';
    if(/sign\s*up/i.test(s)) return '-';
    if(/sale|invoice/i.test(s)) return 'Sales';
    if(/purchase|bill/i.test(s)) return 'Purchase';
    if(/receipt/i.test(s)) return 'Receipt';
    if(/payment/i.test(s)) return 'Payment';
    if(/journal/i.test(s)) return 'Journal';
    if(/statutory|gst/i.test(s)) return 'Statutory Information';
    if(/company/i.test(s)) return 'Company';
    if(/ledger|party|customer|supplier/i.test(s)) return 'Parties';
    if(/item|stock/i.test(s)) return 'Items';
    return 'General';
  }
  function norm(it){
    var text=String(it.a||'')+String(it.b||'');
    var ts=parseTs(it.dt||it.t);
    return { u:String(it.u||'-'), t:String(it.t||''), a:String(it.a||''), b:String(it.b||''), d:String(it.d||''),
      text:text, m:it.m||modOf(text), o:it.o||opOf(text), ts:ts, own:(it.own!==undefined?!!it.own:String(it.u||'').toUpperCase()===COMPANY.toUpperCase()) };
  }

  /* ---------- load ---------- */
  function skeleton(){
    var tb=$('rows'); tb.innerHTML='';
    for(var i=0;i<6;i++){ var tr=mk('tr','skel'); for(var j=0;j<5;j++){ var td=mk('td'); td.appendChild(mk('div')); tr.appendChild(td);} tb.appendChild(tr); }
  }
  /* DEMO ONLY: set DEMO_MODE=false (or delete demoRows) to remove the 25 dummy rows */
  var DEMO_MODE=true;
  function demoRows(){
    var us=['OM RUBBER AGENCY','RAHUL','AMIT','PRIYA'], ev=['Sale invoice INV-%s created','Purchase bill PB-%s updated','Receipt RC-%s added','Item Rubber Sheet %s deleted','Party Sharma Traders edited %s'], out=[];
    for(var i=1;i<=25;i++){ var u=us[i%4], n=('000'+i).slice(-3), dt=new Date(2026,10,30-i,9+(i%9),(i*7)%60);
      var p=function(x){return ('0'+x).slice(-2);};
      out.push({u:u,a:ev[i%5].replace('%s',n),b:' by '+u,d:'Amount \u20b9'+(i*1250).toLocaleString('en-IN'),t:dt.getFullYear()+'-'+p(dt.getMonth()+1)+'-'+p(dt.getDate())+' '+p(dt.getHours())+':'+p(dt.getMinutes())+':00'}); }
    return out;
  }
  function load(){
    skeleton();
    fetch('dashboard-data.php?action=activity&limit=500&fy='+encodeURIComponent($('fySel').value),{credentials:'same-origin'})
      .then(function(r){return r.json();})
      .then(function(d){
        if(!d.ok) throw new Error('not connected');
        var it=d.items||[]; if(!it.length&&DEMO_MODE) it=demoRows(); ALL=it.map(norm); page=1; render();
      })
      .catch(function(){ if(DEMO_MODE){ ALL=demoRows().map(norm); page=1; render(); } else { ALL=[]; render('Activity log is not connected yet. Check dashboard-data.php.'); } });
  }

  /* ---------- filtering ---------- */
  function fyRange(){
    var v=$('fySel').value; if(v==='all') return null;
    var y=+v.slice(0,4); return [new Date(y,3,1), new Date(y+1,2,31,23,59,59)];
  }
  function dayOf(d){ return new Date(d.getFullYear(),d.getMonth(),d.getDate()).getTime(); }
  function test(row,f){
    var v=String(f.val||'').trim(); if(v==='') return true;
    if(f.field==='Date'){
      if(!row.ts) return false; var p=v.split('-'); if(p.length<3) return true;
      var tgt=new Date(+p[0],+p[1]-1,+p[2]).getTime(), day=dayOf(row.ts);
      return f.cond==='Before'?day<tgt:f.cond==='After'?day>tgt:day===tgt;
    }
    var h=String({Activity:row.text,Module:row.m,Operation:row.o,User:row.u}[f.field]||'').toLowerCase(); v=v.toLowerCase();
    switch(f.cond){
      case 'Not contains': return h.indexOf(v)<0;
      case 'Equals': return h===v;
      case 'Not equal': return h!==v;
      case 'Starts with': return h.indexOf(v)===0;
      case 'Ends with': return h.length>=v.length && h.lastIndexOf(v)===h.length-v.length;
      default: return h.indexOf(v)>=0;
    }
  }
  function groupsActive(g){ return g.map(function(x){return x.filter(function(f){return String(f.val||'').trim()!=='';});}).filter(function(x){return x.length;}); }
  function compute(){
    var fr=fyRange(), q=query.trim().toLowerCase(), gs=groupsActive(applied);
    view=ALL.filter(function(r){
      if(fr && r.ts && (r.ts<fr[0]||r.ts>fr[1])) return false;
      if(q && (r.text+' '+r.u+' '+r.m+' '+r.o).toLowerCase().indexOf(q)<0) return false;
      if(gs.length){ return gs.some(function(g){ return g.every(function(f){return test(r,f);}); }); }
      return true;
    });
    view.sort(function(a,b){
      var x,y; if(sortK==='ts'){ x=a.ts?a.ts.getTime():0; y=b.ts?b.ts.getTime():0; } else { x=a.u.toLowerCase(); y=b.u.toLowerCase(); }
      return (x<y?-1:x>y?1:0)*sortDir;
    });
  }

  /* ---------- render ---------- */
  function initials(n){ var p=String(n||'?').trim().split(/\s+/); return ((p[0]||'?')[0]+(p.length>1?p[1][0]:'')).toUpperCase(); }
  function fmtDate(r){ if(!r.ts) return r.t||'-'; var d=r.ts, M=['January','February','March','April','May','June','July','August','September','October','November','December'];
    var n=d.getDate(), s=(n%10===1&&n!==11)?'st':(n%10===2&&n!==12)?'nd':(n%10===3&&n!==13)?'rd':'th', h=d.getHours()%12||12, mi=('0'+d.getMinutes()).slice(-2);
    return M[d.getMonth()]+' '+n+s+' '+d.getFullYear()+', '+h+':'+mi+' '+(d.getHours()>=12?'pm':'am'); }
  function row(r,n){
    var tr=mk('tr');
    var c1=mk('td'), main=mk('div','a-main'); main.appendChild(document.createTextNode(r.a)); if(r.b) main.appendChild(mk('b',null,r.b)); c1.appendChild(main);
    if(r.d){
      var tg=mk('button','a-toggle','View more'); tg.type='button'; var det=mk('div','a-det',r.d);
      tg.addEventListener('click',function(){ var s=det.classList.toggle('show'); tg.textContent=s?'View less':'View more'; });
      c1.appendChild(tg); c1.appendChild(det);
    }
    var c2=mk('td'); c2.appendChild(mk('span','mod',r.m));
    var c3=mk('td'); c3.appendChild(mk('span','op '+r.o.toLowerCase().replace(/[^a-z]/g,''),r.o));
    var c4=mk('td'), u=mk('div','usr'); u.appendChild(mk('span','av',initials(r.u))); var nm=mk('span','nm',r.u); u.appendChild(nm); if(r.own) u.appendChild(mk('span','own','Own')); c4.appendChild(u);
    var c5=mk('td'); c5.appendChild(mk('span','dt',fmtDate(r)));
    var c0=mk('td','c-sn',String(n)); [c0,c1,c2,c3,c4,c5].forEach(function(c){tr.appendChild(c);}); return tr;
  }
  function render(err){
    compute();
    var tb=$('rows'); tb.innerHTML='';
    var pages=Math.max(1,Math.ceil(view.length/size)); if(page>pages) page=pages;
    var start=(page-1)*size, slice=view.slice(start,start+size);
    if(!slice.length){
      var tr=mk('tr'), td=mk('td'); td.colSpan=6; var e=mk('div','empty'); e.appendChild(mk('i','fa-regular fa-folder-open'));
      e.appendChild(document.createTextNode(err||(ALL.length?'No activity matches your search or filters.':'No activity yet.'))); td.appendChild(e); tr.appendChild(td); tb.appendChild(tr);
    } else slice.forEach(function(r,i){ tb.appendChild(row(r,start+i+1)); });
    $('pgInfo').textContent=view.length?('Showing '+(start+1)+'–'+(start+slice.length)+' of '+view.length):'No records';
    $('pgNow').textContent=page+' / '+pages; $('pgPrev').disabled=page<=1; $('pgNext').disabled=page>=pages;
    var c=function(o){return view.filter(function(r){return r.o===o;}).length;};
    $('stTotal').textContent=view.length; $('stCreate').textContent=c('Create'); $('stUpdate').textContent=c('Update'); $('stDelete').textContent=c('Delete');
    var n=groupsActive(applied).reduce(function(a,g){return a+g.length;},0);
    $('fCnt').textContent=n; $('btnFilter').classList.toggle('has',n>0);
    renderChips();
  }

  /* ---------- saved lists ---------- */
  function lists(){ try{ return JSON.parse(localStorage.getItem('hk_act_lists')||'[]'); }catch(e){ return []; } }
  function putLists(l){ try{ localStorage.setItem('hk_act_lists',JSON.stringify(l)); }catch(e){} }
  function renderChips(){
    var box=$('chips'), l=lists(); box.innerHTML='';
    if(!l.length) return;
    var all=mk('span','chip'+(activeList===''?' on':''),'All activity'); all.addEventListener('click',function(){ activeList=''; applied=[]; page=1; render(); }); box.appendChild(all);
    l.forEach(function(it,i){
      var c=mk('span','chip'+(activeList===it.name?' on':''),it.name), x=mk('i','fa-solid fa-xmark x');
      x.addEventListener('click',function(e){ e.stopPropagation(); var n=lists(); n.splice(i,1); putLists(n); if(activeList===it.name){activeList='';applied=[];} render(); });
      c.appendChild(x); c.addEventListener('click',function(){ activeList=it.name; applied=JSON.parse(JSON.stringify(it.groups)); page=1; render(); }); box.appendChild(c);
    });
  }

  /* ---------- filter drawer ---------- */
  var FIELDS=['Activity','Module','Operation','User','Date'];
  var CONDS=['Contains','Not contains','Equals','Not equal','Starts with','Ends with'], DCONDS=['On','Before','After'];
  function blank(){ return {field:'Activity',cond:'Contains',val:''}; }
  function opt(sel,list,cur){ list.forEach(function(v){ var o=mk('option',null,v); o.value=v; if(v===cur) o.selected=true; sel.appendChild(o); }); }
  function drawFilters(){
    var body=$('fdBody'); body.innerHTML='';
    draft.forEach(function(g,gi){
      var box=mk('div','grp');
      g.forEach(function(f,fi){
        var r=mk('div','frow');
        var a=mk('div'); a.appendChild(mk('label',null,'Field')); var s1=mk('select'); opt(s1,FIELDS,f.field); a.appendChild(s1);
        var b=mk('div'); b.appendChild(mk('label',null,'Condition')); var s2=mk('select'); opt(s2,f.field==='Date'?DCONDS:CONDS,f.cond); b.appendChild(s2);
        var c=mk('div','val'); c.appendChild(mk('label',null,f.field)); var inp=mk('input'); inp.type=f.field==='Date'?'date':'text'; inp.value=f.val; c.appendChild(inp);
        var rm=mk('button','rm'); rm.type='button'; rm.innerHTML='<i class="fa-solid fa-xmark"></i>'; rm.title='Remove';
        s1.addEventListener('change',function(){ f.field=s1.value; f.cond=f.field==='Date'?'On':'Contains'; f.val=''; drawFilters(); });
        s2.addEventListener('change',function(){ f.cond=s2.value; });
        inp.addEventListener('input',function(){ f.val=inp.value; });
        inp.addEventListener('keydown',function(e){ if(e.key==='Enter') applyDraft(); });
        rm.addEventListener('click',function(){ g.splice(fi,1); if(!g.length) draft.splice(gi,1); if(!draft.length) draft=[[blank()]]; drawFilters(); });
        [a,b,c,rm].forEach(function(x){r.appendChild(x);}); box.appendChild(r);
      });
      var and=mk('button','btn sm','AND'); and.type='button'; and.addEventListener('click',function(){ g.push(blank()); drawFilters(); }); box.appendChild(and);
      body.appendChild(box);
    });
    var or=mk('button','btn sm','OR'); or.type='button'; or.addEventListener('click',function(){ draft.push([blank()]); drawFilters(); }); body.appendChild(or);
  }
  function openFd(){ draft=applied.length?JSON.parse(JSON.stringify(applied)):[[blank()]]; drawFilters(); $('fd').classList.add('show'); $('fdOv').classList.add('show'); }
  function closeFd(){ $('fd').classList.remove('show'); $('fdOv').classList.remove('show'); }
  function applyDraft(){ applied=JSON.parse(JSON.stringify(draft)); activeList=''; page=1; closeFd(); render(); }
  $('btnFilter').addEventListener('click',openFd);
  $('fdClose').addEventListener('click',closeFd); $('fdOv').addEventListener('click',closeFd);
  $('fdApply').addEventListener('click',applyDraft);
  $('fdClear').addEventListener('click',function(){ draft=[[blank()]]; applied=[]; activeList=''; drawFilters(); page=1; render(); });
  $('fdSave').addEventListener('click',function(){
    var g=groupsActive(draft); if(!g.length){ alert('Add at least one filter value first.'); return; }
    var name=prompt('Name this custom list'); if(!name) return; name=name.trim(); if(!name) return;
    var l=lists().filter(function(x){return x.name!==name;}); l.push({name:name,groups:g}); putLists(l);
    applied=JSON.parse(JSON.stringify(g)); activeList=name; page=1; closeFd(); render();
  });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape'){ closeFd(); if($('actCard').classList.contains('fs')) toggleFs(); } });

  /* ---------- toolbar ---------- */
  var qt=null; $('q').addEventListener('input',function(){ var v=this.value; clearTimeout(qt); qt=setTimeout(function(){ query=v; page=1; render(); },180); });
  $('btnRefresh').addEventListener('click',load);
  $('fySel').addEventListener('change',function(){ page=1; load(); });
  $('pgSize').addEventListener('change',function(){ size=+this.value; page=1; render(); });
  $('pgPrev').addEventListener('click',function(){ if(page>1){ page--; render(); } });
  $('pgNext').addEventListener('click',function(){ page++; render(); });
  document.querySelectorAll('th.sortable').forEach(function(th){
    th.addEventListener('click',function(){
      var k=th.dataset.k; if(sortK===k) sortDir*=-1; else { sortK=k; sortDir=k==='ts'?-1:1; }
      document.querySelectorAll('th.sortable').forEach(function(x){ x.classList.toggle('sorted',x===th); var i=x.querySelector('.si2'); if(i) i.className='fa-solid '+(x===th?(sortDir<0?'fa-arrow-down-wide-short':'fa-arrow-up-short-wide'):'fa-sort')+' si2'; });
      page=1; render();
    });
  });
  var _bar=document.querySelector('.si-bar'), _ph=document.createComment('bar');
  function toggleFs(){ var c=$('actCard'), on=c.classList.toggle('fs'); if(on){ _bar.parentNode.insertBefore(_ph,_bar); c.insertBefore(_bar,c.firstChild); } else if(_ph.parentNode){ _ph.parentNode.insertBefore(_bar,_ph); _ph.parentNode.removeChild(_ph); } $('fsIcon').className=on?'fa-solid fa-compress':'fa-solid fa-expand'; document.body.style.overflow=on?'hidden':''; }
  $('btnFs').addEventListener('click',toggleFs);
  $('btnExport').addEventListener('click',function(){
    compute(); var esc=function(v){ v=String(v==null?'':v); return /[",\n]/.test(v)?'"'+v.replace(/"/g,'""')+'"':v; };
    var out=[['Activity','Module','Operation','User','Date & Time'].join(',')];
    view.forEach(function(r){ out.push([r.text,r.m,r.o,r.u,fmtDate(r)].map(esc).join(',')); });
    var a=document.createElement('a'); a.href=URL.createObjectURL(new Blob(['\ufeff'+out.join('\n')],{type:'text/csv;charset=utf-8'})); a.download='activity-log.csv'; document.body.appendChild(a); a.click(); a.remove();
  });

  $('fySel').value=CUR_FY;
  load();
})();

  /* ---------- column chooser ---------- */
  (function(){
    var btn=$('colVisBtn'), pan=$('colVisPanel'), tbl=$('atTbl');
    function apply(){ var st=document.getElementById('colStyle'); if(!st){ st=document.createElement('style'); st.id='colStyle'; document.head.appendChild(st); }
      var css=''; pan.querySelectorAll('input[type=checkbox]').forEach(function(k){ if(!k.checked){ var n=(+k.dataset.col)+1; css+='#atTbl th:nth-child('+n+'),#atTbl td:nth-child('+n+'){display:none;}'; } }); st.textContent=css; }
    btn.addEventListener('click',function(e){ e.stopPropagation(); document.querySelectorAll('.si-pop.show').forEach(function(p){ if(p!==pan) p.classList.remove('show'); }); pan.classList.toggle('show'); });
    pan.addEventListener('click',function(e){ e.stopPropagation(); });
    pan.querySelectorAll('input[type=checkbox]').forEach(function(k){ k.addEventListener('change',apply); });
    document.addEventListener('click',function(){ pan.classList.remove('show'); });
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
</body>
</html>