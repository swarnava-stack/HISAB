<?php
$company_name = "OM RUBBER AGENCY";
$phone = "+91 9978478401";
$active_page = "reports";
$page_title = "Customer Outstanding";

/* Dummy data (replace with DB query). Each invoice: party, type, number, date, amount. Received amounts default to 0. */
$data = json_decode('{"parties": {"Datta Rubbers": {"g": "Customers", "m": "9830012345"}, "Deb Industries": {"g": "Customers", "m": "9830023456"}, "Lakshya Polymer Industries": {"g": "Customers", "m": "9830034567"}, "M/S Manna Rubber Enterprise": {"g": "Customers", "m": "9830045678"}, "M/S Ranajit Enterprise": {"g": "Customers", "m": "9830056789"}, "M/S S D Traders": {"g": "Customers", "m": "9830067890"}, "M/S Sur Rubber": {"g": "Customers", "m": "9830078901"}, "Maa Rubber": {"g": "Customers", "m": "9830089012"}, "Sankar Singha": {"g": "Customers", "m": "9830090123"}, "Sur Enterprise": {"g": "Customers", "m": "9830101234"}}, "inv": [{"p": "Maa Rubber", "t": "Sale", "no": "MJGRS/26-27/1", "d": "2026-04-02", "a": 785400}, {"p": "Sur Enterprise", "t": "Sale", "no": "MJGRS/26-27/2", "d": "2026-04-03", "a": 1076250}, {"p": "M/S Sur Rubber", "t": "Sale", "no": "MJGRS/26-27/3", "d": "2026-04-07", "a": 873600}, {"p": "M/S Ranajit Enterprise", "t": "Sale", "no": "MJGRS/26-27/4", "d": "2026-04-08", "a": 1055250}, {"p": "M/S Ranajit Enterprise", "t": "Sale", "no": "MJGRS/26-27/5", "d": "2026-04-09", "a": 2500000}, {"p": "Maa Rubber", "t": "Sale", "no": "MJGRS/26-27/6", "d": "2026-04-09", "a": 844200}, {"p": "M/S Sur Rubber", "t": "Sale", "no": "MJGRS/26-27/7", "d": "2026-04-13", "a": 873600}, {"p": "Lakshya Polymer Industries", "t": "Sale", "no": "MJGRS/26-27/8", "d": "2026-04-19", "a": 663705}, {"p": "M/S Ranajit Enterprise", "t": "Sale", "no": "MJGRS/26-27/9", "d": "2026-04-22", "a": 2400000}, {"p": "M/S Sur Rubber", "t": "Sale", "no": "MJGRS/26-27/10", "d": "2026-04-25", "a": 1155000}, {"p": "M/S Sur Rubber", "t": "Sale", "no": "MJGRS/26-27/11", "d": "2026-05-04", "a": 1218000}, {"p": "M/S Sur Rubber", "t": "Sale", "no": "MJGRS/26-27/12", "d": "2026-05-10", "a": 2205000}, {"p": "Lakshya Polymer Industries", "t": "Sale", "no": "MJGRS/26-27/13", "d": "2026-05-10", "a": 534114}, {"p": "M/S S D Traders", "t": "Sale", "no": "MJGRS/26-27/34", "d": "2026-05-12", "a": 3000000}, {"p": "Sankar Singha", "t": "Sale", "no": "MJGRS/26-27/14", "d": "2026-06-01", "a": 1008000}, {"p": "Sankar Singha", "t": "Sale", "no": "MJGRS/26-27/15", "d": "2026-06-03", "a": 630000}, {"p": "Lakshya Polymer Industries", "t": "Sale", "no": "MJGRS/26-27/16", "d": "2026-06-12", "a": 688800}, {"p": "M/S Sur Rubber", "t": "Sale", "no": "MJGRS/26-27/17", "d": "2026-06-15", "a": 2095800}, {"p": "M/S S D Traders", "t": "Sale", "no": "MJGRS/26-27/36", "d": "2026-06-18", "a": 3200000}, {"p": "M/S Sur Rubber", "t": "Sale", "no": "MJGRS/26-27/18", "d": "2026-06-26", "a": 1050000}, {"p": "Lakshya Polymer Industries", "t": "Sale", "no": "MJGRS/26-27/19", "d": "2026-06-28", "a": 612360}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/21", "d": "2026-07-05", "a": 1071000}, {"p": "M/S S D Traders", "t": "Sale", "no": "MJGRS/26-27/37", "d": "2026-07-07", "a": 2847050}, {"p": "M/S Sur Rubber", "t": "Sale", "no": "MJGRS/26-27/22", "d": "2026-07-15", "a": 1050000}, {"p": "Lakshya Polymer Industries", "t": "Sale", "no": "MJGRS/26-27/23", "d": "2026-07-21", "a": 822360}, {"p": "Sur Enterprise", "t": "Sale", "no": "MJGRS/26-27/24", "d": "2026-07-30", "a": 4200000}, {"p": "M/S Manna Rubber Enterprise", "t": "Sale", "no": "MJGRS/26-27/31", "d": "2026-08-05", "a": 1500000}, {"p": "Lakshya Polymer Industries", "t": "Sale", "no": "MJGRS/26-27/26", "d": "2026-08-12", "a": 866880}, {"p": "Lakshya Polymer Industries", "t": "Sale", "no": "MJGRS/26-27/27", "d": "2026-08-13", "a": 819907}, {"p": "Lakshya Polymer Industries", "t": "Sale Return", "no": "SR-1", "d": "2026-08-14", "a": -866880}, {"p": "Sur Enterprise", "t": "Sale", "no": "MJGRS/26-27/25", "d": "2026-08-20", "a": 4100000}, {"p": "Lakshya Polymer Industries", "t": "Sale Return", "no": "SR-2", "d": "2026-08-22", "a": -819907}, {"p": "M/S S D Traders", "t": "Sale", "no": "MJGRS/26-27/40", "d": "2026-08-25", "a": 3100000}, {"p": "Sur Enterprise", "t": "Sale", "no": "MJGRS/26-27/29", "d": "2026-09-10", "a": 4138300}, {"p": "Sankar Singha", "t": "Sale", "no": "MJGRS/26-27/30", "d": "2026-09-14", "a": 1564080}, {"p": "M/S Ranajit Enterprise", "t": "Sale", "no": "MJGRS/26-27/33", "d": "2026-09-20", "a": 2046800}, {"p": "M/S S D Traders", "t": "Sale", "no": "MJGRS/26-27/41", "d": "2026-09-30", "a": 3100000}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/35", "d": "2026-10-01", "a": 1108800}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/38", "d": "2026-10-08", "a": 1117200}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/39", "d": "2026-10-11", "a": 1117200}, {"p": "M/S Manna Rubber Enterprise", "t": "Sale", "no": "MJGRS/26-27/32", "d": "2026-10-15", "a": 1524420}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/43", "d": "2026-10-23", "a": 1142400}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/45", "d": "2026-10-28", "a": 999600}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/54", "d": "2026-11-17", "a": 1125600}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/56", "d": "2026-11-23", "a": 504000}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/57", "d": "2026-11-24", "a": 954844}, {"p": "Deb Industries", "t": "Sale", "no": "MJGRS/26-27/58", "d": "2026-12-01", "a": 1312500}, {"p": "Datta Rubbers", "t": "Sale", "no": "MJGRS/26-27/60", "d": "2026-12-02", "a": 510300}]}', true);
$asOn = '2026-12-04';
$fy = '2026-27';
function money($v){ return '&#8377;'.number_format(abs((float)$v),2,'.',','); }
function drcr($v){ return money($v).' '.($v<0?'Cr':'Dr'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Item Report Customers Wise | HisabKitab</title>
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
.sv-field{position:relative;}
.sv-field>i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--primary);font-size:13px;pointer-events:none;}
.sv-field select,.sv-field input{height:40px;border:1px solid var(--border);border-radius:10px;background:#fff;color:var(--text);font:600 12.5px 'Plus Jakarta Sans',sans-serif;padding:0 12px 0 34px;}
.sv-field select{min-width:190px;max-width:260px;} .sv-field input{width:260px;}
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
.nm{font-weight:700;display:flex;align-items:center;gap:10px;} .nm small{display:block;font-size:10.5px;color:var(--muted);font-weight:600;}
.ic{width:30px;height:30px;border-radius:9px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;}
.gt{display:inline-block;background:var(--primary-light);color:var(--primary-dark);border-radius:7px;padding:2px 9px;font-size:11.5px;font-weight:700;}
.sv td.g{color:var(--text);font-weight:700;} .sv td.zero{color:#b9b4cf;} .sv td.sa{color:var(--green);font-weight:800;} .sv td.vl{font-weight:800;color:var(--primary-dark);}
.chip{display:inline-flex;align-items:center;gap:6px;border-radius:20px;padding:3px 11px;font-size:11px;font-weight:800;}
.chip::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor;}
.chip.Goods{background:#e9f7f0;color:var(--green);} .chip.Service{background:#eaf1fd;color:var(--blue);}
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
  .sv-field,.sv-field select,.sv-field input{width:100%;min-width:0;max-width:none;}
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
.sx .sv td.vl{color:#0b8f64;font-weight:800;}
@media(max-width:768px){
 .sx .sv-bar{gap:8px;padding:8px;}
 .sx .sv-bar>.sv-field:nth-of-type(3),.sx .sv-bar>.sv-field:nth-of-type(4){flex:1 1 calc(50% - 4px);width:auto;min-width:0;}
 .sx .sv-bar>.sv-field:nth-of-type(3) select,.sx .sv-bar>.sv-field:nth-of-type(4) select{width:100%;padding-left:28px;}
 .sx .sv-stat span.l{white-space:normal;line-height:1.2;}
 .sx .sv-stat b{font-size:13px;}
 .sx .sv-wrap{-webkit-overflow-scrolling:touch;}
 .sx .sv td,.sx .sv th{font-size:10.5px;}
 .sx .sv tfoot td{font-size:10.5px;}
 .sx .sv-foot{padding:8px 10px;}
}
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
<style>.sx .sv tr.grp td{text-align:center;font-weight:800;color:#1b1f4f;background:#f7f5fd;padding:7px 12px;}
.sx .sv tr.ob td,.sx .sv tr.cb td{font-weight:700;color:#1b1f4f;}.sx .sv tr.cb td{background:#f1fbf8;}
.sx .sv td.vn{color:#6a35c4;font-weight:600;}.sx .sv .vn{color:#6a35c4;font-weight:600;}
.sx .sv .ra{width:26px;height:26px;border:1px solid #e8e4f5;border-radius:8px;background:#fff;color:#6a35c4;cursor:pointer;}
.sx .sv thead tr.fr th{background:#fff;padding:5px 6px;position:sticky;top:29px;z-index:3;border-bottom:1px solid #e8e4f5;}
.sx .sv thead tr.fr input{width:100%;min-width:90px;height:26px;border:1px solid #e0dcf0;border-radius:7px;padding:0 8px;font-size:11px;font-family:inherit;color:#1b1f4f;background:#fff;}
.sx .sv thead tr.fr input:focus{outline:none;border-color:#6a35c4;}
.sx .sv td.p,.sx .sv thead th.p{left:0 !important;min-width:110px !important;}
.tg{display:inline-flex;align-items:center;gap:7px;font-size:11.5px;font-weight:700;color:#1b1f4f;cursor:pointer;white-space:nowrap;}
.tg input{display:none;}.tg i{width:30px;height:17px;border-radius:99px;background:#d9d5ec;position:relative;transition:.2s;flex:0 0 auto;}
.tg i::after{content:"";position:absolute;top:2px;left:2px;width:13px;height:13px;border-radius:50%;background:#fff;transition:.2s;}
.tg input:checked+i{background:#6a35c4;}.tg input:checked+i::after{left:15px;}
.si-led-btn b{background:#fff;color:#5427a8;border-radius:99px;font-size:10px;padding:1px 6px;}
@media(max-width:768px){.sx .sv-stats{display:none !important;}.tg{flex:1 1 calc(50% - 4px);}.sx .sv td.p,.sx .sv thead th.p{min-width:84px !important;}}
.sx .sv th.sn,.sx .sv td.sn{position:sticky;left:0;z-index:2;width:62px;min-width:62px;max-width:62px;text-align:center;background:#fff;}
.sx .sv thead th.sn{background:#0d817c;z-index:6;}.sx .sv tr.cb td.sn{background:#f1fbf8;}.sx .sv tr.grp td.sn{background:#f7f5fd;}
.sx .sv td.p,.sx .sv thead th.p{left:62px !important;}
@media(max-width:768px){.sx .sv th.sn,.sx .sv td.sn{width:46px;min-width:46px;max-width:46px;font-size:11px;}.sx .sv td.p,.sx .sv thead th.p{left:46px !important;}}
.sx .sv tr.cb td,.sx .sv tr.cb td.p,.sx .sv tr.cb td.sn{background:#f1fbf8 !important;}
.rd{display:inline-flex;align-items:center;gap:12px;font-size:11.5px;font-weight:700;color:#1b1f4f;}
.rd label{display:inline-flex;align-items:center;gap:6px;cursor:pointer;white-space:nowrap;}.rd input{display:none;}
.rd i{width:14px;height:14px;border-radius:50%;border:2px solid #b9b2d6;background:#fff;box-sizing:border-box;}
.rd input:checked+i{border:4px solid #6a35c4;}
.si-sel{height:34px;min-width:150px;display:inline-flex;align-items:center;justify-content:space-between;gap:10px;padding:0 12px;border:1px solid #e0dcf0;border-radius:10px;background:#fff;color:#1b1f4f;font:600 11.5px inherit;font-family:inherit;cursor:pointer;}
.si-sel:disabled{opacity:.55;cursor:not-allowed;}
#selPanel{min-width:240px;padding:10px;}#selQ{width:100%;height:30px;border:1px solid #e0dcf0;border-radius:8px;padding:0 10px;font:inherit;font-size:11.5px;margin-bottom:6px;box-sizing:border-box;}
#selList{max-height:180px;overflow:auto;}
.selbtn{display:flex;gap:8px;margin-top:8px;}.selbtn button{flex:1;height:30px;border-radius:8px;border:1px solid #e0dcf0;background:#fff;color:#1b1f4f;font:700 11.5px inherit;font-family:inherit;cursor:pointer;}
.selbtn button:last-child{background:#6a35c4;border-color:#6a35c4;color:#fff;}
@media(max-width:768px){.rd{flex:1 1 100%;}.si-rel:has(#selBtn){flex:1 1 100%;}.si-sel{width:100%;}}
.sx .sv th[data-sort]{cursor:pointer;user-select:none;}.sx .sv .lk{color:#6a35c4;font-weight:600;}
.sx .sv .ac{display:inline-flex;gap:8px;margin-left:6px;color:#6a35c4;font-size:12px;}.sx .sv .ac .fa-paper-plane{color:#e0a31b;}.sx .sv .ac .fa-whatsapp{color:#25b061;}
.sx .sv tbody tr.gh td{text-align:center;font-weight:800;color:#5427a8;background:#f3effb;cursor:pointer;}.sx .sv tbody tr.gh i.fa-chevron-down,.sx .sv tbody tr.gh i.fa-chevron-right{font-size:10px;margin-right:6px;}
.sx .sv tbody tr.gtr td{font-weight:800;color:#1b1f4f;background:#f1fbf8;}
.sx .sv tfoot td{background:#f1fbf8 !important;font-weight:800;color:#1b1f4f;border-top:2px solid #bfe7de;}.sx .sv tfoot{position:sticky;bottom:0;z-index:4;}
.sx .sv thead tr.fr th{background:#fff !important;background-image:none !important;}
.sx .sv thead th{position:sticky;top:0;z-index:6;}.sx .sv thead tr.fr th{z-index:5;}
@media(max-width:768px){.rd{flex:1 1 100%;flex-wrap:wrap;}}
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
      <div class="sv-head-ic"><i class="fa-solid fa-users"></i></div>
      <div class="sv-title">Customer Outstanding<small><?php echo htmlspecialchars($company_name); ?> &nbsp;•&nbsp; FY <?php echo $fy; ?></small></div>
      <button type="button" class="sv-pin" id="svPin" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-star"></i></button>
    </div>

      <div class="sv-bar">
        <div class="rd" id="rdView"><label><input type="radio" name="view" value="party" checked><i></i>Party Wise</label><label><input type="radio" name="view" value="inv"><i></i>Invoice Wise</label><label><input type="radio" name="view" value="pinv"><i></i>Party Wise Invoices</label></div>
        <label class="tg"><input type="checkbox" id="tgJr"><i></i><span>Hide Journal</span></label>
        <div class="sv-field"><i class="fa-solid fa-magnifying-glass"></i><input type="text" id="svQ" placeholder="Search" aria-label="Search"></div>
        <div class="sv-field"><i class="fa-solid fa-filter"></i><select id="svTT" aria-label="Transaction type"><option value="">All Transactions</option><option>Sale</option><option>Sale Return</option><option>Journal</option></select></div>
        <div class="sv-field"><i class="fa-solid fa-user"></i><select id="svParty" aria-label="Party name"><option value="">All Parties</option></select></div>
        <div class="sv-field"><i class="fa-solid fa-calendar-days"></i><input type="date" id="svAsOn" value="<?php echo $asOn; ?>" aria-label="As on date"></div>
        <div class="rd" id="rdGrp" style="display:none"><label><input type="radio" name="grp" value="party" checked><i></i>Party</label><label><input type="radio" name="grp" value="group"><i></i>Groups</label></div>
        <div class="si-rel"><button type="button" class="si-cols-btn" id="svCols"><i class="fa-solid fa-table-columns"></i> Columns</button>
          <div class="si-pop si-colpanel" id="colVisPanel"><div class="si-cv-title">Show / Hide Columns</div><div id="colList"></div></div></div>
        <button type="button" class="sv-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
      </div>


    <div class="sv-stats">
      <div class="sv-stat" style="--c:#6d5bd0"><span class="si"><i class="fa-solid fa-file-invoice"></i></span><div><span class="l">Total invoiced</span><b id="stA">0</b></div></div>
      <div class="sv-stat" style="--c:#12945a"><span class="si"><i class="fa-solid fa-hand-holding-dollar"></i></span><div><span class="l">Total received</span><b id="stR">0</b></div></div>
      <div class="sv-stat" style="--c:#e0242f"><span class="si"><i class="fa-solid fa-hourglass-half"></i></span><div><span class="l">Total pending</span><b id="stP">0</b></div></div>
      <div class="sv-stat" style="--c:#d9822b"><span class="si"><i class="fa-solid fa-triangle-exclamation"></i></span><div><span class="l">Overdue amount</span><b id="stO">0</b></div></div>
    </div>

    <div class="sv-card">
      <div class="sv-wrap">
        <table class="sv" id="svTable"><thead id="svHead"></thead><tbody id="svBody"></tbody><tfoot id="svFoot"></tfoot></table>
        <div class="sv-empty" id="svEmpty"><div class="ei"><i class="fa-solid fa-users"></i></div><b>There are no records to display</b><span>No record matches your search or filters.</span></div>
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
        <span class="sv-note">Pick Party Wise, Invoice Wise or Party Wise Invoices, then use the filters and Columns.</span>
      </div>
    </div>
  </div>
</div>
</div>

<script>
function $(id){return document.getElementById(id);}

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
  var D=<?php echo json_encode($data); ?>, INV=D.inv, PT=D.parties, head=$('svHead'), body=$('svBody'), foot=$('svFoot');
  var DEF={party:[],inv:[],pinv:[]}, hid={party:[],inv:[],pinv:[]}, view='party', per=25, page=1, sortK=null, sortD=1, colQ={}, closed={};
  var C={
    party:[['party','Party Name','s'],['grp','Group Name','s'],['mob','Mobile number','s'],['amt','Invoice Amount','n'],['rec','Received Amount','n'],['pen','Pending Amount','n']],
    inv:[['party','Party Name','s'],['grp','Group Name','s'],['ttype','Transaction Type','s'],['no','Invoice Number','s'],['date','Invoice Date','d'],['narr','Narration','s'],['amt','Invoice Amount','n'],['rec','Received Amount','n'],['pen','Pending Amount','n'],['cp','Credit Period','n'],['due','Due Date','d'],['od','Overdue Days','n'],['act','Action','x']],
    pinv:[['date','Date','d'],['no','Invoice Number','s'],['ttype','Transaction Type','s'],['amt','Invoice Amount','n'],['rec','Received Amount','n'],['pen','Pending Amount','n'],['due','Due Date','d'],['cp','Credit Period','n'],['od','Overdue Days','n']]
  };
  function money(v){ var s=Math.abs(v).toFixed(2).split('.'), i=s[0]; if(i.length>3){ var l=i.slice(-3), r=i.slice(0,-3).replace(/\B(?=(\d{2})+(?!\d))/g,','); i=r+','+l; } return '₹'+(v<0?'-':'')+i+'.'+s[1]; }
  function dm(d){ var a=d.split('-'); return a[2]+'-'+a[1]+'-'+a[0]; }
  function esc(t){ return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;'); }
  function rows(){
    var asOn=$('svAsOn').value, tt=$('svTT').value, pn=$('svParty').value, q=$('svQ').value.trim().toLowerCase(), hj=$('tgJr').checked, ms=new Date(asOn||Date.now()).getTime();
    return INV.filter(function(i){ return (!asOn||i.d<=asOn)&&(!tt||i.t===tt)&&(!pn||i.p===pn)&&!(hj&&i.t==='Journal'); }).map(function(i){
      var o={party:i.p,grp:PT[i.p].g,mob:PT[i.p].m,ttype:i.t,no:i.no,date:i.d,narr:'',amt:i.a,rec:0,pen:i.a,cp:0,due:i.d,od:Math.max(0,Math.floor((ms-new Date(i.d).getTime())/864e5))}; return o; })
      .filter(function(o){ return !q||[o.party,o.grp,o.ttype,o.no,dm(o.date)].join(' ').toLowerCase().indexOf(q)>-1; });
  }
  function agg(R){ var m={}, out=[]; R.forEach(function(o){ var x=m[o.party]; if(!x){ x=m[o.party]={party:o.party,grp:o.grp,mob:o.mob,amt:0,rec:0,pen:0}; out.push(x); } x.amt+=o.amt; x.rec+=o.rec; x.pen+=o.pen; }); return out; }
  function val(o,k,t){ if(k==='sn') return 0; var v=o[k]; return t==='n'?(+v||0):String(v==null?'':v).toLowerCase(); }
  function cell(o,k){
    switch(k){
      case 'amt': case 'rec': case 'pen': return money(o[k]);
      case 'date': case 'due': return dm(o[k]);
      case 'party': return '<span class="lk">'+esc(o.party)+'</span>';
      case 'no': return '<span class="lk">'+esc(o.no)+'</span>';
      case 'act': return '<span class="ac"><i class="fa-solid fa-credit-card"></i><i class="fa-solid fa-paper-plane"></i><i class="fa-brands fa-whatsapp"></i></span>';
      default: return esc(o[k]==null?'':o[k]);
    }
  }
  function build(){
    var R=rows(), cols=C[view].filter(function(c){ return hid[view].indexOf(c[0])<0; }), tot={amt:0,rec:0,pen:0}, od=0, h='', b='', f='';
    R.forEach(function(o){ tot.amt+=o.amt; tot.rec+=o.rec; tot.pen+=o.pen; if(o.od>0) od+=o.pen; });
    $('stA').textContent=money(tot.amt); $('stR').textContent=money(tot.rec); $('stP').textContent=money(tot.pen); $('stO').textContent=money(od);
    var flat=view!=='pinv';
    var list=view==='party'?agg(R):R;
    if(flat){
      var fs=Object.keys(colQ).filter(function(k){return colQ[k];});
      list=list.filter(function(o){ return fs.every(function(k){ var v=(k==='date'||k==='due')?dm(o[k]):o[k]; return String(v==null?'':v).toLowerCase().indexOf(colQ[k])>-1; }); });
      if(sortK){ var t=(C[view].filter(function(c){return c[0]===sortK;})[0]||[])[2]; list=list.slice().sort(function(a,b){ var x=val(a,sortK,t),y=val(b,sortK,t); return (x<y?-1:x>y?1:0)*sortD; }); }
      tot={amt:0,rec:0,pen:0}; list.forEach(function(o){ tot.amt+=o.amt; tot.rec+=o.rec; tot.pen+=o.pen; });
    }
    function th(c){ return '<th data-k="'+c[0]+'"'+(c[2]==='n'?' class="r"':'')+(c[2]!=='x'&&flat?' data-sort="'+c[0]+'"':'')+'>'+c[1]+(flat&&sortK===c[0]?(sortD>0?' &#9650;':' &#9660;'):'')+'</th>'; }
    var total=list.length;
    if(flat){
      var pages=per?Math.max(1,Math.ceil(total/per)):1; if(page>pages) page=pages;
      var s=per?(page-1)*per:0, e=per?Math.min(s+per,total):total, show=list.slice(s,e);
      h='<tr><th class="sn">Serial No.</th>'+cols.map(th).join('')+'</tr>';
      show.forEach(function(o,i){ b+='<tr><td class="sn">'+(s+i+1)+'</td>'+cols.map(function(c,j){ return '<td data-k="'+c[0]+'"'+(c[2]==='n'?' class="r'+(c[0]==='od'?' od':'')+'"':(j===0?' class="p"':''))+'>'+cell(o,c[0])+'</td>'; }).join('')+'</tr>'; });
      f='<tr><td class="sn"></td>'+cols.map(function(c,j){ var k=c[0]; return '<td data-k="'+k+'"'+(c[2]==='n'?' class="r"':'')+'>'+(j===0?'Total':(k==='amt'||k==='rec'||k==='pen'?money(tot[k]):''))+'</td>'; }).join('')+'</tr>';
      $('svCount').innerHTML=total?('Showing <b>'+(s+1)+'</b> to <b>'+e+'</b> of <b>'+total+'</b> results'):'Showing 0 results';
      pager(pages);
    } else {
      var byG=$('rdGrp').querySelector(':checked').value==='group', gm={}, gs=[];
      list.forEach(function(o){ var k=byG?o.grp:o.party; if(!gm[k]){ gm[k]=[]; gs.push(k); } gm[k].push(o); });
      gs.sort(); h='<tr>'+cols.map(th).join('')+'</tr>';
      gs.forEach(function(k,gi){
        var L=gm[k], a=0,r=0,p=0; L.forEach(function(o){ a+=o.amt; r+=o.rec; p+=o.pen; });
        var shut=closed[k];
        b+='<tr class="gh" data-g="'+esc(k)+'"><td colspan="'+cols.length+'"><i class="fa-solid fa-chevron-'+(shut?'right':'down')+'"></i> '+esc(k)+' <span class="ac"><i class="fa-solid fa-print"></i><i class="fa-solid fa-share-nodes"></i></span></td></tr>';
        if(!shut){ L.forEach(function(o){ b+='<tr>'+cols.map(function(c){ return '<td data-k="'+c[0]+'"'+(c[2]==='n'?' class="r"':'')+'>'+cell(o,c[0])+'</td>'; }).join('')+'</tr>'; });
          b+='<tr class="gtr">'+cols.map(function(c,j){ var kk=c[0]; return '<td data-k="'+kk+'"'+(c[2]==='n'?' class="r"':'')+'>'+(j===0?'Total':(kk==='amt'?money(a):kk==='rec'?money(r):kk==='pen'?money(p):''))+'</td>'; }).join('')+'</tr>'; }
      });
      f='<tr>'+cols.map(function(c,j){ var kk=c[0]; return '<td data-k="'+kk+'"'+(c[2]==='n'?' class="r"':'')+'>'+(j===0?'Grand Total':(kk==='amt'||kk==='rec'||kk==='pen'?money(tot[kk]):''))+'</td>'; }).join('')+'</tr>';
      $('svCount').innerHTML='Showing <b>'+gs.length+'</b> groups, <b>'+total+'</b> invoices'; $('svPager').innerHTML='';
    }
    head.innerHTML=h; body.innerHTML=b; foot.innerHTML=total?f:'';
    $('svEmpty').classList.toggle('show',!total);
    document.querySelector('.sv-pg').style.display=flat?'':'none';
    var fr=head.querySelector('tr.fr'); if(fr){ var hh=head.rows[0].offsetHeight; [].forEach.call(fr.children,function(t){ t.style.top=hh+'px'; }); }
    var cl=''; C[view].forEach(function(c){ cl+='<div class="si-cv-item"><input type="checkbox" data-ck="'+c[0]+'" id="cv_'+c[0]+'"'+(hid[view].indexOf(c[0])<0?' checked':'')+'><label for="cv_'+c[0]+'">'+c[1]+'</label></div>'; });
    if($('colList').dataset.v!==view||$('colList').innerHTML===''){ $('colList').innerHTML=cl; $('colList').dataset.v=view; }
  }
  function pager(pages){
    var P=$('svPager'); P.innerHTML=''; if(pages<=1) return;
    function btn(l,p,dis,on){ var b=document.createElement('button'); b.type='button'; b.innerHTML=l; b.disabled=!!dis; if(on) b.className='on'; b.addEventListener('click',function(){ page=p; build(); }); P.appendChild(b); }
    btn('<i class="fa-solid fa-chevron-left"></i>',page-1,page===1);
    var a=Math.max(1,page-2), z=Math.min(pages,a+4); a=Math.max(1,z-4);
    for(var i=a;i<=z;i++) btn(String(i),i,false,i===page);
    btn('<i class="fa-solid fa-chevron-right"></i>',page+1,page===pages);
  }
  /* controls */
  var names=Object.keys(PT).sort(); names.forEach(function(n){ var o=document.createElement('option'); o.textContent=n; $('svParty').appendChild(o); });
  function again(){ page=1; build(); }
  ['svQ','svTT','svParty','svAsOn','tgJr'].forEach(function(id){ $(id).addEventListener(id==='svQ'?'input':'change',again); });
  document.querySelectorAll('[name=grp]').forEach(function(r){ r.addEventListener('change',build); });
  document.querySelectorAll('[name=view]').forEach(function(r){ r.addEventListener('change',function(){ view=r.value; sortK=null; colQ={}; page=1; $('colList').innerHTML=''; $('rdGrp').style.display=view==='pinv'?'':'none'; build(); }); });
  $('svPer').addEventListener('change',function(){ per=this.value==='all'?0:parseInt(this.value,10); page=1; build(); });
  head.addEventListener('click',function(e){ var t=e.target.closest('th[data-sort]'); if(!t) return; var k=t.dataset.sort; if(sortK===k) sortD=-sortD; else{ sortK=k; sortD=1; } build(); });
  head.addEventListener('input',function(e){ var i=e.target; if(!i.dataset.f) return; colQ[i.dataset.f]=i.value.trim().toLowerCase(); page=1; var pos=i.selectionStart, k=i.dataset.f; build(); var n=head.querySelector('input[data-f="'+k+'"]'); if(n){ n.focus(); try{ n.setSelectionRange(pos,pos); }catch(x){} } });
  body.addEventListener('click',function(e){ var r=e.target.closest('tr.gh'); if(!r) return; var g=r.dataset.g; closed[g]=!closed[g]; build(); });
  $('colList').addEventListener('change',function(e){ var c=e.target; if(!c.dataset.ck) return; var i=hid[view].indexOf(c.dataset.ck); if(c.checked){ if(i>-1) hid[view].splice(i,1); } else if(i<0) hid[view].push(c.dataset.ck); build(); });
  function pop(btn,panel){ $(btn).addEventListener('click',function(e){ e.stopPropagation(); var p=$(panel); p.classList.toggle('show'); p.style.left='0'; p.style.right='auto';
    if(p.classList.contains('show')){ var r=p.getBoundingClientRect(); if(r.right>window.innerWidth-8){ p.style.left='auto'; p.style.right='0'; } } }); }
  pop('svCols','colVisPanel');
  document.addEventListener('click',function(e){ var p=$('colVisPanel'); if(!p.contains(e.target)) p.classList.remove('show'); });
  var FAV='hk_rep_fav', ID='customer-outstanding', pin=$('svPin');
  function lf(){ try{ var v=JSON.parse(localStorage.getItem(FAV)||'[]'); return Array.isArray(v)?v:[]; }catch(e){ return []; } }
  function paint(){ var on=lf().indexOf(ID)>-1; pin.classList.toggle('on',on); pin.firstElementChild.className=on?'fa-solid fa-star':'fa-regular fa-star'; }
  pin.addEventListener('click',function(){ var f=lf(), i=f.indexOf(ID); if(i>-1) f.splice(i,1); else f.unshift(ID);
    try{ localStorage.setItem(FAV,JSON.stringify(f)); }catch(e){} paint(); });
  paint(); build();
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
</body>
</html>