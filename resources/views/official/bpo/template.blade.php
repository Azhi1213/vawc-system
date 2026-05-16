<!-- File: resources/views/official/bpo/template.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Protection Order - {{ $bpo->bpo_number }}</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            color: #000;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            margin: 10px 0;
            text-transform: uppercase;
            font-weight: bold;
        }
        .header h2 {
            font-size: 18px;
            margin: 5px 0;
            color: #666;
        }
        .bpo-number {
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
            border: 2px solid #000;
            padding: 10px;
        }
        .section {
            margin: 25px 0;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        .party-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .party {
            width: 48%;
        }
        .party h4 {
            font-weight: bold;
            margin-bottom: 10px;
            text-decoration: underline;
        }
        .orders {
            background-color: #f9f9f9;
            padding: 20px;
            border: 2px solid #000;
            margin: 20px 0;
        }
        .orders h3 {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
        }
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 45%;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 50px;
        }
        .footer {
            margin-top: 40px;
            font-size: 12px;
            text-align: center;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 20px;
        }
        @media print {
            body { margin: 0; padding: 15px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; margin-bottom: 20px;">
        <button onclick="window.print()" style="background: #4a154b; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-print"></i> Print BPO
        </button>
    </div>

    <div class="header">
        <h2>Republic of the Philippines</h2>
        <h2>Province/City of Manila</h2>
        <h2>Barangay San Antonio</h2>
        <h1>Barangay Protection Order</h1>
        <h2>Under Republic Act No. 9262</h2>
        <h2>("Anti-Violence Against Women and Their Children Act of 2004")</h2>
    </div>

    <div class="bpo-number">
        BPO No. {{ $bpo->bpo_number }}
    </div>

    <div class="section">
        <div class="party-info">
            <div class="party">
                <h4>PETITIONER:</h4>
                <p><strong>{{ strtoupper($bpo->petitioner_name) }}</strong></p>
                <p>{{ $bpo->petitioner_address }}</p>
            </div>
            <div class="party">
                <h4>RESPONDENT:</h4>
                <p><strong>{{ strtoupper($bpo->respondent_name) }}</strong></p>
                <p>{{ $bpo->respondent_address }}</p>
            </div>
        </div>
    </div>

    <div class="section">
        <p style="text-align: justify; margin-bottom: 20px;">
            <strong>WHEREAS,</strong> a petition for the issuance of a Barangay Protection Order has been filed by the above-named petitioner;
        </p>
        <p style="text-align: justify; margin-bottom: 20px;">
            <strong>WHEREAS,</strong> after due proceedings and evaluation of the case, this Barangay finds that there exists a clear and present danger of violence within the meaning of Republic Act No. 9262;
        </p>
        <p style="text-align: justify; margin-bottom: 20px;">
            <strong>WHEREAS,</strong> it is necessary to issue this Protection Order to prevent further acts of violence and to protect the petitioner and/or his/her family members;
        </p>
        <p style="text-align: justify; margin-bottom: 20px;">
            <strong>NOW THEREFORE,</strong> pursuant to the provisions of Republic Act No. 9262 and its Implementing Rules and Regulations, this Barangay Protection Order is hereby issued.
        </p>
    </div>

    <div class="orders">
        <h3>Protection Orders</h3>
        <div style="text-align: justify; white-space: pre-line;">{{ $bpo->protection_orders }}</div>
    </div>

    @if($bpo->conditions)
        <div class="section">
            <div class="section-title">Additional Conditions:</div>
            <p style="text-align: justify; white-space: pre-line;">{{ $bpo->conditions }}</p>
        </div>
    @endif

    <div class="section">
        <div class="section-title">Validity Period:</div>
        <p>This Barangay Protection Order shall be effective from <strong>{{ $bpo->effective_date->format('F d, Y') }}</strong> to <strong>{{ $bpo->expiry_date->format('F d, Y') }}</strong>.</p>
    </div>

    <div class="section">
        <div class="section-title">Important Notice:</div>
        <p style="text-align: justify;">
            <strong>TO THE RESPONDENT:</strong> You are hereby directed to comply strictly with the above orders. 
            Violation of this Protection Order shall subject you to criminal and civil liability under Republic Act No. 9262 
            and other applicable laws. You are also advised that you have the right to seek legal counsel and to appeal this order.
        </p>
        <p style="text-align: justify;">
            <strong>TO LAW ENFORCEMENT AGENCIES:</strong> You are hereby directed to enforce this Protection Order and to 
            arrest the respondent in case of violation hereof even without warrant pursuant to Section 28 of Republic Act No. 9262.
        </p>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <strong>{{ strtoupper($bpo->issuedBy->full_name) }}</strong><br>
            Barangay Official<br>
            <small>Date Issued: {{ $bpo->created_at->format('F d, Y') }}</small>
        </div>
        <div class="signature-box">
            <strong>BARANGAY SEAL</strong><br>
            <div style="width: 80px; height: 80px; border: 2px solid #000; border-radius: 50%; margin: 10px auto;"></div>
        </div>
    </div>

    <div class="footer">
        <p><strong>IMPORTANT REMINDER:</strong></p>
        <p>This Barangay Protection Order is immediately executory upon service to the respondent. 
           Any violation of this order is punishable under Republic Act No. 9262.</p>
        <p>For assistance or to report violations, contact: Emergency Hotline 8888 | Police 911</p>
        <p style="margin-top: 15px; font-style: italic;">
            Generated by VAWC Reporting System on {{ now()->format('F d, Y h:i A') }}
        </p>
    </div>
</body>
</html>