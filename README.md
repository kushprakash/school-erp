# ADVANCED MULTI-BRANCH SCHOOL ERP - COMPLETE MASTER PRD (SINGLE PAGE)

## CORE SYSTEM

### Multi Branch Support

* Branch Master -- completed 
* Academic Session Master -- completed
* User Management -- completed
* Role & Permission Management -- completed
* Audit Logs -- completed
* Global Settings -- completed
* SMS Settings -- completed
* WhatsApp Settings -- completed
* Email Settings -- completed
* Payment Gateway Settings -- completed
* API Settings -- completed

### Common Database Columns

```sql
id
branch_id
session_id
created_by
updated_by
status
created_at
updated_at
```

---

# 1. FRONT OFFICE

## Menus

* Enquiry -- completed
* Follow Up -- completed
* Visitor Book -- completed
* Call Log -- completed
* Complaint Register -- completed
* Postal Receive -- completed
* Postal Dispatch -- completed
* Gate Pass -- completed
* Front Office Reports -- completed

### Workflow

Enquiry → Follow Up → Registration → Admission

### Tables

```sql
enquiries
followups
visitors
call_logs
complaints
postal_receives
postal_dispatches
gate_passes
```

---

# 2. ACADEMIC MASTER

## Menus

* Session Master -- completed
* Class Master -- completed
* Section Master -- completed
* Subject Master -- completed
* House Master -- completed
* Period Master -- completed
* Timetable Master -- completed
* Class Teacher Assign -- completed
* Subject Assign -- completed

### Tables

```sql
sessions
classes
sections
subjects
houses
periods
timetables
class_teachers
subject_assignments
```

---

# 3. STUDENT MASTER

## Menus

* Registration -- completed
* Registration List -- completed
* Sibling Registration (Integrated in Registration Step 2) -- completed
* Existing Student Admission -- completed
* New Admission -- completed
* Student List -- completed
* Student Profile -- completed
* Family Management -- completed
* Student Documents -- completed
* Manage Roll -- completed
* Section Transfer -- completed
* Class Upgrade -- completed
* Student Dropout -- completed
* Alumni -- completed

---

## Family/Sibling Management

One Parent → Multiple Students

### Tables

```sql
families
students
student_academics
student_documents
```

### Features

* Family ID -- completed
* Sibling Discount
* Parent Single Login
* Family Wise Fee Report
* Family Wise Attendance
* Family Wise Communication

---
# SCHOOL ERP - FEE MANAGEMENT MODULE PRD

## Overview

Existing School Management Software me complete Fee Management Module develop karna hai.

### Existing Modules

* Student Management
* Hostel Master
* Transport Master

### Integration Rules

* Hostel Fee Hostel Master se automatically fetch hogi.
* Transport Fee Transport Master se automatically fetch hogi.
* Student ko Hostel ya Transport assign hone par fee structure me automatically include hoga.
* Demand Slip database me save nahi hogi.
* Sirf Fee Collection, Discount, Fine aur Refund transactions save honge.

---

# MENUS

1. Fee Type Master
2. Fee Group Master
3. Fee Structure Master
4. Assign Fee Structure
5. Demand Slip Print (Single/Bulk)
6. Quick Fee Collection
7. Fee Collection
8. Fee Due Management
9. Fine Rules
10. Scholarship Management
11. Student Discount
12. Sibling Discount
13. Refund Management
14. Online Payment
15. Fee Reports

---

# FEE TYPE MASTER

Default Fee Types

* Admission Fee
* Tuition Fee
* Transport Fee
* Hostel Fee
* Exam Fee
* Library Fee
* Computer Fee
* Smart Class Fee
* Activity Fee

Admin can add, edit and delete fee types.

---

# FEE GROUP MASTER

Examples:

* Monthly Fee
* Quarterly Fee
* Half Yearly Fee
* Annual Fee
* One Time Fee

---

