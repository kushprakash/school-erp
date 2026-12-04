import React, { lazy } from 'react';

const BranchesPage = lazy(() => import('./admin/BranchesPage'));
const RolesPage = lazy(() => import('./admin/RolesPage'));
const PermissionsPage = lazy(() => import('./admin/PermissionsPage'));
const UsersPage = lazy(() => import('./admin/UsersPage'));
const UserRolesPage = lazy(() => import('./admin/UserRolesPage'));
const NoticesPage = lazy(() => import('./admin/NoticesPage'));
const AcademicSessionsPage = lazy(() => import('./academic_sessions/AcademicSessionsPage'));
const AuditLogsPage = lazy(() => import('./audit_logs/AuditLogsPage'));
const SettingsPage = lazy(() => import('./settings/SettingsPage'));
const ProfilePage = lazy(() => import('./profile/ProfilePage'));

// Front Office
const EnquiriesPage = lazy(() => import('./front_office/EnquiriesPage'));
const FollowUpsPage = lazy(() => import('./front_office/FollowUpsPage'));
const VisitorsPage = lazy(() => import('./front_office/VisitorsPage'));
const CallLogsPage = lazy(() => import('./front_office/CallLogsPage'));
const PostalReceivePage = lazy(() => import('./front_office/PostalReceivePage'));
const PostalDispatchPage = lazy(() => import('./front_office/PostalDispatchPage'));
const ComplaintsPage = lazy(() => import('./front_office/ComplaintsPage'));
const GatePassesPage = lazy(() => import('./front_office/GatePassesPage'));
const FrontOfficeReportsPage = lazy(() => import('./front_office/FrontOfficeReportsPage'));
const ReligionsPage = lazy(() => import('./front_office/ReligionsPage'));
const CasteCategoriesPage = lazy(() => import('./front_office/CasteCategoriesPage'));
const CastesPage = lazy(() => import('./front_office/CastesPage'));
const OccupationsPage = lazy(() => import('./front_office/OccupationsPage'));

// Student Master
const RegistrationPage = lazy(() => import('./student/RegistrationPage'));
const RegistrationListPage = lazy(() => import('./student/RegistrationListPage'));
const NewAdmissionPage = lazy(() => import('./student/NewAdmissionPage'));
const ExistingAdmissionPage = lazy(() => import('./student/ExistingAdmissionPage'));
const StudentsPage = lazy(() => import('./student/StudentsPage'));
const StudentShowPage = lazy(() => import('./student/StudentShowPage'));
const StudentEditPage = lazy(() => import('./student/StudentEditPage'));
const TeachersPage = lazy(() => import('./student/TeachersPage'));
const FamiliesPage = lazy(() => import('./student/FamiliesPage'));
const StudentDocumentsPage = lazy(() => import('./student/StudentDocumentsPage'));
const ManageRollPage = lazy(() => import('./student/ManageRollPage'));
const SectionTransferPage = lazy(() => import('./student/SectionTransferPage'));
const ClassUpgradePage = lazy(() => import('./student/ClassUpgradePage'));
const StudentStatusPage = lazy(() => import('./student/StudentStatusPage'));

// Academic Master
const ClassesPage = lazy(() => import('./academic/ClassesPage'));
const SectionsPage = lazy(() => import('./academic/SectionsPage'));
const SubjectsPage = lazy(() => import('./academic/SubjectsPage'));
const SubjectAssignmentsPage = lazy(() => import('./academic/SubjectAssignmentsPage'));
const ClassTeachersPage = lazy(() => import('./academic/ClassTeachersPage'));
const PeriodsPage = lazy(() => import('./academic/PeriodsPage'));
const TimetablesPage = lazy(() => import('./academic/TimetablesPage'));
const HousesPage = lazy(() => import('./academic/HousesPage'));

