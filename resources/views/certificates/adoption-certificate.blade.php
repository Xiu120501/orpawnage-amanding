<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Adoption Certificate</title>
    <style>
        @page {
            margin: 8mm;
            size: A4 landscape;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
            width: 281mm;
            min-height: 194mm;
        }
        .certificate {
            border: 2mm solid #fd6d09;
            padding: 5mm;
            background: #ffffff;
            min-height: calc(194mm - 16mm);
            box-sizing: border-box;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .header {
            text-align: center;
            border-bottom: 1.2px solid #fd6d09;
            padding-bottom: 2mm;
            margin-bottom: 2.5mm;
        }
        .logo {
            height: 12mm;
            margin-bottom: 0.8mm;
        }
        .title {
            font-size: 9mm;
            font-weight: bold;
            color: #fd6d09;
            text-transform: uppercase;
            letter-spacing: 0.7mm;
            margin: 0.8mm 0;
        }
        .subtitle {
            font-size: 3.2mm;
            color: #64748b;
            margin: 0.5mm 0;
        }
        .numbers {
            font-size: 2.8mm;
            color: #64748b;
            margin-top: 1.2mm;
        }
        .content {
            margin: 2mm 0;
            padding: 0 8mm;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .text {
            font-size: 3.5mm;
            color: #475569;
            margin: 1.2mm 0;
        }
        .line {
            border-bottom: 1.2px solid #000;
            min-height: 5mm;
            padding-top: 1mm;
            margin: 1.5mm auto;
            font-size: 4mm;
            font-weight: bold;
        }
        .name { width: 80%; }
        .pet { width: 70%; }
        .date { width: 60%; font-size: 3.5mm; }
        .statement {
            background: #f8fafc;
            border-left: 2px solid #fd6d09;
            padding: 2mm;
            font-size: 2.6mm;
            line-height: 1.3;
            margin: 2mm 0;
            text-align: center;
            color: #475569;
        }
        .sigs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8mm;
            margin: 2mm 12%;
        }
        .sig {
            text-align: center;
        }
        .sig-line {
            border-bottom: 1px solid #000;
            height: 5mm;
            margin-bottom: 0.8mm;
        }
        .sig-label {
            font-size: 2.6mm;
            color: #64748b;
            font-weight: bold;
        }
        .sig-date {
            font-size: 2.3mm;
            color: #64748b;
            margin-top: 0.5mm;
        }
        .footer {
            text-align: center;
            font-size: 2.3mm;
            color: #64748b;
            border-top: 1px solid #cbd5e1;
            padding-top: 1mm;
            margin-top: 1.5mm;
        }

        .certification-details {
            display: table;
            width: 100%;
            margin: 1mm 0;
        }

        .pet-photo-container {
            display: table-cell;
            vertical-align: middle;
            width: 45mm;
            text-align: center;
            padding-right: 1mm;
        }

        .pet-photo {
            width: 100mm;
            height: 80mm;
            object-fit: cover;
            border: 1.5px solid #fd6d09;
            border-radius: 2mm;
        }

        .details {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

    </style>
</head>
<body>
    <div class="certificate">
        <div class="header">
            <img src="{{ public_path('images/orpawnage-logo.png') }}" alt="Logo" class="logo">
            <div class="title">Certificate of Adoption</div>
            <div class="subtitle">Orpawnage - Pet Adoption & Animal Welfare Services</div>
            <div class="numbers">Certificate No: {{ $certificate_number }} | Application No: {{ $application->transaction_number }}</div>
        </div>

        <div class="content">
            <div class="certification-details">
                <div class="pet-photo-container">
                    <img src="{{ storage_path('app/public/' . $application->pet->image_path) }}" alt="Pet Photo" class="pet-photo">
                </div>
                <div class="details">
                    <div class="text">This is to certify that</div>
                    <div class="line name">
                        {{-- {{ strtoupper($application->full_name) }} --}}
                    </div>
                    
                    <div class="text">has officially adopted</div>
                    <div class="line pet">
                        {{-- @if($pet->pet_name && strtoupper($pet->pet_name) !== 'N/A')
                            {{ strtoupper($pet->pet_name) }}
                        @else
                            UNNAMED PET
                        @endif --}}
                    </div>

                    <div class="text">on</div>
                    <div class="line date">{{ $adoption_date }}</div>
                </div>
            </div>

            <div class="statement">
                This adoption has been completed in accordance with Orpawnage's animal welfare standards.
                The adopter agrees to provide proper care, nutrition, shelter, and veterinary attention
                throughout the pet's lifetime. This serves as official proof of adoption and legal transfer of ownership.
            </div>

            <div class="sigs">
                <div class="sig">
                    <div class="sig-line"></div>
                    <div class="sig-label">Adopter's Signature</div>
                    <div class="sig-date">Date: _______________</div>
                </div>
                <div class="sig">
                    <div class="sig-line"></div>
                    <div class="sig-label">Orpawnage Representative</div>
                    <div class="sig-date">Date: _______________</div>
                </div>
            </div>
        </div>

        <div class="footer">
            <strong>Orpawnage - Pet Adoption & Animal Welfare Services</strong> | Angeles City, Pampanga, Philippines | Issued: {{ $issued_date }}
        </div>
    </div>
</body>
</html>