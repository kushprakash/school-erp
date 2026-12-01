import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function EnquiriesPage() {
    return (
        <ErpCrudPage
            title="Admission Enquiries"
            subtitle="Track prospective student enquiries and follow-up schedules"
            endpoint="/api/school/front-office/enquiries"
            columns={[
                { key: 'name', label: 'NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'phone', label: 'PHONE' },
                { key: 'enquiry_date', label: 'ENQUIRY DATE' },
                { key: 'next_follow_up_date', label: 'NEXT FOLLOW UP' },
                { key: 'source', label: 'SOURCE' },
                {
                    key: 'status',
                    label: 'STATUS',
                    render: (r) => (
                        <span className={`badge ${r.status === 'active' ? 'bg-info-subtle text-info' : 'bg-success-subtle text-success'}`}>
                            {r.status || 'active'}
                        </span>
                    ),
                },
            ]}
            fields={[
                { name: 'name', label: 'APPLICANT NAME', required: true },
                { name: 'phone', label: 'PHONE NUMBER', required: true },
                { name: 'email', label: 'EMAIL', type: 'email' },
                { name: 'class_id', label: 'ENQUIRING FOR CLASS', type: 'select', optionsFrom: 'classes' },
                { name: 'enquiry_date', label: 'ENQUIRY DATE', type: 'date', required: true },
                { name: 'next_follow_up_date', label: 'NEXT FOLLOW UP DATE', type: 'date' },
                { name: 'source', label: 'SOURCE (e.g. Walk-in, Website, Referral)' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'converted', label: 'Converted' }, { value: 'closed', label: 'Closed' }] },
                { name: 'address', label: 'ADDRESS', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
