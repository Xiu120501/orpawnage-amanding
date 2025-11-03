<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vaccination Card</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
            width: 283mm;
            min-height: 100%;
        }
        .page {
            page-break-after: always;
            page-break-inside: avoid;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .page:last-child {
            page-break-after: avoid;
        }
        .card-container {
            width: 100%;
            border: 2mm solid #dc2626;
            padding: 5mm;
            box-sizing: border-box;
            background: linear-gradient(to bottom, #ffffff 0%, #fef2f2 100%);
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .header {
            background: #dc2626;
            color: white;
            padding: 2.5mm 4mm;
            text-align: center;
            margin: -5mm -5mm 2.5mm -5mm;
            border-bottom: 1.5mm solid #b91c1c;
        }
        .header-title {
            font-size: 8mm;
            font-weight: bold;
            letter-spacing: 0.7mm;
            margin-bottom: 0.5mm;
        }
        .header-subtitle {
            font-size: 3.2mm;
            opacity: 0.95;
        }
        .card-number {
            text-align: right;
            font-size: 2.8mm;
            color: #dc2626;
            font-weight: bold;
            margin-bottom: 2mm;
        }
        .two-column-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3mm;
            margin-bottom: 2mm;
        }
        .section {
            margin-bottom: 1.8mm;
        }
        .section-title {
            font-size: 3.5mm;
            font-weight: bold;
            color: #dc2626;
            margin-bottom: 1mm;
            padding-bottom: 0.4mm;
            border-bottom: 1px solid #fca5a5;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 0.6mm 0;
            border-bottom: 1px dotted #fecaca;
            font-size: 2.6mm;
        }
        .info-label {
            font-weight: bold;
            color: #475569;
        }
        .info-value {
            color: #1e293b;
            text-align: right;
            max-width: 60%;
        }
        .vaccination-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 2.5mm;
            margin-top: 1mm;
        }
        .vaccination-table th {
            background: #dc2626;
            color: white;
            padding: 1.2mm;
            text-align: left;
            border: 1px solid #b91c1c;
            font-weight: bold;
        }
        .vaccination-table td {
            padding: 1mm;
            border: 1px solid #fecaca;
            background: white;
            height: 3.5mm;
        }
        .vaccination-table tr:nth-child(even) td {
            background: #fef2f2;
        }
        .blank-line {
            border-bottom: 1px solid #cbd5e1;
            min-height: 2.5mm;
        }
        .notes-area {
            border: 1px solid #fecaca;
            background: white;
            min-height: 16mm;
            padding: 1.5mm;
            font-size: 2.3mm;
            color: #94a3b8;
        }
        .signature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5mm;
            margin-top: 1.5mm;
        }
        .signature-box {
            text-align: center;
        }
        .signature-line {
            border-bottom: 1px solid #1e293b;
            height: 5.5mm;
            margin-bottom: 0.6mm;
        }
        .signature-label {
            font-size: 2.4mm;
            color: #64748b;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            font-size: 2.2mm;
            color: #64748b;
            padding-top: 1.2mm;
            border-top: 1px solid #fecaca;
            margin-top: 2mm;
        }
        .info-box {
            padding: 1.3mm;
            font-size: 2.3mm;
            border-radius: 0.8mm;
            line-height: 1.2;
            margin-bottom: 1.5mm;
        }
        .important-box {
            background: #fef3c7;
            border: 1px solid #f59e0b;
        }
        .legend-box {
            background: #dbeafe;
            border: 1px solid #3b82f6;
            font-size: 2.1mm;
        }
        .application-number {
            text-align: center;
            font-size: 2.1mm;
            color: #94a3b8;
            margin-top: 1mm;
            margin-bottom: 2mm;
        }
        .blank-input {
            border-bottom: 1px solid #1e293b;
            display: inline-block;
            min-width: 30mm;
        }
    </style>
</head>
<body>
    <!-- PAGE 1: Vaccination Records -->
    <div class="page">
        <div class="card-container">
            <div class="header">
                <div class="header-title">VACCINATION RECORD</div>
                <div class="header-subtitle">Orpawnage - Pet Adoption & Animal Welfare Services</div>
            </div>

            <div class="section">
                <div class="section-title">Vaccination History</div>
                <table class="vaccination-table">
                    <thead>
                        <tr>
                            <th style="width: 18%;">Date</th>
                            <th style="width: 25%;">Vaccine Type</th>
                            <th style="width: 15%;">Batch No.</th>
                            <th style="width: 18%;">Next Due</th>
                            <th style="width: 24%;">Veterinarian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < 12; $i++)
                        <tr>
                            <td><div class="blank-line"></div></td>
                            <td><div class="blank-line"></div></td>
                            <td><div class="blank-line"></div></td>
                            <td><div class="blank-line"></div></td>
                            <td><div class="blank-line"></div></td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <div class="section">
                <div class="section-title">Medical Notes & Observations</div>
                <div class="notes-area">
                    <div style="text-align: center; padding-top: 5mm; color: #94a3b8; font-style: italic;">
                        
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Official Verification</div>
                <div class="signature-grid">
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">Veterinarian's Signature</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">License No. & Date</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">Clinic Stamp</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">Owner's Signature</div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <strong>Orpawnage Animal Health Services</strong> | Keep this record for the lifetime of your pet | For inquiries: Angeles City, Pampanga, Philippines
            </div>

            <div class="application-number">Transaction Number: {{ $application->transaction_number }}</div>
        </div>
    </div>
</body>
</html>