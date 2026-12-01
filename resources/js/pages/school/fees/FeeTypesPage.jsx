import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function FeeTypesPage() {
    return (
        <ErpCrudPage
            title="Fee Type Master"
            subtitle="Define fee heads such as Tuition Fee, Admission Fee, Lab Fee"
            endpoint="/api/school/fees/fee-types"
            columns={[
                { key: 'name', label: 'FEE TYPE', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'code', label: 'CODE' },
                { key: 'description', label: 'DESCRIPTION' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'name', label: 'FEE TYPE NAME', required: true },
                { name: 'code', label: 'FEE CODE' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
