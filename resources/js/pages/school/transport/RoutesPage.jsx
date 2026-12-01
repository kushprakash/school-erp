import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function RoutesPage() {
    return (
        <ErpCrudPage
            title="Transport Route Master"
            subtitle="Manage school bus routes, start/end places, and total distance"
            endpoint="/api/school/transport/routes"
            columns={[
                { key: 'route_title', label: 'ROUTE TITLE', render: (r) => <span className="fw-bold">{r.route_title}</span> },
                { key: 'start_place', label: 'START PLACE' },
                { key: 'end_place', label: 'END PLACE' },
                { key: 'distance', label: 'TOTAL KM', render: (r) => r.distance ? `${r.distance} KM` : '—' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'route_title', label: 'ROUTE TITLE', required: true },
                { name: 'start_place', label: 'START PLACE', required: true },
                { name: 'end_place', label: 'END PLACE', required: true },
                { name: 'distance', label: 'TOTAL DISTANCE (KM)', type: 'number', step: '0.01', placeholder: 'e.g. 12.5' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
