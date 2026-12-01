import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function GradeSetupPage() {
    return (
        <ErpCrudPage
            title="Grade Setup"
            subtitle="Configure grading scales and percentage ranges"
            endpoint="/api/school/exams/grades"
            columns={[
                { key: 'grade_name', label: 'GRADE', render: (r) => <span className="badge bg-info-subtle text-info fw-bold">{r.grade_name}</span> },
                { key: 'min_percentage', label: 'MIN %' },
                { key: 'max_percentage', label: 'MAX %' },
                { key: 'grade_point', label: 'GRADE POINT' },
                { key: 'remarks', label: 'REMARKS' },
            ]}
            fields={[
                { name: 'grade_name', label: 'GRADE NAME (e.g. A1, A2, B1)', required: true },
                { name: 'grade_point', label: 'GRADE POINT (e.g. 10.0)', type: 'number', step: '0.1' },
                { name: 'min_percentage', label: 'MIN PERCENTAGE', type: 'number', step: '0.01', required: true },
                { name: 'max_percentage', label: 'MAX PERCENTAGE', type: 'number', step: '0.01', required: true },
                { name: 'remarks', label: 'REMARKS', col: 'col-12' },
            ]}
        />
    );
}
