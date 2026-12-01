import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function OnlineTestsPage({ testType = 'online_exam', title = 'Online Exam' }) {
    return (
        <ErpCrudPage
            title={title}
            subtitle="Create and manage online CBT exams, mock tests, and test series"
            endpoint={`/api/school/lms/online-tests?type=${testType}`}
            columns={[
                { key: 'title', label: 'TEST TITLE', render: (r) => <span className="fw-bold">{r.title}</span> },
                { key: 'test_type', label: 'TYPE', render: (r) => <span className="badge bg-info-subtle text-info">{r.test_type || testType}</span> },
                { key: 'school_class', label: 'CLASS', render: (r) => r.school_class?.name || 'All' },
                { key: 'subject', label: 'SUBJECT', render: (r) => r.subject?.name || 'All' },
                { key: 'duration_minutes', label: 'DURATION (MIN)' },
                { key: 'total_marks', label: 'TOTAL MARKS' },
            ]}
            fields={[
                { name: 'title', label: 'TEST TITLE', required: true },
                { name: 'test_type', label: 'TEST TYPE', type: 'select', defaultValue: testType, options: [{ value: 'test_series', label: 'Test Series' }, { value: 'mock_test', label: 'Mock Test' }, { value: 'online_exam', label: 'Online Exam' }] },
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes' },
                { name: 'subject_id', label: 'SUBJECT', type: 'select', optionsFrom: 'subjects' },
                { name: 'duration_minutes', label: 'DURATION (MINUTES)', type: 'number', defaultValue: '30', required: true },
                { name: 'total_marks', label: 'TOTAL MARKS', type: 'number', defaultValue: '100', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'draft', label: 'Draft' }] },
            ]}
        />
    );
}
