import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function FeeGroupsPage() {
    return (
        <ErpCrudPage
            title="Fee Group Master"
            subtitle="Group fee types for monthly, quarterly, or annual billing"
            endpoint="/api/school/fees/fee-groups"
            columns={[
                { key: 'name', label: 'GROUP NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'description', label: 'DESCRIPTION' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'name', label: 'GROUP NAME', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
