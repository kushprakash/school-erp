import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function FollowUpsPage() {
    return (
        <ErpCrudPage
            title="Enquiry Follow Ups"
            subtitle="Log follow-up calls and responses for active enquiries"
            endpoint="/api/school/front-office/followups"
            columns={[
                { key: 'enquiry', label: 'ENQUIRY', render: (r) => <span className="fw-bold">{r.enquiry?.name || `#${r.enquiry_id}`}</span> },
                { key: 'phone', label: 'PHONE', render: (r) => r.enquiry?.phone || '—' },
                { key: 'follow_up_date', label: 'FOLLOW UP DATE' },
                { key: 'next_follow_up_date', label: 'NEXT DATE' },
                { key: 'response', label: 'RESPONSE' },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-info-subtle text-info">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'enquiry_id', label: 'SELECT ENQUIRY', type: 'select', optionsFrom: 'enquiries', optionLabelFn: (e) => `${e.name} (${e.phone})`, required: true },
                { name: 'follow_up_date', label: 'FOLLOW UP DATE', type: 'date', required: true },
                { name: 'next_follow_up_date', label: 'NEXT FOLLOW UP DATE', type: 'date' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'completed', label: 'Completed' }] },
                { name: 'response', label: 'RESPONSE / NOTES', type: 'textarea', required: true, col: 'col-12' },
            ]}
        />
    );
}
