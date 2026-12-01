import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function HostelVisitorsPage() {
    return (
        <ErpCrudPage
            title="Hostel Visitor Register"
            subtitle="Log hostel visitors and check-out times"
            endpoint="/api/school/hostel/visitors"
            columns={[
                { key: 'visitor_name', label: 'VISITOR NAME', render: (r) => <span className="fw-bold">{r.visitor_name || r.name}</span> },
                { key: 'student', label: 'STUDENT', render: (r) => r.student?.name || '—' },
                { key: 'phone', label: 'PHONE' },
                { key: 'relation', label: 'RELATION' },
                { key: 'visit_date', label: 'DATE' },
            ]}
            fields={[
                { name: 'student_id', label: 'STUDENT', type: 'select', optionsFrom: 'students', optionLabelFn: (s) => `${s.name} (${s.admission_no})`, required: true },
                { name: 'visitor_name', label: 'VISITOR NAME', required: true },
                { name: 'phone', label: 'PHONE' },
                { name: 'relation', label: 'RELATION' },
                { name: 'visit_date', label: 'VISIT DATE', type: 'date', required: true },
            ]}
        />
    );
}
