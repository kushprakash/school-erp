import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function ReligionsPage() {
    return (
        <ErpCrudPage
            title="Religions Setup"
            subtitle="Manage religion master list for student & staff profiles"
            endpoint="/api/school/front-office/setup/religions"
            columns={[{ key: 'name', label: 'RELIGION NAME', render: (r) => <span className="fw-bold">{r.name}</span> }]}
            fields={[{ name: 'name', label: 'RELIGION NAME', required: true, col: 'col-12' }]}
        />
    );
}

