import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function TeachersPage() {
    return (
        <ErpCrudPage
            title="Teachers Directory"
            subtitle="Manage teaching faculty profiles and contact details"
            endpoint="/api/school/modules/teachers"
            columns={[
                { key: 'name', label: 'TEACHER NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'employee_code', label: 'CODE' },
                { key: 'email', label: 'EMAIL' },
                { key: 'phone', label: 'PHONE' },
                { key: 'qualification', label: 'QUALIFICATION' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'name', label: 'TEACHER NAME', required: true },
                { name: 'employee_code', label: 'EMPLOYEE CODE' },
                { name: 'email', label: 'EMAIL', type: 'email' },
                { name: 'phone', label: 'PHONE' },
                { name: 'qualification', label: 'QUALIFICATION' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
