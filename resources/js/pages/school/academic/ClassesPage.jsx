import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function ClassesPage() {
    return (
        <ErpCrudPage
            title="Class Master"
            subtitle="Manage academic classes and class codes"
            endpoint="/api/school/academic/classes"
            columns={[
                { key: 'name', label: 'CLASS NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'code', label: 'CLASS CODE', render: (r) => <span className="badge bg-light text-dark border">{r.code}</span> },
            ]}
            fields={[
                { name: 'name', label: 'CLASS NAME (e.g. Class 1, Nursery)', required: true },
                { name: 'code', label: 'CLASS CODE (e.g. CLS-01)', required: true },
            ]}
        />
    );
}
