import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function SubjectSetupPage() {
    return (
        <ErpCrudPage
            title="Exam Subject Setup"
            subtitle="Configure exam dates, max marks, and pass marks per subject"
            endpoint="/api/school/exams/subjects"
            columns={[
                { key: 'exam', label: 'EXAM', render: (r) => <span className="fw-bold">{r.exam?.name || `#${r.exam_id}`}</span> },
                { key: 'school_class', label: 'CLASS', render: (r) => r.school_class?.name || '—' },
                { key: 'subject', label: 'SUBJECT', render: (r) => r.subject?.name || `#${r.subject_id}` },
                { key: 'exam_date', label: 'DATE' },
                { key: 'max_marks', label: 'MAX MARKS' },
                { key: 'pass_marks', label: 'PASS MARKS' },
            ]}
            fields={[
                { name: 'exam_id', label: 'EXAM', type: 'select', optionsFrom: 'exams', required: true },
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes', required: true },
                { name: 'subject_id', label: 'SUBJECT', type: 'select', optionsFrom: 'subjects', required: true },
                { name: 'exam_date', label: 'EXAM DATE', type: 'date' },
                { name: 'max_marks', label: 'MAX MARKS', type: 'number', defaultValue: '100', required: true },
                { name: 'pass_marks', label: 'PASS MARKS', type: 'number', defaultValue: '33', required: true },
            ]}
        />
    );
}
