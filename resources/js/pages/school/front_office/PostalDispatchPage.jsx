import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function PostalDispatchPage() {
    return (
        <ErpCrudPage
            title="Postal Dispatch"
            subtitle="Log outgoing letters, couriers, and parcels"
            endpoint="/api/school/front-office/postal-dispatch"
            columns={[
                { key: 'to_title', label: 'TO TITLE', render: (r) => <span className="fw-bold">{r.to_title}</span> },
                { key: 'reference_no', label: 'REFERENCE NO' },
                { key: 'from_title', label: 'FROM TITLE' },
                { key: 'date', label: 'DATE' },
            ]}
            fields={[
                { name: 'to_title', label: 'TO TITLE', required: true },
                { name: 'reference_no', label: 'REFERENCE NO' },
                { name: 'from_title', label: 'FROM TITLE' },
                { name: 'date', label: 'DATE', type: 'date', required: true },
                { name: 'address', label: 'ADDRESS', type: 'textarea', col: 'col-12' },
                { name: 'note', label: 'NOTE', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
