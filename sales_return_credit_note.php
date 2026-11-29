<?php
$company_name = "OM RUBBER AGENCY";
$fy = "2026 - 27";
$phone = "+91 9978478401";
$active_page = "credit-note-master";
$page_title = "Credit Note";

function inr($n)
{
    $neg = $n < 0;
    $n = abs($n);
    $s = number_format($n, 2, '.', '');
    list($i, $d) = explode('.', $s);
    $last = substr($i, -3);
    $rest = substr($i, 0, -3);
    if ($rest !== '') {
        $last = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',' . $last;
    }
    return ($neg ? '-' : '') . $last . '.' . $d;
}

$credit_notes = [
    [
        'id' => 1,
        'status' => 'Active',
        'eway_recent' => true,
        'party_name' => 'Shree Ganesh Traders',
        'credit_note_number' => 'CN-2026-0101',
        'reference_invoice_number' => 'INV-2026-0101',
        'reference_invoice_date' => '05/09/2026',
        'gstin' => '24AAACG1234F1Z5',
        'dispatch_address' => 'Plot 12, GIDC, Ahmedabad',
        'billing_address' => '12, Ring Road, Bapunagar, Ahmedabad - 380024',
        'shipping_address' => 'Same as Billing',
        'shipping_gstin' => '24AAACG1234F1Z5',
        'pan_number' => 'AAACG1234F',
        'mobile_number' => '9876543210',
        'credit_note_date' => '05/09/2026',
        'eway_generate_date' => '05/09/2026 14:30',
        'eway_bill_number' => '311012345678',
        'eway_expiry_date' => '07/09/2026',
        'transaction_type' => 'Regular',
        'transporter_doc_date' => '05/09/2026',
        'transporter_doc_number' => 'TRN-8891',
        'transporter_vehicle_number' => 'GJ01AB1234',
        'einvoice_ack_no' => '112010012345678',
        'taxable_amount' => 125000.00,
        'cgst' => 11250.00,
        'sgst' => 11250.00,
        'igst' => 0.00,
        'discount1' => 2000.00,
        'discount2' => 0.00,
        'total_discount' => 2000.00,
        'cess' => 0.00,
        'tds' => 0.00,
        'tcs' => 0.00,
        'round_off' => 0.20,
        'additional_charges' => 500.00,
        'total_credit_note_value' => 146000.20,
        'terms_conditions' => 'Payment due within 30 days',
        'note' => 'Urgent delivery required',
        'po_number' => 'PO-2026-045',
        'po_date' => '01/09/2026',
        'credit_period' => '30',
        'valid_for' => '30 Days',
        'estimate_quotation_number' => 'EST-2026-021',
        'sale_order' => 'SO-2026-014',
        'rubber_dealer_license' => 'RD-2201-GJ',
        'rubber_dealer_expiry' => '31/03/2027',
        'bank_name' => 'HDFC Bank - Current A/c',
        'user' => 'Admin',
        'created_at' => '05/09/2026 14:10',
        'payment_status' => 'Adjusted',
    ],
    [
        'id' => 2,
        'status' => 'Active',
        'eway_recent' => false,
        'party_name' => 'Patel Rubber Works',
        'credit_note_number' => 'CN-2026-0102',
        'reference_invoice_number' => 'INV-2026-0102',
        'reference_invoice_date' => '08/09/2026',
        'gstin' => '',
        'dispatch_address' => 'Same as Billing',
        'billing_address' => '45, GIDC Estate, Odhav, Ahmedabad - 382415',
        'shipping_address' => 'Same as Billing',
        'shipping_gstin' => '',
        'pan_number' => 'BPQPP4567K',
        'mobile_number' => '9898989898',
        'credit_note_date' => '08/09/2026',
        'eway_generate_date' => '01/09/2026 10:00',
        'eway_bill_number' => '311098765432',
        'eway_expiry_date' => '03/09/2026',
        'transaction_type' => 'Regular',
        'transporter_doc_date' => '',
        'transporter_doc_number' => '',
        'transporter_vehicle_number' => '',
        'einvoice_ack_no' => '112010098765432',
        'taxable_amount' => 84000.00,
        'cgst' => 0.00,
        'sgst' => 0.00,
        'igst' => 15120.00,
        'discount1' => 0.00,
        'discount2' => 0.00,
        'total_discount' => 0.00,
        'cess' => 0.00,
        'tds' => 840.00,
        'tcs' => 0.00,
        'round_off' => -0.20,
        'additional_charges' => 0.00,
        'total_credit_note_value' => 98279.80,
        'terms_conditions' => '',
        'note' => '',
        'po_number' => '',
        'po_date' => '',
        'credit_period' => '',
        'valid_for' => '15 Days',
        'estimate_quotation_number' => '',
        'sale_order' => '',
        'rubber_dealer_license' => 'RD-1187-GJ',
        'rubber_dealer_expiry' => '15/11/2026',
        'bank_name' => 'ICICI Bank - Current A/c',
        'user' => 'Admin',
        'created_at' => '08/09/2026 11:20',
        'payment_status' => 'Partially Adjusted',
    ],
    [
        'id' => 3,
        'status' => 'Cancelled',
        'eway_recent' => false,
        'party_name' => 'Ramesh Bhai (Cash Customer)',
        'credit_note_number' => 'CN-2026-0075',
        'reference_invoice_number' => 'INV-2026-0075',
        'reference_invoice_date' => '20/08/2026',
        'gstin' => '',
        'dispatch_address' => '',
        'billing_address' => 'Ahmedabad, Gujarat',
        'shipping_address' => '',
        'shipping_gstin' => '',
        'pan_number' => '',
        'mobile_number' => '9123456780',
        'credit_note_date' => '20/08/2026',
        'eway_generate_date' => '',
        'eway_bill_number' => '',
        'eway_expiry_date' => '',
        'transaction_type' => 'Regular',
        'transporter_doc_date' => '',
        'transporter_doc_number' => '',
        'transporter_vehicle_number' => '',
        'einvoice_ack_no' => '',
        'taxable_amount' => 12500.00,
        'cgst' => 1125.00,
        'sgst' => 1125.00,
        'igst' => 0.00,
        'discount1' => 0.00,
        'discount2' => 0.00,
        'total_discount' => 0.00,
        'cess' => 0.00,
        'tds' => 0.00,
        'tcs' => 0.00,
        'round_off' => 0.00,
        'additional_charges' => 0.00,
        'total_credit_note_value' => 14750.00,
        'terms_conditions' => '',
        'note' => 'Customer requested cancellation',
        'po_number' => '',
        'po_date' => '',
        'credit_period' => '',
        'valid_for' => '',
        'estimate_quotation_number' => '',
        'sale_order' => '',
        'rubber_dealer_license' => '',
        'rubber_dealer_expiry' => '',
        'bank_name' => 'Cash In Hand',
        'user' => 'Admin',
        'created_at' => '20/08/2026 16:45',
        'payment_status' => 'Cancelled',
    ],
    [
        'id' => 4,
        'status' => 'Active',
        'eway_recent' => true,
        'party_name' => 'Shree Ganesh Traders',
        'credit_note_number' => 'CN-2026-0110',
        'reference_invoice_number' => 'INV-2026-0110',
        'reference_invoice_date' => '22/09/2026',
        'gstin' => '24AAACG1234F1Z5',
        'dispatch_address' => 'Plot 12, GIDC, Ahmedabad',
        'billing_address' => '12, Ring Road, Bapunagar, Ahmedabad - 380024',
        'shipping_address' => '78, New Cotton Market, Ahmedabad',
        'shipping_gstin' => '24AAACG1234F1Z5',
        'pan_number' => 'AAACG1234F',
        'mobile_number' => '9876543210',
        'credit_note_date' => '22/09/2026',
        'eway_generate_date' => '22/09/2026 09:15',
        'eway_bill_number' => '311055667788',
        'eway_expiry_date' => '24/09/2026',
        'transaction_type' => 'Regular',
        'transporter_doc_date' => '22/09/2026',
        'transporter_doc_number' => 'TRN-9021',
        'transporter_vehicle_number' => 'GJ01CD5678',
        'einvoice_ack_no' => '112010055667788',
        'taxable_amount' => 96200.00,
        'cgst' => 8658.00,
        'sgst' => 8658.00,
        'igst' => 0.00,
        'discount1' => 1200.00,
        'discount2' => 300.00,
        'total_discount' => 1500.00,
        'cess' => 0.00,
        'tds' => 0.00,
        'tcs' => 0.00,
        'round_off' => 0.00,
        'additional_charges' => 250.00,
        'total_credit_note_value' => 112266.00,
        'terms_conditions' => 'Payment due within 15 days',
        'note' => '',
        'po_number' => 'PO-2026-052',
        'po_date' => '18/09/2026',
        'credit_period' => '15',
        'valid_for' => '15 Days',
        'estimate_quotation_number' => '',
        'sale_order' => 'SO-2026-019',
        'rubber_dealer_license' => 'RD-2201-GJ',
        'rubber_dealer_expiry' => '31/03/2027',
        'bank_name' => 'HDFC Bank - Current A/c',
        'user' => 'Admin',
        'created_at' => '22/09/2026 09:05',
        'payment_status' => 'Unadjusted',
    ],
];