// Attendance
const StudentAttendancePage = lazy(() => import('./attendance/StudentAttendancePage'));
const StudentLeavesPage = lazy(() => import('./attendance/StudentLeavesPage'));
const HolidaysPage = lazy(() => import('./attendance/HolidaysPage'));
const TeacherAttendancePage = lazy(() => import('./attendance/TeacherAttendancePage'));
const StaffAttendancePage = lazy(() => import('./attendance/StaffAttendancePage'));
const RfidAttendancePage = lazy(() => import('./attendance/RfidAttendancePage'));
const BiometricPage = lazy(() => import('./attendance/BiometricPage'));
const AttendanceReportsPage = lazy(() => import('./attendance/AttendanceReportsPage'));

// Exams
const ExamSetupPage = lazy(() => import('./exams/ExamSetupPage'));
const SubjectSetupPage = lazy(() => import('./exams/SubjectSetupPage'));
const AdmitCardPage = lazy(() => import('./exams/AdmitCardPage'));
const GradeSetupPage = lazy(() => import('./exams/GradeSetupPage'));
const MarksEntryPage = lazy(() => import('./exams/MarksEntryPage'));
const ResultGenerationPage = lazy(() => import('./exams/ResultGenerationPage'));
const ReportCardPage = lazy(() => import('./exams/ReportCardPage'));
const ExamRankingPage = lazy(() => import('./exams/ExamRankingPage'));
const ExamAnalyticsPage = lazy(() => import('./exams/ExamAnalyticsPage'));
const AnnualResultsPage = lazy(() => import('./exams/AnnualResultsPage'));

// Online Test, Homework, Question Desk, Video, Live
const OnlineTestsPage = lazy(() => import('./online_test/OnlineTestsPage'));
const QuestionBankPage = lazy(() => import('./online_test/QuestionBankPage'));
const OnlineTestResultsPage = lazy(() => import('./online_test/OnlineTestResultsPage'));
const HomeworksPage = lazy(() => import('./homework/HomeworksPage'));
const HomeworkSubmissionsPage = lazy(() => import('./homework/HomeworkSubmissionsPage'));
const QuestionDeskPage = lazy(() => import('./question/QuestionDeskPage'));
const QuestionCategoriesPage = lazy(() => import('./question/QuestionCategoriesPage'));
const VideoCategoriesPage = lazy(() => import('./video/VideoCategoriesPage'));
const VideoLibraryPage = lazy(() => import('./video/VideoLibraryPage'));
const VideoPlaylistsPage = lazy(() => import('./video/VideoPlaylistsPage'));
const VideoAssignPage = lazy(() => import('./video/VideoAssignPage'));
const LiveClassesPage = lazy(() => import('./live/LiveClassesPage'));
const LiveRecordingsPage = lazy(() => import('./live/LiveRecordingsPage'));

// Fees
const FeeCollectionsPage = lazy(() => import('./fees/FeeCollectionsPage'));
const FeeTypesPage = lazy(() => import('./fees/FeeTypesPage'));
const FeeGroupsPage = lazy(() => import('./fees/FeeGroupsPage'));
const FeeStructuresPage = lazy(() => import('./fees/FeeStructuresPage'));
const FineRulesPage = lazy(() => import('./fees/FineRulesPage'));
const FeeDiscountsPage = lazy(() => import('./fees/FeeDiscountsPage'));
const FeeAssignmentsPage = lazy(() => import('./fees/FeeAssignmentsPage'));
const DemandSlipPage = lazy(() => import('./fees/DemandSlipPage'));
const DuesListPage = lazy(() => import('./fees/DuesListPage'));
const FeeRefundsPage = lazy(() => import('./fees/FeeRefundsPage'));
const FeeReportsPage = lazy(() => import('./fees/FeeReportsPage'));

// HR
const HrSetupPage = lazy(() => import('./hr/HrSetupPage'));
const EmployeesPage = lazy(() => import('./hr/EmployeesPage'));
const LeavesPage = lazy(() => import('./hr/LeavesPage'));
const PayrollsPage = lazy(() => import('./hr/PayrollsPage'));
const HrReportsPage = lazy(() => import('./hr/HrReportsPage'));

