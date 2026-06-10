<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip - {{ $payroll->employee->name }} - {{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .payslip-container {
            border: 1px solid #ddd;
            padding: 30px;
            max-width: 700px;
            margin: 0 auto;
            background-color: #fff;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .school-info h2 {
            margin: 0;
            text-transform: uppercase;
            color: #2c3e50;
        }
        .school-info p {
            margin: 5px 0 0 0;
            font-size: 13px;
            color: #7f8c8d;
        }
        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .meta-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .meta-col {
            width: 48%;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #eee;
            padding: 5px 0;
        }
        .meta-label {
            color: #7f8c8d;
            font-weight: bold;
        }
        .meta-val {
            font-weight: bold;
            color: #2c3e50;
        }
        .salary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .salary-table th, .salary-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }
        .salary-table th {
            background-color: #f5f6fa;
            color: #2c3e50;
            font-weight: bold;
        }
        .salary-table td.amount {
            text-align: right;
            font-weight: bold;
        }
        .total-row {
            background-color: #f1f2f6;
            font-weight: bold;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
            font-size: 14px;
        }
        .signature-block {
            text-align: center;
            width: 150px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 5px;
            font-weight: bold;
        }
        @media print {
            body {
                padding: 0;
            }
            .payslip-container {
                border: none;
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
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-print:hover {
            background-color: #1a252f;
        }
    </style>
</head>
<body>

    <div class="btn-print-container no-print">
        <button class="btn-print" onclick="window.print()">Print Payslip</button>
    </div>

    <div class="payslip-container">
        <div class="header">
            <div class="school-info">
                <h2>{{ $payroll->branch->name }}</h2>
                <p>Staff Payout Remittance Slip</p>
            </div>
            <div style="text-align: right;">
                <h4 style="margin: 0; color: #7f8c8d;">PAYSLIP ID: #PAY-{{ $payroll->id }}</h4>
                <p style="margin: 5px 0 0 0; font-size: 12px; color: #95a5a6;">Status: <strong>{{ strtoupper($payroll->status) }}</strong></p>
            </div>
        </div>

        <div class="title">Payslip for {{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}</div>

        <div class="meta-info">
            <div class="meta-col">
                <div class="meta-row">
                    <span class="meta-label">Employee Code</span>
                    <span class="meta-val">{{ $payroll->employee->employee_code }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Employee Name</span>
                    <span class="meta-val">{{ $payroll->employee->name }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Email Address</span>
                    <span class="meta-val">{{ $payroll->employee->email ?: '-' }}</span>
                </div>
            </div>
            <div class="meta-col">
                <div class="meta-row">
                    <span class="meta-label">Department</span>
                    <span class="meta-val">{{ $payroll->employee->department->name ?? 'N/A' }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Designation</span>
                    <span class="meta-val">{{ $payroll->employee->designation->name ?? 'N/A' }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Payout Date</span>
                    <span class="meta-val">{{ $payroll->payment_date ? $payroll->payment_date->format('d M Y') : '-' }}</span>
                </div>
            </div>
        </div>

        <table class="salary-table">
            <thead>
                <tr>
                    <th>Salary Component</th>
                    <th style="text-align: right;">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Basic Salary</td>
                    <td class="amount">₹{{ number_format($payroll->basic_salary, 2) }}</td>
                </tr>
                <tr>
                    <td>Allowances (HRA, DA, Special)</td>
                    <td class="amount text-success">+₹{{ number_format($payroll->allowances, 2) }}</td>
                </tr>
                <tr>
                    <td>Deductions (Tax, PF, LWP)</td>
                    <td class="amount text-danger">-₹{{ number_format($payroll->deductions, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Net Salary Disbursed</td>
                    <td class="amount">₹{{ number_format($payroll->net_salary, 2) }}</td>
                </tr>
            </tbody>
        </table>

        @if($payroll->remarks)
            <div style="font-size: 13px; color: #7f8c8d; margin-bottom: 30px;">
                <strong>Remarks / Notes:</strong> {{ $payroll->remarks }}
            </div>
        @endif

        <div class="footer">
            <div class="signature-block">
                <div class="signature-line">Accountant Signature</div>
            </div>
            <div class="signature-block">
                <div class="signature-line">Employee Signature</div>
            </div>
        </div>
    </div>

</body>
</html>
