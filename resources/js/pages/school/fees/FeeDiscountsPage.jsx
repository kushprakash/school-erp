import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function FeeDiscountsPage({ defaultType = 'scholarship', title = 'Fee Discounts & Scholarships' }) {
    return (
        <ErpCrudPage
            title={title}
            subtitle="Manage student scholarships, sibling discounts, and fee concessions"
            endpoint="/api/school/fees/fee-discounts"
            columns={[
                { key: 'name', label: 'DISCOUNT TITLE', render: (r) => <span className="fw-bold">{r.name || r.discount_type}</span> },
                { key: 'student', label: 'STUDENT', render: (r) => r.student?.name || 'All / General' },
                { key: 'discount_type', label: 'TYPE', render: (r) => <span className="badge bg-info-subtle text-info">{r.discount_type || defaultType}</span> },
                { key: 'amount', label: 'AMOUNT / %', render: (r) => `₹${r.amount || 0}` },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'name', label: 'DISCOUNT / SCHOLARSHIP NAME', required: true },
                { name: 'discount_type', label: 'CATEGORY', type: 'select', defaultValue: defaultType, options: [{ value: 'scholarship', label: 'Scholarship' }, { value: 'student_discount', label: 'Student Discount' }, { value: 'sibling_discount', label: 'Sibling Discount' }] },
                { name: 'student_id', label: 'STUDENT (Optional)', type: 'select', optionsFrom: 'students', optionLabelFn: (s) => `${s.name} (${s.admission_no})` },
                { name: 'fee_type_id', label: 'FEE TYPE (Optional)', type: 'select', optionsFrom: 'fee_types' },
                { name: 'amount', label: 'DISCOUNT AMOUNT (₹)', type: 'number', step: '0.01', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
