import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function ClassTeachersPage() {
    return (
        <ErpCrudPage
            title="Class Teacher Assignment"
            subtitle="Assign class teachers to classes and sections"
            endpoint="/api/school/academic/class-teachers"
            columns={[
                { key: 'school_class', label: 'CLASS', render: (r) => <span className="fw-bold">{r.school_class?.name || `#${r.class_id}`}</span> },
                { key: 'section', label: 'SECTION', render: (r) => r.section?.name || `#${r.section_id}` },
                { key: 'teacher', label: 'CLASS TEACHER', render: (r) => <span className="badge bg-info-subtle text-info">{r.teacher?.name || `#${r.teacher_id}`}</span> },
            ]}
            fields={[
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes', required: true },
                { name: 'section_id', label: 'SECTION', type: 'select', optionsFrom: 'sections', filterBy: 'class_id', required: true },
                { name: 'teacher_id', label: 'TEACHER', type: 'select', optionsFrom: 'teachers', required: true, col: 'col-12' },
            ]}
        />
    );
}
