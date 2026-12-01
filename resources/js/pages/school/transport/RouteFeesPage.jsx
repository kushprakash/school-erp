import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function RouteFeesPage() {
    return (
        <ErpCrudPage
            title="Route Fee Structure"
            subtitle="Configure monthly transport fees per route and stop"
            endpoint="/api/school/transport/route-fees"
            columns={[
                { key: 'route', label: 'ROUTE', render: (r) => <span className="fw-bold">{r.route?.route_title || `#${r.route_id}`}</span> },
                { key: 'stop', label: 'STOP', render: (r) => r.stop?.stop_name || '—' },
                { key: 'monthly_fee', label: 'MONTHLY FEE', render: (r) => <span className="fw-bold text-success">₹{r.monthly_fee}</span> },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'route_id', label: 'ROUTE', type: 'select', optionsFrom: 'routes', optionLabel: 'route_title', required: true },
                { name: 'stop_id', label: 'STOP', type: 'select', optionsFrom: 'stops', optionLabel: 'stop_name', required: true },
                { name: 'monthly_fee', label: 'MONTHLY FEE (₹)', type: 'number', step: '0.01', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
