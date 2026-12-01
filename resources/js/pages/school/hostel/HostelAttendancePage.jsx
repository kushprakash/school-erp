import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function HostelAttendancePage() {
    return (
        <ErpCrudPage
            title="Hostel Attendance"
            subtitle="Track daily hostel roll call attendance"
            endpoint="/api/school/hostel/attendance"
            columns={[
                { key: 'student', label: 'STUDENT', render: (r) => <span className="fw-bold">{r.student?.name || `#${r.student_id}`}</span> },
                { key: 'attendance_date', label: 'DATE' },
                { key: 'status', label: 'STATUS', render: (r) => <span className={`badge ${r.status === 'present' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'}`}>{r.status || 'present'}</span> },
            ]}
            fields={[
                { name: 'student_id', label: 'STUDENT', type: 'select', optionsFrom: 'students', optionLabelFn: (s) => `${s.name} (${s.admission_no})`, required: true },
                { name: 'attendance_date', label: 'DATE', type: 'date', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'present', options: [{ value: 'present', label: 'Present' }, { value: 'absent', label: 'Absent' }] },
            ]}
        />
    );
}

