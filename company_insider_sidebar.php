<?php
/**
 * components/company_insider_sidebar.php
 * Company Insider – Updated UI sidebar (data-driven, 4 levels, search, auto-open active page)
 *
 * Needs on the host page: #overlayBg, the dashboard CSS (.sidebar, .menu-link …),
 * Font Awesome 6, and the existing `.toggle-sub` / `#collapseBtn` JS.
 * Optional: $active_page (e.g. "dashboard"), $company_name, $sb_auto_slug (true = empty 'u' falls back to slug.php).
 *
 * To link a page: put its file name in the 'u' field below. Empty = shows a "Soon" pill on hover.
 */

if (!isset($sb_auto_slug)) $sb_auto_slug = false;

$sb_cur = strtolower(basename((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH)));
if (!isset($active_page)) $active_page = ($sb_cur === '' || $sb_cur === 'index.php') ? 'dashboard' : '';
$sb_ap  = strtolower((string)$active_page);
$sb_co  = trim((string)($company_name ?? ''));

/* ---------- helpers ---------- */
if (!function_exists('sb_slug')) {
  function sb_slug($s) {
    $s = preg_replace('/[^a-z0-9]+/', '_', strtolower($s));
    return trim($s, '_') . '.php';
  }
}

if (!function_exists('sb_href')) {
  function sb_href(array $it): string {
    global $sb_auto_slug;
    if (!empty($it['u'])) return $it['u'];
    return $sb_auto_slug ? sb_slug($it['t']) : '';
  }
}

if (!function_exists('sb_mark')) {
  function sb_mark(array &$items, string $cur, string $ap, bool &$found): bool {
    $any = false;
    foreach ($items as &$it) {
      $it['act'] = false; $it['open'] = false;
      if (!empty($it['ch'])) {
        if (sb_mark($it['ch'], $cur, $ap, $found)) { $it['open'] = true; $any = true; }
      } elseif (!$found) {
        $hit = (!empty($it['k']) && strtolower($it['k']) === $ap)
            || (!empty($it['u']) && $cur !== '' && strtolower(basename($it['u'])) === $cur);
        if ($hit) { $it['act'] = true; $found = true; $any = true; }
      }
    }
    unset($it);
    return $any;
  }
}

if (!function_exists('sb_render')) {
  function sb_render(array $items, int $lvl): void {
    foreach ($items as $it) {
      $has  = !empty($it['ch']);
      $href = sb_href($it);
      $t    = htmlspecialchars($it['t']);
      $cls  = 'menu-item lvl-' . $lvl . ($has ? ' has-ch' : '') . (!empty($it['open']) ? ' open' : '');
      $sty  = !empty($it['c']) ? ' style="--kc:' . htmlspecialchars($it['c']) . '"' : '';
      $ttl  = $lvl === 1 ? ' title="' . $t . '"' : '';

      echo '<li class="' . $cls . '"' . $sty . '>';
      if ($has) {
        echo '<a class="menu-link toggle-sub" href="javascript:void(0)" role="button" aria-expanded="' . (!empty($it['open']) ? 'true' : 'false') . '"' . $ttl . '>';
      } elseif ($href !== '') {
        echo '<a class="menu-link' . (!empty($it['act']) ? ' active' : '') . '" href="' . htmlspecialchars($href) . '"' . (!empty($it['act']) ? ' aria-current="page"' : '') . $ttl . '>';
      } else {
        echo '<a class="menu-link is-soon" href="javascript:void(0)" aria-disabled="true" title="' . $t . ' – coming soon">';
      }
      echo $lvl === 1 ? '<i class="fa-solid ' . htmlspecialchars($it['i'] ?? 'fa-circle') . ' menu-icon"></i>' : '<span class="dot"></span>';
      echo '<span class="menu-text">' . $t . '</span>';
      if ($has) echo '<i class="fa-solid fa-chevron-right menu-arrow"></i>';
      echo '</a>';
      if ($has) { echo '<ul class="submenu">'; sb_render($it['ch'], $lvl + 1); echo '</ul>'; }
      echo '</li>';
    }
  }
}

