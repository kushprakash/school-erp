import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function HomeworksPage() {
    return (
        <ErpCrudPage
            title="Homework Master"
            subtitle="Create and assign homework to classes and sections"
            endpoint="/api/school/lms/homeworks"
            columns={[
                { key: 'title', label: 'TITLE', render: (r) => <span className="fw-bold">{r.title}</span> },
                { key: 'school_class', label: 'CLASS', render: (r) => `${r.school_class?.name || '-'} ${r.section?.name ? `(${r.section.name})` : ''}` },
                { key: 'subject', label: 'SUBJECT', render: (r) => r.subject?.name || '—' },
                { key: 'homework_date', label: 'ASSIGNED DATE' },
                { key: 'submission_date', label: 'DUE DATE' },
            ]}
            fields={[
                { name: 'title', label: 'HOMEWORK TITLE', required: true, col: 'col-12' },
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes', required: true },
                { name: 'section_id', label: 'SECTION', type: 'select', optionsFrom: 'sections', filterBy: 'class_id' },
                { name: 'subject_id', label: 'SUBJECT', type: 'select', optionsFrom: 'subjects', required: true },
                { name: 'homework_date', label: 'ASSIGNED DATE', type: 'date' },
                { name: 'submission_date', label: 'SUBMISSION DATE', type: 'date' },
                { name: 'description', label: 'INSTRUCTIONS', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
