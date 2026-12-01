import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function PostalReceivePage() {
    return (
        <ErpCrudPage
            title="Postal Receive"
            subtitle="Log incoming parcels, letters, and couriers"
            endpoint="/api/school/front-office/postal-receive"
            columns={[
                { key: 'from_title', label: 'FROM TITLE', render: (r) => <span className="fw-bold">{r.from_title}</span> },
                { key: 'reference_no', label: 'REFERENCE NO' },
                { key: 'to_title', label: 'TO TITLE' },
                { key: 'date', label: 'DATE' },
            ]}
            fields={[
                { name: 'from_title', label: 'FROM TITLE', required: true },
                { name: 'reference_no', label: 'REFERENCE NO' },
                { name: 'to_title', label: 'TO TITLE' },
                { name: 'date', label: 'DATE', type: 'date', required: true },
                { name: 'address', label: 'ADDRESS', type: 'textarea', col: 'col-12' },
                { name: 'note', label: 'NOTE', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