/* ---------- menu data ---------- */
$L   = fn($t, $u = '') => ['t' => $t, 'u' => $u];
$G   = fn($t, $ch)     => ['t' => $t, 'ch' => $ch];
$top = fn($t, $i, $c, $u = '', $ch = [], $k = '') => ['t' => $t, 'i' => $i, 'c' => $c, 'u' => $u, 'ch' => $ch, 'k' => $k];
$T   = function (array $f) {
  $names = ['General Template', 'Rubber Template', 'Pharmacy / Medicine Template', 'Garments / Apparel Template', 'Mobile & Electronic', 'Glass Template'];
  $o = [];
  foreach ($names as $i => $n) $o[] = ['t' => $n, 'u' => $f[$i] ?? ''];
  return $o;
};
$tplSales = $T(['sales_create.php', 'rubber_sales.php', 'pharmacy_medicine_sales.php', 'garments_apparel_sales.php', 'mobile_electronics_sales.php', 'glass_template_sales.php']);
$tplEst   = $T(['estimate_quotation_create.php', 'rubber_estimate_quotation_create.php', 'pharmacy_medicine_estimate_quotation_create.php', 'garments_apparel_estimate_quotation_create.php', 'mobile_electronics_estimate_quotation_create.php', 'glass_template_estimate_quotation_create.php']);
$tplSO    = $T(['sales_order_create.php', 'rubber_sales_order_create.php', 'pharmacy_medicine_sales_order_create.php', 'garments_apparel_sales_order_create.php', 'mobile_electronics_sales_order_create.php', 'glass_template_sales_order_create.php']);
$tplSR    = $T(['sales_return_credit_note.php', 'rubber_sales_credit_note.php', 'pharmacy_medicine_sales_credit_note.php', 'garments_apparel_sales_credit_note.php', 'mobile_electronics_sales_credit_note.php', 'glass_template_sales_credit_note.php']);
$tplRCM   = $T(['rcm_invoice_create.php', 'rubber_rcm_invoice.php', 'pharmacy_medicine_rcm_invoice.php', 'garments_apparel_rcm_invoice.php', 'mobile_electronics_rcm_invoice.php', 'glass_template_rcm_invoice.php']);
$tplNone  = $T([]);

$sb_sections = [

  ['Overview', [
    $top('Dashboard', 'fa-gauge-high', '#6d5bd0', 'dashboard.php', [], 'dashboard'),
  ]],

  ['Transactions', [
    $top('Masters', 'fa-database', '#3b78e7', '', [
      $G('Account Master', [$L('Chart of Accounts', 'chart_of_accounts_coa.php'), $L('Banks', 'banks.php'), $L('GST Rates', 'gst_rates.php')]),
      $G('Party Master', [$L('Customer Master', 'customer_master.php'), $L('Supplier Master', 'supplier_master.php'), $L('Transporter Master', 'transporter_master.php'), $L('Shipping Address', 'shipping_address.php'), $L('Dispatch Address', 'dispatch_address.php')]),
      $G('Item Master', [$L('Goods', 'goods.php'), $L('Services', 'services.php'), $L('Unit of Measurements', 'units_of_measurement.php'), $L('Item Groups', 'item_groups.php')]),
      $G('Godown Master', [$L('Godown Management', 'godown_management.php')]),
    ]),

    $top('Sales', 'fa-receipt', '#12945a', '', [
      $L('Sales Invoice', 'sales_invoice.php'),
      $L('Estimate Quotation', 'estimate_quotation.php'),
      $L('Sales Order'),
      $L('Sales Return'),
      $L('Credit Note'),
      $L('Debit Note'),
      $L('Delivery Challan'),
      $L('Recurring Invoice')
    ]),

    $top('Purchase', 'fa-cart-shopping', '#f58a3c', '', [
      $L('Purchase Order'),
      $L('Purchase Invoice'),
      $L('Purchase Return / Debit Note'),
      $L('RCM Invoices'),
      $L('RCM Invoices / Debit Note'),
      $L('Debit Note – Summary'),
      $L('Credit Note – Summary'),
      $L('Automated Purchase'),
    ]),

    $top('Voucher', 'fa-file-invoice-dollar', '#8e5bd0', '', [
      $L('Receipt Entry'),
      $L('Payment Entry'),
      $L('Contra Entry'),
      $L('Fixed Assets Entry'),
      $L('Accounting Journal Entry'),
      $L('Stock Journal Entry', 'stock_journal_entry.php'),
      $L('GST Journal Entry', 'gst_journal_entry.php'),
      $L('Manual Expense Entry')
    ]),

    $top('Banking Reconciliation', 'fa-building-columns', '#0e9aa7', '', [
      $L('Transaction Management'),
      $L('Bank Reconciliation'),
    ]),
  ]],

  ['GST & Compliance', [
    $top('E-Way Bill', 'fa-truck-fast', '#d6453b', '', [
      $L('Outward'), $L('Inward'), $L('About to Expire'), $L('E-Way Bill for Transporter'),
      $L('Other E-Way Bill Reports'), $L('Other E-Way Bill Rejected'), $L('Generated by Others'),
      $L('E-Way Bill to Purchase / Debit Note'),
    ]),

    $top('E-Invoice', 'fa-file-circle-check', '#3b78e7', '', [
      $L('Generate E-Invoice (Outward)'), $L('Generate E-Invoice (Inward)'),
      $L('Other E-Invoice Reports'), $L('E-Invoice Rejected by Others'),
    ]),

    $top('GST Filing', 'fa-percent', '#12945a', '', [
      $L('GST Dashboard', 'gst_dashboard.php'),
      $L('GSTR-1', 'gstr_1.php'),
      $L('GSTR-1A', 'gstr_1a.php'),
      $L('GSTR-1 IIF', 'gstr_1_iif.php'),
      $L('GSTR-2A', 'gstr_2a.php'),
      $L('GSTR-2B', 'gstr_2b.php'),
      $L('GSTR-3B', 'gstr_3b_summary.php'),
      $L('IMS Portal', 'ims_portal.php'),
      $L('Challan Creation'),
      $G('Ledger', [$L('Cash Ledger'), $L('Credit Ledger'), $L('Liability Ledger')]),
      $L('GSTR-9'),
      $L('GSTR-9C'),
    ]),

    $top('Reconciliation', 'fa-code-compare', '#8e5bd0', 'gst_reconciliation.php', [], 'Reconciliation'),
    $top('GST Compliance', 'fa-shield-halved', '#e0457b', '', [
      $L('Compliance Calendar'),
      $G('Filing Status Tracking', [
        $L('GSTR-1'), $L('GSTR-1A'), $L('GSTR-1 IIF'), $L('GSTR-2A'), $L('GSTR-2B'),
        $L('GSTR-3B'), $L('IMS Portal'), $L('GSTR-9'), $L('GSTR-9C'),
      ]),
      $L('Notice Management'),
      $L('Other Documents')
    ]),
  ]],

  ['Data & Insights', [
    $top('Import & Export', 'fa-right-left', '#0e9aa7', '', [
      $L('Master Data Export'), $L('Transaction Data Export'), $L('Bank Statement Reconciliation'),
      $L('Two-Way Sync Capability'), $L('Conflict Resolution'),
    ]),

    $top('Reports', 'fa-chart-pie', '#6d5bd0', '', [
      $G('General Report', [
        $L('Day Book', 'day_book_report.php'), $L('Cash / Bank Book'), $L('Ledger Report', 'ledger_report.php'),
        $L('All Party Report'), $L('Journal Register'),
      ]),
      $G('Sales Report', [
        $L('Sales Register'), $L('Credit Note Register'), $L('Sales Summary – Invoice Wise'), $L('Sales Summary – Party Wise'),
        $L('Sales Order Item Wise'), $L('Sales Return Summary – Invoice Wise'), $L('Sales Return Summary – Party Wise'),
        $L('Invoice Wise Profit Report'),
      ]),
      $G('Purchase Report', [
        $L('Purchase Register'), $L('Purchase Summary'), $L('Purchase Summary – Invoice Wise'), $L('Purchase Summary – Party Wise'),
        $L('Purchase Return Summary'), $L('Purchase Payment Report'),
      ]),
      $G('Financial Report', [
        $L('Trial Balance', 'trial_balance.php'), $L('Balance Sheet', 'balance_sheet.php'),
        $L('Trading and Profit & Loss', 'profit_loss_statement.php'), $L('Cash Flow', 'cash_flow_statement.php'),
        $L('Invoice Wise Profit & Loss'), $L('Item Wise Profit & Loss'),
      ]),
      $G('Receivable Report', [
        $L('Customer Summary Report'), $L('Customer Wise Receivable'), $L('Invoice Wise Receivable'), $L('Customer Outstanding'),
        $L('Receivable Ageing Report'), $L('Payment Received'), $L('Customer Wise Pending Invoice'),
      ]),
      $G('Payable Report', [
        $L('Supplier Summary Report'), $L('Vendor Wise Payable'), $L('Bill Wise Payable'), $L('Vendor Outstanding'), $L('Payable Ageing Report'),
      ]),
      $G('Item & Stock Report', [
        $L('Stock Register (Inventory Wise)'), $L('Stock Valuation Report'), $L('Low Stock Summary'),
        $L('IMEI / Serial No Wise Stock Report'), $L('Batch / Lot Wise Stock'), $L('Item Expiry Details'),
        $L('Item Report Date and Customer Wise'), $L('Item Report Date and Vendor Wise'),
        $L('Least Selling Items'), $L('Top Selling Items'), $L('Item Wise Profit Report'),
      ]),
    ]),
  ]],

  ['Manage', [
    $top('Settings', 'fa-gear', '#7d7898'),
  ]],
];

