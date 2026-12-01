import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function UsersPage() {
    return (
        <ErpCrudPage
            title="User Management"
            subtitle="Manage staff login accounts, roles, and branch assignments"
            endpoint="/api/school/admin/users"
            columns={[
                { key: 'name', label: 'NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'email', label: 'EMAIL' },
                { key: 'mobile', label: 'MOBILE' },
                { key: 'role', label: 'ROLE', render: (r) => <span className="badge bg-info-subtle text-info">{r.role?.name || 'Staff'}</span> },
                { key: 'branch', label: 'BRANCH', render: (r) => r.branch?.name || 'Main' },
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
                { name: 'name', label: 'FULL NAME', required: true },
                { name: 'email', label: 'EMAIL ADDRESS', type: 'email', required: true },
                { name: 'mobile', label: 'MOBILE' },
                { name: 'password', label: 'PASSWORD', type: 'password', required: true, requiredOnEdit: false, placeholder: 'Leave blank to keep unchanged when editing' },
                { name: 'role_id', label: 'ROLE', type: 'select', optionsFrom: 'roles', required: true },
                { name: 'branch_id', label: 'BRANCH', type: 'select', optionsFrom: 'branches' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