# FEE STRUCTURE MASTER

Structure Contains:

* Academic Session
* Class
* Section (Optional)
* Fee Group
* Fee Types
* Amount

Example:

Tuition Fee = 700
Transport Fee = 800
Electric Fee = 200

Total Fee = 1700

---

# ASSIGN FEE STRUCTURE

Assign To:

* Student Wise
* Class Wise
* Section Wise

Fields:

* Start Month
* End Month
* Effective Date

Student specific override allowed.

---

# STUDENT STATUS MANAGEMENT

Student Status Types:

* Active
* Dropped
* Inactive
* TC Issued
* Left School

Fields:

* Status
* Effective Date
* Remarks

---

# STUDENT DROPOUT / REACTIVATION LOGIC

## Fee Generation Rule

Fee Calculation, Demand Slip and Due Calculation sirf Active students ke liye hoga.

Example:

Student Active Till:
31-Aug-2026

Drop Date:
01-Sep-2026

Result:

✓ August tak fee show hogi

✗ September onward fee generate nahi hogi

✗ Demand Slip me nahi aayega

✗ Due List me nahi aayega

✗ Auto Fee Calculation nahi hoga

---

## Existing Due Handling

Drop hone se pehle ka due delete nahi hoga.

Example:

August Due = 2000

September me student drop ho gaya.

Outstanding Due = 2000

Remain karega.

Lekin September onward new fee generate nahi hogi.

---

## Re-Admission / Reactivation

Fields:

* Rejoin Date
* Reactivation Date

Example:

Drop Date:
01-Sep-2026

Rejoin Date:
15-Dec-2026

September = No Fee
October = No Fee
November = No Fee

December se fee calculation restart hogi.

Dropped period ka fee auto-generate nahi hoga.

---

## Collection Rule

Dropped Student ki purani outstanding due fee collect ki ja sakti hai.

Lekin new fee generate nahi hogi jab tak student Active na ho.

---

# DEMAND SLIP PRINT

IMPORTANT:

Demand Slip Database me save nahi hogi.

Realtime Generate Hogi.

Filters:

* Session
* Class
* Section
* Student

Options:

* Single Print
* Bulk Print

Pagination:

* 50
* 100
* 250
* 500

Bulk Demand Slip me by default sirf Active Students show honge.

Admin Option:

☐ Include Dropped Students

Demand Slip Show:

Student Details

Month Wise:

* Total
* Paid
* Due

Fee Type Wise:

* Fee Type
* Amount
* Paid
* Due

Print Available.

---

# QUICK FEE COLLECTION

Layout:

## Left Side (col-md-4)

Admission ID Search

After Search:

Student Profile

* Photo
* Admission No
* Name
* Father Name
* Class
* Section
* Mobile

---

## Right Side (col-md-8)

Month Wise Due List

Columns:

* Month
* Total
* Paid
* Due
* View

---

# MONTH WISE VIEW

When Click View:

Expand Row

Show:

Fee Type | Amount | Paid | Due

Example:

Tuition Fee
Transport Fee
Exam Fee
Library Fee

---

# PAYMENT ALLOCATION LOGIC

Example:

Tuition Fee = 700
Transport Fee = 800
Electric Fee = 200

Total = 1700

Parent Pays = 500

Allocation:

Tuition Fee:

Paid = 500
Due = 200

Transport Fee:

Paid = 0
Due = 800

Electric Fee:

Paid = 0
Due = 200

Month Due = 1200

System automatically payment ko fee type wise sequence me allocate karega.

---

# MONTH PAYMENT SUMMARY

Each Month Row Show:

* Total Fee
* Total Paid
* Total Due
* Fee Type Wise Paid Amount

Example:

June

Tuition Fee Paid = 500
Transport Fee Paid = 300

Total Paid = 800

---

# FINAL DUE CALCULATION

All unpaid dues accumulate.

Example:

April Due = 1200