// Expense
const ExpenseCategoriesPage = lazy(() => import('./expense/ExpenseCategoriesPage'));
const ExpenseEntriesPage = lazy(() => import('./expense/ExpenseEntriesPage'));
const ExpenseApprovalsPage = lazy(() => import('./expense/ExpenseApprovalsPage'));
const ExpenseReportsPage = lazy(() => import('./expense/ExpenseReportsPage'));

// Inventory
const ItemCategoriesPage = lazy(() => import('./inventory/ItemCategoriesPage'));
const ItemsPage = lazy(() => import('./inventory/ItemsPage'));
const VendorsPage = lazy(() => import('./inventory/VendorsPage'));
const PurchasesPage = lazy(() => import('./inventory/PurchasesPage'));
const StockInPage = lazy(() => import('./inventory/StockInPage'));
const StockOutPage = lazy(() => import('./inventory/StockOutPage'));
const InventoryReportsPage = lazy(() => import('./inventory/InventoryReportsPage'));

// Library
const BooksPage = lazy(() => import('./library/BooksPage'));
const BookIssuesPage = lazy(() => import('./library/BookIssuesPage'));
const BookReturnsPage = lazy(() => import('./library/BookReturnsPage'));
const LibraryFinesPage = lazy(() => import('./library/LibraryFinesPage'));
const LibraryReportsPage = lazy(() => import('./library/LibraryReportsPage'));

// Transport
const RoutesPage = lazy(() => import('./transport/RoutesPage'));
const StopsPage = lazy(() => import('./transport/StopsPage'));
const VehiclesPage = lazy(() => import('./transport/VehiclesPage'));
const DriversPage = lazy(() => import('./transport/DriversPage'));
const RouteFeesPage = lazy(() => import('./transport/RouteFeesPage'));
const StudentTransportPage = lazy(() => import('./transport/StudentTransportPage'));
const TransportGpsPage = lazy(() => import('./transport/TransportGpsPage'));
const TransportAttendancePage = lazy(() => import('./transport/TransportAttendancePage'));
const TransportReportsPage = lazy(() => import('./transport/TransportReportsPage'));

// Hostel
const HostelsPage = lazy(() => import('./hostel/HostelsPage'));
const HostelBlocksPage = lazy(() => import('./hostel/HostelBlocksPage'));
const RoomsPage = lazy(() => import('./hostel/RoomsPage'));
const BedsPage = lazy(() => import('./hostel/BedsPage'));
const HostelFeesPage = lazy(() => import('./hostel/HostelFeesPage'));
const HostelAllocationsPage = lazy(() => import('./hostel/HostelAllocationsPage'));
const HostelAttendancePage = lazy(() => import('./hostel/HostelAttendancePage'));
const HostelVisitorsPage = lazy(() => import('./hostel/HostelVisitorsPage'));
const HostelReportsPage = lazy(() => import('./hostel/HostelReportsPage'));

// Communication, Certificates & ID Cards
const MessageTemplatesPage = lazy(() => import('./messages/MessageTemplatesPage'));
const MessageComposerPage = lazy(() => import('./messages/MessageComposerPage'));
const MessageLogsPage = lazy(() => import('./messages/MessageLogsPage'));
const CertificateTemplatesPage = lazy(() => import('./certificates/CertificateTemplatesPage'));
const IssueCertificatePage = lazy(() => import('./certificates/IssueCertificatePage'));
const IdCardSettingsPage = lazy(() => import('./id_cards/IdCardSettingsPage'));
const GeneratedIdCardsPage = lazy(() => import('./id_cards/GeneratedIdCardsPage'));

const withProps = (Component, fixedProps) => (props) => React.createElement(Component, { ...props, ...fixedProps });

