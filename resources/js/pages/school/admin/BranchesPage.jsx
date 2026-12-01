import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function BranchesPage() {
    return (
        <ErpCrudPage
            title="Branch Management"
            subtitle="Manage school campuses and branch contact details"
            endpoint="/api/school/admin/branches"
            columns={[
                { key: 'name', label: 'BRANCH NAME', render: (r) => <span className="fw-bold text-dark">{r.name}</span> },
                { key: 'code', label: 'CODE', render: (r) => <span className="badge bg-light text-dark border">{r.code}</span> },
                { key: 'mobile', label: 'MOBILE' },
                { key: 'email', label: 'EMAIL' },
                { key: 'address', label: 'ADDRESS' },
                {
                    key: 'status',
                    label: 'STATUS',
                    render: (r) => (
                        <span className={`badge ${r.status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'}`}>
                            {r.status || 'active'}
                        </span>
                    ),
                },
            ]}
            fields={[
                { name: 'name', label: 'BRANCH NAME', required: true },
                { name: 'code', label: 'BRANCH CODE', required: true },
                { name: 'mobile', label: 'MOBILE' },
                { name: 'email', label: 'EMAIL', type: 'email' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
                { name: 'address', label: 'ADDRESS', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
