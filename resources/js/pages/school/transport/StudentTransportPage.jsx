import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

function resolveRouteFee(routeId, stopId, meta) {
    const fees = meta?.route_fees || [];
    const exact = fees.find((f) => String(f.route_id) === String(routeId) && String(f.stop_id) === String(stopId));
    if (exact) return String(exact.monthly_fee);
    const byStop = fees.find((f) => String(f.stop_id) === String(stopId));
    if (byStop) return String(byStop.monthly_fee);
    const byRoute = fees.find((f) => String(f.route_id) === String(routeId));
    return byRoute ? String(byRoute.monthly_fee) : '0';
}

export default function StudentTransportPage() {
    return (
        <ErpCrudPage
            title="Assign Transport"
            subtitle="Assign students to transport routes, stops, vehicles, and monthly fees"
            endpoint="/api/school/transport/assign"
            columns={[
                { key: 'student', label: 'STUDENT', render: (r) => <span className="fw-bold">{r.student?.name || `#${r.student_id}`}</span> },
                { key: 'route', label: 'ROUTE', render: (r) => r.route?.route_title || '—' },
                { key: 'stop', label: 'STOP', render: (r) => r.stop?.stop_name || '—' },
                { key: 'vehicle', label: 'VEHICLE', render: (r) => r.vehicle?.vehicle_no || '—' },
                { key: 'monthly_fee', label: 'MONTHLY FEE', render: (r) => <span className="fw-bold text-success">₹{r.monthly_fee ?? 0}</span> },
                { key: 'start_date', label: 'START DATE' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'student_id', label: 'STUDENT', type: 'select', optionsFrom: 'students', optionLabelFn: (s) => `${s.name} (${s.admission_no})`, required: true },
                {
                    name: 'route_id',
                    label: 'ROUTE',
                    type: 'select',
                    optionsFrom: 'routes',
                    optionLabel: 'route_title',
                    required: true,
                    onChange: (val, prev, meta) => (prev.stop_id ? { monthly_fee: resolveRouteFee(val, prev.stop_id, meta) } : {}),
                },
                {
                    name: 'stop_id',
                    label: 'STOP',
                    type: 'select',
                    optionsFrom: 'stops',
                    optionLabel: 'stop_name',
                    required: true,
                    onChange: (val, prev, meta) => ({ monthly_fee: val ? resolveRouteFee(prev.route_id, val, meta) : '' }),
                },
                { name: 'vehicle_id', label: 'VEHICLE', type: 'select', optionsFrom: 'vehicles', optionLabel: 'vehicle_no' },
                { name: 'monthly_fee', label: 'MONTHLY FEE (₹) (Auto Assigned)', type: 'number', step: '0.01', readOnly: true, placeholder: 'Select Stop' },
                { name: 'start_date', label: 'START DATE', type: 'date', defaultValue: new Date().toISOString().slice(0, 10), required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
