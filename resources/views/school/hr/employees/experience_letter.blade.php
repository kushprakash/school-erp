<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Experience Certificate - {{ $employee->name }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 40px;
            color: #333;
            line-height: 1.6;
        }
        .certificate-container {
            border: 10px double #2c3e50;
            padding: 50px;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            background-color: #fdfefe;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 40px;
        }
        .school-name {
            font-size: 32px;
            font-weight: bold;
            text-transform: uppercase;
            color: #2c3e50;
            margin: 0;
        }
        .school-info {
            font-size: 14px;
            color: #7f8c8d;
            margin: 5px 0 0 0;
        }
        .doc-title {
            font-size: 26px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 40px;
            text-decoration: underline;
            color: #2c3e50;
            font-weight: bold;
        }
        .date-ref {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            font-size: 16px;
            font-weight: bold;
        }
        .content {
            font-size: 18px;
            text-align: justify;
            margin-bottom: 60px;
            text-indent: 50px;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 80px;
            font-size: 16px;
        }
        .signature-block {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
            padding-top: 5px;
            font-weight: bold;
        }
        @media print {
            body {
                padding: 0;
            }
            .certificate-container {
                border: 10px double #000;
                background-color: #fff;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-print {
            background-color: #2c3e50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .btn-print:hover {
            background-color: #1a252f;
        }
    </style>
</head>
<body>

    <div class="btn-print-container no-print">
        <button class="btn-print" onclick="window.print()">Print Document</button>
    </div>

    <div class="certificate-container">
        <div class="header">
            <h1 class="school-name">{{ $employee->branch->name }}</h1>
            <p class="school-info">Affiliated Institution | Branch Admin Office</p>
        </div>

        <div class="doc-title">To Whom It May Concern</div>

        <div class="date-ref">
            <div>Ref: SCH-ERP/HR/{{ date('Y') }}/{{ $employee->id }}</div>
            <div>Date: {{ date('d M Y') }}</div>
        </div>

        <div class="content">
            This is to certify that <strong>{{ $employee->name }}</strong> was employed with <strong>{{ $employee->branch->name }}</strong>. 
            He/She served as a <strong>{{ $employee->designation->name ?? 'Staff Member' }}</strong> in the <strong>{{ $employee->department->name ?? 'Academics' }}</strong> Department. 
            Their tenure of employment was from <strong>{{ $employee->joining_date ? $employee->joining_date->format('d M Y') : 'N/A' }}</strong> 
            to <strong>{{ $employee->status === 'active' ? 'Present' : 'the resignation date' }}</strong>.
            <br><br>
            During their time with us, we found them to be extremely dedicated, hardworking, and committed. 
            They demonstrated excellent professional competence and a high level of responsibility in handling all tasks assigned to them. 
            <br><br>
            We wish them the absolute best and every success in their future professional endeavors.
        </div>

        <div class="footer">
            <div class="signature-block">
                <div class="signature-line">Prepared By (HR)</div>
            </div>
            <div class="signature-block">
                <div class="signature-line">Authorized Signatory</div>
            </div>
        </div>
    </div>

</body>
</html>
