import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function FineRulesPage() {
    return (
        <ErpCrudPage
            title="Fine Rules Master"
            subtitle="Configure late fee penalty rules and grace periods"
            endpoint="/api/school/fees/fine-rules"
            columns={[
                { key: 'name', label: 'RULE NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'fine_type', label: 'FINE TYPE' },
                { key: 'fine_amount', label: 'AMOUNT / %', render: (r) => `₹${r.fine_amount || r.amount || 0}` },
                { key: 'grace_days', label: 'GRACE DAYS' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'name', label: 'RULE NAME', required: true },
                { name: 'fine_type', label: 'FINE TYPE', type: 'select', defaultValue: 'fixed', options: [{ value: 'fixed', label: 'Fixed' }, { value: 'per_day', label: 'Per Day' }, { value: 'percentage', label: 'Percentage' }] },
                { name: 'fine_amount', label: 'FINE AMOUNT', type: 'number', step: '0.01', required: true },
                { name: 'grace_days', label: 'GRACE DAYS', type: 'number', defaultValue: '0' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