$partyPool = [
    'Shree Ganesh Traders', 'Patel Rubber Works', 'Bansal Industries', 'Mahalaxmi Enterprises',
    'Adani Rubber Corp', 'Sunrise Trading Co', 'Om Sai Traders', 'Krishna Rubber Mart',
    'Vishal Enterprises', 'Ambica Industries',
];
$cityPool = ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Gandhinagar'];
$statusCycle = ['Active', 'Active', 'Active', 'Active', 'Active', 'Active', 'Cancelled'];
$paymentCycle = ['Adjusted', 'Unadjusted', 'Partially Adjusted', 'Adjusted', 'Unadjusted'];

for ($i = 5; $i <= 30; $i++) {
    $party = $partyPool[$i % count($partyPool)];
    $city = $cityPool[$i % count($cityPool)];
    $hasGst = ($i % 5 !== 0);
    $hasEway = ($i % 3 !== 0);
    $ewayRecent = $hasEway && ($i % 2 === 0);
    $hasEinvoice = ($i % 4 !== 0);
    $status = $statusCycle[$i % count($statusCycle)];
    $payment = $status === 'Cancelled' ? 'Cancelled' : $paymentCycle[$i % count($paymentCycle)];
    $day = 1 + ($i % 27);
    $dateStr = sprintf('%02d/09/2026', $day);
    $expiryDay = $day + 2 > 30 ? 30 : $day + 2;
    $taxable = 20000 + (($i * 1732) % 90000);
    $cgstAmt = $hasGst ? round($taxable * 0.09, 2) : 0.00;
    $sgstAmt = $hasGst ? round($taxable * 0.09, 2) : 0.00;
    $igstAmt = $hasGst ? 0.00 : round($taxable * 0.18, 2);
    $discountAmt = ($i % 6 === 0) ? round($taxable * 0.02, 2) : 0.00;
    $roundOffAmt = round(((($i * 37) % 100) / 100) - 0.5, 2);
    $addCharges = ($i % 4 === 0) ? 300.00 : 0.00;
    $totalAmt = round($taxable + $cgstAmt + $sgstAmt + $igstAmt - $discountAmt + $roundOffAmt + $addCharges, 2);

    $invoices[] = [
        'id' => $i,
        'status' => $status,
        'eway_recent' => $ewayRecent,
        'party_name' => $party,
        'credit_note_number' => 'CN-2026-0' . (100 + $i),
        'reference_invoice_number' => 'INV-2026-0' . (100 + $i),
        'reference_invoice_date' => $dateStr,
        'gstin' => $hasGst ? ('24AAACG' . (1000 + $i) . 'F1Z' . (($i % 9) + 1)) : '',
        'dispatch_address' => 'Plot ' . $i . ', GIDC, ' . $city,
        'billing_address' => ($i * 3) . ', Ring Road, ' . $city,
        'shipping_address' => ($i % 2 === 0) ? 'Same as Billing' : (($i * 5) . ', New Market, ' . $city),
        'shipping_gstin' => $hasGst ? ('24AAACG' . (1000 + $i) . 'F1Z' . (($i % 9) + 1)) : '',
        'pan_number' => $hasGst ? ('AAACG' . (1000 + $i) . 'F') : '',
        'mobile_number' => '90000' . str_pad((string)$i, 5, '0', STR_PAD_LEFT),
        'credit_note_date' => $dateStr,
        'eway_generate_date' => $hasEway ? ($dateStr . ' 10:00') : '',
        'eway_bill_number' => $hasEway ? ('3110' . (100000 + ($i * 37))) : '',
        'eway_expiry_date' => $hasEway ? sprintf('%02d/09/2026', $expiryDay) : '',
        'transaction_type' => 'Regular',
        'transporter_doc_date' => $hasEway ? $dateStr : '',
        'transporter_doc_number' => $hasEway ? ('TRN-' . (9000 + $i)) : '',
        'transporter_vehicle_number' => $hasEway ? ('GJ01XY' . (1000 + $i)) : '',
        'einvoice_ack_no' => $hasEinvoice ? ('11201' . (100000 + ($i * 41))) : '',
        'taxable_amount' => $taxable,
        'cgst' => $cgstAmt,
        'sgst' => $sgstAmt,
        'igst' => $igstAmt,
        'discount1' => $discountAmt,
        'discount2' => 0.00,
        'total_discount' => $discountAmt,
        'cess' => 0.00,
        'tds' => 0.00,
        'tcs' => 0.00,
        'round_off' => $roundOffAmt,
        'additional_charges' => $addCharges,
        'total_credit_note_value' => $totalAmt,
        'terms_conditions' => ($i % 3 === 0) ? 'Payment due within 30 days' : '',
        'note' => '',
        'po_number' => ($i % 4 === 0) ? ('PO-2026-' . (200 + $i)) : '',
        'po_date' => ($i % 4 === 0) ? $dateStr : '',
        'credit_period' => ($i % 4 === 0) ? '30' : '',
        'valid_for' => '30 Days',
        'estimate_quotation_number' => '',
        'sale_order' => '',
        'rubber_dealer_license' => 'RD-' . (2000 + $i) . '-GJ',
        'rubber_dealer_expiry' => '31/03/2027',
        'bank_name' => ($i % 2 === 0) ? 'HDFC Bank - Current A/c' : 'ICICI Bank - Current A/c',
        'user' => 'Admin',
        'created_at' => $dateStr . ' 09:00',
        'payment_status' => $payment,
    ];
}

$columns = [
    'entries'                    => ['Sl. No.', 1, 0, 0],
    'status'                     => ['Status', 1, 0, 0],
    'party_name'                 => ['Party Name', 1, 1, 0],
    'reference_invoice_number'   => ['Against Invoice Number', 1, 1, 0],
    'reference_invoice_date'     => ['Against Invoice Date', 0, 1, 0],
    'credit_note_number'             => ['Credit Note Number', 1, 1, 0],
    'gstin'                      => ['GSTIN Number', 0, 1, 0],
    'dispatch_address'           => ['Dispatch Address', 0, 1, 0],
    'billing_address'            => ['Billing Address', 0, 1, 0],
    'shipping_address'           => ['Shipping Address', 0, 1, 0],
    'shipping_gstin'             => ['Shipping GSTIN', 0, 1, 0],
    'pan_number'                 => ['Pan Number', 0, 1, 0],
    'mobile_number'              => ['Mobile Number', 0, 1, 0],
    'credit_note_date'               => ['Credit Note Date', 1, 1, 0],
    'eway_generate_date'         => ['Eway Bill Generate Date', 0, 1, 0],
    'eway_bill_number'           => ['Eway Bill Number', 1, 1, 0],
    'eway_expiry_date'           => ['Eway Bill Expiry Date', 0, 1, 0],
    'transaction_type'           => ['Transaction Type', 0, 1, 0],
    'transporter_doc_date'       => ['Transporter Document Date', 0, 1, 0],
    'transporter_doc_number'     => ['Transporter Document Number', 0, 1, 0],
    'transporter_vehicle_number' => ['Transporter Vehicle Number', 0, 1, 0],
    'einvoice_ack_no'            => ['E-Invoice Ack No', 1, 1, 0],
    'taxable_amount'             => ['Taxable Amount', 1, 1, 1],
    'cgst'                       => ['CGST', 1, 1, 1],
    'sgst'                       => ['SGST', 1, 1, 1],
    'igst'                       => ['IGST', 1, 1, 1],
    'discount1'                  => ['Discount1', 0, 1, 1],
    'discount2'                  => ['Discount2', 0, 1, 1],
    'total_discount'             => ['Total Discount', 0, 1, 1],
    'cess'                       => ['CESS', 0, 1, 1],
    'tds'                        => ['TDS', 0, 1, 1],
    'tcs'                        => ['TCS', 0, 1, 1],
    'round_off'                  => ['Round Off', 0, 1, 1],
    'additional_charges'         => ['Additional Charges', 0, 1, 1],
    'total_credit_note_value'        => ['Total Credit Note Value', 1, 1, 1],
    'terms_conditions'           => ['Terms and Conditions', 0, 1, 0],
    'note'                       => ['Note', 0, 1, 0],
    'po_number'                  => ['PO Number', 0, 1, 0],
    'po_date'                    => ['PO Date', 0, 1, 0],
    'credit_period'              => ['Credit Period', 0, 1, 0],
    'valid_for'                  => ['Valid For (Days/Months)', 1, 1, 0],
    'estimate_quotation_number'  => ['Estimate / Quotation Number', 0, 1, 0],
    'sale_order'                 => ['Sale Order', 0, 1, 0],
    'rubber_dealer_license'      => ['Rubber Dealer License', 0, 1, 0],
    'rubber_dealer_expiry'       => ['Rubber Dealer Expiry', 0, 1, 0],
    'bank_name'                  => ['Bank Name', 0, 1, 0],
    'user'                       => ['User', 0, 1, 0],
    'created_at'                 => ['Created At', 0, 1, 0],
    'action'                     => ['Action', 1, 0, 0],
];

