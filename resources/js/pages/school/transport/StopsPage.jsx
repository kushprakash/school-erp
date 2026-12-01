import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function StopsPage() {
    return (
        <ErpCrudPage
            title="Transport Stop Master"
            subtitle="Manage bus pickup and drop stops"
            endpoint="/api/school/transport/stops"
            columns={[
                { key: 'stop_name', label: 'STOP NAME', render: (r) => <span className="fw-bold">{r.stop_name}</span> },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'stop_name', label: 'STOP NAME', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
