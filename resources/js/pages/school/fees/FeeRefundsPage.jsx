import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function FeeRefundsPage() {
    return (
        <ErpCrudPage
            title="Fee Refund Management"
            subtitle="Process and track student fee refunds"
            endpoint="/api/school/fees/fee-refunds"
            columns={[
                { key: 'student', label: 'STUDENT', render: (r) => <span className="fw-bold">{r.student?.name || `#${r.student_id}`}</span> },
                { key: 'amount', label: 'REFUND AMOUNT', render: (r) => <span className="fw-bold text-danger">₹{r.amount}</span> },
                { key: 'refund_date', label: 'DATE' },
                { key: 'reason', label: 'REASON' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-info-subtle text-info">{r.status || 'processed'}</span> },
            ]}
            fields={[
                { name: 'student_id', label: 'STUDENT', type: 'select', optionsFrom: 'students', optionLabelFn: (s) => `${s.name} (${s.admission_no})`, required: true },
                { name: 'amount', label: 'REFUND AMOUNT (₹)', type: 'number', step: '0.01', required: true },
                { name: 'refund_date', label: 'REFUND DATE', type: 'date', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'processed', options: [{ value: 'pending', label: 'Pending' }, { value: 'processed', label: 'Processed' }] },
                { name: 'reason', label: 'REASON', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
