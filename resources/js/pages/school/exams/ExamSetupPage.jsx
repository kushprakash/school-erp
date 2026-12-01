import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function ExamSetupPage() {
    return (
        <ErpCrudPage
            title="Exam Setup"
            subtitle="Create and schedule examinations"
            endpoint="/api/school/exams/setup"
            columns={[
                { key: 'name', label: 'EXAM NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'school_class', label: 'CLASS', render: (r) => r.school_class?.name || 'All Classes' },
                { key: 'start_date', label: 'START DATE' },
                { key: 'end_date', label: 'END DATE' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'name', label: 'EXAM NAME', required: true },
                { name: 'class_id', label: 'CLASS (Optional)', type: 'select', optionsFrom: 'classes' },
                { name: 'start_date', label: 'START DATE', type: 'date' },
                { name: 'end_date', label: 'END DATE', type: 'date' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'published', label: 'Published' }, { value: 'closed', label: 'Closed' }] },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
