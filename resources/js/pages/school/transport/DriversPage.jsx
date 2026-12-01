import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function DriversPage() {
    return (
        <ErpCrudPage
            title="Driver Master"
            subtitle="Manage transport drivers and license records"
            endpoint="/api/school/transport/drivers"
            columns={[
                { key: 'name', label: 'DRIVER NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'phone', label: 'PHONE' },
                { key: 'license_no', label: 'LICENSE NO' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'name', label: 'DRIVER NAME', required: true },
                { name: 'phone', label: 'PHONE', required: true },
                { name: 'license_no', label: 'LICENSE NUMBER' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
                { name: 'address', label: 'ADDRESS', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
