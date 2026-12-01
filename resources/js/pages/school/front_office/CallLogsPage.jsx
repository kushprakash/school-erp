import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function CallLogsPage() {
    return (
        <ErpCrudPage
            title="Phone Call Log"
            subtitle="Record incoming and outgoing front desk phone calls"
            endpoint="/api/school/front-office/call-logs"
            columns={[
                { key: 'name', label: 'CALLER NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'phone', label: 'PHONE' },
                { key: 'call_type', label: 'TYPE', render: (r) => <span className="badge bg-light text-dark border">{r.call_type || 'Incoming'}</span> },
                { key: 'date', label: 'DATE' },
                { key: 'call_duration', label: 'DURATION' },
            ]}
            fields={[
                { name: 'name', label: 'NAME', required: true },
                { name: 'phone', label: 'PHONE', required: true },
                { name: 'call_type', label: 'CALL TYPE', type: 'select', defaultValue: 'Incoming', options: [{ value: 'Incoming', label: 'Incoming' }, { value: 'Outgoing', label: 'Outgoing' }] },
                { name: 'date', label: 'DATE', type: 'date', required: true },
                { name: 'next_follow_up_date', label: 'NEXT FOLLOW UP', type: 'date' },
                { name: 'call_duration', label: 'DURATION (e.g. 5 mins)' },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
