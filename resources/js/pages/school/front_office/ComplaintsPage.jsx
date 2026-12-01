import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function ComplaintsPage() {
    return (
        <ErpCrudPage
            title="Complaint Register"
            subtitle="Track complaints, assignments, and resolution status"
            endpoint="/api/school/front-office/complaints"
            columns={[
                { key: 'complaint_by', label: 'COMPLAINT BY', render: (r) => <span className="fw-bold">{r.complaint_by}</span> },
                { key: 'complaint_type', label: 'TYPE' },
                { key: 'phone', label: 'PHONE' },
                { key: 'date', label: 'DATE' },
                {
                    key: 'status',
                    label: 'STATUS',
                    render: (r) => (
                        <span className={`badge ${r.status === 'resolved' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>
                            {r.status || 'pending'}
                        </span>
                    ),
                },
            ]}
            fields={[
                { name: 'complaint_by', label: 'COMPLAINT BY', required: true },
                { name: 'complaint_type', label: 'COMPLAINT TYPE', required: true },
                { name: 'phone', label: 'PHONE' },
                { name: 'date', label: 'DATE', type: 'date', required: true },
                { name: 'action_taken', label: 'ACTION TAKEN' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'pending', options: [{ value: 'pending', label: 'Pending' }, { value: 'in_progress', label: 'In Progress' }, { value: 'resolved', label: 'Resolved' }] },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