May Due = 1700

Outstanding Due = 2900

Bottom me Grand Total Due show hoga.

---

# DISCOUNT MANAGEMENT

Types:

1. Scholarship
2. Student Discount
3. Sibling Discount

Discount Modes:

* Fixed Amount
* Percentage

Discount month wise apply hoga.

Affect:

* Fee Calculation
* Due Calculation
* Receipt
* Reports

---

# FINE RULES

Fine Types:

* Fixed Fine
* Daily Fine
* Monthly Fine

Configuration:

* Due Date
* Grace Days
* Fine Amount

Auto Calculate During Collection.

---

# FEE COLLECTION

Features:

* Partial Payment
* Full Payment
* Advance Payment
* Due Payment

Modes:

* Cash
* UPI
* Card
* Bank Transfer
* Cheque

Generate Receipt

Receipt Reprint Available

Bottom Section:

Collection History

Columns:

* Receipt No
* Date
* Amount
* Mode
* Print

---

# REFUND MANAGEMENT

Fields:

* Receipt Reference
* Refund Amount
* Refund Reason
* Refund Date

---

# ONLINE PAYMENT

Ready For:

* Razorpay
* PhonePe
* Paytm

Features:

* Verification
* Payment Status
* Auto Receipt

---

# REPORTS

1. Daily Collection Report
2. Date Wise Collection Report
3. Class Wise Collection Report
4. Student Ledger
5. Outstanding Due Report
6. Discount Report
7. Scholarship Report
8. Fine Collection Report
9. Payment Mode Report
10. Transport Fee Report
11. Hostel Fee Report
12. Monthly Collection Summary

Export:

* PDF
* Excel
* Print

---

# STUDENT LEDGER

Complete History:

* Charges
* Discounts
* Fines
* Collections
* Refunds

Running Balance Required.

---

# DATABASE RULES

Store:

* Fee Structure
* Fee Assignment
* Fee Collection
* Discounts
* Fines
* Refunds
* Student Status History

Do NOT Store:

* Demand Slip

Demand Slip always runtime generate hogi.

---

# AUDIT LOG

Track:

* Created By
* Updated By
* Date Time
* IP Address
* Drop Date
* Drop Reason
* Reactivation Date
* Reactivated By
* Remarks

---

# PERFORMANCE REQUIREMENTS

* Server Side Datatables
* Pagination
* Fast Admission Search
* Fast Due Calculation
* 10,000+ Students Support

Responsive:

* Desktop
* Tablet
* Mobile


# 5. TRANSPORT MASTER

## Menus

* Route Master -- completed
* Stop Master -- completed
* Vehicle Master -- completed
* Driver Master -- completed
* Route Fee Structure -- completed
* Assign Transport -- completed
* GPS Tracking -- completed
* Transport Attendance -- completed
* Transport Reports -- completed

### Auto Fee Logic

Assign Route + Stop

↓

System Auto Detect Fee

↓

Transport Fee Head Auto Added

↓

Monthly Fee Due Generated

### Tables

```sql
transport_routes
transport_stops
vehicles
drivers
route_fee_structures
student_transport
transport_attendance
```

---

# 6. HOSTEL MASTER

## Menus

* Hostel Master -- completed
* Block Master -- completed
* Room Master -- completed
* Bed Master -- completed
* Hostel Fee Structure -- completed
* Student Allocation -- completed
* Hostel Attendance -- completed
* Visitor Register -- completed
* Hostel Reports -- completed

### Auto Fee Logic

Hostel Allocation

↓

Hostel Fee Auto Assign

↓

Monthly Hostel Due Auto Generate

### Tables

```sql
hostels
blocks
rooms
beds
hostel_students
hostel_attendance
hostel_visitors
```

---

# 7. ATTENDANCE MASTER

## Menus

