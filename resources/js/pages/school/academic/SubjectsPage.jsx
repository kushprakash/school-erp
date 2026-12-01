import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function SubjectsPage() {
    return (
        <ErpCrudPage
            title="Subject Master"
            subtitle="Manage curriculum subjects and subject codes"
            endpoint="/api/school/academic/subjects"
            columns={[
                { key: 'name', label: 'SUBJECT NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'code', label: 'SUBJECT CODE', render: (r) => r.code ? <span className="badge bg-light text-dark border">{r.code}</span> : '—' },
            ]}
            fields={[
                { name: 'name', label: 'SUBJECT NAME', required: true },
                { name: 'code', label: 'SUBJECT CODE' },
            ]}
        />
    );
}
