import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function HousesPage() {
    return (
        <ErpCrudPage
            title="House Master"
            subtitle="Manage student houses for co-curricular activities"
            endpoint="/api/school/academic/houses"
            columns={[
                { key: 'name', label: 'HOUSE NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'description', label: 'DESCRIPTION' },
            ]}
            fields={[
                { name: 'name', label: 'HOUSE NAME', required: true, col: 'col-12' },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