$parties = [];
foreach ($credit_notes as $inv) {
    if (!in_array($inv['party_name'], $parties)) $parties[] = $inv['party_name'];
}

$column_totals = [];
foreach ($columns as $key => $col) {
    if (!$col[3]) continue;
    $sum = 0.00;
    foreach ($credit_notes as $inv) {
        $sum += isset($inv[$key]) ? floatval($inv[$key]) : 0.00;
    }
    $column_totals[$key] = $sum;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Credit Note | HisabKitab</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/filepond/dist/filepond.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<style>
:root{--primary:#4f158c;--primary-dark:#3d1070;--primary-light:#f4f0fa;--orange:#d65907;--orange2:#f76600;--bg:#f5f8fa;--text:#181c32;--muted:#73757d;--border:#e4e6ef;--green:#018a17;--red:#cc0000;--white:#fff;--radius:8px;--fs:10px;}
*{box-sizing:border-box;margin:0;padding:0;}
html,body{height:100%;}
body{font-family:'Segoe UI',Roboto,Arial,sans-serif;font-size:var(--fs);background:var(--bg);color:var(--text);line-height:1.3;-webkit-font-smoothing:antialiased;}
a{text-decoration:none;color:inherit;}
button{font-family:inherit;cursor:pointer;}
ul{list-style:none;}

.app{display:flex;min-height:100vh;}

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
.icon-btn{width:32px;height:32px;border-radius:6px;border:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:13px;flex-shrink:0;}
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

.content{padding:12px 14px 30px;}

.modal-backdrop-custom{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1500;display:none;align-items:center;justify-content:center;padding:20px;}
.modal-backdrop-custom.show{display:flex;}
.modal-box{background:#fff;border-radius:8px;box-shadow:0 12px 40px rgba(0,0,0,.18);width:100%;max-width:400px;overflow:hidden;}
.modal-box.modal-md{max-width:480px;}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-bottom:1px solid var(--border);flex-shrink:0;}
.modal-head h5{font-size:13px;font-weight:700;color:var(--primary);}
.modal-head h5.danger{color:var(--red);}
.modal-close{background:transparent;border:none;color:var(--muted);font-size:15px;cursor:pointer;width:24px;height:24px;border-radius:5px;display:inline-flex;align-items:center;justify-content:center;}
.modal-close:hover{background:var(--bg);color:var(--text);}
.modal-body{padding:14px 16px;}
.modal-foot{display:flex;align-items:center;justify-content:flex-end;gap:6px;padding:12px 16px;border-top:1px solid var(--bg);background:#fafbfc;flex-shrink:0;}
.btn-modal-save{background:var(--primary);color:#fff;border:none;border-radius:6px;height:32px;padding:0 16px;font-size:11.5px;font-weight:700;cursor:pointer;}
.btn-modal-save:hover{background:var(--primary-dark);}
.btn-modal-cancel{background:#e4e6ef;color:var(--text);border:none;border-radius:6px;height:32px;padding:0 16px;font-size:11.5px;font-weight:600;cursor:pointer;}
.btn-modal-cancel:hover{background:#d4d6e3;}
.btn-modal-danger{background:var(--red);color:#fff;border:none;border-radius:6px;height:32px;padding:0 16px;font-size:11.5px;font-weight:700;cursor:pointer;}
.btn-modal-danger:hover{background:#a30000;}
.modal-del-msg{font-size:11.5px;color:var(--text);line-height:1.5;}
.modal-del-msg b{color:var(--primary);}

.export-cards{display:flex;gap:14px;justify-content:center;padding:8px 0 4px;}
.export-card{flex:1;border:1.5px solid var(--border);border-radius:10px;padding:22px 12px;text-align:center;cursor:pointer;transition:.15s;background:#fff;}
.export-card:hover{border-color:var(--primary);background:var(--primary-light);}
.export-card i{font-size:32px;margin-bottom:8px;display:block;}
.export-card.pdf i{color:#c8102e;}
.export-card.excel i{color:#1c8a4a;}
.export-card span{font-size:11.5px;font-weight:700;color:var(--text);}

.filepond-wrap{padding:6px 0;}

@media(max-width:900px){.qbtn-group{width:100%;order:5;overflow-x:auto;flex-wrap:nowrap;padding-bottom:2px;}.qbtn{flex-shrink:0;}}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);width:230px;}
  .sidebar.mobile-open{transform:translateX(0);}
  .main{margin-left:0 !important;}
  .mobile-toggle{display:flex;}
  .topbar{padding:8px 10px;}
  .page-title{font-size:14px;}
  .content{padding:10px;}
  .select-box select{min-width:60px;}
  .topbar-left{gap:8px;}
  .topbar-right{width:100%;justify-content:space-between;}
  .topbar-right-secondary{margin-left:auto;}
}
@media(max-width:480px){
  .company-select select{max-width:130px;font-size:11px;}
  .fy-select select{min-width:60px;font-size:11px;}
  .phone-text{display:none;}
  .phone-btn{padding:0 8px;}
  .dropdown-panel{right:-10px;min-width:200px;}
  .modal-box{max-width:100%;}
}
</style>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

:root{
  --primary:#473c97; --primary-dark:#3a3080; --primary-light:#f1effb;
  --bg:#f7f7fc; --text:#1f1d3d; --muted:#6c6f8a; --border:#e9e8f4;
  --green:#0f9d58; --red:#d93025; --radius:16px; --fs:14px;
  --soft-shadow:0 2px 14px rgba(71,60,151,.06);
}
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

.modal-backdrop-custom{background:rgba(31,29,61,.5);}
.modal-box{border-radius:18px;box-shadow:0 24px 60px rgba(31,29,61,.25);}
.modal-head{padding:18px 22px;}
.modal-head h5{font-size:17px;font-weight:700;color:var(--primary);}
.modal-close{width:32px;height:32px;border-radius:9px;font-size:16px;}
.modal-body{padding:20px 22px;}
.modal-foot{padding:16px 22px;gap:10px;background:#faf9fe;}
.btn-modal-save,.btn-modal-cancel,.btn-modal-danger{height:42px;border-radius:10px;padding:0 22px;font-size:14px;font-family:inherit;}
.btn-modal-cancel{background:#ecebf6;}
.modal-del-msg{font-size:14px;}

@media(max-width:768px){
  .main{margin-left:0 !important;}
  .sidebar{width:260px;}
  .topbar{padding:12px 14px;}
  .page-title{font-size:18px;}
  .content{padding:16px 14px 30px;}
}
@media print{.sidebar,.topbar{display:none !important;}.main{margin-left:0 !important;}}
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
.ctrl-help{display:none;margin-top:6px;}
@media(max-width:768px){
  #supportBtn,.topbar .support-btn,.topbar .phone-wrap{display:none !important;}
  .ctrl-help{display:block;}
}
</style>
<style>
.si{font-family:'Plus Jakarta Sans','Poppins','Segoe UI',Roboto,Arial,sans-serif;font-size:12px;color:#1b1f4f;
  --si-navy:#1b1f4f;--si-muted:#6e7399;--si-purple:#6a35c4;--si-soft:#efe8fc;--si-green:#0ea66b;--si-blue:#2b6be0;--si-red:#e0242f;--si-border:#e8e4f5;--si-shadow:0 3px 12px rgba(86,60,160,.07);}
.main{background:radial-gradient(900px 300px at 38% -80px,rgba(110,224,194,.4),transparent 70%),radial-gradient(600px 220px at 82% -60px,rgba(170,150,245,.16),transparent 70%),linear-gradient(180deg,#f2eefb 0%,#f7f5fc 45%,#f6f4fc 100%);min-height:100vh;}
.content.si{padding:10px 14px 18px;}
.si-head{display:flex;align-items:center;gap:10px;margin-bottom:8px;}
.si-head-ic{width:38px;height:38px;border-radius:50%;background:linear-gradient(145deg,#c4f2e3,#e9fbf4);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(14,166,107,.15);}
.si-head-ic i{font-size:16px;color:#13a870;}
.si-head h1{font-size:16px;font-weight:800;color:var(--si-navy);line-height:1.15;}
.si-head p{font-size:10px;font-weight:600;color:var(--si-muted);text-transform:uppercase;margin-top:2px;letter-spacing:.2px;}

.si-bar{display:flex;flex-wrap:wrap;align-items:center;gap:8px;background:rgba(255,255,255,.85);border:1px solid var(--si-border);border-radius:12px;padding:7px 8px;margin-bottom:8px;box-shadow:var(--si-shadow);}
.si-search{position:relative;flex:0 1 210px;min-width:150px;}
.si-search i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--si-navy);font-size:11px;}
.si-search input{width:100%;height:32px;border:1px solid var(--si-border);border-radius:9px;padding:0 10px 0 30px;font-size:12px;font-family:inherit;font-weight:500;background:#fff;color:var(--si-navy);}
.si-search input::placeholder{color:#8f93b3;}
.si-search input:focus{outline:none;border-color:var(--si-purple);box-shadow:0 0 0 3px rgba(106,53,196,.12);}
.si-sel{position:relative;}
.si-sel select{appearance:none;-webkit-appearance:none;height:32px;border:1px solid var(--si-border);border-radius:9px;padding:0 28px 0 11px;font-size:12px;font-weight:700;font-family:inherit;color:var(--si-navy);background:#fff;min-width:110px;max-width:160px;cursor:pointer;}
.si-sel select:focus{outline:none;border-color:var(--si-purple);}
.si-sel i{position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:9px;color:var(--si-navy);pointer-events:none;}
.si-rel{position:relative;}
.si-tp-btn{height:32px;border:1px solid var(--si-border);border-radius:9px;background:#fff;padding:0 10px;font-size:12px;font-weight:700;font-family:inherit;color:var(--si-navy);display:flex;align-items:center;gap:7px;white-space:nowrap;}
.si-tp-btn .fa-calendar{color:var(--si-purple);}
.si-tp-btn .fa-chevron-down{font-size:9px;}
.si-pop{position:absolute;top:38px;left:0;background:#fff;border:1px solid var(--si-border);border-radius:11px;box-shadow:0 12px 28px rgba(60,40,130,.18);min-width:190px;z-index:1300;display:none;padding:4px 0;}
.si-pop.show{display:block;}
.si-pop > a{display:block;padding:6px 14px;font-size:12px;font-weight:600;}
.si-pop > a:hover{background:var(--si-soft);color:var(--si-purple);}
.si-custom{padding:8px 12px;border-top:1px solid var(--si-border);display:none;}
.si-custom.show{display:block;}
.si-fg{position:relative;border:1px solid var(--si-border);border-radius:8px;padding:7px 9px 4px;background:#fff;margin-bottom:8px;}
.si-fg label{position:absolute;top:-7px;left:9px;background:#fff;padding:0 4px;font-size:10px;font-weight:700;color:var(--si-purple);}
.si-fg input{width:100%;height:18px;border:none;outline:none;font-size:12px;font-family:inherit;color:var(--si-navy);background:transparent;}
.si-apply{background:var(--si-purple);color:#fff;border:none;border-radius:8px;height:30px;font-size:12px;font-weight:700;width:100%;}
.si-cols-btn{height:32px;border:none;border-radius:9px;padding:0 12px;font-size:12px;font-weight:700;color:#fff;background:linear-gradient(135deg,#7a49d6,#5427a8);display:flex;align-items:center;gap:7px;box-shadow:0 5px 12px rgba(91,47,179,.28);}
.si-cols-btn:hover{filter:brightness(1.07);}
.si-colpanel{min-width:220px;max-height:300px;overflow-y:auto;}
.si-cv-title{font-size:10.5px;font-weight:800;color:var(--si-purple);padding:6px 12px;border-bottom:1px solid var(--si-border);text-transform:uppercase;letter-spacing:.3px;}
.si-cv-item{display:flex;align-items:center;gap:8px;padding:5px 12px;font-size:12px;font-weight:600;}
.si-cv-item:hover{background:var(--si-soft);}
.si-cv-item input{width:14px;height:14px;accent-color:var(--si-purple);cursor:pointer;}
.si-cv-item label{cursor:pointer;flex:1;}
.si-spacer{flex:1;}
.si-btn{height:32px;border:none;border-radius:9px;padding:0 13px;font-size:12px;font-weight:700;font-family:inherit;display:flex;align-items:center;gap:7px;white-space:nowrap;transition:.18s;}
.si-btn i{font-size:12px;}
.si-btn.add{background:linear-gradient(135deg,#12c68c,#0a9f68);color:#fff;box-shadow:0 5px 12px rgba(14,166,107,.28);}
.si-btn.imp{background:linear-gradient(135deg,#7442cf,#4e2399);color:#fff;box-shadow:0 5px 12px rgba(91,47,179,.28);}
.si-btn.exp{background:#fff;color:var(--si-navy);border:1px solid var(--si-border);}
.si-btn.add:hover,.si-btn.imp:hover{filter:brightness(1.07);}
.si-btn.exp:hover{border-color:var(--si-purple);color:var(--si-purple);}

.si-totals-wrap{margin-bottom:8px;}
.si-tot-toggle{display:none;}
.si-totals{display:grid;grid-template-columns:repeat(5,minmax(0,1fr)) minmax(0,1.1fr);margin-bottom:0;align-items:stretch;}
.si-tot{display:flex;align-items:center;gap:9px;padding:8px 12px;position:relative;min-width:0;}
.si-tot::after{content:"";position:absolute;right:0;top:15%;bottom:15%;width:1px;background:#cfc9e6;}
.si-tot.last::after,.si-tot.grand::after{display:none;}
.si-tot .ic{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;}
.si-tot small{display:block;font-size:11px;font-weight:700;white-space:nowrap;}
.si-tot b{display:block;font-size:13.5px;font-weight:800;color:var(--si-navy);margin-top:1px;white-space:nowrap;}
.si-tot.t1,.si-tot.t2,.si-tot.t5{background:linear-gradient(120deg,#e7faf2,#dff5ec);}
.si-tot.t3{background:linear-gradient(120deg,#eaf2ff,#e2edff);}
.si-tot.t4{background:linear-gradient(120deg,#f3ecff,#ece3fb);}
.si-tot.t1{border-radius:12px 0 0 12px;}
.si-tot.t5{border-radius:0 12px 12px 0;}
.si-tot.t1 .ic{background:#ddd0f7;color:var(--si-purple);}
.si-tot.t1 small{color:var(--si-navy);}
.si-tot.t2 .ic,.si-tot.t5 .ic{background:#bdeedb;color:#0b8f64;}
.si-tot.t2 small,.si-tot.t5 small{color:#0b8f64;}
.si-tot.t3 .ic{background:#cfe0fd;color:var(--si-blue);}
.si-tot.t3 small{color:var(--si-blue);}
.si-tot.t4 .ic{background:#dcd0f7;color:var(--si-purple);}
.si-tot.t4 small{color:var(--si-purple);}
.si-tot.grand{background:linear-gradient(120deg,#0a6a68,#0b8480);border-radius:12px;margin-left:8px;box-shadow:0 6px 14px rgba(11,122,117,.28);}
.si-tot.grand .ic{background:rgba(0,0,0,.22);color:#ffc83d;}
.si-tot.grand small{color:#fff;}
.si-tot.grand b{color:#fff;font-size:14.5px;}

.si-card{background:#fff;border-radius:12px;border:1px solid var(--si-border);box-shadow:var(--si-shadow);overflow:hidden;}
.si-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;}
.si-grid{width:100%;border-collapse:collapse;font-size:11px;}
.si-grid thead th{background:linear-gradient(180deg,#0d817c,#0a706c);color:#fff;text-align:left;padding:8px 8px;font-weight:700;font-size:11px;line-height:1.25;vertical-align:middle;white-space:nowrap;}
.si-grid thead th.sortable{cursor:pointer;user-select:none;}
.si-grid thead th .th-in{display:flex;align-items:center;justify-content:space-between;gap:6px;}
.si-grid thead th .th-in i{font-size:9px;opacity:.85;flex-shrink:0;}
.si-grid thead th[data-colkey="entries"]{text-align:center;width:36px;}
.si-grid thead th[data-colkey="action"]{text-align:center;}
.si-grid tbody td{padding:6px 8px;font-size:11px;font-weight:600;color:var(--si-navy);border-bottom:1px solid #eeebf8;vertical-align:middle;white-space:nowrap;background:#fff;}
.si-grid tbody tr:last-child td{border-bottom:none;}
.si-grid tbody tr:hover td{background:#f8f6fe;}
.si-grid td.entries-col{text-align:center;font-weight:700;}
.si-grid td.num{text-align:right;font-variant-numeric:tabular-nums;padding-right:10px;}
.si-grid td.party-col{white-space:normal;min-width:140px;max-width:190px;}
.si-party{display:flex;align-items:center;gap:7px;}
.si-chip{width:20px;height:20px;border-radius:6px;background:var(--si-soft);color:var(--si-purple);display:inline-flex;align-items:center;justify-content:center;font-size:9.5px;flex-shrink:0;}
.col-hidden{display:none !important;}
.si-grid td.action-col{text-align:center;}
.si-trash{background:transparent;border:none;color:var(--si-red);font-size:12px;width:24px;height:24px;border-radius:6px;}
.si-trash:hover{background:#fdeaea;}
.si-trash.off{opacity:.35;cursor:not-allowed;}
.si-trash.off:hover{background:transparent;}

.si-badge{display:inline-flex;align-items:center;gap:5px;padding:3px 8px;border-radius:10px;font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:.3px;border:none;}
.si-badge i{font-size:7px;transition:transform .15s;}
.si-badge.open i{transform:rotate(180deg);}
.si-badge.active{background:#ddf7e8;color:#0a9a52;}
.si-badge.cancel{background:#fde4e4;color:#e0242f;}
.si-ddwrap{position:relative;display:inline-block;}
.si-act{position:fixed;top:0;left:0;background:#fff;border:1px solid var(--si-border);border-radius:10px;box-shadow:0 12px 28px rgba(60,40,130,.2);min-width:184px;z-index:1400;display:none;overflow:hidden;padding:4px 0;}
.si-act.show{display:block;}
.si-act a{display:flex;align-items:center;gap:8px;padding:6px 12px;font-size:11.5px;font-weight:600;white-space:nowrap;}
.si-act a i{width:14px;text-align:center;color:var(--si-muted);}
.si-act a:hover{background:var(--si-soft);color:var(--si-purple);}
.si-act a:hover i{color:var(--si-purple);}
.si-act a.danger{color:var(--si-red);border-top:1px solid var(--si-border);margin-top:3px;padding-top:8px;}
.si-act a.danger i{color:var(--si-red);}
.si-act a.danger:hover{background:#fdeaea;}

.si-foot{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;background:rgba(255,255,255,.9);border:1px solid var(--si-border);border-radius:12px;padding:7px 12px;margin-top:8px;box-shadow:var(--si-shadow);}
.si-foot .info{font-size:12px;font-weight:700;color:var(--si-navy);}
.si-pages{display:flex;align-items:center;gap:5px;flex-wrap:wrap;}
.si-pages button{min-width:28px;height:28px;border:1px solid var(--si-border);background:#fff;border-radius:8px;font-size:11.5px;font-weight:700;font-family:inherit;color:var(--si-navy);display:flex;align-items:center;justify-content:center;}
.si-pages button:hover:not(:disabled):not(.active){border-color:var(--si-purple);color:var(--si-purple);}
.si-pages button.active{background:linear-gradient(135deg,#7a49d6,#5427a8);border-color:transparent;color:#fff;box-shadow:0 4px 10px rgba(91,47,179,.32);}
.si-pages button:disabled{color:#c3c5d8;cursor:not-allowed;}
.si-pages .dots{padding:0 3px;color:var(--si-muted);}

@media(max-width:1280px){
  .si-totals{grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;}
  .si-tot,.si-tot.t1,.si-tot.t5{border-radius:12px;}
  .si-tot::after{display:none;}
  .si-tot.grand{margin-left:0;}
}
@media(max-width:768px){
  .content.si{padding:10px 10px 100px;}
  .si-bar{padding:7px;}
  .si-search{flex:1 1 100%;}
  .si-spacer{display:none;}
  .si-tot-toggle{display:flex;align-items:center;justify-content:space-between;width:100%;height:36px;padding:0 8px 0 14px;border:1px solid var(--si-border);border-radius:12px;background:rgba(255,255,255,.92);font-family:inherit;font-size:12px;font-weight:800;color:var(--si-navy);box-shadow:var(--si-shadow);cursor:pointer;}
  .si-tot-toggle .pm{width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,#7a49d6,#5427a8);color:#fff;display:flex;align-items:center;justify-content:center;font-size:10px;box-shadow:0 4px 10px rgba(91,47,179,.3);}
  .si-totals-wrap .si-totals{display:none;margin-top:8px;}
  .si-totals-wrap.open .si-totals{display:grid;}
  .si-totals{grid-template-columns:repeat(2,minmax(0,1fr));}
  .si-tot.grand{grid-column:1/-1;}
}
@media(max-width:560px){
  .si-totals{grid-template-columns:1fr;}
  .si-btn{flex:1;justify-content:center;padding:0 10px;}
  .si-foot{justify-content:center;}
}
</style>
<style>
.si-foot .si-left{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.si-foot .si-left .lbl{font-size:12px;font-weight:700;color:var(--si-navy);}
.si-foot .si-left select{height:28px;border:1px solid var(--si-border);border-radius:8px;padding:0 8px;font-size:11.5px;font-weight:700;font-family:inherit;color:var(--si-navy);background:#fff;cursor:pointer;}
.si-foot .si-left select:focus{outline:none;border-color:var(--si-purple);}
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
      <div class="si-head-ic"><i class="fa-solid fa-file-circle-minus"></i></div>
      <div>
        <h1><?php echo htmlspecialchars($page_title); ?></h1>
        <p><?php echo htmlspecialchars($company_name); ?></p>
      </div>
    </div>

    <div class="si-bar">
      <div class="si-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="globalSearch" placeholder="Search Credit Note..." autocomplete="off">
      </div>
      <div class="si-sel">
        <select id="filterCreditStatus">
          <option value="">All Status</option>
          <option value="Adjusted">Adjusted</option>
          <option value="Unadjusted">Unadjusted</option>
          <option value="Partially Adjusted">Partially Adjusted</option>
          <option value="Cancelled">Cancelled</option>
        </select>
        <i class="fa-solid fa-chevron-down"></i>
      </div>
      <div class="si-sel">
        <select id="filterParty">
          <option value="">All Parties</option>
          <?php foreach ($parties as $pn): ?>
          <option value="<?php echo htmlspecialchars($pn); ?>"><?php echo htmlspecialchars($pn); ?></option>
          <?php endforeach; ?>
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
          <?php foreach ($columns as $key => $col):
            if (!$col[2]) continue;
          ?>
          <div class="si-cv-item">
            <input type="checkbox" id="cv-<?php echo $key; ?>" data-colkey="<?php echo $key; ?>" <?php echo $col[1] ? 'checked' : ''; ?>>
            <label for="cv-<?php echo $key; ?>"><?php echo htmlspecialchars($col[0]); ?></label>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="si-spacer"></div>
      <button type="button" class="si-btn add" id="openAddCreditNote">Add Credit Note <i class="fa-solid fa-plus"></i></button>
      <button type="button" class="si-btn imp" id="openExcelImportModal">Excel Import <i class="fa-solid fa-file-excel"></i></button>
      <button type="button" class="si-btn exp" id="openExportModal">Export <i class="fa-solid fa-download"></i></button>
    </div>

    <div class="si-totals-wrap" id="totalsWrap">
    <button type="button" class="si-tot-toggle" id="totalsToggle" aria-expanded="false" aria-controls="totalsBody" aria-label="Toggle totals"><span>Totals</span><span class="pm"><i class="fa-solid fa-plus" id="totalsToggleIcon"></i></span></button>
    <div class="si-totals" id="totalsBody">
      <div class="si-tot t1"><div class="ic"><i class="fa-solid fa-calculator"></i></div><div><small>Total Taxable Amount</small><b id="totTaxable">&#8377; 0.00</b></div></div>
      <div class="si-tot t2"><div class="ic"><i class="fa-solid fa-scale-balanced"></i></div><div><small>Total CGST</small><b id="totCgst">&#8377; 0.00</b></div></div>
      <div class="si-tot t3"><div class="ic"><i class="fa-solid fa-scale-balanced"></i></div><div><small>Total SGST</small><b id="totSgst">&#8377; 0.00</b></div></div>
      <div class="si-tot t4"><div class="ic"><i class="fa-solid fa-scale-balanced"></i></div><div><small>Total IGST</small><b id="totIgst">&#8377; 0.00</b></div></div>
      <div class="si-tot t5 last"><div class="ic"><i class="fa-solid fa-tag"></i></div><div><small>Total Discount</small><b id="totDiscount">&#8377; 0.00</b></div></div>
      <div class="si-tot grand"><div class="ic"><i class="fa-solid fa-trophy"></i></div><div><small>Grand Total</small><b id="totGrand">&#8377; 0.00</b></div></div>
    </div>
    </div>

    <div class="si-card">
      <div class="si-scroll">
        <table class="si-grid" id="creditNoteTable">
          <thead>
            <tr>
              <?php foreach ($columns as $key => $col):
                $sortable = !in_array($key, ['entries', 'status', 'action']);
              ?>
              <th data-colkey="<?php echo $key; ?>" data-numeric="<?php echo $col[3]; ?>" class="<?php echo ($col[1] ? '' : 'col-hidden') . ($sortable ? ' sortable' : ''); ?>">
                <div class="th-in">
                  <span><?php echo htmlspecialchars($col[0]); ?></span>
                  <?php if ($sortable): ?><i class="fa-solid fa-sort"></i><?php endif; ?>
                </div>
              </th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($invoices as $idx => $inv): ?>
            <tr data-id="<?php echo $inv['id']; ?>" data-status="<?php echo htmlspecialchars($inv['status']); ?>" data-eway-recent="<?php echo $inv['eway_recent'] ? '1' : '0'; ?>" data-has-eway="<?php echo $inv['eway_bill_number'] ? '1' : '0'; ?>" data-has-einvoice="<?php echo $inv['einvoice_ack_no'] ? '1' : '0'; ?>" data-credit-status="<?php echo htmlspecialchars($inv['payment_status']); ?>">
              <?php foreach ($columns as $key => $col):
                $hidden = $col[1] ? '' : ' col-hidden';
                if ($key === 'entries'): ?>
              <td data-colkey="entries" class="entries-col<?php echo $hidden; ?>"><?php echo $idx + 1; ?></td>
              <?php elseif ($key === 'status'): ?>
              <td data-colkey="status" class="<?php echo trim($hidden); ?>">
                <div class="si-ddwrap">
                  <button type="button" class="si-badge <?php echo $inv['status'] === 'Active' ? 'active' : 'cancel'; ?>" data-status-toggle><span><?php echo htmlspecialchars($inv['status']); ?></span> <i class="fa-solid fa-chevron-down"></i></button>
                  <div class="si-act"></div>
                </div>
              </td>
              <?php elseif ($key === 'party_name'): ?>
              <td data-colkey="party_name" class="party-col<?php echo $hidden; ?>"><div class="si-party"><span class="si-chip"><i class="fa-solid fa-file-circle-minus"></i></span><span><?php echo htmlspecialchars($inv['party_name']); ?></span></div></td>
              <?php elseif ($key === 'action'): ?>
              <td data-colkey="action" class="action-col<?php echo $hidden; ?>"><button type="button" class="si-trash<?php echo $inv['status'] === 'Active' ? '' : ' off'; ?>" data-trash title="Cancel credit note" aria-label="Cancel credit note"><i class="fa-solid fa-trash-can"></i></button></td>
              <?php elseif ($col[3]): ?>
              <td data-colkey="<?php echo $key; ?>" class="num<?php echo $hidden; ?>"><?php echo inr(isset($inv[$key]) ? $inv[$key] : 0); ?></td>
              <?php else: ?>
              <td data-colkey="<?php echo $key; ?>" class="<?php echo trim($hidden); ?>"><?php echo htmlspecialchars(isset($inv[$key]) && $inv[$key] !== '' ? $inv[$key] : '-'); ?></td>
              <?php endif;
              endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="si-foot">
      <div class="si-left">
        <span class="lbl">Show</span>
        <select id="pageSizeSelect">
          <option value="25" selected>25</option>
          <option value="50">50</option>
          <option value="100">100</option>
          <option value="150">150</option>
        </select>
        <div class="info" id="entriesInfo">Showing 0 to 0 of 0 entries</div>
      </div>
      <div class="si-pages" id="paginationControls"></div>
    </div>

  </div>
</div>
</div>

<div class="modal-backdrop-custom" id="exportModal">
  <div class="modal-box modal-md">
    <div class="modal-head">
      <h5>Export Credit Notes</h5>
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
      <h5>Import Credit Notes</h5>
      <button type="button" class="modal-close" data-close="excelImportModal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="filepond-wrap">
        <input type="file" class="filepond" id="excelImportFile" name="excel_file" accept=".xlsx,.xls,.csv">
      </div>
    </div>
    <div class="modal-foot">
      <button type="button" class="btn-modal-save" id="excelImportSave">Import</button>
      <button type="button" class="btn-modal-cancel" data-close="excelImportModal">Cancel</button>
    </div>
  </div>
</div>

<div class="modal-backdrop-custom" id="cancelCreditNoteModal">
  <div class="modal-box">
    <div class="modal-head">
      <h5 class="danger">Cancel Credit Note</h5>
      <button type="button" class="modal-close" data-close="cancelCreditNoteModal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <p class="modal-del-msg">Are you sure you want to cancel credit note <b id="cancelCreditNoteName">this credit note</b>? This action cannot be undone.</p>
    </div>
    <div class="modal-foot">
      <button type="button" class="btn-modal-danger" id="cancelCreditNoteConfirm">Cancel Credit Note</button>
      <button type="button" class="btn-modal-cancel" data-close="cancelCreditNoteModal">Close</button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/filepond/dist/filepond.min.js"></script>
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
    closeAllModals();
  });
}

function $(id){ return document.getElementById(id); }

function closeAllFloatingPanels(){
  document.querySelectorAll('.dropdown-panel.show, .si-pop.show, .si-act.show').forEach(function(p){ p.classList.remove('show'); });
  document.querySelectorAll('.si-badge.open').forEach(function(b){ b.classList.remove('open'); });
}

function toggleDropdown(btnId, panelId){
  var btn = $(btnId), panel = $(panelId);
  if (!btn || !panel) return;
  btn.addEventListener('click', function(e){
    e.stopPropagation();
    var wasOpen = panel.classList.contains('show');
    closeAllFloatingPanels();
    panel.classList.toggle('show', !wasOpen);
  });
  panel.addEventListener('click', function(e){ e.stopPropagation(); });
}
toggleDropdown('notifBtn','notifPanel');
toggleDropdown('phoneBtn','phonePanel');
toggleDropdown('profileBtn','profilePanel');
toggleDropdown('colVisBtn','colVisPanel');
toggleDropdown('tpBtn','tpPanel');

document.addEventListener('click', closeAllFloatingPanels);
document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeAllFloatingPanels(); });
window.addEventListener('scroll', function(e){
  if (e.target && e.target.closest && e.target.closest('.si-pop')) return;
  closeAllFloatingPanels();
}, true);
window.addEventListener('resize', closeAllFloatingPanels);

var PAGE_SIZE = parseInt(document.getElementById('pageSizeSelect').value, 10) || 25;
var COL_STORAGE_KEY = 'creditNoteColumnVisibility';
var currentPage = 1;
var pendingCancelRow = null;

function applyColumnVisibility(){
  document.querySelectorAll('#colVisPanel input[type="checkbox"]').forEach(function(chk){
    var key = chk.getAttribute('data-colkey');
    document.querySelectorAll('#creditNoteTable [data-colkey="' + key + '"]').forEach(function(cell){
      cell.classList.toggle('col-hidden', !chk.checked);
    });
  });
}
function saveColumnVisibility(){
  var state = {};
  document.querySelectorAll('#colVisPanel input[type="checkbox"]').forEach(function(chk){
    state[chk.getAttribute('data-colkey')] = chk.checked;
  });
  try { localStorage.setItem(COL_STORAGE_KEY, JSON.stringify(state)); } catch(e) {}
}
function loadColumnVisibility(){
  var raw = null;
  try { raw = localStorage.getItem(COL_STORAGE_KEY); } catch(e) {}
  if (!raw) return;
  try {
    var state = JSON.parse(raw);
    document.querySelectorAll('#colVisPanel input[type="checkbox"]').forEach(function(chk){
      var key = chk.getAttribute('data-colkey');
      if (Object.prototype.hasOwnProperty.call(state, key)) chk.checked = state[key];
    });
  } catch(e) {}
}
loadColumnVisibility();
applyColumnVisibility();

document.querySelectorAll('#colVisPanel input[type="checkbox"]').forEach(function(chk){
  chk.addEventListener('click', function(e){ e.stopPropagation(); });
  chk.addEventListener('change', function(){
    applyColumnVisibility();
    saveColumnVisibility();
  });
});
document.querySelectorAll('#colVisPanel label').forEach(function(l){
  l.addEventListener('click', function(e){ e.stopPropagation(); });
});

function openModal(id){ var m = $(id); if (m) m.classList.add('show'); }
function closeModal(id){ var m = $(id); if (m) m.classList.remove('show'); }
function closeAllModals(){ closeModal('exportModal'); closeModal('excelImportModal'); closeModal('cancelCreditNoteModal'); }

document.querySelectorAll('[data-close]').forEach(function(btn){
  btn.addEventListener('click', function(){ closeModal(btn.getAttribute('data-close')); });
});
document.querySelectorAll('.modal-backdrop-custom').forEach(function(m){
  m.addEventListener('click', function(e){ if (e.target === m) closeModal(m.id); });
});

$('openAddCreditNote').addEventListener('click', function(){ location.href = 'sales_credit_note_create.php'; });
$('openExcelImportModal').addEventListener('click', function(){ openModal('excelImportModal'); });
$('excelImportSave').addEventListener('click', function(){ closeModal('excelImportModal'); });
$('openExportModal').addEventListener('click', function(){ openModal('exportModal'); });
$('exportPdfCard').addEventListener('click', function(){ closeModal('exportModal'); location.href = 'credit-note-export.php?format=pdf'; });
$('exportExcelCard').addEventListener('click', function(){ closeModal('exportModal'); location.href = 'credit-note-export.php?format=excel'; });

if (window.FilePond) { FilePond.parse(document.body); }

document.querySelectorAll('.tp-option').forEach(function(opt){
  opt.addEventListener('click', function(e){
    e.preventDefault();
    var val = opt.getAttribute('data-range');
    if (val === 'custom') { $('tpCustomRange').classList.add('show'); return; }
    $('tpLabel').textContent = opt.textContent;
    $('tpCustomRange').classList.remove('show');
    $('tpPanel').classList.remove('show');
  });
});
$('tpApplyBtn').addEventListener('click', function(){
  var from = $('tpFrom').value, to = $('tpTo').value;
  if (from && to) $('tpLabel').textContent = from + ' - ' + to;
  $('tpCustomRange').classList.remove('show');
  $('tpPanel').classList.remove('show');
});

var actionLabels = {
  view_credit_note: {label:'View Credit Note', icon:'fa-eye'},
  download_credit_note: {label:'Download Credit Note', icon:'fa-download'},
  edit_credit_note: {label:'Edit Credit Note', icon:'fa-pen'},
  view_eway: {label:'View E-Way Bill', icon:'fa-file-lines'},
  download_eway: {label:'Download E-Way Bill', icon:'fa-cloud-arrow-down'},
  view_einvoice: {label:'View E-Invoice', icon:'fa-file-invoice'},
  download_einvoice: {label:'Download E-Invoice', icon:'fa-file-arrow-down'},
  send_email: {label:'Send Email', icon:'fa-envelope'},
  cancel_credit_note: {label:'Cancel Credit Note', icon:'fa-ban', danger:true}
};

function buildActionKeys(row){
  var status = row.getAttribute('data-status');
  var ewayRecent = row.getAttribute('data-eway-recent') === '1';
  var hasEway = row.getAttribute('data-has-eway') === '1';
  var hasEinvoice = row.getAttribute('data-has-einvoice') === '1';
  var keys = ['view_credit_note', 'download_credit_note'];
  if (!hasEway || !hasEinvoice) keys.push('edit_credit_note');
  if (hasEway) { keys.push('view_eway'); keys.push('download_eway'); }
  if (hasEinvoice) { keys.push('view_einvoice'); keys.push('download_einvoice'); }
  keys.push('send_email');
  if (status === 'Active' && ewayRecent) keys.push('cancel_credit_note');
  return keys;
}
function askCancel(row){
  var cell = row.querySelector('[data-colkey="credit_note_number"]');
  $('cancelCreditNoteName').textContent = cell ? cell.textContent.trim() : 'this credit note';
  pendingCancelRow = row;
  openModal('cancelCreditNoteModal');
}

function handleActionClick(key, row){
  var id = row.getAttribute('data-id');
  var routes = {
    view_credit_note: 'credit_note_view.php?id=',
    download_credit_note: 'credit-note-download.php?id=',
    edit_credit_note: 'credit_note_edit.php?id=',
    view_eway: 'credit-note-eway-view.php?id=',
    download_eway: 'credit-note-eway-download.php?id=',
    view_einvoice: 'credit-note-einvoice-view.php?id=',
    download_einvoice: 'credit-note-einvoice-download.php?id=',
    send_email: 'credit-note-email.php?id='
  };
  if (routes[key]) { location.href = routes[key] + id; return; }
  if (key === 'cancel_credit_note') askCancel(row);
}

function populateActionMenu(panel, row){
  var html = '';
  buildActionKeys(row).forEach(function(key){
    var item = actionLabels[key];
    if (!item) {
      console.warn('Missing actionLabels key:', key);
      return;
    }
    html += '<a href="#" data-action-key="' + key + '"' +
      (item.danger ? ' class="danger"' : '') +
      '><i class="fa-solid ' + item.icon + '"></i> ' +
      item.label + '</a>';
  });
  panel.innerHTML = html;
  panel.querySelectorAll('a').forEach(function(a){
    a.addEventListener('click', function(e){
      e.preventDefault();
      e.stopPropagation();
      panel.classList.remove('show');
      var badge = panel.parentElement.querySelector('.si-badge');
      if (badge) badge.classList.remove('open');
      handleActionClick(a.getAttribute('data-action-key'), row);
    });
  });
}

function positionActionPanel(panel, btn){
  var rect = btn.getBoundingClientRect();
  var pr = panel.getBoundingClientRect();
  var width = pr.width || 184, height = pr.height || 0;
  var left = rect.left;
  if (left + width > window.innerWidth - 8) left = Math.max(8, window.innerWidth - width - 8);
  var top = rect.bottom + 4;
  if (top + height > window.innerHeight - 8) top = Math.max(8, rect.top - height - 4);
  panel.style.top = top + 'px';
  panel.style.left = left + 'px';
}

document.querySelectorAll('.si-ddwrap').forEach(function(wrap){
  var toggleBtn = wrap.querySelector('[data-status-toggle]');
  var panel = wrap.querySelector('.si-act');
  toggleBtn.addEventListener('click', function(e){
    e.stopPropagation();
    var row = wrap.closest('tr');
    var isOpen = panel.classList.contains('show');
    closeAllFloatingPanels();
    if (!isOpen) {
      populateActionMenu(panel, row);
      panel.classList.add('show');
      toggleBtn.classList.add('open');
      positionActionPanel(panel, toggleBtn);
    }
  });
  panel.addEventListener('click', function(e){ e.stopPropagation(); });
});

document.querySelectorAll('[data-trash]').forEach(function(btn){
  btn.addEventListener('click', function(e){
    e.stopPropagation();
    var row = btn.closest('tr');
    if (row.getAttribute('data-status') !== 'Active') return;
    askCancel(row);
  });
});

$('cancelCreditNoteConfirm').addEventListener('click', function(){
  if (pendingCancelRow) {
    pendingCancelRow.setAttribute('data-status', 'Cancelled');
    pendingCancelRow.setAttribute('data-credit-status', 'Cancelled');
    var badge = pendingCancelRow.querySelector('.si-badge');
    if (badge) {
      badge.querySelector('span').textContent = 'Cancelled';
      badge.classList.remove('active');
      badge.classList.add('cancel');
    }
    var trash = pendingCancelRow.querySelector('[data-trash]');
    if (trash) trash.classList.add('off');
    pendingCancelRow = null;
  }
  closeModal('cancelCreditNoteModal');
  renderTable();
});

document.querySelectorAll('#creditNoteTable thead th.sortable').forEach(function(th){
  th.addEventListener('click', function(){
    var key = th.getAttribute('data-colkey');
    var numeric = th.getAttribute('data-numeric') === '1';
    var dir = th.getAttribute('data-dir') === 'asc' ? 'desc' : 'asc';
    document.querySelectorAll('#creditNoteTable thead th.sortable').forEach(function(h){
      h.removeAttribute('data-dir');
      var ic = h.querySelector('i');
      if (ic) ic.className = 'fa-solid fa-sort';
    });
    th.setAttribute('data-dir', dir);
    var icon = th.querySelector('i');
    if (icon) icon.className = dir === 'asc' ? 'fa-solid fa-sort-up' : 'fa-solid fa-sort-down';
    var tbody = document.querySelector('#creditNoteTable tbody');
    var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
    rows.sort(function(a, b){
      var av = a.querySelector('[data-colkey="' + key + '"]').textContent.trim();
      var bv = b.querySelector('[data-colkey="' + key + '"]').textContent.trim();
      if (numeric) {
        var an = parseFloat(av.replace(/[^0-9.\-]/g, '')) || 0;
        var bn = parseFloat(bv.replace(/[^0-9.\-]/g, '')) || 0;
        return dir === 'asc' ? an - bn : bn - an;
      }
      return dir === 'asc' ? av.localeCompare(bv) : bv.localeCompare(av);
    });
    rows.forEach(function(r){ tbody.appendChild(r); });
    currentPage = 1;
    renderTable();
  });
});

function getFilteredRows(){
  var rows = Array.prototype.slice.call(document.querySelectorAll('#creditNoteTable tbody tr'));
  var q = $('globalSearch').value.toLowerCase();
  var party = $('filterParty').value;
  var status = $('filterCreditStatus').value;
  return rows.filter(function(row){
    if (party) {
      var pc = row.querySelector('[data-colkey="party_name"]');
      if (!pc || pc.textContent.trim() !== party) return false;
    }
    if (status && row.getAttribute('data-credit-status') !== status) return false;
    if (q && row.textContent.toLowerCase().indexOf(q) === -1) return false;
    return true;
  });
}

function pageList(current, total){
  var pages = [];
  if (total <= 5) {
    for (var i = 1; i <= total; i++) pages.push(i);
    return pages;
  }
  pages.push(1);
  if (current > 3) pages.push('...');
  for (var j = Math.max(2, current - 1); j <= Math.min(total - 1, current + 1); j++) pages.push(j);
  if (current < total - 2) pages.push('...');
  pages.push(total);
  return pages;
}

function navBtn(html, disabled, handler){
  var b = document.createElement('button');
  b.type = 'button';
  b.innerHTML = html;
  b.disabled = disabled;
  b.addEventListener('click', handler);
  return b;
}

function renderPagination(totalPages){
  var wrap = $('paginationControls');
  wrap.innerHTML = '';
  wrap.appendChild(navBtn('<i class="fa-solid fa-angles-left"></i>', currentPage <= 1, function(){ currentPage = 1; renderTable(); }));
  wrap.appendChild(navBtn('<i class="fa-solid fa-angle-left"></i>', currentPage <= 1, function(){ currentPage--; renderTable(); }));
  pageList(currentPage, totalPages).forEach(function(p){
    if (p === '...') {
      var s = document.createElement('span');
      s.className = 'dots';
      s.textContent = '...';
      wrap.appendChild(s);
      return;
    }
    var b = navBtn(String(p), false, function(){ currentPage = p; renderTable(); });
    if (p === currentPage) b.classList.add('active');
    wrap.appendChild(b);
  });
  wrap.appendChild(navBtn('<i class="fa-solid fa-angle-right"></i>', currentPage >= totalPages, function(){ currentPage++; renderTable(); }));
  wrap.appendChild(navBtn('<i class="fa-solid fa-angles-right"></i>', currentPage >= totalPages, function(){ currentPage = totalPages; renderTable(); }));
}

function money(n){
  return '\u20B9 ' + n.toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2});
}
function cellNum(row, key){
  var c = row.querySelector('[data-colkey="' + key + '"]');
  return c ? (parseFloat(c.textContent.replace(/[^0-9.\-]/g, '')) || 0) : 0;
}

function updateTotals(rows){
  var t = {taxable_amount:0, cgst:0, sgst:0, igst:0, total_discount:0, total_credit_note_value:0};
  rows.forEach(function(r){
    if (r.getAttribute('data-status') !== 'Active') return;
    Object.keys(t).forEach(function(k){ t[k] += cellNum(r, k); });
  });
  $('totTaxable').textContent = money(t.taxable_amount);
  $('totCgst').textContent = money(t.cgst);
  $('totSgst').textContent = money(t.sgst);
  $('totIgst').textContent = money(t.igst);
  $('totDiscount').textContent = money(t.total_discount);
  $('totGrand').textContent = money(t.total_credit_note_value);
}

function renderTable(){
  var all = Array.prototype.slice.call(document.querySelectorAll('#creditNoteTable tbody tr'));
  var filtered = getFilteredRows();
  var total = filtered.length;
  var totalPages = Math.max(1, Math.ceil(total / PAGE_SIZE));
  if (currentPage > totalPages) currentPage = totalPages;
  if (currentPage < 1) currentPage = 1;
  var start = (currentPage - 1) * PAGE_SIZE;
  var end = Math.min(start + PAGE_SIZE, total);
  all.forEach(function(r){ r.style.display = 'none'; });
  filtered.slice(start, end).forEach(function(r){ r.style.display = ''; });
  $('entriesInfo').textContent = total === 0 ? 'Showing 0 of 0 entries' : 'Showing ' + (start + 1) + ' to ' + end + ' of ' + total + ' entries';
  renderPagination(totalPages);
  updateTotals(filtered);
}

$('globalSearch').addEventListener('keyup', function(){ currentPage = 1; renderTable(); });
$('filterParty').addEventListener('change', function(){ currentPage = 1; renderTable(); });
$('filterCreditStatus').addEventListener('change', function(){ currentPage = 1; renderTable(); });

$('totalsToggle').addEventListener('click', function(e){
  e.stopPropagation();
  var wrap = $('totalsWrap');
  var open = !wrap.classList.contains('open');
  wrap.classList.toggle('open', open);
  $('totalsToggle').setAttribute('aria-expanded', open ? 'true' : 'false');
  $('totalsToggleIcon').className = open ? 'fa-solid fa-minus' : 'fa-solid fa-plus';
});

$('pageSizeSelect').addEventListener('change', function(){ PAGE_SIZE = parseInt(this.value, 10) || 25; currentPage = 1; renderTable(); });

renderTable();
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
<nav class="bnav" aria-label="Quick navigation">
  <a href="dashboard.php"><i class="fa-solid fa-house"></i>Home</a>
  <a href="sales_invoice.php"><i class="fa-solid fa-receipt"></i>Sales</a>
  <button type="button" class="fab" id="bnFab" aria-label="Quick add"><span class="circle"><i class="fa-solid fa-plus"></i></span></button>
  <a href="reports.php"><i class="fa-solid fa-chart-column"></i>Reports</a>
  <button type="button" id="bnMenu"><i class="fa-solid fa-bars"></i>Menu</button>
</nav>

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
