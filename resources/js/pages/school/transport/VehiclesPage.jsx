import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function VehiclesPage() {
    return (
        <ErpCrudPage
            title="Vehicle Master"
            subtitle="Manage school buses, vans, and registration details"
            endpoint="/api/school/transport/vehicles"
            columns={[
                { key: 'vehicle_no', label: 'VEHICLE NO', render: (r) => <span className="fw-bold">{r.vehicle_no}</span> },
                { key: 'vehicle_model', label: 'MODEL' },
                { key: 'driver', label: 'DRIVER', render: (r) => r.driver?.name || '—' },
                { key: 'registration_no', label: 'REGISTRATION NO' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'vehicle_no', label: 'VEHICLE NUMBER', required: true },
                { name: 'vehicle_model', label: 'MODEL' },
                { name: 'driver_id', label: 'ASSIGN DRIVER', type: 'select', optionsFrom: 'drivers' },
                { name: 'registration_no', label: 'REGISTRATION NO' },
                { name: 'chassis_no', label: 'CHASSIS NO' },
                { name: 'insurance_expiry_date', label: 'INSURANCE EXPIRY', type: 'date' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'maintenance', label: 'Maintenance' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
