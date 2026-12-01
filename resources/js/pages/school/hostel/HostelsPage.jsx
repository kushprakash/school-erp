import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function HostelsPage() {
    return (
        <ErpCrudPage
            title="Hostel Master"
            subtitle="Manage hostel buildings, types, and warden details"
            endpoint="/api/school/hostel/hostels"
            columns={[
                { key: 'name', label: 'HOSTEL NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'type', label: 'TYPE' },
                { key: 'intake', label: 'CAPACITY' },
                { key: 'address', label: 'ADDRESS' },
            ]}
            fields={[
                { name: 'name', label: 'HOSTEL NAME', required: true },
                { name: 'type', label: 'HOSTEL TYPE', type: 'select', defaultValue: 'Boys', options: [{ value: 'Boys', label: 'Boys' }, { value: 'Girls', label: 'Girls' }, { value: 'Combined', label: 'Combined' }] },
                { name: 'intake', label: 'CAPACITY', type: 'number' },
                { name: 'address', label: 'ADDRESS', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
