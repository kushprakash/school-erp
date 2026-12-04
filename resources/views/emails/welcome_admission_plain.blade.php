Welcome to {{ $schoolName }}!

Dear {{ $parentName }} & {{ $studentName }},

Admission Confirmed! Your Student & Parent Portal accounts are now active.

[Student Portal Login]
- School Code: {{ $schoolCode }}
- Admission No / Login ID: {{ $admissionNo }} (or {{ $studentMobile }})
- Class / Roll No: {{ $className }}{{ $sectionName ? ' - ' . $sectionName : '' }} (Roll #{{ $rollNo }})
- Password: {{ $studentPassword }}

[Parent Portal Login ({{ ucfirst($primaryParentType) }})]
- School Code: {{ $schoolCode }}
- Registered Mobile: {{ $parentMobile }}
- Password: {{ $parentPassword }}

Login URL: {{ $portalLoginUrl }}

Regards,
{{ $schoolName }} (Powered by Enexa ERP)