export const SCHOOL_PAGE_REGISTRY = {
    // Admin Access
    branches: BranchesPage,
    'academic-sessions': AcademicSessionsPage,
    'audit-logs': AuditLogsPage,
    roles: RolesPage,
    permissions: PermissionsPage,
    users: UsersPage,
    'user-roles': UserRolesPage,
    notices: NoticesPage,
    settings: SettingsPage,
    profile: ProfilePage,

    // Front Office
    enquiries: EnquiriesPage,
    followups: FollowUpsPage,
    visitors: VisitorsPage,
    'call-logs': CallLogsPage,
    'postal-receive': PostalReceivePage,
    'postal-dispatch': PostalDispatchPage,
    complaints: ComplaintsPage,
    'gate-passes': GatePassesPage,
    'front-office-reports': FrontOfficeReportsPage,
    religions: ReligionsPage,
    'caste-categories': CasteCategoriesPage,
    castes: CastesPage,
    occupations: OccupationsPage,

    // Student Master
    registration: RegistrationPage,
    'registration-list': RegistrationListPage,
    'new-admission': NewAdmissionPage,
    'existing-admission': ExistingAdmissionPage,
    students: StudentsPage,
    'student-show': StudentShowPage,
    'student-edit': StudentEditPage,
    teachers: TeachersPage,
    families: FamiliesPage,
    'student-documents': StudentDocumentsPage,
    'manage-roll': ManageRollPage,
    'section-transfer': SectionTransferPage,
    'class-upgrade': ClassUpgradePage,
    'student-dropout': withProps(StudentStatusPage, { targetStatus: 'dropout' }),
    'student-alumni': withProps(StudentStatusPage, { targetStatus: 'alumni' }),

    // Academic Master
    classes: ClassesPage,
    sections: SectionsPage,
    subjects: SubjectsPage,
    'subject-assign': SubjectAssignmentsPage,
    'class-teachers': ClassTeachersPage,
    periods: PeriodsPage,
    timetables: TimetablesPage,
    houses: HousesPage,

    // Attendance
    'student-attendance': StudentAttendancePage,
    'student-leaves': StudentLeavesPage,
    'school-holidays': HolidaysPage,
    'teacher-attendance': TeacherAttendancePage,
    'staff-attendance': StaffAttendancePage,
    'rfid-attendance': RfidAttendancePage,
    'biometric-logs': BiometricPage,
    'attendance-reports': AttendanceReportsPage,

    // Exams
    exams: ExamSetupPage,
    'exam-subjects': SubjectSetupPage,
    'admit-card': AdmitCardPage,
    grades: GradeSetupPage,
    marks: MarksEntryPage,
    results: ResultGenerationPage,
    'report-cards': ReportCardPage,
    'exam-ranking': ExamRankingPage,
    'exam-analytics': ExamAnalyticsPage,
    'annual-results': AnnualResultsPage,
    'my-annual-results': AnnualResultsPage,

    // Online Test & LMS
    'question-bank': QuestionBankPage,
    'online-test-series': withProps(OnlineTestsPage, { testType: 'test_series', title: 'Test Series' }),
    'online-test-mock': withProps(OnlineTestsPage, { testType: 'mock_test', title: 'Mock Test' }),
    'online-test-exam': withProps(OnlineTestsPage, { testType: 'online_exam', title: 'Online Exam' }),
    'online-test-results': OnlineTestResultsPage,

    homeworks: HomeworksPage,
    'homework-assign': HomeworksPage,
    'homework-submission': withProps(HomeworkSubmissionsPage, { mode: 'submission' }),
    'homework-review': withProps(HomeworkSubmissionsPage, { mode: 'review' }),
    'homework-reports': withProps(HomeworkSubmissionsPage, { mode: 'reports' }),

    questions: QuestionDeskPage,
    'question-categories': QuestionCategoriesPage,
    'question-reports': QuestionDeskPage,

    'video-categories': VideoCategoriesPage,
    videos: VideoLibraryPage,
    'my-videos': VideoLibraryPage,
    'video-playlists': VideoPlaylistsPage,
    'video-assign': VideoAssignPage,
    'video-reports': VideoLibraryPage,

    'live-classes': LiveClassesPage,
    'live-recordings': LiveRecordingsPage,
    'live-reports': LiveClassesPage,

    // Fees
    'fee-collections': FeeCollectionsPage,
    'fee-types': FeeTypesPage,
    'fee-groups': FeeGroupsPage,
    'fee-structures': FeeStructuresPage,
    'fine-rules': FineRulesPage,
    'fee-assignments': FeeAssignmentsPage,
    'demand-slip': DemandSlipPage,
    'dues-list': DuesListPage,
    'fee-scholarship': withProps(FeeDiscountsPage, { defaultType: 'scholarship', title: 'Scholarship Management' }),
    'fee-student-discount': withProps(FeeDiscountsPage, { defaultType: 'student_discount', title: 'Student Discount' }),
    'fee-sibling-discount': withProps(FeeDiscountsPage, { defaultType: 'sibling_discount', title: 'Sibling Discount' }),
    'fee-refunds': FeeRefundsPage,
    'fee-reports': FeeReportsPage,

    // HR
    'hr-setup': HrSetupPage,
    employees: EmployeesPage,
    'employee-attendance': StaffAttendancePage,
    leaves: LeavesPage,
    payrolls: PayrollsPage,
    'hr-reports': HrReportsPage,

    // Expense
    'expense-categories': ExpenseCategoriesPage,
    expenses: ExpenseEntriesPage,
    'expense-vendors': VendorsPage,
    'expense-approvals': ExpenseApprovalsPage,
    'expense-reports': ExpenseReportsPage,

    // Transport
    vehicles: VehiclesPage,
    drivers: DriversPage,
    'transport-routes': RoutesPage,
    'transport-stops': StopsPage,
    'route-fees': RouteFeesPage,
    'student-transport': StudentTransportPage,
    'transport-gps': TransportGpsPage,
    'transport-attendance': TransportAttendancePage,
    'transport-reports': TransportReportsPage,

    // Hostel
    hostels: HostelsPage,
    'hostel-blocks': HostelBlocksPage,
    rooms: RoomsPage,
    beds: BedsPage,
    'hostel-fees': HostelFeesPage,
    'hostel-students': HostelAllocationsPage,
    'hostel-attendance': HostelAttendancePage,
    'hostel-visitors': HostelVisitorsPage,
    'hostel-reports': HostelReportsPage,

    // Inventory
    'item-categories': ItemCategoriesPage,
    items: ItemsPage,
    vendors: VendorsPage,
    purchases: PurchasesPage,
    'stock-in': StockInPage,
    'stock-out': StockOutPage,
    'inventory-reports': InventoryReportsPage,

    // Library
    books: BooksPage,
    'book-issues': BookIssuesPage,
    'book-returns': BookReturnsPage,
    'library-fines': LibraryFinesPage,
    'library-reports': LibraryReportsPage,

    // Messages
    'message-templates': MessageTemplatesPage,
    'message-sms': withProps(MessageComposerPage, { channel: 'sms', title: 'SMS Dispatcher' }),
    'message-whatsapp': withProps(MessageComposerPage, { channel: 'whatsapp', title: 'WhatsApp Dispatcher' }),
    'message-email': withProps(MessageComposerPage, { channel: 'email', title: 'Email Dispatcher' }),
    'message-push': withProps(MessageComposerPage, { channel: 'push', title: 'Push Notification' }),
    'message-reports': MessageLogsPage,

    // Certificates
    'certificate-templates': CertificateTemplatesPage,
    'cert-bonafide': withProps(IssueCertificatePage, { certType: 'bonafide', title: 'Bonafide Certificate' }),
    'cert-character': withProps(IssueCertificatePage, { certType: 'character', title: 'Character Certificate' }),
    'cert-transfer': withProps(IssueCertificatePage, { certType: 'transfer', title: 'Transfer Certificate' }),
    'cert-migration': withProps(IssueCertificatePage, { certType: 'migration', title: 'Migration Certificate' }),
    'cert-custom': withProps(IssueCertificatePage, { certType: 'custom', title: 'Custom Certificate' }),

    // ID Cards
    'id-card-settings': IdCardSettingsPage,
    'id-card-student': withProps(GeneratedIdCardsPage, { mode: 'student', title: 'Student ID Card' }),
    'id-card-staff': withProps(GeneratedIdCardsPage, { mode: 'staff', title: 'Staff ID Card' }),
    'id-card-bulk': withProps(GeneratedIdCardsPage, { mode: 'bulk', title: 'Bulk Print ID Cards' }),
};
