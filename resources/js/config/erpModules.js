import {
    LayoutGrid,
    Shield,
    Building2,
    Users,
    BookOpen,
    IndianRupee,
    CalendarCheck,
    FileSpreadsheet,
    Laptop,
    Video,
    Briefcase,
    Bus,
    BedDouble,
    Package,
    Library,
    Receipt,
    MessageSquare,
    Award,
    CreditCard,
    Megaphone,
    Settings,
    User,
} from 'lucide-react';

export const SCHOOL_ERP_SECTIONS = [
    {
        label: 'OVERVIEW',
        items: [
            { key: 'dashboard', label: 'ERP Dashboard', icon: LayoutGrid },
        ],
    },
    {
        label: 'ORGANIZATION',
        items: [
            {
                key: 'admin-access',
                label: 'Admin Access',
                icon: Shield,
                children: [
                    { key: 'branches', label: 'Branch Management', module: 'branches' },
                    { key: 'academic-sessions', label: 'Academic Sessions', module: 'academic-sessions' },
                    { key: 'audit-logs', label: 'System Audit Logs', module: 'audit-logs', readOnly: true },
                    { key: 'roles', label: 'Role Management', module: 'roles' },
                    { key: 'permissions', label: 'Role Permissions', module: 'permissions' },
                    { key: 'users', label: 'User Management', module: 'users' },
                ],
            },
            {
                key: 'front-office',
                label: 'Front Office',
                icon: Building2,
                children: [
                    { key: 'enquiries', label: 'Enquiry', module: 'enquiries' },
                    { key: 'followups', label: 'Follow Up', module: 'followups' },
                    { key: 'visitors', label: 'Visitor Book', module: 'visitors' },
                    { key: 'call-logs', label: 'Call Log', module: 'call-logs' },
                    { key: 'postal-receive', label: 'Postal Receive', module: 'postal-receive' },
                    { key: 'postal-dispatch', label: 'Postal Dispatch', module: 'postal-dispatch' },
                    { key: 'complaints', label: 'Complaints', module: 'complaints' },
                ],
            },
        ],
    },
    {
        label: 'ACADEMICS & STUDENTS',
        items: [
            {
                key: 'students',
                label: 'Student Management',
                icon: Users,
                children: [
                    { key: 'students', label: 'All Students', module: 'students' },
                    { key: 'teachers', label: 'Teachers Directory', module: 'teachers' },
                    { key: 'families', label: 'Family Profiles', module: 'families' },
                    { key: 'student-documents', label: 'Student Documents', module: 'student-documents' },
                ],
            },
            {
                key: 'academics',
                label: 'Academic Setup',
                icon: BookOpen,
                children: [
                    { key: 'classes', label: 'Classes', module: 'classes' },
                    { key: 'sections', label: 'Sections', module: 'sections' },
                    { key: 'subjects', label: 'Subjects', module: 'subjects' },
                    { key: 'subject-assign', label: 'Subject Assignment', module: 'subject-assign' },
                    { key: 'class-teachers', label: 'Class Teachers', module: 'class-teachers' },
                    { key: 'periods', label: 'Periods', module: 'periods' },
                    { key: 'timetables', label: 'Timetables', module: 'timetables' },
                    { key: 'houses', label: 'Houses', module: 'houses' },
                ],
            },
            {
                key: 'attendance',
                label: 'Attendance',
                icon: CalendarCheck,
                children: [
                    { key: 'student-attendance', label: 'Student Attendance', module: 'student-attendance' },
                    { key: 'teacher-attendance', label: 'Teacher Attendance', module: 'teacher-attendance' },
                    { key: 'staff-attendance', label: 'Staff Attendance', module: 'staff-attendance' },
                    { key: 'biometric-logs', label: 'Biometric Logs', module: 'biometric-logs', readOnly: true },
                ],
            },
            {
                key: 'exams',
                label: 'Exams & Results',
                icon: FileSpreadsheet,
                children: [
                    { key: 'exams', label: 'Exam Setup', module: 'exams' },
                    { key: 'exam-subjects', label: 'Exam Subjects', module: 'exam-subjects' },
                    { key: 'grades', label: 'Grade Setup', module: 'grades' },
                    { key: 'marks', label: 'Marks Entry', module: 'marks' },
                    { key: 'results', label: 'Results', module: 'results' },
                    { key: 'report-cards', label: 'Report Cards', module: 'report-cards' },
                ],
            },
            {
                key: 'cbt',
                label: 'Online Test & LMS',
                icon: Laptop,
                children: [
                    { key: 'online-tests', label: 'Online Tests', module: 'online-tests' },
                    { key: 'question-bank', label: 'Question Bank', module: 'question-bank' },
                    { key: 'homeworks', label: 'Homework', module: 'homeworks' },
                    { key: 'questions', label: 'Question Desk', module: 'questions' },
                    { key: 'notices', label: 'Notice Board', module: 'notices' },
                ],
            },
            {
                key: 'videos-live',
                label: 'Videos & Live Class',
                icon: Video,
                children: [
                    { key: 'video-categories', label: 'Video Categories', module: 'video-categories' },
                    { key: 'videos', label: 'Video Library', module: 'videos' },
                    { key: 'video-playlists', label: 'Playlists', module: 'video-playlists' },
                    { key: 'live-classes', label: 'Live Classes', module: 'live-classes' },
                ],
            },
        ],
    },
    {
        label: 'FINANCE & HR',
        items: [
            {
                key: 'fees',
                label: 'Fees & Accounting',
                icon: IndianRupee,
                children: [
                    { key: 'fee-collections', label: 'Fee Collections', module: 'fee-collections' },
                    { key: 'fee-types', label: 'Fee Types', module: 'fee-types' },
                    { key: 'fee-groups', label: 'Fee Groups', module: 'fee-groups' },
                    { key: 'fee-structures', label: 'Fee Structures', module: 'fee-structures' },
                    { key: 'fine-rules', label: 'Fine Rules', module: 'fine-rules' },
                    { key: 'fee-discounts', label: 'Fee Discounts', module: 'fee-discounts' },
                    { key: 'fee-assignments', label: 'Fee Assignments', module: 'fee-assignments' },
                    { key: 'fee-refunds', label: 'Fee Refunds', module: 'fee-refunds' },
                ],
            },
            {
                key: 'hr',
                label: 'HR & Payroll',
                icon: Briefcase,
                children: [
                    { key: 'departments', label: 'Departments', module: 'departments' },
                    { key: 'designations', label: 'Designations', module: 'designations' },
                    { key: 'employees', label: 'Employees', module: 'employees' },
                    { key: 'employee-attendance', label: 'Employee Attendance', module: 'employee-attendance' },
                    { key: 'leaves', label: 'Leave Management', module: 'leaves' },
                    { key: 'payrolls', label: 'Payroll', module: 'payrolls' },
                ],
            },
            {
                key: 'expenses',
                label: 'Expenses',
                icon: Receipt,
                children: [
                    { key: 'expense-categories', label: 'Expense Categories', module: 'expense-categories' },
                    { key: 'expenses', label: 'Expense Entries', module: 'expenses' },
                ],
            },
        ],
    },
    {
        label: 'CAMPUS OPERATIONS',
        items: [
            {
                key: 'transport',
                label: 'Transport',
                icon: Bus,
                children: [
                    { key: 'vehicles', label: 'Vehicles', module: 'vehicles' },
                    { key: 'drivers', label: 'Drivers', module: 'drivers' },
                    { key: 'transport-routes', label: 'Routes', module: 'transport-routes' },
                    { key: 'transport-stops', label: 'Stops', module: 'transport-stops' },
                    { key: 'route-fees', label: 'Route Fees', module: 'route-fees' },
                    { key: 'student-transport', label: 'Student Transport', module: 'student-transport' },
                ],
            },
            {
                key: 'hostel',
                label: 'Hostel',
                icon: BedDouble,
                children: [
                    { key: 'hostels', label: 'Hostel Buildings', module: 'hostels' },
                    { key: 'rooms', label: 'Rooms', module: 'rooms' },
                    { key: 'beds', label: 'Beds', module: 'beds' },
                    { key: 'hostel-fees', label: 'Hostel Fees', module: 'hostel-fees' },
                    { key: 'hostel-students', label: 'Allocations', module: 'hostel-students' },
                    { key: 'hostel-visitors', label: 'Hostel Visitors', module: 'hostel-visitors' },
                ],
            },
            {
                key: 'inventory',
                label: 'Inventory & Store',
                icon: Package,
                children: [
                    { key: 'item-categories', label: 'Item Categories', module: 'item-categories' },
                    { key: 'items', label: 'Items Master', module: 'items' },
                    { key: 'vendors', label: 'Vendors', module: 'vendors' },
                    { key: 'purchases', label: 'Purchases', module: 'purchases' },
                ],
            },
            {
                key: 'library',
                label: 'Library',
                icon: Library,
                children: [
                    { key: 'books', label: 'Books Catalog', module: 'books' },
                    { key: 'book-issues', label: 'Book Issues', module: 'book-issues' },
                    { key: 'library-fines', label: 'Library Fines', module: 'library-fines' },
                ],
            },
        ],
    },
    {
        label: 'COMMUNICATION & DOCS',
        items: [
            {
                key: 'messages',
                label: 'Messages',
                icon: MessageSquare,
                children: [
                    { key: 'message-templates', label: 'Templates', module: 'message-templates' },
                    { key: 'message-logs', label: 'Message Logs', module: 'message-logs', readOnly: true },
                ],
            },
            {
                key: 'certificates',
                label: 'Certificates',
                icon: Award,
                children: [
                    { key: 'certificate-templates', label: 'Templates', module: 'certificate-templates' },
                    { key: 'certificates', label: 'Issued Certificates', module: 'certificates' },
                ],
            },
            {
                key: 'id-cards',
                label: 'ID Cards',
                icon: CreditCard,
                children: [
                    { key: 'id-card-templates', label: 'ID Card Templates', module: 'id-card-templates' },
                    { key: 'id-cards', label: 'Generated ID Cards', module: 'id-cards' },
                ],
            },
            { key: 'notices-direct', label: 'Circulars & Notices', icon: Megaphone, module: 'notices' },
        ],
    },
    {
        label: 'SYSTEM & CONFIG',
        items: [
            { key: 'settings', label: 'Portal Settings', icon: Settings, module: 'settings' },
            { key: 'profile', label: 'My Profile', icon: User, module: 'profile' },
        ],
    },
];

