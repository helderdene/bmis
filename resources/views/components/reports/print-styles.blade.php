<style>
/* Philippine Government Official Report Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

@page {
    size: A4;
    margin: 0.5in;
    font-family: "Times New Roman", serif;
    @bottom-center {
        content: "Page " counter(page) " of " counter(pages);
        font-size: 10px;
        color: #666;
    }
}

body {
    font-family: "Times New Roman", serif;
    font-size: 11pt;
    line-height: 1.3;
    color: #000;
    background: white;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}

/* Government Header */
.gov-header {
    display: table;
    width: 100%;
    margin-bottom: 30px;
    page-break-inside: avoid;
}

.gov-header-content {
    display: table-cell;
    vertical-align: middle;
    text-align: center;
    position: relative;
}

.gov-logo {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 60px;
    height: 60px;
}

.gov-title {
    font-size: 14pt;
    font-weight: bold;
    color: #0B1426;
    margin-bottom: 2px;
    text-transform: uppercase;
}

.gov-subtitle {
    font-size: 12pt;
    color: #0B1426;
    margin-bottom: 2px;
}

.gov-department {
    font-size: 11pt;
    color: #0B1426;
    margin-bottom: 15px;
}

.report-title {
    font-size: 16pt;
    font-weight: bold;
    color: #C41E3A;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-top: 3px solid #0038A8;
    border-bottom: 3px solid #FCD116;
    padding: 10px 0;
    margin: 20px 0;
}

/* Government Footer */
.gov-footer {
    position: fixed;
    bottom: 0.3in;
    left: 0.5in;
    right: 0.5in;
    border-top: 2px solid #0038A8;
    padding-top: 10px;
    font-size: 9pt;
    color: #666;
    text-align: center;
    page-break-inside: avoid;
}

.gov-footer .classification {
    font-weight: bold;
    color: #C41E3A;
    margin-bottom: 5px;
}

/* Report Metadata */
.report-meta {
    display: table;
    width: 100%;
    margin-bottom: 25px;
    font-size: 10pt;
    border: 1px solid #ddd;
    page-break-inside: avoid;
}

.report-meta-row {
    display: table-row;
}

.report-meta-label {
    display: table-cell;
    background: #f8f9fa;
    padding: 8px 12px;
    font-weight: bold;
    border-bottom: 1px solid #ddd;
    width: 25%;
}

.report-meta-value {
    display: table-cell;
    padding: 8px 12px;
    border-bottom: 1px solid #ddd;
    border-left: 1px solid #ddd;
}

/* Data Tables */
.data-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 10pt;
}

.data-table th {
    background: linear-gradient(to bottom, #0038A8, #002d7a);
    color: white;
    font-weight: bold;
    padding: 12px 8px;
    text-align: center;
    border: 1px solid #002d7a;
    font-size: 10pt;
}

.data-table td {
    padding: 8px;
    border: 1px solid #ddd;
    text-align: center;
    vertical-align: middle;
}

.data-table tbody tr:nth-child(even) {
    background: #f8f9fa;
}

.data-table tbody tr:hover {
    background: #e8f4f8;
}

/* Statistics Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin: 20px 0;
    page-break-inside: avoid;
}

.stat-card {
    border: 2px solid #0038A8;
    border-radius: 5px;
    padding: 15px;
    text-align: center;
    background: #f8f9fa;
}

.stat-number {
    font-size: 24pt;
    font-weight: bold;
    color: #C41E3A;
    display: block;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 9pt;
    color: #0B1426;
    font-weight: bold;
    text-transform: uppercase;
}

/* Charts and Graphics */
.chart-container {
    margin: 25px 0;
    text-align: center;
    page-break-inside: avoid;
}

.chart-title {
    font-size: 12pt;
    font-weight: bold;
    color: #0B1426;
    margin-bottom: 15px;
    text-transform: uppercase;
}

/* Signatures Section */
.signatures {
    margin-top: 50px;
    page-break-inside: avoid;
}

.signature-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-top: 30px;
}

.signature-block {
    text-align: center;
    border-top: 1px solid #000;
    padding-top: 10px;
}

.signature-name {
    font-weight: bold;
    font-size: 11pt;
    margin-bottom: 2px;
}

.signature-title {
    font-size: 10pt;
    color: #666;
    font-style: italic;
}

/* Watermark */
.watermark {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-45deg);
    font-size: 72pt;
    color: rgba(196, 30, 58, 0.1);
    font-weight: bold;
    z-index: -1;
    pointer-events: none;
    user-select: none;
}

/* Official Seal */
.official-seal {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 80px;
    height: 80px;
    opacity: 0.8;
}

/* Break Control */
.page-break {
    page-break-before: always;
}

.no-break {
    page-break-inside: avoid;
}

/* Security Features */
.security-line {
    border-top: 2px solid #C41E3A;
    margin: 20px 0;
    position: relative;
}

.security-line::before {
    content: "OFFICIAL GOVERNMENT DOCUMENT";
    position: absolute;
    top: -8px;
    left: 50%;
    transform: translateX(-50%);
    background: white;
    padding: 0 15px;
    font-size: 8pt;
    color: #C41E3A;
    font-weight: bold;
}

/* Print-specific adjustments */
@media print {
    body {
        margin: 0;
        padding: 0;
    }
    
    .no-print {
        display: none !important;
    }
    
    .print-only {
        display: block !important;
    }
    
    .data-table {
        font-size: 9pt;
    }
    
    .data-table th,
    .data-table td {
        padding: 6px 4px;
    }
    
    .stat-number {
        font-size: 20pt;
    }
}

/* Color Scheme (Philippine Flag Colors) */
.primary-blue { color: #0038A8; }
.primary-red { color: #C41E3A; }
.primary-yellow { color: #FCD116; }
.primary-white { color: #FFFFFF; }
.text-dark { color: #0B1426; }

.bg-primary-blue { background-color: #0038A8; }
.bg-primary-red { background-color: #C41E3A; }
.bg-primary-yellow { background-color: #FCD116; }
.bg-light-gray { background-color: #f8f9fa; }

/* Accessibility */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
</style>
