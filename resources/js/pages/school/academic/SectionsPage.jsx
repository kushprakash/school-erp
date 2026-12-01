import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function SectionsPage() {
    return (
        <ErpCrudPage
            title="Section Master"
            subtitle="Manage sections for each class"
            endpoint="/api/school/academic/sections"
            columns={[
                { key: 'name', label: 'SECTION NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'school_class', label: 'CLASS', render: (r) => r.school_class?.name || `Class #${r.class_id}` },
            ]}
            fields={[
                { name: 'class_id', label: 'CLASS', type: 'select', optionsFrom: 'classes', required: true },
                { name: 'name', label: 'SECTION NAME (e.g. A, B, C)', required: true },
            ]}
        />
    );
}