* Student Attendance -- completed
* Teacher Attendance -- completed
* Staff Attendance -- completed
* Hostel Attendance -- completed
* Bus Attendance -- completed
* RFID Attendance -- completed
* Biometric Attendance -- completed
* Attendance Reports -- completed

### Tables

```sql
student_attendance
teacher_attendance
staff_attendance
biometric_logs
```

---

# 8. HOMEWORK MANAGEMENT

## Menus

* Homework Master -- completed
* Assign Homework -- completed
* Homework Submission -- completed
* Homework Review -- completed
* Homework Reports -- completed

### Workflow

Teacher Assign Homework

↓

Student Submit Homework

↓

Teacher Review

↓

Marks / Remarks

### Tables

```sql
homeworks
homework_attachments
homework_submissions
homework_reviews
```

### Features

* Class Wise Homework
* Subject Wise Homework
* PDF Upload
* Image Upload
* Video Upload
* Homework Reminder

---

# 9. VIDEO CLASS MANAGEMENT

## Menus

* Video Category -- completed
* Video Library -- completed
* Video Playlist -- completed
* Assign Video -- completed
* Student Watch Reports -- completed

### Tables

```sql
video_categories
video_classes
video_playlists
video_assignments
video_watch_logs
```

### Features

* Recorded Classes -- completed
* Subject Wise Videos -- completed
* Chapter Wise Videos -- completed
* Watch Time Analytics -- completed
* Progress Tracking -- completed

---

# 10. LIVE CLASS MANAGEMENT

## Menus

* Schedule Live Class -- completed
* Zoom Integration -- completed
* Google Meet Integration -- completed
* Live Attendance -- completed
* Class Recording -- completed
* Live Class Reports -- completed

### Tables

```sql
live_classes
live_class_students
live_class_attendance
live_recordings
```

### Features

* Auto Meeting Link -- completed
* Attendance Tracking -- completed
* Recording Storage -- completed
* Class Reminder -- completed

---

# 11. QUESTION DESK (DOUBT CENTER)

## Menus

* Ask Question -- completed
* Teacher Replies -- completed
* Subject Wise Questions -- completed
* Question Bank -- completed
* Solved Questions -- completed
* Reports -- completed

### Workflow

Student Question

↓

Teacher Reply

↓

Discussion

↓

Mark As Solved

### Tables

```sql
questions
question_replies
question_attachments
question_categories
```

### Features

* Text Question -- completed
* Voice Question -- completed
* Image Upload -- completed
* PDF Upload -- completed
* Public / Private Doubt -- completed

---

# 12. EXAMINATION MANAGEMENT -- completed

## Menus

* Exam Setup -- completed
* Subject Setup -- completed
* Marks Entry -- completed
* Grade Setup -- completed
* Result Generation -- completed
* Report Card -- completed
* Ranking -- completed
* Analytics -- completed

### Tables

```sql
exams -- completed
exam_subjects -- completed
exam_marks -- completed
grades -- completed
results -- completed
report_cards -- completed
```

---

# 13. ONLINE TEST / CBT -- completed

## Menus

* Question Bank -- completed
* Test Series -- completed
* Mock Test -- completed
* Online Exam -- completed
* Result Analysis -- completed

### Tables

```sql
question_bank -- completed
online_tests -- completed
test_questions -- completed
student_test_attempts -- completed
```

### Features

* MCQ -- completed
* Subjective -- completed
* Auto Evaluation -- completed
* Negative Marking -- completed
* Rank Generation -- completed

---

# 14. MESSAGE CENTER

## Menus

* SMS -- completed
* WhatsApp -- completed
* Email -- completed
* Push Notification -- completed
* Templates -- completed
* Campaign Reports -- completed

### Send To

* All Students -- completed
* Class Wise -- completed
* Section Wise -- completed
* Fee Defaulters -- completed
* Transport Students -- completed
* Hostel Students -- completed
* Parents -- completed
* Staff -- completed

### Tables

```sql
message_templates
message_logs
notification_logs
```

