import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function ExpenseEntriesPage() {
    return (
        <ErpCrudPage
            title="Expense Entry"
            subtitle="Record and track office expenses"
            endpoint="/api/school/expense/entries"
            columns={[
                { key: 'title', label: 'TITLE', render: (r) => <span className="fw-bold">{r.title}</span> },
                { key: 'category', label: 'CATEGORY', render: (r) => r.category?.name || '—' },
                { key: 'vendor', label: 'VENDOR', render: (r) => r.vendor?.name || '—' },
                { key: 'amount', label: 'AMOUNT', render: (r) => <span className="fw-bold text-danger">₹{r.amount}</span> },
                { key: 'expense_date', label: 'DATE' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-info-subtle text-info">{r.status || 'pending'}</span> },
            ]}
            fields={[
                { name: 'title', label: 'EXPENSE TITLE', required: true },
                { name: 'category_id', label: 'CATEGORY', type: 'select', optionsFrom: 'categories', required: true },
                { name: 'vendor_id', label: 'VENDOR', type: 'select', optionsFrom: 'vendors' },
                { name: 'amount', label: 'AMOUNT (₹)', type: 'number', step: '0.01', required: true },
                { name: 'expense_date', label: 'EXPENSE DATE', type: 'date', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'pending', options: [{ value: 'pending', label: 'Pending' }, { value: 'approved', label: 'Approved' }] },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
