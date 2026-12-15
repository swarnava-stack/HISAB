<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reports | HisabKitab</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#ffffff">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root{--primary:#473c97;--primary-dark:#3a3080;--primary-light:#f1effb;--bg:#f7f7fc;--text:#1f1d3d;--muted:#6c6f8a;--border:#e9e8f4;--orange2:#f76600;--green:#0f9d58;--red:#d93025;--btn-blue:#3b6fe0;--btn-blue-dark:#2f59b8;}
*{box-sizing:border-box;margin:0;padding:0;}
html,body{min-height:100%;}
body{font-family:'Poppins','Segoe UI',Roboto,Arial,sans-serif;font-size:13px;background:var(--bg);color:var(--text);line-height:1.4;-webkit-font-smoothing:antialiased;overflow-x:hidden;}
a{text-decoration:none;color:inherit;}
button{font-family:inherit;cursor:pointer;}
ul{list-style:none;}
:focus-visible{outline:2px solid #8a79e0;outline-offset:2px;}
.app{display:flex;min-height:100vh;}

.sidebar{width:236px;background:#fff;color:var(--text);border-right:1px solid var(--border);flex-shrink:0;position:fixed;top:0;left:0;bottom:0;overflow-y:auto;z-index:1000;transition:transform .25s ease,width .25s ease;scrollbar-width:thin;}
.sidebar::-webkit-scrollbar{width:5px;}
.sidebar::-webkit-scrollbar-thumb{background:#d9d6ee;border-radius:5px;}
.sidebar.collapsed{width:64px;}
.sidebar.collapsed .menu-text,.sidebar.collapsed .menu-arrow,.sidebar.collapsed .section-label,.sidebar.collapsed .sidebar-brand-text{display:none;}
.sidebar-header{display:flex;align-items:center;justify-content:space-between;padding:14px;border-bottom:1px solid var(--border);}
.sidebar-brand{display:flex;align-items:center;gap:10px;font-weight:700;font-size:17px;white-space:nowrap;color:var(--primary);}
.sidebar-brand i{width:34px;height:34px;border-radius:10px;font-size:15px;background:linear-gradient(135deg,#f76600,#ffa24d);color:#fff;display:flex;align-items:center;justify-content:center;}
.sidebar-collapse-btn{width:28px;height:28px;border-radius:8px;background:var(--primary-light);color:var(--primary);font-size:11px;border:none;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.sidebar-menu{padding:8px 10px 18px;}
.menu-item{position:relative;min-width:0;}
.menu-link{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:10px;font-size:13px;font-weight:500;color:#3d3b5e;white-space:normal;word-break:break-word;min-width:0;}
.menu-link i.menu-icon{width:18px;text-align:center;font-size:14px;flex-shrink:0;color:#8a87ad;}
.menu-link:hover{background:var(--primary-light);color:var(--primary);}
.menu-link.active{background:var(--primary-light);color:var(--primary);font-weight:600;}
.menu-link:hover i.menu-icon,.menu-link.active i.menu-icon{color:var(--primary);}
.menu-text{flex:1;min-width:0;line-height:1.3;}
.menu-arrow{font-size:11px;color:#9a98b8;transition:transform .2s ease;flex-shrink:0;}
.menu-item.open>.menu-link .menu-arrow{transform:rotate(90deg);}
.submenu{max-height:0;overflow:hidden;transition:max-height .3s ease;padding-left:10px;border-left:1px dashed #d9d6ee;margin-left:16px;}
.menu-item.open>.submenu{max-height:3000px;}
.submenu .menu-link{font-size:12px;padding:6px 10px;gap:7px;}
.submenu .menu-link i:not(.menu-arrow){font-size:6px;}
.section-label{font-size:10px;letter-spacing:.5px;color:#9a98b8;text-transform:uppercase;padding:12px 10px 4px;font-weight:700;}
.badge-new{background:#fde7d5;color:#d65907;font-size:11px;font-weight:700;padding:2px 9px;border-radius:10px;margin-left:4px;}

.main{margin-left:236px;flex:1;min-width:0;transition:margin-left .25s ease;background:radial-gradient(900px 300px at 38% -80px,rgba(110,224,194,.4),transparent 70%),radial-gradient(600px 220px at 82% -60px,rgba(170,150,245,.16),transparent 70%),linear-gradient(180deg,#f2eefb 0%,#f7f5fc 45%,#f6f4fc 100%);min-height:100vh;}
.main.collapsed{margin-left:64px;}

.topbar{background:#fff;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:8px 18px;position:sticky;top:0;z-index:900;gap:10px;flex-wrap:nowrap;}
.topbar-left{display:flex;align-items:center;gap:8px;min-width:0;flex:1 1 auto;flex-wrap:nowrap;}
.topbar-right{display:flex;align-items:center;gap:8px;flex:0 0 auto;flex-wrap:nowrap;justify-content:flex-end;}
.topbar-right-secondary{display:flex;align-items:center;gap:8px;flex-wrap:nowrap;}
.topbar .page-title,.topbar .company-select,.topbar .fy-select,.topbar .qbtn-group{display:none;}
.mobile-toggle{display:none;background:none;border:none;font-size:18px;color:var(--primary);flex-shrink:0;}
.icon-btn{width:36px;height:36px;border-radius:10px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:14px;flex-shrink:0;transition:.15s;}
.icon-btn:hover{background:var(--primary-light);}
.topbar .ctrl-btn{display:flex;background:var(--primary-light);color:var(--primary);border-color:transparent;}
.notif-wrap,.profile-wrap,.phone-wrap{position:relative;}
.notif-btn{position:relative;}
.notif-dot{position:absolute;top:8px;right:9px;width:7px;height:7px;background:#f76600;border-radius:50%;border:1.5px solid #fff;}
.phone-btn{background:var(--primary-light);color:var(--primary);border:none;border-radius:10px;height:36px;padding:0 12px;display:flex;align-items:center;gap:6px;font-size:13px;font-weight:500;white-space:nowrap;}
.avatar{width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#5a4fc0,#3a3080);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;cursor:pointer;border:2px solid #f9a24f;flex-shrink:0;}
.dropdown-panel{position:absolute;top:44px;right:0;background:#fff;border:1px solid var(--border);border-radius:14px;box-shadow:0 12px 32px rgba(71,60,151,.15);min-width:220px;display:none;z-index:1200;overflow:hidden;}
.dropdown-panel.show{display:block;}
.dropdown-panel a,.dropdown-panel .dd-item{display:flex;align-items:center;gap:8px;padding:9px 14px;font-size:12.5px;color:var(--text);}
.dropdown-panel a:hover{background:var(--primary-light);color:var(--primary);}
.dropdown-header{padding:12px 16px;font-weight:700;font-size:14px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
.dropdown-header a{font-weight:500;font-size:11px;color:var(--primary);padding:0;}
.profile-panel{min-width:260px;}
.profile-panel .p-head{padding:14px;display:flex;gap:10px;align-items:center;border-bottom:1px solid var(--border);}
.profile-panel .p-name{font-weight:700;font-size:13px;}
.profile-panel .p-email{font-size:11px;color:var(--muted);}
.profile-panel .p-plan{font-size:11px;color:var(--primary);font-weight:600;}
.profile-detail{padding:8px 14px;border-bottom:1px solid var(--border);}
.profile-detail .row{display:flex;justify-content:space-between;font-size:11px;padding:3px 0;color:var(--muted);}
.profile-detail .row span:last-child{color:var(--text);font-weight:600;}
.overlay-bg{position:fixed;inset:0;background:rgba(40,30,80,.35);backdrop-filter:blur(2px);z-index:990;display:none;}
.overlay-bg.show{display:block;}

.support-btn{display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 12px;border-radius:10px;background:var(--btn-blue);color:#fff;font-size:13px;font-weight:600;white-space:nowrap;flex-shrink:0;border:none;transition:background .18s;}
.support-btn:hover{background:var(--btn-blue-dark);color:#fff;}
.support-btn i{font-size:13px;}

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
.ctrl-quick a{display:flex;align-items:center;justify-content:center;gap:6px;height:46px;border-radius:12px;background:var(--primary-light);color:var(--primary);font-size:13.5px;font-weight:600;-webkit-tap-highlight-color:transparent;cursor:pointer;transition:background .18s,color .18s,transform .18s,box-shadow .18s;}
.ctrl-quick a i{font-size:11px;}
.ctrl-quick a:hover,.ctrl-quick a:focus,.ctrl-quick a:focus-visible,.ctrl-quick a:active,.ctrl-quick a.is-hover{background:var(--primary) !important;color:#fff !important;transform:translateY(-1px);box-shadow:0 6px 14px rgba(71,60,151,.25);}
.ctrl-quick a:hover i,.ctrl-quick a:focus i,.ctrl-quick a:active i,.ctrl-quick a.is-hover i{color:#fff !important;}
.ctrl-help{display:none;}

.db{font-family:'Plus Jakarta Sans','Poppins','Segoe UI',Roboto,Arial,sans-serif;font-size:12px;color:#1b1f4f;padding:10px 14px 24px;max-width:1500px;margin:0 auto;
  --n:#1b1f4f;--m:#6e7399;--pu:#6a35c4;--soft:#efe8fc;--gr:#0ea66b;--bl:#2b6be0;--rd:#e0242f;--bd:#e8e4f5;--teal:#0d817c;--sh:0 3px 12px rgba(86,60,160,.07);}
.db-head{display:flex;align-items:center;gap:10px;margin-bottom:10px;flex-wrap:wrap;}
.db-head-ic{width:38px;height:38px;border-radius:50%;background:linear-gradient(145deg,#c4f2e3,#e9fbf4);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(14,166,107,.15);}
.db-head-ic i{font-size:16px;color:#13a870;}
.db-head h1{font-size:16px;font-weight:800;color:var(--n);line-height:1.15;}
.db-head p{font-size:10px;font-weight:600;color:var(--m);text-transform:uppercase;margin-top:2px;letter-spacing:.2px;}
.db-head .sp{flex:1;}

.db-card{background:#fff;border-radius:12px;border:1px solid var(--bd);box-shadow:var(--sh);min-width:0;}

.db-bal{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;margin-bottom:10px;}
.db-tot{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:12px;position:relative;min-width:0;border:1px solid var(--bd);transition:transform .15s,box-shadow .15s;}
.db-tot:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(86,60,160,.12);}
.db-tot .ic{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;}
.db-tot small{display:block;font-size:11px;font-weight:700;white-space:nowrap;}
.db-tot b{display:block;font-size:14px;font-weight:800;color:var(--n);margin-top:1px;white-space:nowrap;}
.db-tot.t1{background:linear-gradient(120deg,#e7faf2,#dff5ec);}
.db-tot.t1 .ic{background:#bdeedb;color:#0b8f64;} .db-tot.t1 small{color:#0b8f64;}
.db-tot.t2{background:linear-gradient(120deg,#fdecec,#fbe3e3);}
.db-tot.t2 .ic{background:#f8cfcf;color:var(--rd);} .db-tot.t2 small{color:var(--rd);}
.db-tot.t3{background:linear-gradient(120deg,#f3ecff,#ece3fb);}
.db-tot.t3 .ic{background:#dcd0f7;color:var(--pu);} .db-tot.t3 small{color:var(--pu);}
.db-tot.t4{background:linear-gradient(120deg,#eaf2ff,#e2edff);}
.db-tot.t4 .ic{background:#cfe0fd;color:var(--bl);} .db-tot.t4 small{color:var(--bl);}

.rp-bar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px;}
.rp-search{position:relative;flex:1 1 320px;min-width:0;}
.rp-search i.fa-magnifying-glass{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--m);font-size:13px;}
.rp-search input{width:100%;height:38px;border:1px solid var(--bd);border-radius:10px;padding:0 70px 0 38px;font-size:12.5px;font-family:inherit;font-weight:600;background:#fff;color:var(--n);box-shadow:var(--sh);}
.rp-search input:focus{outline:none;border-color:var(--pu);box-shadow:0 0 0 3px rgba(106,53,196,.12);}
.rp-search .kbd{position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:11px;font-weight:700;color:var(--m);border:1px solid var(--bd);border-radius:6px;padding:1px 7px;background:#faf9fe;}
.rp-search .clr{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:26px;height:26px;border-radius:8px;border:none;background:var(--soft);color:var(--pu);display:none;align-items:center;justify-content:center;font-size:11px;}
.rp-search.has .clr{display:flex;} .rp-search.has .kbd{display:none;}
.rp-tabs{display:flex;gap:6px;overflow-x:auto;max-width:100%;scrollbar-width:none;}
.rp-tabs::-webkit-scrollbar{display:none;}
.rp-tab{display:inline-flex;align-items:center;gap:7px;height:32px;padding:0 13px;border-radius:9px;border:1px solid var(--bd);background:#fff;color:var(--n);font-size:12px;font-weight:700;white-space:nowrap;font-family:inherit;}
.rp-tab i{font-size:11px;color:var(--pu);}
.rp-tab b{font-size:10.5px;background:#eeebf8;color:var(--m);border-radius:10px;padding:1px 7px;}
.rp-tab.on{border-color:transparent;background:linear-gradient(135deg,#7a49d6,#5427a8);color:#fff;box-shadow:0 5px 12px rgba(91,47,179,.28);}
.rp-tab.on i{color:#fff;}
.rp-tab.on b{background:rgba(255,255,255,.22);color:#fff;}

.rp-chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;}
.rp-chip{display:inline-flex;align-items:center;gap:7px;height:30px;padding:0 12px;border-radius:9px;border:1px solid var(--bd);background:#fff;color:var(--n);font-size:12px;font-weight:700;font-family:inherit;transition:.15s;white-space:nowrap;}
.rp-chip i{font-size:11px;color:var(--kc,var(--pu));}
.rp-chip:hover{border-color:var(--kc,var(--pu));}
.rp-chip.on{background:var(--kc,var(--pu));border-color:var(--kc,var(--pu));color:#fff;box-shadow:0 5px 12px color-mix(in srgb,var(--kc,var(--pu)) 30%,transparent);}
.rp-chip.on i{color:#fff;}

.db-lbl{font-size:12px;font-weight:800;color:var(--n);display:flex;align-items:center;gap:10px;margin:4px 0 8px;}
.db-lbl::before{content:"";width:3px;height:15px;background:var(--pu);border-radius:2px;}
.db-lbl span{color:var(--m);font-weight:600;font-size:11px;}

.pin-wrap{margin-bottom:12px;}
.pin-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:8px;}
.pin{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:11px;border:1px solid var(--bd);background:#fff;box-shadow:var(--sh);min-width:0;transition:transform .15s,box-shadow .15s,border-color .15s;}
.pin:hover{transform:translateY(-2px);border-color:var(--kc);box-shadow:0 8px 18px color-mix(in srgb,var(--kc) 20%,transparent);}
.pin .pi{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;background:color-mix(in srgb,var(--kc) 14%,#fff);color:var(--kc);}
.pin .pt{min-width:0;}
.pin .pn{font-size:12px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--n);}
.pin .pc{font-size:10.5px;color:var(--m);font-weight:600;}

.rp-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;align-items:start;}
.rcard{background:#fff;border:1px solid var(--bd);border-top:3px solid var(--kc);border-radius:12px;box-shadow:var(--sh);overflow:hidden;min-width:0;}
.rc-head{display:flex;align-items:center;gap:10px;padding:12px 14px 10px;}
.rc-ic{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;background:color-mix(in srgb,var(--kc) 15%,#fff);color:var(--kc);}
.rc-t{font-size:14px;font-weight:800;color:var(--n);line-height:1.2;}
.rc-d{font-size:10.5px;color:var(--m);font-weight:600;margin-top:2px;}
.rc-n{margin-left:auto;font-size:11px;font-weight:800;color:var(--kc);background:color-mix(in srgb,var(--kc) 12%,#fff);border-radius:10px;padding:2px 9px;flex-shrink:0;}
.rc-list{padding:6px 8px;border-top:1px solid #eeebf8;}
.rp{display:flex;align-items:center;gap:4px;border-radius:9px;}
.rp+.rp{margin-top:1px;}
.rp:hover{background:var(--soft);}
.rp a{flex:1;min-width:0;display:flex;align-items:center;gap:9px;padding:9px 8px;font-size:12px;font-weight:700;color:var(--n);}
.rp a>i{font-size:11px;color:var(--kc);opacity:.8;width:14px;text-align:center;flex-shrink:0;}
.rp a:hover{color:var(--pu);}
.rp .nm{min-width:0;overflow-wrap:anywhere;}
.rp .nw{font-size:9px;font-weight:800;letter-spacing:.3px;text-transform:uppercase;color:#fff;background:#f58a3c;border-radius:6px;padding:1px 6px;flex-shrink:0;}
.rp .heart{width:30px;height:30px;border:none;background:none;border-radius:8px;color:#b9b4cf;font-size:13px;flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:.15s;}
.rp .heart:hover{color:var(--rd);background:#fdecec;}
.rp .heart.on{color:var(--rd);}
.rcard:not(.open) .rp.more{display:none;}
.rp-grid.searching .rp.more{display:flex;}
.rp.hide{display:none !important;}
.rcard.hide{display:none;}
.rc-more{display:flex;align-items:center;justify-content:center;gap:6px;width:calc(100% - 16px);margin:2px 8px 10px;height:30px;border-radius:9px;border:1px dashed #cfc6ee;background:#fff;color:var(--pu);font-size:12px;font-weight:700;}
.rc-more:hover{background:var(--soft);}
.rc-more i{font-size:10px;transition:transform .2s;}
.rcard.open .rc-more i{transform:rotate(180deg);}
.rp-grid.searching .rc-more{display:none;}

.row-list .rrow{display:flex;align-items:center;gap:12px;padding:10px 14px;border-top:1px solid #eeebf8;}
.row-list .rrow:first-child{border-top:none;}
.row-list .rrow:hover{background:#faf9fe;}
.row-list .rrow a{flex:1;min-width:0;display:flex;align-items:center;gap:12px;}
.row-list .rr-i{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;background:color-mix(in srgb,var(--kc) 14%,#fff);color:var(--kc);}
.row-list .rr-n{font-size:12.5px;font-weight:700;color:var(--n);}
.row-list .rr-c{font-size:11px;color:var(--m);font-weight:600;}
.row-list .heart{width:32px;height:32px;border:none;background:none;border-radius:8px;color:#b9b4cf;font-size:14px;display:flex;align-items:center;justify-content:center;}
.row-list .heart.on{color:var(--rd);} .row-list .heart:hover{background:#fdecec;color:var(--rd);}
.rp-card-pad{padding:0;overflow:hidden;}
.rp-head2{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 14px;border-bottom:1px solid #eeebf8;}
.rp-head2 b{font-size:14px;font-weight:800;color:var(--n);}
.link-btn{background:none;border:none;color:var(--pu);font-size:12px;font-weight:700;}
.link-btn:hover{text-decoration:underline;}

.empty{text-align:center;padding:40px 20px;}
.empty .ei{width:56px;height:56px;border-radius:50%;background:linear-gradient(145deg,#c4f2e3,#e9fbf4);color:#13a870;display:flex;align-items:center;justify-content:center;font-size:22px;margin:0 auto 14px;box-shadow:0 4px 10px rgba(14,166,107,.15);}
.empty h3{font-size:15px;font-weight:800;color:var(--n);margin-bottom:4px;}
.empty p{font-size:12px;color:var(--m);font-weight:500;max-width:360px;margin:0 auto 14px;}
.btn-p{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#12c68c,#0a9f68);color:#fff;border:none;border-radius:9px;height:34px;padding:0 15px;font-size:12px;font-weight:700;box-shadow:0 5px 12px rgba(14,166,107,.28);}
.btn-p:hover{filter:brightness(1.07);}
.panel{display:none;} .panel.on{display:block;}

.cr-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:22px;text-align:left;}
.cr-f{border:1px solid var(--bd);border-radius:11px;padding:12px 14px;background:#faf9fe;}
.cr-f i{color:var(--pu);font-size:15px;margin-bottom:8px;display:block;}
.cr-f b{font-size:12.5px;font-weight:800;color:var(--n);display:block;margin-bottom:2px;}
.cr-f span{font-size:11.5px;color:var(--m);font-weight:500;}

.bnav,.qa-sheet,.qa-overlay{display:none;}
.qa-sheet,.bnav{--primary:#473c97;--primary-light:#f1effb;--text:#1f1d3d;--muted:#6c6f8a;--border:#e9e8f4;font-family:'Poppins','Segoe UI',Roboto,Arial,sans-serif;}

@media(max-width:1180px){.rp-grid{grid-template-columns:1fr 1fr;}.db-bal{grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(max-width:900px){.cr-grid{grid-template-columns:1fr;}}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);width:268px;box-shadow:0 12px 36px rgba(60,50,120,.16);}
  .sidebar.mobile-open{transform:translateX(0);}
  .main,.main.collapsed{margin-left:0;}
  .mobile-toggle{display:flex;}
  .topbar{padding:8px 10px;gap:6px;}
  .topbar .topbar-left,.topbar .topbar-right,.topbar .topbar-right-secondary{gap:6px;}
  .topbar .icon-btn{width:38px;height:38px;border-radius:10px;font-size:14px;}
  .topbar .phone-btn{height:38px;border-radius:10px;padding:0 10px;gap:5px;}
  .topbar .phone-text{display:none;}
  .topbar .avatar{width:40px;height:40px;border-radius:10px;font-size:14px;}
  #supportBtn,.topbar .support-btn,.topbar .phone-wrap{display:none !important;}
  .ctrl-help{display:block;}
  .db{padding:10px 10px 110px;}
  .db-head .sp{display:none;}
  .rp-grid{grid-template-columns:1fr;}
  .rp-search{flex:1 1 100%;}
  .rp-tabs{width:100%;}
  .rp-chips{flex-wrap:nowrap;overflow-x:auto;margin-left:-10px;margin-right:-10px;padding:0 10px 4px;scrollbar-width:none;}
  .rp-chips::-webkit-scrollbar{display:none;}
  .rp-chip{flex-shrink:0;}
  .pin-grid{grid-template-columns:1fr 1fr;}
  .rp .heart{width:36px;height:36px;}
  .rp a{padding:11px 8px;}
  .bnav{display:grid;grid-template-columns:repeat(5,1fr);position:fixed;left:10px;right:10px;bottom:calc(10px + env(safe-area-inset-bottom,0px));background:rgba(255,255,255,.96);backdrop-filter:blur(14px);border:1px solid var(--border);border-radius:22px;padding:8px 6px;z-index:950;box-shadow:0 12px 32px rgba(71,60,151,.22);}
  .bnav a,.bnav button{display:flex;flex-direction:column;align-items:center;gap:3px;color:var(--muted);font-size:10px;font-weight:600;background:none;border:none;padding:4px 0;font-family:inherit;-webkit-tap-highlight-color:transparent;}
  .bnav i{font-size:17px;}
  .bnav .on{color:var(--primary);}
  .bnav .fab{margin-top:-28px;}
  .bnav .fab span.circle{width:54px;height:54px;border-radius:50%;background:linear-gradient(135deg,#6a5bd8,#3a3080);color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;box-shadow:0 10px 22px rgba(71,60,151,.45);border:4px solid #f7f7fc;transition:transform .2s;}
  .bnav .fab:active span.circle{transform:scale(.92);}
  .qa-overlay{display:block;position:fixed;inset:0;background:rgba(24,28,50,.55);opacity:0;pointer-events:none;transition:opacity .25s;backdrop-filter:blur(3px);z-index:1600;}
  .qa-overlay.show{opacity:1;pointer-events:auto;}
  .qa-sheet{display:block;position:fixed;left:0;right:0;bottom:0;z-index:1700;background:#fff;border-radius:28px 28px 0 0;padding:10px 18px calc(22px + env(safe-area-inset-bottom,0px));transform:translateY(105%);visibility:hidden;transition:transform .32s cubic-bezier(.22,.9,.3,1),visibility 0s .32s;box-shadow:0 -18px 48px rgba(31,29,61,.25);max-height:88vh;overflow-y:auto;}
  .qa-sheet.show{transform:translateY(0);visibility:visible;transition:transform .32s cubic-bezier(.22,.9,.3,1),visibility 0s;}
  .qa-grab{width:44px;height:5px;border-radius:5px;background:#dcd9ee;margin:0 auto 14px;}
  .qa-head{display:flex;align-items:center;gap:12px;margin-bottom:16px;}
  .qa-head .qa-ht{flex:1;min-width:0;}
  .qa-head b{display:block;font-size:18px;font-weight:700;color:var(--text);line-height:1.2;}
  .qa-head span{display:block;font-size:12px;color:var(--muted);margin-top:2px;}
  .qa-close{width:38px;height:38px;border-radius:12px;border:none;background:var(--primary-light);color:var(--primary);font-size:15px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
  .qa-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;}
  .qa-item{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:16px 6px 14px;border-radius:20px;background:linear-gradient(160deg,#fff 0%,color-mix(in srgb,var(--c1) 9%,#fff) 100%);border:1px solid color-mix(in srgb,var(--c1) 16%,#fff);font-size:12px;font-weight:600;color:var(--text);text-align:center;line-height:1.25;box-shadow:0 4px 14px rgba(71,60,151,.06);-webkit-tap-highlight-color:transparent;opacity:0;transform:translateY(14px);}
  .qa-sheet.show .qa-item{opacity:1;transform:none;transition:opacity .35s ease,transform .35s cubic-bezier(.22,.9,.3,1);transition-delay:calc(var(--i) * 40ms + 90ms);}
  .qa-item:active{transform:scale(.96);}
  .qa-ic{width:48px;height:48px;border-radius:16px;background:linear-gradient(135deg,var(--c1),var(--c2));color:#fff;font-size:19px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 16px color-mix(in srgb,var(--c1) 38%,transparent);}
  .qa-item:last-child:nth-child(3n+1){grid-column:1/-1;flex-direction:row;gap:14px;padding:14px;font-size:13px;}
}
@media(max-width:480px){
  .topbar{padding:8px;}
  .topbar .icon-btn{width:34px;height:34px;}
  .topbar .phone-btn{height:34px;padding:0 8px;}
  .topbar .avatar{width:36px;height:36px;}
  .dropdown-panel{right:-10px;min-width:200px;}
  .db-bal{grid-template-columns:1fr;}
}
@media(prefers-reduced-motion:reduce){*{transition:none !important;}}
@media print{.sidebar,.topbar,.bnav,.qa-sheet,.qa-overlay{display:none !important;}.main{margin-left:0;}}
</style>
</head>
<body>
<div class="overlay-bg" id="overlayBg"></div>
<div class="app">

<style>
/* ===== Company Insider – updated sidebar ===== */
.sidebar [hidden]{display:none !important;}
.sb-top{position:sticky;top:0;z-index:5;background:#fff;padding-bottom:12px;border-bottom:1px solid var(--border);}
.sb-top .sidebar-header{border-bottom:none;padding:16px 14px 6px;}

.sb-search{position:relative;margin:6px 14px 0;}
.sb-search>i{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:12px;color:#a39fbd;pointer-events:none;}
.sb-search input{width:100%;height:37px;border:1px solid var(--border);border-radius:11px;background:var(--bg);padding:0 36px 0 34px;font-family:inherit;font-size:12.5px;font-weight:600;color:var(--text);transition:border-color .15s,background .15s,box-shadow .15s;}
.sb-search input::placeholder{color:#a39fbd;font-weight:500;}
.sb-search input:focus{outline:none;border-color:var(--primary-mid);background:#fff;box-shadow:0 0 0 3px rgba(109,91,208,.12);}
.sb-search kbd{position:absolute;right:9px;top:50%;transform:translateY(-50%);font-family:inherit;font-size:10px;font-weight:700;color:#8d88a8;background:#fff;border:1px solid var(--border);border-radius:5px;padding:1px 6px;pointer-events:none;}
.sb-search input:focus~kbd{display:none;}

.sb-co{display:flex;align-items:center;gap:10px;margin:14px 14px 0;padding:10px 12px;border-radius:13px;background:linear-gradient(135deg,#f6f3ff 0%,#fff6ea 100%);border:1px solid #ebe5fb;}
.sb-co-av{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,var(--primary-mid),var(--primary-dark));color:#fff;font-weight:800;font-size:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.sb-co-t{min-width:0;}
.sb-co-t b{display:block;font-size:12.5px;font-weight:800;color:var(--primary-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sb-co-t small{display:flex;align-items:center;gap:5px;font-size:10.5px;color:var(--muted);font-weight:600;}
.sb-co-t small::before{content:"";width:6px;height:6px;border-radius:50%;background:var(--green);}

.sidebar .sidebar-menu{padding:2px 10px 36px;}
.sb-sec .section-label{display:flex;align-items:center;gap:8px;padding:16px 10px 6px;}
.sb-sec .section-label::after{content:"";flex:1;height:1px;background:var(--border);}
.sb-list{list-style:none;}

/* level 1 */
.sidebar .menu-item.lvl-1{margin-bottom:3px;}
.sidebar .menu-item.lvl-1>.menu-link{align-items:center;gap:11px;padding:6px 10px;border-radius:12px;font-size:13px;font-weight:700;color:#4b4668;}
.sidebar .menu-item.lvl-1>.menu-link .menu-icon{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;margin:0;font-size:13px;color:var(--kc,#6d5bd0);background:color-mix(in srgb,var(--kc,#6d5bd0) 12%,#fff);transition:background .15s,color .15s,transform .15s;}
.sidebar .menu-item.lvl-1>.menu-link:hover .menu-icon{transform:scale(1.07);}
.sidebar .menu-item.lvl-1>.menu-link .menu-arrow{margin-top:0;}
.sidebar .menu-item.lvl-1.open>.menu-link{background:#faf9fe;color:var(--primary-dark);}
.sidebar .menu-item.lvl-1>.menu-link.active{background:linear-gradient(90deg,var(--primary-light),#fff);color:var(--primary-dark);box-shadow:inset 3px 0 0 var(--kc,var(--primary));}
.sidebar .menu-item.lvl-1>.menu-link.active .menu-icon,
.sidebar .menu-item.lvl-1.open>.menu-link .menu-icon{background:var(--kc,var(--primary));color:#fff;}

/* sub levels */
.sidebar .submenu{margin-left:25px;padding:0 0 0 8px;border-left:1.5px solid #ece8f8;}
.sidebar .menu-item.open>.submenu{padding-top:3px;padding-bottom:6px;}
.sidebar .submenu .submenu{margin-left:10px;padding-left:6px;}
.sidebar .submenu .menu-item{margin-bottom:1px;}
.sidebar .submenu .menu-link{align-items:center;gap:10px;padding:6px 10px;font-size:12.3px;font-weight:500;color:#625d7e;border-radius:9px;}
.sidebar .submenu .has-ch>.menu-link{font-weight:600;color:#4b4668;}
.sidebar .submenu .menu-link:hover{background:var(--primary-light);color:var(--primary-dark);}
.sidebar .submenu .menu-link.active{background:var(--primary-light);color:var(--primary-dark);font-weight:700;box-shadow:none;}
.sidebar .submenu .menu-link .menu-arrow{margin-top:0;font-size:9px;}
.sidebar .submenu .menu-item.open>.menu-link{color:var(--primary-dark);}

.sidebar .dot{width:5px;height:5px;border-radius:50%;background:#cbc6df;flex-shrink:0;transition:background .15s,box-shadow .15s;}
.sidebar .has-ch>.menu-link .dot{background:transparent;box-shadow:inset 0 0 0 1.5px #b4aed1;}
.sidebar .menu-link:hover .dot{background:var(--primary-mid);}
.sidebar .has-ch>.menu-link:hover .dot{background:transparent;box-shadow:inset 0 0 0 1.5px var(--primary-mid);}
.sidebar .menu-item.open>.menu-link .dot{background:transparent;box-shadow:inset 0 0 0 1.5px var(--primary);}
.sidebar .menu-link.active .dot{background:var(--primary);box-shadow:0 0 0 3px rgba(109,91,208,.2);}

/* not-built-yet pages */
.sidebar .menu-link.is-soon{color:#a7a2bd;cursor:default;}
.sidebar .menu-link.is-soon .dot{background:#e1deee;}
.sidebar .menu-item.lvl-1>.menu-link.is-soon:hover,
.sidebar .submenu .menu-link.is-soon:hover{background:transparent;color:#a7a2bd;}
.sidebar .menu-link.is-soon:hover .dot{background:#e1deee;}
.sidebar .menu-link.is-soon::after{content:"Soon";margin-left:auto;align-self:center;font-size:9px;font-weight:700;letter-spacing:.3px;color:var(--orange2);background:#fff4e6;padding:1px 7px;border-radius:8px;opacity:0;transition:opacity .15s;}
.sidebar .menu-link.is-soon:hover::after{opacity:1;}

/* search result */
.sidebar .sb-hit>.menu-link .menu-text{color:var(--primary);font-weight:700;}
.sb-empty{display:flex;align-items:center;justify-content:center;gap:8px;padding:28px 12px;font-size:12px;font-weight:600;color:var(--muted);}

.sb-close{display:none;}
.sidebar .sidebar-collapse-btn i{transition:transform .25s;}

/* collapsed */
.sidebar.collapsed .sidebar-header{flex-direction:column;gap:10px;padding:14px 0 10px;}
.sidebar.collapsed .sidebar-collapse-btn i{transform:rotate(180deg);}
.sidebar.collapsed .sb-search,.sidebar.collapsed .sb-co-t,.sidebar.collapsed .submenu,.sidebar.collapsed .is-soon::after{display:none;}
.sidebar.collapsed .sb-top{padding-bottom:4px;}
.sidebar.collapsed .sb-co{margin:10px;padding:8px;justify-content:center;}
.sidebar.collapsed .sb-sec{border-top:1px solid var(--border);margin-top:6px;padding-top:6px;}
.sidebar.collapsed .sb-sec:first-child{border-top:none;margin-top:0;}
.sidebar.collapsed .menu-item.lvl-1>.menu-link{justify-content:center;padding:6px;}

@media(max-width:768px){
  #collapseBtn{display:none;}
  .sb-close{display:flex;}
  .sidebar .menu-item.lvl-1>.menu-link{padding:8px 10px;}
  .sidebar .submenu .menu-link{padding:8px 10px;}
}
@media(prefers-reduced-motion:reduce){.sidebar *{transition:none !important;}}
</style>

<aside class="sidebar" id="sidebar" aria-label="Main navigation">
  <div class="sb-top">
    <div class="sidebar-header">
      <a class="sidebar-brand" href="dashboard.php"><i class="fa-solid fa-book-open"></i><span class="sidebar-brand-text">HisabKitab</span></a>
      <button type="button" class="sidebar-collapse-btn" id="collapseBtn" aria-label="Collapse sidebar"><i class="fa-solid fa-angles-left"></i></button>
      <button type="button" class="sidebar-collapse-btn sb-close" id="sbClose" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
    </div>
  </div>

    <div class="sb-co" title="OM RUBBER AGENCY">
    <span class="sb-co-av">O</span>
    <div class="sb-co-t"><b>OM RUBBER AGENCY</b><small>Active company</small></div>
  </div>
  
  <nav class="sidebar-menu" id="sbMenu">
        <div class="sb-sec">
      <div class="section-label">Overview</div>
      <ul class="sb-list"><li class="menu-item lvl-1" style="--kc:#6d5bd0"><a class="menu-link" href="dashboard.php" title="Dashboard"><i class="fa-solid fa-gauge-high menu-icon"></i><span class="menu-text">Dashboard</span></a></li></ul>
    </div>
        <div class="sb-sec">
      <div class="section-label">Transactions</div>
      <ul class="sb-list"><li class="menu-item lvl-1 has-ch" style="--kc:#3b78e7"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="Masters"><i class="fa-solid fa-database menu-icon"></i><span class="menu-text">Masters</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2 has-ch"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false"><span class="dot"></span><span class="menu-text">Account Master</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-3"><a class="menu-link" href="chart_of_accounts_coa.php"><span class="dot"></span><span class="menu-text">Chart of Accounts</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="banks.php"><span class="dot"></span><span class="menu-text">Banks</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="gst_rates.php"><span class="dot"></span><span class="menu-text">GST Rates</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="all_ledger.php"><span class="dot"></span><span class="menu-text">All Ledger</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="tax_ledger.php"><span class="dot"></span><span class="menu-text">Tax Ledger</span></a></li></ul></li><li class="menu-item lvl-2 has-ch"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false"><span class="dot"></span><span class="menu-text">Party Master</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-3"><a class="menu-link" href="customer_master.php"><span class="dot"></span><span class="menu-text">Customer Master</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="supplier_master.php"><span class="dot"></span><span class="menu-text">Supplier Master</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="transporter_master.php"><span class="dot"></span><span class="menu-text">Transporter Master</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="shipping_address.php"><span class="dot"></span><span class="menu-text">Shipping Address</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="dispatch_address.php"><span class="dot"></span><span class="menu-text">Dispatch Address</span></a></li></ul></li><li class="menu-item lvl-2 has-ch"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false"><span class="dot"></span><span class="menu-text">Item Master</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-3"><a class="menu-link" href="goods.php"><span class="dot"></span><span class="menu-text">Goods</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="services.php"><span class="dot"></span><span class="menu-text">Services</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="units_of_measurement.php"><span class="dot"></span><span class="menu-text">Unit of Measurements</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="item_groups.php"><span class="dot"></span><span class="menu-text">Item Groups</span></a></li><li class="menu-item lvl-3"><a class="menu-link" href="bills_of_materials.php"><span class="dot"></span><span class="menu-text">Bills Of Metelrials</span></a></li></ul></li><li class="menu-item lvl-2 has-ch"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false"><span class="dot"></span><span class="menu-text">Godown Master</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-3"><a class="menu-link" href="godown_management.php"><span class="dot"></span><span class="menu-text">Godown Management</span></a></li></ul></li></ul></li><li class="menu-item lvl-1 has-ch" style="--kc:#12945a"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="Sales"><i class="fa-solid fa-receipt menu-icon"></i><span class="menu-text">Sales</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2"><a class="menu-link" href="sales_invoice.php"><span class="dot"></span><span class="menu-text">Sales Invoice</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="estimate_quotation.php"><span class="dot"></span><span class="menu-text">Estimate Quotation</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="sales_order.php"><span class="dot"></span><span class="menu-text">Sales Order</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Sales Return – coming soon"><span class="dot"></span><span class="menu-text">Sales Return</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="sales_credit_note_summary.php"><span class="dot"></span><span class="menu-text">Credit Note</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="sales_debit_note.php"><span class="dot"></span><span class="menu-text">Debit Note</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="delivery_challan.php"><span class="dot"></span><span class="menu-text">Delivery Challan</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="recurring_invoice.php"><span class="dot"></span><span class="menu-text">Recurring Invoice</span></a></li></ul></li><li class="menu-item lvl-1 has-ch" style="--kc:#f58a3c"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="Purchase"><i class="fa-solid fa-cart-shopping menu-icon"></i><span class="menu-text">Purchase</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2"><a class="menu-link" href="purchase_order.php"><span class="dot"></span><span class="menu-text">Purchase Order</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="purchase_invoice.php"><span class="dot"></span><span class="menu-text">Purchase Invoice</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="purchase_return_debit_note.php"><span class="dot"></span><span class="menu-text">Purchase Return / Debit Note</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="rcm_invoices.php"><span class="dot"></span><span class="menu-text">RCM Invoices</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="rcm_return_debit_note.php"><span class="dot"></span><span class="menu-text">RCM Invoices / Debit Note</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="purchase_debit_note.php"><span class="dot"></span><span class="menu-text">Debit Note – Summary</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="purchase_credit_note.php"><span class="dot"></span><span class="menu-text">Credit Note – Summary</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Automated Purchase – coming soon"><span class="dot"></span><span class="menu-text">Automated Purchase</span></a></li></ul></li><li class="menu-item lvl-1 has-ch" style="--kc:#8e5bd0"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="Voucher"><i class="fa-solid fa-file-invoice-dollar menu-icon"></i><span class="menu-text">Voucher</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2"><a class="menu-link" href="receipt_tranasaction.php"><span class="dot"></span><span class="menu-text">Receipt Entry</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="payment_transaction.php"><span class="dot"></span><span class="menu-text">Payment Entry</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="contra_transaction.php"><span class="dot"></span><span class="menu-text">Contra Entry</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Fixed Assets Entry – coming soon"><span class="dot"></span><span class="menu-text">Fixed Assets Entry</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Accounting Journal Entry – coming soon"><span class="dot"></span><span class="menu-text">Accounting Journal Entry</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="stock_journal_entry.php"><span class="dot"></span><span class="menu-text">Stock Journal Entry</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="gst_journal_entry.php"><span class="dot"></span><span class="menu-text">GST Journal Entry</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Manual Expense Entry – coming soon"><span class="dot"></span><span class="menu-text">Manual Expense Entry</span></a></li></ul></li><li class="menu-item lvl-1 has-ch" style="--kc:#0e9aa7"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="Banking Reconciliation"><i class="fa-solid fa-building-columns menu-icon"></i><span class="menu-text">Banking Reconciliation</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2"><a class="menu-link" href="bank_transaction_management.php"><span class="dot"></span><span class="menu-text">Transaction Management</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Bank Reconciliation – coming soon"><span class="dot"></span><span class="menu-text">Bank Reconciliation</span></a></li></ul></li></ul>
    </div>
        <div class="sb-sec">
      <div class="section-label">GST &amp; Compliance</div>
      <ul class="sb-list"><li class="menu-item lvl-1 has-ch" style="--kc:#d6453b"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="E-Way Bill"><i class="fa-solid fa-truck-fast menu-icon"></i><span class="menu-text">E-Way Bill</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2"><a class="menu-link" href="outward_eway_bill.php"><span class="dot"></span><span class="menu-text">Outward</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="inward_eway_bill.php"><span class="dot"></span><span class="menu-text">Inward</span></a></li><li class="menu-item lvl-2"><a class="menu-link" href="transporter_eway_bill.php"><span class="dot"></span><span class="menu-text">E-Way Bill for Transporter</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Other E-Way Bill Reports – coming soon"><span class="dot"></span><span class="menu-text">Other E-Way Bill Reports</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Other E-Way Bill Rejected – coming soon"><span class="dot"></span><span class="menu-text">Other E-Way Bill Rejected</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Generated by Others – coming soon"><span class="dot"></span><span class="menu-text">Generated by Others</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="E-Way Bill to Purchase / Debit Note – coming soon"><span class="dot"></span><span class="menu-text">E-Way Bill to Purchase / Debit Note</span></a></li></ul></li><li class="menu-item lvl-1 has-ch" style="--kc:#3b78e7"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="E-Invoice"><i class="fa-solid fa-file-circle-check menu-icon"></i><span class="menu-text">E-Invoice</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Generate E-Invoice (Outward) – coming soon"><span class="dot"></span><span class="menu-text">Generate E-Invoice (Outward)</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Generate E-Invoice (Inward) – coming soon"><span class="dot"></span><span class="menu-text">Generate E-Invoice (Inward)</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Other E-Invoice Reports – coming soon"><span class="dot"></span><span class="menu-text">Other E-Invoice Reports</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="E-Invoice Rejected by Others – coming soon"><span class="dot"></span><span class="menu-text">E-Invoice Rejected by Others</span></a></li></ul></li><li class="menu-item lvl-1" style="--kc:#12945a"><a class="menu-link" href="gst_filing.php" title="GST Filing"><i class="fa-solid fa-percent menu-icon"></i><span class="menu-text">GST Filing</span></a></li><li class="menu-item lvl-1" style="--kc:#8e5bd0"><a class="menu-link" href="gst_reconciliation.php" title="Reconciliation"><i class="fa-solid fa-code-compare menu-icon"></i><span class="menu-text">Reconciliation</span></a></li><li class="menu-item lvl-1 has-ch" style="--kc:#e0457b"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="GST Compliance"><i class="fa-solid fa-shield-halved menu-icon"></i><span class="menu-text">GST Compliance</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Compliance Calendar – coming soon"><span class="dot"></span><span class="menu-text">Compliance Calendar</span></a></li><li class="menu-item lvl-2 has-ch"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false"><span class="dot"></span><span class="menu-text">Filing Status Tracking</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="GSTR-1 – coming soon"><span class="dot"></span><span class="menu-text">GSTR-1</span></a></li><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="GSTR-1A – coming soon"><span class="dot"></span><span class="menu-text">GSTR-1A</span></a></li><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="GSTR-1 IIF – coming soon"><span class="dot"></span><span class="menu-text">GSTR-1 IIF</span></a></li><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="GSTR-2A – coming soon"><span class="dot"></span><span class="menu-text">GSTR-2A</span></a></li><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="GSTR-2B – coming soon"><span class="dot"></span><span class="menu-text">GSTR-2B</span></a></li><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="GSTR-3B – coming soon"><span class="dot"></span><span class="menu-text">GSTR-3B</span></a></li><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="IMS Portal – coming soon"><span class="dot"></span><span class="menu-text">IMS Portal</span></a></li><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="GSTR-9 – coming soon"><span class="dot"></span><span class="menu-text">GSTR-9</span></a></li><li class="menu-item lvl-3"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="GSTR-9C – coming soon"><span class="dot"></span><span class="menu-text">GSTR-9C</span></a></li></ul></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Notice Management – coming soon"><span class="dot"></span><span class="menu-text">Notice Management</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Other Documents – coming soon"><span class="dot"></span><span class="menu-text">Other Documents</span></a></li></ul></li></ul>
    </div>
        <div class="sb-sec">
      <div class="section-label">Data &amp; Insights</div>
      <ul class="sb-list"><li class="menu-item lvl-1 has-ch" style="--kc:#0e9aa7"><a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="false" title="Import &amp; Export"><i class="fa-solid fa-right-left menu-icon"></i><span class="menu-text">Import &amp; Export</span><i class="fa-solid fa-chevron-right menu-arrow"></i></a><ul class="submenu"><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Master Data Export – coming soon"><span class="dot"></span><span class="menu-text">Master Data Export</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Transaction Data Export – coming soon"><span class="dot"></span><span class="menu-text">Transaction Data Export</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Bank Statement Reconciliation – coming soon"><span class="dot"></span><span class="menu-text">Bank Statement Reconciliation</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Two-Way Sync Capability – coming soon"><span class="dot"></span><span class="menu-text">Two-Way Sync Capability</span></a></li><li class="menu-item lvl-2"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Conflict Resolution – coming soon"><span class="dot"></span><span class="menu-text">Conflict Resolution</span></a></li></ul></li><li class="menu-item lvl-1" style="--kc:#6d5bd0"><a class="menu-link active" href="reports.php" aria-current="page" title="Reports"><i class="fa-solid fa-chart-pie menu-icon"></i><span class="menu-text">Reports</span></a></li></ul>
    </div>
        <div class="sb-sec">
      <div class="section-label">Manage</div>
      <ul class="sb-list"><li class="menu-item lvl-1" style="--kc:#7d7898"><a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="Settings – coming soon"><i class="fa-solid fa-gear menu-icon"></i><span class="menu-text">Settings</span></a></li></ul>
    </div>
        <div class="sb-empty" id="sbEmpty" hidden><i class="fa-solid fa-magnifying-glass"></i> No matching menu</div>
  </nav>
</aside>

<script>
(function(){
  var sb=document.getElementById('sidebar'); if(!sb) return;
  var inp=document.getElementById('sbSearch'), empty=document.getElementById('sbEmpty');
  var all=[].slice.call(sb.querySelectorAll('.menu-item'));
  var saved=null;
  function norm(s){return String(s).toLowerCase().replace(/\s+/g,' ').trim();}
  all.forEach(function(li){ var t=li.querySelector(':scope > .menu-link .menu-text'); li._t=norm(t?t.textContent:''); });

  /* keep aria-expanded in sync with the .open class */
  function sync(){ [].forEach.call(sb.querySelectorAll('.toggle-sub'),function(a){ a.setAttribute('aria-expanded',a.parentNode.classList.contains('open')?'true':'false'); }); }

  /* clicking a group while collapsed → expand the sidebar first */
  sb.addEventListener('click',function(e){
    var a=e.target.closest&&e.target.closest('.toggle-sub'); if(!a) return;
    if(sb.classList.contains('collapsed')){ var b=document.getElementById('collapseBtn'); if(b) b.click(); }
    setTimeout(sync,0);
  },true);

  /* mobile close button */
  var cl=document.getElementById('sbClose');
  if(cl) cl.addEventListener('click',function(){ var o=document.getElementById('overlayBg'); if(o) o.click(); else sb.classList.remove('mobile-open'); });

  /* search */
  function visit(li,q,forced){
    var self=li._t.indexOf(q)>-1, f=forced||self, show=f, desc=false;
    var kids=li.querySelectorAll(':scope > .submenu > .menu-item');
    [].forEach.call(kids,function(k){ var r=visit(k,q,f); if(r.show) show=true; if(r.hit) desc=true; });
    li.hidden=!show;
    li.classList.toggle('sb-hit',self);
    if(kids.length) li.classList.toggle('open',desc);
    return {show:show,hit:self||desc};
  }
  function run(){
    var q=norm(inp.value), secs=[].slice.call(sb.querySelectorAll('.sb-sec'));
    if(!q){
      all.forEach(function(li){ li.hidden=false; li.classList.remove('sb-hit'); });
      if(saved){ all.forEach(function(li,i){ li.classList.toggle('open',saved[i]); }); saved=null; }
      secs.forEach(function(s){ s.hidden=false; }); empty.hidden=true; sync(); return;
    }
    if(!saved) saved=all.map(function(li){ return li.classList.contains('open'); });
    var any=false;
    secs.forEach(function(s){
      var vis=false;
      [].forEach.call(s.querySelectorAll(':scope > .sb-list > .menu-item'),function(li){ if(visit(li,q,false).show) vis=true; });
      s.hidden=!vis; if(vis) any=true;
    });
    empty.hidden=any; sync();
  }
  if(inp){
    inp.addEventListener('input',run);
    inp.addEventListener('keydown',function(e){
      if(e.key==='Escape'){ inp.value=''; run(); inp.blur(); }
      else if(e.key==='Enter'){
        var a=sb.querySelector('.menu-item.sb-hit:not([hidden]) > a.menu-link:not(.toggle-sub):not(.is-soon)');
        if(a) location.href=a.getAttribute('href');
      }
    });
    document.addEventListener('keydown',function(e){
      if(e.key!=='/'||e.ctrlKey||e.metaKey||e.altKey) return;
      var t=e.target, tag=t&&t.tagName;
      if(tag==='INPUT'||tag==='TEXTAREA'||tag==='SELECT'||(t&&t.isContentEditable)) return;
      if(sb.classList.contains('collapsed')) return;
      e.preventDefault(); inp.focus();
    });
  }

  /* remember scroll between pages, keep the active page in view */
  var KEY='sbScroll';
  try{ var s=sessionStorage.getItem(KEY); if(s!==null) sb.scrollTop=+s; }catch(e){}
  var act=sb.querySelector('.menu-link.active');
  if(act){
    var r=act.getBoundingClientRect(), b=sb.getBoundingClientRect();
    if(r.top<b.top+110||r.bottom>b.bottom-20) sb.scrollTop+=r.top-b.top-sb.clientHeight/2;
  }
  sb.addEventListener('scroll',function(){ try{ sessionStorage.setItem(KEY,sb.scrollTop); }catch(e){} },{passive:true});
})();
</script>
<div class="main" id="mainWrap">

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
    <span class="page-title">Reports</span>
  </div>

  <div class="topbar-right">
    <button class="icon-btn" id="eyeToggle" title="Show / Hide Amounts"><i class="fa-solid fa-eye" id="eyeIcon"></i></button>
    <button class="icon-btn" onclick="location.href='search.php'"><i class="fa-solid fa-magnifying-glass"></i></button>
    <div class="select-box fy-select"><select onchange="location.href='dashboard.php?fy='+this.value"><option>2026 - 27</option></select></div>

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
        <button class="phone-btn" id="phoneBtn"><i class="fa-solid fa-phone"></i> <span class="phone-text">+91 9978478401</span> <i class="fa-solid fa-caret-down"></i></button>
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
  <div class="db">

    <div class="db-head">
      <div class="db-head-ic"><i class="fa-solid fa-chart-pie"></i></div>
      <div>
        <h1>Reports</h1>
        <p>OM RUBBER AGENCY</p>
      </div>
    </div>

    <div class="db-bal">
      <div class="db-tot t1"><span class="ic"><i class="fa-solid fa-file-lines"></i></span><span><small>Reports</small><b>48</b></span></div>
      <div class="db-tot t4"><span class="ic"><i class="fa-solid fa-layer-group"></i></span><span><small>Categories</small><b>7</b></span></div>
      <div class="db-tot t3"><span class="ic"><i class="fa-solid fa-heart"></i></span><span><small>Pinned</small><b id="stFav">0</b></span></div>
      <div class="db-tot t2"><span class="ic"><i class="fa-regular fa-clock"></i></span><span><small>Recent</small><b id="stRec">0</b></span></div>
    </div>

    <div class="rp-bar">
      <div class="rp-search" id="rpSearch">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="rpQ" placeholder="Search reports  (e.g. ledger, stock, ageing, profit…)" autocomplete="off" aria-label="Search reports">
        <span class="kbd">/</span>
        <button type="button" class="clr" id="rpClr" aria-label="Clear search"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="rp-tabs" id="rpTabs" role="tablist">
        <button type="button" class="rp-tab on" data-t="all"><i class="fa-solid fa-table-cells-large"></i> All reports</button>
        <button type="button" class="rp-tab" data-t="fav"><i class="fa-solid fa-heart"></i> Pinned <b id="tbFav">0</b></button>
        <button type="button" class="rp-tab" data-t="recent"><i class="fa-regular fa-clock"></i> Recent <b id="tbRec">0</b></button>
        <button type="button" class="rp-tab" data-t="custom"><i class="fa-solid fa-wand-magic-sparkles"></i> Custom</button>
      </div>
    </div>

    <section class="panel on" id="pn_all">

      <div class="rp-chips" id="rpChips">
        <button type="button" class="rp-chip on" data-c="all" style="--kc:#6a35c4"><i class="fa-solid fa-border-all"></i> All <span>48</span></button>
                <button type="button" class="rp-chip" data-c="general" style="--kc:#6a35c4"><i class="fa-solid fa-book"></i> General</button>
                <button type="button" class="rp-chip" data-c="sales" style="--kc:#0ea66b"><i class="fa-solid fa-receipt"></i> Sales</button>
                <button type="button" class="rp-chip" data-c="purchase" style="--kc:#f58a3c"><i class="fa-solid fa-truck"></i> Purchase</button>
                <button type="button" class="rp-chip" data-c="financial" style="--kc:#0d817c"><i class="fa-solid fa-scale-balanced"></i> Financial</button>
                <button type="button" class="rp-chip" data-c="receivable" style="--kc:#2b6be0"><i class="fa-solid fa-arrow-trend-up"></i> Receivable</button>
                <button type="button" class="rp-chip" data-c="payable" style="--kc:#e0457b"><i class="fa-solid fa-file-invoice-dollar"></i> Payable</button>
                <button type="button" class="rp-chip" data-c="stock" style="--kc:#8e5bd0"><i class="fa-solid fa-boxes-stacked"></i> Item &amp; Stock</button>
              </div>

      <div class="pin-wrap" id="pinWrap" style="display:none">
        <div class="db-lbl">Pinned reports <span>Quick access to your favourites</span></div>
        <div class="pin-grid" id="pinGrid"></div>
      </div>

      <div class="db-lbl" id="allLabel">All reports <span id="allCount">48 reports</span></div>

      <div class="rp-grid" id="rpGrid">
                <article class="rcard" data-cat="general" style="--kc:#6a35c4">
          <div class="rc-head">
            <span class="rc-ic"><i class="fa-solid fa-book"></i></span>
            <div><div class="rc-t">General Report</div><div class="rc-d">Day book, cash and bank book, ledgers and journals</div></div>
            <span class="rc-n">5</span>
          </div>
          <ul class="rc-list">
                        <li class="rp" data-id="general-day-book" data-name="day book">
              <a href="day_book.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Day Book</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="general-cash-bank-book" data-name="cash / bank book">
              <a href="cash_bank_book.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Cash / Bank Book</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="general-ledger-report" data-name="ledger report">
              <a href="ledger_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Ledger Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="general-all-party-report" data-name="all party report">
              <a href="all_party_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">All Party Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="general-journal-register" data-name="journal register">
              <a href="journal_register.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Journal Register</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                      </ul>
                  </article>
                <article class="rcard" data-cat="sales" style="--kc:#0ea66b">
          <div class="rc-head">
            <span class="rc-ic"><i class="fa-solid fa-receipt"></i></span>
            <div><div class="rc-t">Sales Report</div><div class="rc-d">Sales registers, summaries, returns and profit</div></div>
            <span class="rc-n">8</span>
          </div>
          <ul class="rc-list">
                        <li class="rp" data-id="sales-sales-register" data-name="sales register">
              <a href="sales_register.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Sales Register</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="sales-credit-note-register" data-name="credit note register">
              <a href="credit_note_register.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Credit Note Register</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="sales-sales-summary-invoice-wise" data-name="sales summary – invoice wise">
              <a href="sales_summary_invoice_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Sales Summary – Invoice Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="sales-sales-summary-party-wise" data-name="sales summary – party wise">
              <a href="sales_summary_party_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Sales Summary – Party Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="sales-sales-order-item-wise" data-name="sales order item wise">
              <a href="sales_order_item_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Sales Order Item Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="sales-sales-return-summary-invoice-wise" data-name="sales return summary – invoice wise">
              <a href="sales_return_summary_invoice_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Sales Return Summary – Invoice Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp more" data-id="sales-sales-return-summary-party-wise" data-name="sales return summary – party wise">
              <a href="sales_return_summary_party_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Sales Return Summary – Party Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp more" data-id="sales-invoice-wise-profit-report" data-name="invoice wise profit report">
              <a href="invoice_wise_profit_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Invoice Wise Profit Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                      </ul>
                    <button type="button" class="rc-more"><span>Show all 8</span><i class="fa-solid fa-chevron-down"></i></button>
                  </article>
                <article class="rcard" data-cat="purchase" style="--kc:#f58a3c">
          <div class="rc-head">
            <span class="rc-ic"><i class="fa-solid fa-truck"></i></span>
            <div><div class="rc-t">Purchase Report</div><div class="rc-d">Purchase registers, summaries, returns and payments</div></div>
            <span class="rc-n">6</span>
          </div>
          <ul class="rc-list">
                        <li class="rp" data-id="purchase-purchase-register" data-name="purchase register">
              <a href="purchase_register.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Purchase Register</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="purchase-purchase-summary" data-name="purchase summary">
              <a href="purchase_summary.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Purchase Summary</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="purchase-purchase-summary-invoice-wise" data-name="purchase summary – invoice wise">
              <a href="purchase_summary_invoice_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Purchase Summary – Invoice Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="purchase-purchase-summary-party-wise" data-name="purchase summary – party wise">
              <a href="purchase_summary_party_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Purchase Summary – Party Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="purchase-purchase-return-summary" data-name="purchase return summary">
              <a href="purchase_return_summary.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Purchase Return Summary</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="purchase-purchase-payment-report" data-name="purchase payment report">
              <a href="purchase_payment_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Purchase Payment Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                      </ul>
                  </article>
                <article class="rcard" data-cat="financial" style="--kc:#0d817c">
          <div class="rc-head">
            <span class="rc-ic"><i class="fa-solid fa-scale-balanced"></i></span>
            <div><div class="rc-t">Financial Report</div><div class="rc-d">Trial balance, balance sheet, profit and loss, cash flow</div></div>
            <span class="rc-n">6</span>
          </div>
          <ul class="rc-list">
                        <li class="rp" data-id="financial-trial-balance" data-name="trial balance">
              <a href="trial_balance.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Trial Balance</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="financial-balance-sheet" data-name="balance sheet">
              <a href="balance_sheet.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Balance Sheet</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="financial-trading-and-profit-loss" data-name="trading and profit &amp; loss">
              <a href="profit_loss_statement.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Trading and Profit &amp; Loss</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="financial-cash-flow" data-name="cash flow">
              <a href="cash_flow_statement.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Cash Flow</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="financial-invoice-wise-profit-loss" data-name="invoice wise profit &amp; loss">
              <a href="invoice_wise_profit_loss.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Invoice Wise Profit &amp; Loss</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="financial-item-wise-profit-loss" data-name="item wise profit &amp; loss">
              <a href="item_wise_profit_loss.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Item Wise Profit &amp; Loss</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                      </ul>
                  </article>
                <article class="rcard" data-cat="receivable" style="--kc:#2b6be0">
          <div class="rc-head">
            <span class="rc-ic"><i class="fa-solid fa-arrow-trend-up"></i></span>
            <div><div class="rc-t">Receivable Report</div><div class="rc-d">Customer dues, outstanding, ageing and payments received</div></div>
            <span class="rc-n">7</span>
          </div>
          <ul class="rc-list">
                        <li class="rp" data-id="receivable-customer-summary-report" data-name="customer summary report">
              <a href="customer_summary_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Customer Summary Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="receivable-customer-wise-receivable" data-name="customer wise receivable">
              <a href="customer_wise_receivable.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Customer Wise Receivable</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="receivable-invoice-wise-receivable" data-name="invoice wise receivable">
              <a href="invoice_wise_receivable.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Invoice Wise Receivable</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="receivable-customer-outstanding" data-name="customer outstanding">
              <a href="customer_outstanding.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Customer Outstanding</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="receivable-receivable-ageing-report" data-name="receivable ageing report">
              <a href="receivable_ageing_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Receivable Ageing Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="receivable-payment-received" data-name="payment received">
              <a href="payment_received.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Payment Received</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp more" data-id="receivable-customer-wise-pending-invoice" data-name="customer wise pending invoice">
              <a href="customer_wise_pending_invoice.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Customer Wise Pending Invoice</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                      </ul>
                    <button type="button" class="rc-more"><span>Show all 7</span><i class="fa-solid fa-chevron-down"></i></button>
                  </article>
                <article class="rcard" data-cat="payable" style="--kc:#e0457b">
          <div class="rc-head">
            <span class="rc-ic"><i class="fa-solid fa-file-invoice-dollar"></i></span>
            <div><div class="rc-t">Payable Report</div><div class="rc-d">Supplier dues, outstanding and payable ageing</div></div>
            <span class="rc-n">5</span>
          </div>
          <ul class="rc-list">
                        <li class="rp" data-id="payable-supplier-summary-report" data-name="supplier summary report">
              <a href="supplier_summary_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Supplier Summary Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="payable-vendor-wise-payable" data-name="vendor wise payable">
              <a href="vendor_wise_payable.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Vendor Wise Payable</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="payable-bill-wise-payable" data-name="bill wise payable">
              <a href="bill_wise_payable.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Bill Wise Payable</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="payable-vendor-outstanding" data-name="vendor outstanding">
              <a href="vendor_outstanding.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Vendor Outstanding</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="payable-payable-ageing-report" data-name="payable ageing report">
              <a href="payable_ageing_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Payable Ageing Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                      </ul>
                  </article>
                <article class="rcard" data-cat="stock" style="--kc:#8e5bd0">
          <div class="rc-head">
            <span class="rc-ic"><i class="fa-solid fa-boxes-stacked"></i></span>
            <div><div class="rc-t">Item &amp; Stock Report</div><div class="rc-d">Stock register, valuation, batches, expiry and item sales</div></div>
            <span class="rc-n">11</span>
          </div>
          <ul class="rc-list">
                        <li class="rp" data-id="stock-stock-register-inventory-wise" data-name="stock register (inventory wise)">
              <a href="stock_register_inventory_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Stock Register (Inventory Wise)</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="stock-stock-valuation-report" data-name="stock valuation report">
              <a href="stock_valuation_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Stock Valuation Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="stock-low-stock-summary" data-name="low stock summary">
              <a href="low_stock_summary.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Low Stock Summary</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="stock-imei-serial-no-wise-stock-report" data-name="imei / serial no wise stock report">
              <a href="imei_serial_no_wise_stock_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">IMEI / Serial No Wise Stock Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="stock-batch-lot-wise-stock" data-name="batch / lot wise stock">
              <a href="batch_lot_wise_stock.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Batch / Lot Wise Stock</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp" data-id="stock-item-expiry-details" data-name="item expiry details">
              <a href="item_expiry_details.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Item Expiry Details</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp more" data-id="stock-item-report-date-and-customer-wise" data-name="item report date and customer wise">
              <a href="item_report_date_and_customer_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Item Report Date and Customer Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp more" data-id="stock-item-report-date-and-vendor-wise" data-name="item report date and vendor wise">
              <a href="item_report_date_and_vendor_wise.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Item Report Date and Vendor Wise</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp more" data-id="stock-least-selling-items" data-name="least selling items">
              <a href="least_selling_items.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Least Selling Items</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp more" data-id="stock-top-selling-items" data-name="top selling items">
              <a href="top_selling_items.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Top Selling Items</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                        <li class="rp more" data-id="stock-item-wise-profit-report" data-name="item wise profit report">
              <a href="item_wise_profit_report.php"><i class="fa-regular fa-file-lines"></i><span class="nm">Item Wise Profit Report</span></a>
              <button type="button" class="heart" aria-label="Pin report" title="Pin / unpin"><i class="fa-regular fa-heart"></i></button>
            </li>
                      </ul>
                    <button type="button" class="rc-more"><span>Show all 11</span><i class="fa-solid fa-chevron-down"></i></button>
                  </article>
              </div>

      <div class="db-card empty" id="noRes" style="display:none">
        <div class="ei"><i class="fa-solid fa-magnifying-glass"></i></div>
        <h3>No reports found</h3>
        <p>Try a different word, or clear the search to see all reports.</p>
        <button type="button" class="btn-p" id="noResClr"><i class="fa-solid fa-xmark"></i> Clear search</button>
      </div>
    </section>

    <section class="panel" id="pn_fav">
      <div class="db-card rp-card-pad">
        <div class="rp-head2"><b>Pinned reports</b><button type="button" class="link-btn" id="favClear">Unpin all</button></div>
        <div class="row-list" id="favList"></div>
      </div>
    </section>

    <section class="panel" id="pn_recent">
      <div class="db-card rp-card-pad">
        <div class="rp-head2"><b>Recently opened</b><button type="button" class="link-btn" id="recClear">Clear history</button></div>
        <div class="row-list" id="recList"></div>
      </div>
    </section>

    <section class="panel" id="pn_custom">
      <div class="db-card empty" style="padding:48px 20px">
        <div class="ei"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
        <h3>Build your own report</h3>
        <p>Pick the columns, filters and grouping you need, save it once and open it any time from here.</p>
        <a class="btn-p" href="add-report.php"><i class="fa-solid fa-plus"></i> Create custom report</a>
        <div class="cr-grid">
          <div class="cr-f"><i class="fa-solid fa-table-columns"></i><b>Choose columns</b><span>Show only the fields you care about.</span></div>
          <div class="cr-f"><i class="fa-solid fa-filter"></i><b>Save filters</b><span>Party, item, date range and tax in one click.</span></div>
          <div class="cr-f"><i class="fa-solid fa-file-export"></i><b>Export anywhere</b><span>Download as PDF or Excel whenever needed.</span></div>
        </div>
      </div>
    </section>

  </div>
</div>
</div>

<nav class="bnav" aria-label="Quick navigation">
  <a href="dashboard.php"><i class="fa-solid fa-house"></i>Home</a>
  <a href="sales_invoice.php"><i class="fa-solid fa-receipt"></i>Sales</a>
  <button type="button" class="fab" id="bnFab" aria-label="Quick add"><span class="circle"><i class="fa-solid fa-plus"></i></span></button>
  <a href="reports.php" class="on"><i class="fa-solid fa-chart-column"></i>Reports</a>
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
if($('bnMenu')) $('bnMenu').addEventListener('click', openMenu);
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

var eyeToggle = $('eyeToggle');
if (eyeToggle) {
  var hiddenAmt = false;
  eyeToggle.addEventListener('click', function(){
    hiddenAmt = !hiddenAmt;
    var icon = $('eyeIcon');
    if (icon) icon.className = hiddenAmt ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
    document.querySelectorAll('.amt').forEach(function(el){
      if(hiddenAmt){
        el.dataset.orig = el.dataset.orig || el.textContent;
        el.textContent = '****';
      } else if(el.dataset.orig){
        el.textContent = el.dataset.orig;
      }
    });
  });
}

(function(){
  var HK_PHONE = "+91 9978478401";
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
      '<div class="ctrl-qwrap"><div class="ctrl-label">Quick add</div><div class="ctrl-quick" id="ctrlQuick"></div></div>'+
      '<div class="ctrl-help"><div class="ctrl-label">Help &amp; contact</div><div class="ctrl-quick">'+
      '<a href="support_ticket.php" id="ctrlSupport"><i class="fa-solid fa-headset"></i> Support</a>'+
      '<a href="#" id="ctrlCall"><i class="fa-solid fa-phone"></i> Call</a>'+
      '</div></div></div>';
    document.body.appendChild(ov); document.body.appendChild(dr);

    var callLink=document.getElementById('ctrlCall');
    if(callLink){
      var digits=String(HK_PHONE||'').replace(/[^+\d]/g,'');
      if(digits) callLink.setAttribute('href','tel:'+digits);
    }
    ['ctrlSupport','ctrlCall'].forEach(function(id){
      var q=document.getElementById(id); if(!q) return;
      var on=function(){ q.classList.add('is-hover'); }, off=function(){ q.classList.remove('is-hover'); };
      q.addEventListener('mouseenter',on); q.addEventListener('mouseleave',off);
      q.addEventListener('pointerenter',on); q.addEventListener('pointerleave',off);
      q.addEventListener('touchstart',on,{passive:true}); q.addEventListener('touchend',function(){ setTimeout(off,250); }); q.addEventListener('touchcancel',off);
    });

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

(function(){
  function init(){
    var fab=document.getElementById('bnFab');
    if(!fab||document.getElementById('qaSheet')) return;
    var src=document.querySelectorAll('.qbtn-group .qbtn');
    var iconMap=[['purchase return','fa-cart-arrow-down'],['sales return','fa-rotate-left'],['sale','fa-file-invoice-dollar'],['purchase','fa-cart-shopping'],['payment in','fa-hand-holding-dollar'],['receipt','fa-hand-holding-dollar'],['payment out','fa-money-bill-transfer'],['payment','fa-money-bill-transfer'],['expense','fa-wallet'],['estimate','fa-file-lines'],['quotation','fa-file-signature'],['credit','fa-rotate-left'],['debit','fa-rotate-right'],['journal','fa-book'],['contra','fa-right-left'],['order','fa-clipboard-list'],['challan','fa-truck-ramp-box'],['delivery','fa-truck'],['party','fa-user-plus'],['customer','fa-user-plus'],['supplier','fa-user-tie'],['item','fa-box'],['product','fa-box'],['bank','fa-building-columns'],['voucher','fa-ticket'],['invoice','fa-file-invoice']];
    var fallbackIcons=['fa-file-invoice-dollar','fa-cart-shopping','fa-hand-holding-dollar','fa-money-bill-transfer','fa-wallet','fa-file-lines','fa-rotate-left'];
    var palette=[['#12c68c','#0a9f68'],['#e0457b','#c02760'],['#f58a3c','#e06a14'],['#8e5bd0','#6f3cb4'],['#3b78e7','#2858c2'],['#e0242f','#b81c25'],['#0d817c','#0a6a68']];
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
  var FAV_KEY='hk_reports_fav', REC_KEY='hk_reports_recent';
  function load(k){ try{ var v=JSON.parse(localStorage.getItem(k)||'[]'); return Array.isArray(v)?v:[]; }catch(e){ return []; } }
  function save(k,v){ try{ localStorage.setItem(k,JSON.stringify(v)); }catch(e){} }
  var favs=load(FAV_KEY), recent=load(REC_KEY);

  var REP={}, ORDER=[];
  [].forEach.call(document.querySelectorAll('.rcard'),function(card){
    var cat=card.dataset.cat, ct=card.querySelector('.rc-t').textContent, ic=card.querySelector('.rc-ic i').className, col=card.style.getPropertyValue('--kc');
    [].forEach.call(card.querySelectorAll('.rp'),function(li){
      var a=li.querySelector('a');
      REP[li.dataset.id]={id:li.dataset.id,name:a.querySelector('.nm').textContent,href:a.getAttribute('href'),cat:cat,catTitle:ct,icon:ic,color:col,isNew:!!a.querySelector('.nw')};
      ORDER.push(li.dataset.id);
    });
  });
  favs=favs.filter(function(id){return REP[id];}); recent=recent.filter(function(id){return REP[id];});

  var tab='all', cat='all', q='';
  var grid=$('rpGrid'), cards=[].slice.call(grid.querySelectorAll('.rcard'));

  function setTab(t){
    tab=t;
    [].forEach.call(document.querySelectorAll('.rp-tab'),function(b){ b.classList.toggle('on',b.dataset.t===t); });
    ['all','fav','recent','custom'].forEach(function(n){ $('pn_'+n).classList.toggle('on',n===t); });
    if(t==='fav') renderRows('favList',favs,'No pinned reports yet','Tap the heart next to any report to pin it here.');
    if(t==='recent') renderRows('recList',recent,'Nothing opened yet','Reports you open will show up here for quick access.');
  }
  $('rpTabs').addEventListener('click',function(e){ var b=e.target.closest('.rp-tab'); if(b) setTab(b.dataset.t); });

  $('rpChips').addEventListener('click',function(e){
    var b=e.target.closest('.rp-chip'); if(!b) return;
    cat=b.dataset.c;
    [].forEach.call(document.querySelectorAll('.rp-chip'),function(x){ x.classList.toggle('on',x===b); });
    apply();
  });

  function apply(){
    var term=q.trim().toLowerCase(), shown=0;
    grid.classList.toggle('searching',term!=='');
    cards.forEach(function(card){
      var catOk=(cat==='all'||card.dataset.cat===cat), vis=0;
      [].forEach.call(card.querySelectorAll('.rp'),function(li){
        var ok=catOk&&(term===''||li.dataset.name.indexOf(term)>-1);
        li.classList.toggle('hide',!ok);
        if(ok) vis++;
      });
      card.classList.toggle('hide',vis===0);
      if(cat!=='all'&&catOk) card.classList.add('open');
      shown+=vis;
    });
    $('allCount').textContent=shown+' report'+(shown===1?'':'s')+(term?' for "'+q.trim()+'"':'');
    $('noRes').style.display=shown?'none':'block';
    grid.style.display=shown?'':'none';
    $('rpSearch').classList.toggle('has',term!=='');
  }
  $('rpQ').addEventListener('input',function(){ q=this.value; if(tab!=='all') setTab('all'); apply(); });
  function clr(){ $('rpQ').value=''; q=''; apply(); $('rpQ').focus(); }
  $('rpClr').addEventListener('click',clr); $('noResClr').addEventListener('click',clr);
  document.addEventListener('keydown',function(e){
    var t=e.target&&e.target.tagName;
    if(e.key==='/'&&t!=='INPUT'&&t!=='TEXTAREA'&&t!=='SELECT'){ e.preventDefault(); if(tab!=='all') setTab('all'); $('rpQ').focus(); }
    if(e.key==='Escape'&&document.activeElement===$('rpQ')){ clr(); $('rpQ').blur(); }
  });

  grid.addEventListener('click',function(e){
    var m=e.target.closest('.rc-more');
    if(m){
      var card=m.closest('.rcard'); card.classList.toggle('open');
      var n=card.querySelectorAll('.rp').length;
      m.querySelector('span').textContent=card.classList.contains('open')?'Show less':'Show all '+n;
    }
  });

  function syncHearts(){
    [].forEach.call(document.querySelectorAll('.rp'),function(li){
      var on=favs.indexOf(li.dataset.id)>-1, h=li.querySelector('.heart');
      h.classList.toggle('on',on); h.firstElementChild.className=on?'fa-solid fa-heart':'fa-regular fa-heart';
    });
    $('stFav').textContent=favs.length; $('tbFav').textContent=favs.length; $('tbRec').textContent=recent.length; $('stRec').textContent=recent.length;
    renderPins();
  }
  function toggleFav(id){
    var i=favs.indexOf(id);
    if(i>-1) favs.splice(i,1); else favs.unshift(id);
    save(FAV_KEY,favs); syncHearts();
    if(tab==='fav') renderRows('favList',favs,'No pinned reports yet','Tap the heart next to any report to pin it here.');
  }
  grid.addEventListener('click',function(e){
    var h=e.target.closest('.heart'); if(!h) return;
    e.preventDefault(); toggleFav(h.closest('.rp').dataset.id);
  });

  function renderPins(){
    var box=$('pinGrid'); box.innerHTML='';
    $('pinWrap').style.display=favs.length?'block':'none';
    favs.forEach(function(id){
      var r=REP[id]; if(!r) return;
      var a=mk('a','pin'); a.href=r.href; a.style.setProperty('--kc',r.color); a.dataset.id=id;
      var i=mk('span','pi'); i.appendChild(mk('i',r.icon));
      var t=mk('div','pt'); t.appendChild(mk('div','pn',r.name)); t.appendChild(mk('div','pc',r.catTitle));
      a.appendChild(i); a.appendChild(t); box.appendChild(a);
    });
  }

  function renderRows(boxId,ids,title,sub){
    var box=$(boxId); box.innerHTML='';
    if(!ids.length){
      var e=mk('div','empty'), ei=mk('div','ei'); ei.appendChild(mk('i',boxId==='favList'?'fa-regular fa-heart':'fa-regular fa-clock'));
      e.appendChild(ei); e.appendChild(mk('h3',null,title)); e.appendChild(mk('p',null,sub));
      var b=mk('button','btn-p'); b.type='button'; b.textContent='Browse all reports'; b.addEventListener('click',function(){ setTab('all'); });
      e.appendChild(b); box.appendChild(e); return;
    }
    ids.forEach(function(id){
      var r=REP[id]; if(!r) return;
      var row=mk('div','rrow'), a=mk('a'); a.href=r.href; a.style.setProperty('--kc',r.color);
      var i=mk('span','rr-i'); i.appendChild(mk('i',r.icon));
      var t=mk('div'); t.appendChild(mk('div','rr-n',r.name)); t.appendChild(mk('div','rr-c',r.catTitle));
      a.appendChild(i); a.appendChild(t); row.appendChild(a);
      var h=mk('button','heart'+(favs.indexOf(id)>-1?' on':'')); h.type='button'; h.setAttribute('aria-label','Pin report');
      h.appendChild(mk('i',favs.indexOf(id)>-1?'fa-solid fa-heart':'fa-regular fa-heart'));
      h.addEventListener('click',function(){ toggleFav(id); });
      row.appendChild(h); box.appendChild(row);
    });
  }
  $('favClear').addEventListener('click',function(){ favs=[]; save(FAV_KEY,favs); syncHearts(); renderRows('favList',favs,'No pinned reports yet','Tap the heart next to any report to pin it here.'); });
  $('recClear').addEventListener('click',function(){ recent=[]; save(REC_KEY,recent); syncHearts(); renderRows('recList',recent,'Nothing opened yet','Reports you open will show up here for quick access.'); });

  document.addEventListener('click',function(e){
    var a=e.target.closest('.rp a, .pin, .row-list a'); if(!a) return;
    var li=a.closest('.rp'), id=li?li.dataset.id:(a.dataset.id||null);
    if(!id){ for(var k in REP){ if(REP[k].href===a.getAttribute('href')){ id=k; break; } } }
    if(!id) return;
    recent=recent.filter(function(x){return x!==id;}); recent.unshift(id); recent=recent.slice(0,8);
    save(REC_KEY,recent);
  });

  syncHearts(); apply();
})();
</script>
</body>
</html>