$sb_found = false;
foreach ($sb_sections as &$sb_s) { sb_mark($sb_s[1], $sb_cur, $sb_ap, $sb_found); }
unset($sb_s);
?>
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
    <div class="sb-search">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" id="sbSearch" placeholder="Search menu…" autocomplete="off" spellcheck="false" aria-label="Search menu">
      <kbd>/</kbd>
    </div>
  </div>

  <?php if ($sb_co !== ''): ?>
  <div class="sb-co" title="<?php echo htmlspecialchars($sb_co); ?>">
    <span class="sb-co-av"><?php echo htmlspecialchars(function_exists('mb_substr') ? mb_strtoupper(mb_substr($sb_co, 0, 1)) : strtoupper(substr($sb_co, 0, 1))); ?></span>
    <div class="sb-co-t"><b><?php echo htmlspecialchars($sb_co); ?></b><small>Active company</small></div>
  </div>
  <?php endif; ?>

  <nav class="sidebar-menu" id="sbMenu">
    <?php foreach ($sb_sections as $sb_s): ?>
    <div class="sb-sec">
      <div class="section-label"><?php echo htmlspecialchars($sb_s[0]); ?></div>
      <ul class="sb-list"><?php sb_render($sb_s[1], 1); ?></ul>
    </div>
    <?php endforeach; ?>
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