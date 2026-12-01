import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function BookIssuesPage() {
    return (
        <ErpCrudPage
            title="Issue Book"
            subtitle="Issue library books to students"
            endpoint="/api/school/library/issues"
            columns={[
                { key: 'book', label: 'BOOK', render: (r) => <span className="fw-bold">{r.book?.title || `#${r.book_id}`}</span> },
                { key: 'student', label: 'STUDENT', render: (r) => r.student?.name || `#${r.student_id}` },
                { key: 'issue_date', label: 'ISSUE DATE' },
                { key: 'due_date', label: 'DUE DATE' },
                { key: 'status', label: 'STATUS', render: (r) => <span className={`badge ${r.status === 'returned' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>{r.status}</span> },
            ]}
            fields={[
                { name: 'book_id', label: 'BOOK', type: 'select', optionsFrom: 'books', optionLabel: 'title', required: true },
                { name: 'student_id', label: 'STUDENT', type: 'select', optionsFrom: 'students', optionLabelFn: (s) => `${s.name} (${s.admission_no})`, required: true },
                { name: 'issue_date', label: 'ISSUE DATE', type: 'date', required: true },
                { name: 'due_date', label: 'DUE DATE', type: 'date', required: true },
            ]}
        />
    );
}
