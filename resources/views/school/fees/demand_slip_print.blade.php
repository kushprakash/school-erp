<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demand Slip - {{ $session->name }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .slip-container {
            background: white;
            max-width: 800px;
            margin: 0 auto 30px auto;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            page-break-after: always;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .slip-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0 0 10px 0;
            color: #2c3e50;
            font-size: 24px;
        }
        .header p {
            margin: 0;
            color: #7f8c8d;
            font-size: 14px;
        }
        .student-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
        }
        .student-info div p {
            margin: 5px 0;
            font-size: 14px;
        }
        .student-info strong {
            color: #34495e;
            display: inline-block;
            width: 120px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ecf0f1;
            text-align: left;
            font-size: 14px;
        }
        th {
            background: #f8f9fa;
            color: #2c3e50;
            font-weight: 600;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            background: #f8f9fa;
        }
        .total-row td {
            border-top: 2px solid #2c3e50;
        }
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }
        .signature {
            border-top: 1px solid #bdc3c7;
            padding-top: 10px;
            width: 200px;
            text-align: center;
        }
        .print-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px 20px;
            background: #27ae60;
            color: white;
            text-align: center;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }
        .empty-state {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 8px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="print-btn no-print">Print Demand Slips</button>

    @forelse($slips as $slip)
        @php
            $student = $slip['student'];
            $demandSlips = $slip['demand_slip'];
            $grandTotal = $slip['total_outstanding'];
        @endphp
        <div class="slip-container">
            <div class="header">
                <h1>FEE DEMAND SLIP</h1>
                <p>Academic Session: {{ $session->name }}</p>
                <p>Date Generated: {{ date('d M Y') }}</p>
            </div>

            <div class="student-info">
                <div>
                    <p><strong>Student Name:</strong> {{ $student->name }}</p>
                    <p><strong>Admission No:</strong> {{ $student->admission_no }}</p>
                    <p><strong>Class - Sec:</strong> {{ optional(optional($student->currentAcademic)->schoolClass)->name ?? 'N/A' }} - {{ optional(optional($student->currentAcademic)->section)->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p><strong>Father Name:</strong> {{ optional($student->family)->father_name ?? 'N/A' }}</p>
                    <p><strong>Mobile No:</strong> {{ optional($student->family)->father_mobile ?? $student->student_mobile ?? 'N/A' }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($student->status) }}</p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Fee Particulars</th>
                        <th class="text-right">Amount (₹)</th>
                        <th class="text-right">Paid (₹)</th>
                        <th class="text-right">Due (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demandSlips as $ds)
                        @foreach($ds['fee_details'] as $index => $detail)
                            <tr>
                                @if($index == 0)
                                    <td rowspan="{{ count($ds['fee_details']) }}"><strong>{{ $ds['month_name'] }}</strong></td>
                                @endif
                                <td>{{ $detail['type_name'] }}</td>
                                <td class="text-right">{{ number_format($detail['amount'], 2) }}</td>
                                <td class="text-right">{{ number_format($detail['paid'], 2) }}</td>
                                <td class="text-right">{{ number_format($detail['due'], 2) }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="4" class="text-right">Total Outstanding Due:</td>
                        <td class="text-right">₹{{ number_format($grandTotal, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="footer">
                <div>
                    <p>Please pay the due amount before the due date to avoid late fines.</p>
                </div>
                <div class="signature">
                    Authorized Signatory
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <h2>No Dues Found</h2>
            <p>The selected students have no outstanding dues for the current academic session.</p>
        </div>
    @endforelse

</body>
</html>
