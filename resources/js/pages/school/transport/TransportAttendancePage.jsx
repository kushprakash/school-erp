import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function TransportAttendancePage() {
    return (
        <ErpCrudPage
            title="Transport / Bus Attendance"
            subtitle="Record student boarding and drop-off attendance"
            endpoint="/api/school/transport/attendance"
            columns={[
                { key: 'student', label: 'STUDENT', render: (r) => <span className="fw-bold">{r.student?.name || `#${r.student_id}`}</span> },
                { key: 'route', label: 'ROUTE', render: (r) => r.route?.name || '—' },
                { key: 'attendance_date', label: 'DATE' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'boarded'}</span> },
            ]}
            fields={[
                { name: 'student_id', label: 'STUDENT', type: 'select', optionsFrom: 'students', optionLabelFn: (s) => `${s.name} (${s.admission_no})`, required: true },
                { name: 'route_id', label: 'ROUTE', type: 'select', optionsFrom: 'routes', required: true },
                { name: 'attendance_date', label: 'DATE', type: 'date', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'boarded', options: [{ value: 'boarded', label: 'Boarded' }, { value: 'dropped', label: 'Dropped' }, { value: 'absent', label: 'Absent' }] },
            ]}
        />
    );
}