---

# 15. HUMAN RESOURCE

## Menus

* Employee Master -- completed
* Department -- completed
* Designation -- completed
* Payroll -- completed
* Leave Management -- completed
* Attendance -- completed
* Increment -- completed
* Promotion -- completed
* Experience Letter -- completed
* Reports -- completed

### Tables

```sql
employees
departments
designations
payrolls
employee_attendance
employee_leaves
```

---

# 16. ACCOUNTS & LEDGER

## Menus

* Account Group
* Ledger Master
* Journal Entry
* Receipt Voucher
* Payment Voucher
* Contra Entry
* Bank Reconciliation
* Profit & Loss
* Balance Sheet

### Tables

```sql
account_groups
ledgers
journal_entries
vouchers
transactions
```

---

# 17. OFFICE EXPENSE

## Menus

* Expense Category -- completed
* Expense Entry -- completed
* Vendor Master -- completed
* Expense Approval -- completed
* Reports -- completed

### Tables

```sql
expense_categories
vendors
expenses
expense_approvals
```

---

# 18. INVENTORY MANAGEMENT

## Menus

* Item Master -- completed
* Category Master -- completed
* Purchase Entry -- completed
* Stock In -- completed
* Stock Out -- completed
* Vendor Master -- completed
* Reports -- completed

### Tables

```sql
items
item_categories
purchases
stocks
vendors
```
---

# 19. LIBRARY MANAGEMENT

## Menus

* Book Master -- completed
* Issue Book -- completed
* Return Book -- completed
* Fine Management -- completed
* Reports -- completed

### Tables

```sql
books
book_issues
book_returns
library_fines
```

---

# 20. CERTIFICATE MANAGEMENT

## Menus

* Bonafide Certificate -- completed
* Character Certificate -- completed
* Transfer Certificate -- completed
* Migration Certificate -- completed
* Custom Certificate -- completed

### Tables

```sql
certificate_templates
student_certificates
```

---

# 21. ID CARD MANAGEMENT

## Menus

* Student ID Card -- completed
* Staff ID Card -- completed
* QR Code -- completed
* Barcode -- completed
* Bulk Print -- completed

### Tables

```sql
id_card_templates
generated_id_cards
```

---

# 22. REPORT CENTER

## Reports

### Admission Reports

* Enquiry Report
* Registration Report
* Admission Report

### Student Reports

* Student Strength
* Sibling Report
* Alumni Report

### Fee Reports

* Collection Report
* Due Report
* Defaulter Report

### Transport Reports

* Route Report
* Fee Report

### Hostel Reports

* Occupancy Report
* Hostel Collection

### Attendance Reports

* Daily Attendance
* Monthly Attendance

### Homework Reports

* Pending Homework
* Submitted Homework

### Video Class Reports

* Watch Analytics

### Live Class Reports

* Attendance Analytics

### Question Desk Reports

* Pending Doubts -- completed
* Solved Doubts -- completed

### Exam Reports

* Result Report
* Topper Report

### HR Reports

* Salary Report
* Attendance Report

### Accounts Reports

* Ledger Report
* Cash Book
* Bank Book
* Profit & Loss

### Expense Reports

* Category Wise Expense

---

# DASHBOARD

## Super Admin Dashboard

* Total Branches
* Total Students
* Total Staff
* Total Parents
* Today's Attendance
* Today's Collection
* Pending Fees
* Transport Income
* Hostel Income
* Total Expenses
* Net Profit
* New Enquiries
* New Admissions
* Homework Pending
* Live Classes Today
* Video Watch Analytics
* Pending Doubts
* Upcoming Exams
* Birthdays
* Notices

## User Roles

* Super Admin
* Branch Admin
* Principal
* Vice Principal
* Accountant
* Receptionist
* Teacher
* HR Manager
* Librarian
* Transport Manager
* Hostel Warden
* Parent
* Student
