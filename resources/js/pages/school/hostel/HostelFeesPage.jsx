import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function HostelFeesPage() {
    return (
        <ErpCrudPage
            title="Hostel Fee Structure"
            subtitle="Configure hostel accommodation & mess fees"
            endpoint="/api/school/hostel/fee-structures"
            columns={[
                { key: 'hostel', label: 'HOSTEL', render: (r) => <span className="fw-bold">{r.hostel?.name || `#${r.hostel_id}`}</span> },
                { key: 'amount', label: 'AMOUNT', render: (r) => <span className="fw-bold text-success">₹{r.amount}</span> },
                { key: 'frequency', label: 'FREQUENCY' },
            ]}
            fields={[
                { name: 'hostel_id', label: 'HOSTEL', type: 'select', optionsFrom: 'hostels', required: true },
                { name: 'amount', label: 'AMOUNT (₹)', type: 'number', step: '0.01', required: true },
                { name: 'frequency', label: 'FREQUENCY', type: 'select', defaultValue: 'monthly', options: [{ value: 'monthly', label: 'Monthly' }, { value: 'quarterly', label: 'Quarterly' }, { value: 'annual', label: 'Annual' }] },
            ]}
        />
    );
}
