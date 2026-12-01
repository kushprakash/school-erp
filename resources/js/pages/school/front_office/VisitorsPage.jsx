import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function VisitorsPage() {
    return (
        <ErpCrudPage
            title="Visitor Book"
            subtitle="Manage campus visitor check-ins and check-outs"
            endpoint="/api/school/front-office/visitors"
            columns={[
                { key: 'name', label: 'VISITOR NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'phone', label: 'PHONE' },
                { key: 'purpose', label: 'PURPOSE' },
                { key: 'date', label: 'DATE' },
                { key: 'in_time', label: 'IN TIME' },
                { key: 'out_time', label: 'OUT TIME' },
            ]}
            fields={[
                { name: 'name', label: 'VISITOR NAME', required: true },
                { name: 'phone', label: 'PHONE' },
                { name: 'purpose', label: 'PURPOSE OF VISIT', required: true },
                { name: 'date', label: 'DATE', type: 'date', required: true },
                { name: 'in_time', label: 'IN TIME', type: 'time' },
                { name: 'out_time', label: 'OUT TIME', type: 'time' },
                { name: 'note', label: 'NOTE', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
